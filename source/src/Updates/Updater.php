<?php

namespace Yurba\Cmf\Updates;

use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

// the panel only queues an update; the scheduler runs it from the cli, as the deploy user
class Updater
{
    // how long the scheduler may stay silent before the button is disabled
    public const HEARTBEAT_TTL = 180;

    protected const LOG_LINES = 300;

    protected array $log = [];

    public function path(): string
    {
        return storage_path('app/yurba-update.json');
    }

    public function state(): array
    {
        $path = $this->path();
        $data = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;

        return is_array($data) ? $data : [];
    }

    // locked read-merge-write: the panel and the scheduler write the same file
    protected function write(array $changes): void
    {
        $lock = @fopen($this->path().'.wlock', 'c');
        if ($lock) {
            flock($lock, LOCK_EX);
        }

        try {
            $state = array_merge($this->state(), $changes);
            $tmp = $this->path().'.'.bin2hex(random_bytes(4)).'.tmp';
            file_put_contents($tmp, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            if (! @rename($tmp, $this->path())) {
                @unlink($tmp);
                file_put_contents($this->path(), json_encode($state), LOCK_EX);
            }
        } finally {
            if ($lock) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }

    public function heartbeat(): void
    {
        $this->write(['heartbeat' => time()]);
    }

    public function schedulerAlive(): bool
    {
        return time() - (int) ($this->state()['heartbeat'] ?? 0) <= self::HEARTBEAT_TTL;
    }

    public function busy(): bool
    {
        return in_array($this->state()['status'] ?? null, ['queued', 'running'], true);
    }

    public function request(string $version, ?string $by = null): bool
    {
        if ($this->busy()) {
            return false;
        }

        $this->write([
            'status' => 'queued',
            'from' => app(UpdateChecker::class)->current(),
            'target' => $version,
            'requested_by' => $by,
            'requested_at' => time(),
            'started_at' => null,
            'finished_at' => null,
            'installed' => null,
            'log' => [],
        ]);

        return true;
    }

    // runs a queued update; false when nothing was queued or another run holds the lock
    public function runQueued(?callable $echo = null): bool
    {
        $lock = fopen($this->path().'.lock', 'c');
        if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
            return false;
        }

        try {
            $status = $this->state()['status'] ?? null;

            // we hold the lock, so a "running" left behind is a run that died
            if ($status == 'running') {
                $this->write(['status' => 'failed', 'finished_at' => time(), 'log' => [...($this->state()['log'] ?? []), '! interrupted']]);

                return false;
            }
            if ($status != 'queued') {
                return false;
            }

            $this->write(['status' => 'running', 'started_at' => time()]);
            $ok = $this->apply($echo);
            $this->write([
                'status' => $ok ? 'done' : 'failed',
                'finished_at' => time(),
                'installed' => $this->installedVersion(),
                'log' => $this->log,
            ]);

            return true;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    // nothing below may load a class from vendor once composer has swapped it
    protected function apply(?callable $echo): bool
    {
        $this->log = [];
        $php = (new PhpExecutableFinder)->find(false) ?: 'php';
        $artisan = [$php, base_path('artisan')];
        $composer = is_file(base_path('composer.phar')) ? [$php, base_path('composer.phar')] : [(string) config('yurba.updates.composer', 'composer')];
        $wasDown = is_file(storage_path('framework/down'));

        $backup = storage_path('app/yurba-update-backup');
        @mkdir($backup, 0755, true);
        foreach (['composer.json', 'composer.lock'] as $file) {
            if (is_file(base_path($file))) {
                copy(base_path($file), $backup.'/'.$file);
            }
        }

        if (! $wasDown) {
            $this->step([...$artisan, 'down', '--retry=60'], $echo);
        }

        try {
            $updated = $this->step([...$composer, 'update', UpdateChecker::PACKAGE, '--with-dependencies', '--no-dev', '--no-scripts', '--optimize-autoloader', '--no-interaction'], $echo, 900);

            if (! $updated) {
                $this->say('composer update failed, restoring composer.json and composer.lock', $echo);
                foreach (['composer.json', 'composer.lock'] as $file) {
                    if (is_file($backup.'/'.$file)) {
                        copy($backup.'/'.$file, base_path($file));
                    }
                }
                $this->step([...$composer, 'install', '--no-dev', '--no-scripts', '--optimize-autoloader', '--no-interaction'], $echo, 900);
            }

            @unlink(base_path('bootstrap/cache/packages.php'));
            @unlink(base_path('bootstrap/cache/services.php'));

            $ok = $updated;
            foreach ([
                ['package:discover', '--ansi'],
                ['vendor:publish', '--tag=yurba-assets', '--force'],
                ['migrate', '--force'],
                ['optimize:clear'],
                ['optimize'],
            ] as $args) {
                $ok = $this->step([...$artisan, ...$args], $echo) && $ok;
            }

            return $ok;
        } finally {
            // artisan can't boot with a broken vendor, and the scheduler skips a site that is down
            if (! $wasDown && ! $this->step([...$artisan, 'up'], $echo)) {
                @unlink(storage_path('framework/down'));
                @unlink(storage_path('framework/maintenance.php'));
                $this->say('maintenance mode removed directly', $echo);
            }
        }
    }

    protected function step(array $command, ?callable $echo, int $timeout = 300): bool
    {
        $this->say('$ '.implode(' ', array_map('basename', array_slice($command, 0, 2))).' '.implode(' ', array_slice($command, 2)), $echo);

        $env = [];
        if (! getenv('HOME') && ! getenv('COMPOSER_HOME')) {
            $env['COMPOSER_HOME'] = storage_path('app/composer');
        }

        $process = new Process($command, base_path(), $env, null, $timeout);
        try {
            $process->run(function ($type, $buffer) use ($echo) {
                foreach (preg_split('/\R/', rtrim($buffer)) as $line) {
                    $this->say($line, $echo);
                }
            });
        } catch (\Throwable $e) {
            $this->say('! '.$e->getMessage(), $echo);

            return false;
        }

        $code = $process->getExitCode();
        if ($code !== 0) {
            $this->say("! exit code {$code}", $echo);
        }
        $this->write(['log' => $this->log]);

        return $code === 0;
    }

    protected function say(string $line, ?callable $echo): void
    {
        $line = preg_replace('/\e\[[\d;]*m/', '', $line);
        $this->log[] = $line;
        if (count($this->log) > self::LOG_LINES) {
            $this->log = array_slice($this->log, -self::LOG_LINES);
        }
        if ($echo) {
            $echo($line);
        }
    }

    // read from disk: the copy this process loaded is from before the update
    protected function installedVersion(): ?string
    {
        $file = base_path('vendor/composer/installed.php');
        if (! is_file($file)) {
            return null;
        }
        $installed = include $file;

        return $installed['versions'][UpdateChecker::PACKAGE]['pretty_version'] ?? null;
    }
}

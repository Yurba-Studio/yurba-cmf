<?php

namespace Yurba\Cmf\Console;

use Illuminate\Console\Command;
use Yurba\Cmf\Updates\UpdateChecker;
use Yurba\Cmf\Updates\Updater;

class UpdateCommand extends Command
{
    protected $signature = 'yurba:update
        {--check : Only show the installed and the newest version}
        {--now : Update to the newest version your composer.json allows, right away}';

    protected $description = 'Apply a YurbaCMF update queued in the panel (run by the scheduler every minute)';

    public function handle(UpdateChecker $checker, Updater $updater): int
    {
        if ($this->option('check')) {
            $available = $checker->available(true);
            $this->line('Installed: '.($checker->current() ?? '?'));
            $this->line('Available: '.($available['version'] ?? 'none'));

            return self::SUCCESS;
        }

        if ($this->option('now')) {
            if ($reason = $checker->blockedReason()) {
                $this->error($reason);

                return self::FAILURE;
            }
            $available = $checker->available(true);
            if (! $available) {
                $this->info('YurbaCMF is up to date.');

                return self::SUCCESS;
            }
            if (! $updater->request($available['version'], 'cli')) {
                $this->error('An update is already queued or running.');

                return self::FAILURE;
            }
        } else {
            $updater->heartbeat();
        }

        if (! $updater->runQueued(fn (string $line) => $this->line($line))) {
            return self::SUCCESS;
        }

        $state = $updater->state();
        if (($state['status'] ?? null) != 'done') {
            $this->error('The update failed, see the log above or in the panel.');

            return self::FAILURE;
        }

        $this->info('Updated to '.($state['installed'] ?? $state['target'] ?? '?').'.');

        return self::SUCCESS;
    }
}

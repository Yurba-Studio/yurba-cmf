<?php

namespace Yurba\Cmf\Updates;

use Composer\InstalledVersions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UpdateChecker
{
    public const PACKAGE = 'yurba/cmf';

    public const CACHE_KEY = 'yurba.updates.latest';

    public function current(): ?string
    {
        return InstalledVersions::isInstalled(self::PACKAGE)
            ? InstalledVersions::getPrettyVersion(self::PACKAGE)
            : null;
    }

    // why the button can't run here, or null
    public function blockedReason(): ?string
    {
        if (! config('yurba.updates.enabled', true)) {
            return __('Updates are turned off (yurba.updates.enabled).');
        }

        $current = $this->current();
        if ($current === null || ! static::isRelease($current)) {
            return __('YurbaCMF is installed as a development version (:version), update it with composer.', ['version' => $current ?? '?']);
        }

        if ($this->installedFromPath()) {
            return __('YurbaCMF is installed from a local path, update it with composer.');
        }

        return null;
    }

    // a path repository links vendor/yurba/cmf to a folder outside vendor
    protected function installedFromPath(): bool
    {
        $path = InstalledVersions::getInstallPath(self::PACKAGE);
        $vendor = realpath(base_path('vendor'));

        return $path === null || $vendor === false || ! str_starts_with((string) realpath($path), $vendor);
    }

    // newest release within the installed major, or null when up to date or unknown
    public function available(bool $fresh = false): ?array
    {
        $current = $this->current();
        $latest = $this->latest($fresh);

        if ($current === null || ! $latest) {
            return null;
        }

        $version = static::pick(array_column($latest['versions'], 'version'), $current);
        if ($version === null) {
            return null;
        }

        return [
            'version' => $version,
            'changes_url' => $latest['repo'] ? $latest['repo'].'/compare/'.$current.'...'.$version : null,
        ];
    }

    // ['versions' => [['version' => ...]], 'repo' => ?string], or null when packagist can't be reached
    public function latest(bool $fresh = false): ?array
    {
        if ($fresh) {
            Cache::forget(self::CACHE_KEY);
        }

        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached)) {
            return $cached['ok'] ? $cached['data'] : null;
        }

        $data = $this->fetch();
        // a failure is cached briefly so an unreachable packagist doesn't slow every page
        $ttl = $data ? (int) config('yurba.updates.check_hours', 12) * 3600 : 900;
        Cache::put(self::CACHE_KEY, ['ok' => (bool) $data, 'data' => $data], $ttl);

        return $data;
    }

    protected function fetch(): ?array
    {
        try {
            $response = Http::timeout(5)->acceptJson()->get('https://repo.packagist.org/p2/'.self::PACKAGE.'.json');
            $entries = $response->successful() ? (array) $response->json('packages.'.self::PACKAGE, []) : [];
        } catch (\Throwable $e) {
            report($e);

            return null;
        }

        $versions = [];
        $repo = null;
        foreach ($entries as $entry) {
            if (! is_array($entry) || ! is_string($entry['version'] ?? null)) {
                continue;
            }
            $versions[] = ['version' => $entry['version']];

            $url = $entry['source']['url'] ?? null;
            if ($repo === null && is_string($url) && preg_match('#^https://github\.com/[\w.-]+/[\w.-]+?(\.git)?$#', $url)) {
                $repo = preg_replace('#\.git$#', '', $url);
            }
        }

        return $versions ? ['versions' => $versions, 'repo' => $repo] : null;
    }

    public static function isRelease(string $version): bool
    {
        return (bool) preg_match('/^v?\d+\.\d+\.\d+$/', $version);
    }

    // stable releases newer than $current with the same major, highest first
    public static function pick(array $versions, string $current): ?string
    {
        if (! static::isRelease($current)) {
            return null;
        }

        $major = explode('.', ltrim($current, 'v'))[0];
        $best = null;
        foreach ($versions as $version) {
            if (! is_string($version) || ! static::isRelease($version) || explode('.', ltrim($version, 'v'))[0] !== $major) {
                continue;
            }
            if (version_compare(ltrim($version, 'v'), ltrim($best ?? $current, 'v'), '>')) {
                $best = $version;
            }
        }

        return $best;
    }
}

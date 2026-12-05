<?php

namespace Yurba\Cmf\Settings;

class Store
{
    protected static ?array $cache = null;

    // reread on change (long-lived workers)
    protected static ?string $cachedStamp = null;

    protected static function path(): string
    {
        return storage_path('app/yurba-settings.json');
    }

    protected static function stamp(string $path): string
    {
        clearstatcache(true, $path);

        // setMany() renames a new file in, so the inode changes on every save
        return is_file($path) ? fileinode($path).':'.filemtime($path).':'.filesize($path) : '';
    }

    public static function all(): array
    {
        $path = static::path();
        $stamp = static::stamp($path);

        if (static::$cache !== null && static::$cachedStamp === $stamp) {
            return static::$cache;
        }

        $data = $stamp !== '' ? json_decode((string) file_get_contents($path), true) : [];
        static::$cache = is_array($data) ? $data : [];
        static::$cachedStamp = $stamp;

        return static::$cache;
    }

    public static function flush(): void
    {
        static::$cache = null;
        static::$cachedStamp = null;
    }

    // empty string / null count as "unset" so callers get their fallback
    public static function get(string $key, mixed $default = null): mixed
    {
        $value = static::all()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function set(string $key, mixed $value): void
    {
        static::setMany([$key => $value]);
    }

    // one locked read-modify-write, swapped in atomically: no half-written reads, no keys lost between saves
    public static function setMany(array $values): void
    {
        $path = static::path();
        $lock = @fopen($path.'.lock', 'c');
        if ($lock) {
            flock($lock, LOCK_EX);
        }

        try {
            $all = is_file($path) ? json_decode((string) file_get_contents($path), true) : [];
            if (! is_array($all)) {
                $all = static::$cache ?? [];
            }
            foreach ($values as $key => $value) {
                $all[$key] = $value;
            }

            $tmp = $path.'.'.bin2hex(random_bytes(4)).'.tmp';
            file_put_contents($tmp, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            if (! @rename($tmp, $path)) {
                @unlink($tmp);
                file_put_contents($path, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
            }
            static::$cache = $all;
            static::$cachedStamp = static::stamp($path);
        } finally {
            if ($lock) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }
}

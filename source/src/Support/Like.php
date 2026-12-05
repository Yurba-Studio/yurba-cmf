<?php

namespace Yurba\Cmf\Support;

use Illuminate\Database\Eloquent\Builder;

// %term% with the user's % and _ taken literally
class Like
{
    public static function contains(Builder $query, string $term): string
    {
        // backslash is the default LIKE escape only here
        $driver = $query->getConnection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb', 'pgsql'], true)) {
            $term = addcslashes($term, '\\%_');
        }

        return '%'.$term.'%';
    }
}

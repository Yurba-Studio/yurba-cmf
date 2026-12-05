<?php

namespace Yurba\Cmf\Filters;

use Illuminate\Database\Eloquent\Builder;

class DateRangeFilter extends Filter
{
    public function isActive(mixed $value): bool
    {
        return is_array($value) && ($this->bound($value, 'from') !== null || $this->bound($value, 'to') !== null);
    }

    public function apply(Builder $query, mixed $value): void
    {
        if (($from = $this->bound($value, 'from')) !== null) {
            $query->whereDate($this->column(), '>=', $from);
        }
        if (($to = $this->bound($value, 'to')) !== null) {
            $query->whereDate($this->column(), '<=', $to);
        }
    }

    // a query string can make either end an array (f[x][from][]=...), which the query builder can't bind as a date
    protected function bound(mixed $value, string $end): ?string
    {
        $date = is_array($value) ? ($value[$end] ?? null) : null;

        return is_scalar($date) && filled($date) ? (string) $date : null;
    }

    public function component(): string
    {
        return 'yurba::filters.date-range';
    }
}

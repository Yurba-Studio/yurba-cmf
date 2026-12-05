<?php

namespace Yurba\Cmf\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yurba\Cmf\Facades\Yurba;
use Yurba\Cmf\Support\Like;

class SearchController extends Controller
{
    public function page(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $groups = mb_strlen($term) >= 2 ? $this->results($term, 20) : [];

        return view('yurba::search', compact('term', 'groups'));
    }

    protected function results(string $term, int $limit): array
    {
        $groups = [];
        $user = Yurba::user();
        foreach (Yurba::authorizedResources() as $res) {
            if (! $res->globallySearchable()) {
                continue;
            }

            $columns = $res->searchableColumns();
            if (empty($columns)) {
                continue;
            }

            $query = $res->query();
            $pattern = Like::contains($query, $term);
            $query->where(function (Builder $q) use ($columns, $pattern) {
                foreach ($columns as $col) {
                    $q->orWhere($col, 'like', $pattern);
                }
            })->orderBy($query->getModel()->getQualifiedKeyName());

            // filter before the limit, or hidden rows crowd out visible ones; capped at 10 pages
            $records = collect();
            $offset = 0;
            while ($records->count() < $limit && $offset < $limit * 10) {
                $chunk = (clone $query)->offset($offset)->limit($limit)->get();
                $records = $records->concat($chunk->filter(fn ($r) => $res->canView($user, $r) || $res->canUpdate($user, $r)));
                if ($chunk->count() < $limit) {
                    break;
                }
                $offset += $limit;
            }
            $records = $records->take($limit)->values();

            if ($records->isEmpty()) {
                continue;
            }

            $groups[] = [
                'label' => $res->pluralLabel(),
                'icon' => $res->icon(),
                'count' => $records->count(),
                'items' => $records->map(fn ($r) => [
                    'title' => $res->title($r),
                    'url' => $res->canUpdate($user, $r)
                        ? route('yurba.resource.edit', [$res->uriKey(), $r->getKey()])
                        : route('yurba.resource.show', [$res->uriKey(), $r->getKey()]),
                ])->all(),
            ];
        }

        return $groups;
    }
}

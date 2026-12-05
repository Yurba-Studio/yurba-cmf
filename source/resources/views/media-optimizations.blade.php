@php
    $human = function (?int $bytes): string {
        $bytes = (int) $bytes;
        if ($bytes <= 0) {
            return '-';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = (int) floor(log($bytes, 1024));
        $i = max(0, min($i, count($units) - 1));

        return round($bytes / (1024 ** $i), $i ? 1 : 0).' '.$units[$i];
    };
    $link = fn (string $status) => route('yurba.page.show', 'media-optimization-log').($status ? '?status='.$status : '');
@endphp

<div class="y-optlog">
    @unless($enabled)
        <div class="y-alert y-alert--warn">
            {{ __('Optimization logging is turned off') }} (<code>yurba.media.log</code>). {{ __("New events won't be recorded.") }}
        </div>
    @endunless

    <div class="y-optlog__bar">
        <nav class="y-segment">
            @foreach(['' => __('All'), 'optimized' => __('Optimized'), 'skipped' => __('Skipped')] as $key => $label)
                <a href="{{ $link($key) }}" class="y-segment__item {{ $filter == $key ? 'is-active' : '' }}">
                    {{ $label }} <span class="y-segment__count">{{ $counts[$key ?: 'all'] }}</span>
                </a>
            @endforeach
        </nav>
        @if($counts['all'] > 0)
            <form method="POST" action="{{ route('yurba.page.handle', 'media-optimization-log') }}"
                  onsubmit="return confirm(@js(__('Clear the entire optimization log?')))">
                @csrf
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="y-btn y-btn__danger y-btn__xs">{{ __('Clear log') }}</button>
            </form>
        @endif
    </div>

    <div class="y-table-wrap">
        <table class="y-table">
            <thead>
                <tr>
                    <th>{{ __('Image') }}</th>
                    <th>{{ __('Result') }}</th>
                    <th>{{ __('Size') }}</th>
                    <th>{{ __('Dimensions') }}</th>
                    <th>{{ __('Thumb') }}</th>
                    <th>{{ __('Source') }}</th>
                    <th>{{ __('When') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $r)
                    @php
                        $ok = $r->status == \Yurba\Cmf\Media\MediaOptimization::STATUS_OPTIMIZED;
                        $skipped = $r->status == \Yurba\Cmf\Media\MediaOptimization::STATUS_SKIPPED;
                        $color = $ok ? '#1a7f37' : ($skipped ? '#9a6700' : 'var(--y-muted, #6b7280)');
                        $icon = $ok ? 'check_circle' : ($skipped ? 'block' : 'remove');
                        $saved = $r->savingsPercent();
                    @endphp
                    <tr>
                        <td title="{{ $r->path }}"><code>{{ \Illuminate\Support\Str::afterLast($r->path, '/') }}</code></td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:6px;color:{{ $color }};font-weight:600;text-transform:capitalize">
                                {!! \Yurba\Cmf\Facades\Yurba::icon($icon, 'y-status-icon') !!}{{ $r->status }}
                            </span>
                            @if($r->reason)<div class="y-help" style="margin:2px 0 0">{{ $r->reason }}</div>@endif
                        </td>
                        <td>
                            {{ $human($r->orig_size) }}@if($ok && $r->new_size && $r->new_size != $r->orig_size) → {{ $human($r->new_size) }}@endif
                            @if($saved > 0)<span class="y-help" style="color:#1a7f37"> (−{{ $saved }}%)</span>@endif
                        </td>
                        <td>{{ $r->width && $r->height ? $r->width.'×'.$r->height : '-' }}</td>
                        <td>
                            @if($r->thumbnailed)
                                <span title="{{ __('Thumbnail generated') }}">{!! \Yurba\Cmf\Facades\Yurba::icon('done', 'y-status-icon y-status-icon--ok') !!}</span>
                            @else
                                <span title="{{ __('No thumbnail') }}">{!! \Yurba\Cmf\Facades\Yurba::icon('remove', 'y-status-icon y-status-icon--muted') !!}</span>
                            @endif
                        </td>
                        <td><span class="y-help">{{ $r->source }}</span></td>
                        <td><span class="y-help" title="{{ $r->created_at }}">{{ $r->created_at?->diffForHumans() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="y-empty-row">{{ __('No optimization events recorded yet. Upload an image to see it here.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($rows->hasPages())
        <div class="y-pagination">{{ $rows->links('yurba::pagination') }}</div>
    @endif

    <p class="y-optlog__note">
        {!! __('Every uploaded image and every image processed by :command is logged here.', ['command' => '<code>yurba:media-optimize</code>']) !!}
        @if($keep > 0)
            {!! __('The last :count events are kept (:key).', ['count' => number_format($keep, 0, '', ' '), 'key' => '<code>yurba.media.log_keep</code>']) !!}
        @else
            {!! __('All events are kept (:key).', ['key' => '<code>yurba.media.log_keep</code>']) !!}
        @endif
    </p>
</div>

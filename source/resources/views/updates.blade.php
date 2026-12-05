@php
    $handle = route('yurba.page.handle', 'updates');
    $status = $state['status'] ?? null;
    $busy = in_array($status, ['queued', 'running'], true);
    $statusLabels = [
        'queued' => __('Queued, waiting for the scheduler'),
        'running' => __('Updating…'),
        'done' => __('Updated'),
        'failed' => __('Update failed'),
    ];
@endphp

<div class="y-updates">
    <div class="y-form y-form--card">
        <dl class="y-updates__versions">
            <dt>{{ __('Installed version') }}</dt>
            <dd><code>{{ $current ?? '?' }}</code></dd>
            <dt>{{ __('Available') }}</dt>
            <dd>
                @if($blocked)
                    -
                @elseif($available)
                    <code>{{ $available['version'] }}</code>
                    @if($available['changes_url'])
                        · <a href="{{ $available['changes_url'] }}" target="_blank" rel="noopener noreferrer">{{ __('What changed') }}</a>
                    @endif
                @elseif($checkFailed)
                    {{ __('Packagist could not be reached.') }}
                @else
                    {{ __('YurbaCMF is up to date.') }}
                @endif
            </dd>
        </dl>

        @if($blocked)
            <div class="y-alert y-alert--warn">{{ $blocked }}</div>
        @elseif(! $schedulerAlive)
            <div class="y-alert y-alert--warn">
                {{ __('The scheduler is not running, so the update can\'t be applied from here. Add the Laravel scheduler to cron, or run on the server:') }}
                <code>php artisan yurba:update --now</code>
            </div>
        @endif

        @if($available && ! $blocked && ! $busy)
            <p class="y-help">{{ __('The site goes into maintenance mode for a minute or two while composer updates YurbaCMF and the migrations run. Back up the database first.') }}</p>
        @endif

        <div class="y-form__actions">
            <form method="POST" action="{{ $handle }}" class="y-inline">
                @csrf
                <input type="hidden" name="action" value="check">
                <button type="submit" class="y-btn y-btn__ghost" @disabled($busy)>{{ __('Check again') }}</button>
            </form>
            @if($available && ! $blocked)
                <form method="POST" action="{{ $handle }}" class="y-inline"
                      onsubmit="return confirm(@js(__('Update YurbaCMF to :version now?', ['version' => $available['version']])));">
                    @csrf
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="version" value="{{ $available['version'] }}">
                    <button type="submit" class="y-btn y-btn__primary" @disabled($busy || ! $schedulerAlive)>
                        {{ __('Update to :version', ['version' => $available['version']]) }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($status)
        <div class="y-form y-form--card">
            <p>
                <strong data-update-status>{{ $statusLabels[$status] ?? $status }}</strong>
                @if(! empty($state['target'])) · {{ ($state['from'] ?? '?').' → '.$state['target'] }}@endif
                @if(! empty($state['requested_by'])) · {{ $state['requested_by'] }}@endif
                @if(! empty($state['finished_at'])) · {{ date('Y-m-d H:i', (int) $state['finished_at']) }}@endif
            </p>
            <pre class="y-updates__log" data-update-log>{{ implode("\n", (array) ($state['log'] ?? [])) }}</pre>
        </div>
    @endif
</div>

@if($busy)
<script>
(function () {
    let status = document.querySelector('[data-update-status]')
    let log = document.querySelector('[data-update-log]')
    let url = @js(route('yurba.page.show', ['page' => 'updates', 'poll' => 1]))

    // 503 = maintenance mode, the update is still going; anything else not ok (401 session expired) reloads
    function poll () {
        fetch(url, {headers: {Accept: 'application/json'}, credentials: 'same-origin'})
            .then(function (r) {
                if (r.ok) {
                    return r.json()
                }
                if (r.status != 503) {
                    location.reload()
                    throw new Error('reload')
                }
                return null
            })
            .then(function (data) {
                if (!data) {
                    status.textContent = @js(__('Updating… the site is in maintenance mode'))
                } else if (data.status != 'queued' && data.status != 'running') {
                    location.reload()
                    return
                } else {
                    log.textContent = data.log.join('\n')
                    log.scrollTop = log.scrollHeight
                }
                setTimeout(poll, 3000)
            })
            .catch(function (e) {
                if (e.message != 'reload') {
                    setTimeout(poll, 3000)
                }
            })
    }

    setTimeout(poll, 3000)
})()
</script>
@endif

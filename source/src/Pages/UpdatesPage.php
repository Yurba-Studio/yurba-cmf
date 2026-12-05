<?php

namespace Yurba\Cmf\Pages;

use Illuminate\Http\Request;
use Yurba\Cmf\Facades\Yurba;
use Yurba\Cmf\Updates\UpdateChecker;
use Yurba\Cmf\Updates\Updater;

class UpdatesPage extends Page
{
    public function __construct(protected UpdateChecker $checker, protected Updater $updater)
    {
    }

    public function label(): string
    {
        return __('Updates');
    }

    public function icon(): ?string
    {
        return '<span class="material-symbols-rounded">system_update</span>';
    }

    public function group(): ?string
    {
        return 'Settings';
    }

    public function canView($user = null): bool
    {
        return app('yurba.cmf')->canManageUpdates($user);
    }

    public function render(Request $request): mixed
    {
        $state = $this->updater->state();

        if ($request->boolean('poll')) {
            return response()->json([
                'status' => $state['status'] ?? null,
                'log' => $state['log'] ?? [],
            ]);
        }

        return view('yurba::updates', [
            'current' => $this->checker->current(),
            'available' => $this->checker->blockedReason() ? null : $this->checker->available(),
            'blocked' => $this->checker->blockedReason(),
            'checkFailed' => $this->checker->latest() === null,
            'schedulerAlive' => $this->updater->schedulerAlive(),
            'state' => $state,
        ]);
    }

    public function handle(Request $request): mixed
    {
        $back = redirect()->route('yurba.page.show', $this->uriKey());

        if ($request->input('action') == 'check') {
            $this->checker->latest(true);

            return $back->with('yurba_status', __('Checked for updates.'));
        }

        abort_unless($request->input('action') == 'update', 404);

        if ($reason = $this->checker->blockedReason()) {
            return $back->with('yurba_status', $reason);
        }
        if (! $this->updater->schedulerAlive()) {
            return $back->with('yurba_status', __('The scheduler is not running, so the update can\'t be applied from here.'));
        }

        // the version the admin saw, so a release published meanwhile isn't installed unseen
        $available = $this->checker->available();
        if (! $available || $available['version'] !== $request->input('version')) {
            return $back->with('yurba_status', __('The available version has changed, check it again.'));
        }

        $user = Yurba::user();
        $by = $user->name ?? $user->email ?? null;
        if (! $this->updater->request($available['version'], is_string($by) ? $by : null)) {
            return $back->with('yurba_status', __('An update is already queued or running.'));
        }

        return $back->with('yurba_status', __('Update to :version queued, it starts within a minute.', ['version' => $available['version']]));
    }
}

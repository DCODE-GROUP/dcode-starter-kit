<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Support\DisplayTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController
{
    public function edit(Request $request): Response
    {
        return Inertia::render('Account/Profile', [
            'user' => $request->user(),
            'timezones' => array_map(
                fn (string $zone): array => ['id' => $zone, 'value' => $zone, 'label' => $zone],
                DisplayTime::zones(),
            ),
            'default_timezone' => (string) config('settings.display_timezone'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'timezone' => ['nullable', 'string', Rule::in(DisplayTime::zones())],
        ]);
        $request->user()->update($data);

        return back()->with('status', __('messages.account.saved'));
    }
}

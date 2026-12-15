<?php

declare(strict_types=1);

use App\Support\DisplayTime;
use Illuminate\Support\Carbon;
use Workbench\App\Models\User as WorkbenchUser;

beforeEach(function (): void {
    if (! class_exists('App\\Models\\User')) {
        class_alias(WorkbenchUser::class, 'App\\Models\\User');
    }

    require_once dirname(__DIR__, 2).'/resources/user-management/app/Support/DisplayTime.php';
});

it('writes times in the display timezone of the application, with or without the zone', function (): void {
    config(['settings.display_timezone' => 'Australia/Melbourne']);
    $time = Carbon::parse('2026-12-01 03:04:05', 'UTC');

    expect(DisplayTime::format($time))->toBe('01/12/2026, 14:04:05')
        ->and(DisplayTime::formatToMinute($time))->toBe('01/12/2026, 14:04')
        ->and(DisplayTime::withZone($time))->toBe('01/12/2026, 14:04 AEDT')
        ->and(DisplayTime::clock($time))->toBe('14:04')
        ->and(DisplayTime::format(null))->toBeNull()
        ->and($time->getTimezone()->getName())->toBe('UTC');
});

it('exposes the formats it writes times in', function (): void {
    expect(DisplayTime::FORMAT)->toBe('d/m/Y, H:i:s')
        ->and(DisplayTime::FORMAT_TO_MINUTE)->toBe('d/m/Y, H:i')
        ->and(DisplayTime::FORMAT_WITH_ZONE)->toBe('d/m/Y, H:i T')
        ->and(DisplayTime::FORMAT_CLOCK)->toBe('H:i');
});

it('prefers the requested zone, then the signed-in user, then the display timezone', function (): void {
    config(['settings.display_timezone' => 'Australia/Melbourne']);
    $time = Carbon::parse('2026-12-01 03:04:05', 'UTC');
    $user = new WorkbenchUser;
    $user->timezone = 'Australia/Perth';

    $this->actingAs($user);

    expect(DisplayTime::withZone($time))->toBe('01/12/2026, 11:04 AWST')
        ->and(DisplayTime::withZone($time, 'Pacific/Auckland'))->toBe('01/12/2026, 16:04 NZDT');
});

it('passes over zones that do not exist and falls back to the application timezone', function (): void {
    config(['settings.display_timezone' => 'Not/AZone', 'app.timezone' => 'UTC']);
    $user = new WorkbenchUser;
    $user->timezone = 'Mars/Olympus_Mons';

    $this->actingAs($user);

    expect(DisplayTime::zone('Nowhere/Land'))->toBe('UTC')
        ->and(DisplayTime::isZone('Australia/Melbourne'))->toBeTrue()
        ->and(DisplayTime::isZone('Melbourne'))->toBeFalse()
        ->and(DisplayTime::isZone(null))->toBeFalse();
});

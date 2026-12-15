<?php

namespace App\Support;

use App\Models\User;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;

/**
 * How the application writes a time for people to read, in one place so the same time reads the same everywhere. Times are stored and calculated
 * in the application timezone and written in the reader's: the one the time was asked for in, else the signed-in user's own, else the display
 * timezone of the application (`settings.display_timezone`). An email is written outside any request, so it is asked for in its recipient's.
 * Where a time could be misread it is written with its zone.
 */
final class DisplayTime
{
    /** A time to the second, such as 01/12/2026, 03:04:05. */
    public const string FORMAT = 'd/m/Y, H:i:s';

    /** A time to the minute, such as 01/12/2026, 03:04. */
    public const string FORMAT_TO_MINUTE = 'd/m/Y, H:i';

    /** A time to the minute with its zone, such as 01/12/2026, 14:04 AEDT. */
    public const string FORMAT_WITH_ZONE = 'd/m/Y, H:i T';

    /** The time of day alone, such as 03:04. */
    public const string FORMAT_CLOCK = 'H:i';

    /** @var list<string>|null */
    private static ?array $zones = null;

    /**
     * A time to the second, such as 01/12/2026, 03:04:05.
     */
    public static function format(?DateTimeInterface $time, ?string $timezone = null): ?string
    {
        return self::zoned($time, $timezone)?->format(self::FORMAT);
    }

    /**
     * A time to the minute, such as 01/12/2026, 03:04, for the times of a process that nobody needs to the second.
     */
    public static function formatToMinute(?DateTimeInterface $time, ?string $timezone = null): ?string
    {
        return self::zoned($time, $timezone)?->format(self::FORMAT_TO_MINUTE);
    }

    /**
     * A time to the minute with the time zone it is in, such as 01/12/2026, 14:04 AEDT, for times people act on or compare, such as when an alert began.
     */
    public static function withZone(?DateTimeInterface $time, ?string $timezone = null): ?string
    {
        return self::zoned($time, $timezone)?->format(self::FORMAT_WITH_ZONE);
    }

    /**
     * The time of day alone, such as 03:04, for a time next to one that already says which day and zone it is in.
     */
    public static function clock(?DateTimeInterface $time, ?string $timezone = null): ?string
    {
        return self::zoned($time, $timezone)?->format(self::FORMAT_CLOCK);
    }

    /**
     * Whether a name is a time zone that exists, as the zone of a user is chosen from the list of them.
     */
    public static function isZone(?string $timezone): bool
    {
        return $timezone !== null && in_array($timezone, self::zones(), true);
    }

    /**
     * The names of the time zones people may choose from.
     *
     * @return list<string>
     */
    public static function zones(): array
    {
        return self::$zones ??= DateTimeZone::listIdentifiers();
    }

    /**
     * The zone times are written in for whoever is reading now: the signed-in user's, else the application's. A zone that does not exist is passed
     * over, so a name that was removed from the list can never stop a page from showing.
     */
    public static function zone(?string $timezone = null): string
    {
        $user = Auth::user();

        foreach ([$timezone, $user instanceof User ? $user->timezone : null, config('settings.display_timezone')] as $candidate) {
            if (is_string($candidate) && self::isZone($candidate)) {
                return $candidate;
            }
        }

        return (string) config('app.timezone');
    }

    /**
     * The time in the zone, as a copy, so the time it was given is left as it was.
     */
    private static function zoned(?DateTimeInterface $time, ?string $timezone): ?CarbonImmutable
    {
        return $time === null ? null : CarbonImmutable::instance($time)->setTimezone(self::zone($timezone));
    }
}

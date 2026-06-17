<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class FutsalSchedule
{
    public const HOURLY_PRICE = 120000;

    public static function fields(): array
    {
        return ['Lapangan A', 'Lapangan B'];
    }

    public static function slots(): array
    {
        return [
            ['start' => '08:00', 'end' => '09:00'],
            ['start' => '09:00', 'end' => '10:00'],
            ['start' => '10:00', 'end' => '11:00'],
            ['start' => '11:00', 'end' => '12:00'],
            ['start' => '13:00', 'end' => '14:00'],
            ['start' => '14:00', 'end' => '15:00'],
            ['start' => '15:00', 'end' => '16:00'],
            ['start' => '16:00', 'end' => '17:00'],
            ['start' => '19:00', 'end' => '20:00'],
            ['start' => '20:00', 'end' => '21:00'],
        ];
    }

    public static function durations(): array
    {
        return [1, 2, 3, 4, 5];
    }

    public static function allowedDates(): array
    {
        $today = CarbonImmutable::today();

        return [
            $today->toDateString() => 'Hari Ini',
            $today->addDay()->toDateString() => 'Besok',
            $today->addDays(2)->toDateString() => 'Lusa',
        ];
    }

    public static function slotExists(string $startTime): bool
    {
        return collect(self::slots())->contains(fn (array $slot) => $slot['start'] === $startTime);
    }

    public static function endTimeFor(string $startTime): ?string
    {
        $slot = collect(self::slots())->first(fn (array $slot) => $slot['start'] === $startTime);

        return $slot['end'] ?? null;
    }

    public static function endTimeForDuration(string $startTime, int $durationHours): ?string
    {
        if (! in_array($durationHours, self::durations(), true) || ! self::slotExists($startTime)) {
            return null;
        }

        $endMinutes = self::toMinutes($startTime) + ($durationHours * 60);
        $closingMinutes = self::toMinutes(collect(self::slots())->last()['end']);

        if ($endMinutes > $closingMinutes) {
            return null;
        }

        return self::fromMinutes($endMinutes);
    }

    public static function coveredStarts(string $startTime, int $durationHours): array
    {
        $endTime = self::endTimeForDuration($startTime, $durationHours);

        if ($endTime === null) {
            return [];
        }

        $startMinutes = self::toMinutes($startTime);
        $endMinutes = self::toMinutes($endTime);

        return collect(self::slots())
            ->filter(fn (array $slot) => self::toMinutes($slot['start']) >= $startMinutes && self::toMinutes($slot['start']) < $endMinutes)
            ->pluck('start')
            ->all();
    }

    public static function totalPrice(int $durationHours): int
    {
        return self::HOURLY_PRICE * $durationHours;
    }

    public static function toMinutes(string $time): int
    {
        [$hour, $minute] = array_map('intval', explode(':', substr($time, 0, 5)));

        return ($hour * 60) + $minute;
    }

    public static function fromMinutes(int $minutes): string
    {
        return str_pad((string) intdiv($minutes, 60), 2, '0', STR_PAD_LEFT).':'.str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT);
    }
}

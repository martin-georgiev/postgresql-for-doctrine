<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidRangeException;

/**
 * Represents a PostgreSQL timestamp range without timezone.
 *
 * @see https://www.postgresql.org/docs/18/rangetypes.html
 * @since 3.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class TsRange extends BaseTimestampRange
{
    /**
     * A tsrange holds wall-clock times, and formatValue() writes each bound's own wall clock whatever its time zone,
     * as Doctrine's datetime types do. Comparing the instants instead would reject a valid range, or write
     * bounds PostgreSQL rejects.
     */
    protected function compareBounds(mixed $a, mixed $b): int
    {
        if (!$a instanceof \DateTimeInterface) {
            throw InvalidRangeException::forInvalidBoundType(\DateTimeInterface::class, $a);
        }

        if (!$b instanceof \DateTimeInterface) {
            throw InvalidRangeException::forInvalidBoundType(\DateTimeInterface::class, $b);
        }

        return $this->wallClock($a) <=> $this->wallClock($b);
    }

    /**
     * PHP moves a wall-clock time that the default time zone skips in spring. The offset in force before the change
     * gives the same instant the wall-clock time PostgreSQL holds.
     */
    protected static function parseValue(string $value): ?\DateTimeImmutable
    {
        $parsed = parent::parseValue($value);
        if (!$parsed instanceof \DateTimeImmutable) {
            return null;
        }

        $asWritten = new \DateTimeImmutable(self::signYearForPhpParser($value), new \DateTimeZone('UTC'));
        $wallClockFormat = 'Y-m-d H:i:s';
        if ($parsed->format($wallClockFormat) === $asWritten->format($wallClockFormat)) {
            return $parsed;
        }

        $offset = $asWritten->getTimestamp() - $parsed->getTimestamp();
        $offsetADayEarlier = $parsed->setTimestamp($parsed->getTimestamp() - 86400)->getOffset();
        if ($offset !== $offsetADayEarlier) {
            return $parsed;
        }

        return $parsed->setTimezone(new \DateTimeZone(($offset < 0 ? '-' : '+').\gmdate('H:i:s', \abs($offset))));
    }

    /**
     * A value from another time zone is moved onto the bounds' clock first, so it is still compared by its instant.
     */
    public function contains(mixed $target): bool
    {
        $bound = $this->lower ?? $this->upper;
        if ($target instanceof \DateTimeInterface && $bound instanceof \DateTimeInterface) {
            $target = \DateTimeImmutable::createFromInterface($target)->setTimezone($this->clockOf($bound));
        }

        return parent::contains($target);
    }

    /**
     * parseValue() gives a time the default time zone skips an offset of its own, while the other bound stays on the
     * default clock.
     */
    private function clockOf(\DateTimeInterface $bound): \DateTimeZone
    {
        $timeZone = $bound->getTimezone();
        $hasOnlyAnOffset = $timeZone->getLocation() === false;
        if (!$hasOnlyAnOffset) {
            return $timeZone;
        }

        $defaultTimeZone = new \DateTimeZone(\date_default_timezone_get());
        $onTheDefaultClock = new \DateTimeImmutable(self::signYearForPhpParser($bound->format('Y-m-d H:i:s.u')), $defaultTimeZone);

        $isSkippedOnTheDefaultClock = $onTheDefaultClock->getTimestamp() === $bound->getTimestamp() && $this->wallClock($onTheDefaultClock) !== $this->wallClock($bound);

        return $isSkippedOnTheDefaultClock ? $defaultTimeZone : $timeZone;
    }

    /**
     * @return array{int, int, int, int, int, int, int}
     */
    private function wallClock(\DateTimeInterface $value): array
    {
        return [
            (int) $value->format('Y'),
            (int) $value->format('n'),
            (int) $value->format('j'),
            (int) $value->format('G'),
            (int) $value->format('i'),
            (int) $value->format('s'),
            (int) $value->format('u'),
        ];
    }

    protected function formatValue(mixed $value): string
    {
        if (!$value instanceof \DateTimeInterface) {
            throw InvalidRangeException::forInvalidBoundType(\DateTimeInterface::class, $value);
        }

        return self::formatInPostgresEra($value, 'Y-m-d H:i:s.u');
    }
}

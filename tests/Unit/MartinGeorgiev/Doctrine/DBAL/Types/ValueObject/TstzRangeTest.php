<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\TstzRange;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends BaseTimestampRangeTestCase<\DateTimeInterface>
 */
final class TstzRangeTest extends BaseTimestampRangeTestCase
{
    protected function createSimpleRange(): Range
    {
        return new TstzRange(
            new \DateTimeImmutable('2023-01-01 10:00:00+00:00'),
            new \DateTimeImmutable('2023-01-01 18:00:00+00:00')
        );
    }

    protected function getExpectedSimpleRangeString(): string
    {
        return '[2023-01-01 10:00:00.000000+00:00,2023-01-01 18:00:00.000000+00:00)';
    }

    protected function createEmptyRange(): Range
    {
        return TstzRange::empty();
    }

    protected function createInfiniteRange(): Range
    {
        return TstzRange::infinite();
    }

    protected function createInclusiveRange(): Range
    {
        return new TstzRange(
            new \DateTimeImmutable('2023-01-01 10:00:00+00:00'),
            new \DateTimeImmutable('2023-01-01 18:00:00+00:00'),
            true,
            true
        );
    }

    protected function getExpectedInclusiveRangeString(): string
    {
        return '[2023-01-01 10:00:00.000000+00:00,2023-01-01 18:00:00.000000+00:00]';
    }

    protected function parseFromString(string $input): Range
    {
        return TstzRange::fromString($input);
    }

    protected function createBoundaryTestRange(): Range
    {
        return new TstzRange($this->getTestStartTime(), $this->getTestEndTime(), true, false);
    }

    protected function createRangeWithTimes(
        ?\DateTimeInterface $start,
        ?\DateTimeInterface $end,
        bool $lowerInclusive = true,
        bool $upperInclusive = false
    ): Range {
        return new TstzRange($start, $end, $lowerInclusive, $upperInclusive);
    }

    protected function getTestStartTime(): \DateTimeInterface
    {
        return new \DateTimeImmutable('2023-01-01 10:00:00+00:00');
    }

    protected function getTestEndTime(): \DateTimeInterface
    {
        return new \DateTimeImmutable('2023-01-01 18:00:00+00:00');
    }

    protected function getTimeBeforeRange(): \DateTimeInterface
    {
        return new \DateTimeImmutable('2023-01-01 09:00:00+00:00');
    }

    protected function getTimeInMiddle(): \DateTimeInterface
    {
        return new \DateTimeImmutable('2023-01-01 14:00:00+00:00');
    }

    protected function createTimeWithMicroseconds(string $timeString): \DateTimeInterface
    {
        return new \DateTimeImmutable($timeString);
    }

    protected function getTestStartTimeString(): string
    {
        return '2023-01-01 10:00:00+00:00';
    }

    protected function getTestEndTimeString(): string
    {
        return '2023-01-01 18:00:00+00:00';
    }

    protected function getExpectedFormattedRangeForAcceptingDifferentDatetimeImplementationsTest(): string
    {
        return '[2023-01-01 10:00:00.000000+00:00,2023-01-01 18:00:00.000000+00:00)';
    }

    #[Test]
    public function creates_hour_range(): void
    {
        $start = new \DateTimeImmutable('2023-01-01 14:00:00+02:00');
        $end = $start->modify('+1 hour');
        $tstzRange = new TstzRange($start, $end);

        $this->assertSame('[2023-01-01 14:00:00.000000+02:00,2023-01-01 15:00:00.000000+02:00)', (string) $tstzRange);
        $this->assertFalse($tstzRange->isEmpty());
    }

    public static function provideContainsTestCases(): \Generator
    {
        $start = new \DateTimeImmutable('2023-01-01 10:00:00+00:00');
        $end = new \DateTimeImmutable('2023-01-01 18:00:00+00:00');
        $tstzRange = new TstzRange($start, $end);

        yield 'contains value in range' => [
            $tstzRange,
            new \DateTimeImmutable('2023-01-01 14:00:00+00:00'),
            true,
        ];
        yield 'contains lower bound (inclusive)' => [$tstzRange, $start, true];
        yield 'does not contain upper bound (exclusive)' => [$tstzRange, $end, false];
        yield 'does not contain value before range' => [
            $tstzRange,
            new \DateTimeImmutable('2023-01-01 09:00:00+00:00'),
            false,
        ];
        yield 'does not contain null' => [$tstzRange, null, false];
        yield 'empty range excludes any value' => [
            TstzRange::empty(),
            new \DateTimeImmutable('2023-01-01 14:00:00+00:00'),
            false,
        ];

        $unboundedLower = new TstzRange(null, $end);
        yield 'unbounded lower contains value in range' => [
            $unboundedLower,
            new \DateTimeImmutable('2023-01-01 14:00:00+00:00'),
            true,
        ];
        yield 'unbounded lower excludes upper bound' => [$unboundedLower, $end, false];

        $unboundedUpper = new TstzRange($start, null);
        yield 'unbounded upper contains value in range' => [
            $unboundedUpper,
            new \DateTimeImmutable('2024-01-01 10:00:00+00:00'),
            true,
        ];
        yield 'unbounded upper excludes below lower' => [
            $unboundedUpper,
            new \DateTimeImmutable('2022-01-01 10:00:00+00:00'),
            false,
        ];
    }

    public static function provideFromStringTestCases(): \Generator
    {
        yield 'PostgreSQL output with a five-digit year' => [
            '["10000-01-01 10:00:00+00","10000-01-02 00:00:00+00")',
            new TstzRange(new \DateTimeImmutable('+10000-01-01 10:00:00+00:00'), new \DateTimeImmutable('+10000-01-02 00:00:00+00:00')),
        ];
        yield 'PostgreSQL output with a BC era' => [
            '["0044-03-15 10:00:00+00 BC","0044-03-16 00:00:00+00 BC")',
            new TstzRange(new \DateTimeImmutable('-0043-03-15 10:00:00+00:00'), new \DateTimeImmutable('-0043-03-16 00:00:00+00:00')),
        ];
        yield 'simple range' => [
            '[2023-01-01 10:00:00.000000+00:00,2023-01-01 18:00:00.000000+00:00)',
            new TstzRange(
                new \DateTimeImmutable('2023-01-01 10:00:00+00:00'),
                new \DateTimeImmutable('2023-01-01 18:00:00+00:00')
            ),
        ];
        yield 'inclusive range' => [
            '[2023-01-01 10:00:00.000000+00:00,2023-01-01 18:00:00.000000+00:00]',
            new TstzRange(
                new \DateTimeImmutable('2023-01-01 10:00:00+00:00'),
                new \DateTimeImmutable('2023-01-01 18:00:00+00:00'),
                true,
                true
            ),
        ];
        yield 'unbounded lower' => [
            '[,2023-01-01 18:00:00.000000+00:00)',
            new TstzRange(null, new \DateTimeImmutable('2023-01-01 18:00:00+00:00')),
        ];
        yield 'unbounded upper' => [
            '[2023-01-01 10:00:00.000000+00:00,)',
            new TstzRange(new \DateTimeImmutable('2023-01-01 10:00:00+00:00'), null),
        ];
        yield 'bounded by negative infinity' => [
            '[-infinity,2023-01-01 18:00:00.000000+00:00)',
            new TstzRange(null, new \DateTimeImmutable('2023-01-01 18:00:00+00:00'), true, false, false, true, false),
        ];
        yield 'bounded by positive infinity' => [
            '[2023-01-01 10:00:00.000000+00:00,infinity)',
            new TstzRange(new \DateTimeImmutable('2023-01-01 10:00:00+00:00'), null, true, false, false, false, true),
        ];
        yield 'empty range' => ['empty', TstzRange::empty()];
    }

    #[Test]
    public function accepts_different_timezones(): void
    {
        $start = new \DateTimeImmutable('2023-01-01 10:00:00+02:00');
        $end = new \DateTimeImmutable('2023-01-01 18:00:00-05:00');
        $tstzRange = new TstzRange($start, $end);

        $this->assertSame('[2023-01-01 10:00:00.000000+02:00,2023-01-01 18:00:00.000000-05:00)', (string) $tstzRange);
    }

    #[Test]
    public function preserves_microseconds_with_timezone(): void
    {
        $start = new \DateTimeImmutable('2023-01-01 10:00:00.123456+00:00');
        $end = new \DateTimeImmutable('2023-01-01 18:00:00.654321+00:00');
        $tstzRange = new TstzRange($start, $end);

        $this->assertSame('[2023-01-01 10:00:00.123456+00:00,2023-01-01 18:00:00.654321+00:00)', (string) $tstzRange);
    }

    #[Test]
    public function throws_exception_for_invalid_constructor_input(): void
    {
        $this->expectException(\TypeError::class);

        /* @phpstan-ignore-next-line */
        new TstzRange('invalid', new \DateTimeImmutable('2023-01-01 18:00:00+00:00'));
    }

    #[Test]
    public function formats_timestamp_with_timezone_via_to_string(): void
    {
        $tstzRange = new TstzRange(
            new \DateTimeImmutable('2023-06-15 14:30:25.123456+02:00'),
            new \DateTimeImmutable('2023-06-15 18:45:30.654321+02:00')
        );

        $this->assertSame('[2023-06-15 14:30:25.123456+02:00,2023-06-15 18:45:30.654321+02:00)', (string) $tstzRange);
    }

    #[Test]
    public function supports_timezone_comparison(): void
    {
        $utc = new \DateTimeImmutable('2023-01-01 10:00:00+00:00');
        $est = new \DateTimeImmutable('2023-01-01 05:00:00-05:00'); // Same moment as UTC
        $later = new \DateTimeImmutable('2023-01-01 15:00:00+00:00'); // Later moment

        $tstzRange = new TstzRange($utc, $later);

        // EST represents the same moment as the lower bound, so it should be contained (inclusive lower)
        $this->assertTrue($tstzRange->contains($est));
    }

    #[Test]
    public function parses_timestamp_with_timezone_strings_via_from_string(): void
    {
        $tstzRange = TstzRange::fromString('[2023-06-15 14:30:25.123456+02:00,2023-06-15 18:45:30.654321+02:00)');

        $this->assertSame('[2023-06-15 14:30:25.123456+02:00,2023-06-15 18:45:30.654321+02:00)', (string) $tstzRange);
    }

    #[Test]
    public function preserves_timezone_information(): void
    {
        $timestampWithTz = new \DateTimeImmutable('2023-01-01 10:00:00+02:00');
        $tstzRange = new TstzRange($timestampWithTz, null);

        $this->assertSame('[2023-01-01 10:00:00.000000+02:00,)', (string) $tstzRange);
    }

    #[Test]
    public function accepts_different_datetime_implementations(): void
    {
        $dateTime = new \DateTimeImmutable('2023-01-01 10:00:00+02:00');
        $dateTimeImmutable = new \DateTimeImmutable('2023-01-01 18:00:00-05:00');

        $tstzRange = new TstzRange($dateTime, $dateTimeImmutable);

        $this->assertSame('[2023-01-01 10:00:00.000000+02:00,2023-01-01 18:00:00.000000-05:00)', (string) $tstzRange);
    }

    public static function provideReversedRangeStrings(): array
    {
        return [
            'bounds a microsecond apart' => ['[2023-01-01 10:00:00.000001+00:00,2023-01-01 10:00:00+00:00]'],
            'infinite bounds' => ['[infinity,-infinity]'],
            'infinite lower bound' => ['[infinity,2023-01-01 10:00:00+00:00]'],
            'instants in reverse order whatever their wall clocks' => ['[2023-01-01 09:00:00+00:00,2023-01-01 10:00:00+02:00)'],
        ];
    }
}

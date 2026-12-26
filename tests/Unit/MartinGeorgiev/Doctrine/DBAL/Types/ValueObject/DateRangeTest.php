<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use DateTime as MutableDateTime;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\DateRange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidRangeException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends BaseRangeTestCase<\DateTimeInterface>
 */
final class DateRangeTest extends BaseRangeTestCase
{
    protected function createSimpleRange(): Range
    {
        return new DateRange(
            new \DateTimeImmutable('2023-01-01'),
            new \DateTimeImmutable('2023-12-31')
        );
    }

    protected function getExpectedSimpleRangeString(): string
    {
        return '[2023-01-01,2023-12-31)';
    }

    protected function createEmptyRange(): Range
    {
        return DateRange::empty();
    }

    protected function createInfiniteRange(): Range
    {
        return DateRange::infinite();
    }

    protected function createInclusiveRange(): Range
    {
        return new DateRange(
            new \DateTimeImmutable('2023-01-01'),
            new \DateTimeImmutable('2023-12-31'),
            true,
            true
        );
    }

    protected function getExpectedInclusiveRangeString(): string
    {
        return '[2023-01-01,2023-12-31]';
    }

    protected function parseFromString(string $input): Range
    {
        return DateRange::fromString($input);
    }

    protected function createBoundaryTestRange(): Range
    {
        return new DateRange(
            new \DateTimeImmutable('2023-01-01'),
            new \DateTimeImmutable('2023-01-10'),
            true,
            false
        );
    }

    protected function getBoundaryTestCases(): array
    {
        return [
            'contains lower bound (inclusive)' => [
                'value' => new \DateTimeImmutable('2023-01-01'),
                'expected' => true,
            ],
            'does not contain value before range' => [
                'value' => new \DateTimeImmutable('2022-12-31'),
                'expected' => false,
            ],
            'does not contain upper bound (exclusive)' => [
                'value' => new \DateTimeImmutable('2023-01-10'),
                'expected' => false,
            ],
            'contains value just before upper' => [
                'value' => new \DateTimeImmutable('2023-01-09'),
                'expected' => true,
            ],
            'does not contain value after range' => [
                'value' => new \DateTimeImmutable('2023-01-11'),
                'expected' => false,
            ],
            'contains middle value' => [
                'value' => new \DateTimeImmutable('2023-01-05'),
                'expected' => true,
            ],
        ];
    }

    protected function getComparisonTestCases(): array
    {
        return [
            'normal range should not be empty' => [
                'range' => new DateRange(
                    new \DateTimeImmutable('2023-01-01'),
                    new \DateTimeImmutable('2023-12-31')
                ),
                'expectedEmpty' => false,
            ],
            'equal bounds exclusive should be empty' => [
                'range' => new DateRange(
                    new \DateTimeImmutable('2023-06-15'),
                    new \DateTimeImmutable('2023-06-15'),
                    false,
                    false
                ),
                'expectedEmpty' => true,
            ],
            'equal bounds inclusive should not be empty' => [
                'range' => new DateRange(
                    new \DateTimeImmutable('2023-06-15'),
                    new \DateTimeImmutable('2023-06-15'),
                    true,
                    true
                ),
                'expectedEmpty' => false,
            ],
            'adjacent exclusive days should be empty' => [
                'range' => DateRange::fromString('(2024-01-01,2024-01-02)'),
                'expectedEmpty' => true,
            ],
            'two times of one day should be empty' => [
                'range' => new DateRange(
                    new \DateTimeImmutable('2024-01-01 10:00'),
                    new \DateTimeImmutable('2024-01-01 15:00')
                ),
                'expectedEmpty' => true,
            ],
            'equal infinite bounds exclusive should be empty' => [
                'range' => DateRange::fromString('[infinity,infinity)'),
                'expectedEmpty' => true,
            ],
            'equal infinite bounds inclusive should not be empty' => [
                'range' => DateRange::fromString('[infinity,infinity]'),
                'expectedEmpty' => false,
            ],
        ];
    }

    #[Test]
    public function creates_single_day_range(): void
    {
        $date = new \DateTimeImmutable('2023-06-15');
        $dateRange = DateRange::singleDay($date);

        $this->assertSame('[2023-06-15,2023-06-16)', (string) $dateRange);
        $this->assertFalse($dateRange->isEmpty());
    }

    #[Test]
    public function creates_year_range(): void
    {
        $dateRange = DateRange::year(2023);

        $this->assertSame('[2023-01-01,2024-01-01)', (string) $dateRange);
        $this->assertFalse($dateRange->isEmpty());
    }

    #[Test]
    public function creates_month_range(): void
    {
        $dateRange = DateRange::month(2023, 6);

        $this->assertSame('[2023-06-01,2023-07-01)', (string) $dateRange);
        $this->assertFalse($dateRange->isEmpty());
    }

    #[DataProvider('provideYearsThatAreNotFourDigits')]
    #[Test]
    public function creates_year_and_month_ranges_for_years_that_are_not_four_digits(int $year, string $expectedYear, string $expectedMonth): void
    {
        $this->assertSame($expectedYear, (string) DateRange::year($year));
        $this->assertSame($expectedMonth, (string) DateRange::month($year, 12));
    }

    /**
     * @return array<string, array{int, string, string}>
     */
    public static function provideYearsThatAreNotFourDigits(): array
    {
        return [
            'before the common era' => [-43, '[0044-01-01 BC,0043-01-01 BC)', '[0044-12-01 BC,0043-01-01 BC)'],
            'first year' => [1, '[0001-01-01,0002-01-01)', '[0001-12-01,0002-01-01)'],
            'two digits' => [50, '[0050-01-01,0051-01-01)', '[0050-12-01,0051-01-01)'],
            'five digits' => [10000, '[10000-01-01,10001-01-01)', '[10000-12-01,10001-01-01)'],
        ];
    }

    #[DataProvider('provideInvalidMonths')]
    #[Test]
    public function throws_exception_for_invalid_months(int $month): void
    {
        $this->expectException(InvalidRangeException::class);

        DateRange::month(2024, $month);
    }

    /**
     * @return array<string, array{int}>
     */
    public static function provideInvalidMonths(): array
    {
        return [
            'month before January' => [0],
            'month after December' => [13],
        ];
    }

    #[Test]
    public function preserves_its_bounds_when_the_given_dates_change(): void
    {
        $lower = new MutableDateTime('2023-01-01 10:00:00');
        $upper = new MutableDateTime('2023-01-05 18:00:00');
        $range = new DateRange($lower, $upper);
        $expected = (string) $range;

        $lower->modify('+1 year');
        $upper->modify('+2 years');

        $this->assertSame($expected, (string) $range);
    }

    public static function provideContainsTestCases(): \Generator
    {
        $dateRange = new DateRange(
            new \DateTimeImmutable('2023-01-01'),
            new \DateTimeImmutable('2023-12-31')
        );

        yield 'contains date in range' => [
            $dateRange,
            new \DateTimeImmutable('2023-06-15'),
            true,
        ];
        yield 'contains lower bound (inclusive)' => [
            $dateRange,
            new \DateTimeImmutable('2023-01-01'),
            true,
        ];
        yield 'does not contain upper bound (exclusive)' => [
            $dateRange,
            new \DateTimeImmutable('2023-12-31'),
            false,
        ];
        yield 'does not contain date before range' => [
            $dateRange,
            new \DateTimeImmutable('2022-12-31'),
            false,
        ];
        yield 'does not contain date after range' => [
            $dateRange,
            new \DateTimeImmutable('2024-01-01'),
            false,
        ];
        yield 'does not contain null' => [$dateRange, null, false];
        yield 'empty range excludes any value' => [
            DateRange::empty(),
            new \DateTimeImmutable('2023-06-15'),
            false,
        ];

        $unboundedLower = new DateRange(null, new \DateTimeImmutable('2023-12-31'));
        yield 'unbounded lower contains value in range' => [
            $unboundedLower,
            new \DateTimeImmutable('2023-06-15'),
            true,
        ];
        yield 'unbounded lower excludes upper bound' => [
            $unboundedLower,
            new \DateTimeImmutable('2023-12-31'),
            false,
        ];

        $unboundedUpper = new DateRange(new \DateTimeImmutable('2023-01-01'), null);
        yield 'unbounded upper contains value in range' => [
            $unboundedUpper,
            new \DateTimeImmutable('2024-06-15'),
            true,
        ];
        yield 'unbounded upper excludes below lower' => [
            $unboundedUpper,
            new \DateTimeImmutable('2022-12-31'),
            false,
        ];
        yield 'single inclusive day contains a time on that day' => [
            DateRange::fromString('[2024-01-01,2024-01-01]'),
            new \DateTimeImmutable('2024-01-01 12:00'),
            true,
        ];
        yield 'range between both infinities contains a date' => [
            DateRange::fromString('[-infinity,infinity)'),
            new \DateTimeImmutable('2023-06-15'),
            true,
        ];
        yield 'positive infinity lower bound excludes every date' => [
            DateRange::fromString('[infinity,)'),
            new \DateTimeImmutable('2023-06-15'),
            false,
        ];
        yield 'negative infinity upper bound excludes every date' => [
            DateRange::fromString('(,-infinity]'),
            new \DateTimeImmutable('2023-06-15'),
            false,
        ];
    }

    public static function provideFromStringTestCases(): \Generator
    {
        yield 'PostgreSQL output with a five-digit year' => [
            '[10000-01-01,10000-01-05)',
            new DateRange(new \DateTimeImmutable('+10000-01-01'), new \DateTimeImmutable('+10000-01-05')),
        ];
        yield 'PostgreSQL output with a BC era' => [
            '["0044-03-15 BC","0044-03-16 BC")',
            new DateRange(new \DateTimeImmutable('-0043-03-15'), new \DateTimeImmutable('-0043-03-16')),
        ];
        yield 'PostgreSQL output with a 29 February of a BC leap year' => [
            '["0001-02-29 BC","0001-03-01 BC")',
            new DateRange(new \DateTimeImmutable('+0000-02-29'), new \DateTimeImmutable('+0000-03-01')),
        ];
        yield 'simple date range' => [
            '[2023-01-01,2023-12-31)',
            new DateRange(
                new \DateTimeImmutable('2023-01-01'),
                new \DateTimeImmutable('2023-12-31')
            ),
        ];
        yield 'inclusive date range' => [
            '[2023-01-01,2023-12-31]',
            new DateRange(
                new \DateTimeImmutable('2023-01-01'),
                new \DateTimeImmutable('2023-12-31'),
                true,
                true
            ),
        ];
        yield 'unbounded lower' => [
            '[,2023-12-31)',
            new DateRange(null, new \DateTimeImmutable('2023-12-31')),
        ];
        yield 'unbounded upper' => [
            '[2023-01-01,)',
            new DateRange(new \DateTimeImmutable('2023-01-01'), null),
        ];
        yield 'bounded by negative infinity' => [
            '[-infinity,2023-12-31)',
            new DateRange(null, new \DateTimeImmutable('2023-12-31'), true, false, false, true, false),
        ];
        yield 'bounded by positive infinity' => [
            '[2023-01-01,infinity)',
            new DateRange(new \DateTimeImmutable('2023-01-01'), null, true, false, false, false, true),
        ];
        yield 'empty range' => ['empty', DateRange::empty()];
    }

    #[DataProvider('provideInfinitySpellings')]
    #[Test]
    public function parses_every_accepted_infinity_spelling(string $bound): void
    {
        $dateRange = DateRange::fromString(\sprintf('[2023-01-01,%s)', $bound));

        $this->assertSame('[2023-01-01,infinity)', (string) $dateRange);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInfinitySpellings(): array
    {
        return [
            'canonical' => ['infinity'],
            'capitalized' => ['Infinity'],
            'explicit plus' => ['+infinity'],
        ];
    }

    #[DataProvider('provideRejectedInfinityAbbreviations')]
    #[Test]
    public function throws_exception_for_a_rejected_infinity_abbreviation(string $bound): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Cannot parse range bound');

        DateRange::fromString(\sprintf('[2023-01-01,%s)', $bound));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideRejectedInfinityAbbreviations(): array
    {
        return [
            'abbreviated' => ['inf'],
            'abbreviated negative' => ['-inf'],
            'abbreviated uppercase' => ['INF'],
        ];
    }

    #[Test]
    public function throws_exception_for_invalid_lower_bound(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Lower bound must be DateTimeInterface');

        /* @phpstan-ignore-next-line Intentionally testing invalid input */
        new DateRange('invalid', new \DateTimeImmutable('2023-12-31'));
    }

    #[Test]
    public function throws_exception_for_invalid_upper_bound(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Upper bound must be DateTimeInterface');

        /* @phpstan-ignore-next-line Intentionally testing invalid input */
        new DateRange(new \DateTimeImmutable('2023-01-01'), 'invalid');
    }

    #[Test]
    public function throws_exception_for_invalid_datetime_in_comparison_via_contains(): void
    {
        $dateRange = new DateRange(
            new \DateTimeImmutable('2023-01-01'),
            new \DateTimeImmutable('2023-12-31')
        );

        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Range bound must be DateTimeInterface');

        $dateRange->contains('invalid');
    }

    #[Test]
    public function throws_exception_for_invalid_date_string_in_parse_via_from_string(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Cannot parse range bound');

        DateRange::fromString('[invalid_date,2023-12-31)');
    }

    #[Test]
    public function parses_various_date_formats_via_from_string(): void
    {
        $dateRange = DateRange::fromString('[2023-01-01,2023-12-31)');
        $this->assertSame('[2023-01-01,2023-12-31)', (string) $dateRange);

        $range2 = DateRange::fromString('[2023-12-31,2024-01-01)');
        $this->assertSame('[2023-12-31,2024-01-01)', (string) $range2);
    }

    #[Test]
    public function formats_date_values_via_to_string(): void
    {
        $dateRange = new DateRange(
            new \DateTimeImmutable('2023-06-15 14:30:00'),
            new \DateTimeImmutable('2023-06-16 20:45:00')
        );

        $this->assertSame('[2023-06-15,2023-06-16)', (string) $dateRange);
    }

    #[Test]
    public function compares_dates_with_different_times_via_is_empty(): void
    {
        $date1 = new \DateTimeImmutable('2023-06-15 10:00:00');
        $date2 = new \DateTimeImmutable('2023-06-15 20:00:00');

        // Test comparison logic through isEmpty() - more natural than reflection
        // The time of day is not part of a date, so these bounds are equal rather than reversed
        $laterTimeFirst = new DateRange($date2, $date1); // 20:00 to 10:00
        $this->assertTrue($laterTimeFirst->isEmpty());

        // Both times fall on one date, and PostgreSQL stores [2023-06-15,2023-06-15), which holds no date
        $sameDayRange = new DateRange($date1, $date2); // 10:00 to 20:00
        $this->assertTrue($sameDayRange->isEmpty());

        // When lower == upper with exclusive bounds, should be empty
        $equalExclusive = new DateRange($date1, $date1, false, false);
        $this->assertTrue($equalExclusive->isEmpty());

        // When lower == upper with inclusive bounds, should not be empty
        $equalInclusive = new DateRange($date1, $date1, true, true);
        $this->assertFalse($equalInclusive->isEmpty());
    }

    #[DataProvider('provideLeapYearTestCases')]
    #[Test]
    public function accepts_leap_year_dates(DateRange $dateRange, string $expectedString, string $description): void
    {
        $this->assertSame($expectedString, (string) $dateRange, $description);
    }

    /**
     * @return \Generator<string, array{DateRange, string, string}>
     */
    public static function provideLeapYearTestCases(): \Generator
    {
        yield 'leap year 2024' => [
            DateRange::year(2024),
            '[2024-01-01,2025-01-01)',
            'Leap year should span full year correctly',
        ];
        yield 'leap year february 2024' => [
            DateRange::month(2024, 2),
            '[2024-02-01,2024-03-01)',
            'February in leap year should span correctly',
        ];
        yield 'non-leap year february 2023' => [
            DateRange::month(2023, 2),
            '[2023-02-01,2023-03-01)',
            'February in non-leap year should span correctly',
        ];
    }

    #[DataProvider('provideEdgeCaseMonthTestCases')]
    #[Test]
    public function accepts_edge_case_month_dates(DateRange $dateRange, string $expectedString, string $description): void
    {
        $this->assertSame($expectedString, (string) $dateRange, $description);
    }

    /**
     * @return \Generator<string, array{DateRange, string, string}>
     */
    public static function provideEdgeCaseMonthTestCases(): \Generator
    {
        yield 'december crosses year boundary' => [
            DateRange::month(2023, 12),
            '[2023-12-01,2024-01-01)',
            'December should cross year boundary correctly',
        ];
        yield 'january starts year' => [
            DateRange::month(2023, 1),
            '[2023-01-01,2023-02-01)',
            'January should start year correctly',
        ];
    }

    #[DataProvider('provideInfiniteBoundsOfEitherSign')]
    #[Test]
    public function preserves_the_sign_of_an_infinite_bound(string $range): void
    {
        $this->assertSame($range, (string) $this->parseFromString($range));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInfiniteBoundsOfEitherSign(): array
    {
        return [
            'negative infinity lower bound' => ['[-infinity,infinity)'],
            'positive infinity lower bound' => ['[infinity,)'],
            'negative infinity upper bound' => ['(,-infinity]'],
            'both bounds positive infinity' => ['[infinity,infinity]'],
            'both bounds negative infinity' => ['[-infinity,-infinity]'],
        ];
    }

    public static function provideReversedRangeStrings(): array
    {
        return [
            'finite bounds' => ['[2023-12-31,2023-01-01)'],
            'infinite bounds' => ['[infinity,-infinity]'],
            'infinite lower bound' => ['[infinity,2023-01-01]'],
        ];
    }
}

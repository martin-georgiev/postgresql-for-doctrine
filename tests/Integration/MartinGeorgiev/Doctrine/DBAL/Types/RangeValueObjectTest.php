<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\DateRange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Integration\MartinGeorgiev\TestCase as BaseTestCase;

final class RangeValueObjectTest extends BaseTestCase
{
    #[DataProvider('provideRangesAndElements')]
    #[Test]
    public function returns_the_same_containment_as_postgres(string $rangeType, string $range, string $elementType, string $element, \DateTimeImmutable|float|int $phpElement): void
    {
        $row = $this->connection->fetchAssociative(
            \sprintf('SELECT CAST(:range AS %1$s) AS range, CAST(:range AS %1$s) @> CAST(:element AS %2$s) AS is_contained', $rangeType, $elementType),
            ['range' => $range, 'element' => $element]
        );
        $this->assertIsArray($row);

        $phpRange = $this->connection->convertToPHPValue($row['range'], $rangeType);
        $this->assertInstanceOf(Range::class, $phpRange);
        $this->assertSame($row['is_contained'], $phpRange->contains($phpElement));
    }

    /**
     * @return array<string, array{string, string, string, string, \DateTimeImmutable|float|int}>
     */
    public static function provideRangesAndElements(): array
    {
        return [
            'int4range, inclusive lower bound' => ['int4range', '[1,10)', 'integer', '1', 1],
            'int4range, exclusive upper bound' => ['int4range', '[1,10)', 'integer', '10', 10],
            'int4range, inclusive upper bound that postgres rewrites' => ['int4range', '[1,10]', 'integer', '10', 10],
            'int4range, below the lower bound' => ['int4range', '[1,10)', 'integer', '0', 0],
            'int4range, empty' => ['int4range', '[5,5)', 'integer', '5', 5],
            'int4range, unbounded' => ['int4range', '(,)', 'integer', '-7', -7],
            'int8range, no upper bound' => ['int8range', '[2147483648,)', 'bigint', '9223372036854775807', \PHP_INT_MAX],
            'numrange, exclusive lower bound' => ['numrange', '(1.5,10.7]', 'numeric', '1.5', 1.5],
            'numrange, inclusive upper bound' => ['numrange', '(1.5,10.7]', 'numeric', '10.7', 10.7],
            'numrange, infinite upper bound' => ['numrange', '[1,Infinity)', 'numeric', '1000000', 1_000_000],
            'numrange, infinite lower bound' => ['numrange', '[-Infinity,1)', 'numeric', '1', 1],
            'daterange, inclusive lower bound' => ['daterange', '[2024-02-29,2024-03-02)', 'date', '2024-02-29', new \DateTimeImmutable('2024-02-29')],
            'daterange, exclusive upper bound' => ['daterange', '[2024-02-29,2024-03-02)', 'date', '2024-03-02', new \DateTimeImmutable('2024-03-02')],
            'daterange, infinite upper bound' => ['daterange', '[2024-02-29,infinity)', 'date', '9999-12-31', new \DateTimeImmutable('9999-12-31')],
            'daterange, infinite lower bound' => ['daterange', '[-infinity,2024-02-29)', 'date', '2024-02-29', new \DateTimeImmutable('2024-02-29')],
            'tsrange, one microsecond before the upper bound' => ['tsrange', '[2024-01-01 09:00:00,2024-01-01 17:00:00)', 'timestamp', '2024-01-01 16:59:59.999999', new \DateTimeImmutable('2024-01-01 16:59:59.999999')],
            'tsrange, exclusive upper bound' => ['tsrange', '[2024-01-01 09:00:00,2024-01-01 17:00:00)', 'timestamp', '2024-01-01 17:00:00', new \DateTimeImmutable('2024-01-01 17:00:00')],
            'tstzrange, element in another time zone' => ['tstzrange', '[2024-01-01 09:00:00+00,2024-01-01 17:00:00+00)', 'timestamptz', '2024-01-01 18:30:00+02', new \DateTimeImmutable('2024-01-01 18:30:00+02')],
            'tstzrange, upper bound in another time zone' => ['tstzrange', '[2024-01-01 09:00:00+00,2024-01-01 17:00:00+00)', 'timestamptz', '2024-01-01 19:00:00+02', new \DateTimeImmutable('2024-01-01 19:00:00+02')],
        ];
    }

    #[DataProvider('provideRanges')]
    #[Test]
    public function returns_the_same_bounds_as_postgres(string $rangeType, string $range): void
    {
        $row = $this->connection->fetchAssociative(
            \sprintf(
                'SELECT
                    r AS range,
                    LOWER_INC(r) AS is_lower_inclusive,
                    UPPER_INC(r) AS is_upper_inclusive,
                    LOWER_INF(r) AS is_lower_unbounded,
                    UPPER_INF(r) AS is_upper_unbounded
                FROM (SELECT CAST(? AS %s) AS r) AS ranges',
                $rangeType
            ),
            [$range]
        );
        $this->assertIsArray($row);

        $phpRange = $this->connection->convertToPHPValue($row['range'], $rangeType);
        $this->assertInstanceOf(Range::class, $phpRange);

        $this->assertFalse($phpRange->isEmpty());
        $this->assertSame($row['is_lower_inclusive'], $phpRange->isLowerBracketInclusive());
        $this->assertSame($row['is_upper_inclusive'], $phpRange->isUpperBracketInclusive());
        $this->assertSame($row['is_lower_unbounded'], $phpRange->getLower() === null && !$phpRange->isLowerBoundedInfinity());
        $this->assertSame($row['is_upper_unbounded'], $phpRange->getUpper() === null && !$phpRange->isUpperBoundedInfinity());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideRanges(): array
    {
        return [
            'int4range that postgres rewrites to an exclusive upper bound' => ['int4range', '[1,10]'],
            'numrange with an inclusive upper bound' => ['numrange', '(1.5,10.7]'],
            'numrange without bounds' => ['numrange', '(,)'],
            'daterange with infinite bounds' => ['daterange', '[-infinity,infinity]'],
            'tstzrange without an upper bound' => ['tstzrange', '[2024-01-01 09:00:00+00,)'],
        ];
    }

    #[DataProvider('provideCalendarPeriods')]
    #[Test]
    public function returns_the_same_calendar_period_as_postgres(string $period, string $date): void
    {
        $day = new \DateTimeImmutable($date);
        $dateRange = match ($period) {
            'day' => DateRange::singleDay($day),
            'month' => DateRange::month((int) $day->format('Y'), (int) $day->format('n')),
            default => DateRange::year((int) $day->format('Y')),
        };

        $postgresRange = $this->connection->fetchOne(
            'SELECT DATERANGE(CAST(start AS DATE), CAST(start + CAST(:length AS INTERVAL) AS DATE)) FROM DATE_TRUNC(:period, CAST(:date AS TIMESTAMP)) AS start',
            ['period' => $period, 'length' => '1 '.$period, 'date' => $date]
        );

        $this->assertSame($postgresRange, (string) $dateRange);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideCalendarPeriods(): array
    {
        return [
            'leap day' => ['day', '2024-02-29'],
            'month of a leap day' => ['month', '2024-02-29'],
            'month that ends the year' => ['month', '2023-12-15'],
            'year' => ['year', '2024-02-29'],
        ];
    }
}

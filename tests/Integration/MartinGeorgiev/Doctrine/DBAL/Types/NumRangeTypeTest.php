<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\NumericRange as NumRangeValueObject;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class NumRangeTypeTest extends RangeTypeTestCase
{
    protected function getTypeName(): string
    {
        return 'numrange';
    }

    /**
     * @return array<string, array{NumRangeValueObject}>
     */
    public static function provideValidTransformations(): array
    {
        return [
            'simple numrange' => [new NumRangeValueObject(1.5, 10.7, false, false)],
            'numrange with inclusive bounds' => [new NumRangeValueObject(5.5, 15.7, true, true)],
            'numrange with negative values' => [new NumRangeValueObject(-100.5, 100.7, false, false)],
            'numrange with high precision' => [new NumRangeValueObject(1.123456789, 10.987654321, false, false)],
            'numrange with integers beyond float precision' => [new NumRangeValueObject(9007199254740993, 9007199254740995)],
        ];
    }

    #[DataProvider('provideInfinityAndSpecialCases')]
    #[Test]
    public function roundtrips_unbounded_and_empty_value(NumRangeValueObject $numRangeValueObject): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, $numRangeValueObject);
    }

    /**
     * @return array<string, array{NumRangeValueObject}>
     */
    public static function provideInfinityAndSpecialCases(): array
    {
        return [
            'unbounded range' => [new NumRangeValueObject(null, null, false, false)],
            'lower bounded infinity' => [new NumRangeValueObject(null, 100, true, false, false, true, false)],
            'upper bounded infinity' => [new NumRangeValueObject(0, null, true, false, false, false, true)],
            'both bounds infinity' => [new NumRangeValueObject(null, null, true, false, false, true, true)],
            'php inf constant upper' => [new NumRangeValueObject(0, INF)],
            'php inf constant lower' => [new NumRangeValueObject(-INF, 100)],
            'php inf constant both' => [new NumRangeValueObject(-INF, INF)],
            'empty range' => [NumRangeValueObject::empty()],
        ];
    }

    #[DataProvider('provideInfiniteBoundsOfEitherSign')]
    #[Test]
    public function preserves_the_sign_of_an_infinite_bound_emitted_by_postgres(string $postgresLiteral): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $result = $this->fetchConvertedValueForPostgresLiteral($typeName, $columnType, $postgresLiteral);

        $this->assertInstanceOf(NumRangeValueObject::class, $result);
        $this->assertSame($postgresLiteral, (string) $result);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInfiniteBoundsOfEitherSign(): array
    {
        return [
            'positive infinity lower bound' => ['[Infinity,)'],
            'negative infinity upper bound' => ['(,-Infinity]'],
        ];
    }

    #[DataProvider('provideBoundsBeyondFloatPrecision')]
    #[Test]
    public function preserves_the_precision_of_a_bound_emitted_by_postgres(string $postgresLiteral): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $result = $this->fetchConvertedValueForPostgresLiteral($typeName, $columnType, $postgresLiteral);

        $this->assertInstanceOf(NumRangeValueObject::class, $result);
        $this->assertSame($postgresLiteral, (string) $result);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideBoundsBeyondFloatPrecision(): array
    {
        return [
            'decimals a float cannot tell apart' => ['[12345678901234567890.1,12345678901234567890.2)'],
            'integers a float cannot tell apart' => ['[9007199254740992,9007199254740993)'],
            'decimal a float rounds' => ['[0.1000000000000000055511151231257827,1)'],
            'integer beyond the PHP integer range a float cannot hold' => ['[1,99999999999999999999)'],
        ];
    }

    /**
     * PostgreSQL orders NaN above every other numeric value, so it bounds a range rather than opening it.
     */
    #[DataProvider('provideNotANumberCases')]
    #[Test]
    public function roundtrips_not_a_number_bound(NumRangeValueObject $numRangeValueObject): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, $numRangeValueObject);
    }

    /**
     * @return array<string, array{NumRangeValueObject}>
     */
    public static function provideNotANumberCases(): array
    {
        return [
            'exclusive NaN upper bound' => [new NumRangeValueObject(1, NAN)],
            'inclusive NaN upper bound' => [new NumRangeValueObject(1, NAN, true, true)],
            'NaN lower bound with an open upper end' => [new NumRangeValueObject(NAN, null)],
            'a single NaN' => [new NumRangeValueObject(NAN, NAN, true, true)],
            'two exclusive NaN bounds are empty' => [new NumRangeValueObject(NAN, NAN)],
        ];
    }

    /**
     * @return array<string, array{string, array<int>}> [dql, expectedIds]
     */
    public static function provideOperatorScenarios(): array
    {
        return [
            'contains numrange' => ['SELECT r.id FROM '.ContainsRanges::class." r WHERE CONTAINS(r.numRange, '[2.5,8.5)') = TRUE", [1]],
        ];
    }
}

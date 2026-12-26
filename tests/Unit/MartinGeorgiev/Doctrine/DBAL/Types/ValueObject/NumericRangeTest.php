<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidRangeException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\NumericRange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends BaseRangeTestCase<float|int|numeric-string>
 */
final class NumericRangeTest extends BaseRangeTestCase
{
    protected function createSimpleRange(): Range
    {
        return new NumericRange(1.5, 10.7);
    }

    protected function getExpectedSimpleRangeString(): string
    {
        return '[1.5,10.7)';
    }

    protected function createEmptyRange(): Range
    {
        return NumericRange::empty();
    }

    protected function createInfiniteRange(): Range
    {
        return NumericRange::infinite();
    }

    protected function createInclusiveRange(): Range
    {
        return new NumericRange(1, 10, true, true);
    }

    protected function getExpectedInclusiveRangeString(): string
    {
        return '[1,10]';
    }

    protected function parseFromString(string $input): Range
    {
        return NumericRange::fromString($input);
    }

    protected function createBoundaryTestRange(): Range
    {
        return new NumericRange(1, 10, true, false); // [1, 10)
    }

    protected function getBoundaryTestCases(): array
    {
        return [
            'contains lower bound (inclusive)' => ['value' => 1, 'expected' => true],
            'does not contain value below range' => ['value' => 0, 'expected' => false],
            'does not contain upper bound (exclusive)' => ['value' => 10, 'expected' => false],
            'contains value just below upper' => ['value' => 9.9, 'expected' => true],
            'does not contain value above range' => ['value' => 11, 'expected' => false],
            'contains middle value' => ['value' => 5.5, 'expected' => true],
        ];
    }

    protected function getComparisonTestCases(): array
    {
        return [
            'normal range should not be empty' => [
                'range' => new NumericRange(5.0, 10.5),
                'expectedEmpty' => false,
            ],
            'equal bounds exclusive should be empty' => [
                'range' => new NumericRange(5.0, 5.0, false, false),
                'expectedEmpty' => true,
            ],
            'equal bounds inclusive should not be empty' => [
                'range' => new NumericRange(5.0, 5.0, true, true),
                'expectedEmpty' => false,
            ],
            'decimal bounds a float cannot tell apart should not be empty' => [
                'range' => new NumericRange('12345678901234567890.1', '12345678901234567890.2'),
                'expectedEmpty' => false,
            ],
            'integer bounds a float cannot tell apart should not be empty' => [
                'range' => new NumericRange(9007199254740992, 9007199254740993),
                'expectedEmpty' => false,
            ],
            'equal infinite bounds exclusive should be empty' => [
                'range' => NumericRange::fromString('[Infinity,Infinity)'),
                'expectedEmpty' => true,
            ],
        ];
    }

    public static function provideContainsTestCases(): \Generator
    {
        $numericRange = new NumericRange(1, 10);

        yield 'contains middle value' => [$numericRange, 5, true];
        yield 'contains lower bound' => [$numericRange, 1, true];
        yield 'excludes upper bound' => [$numericRange, 10, false];
        yield 'excludes below range' => [$numericRange, 0, false];
        yield 'excludes above range' => [$numericRange, 11, false];
        yield 'excludes null' => [$numericRange, null, false];
        yield 'empty range excludes any value' => [NumericRange::empty(), 5, false];

        $unboundedLower = new NumericRange(null, 10);
        yield 'unbounded lower contains value in range' => [$unboundedLower, 5, true];
        yield 'unbounded lower excludes upper bound' => [$unboundedLower, 10, false];

        $unboundedUpper = new NumericRange(1, null);
        yield 'unbounded upper contains value in range' => [$unboundedUpper, 100, true];
        yield 'unbounded upper excludes below lower' => [$unboundedUpper, 0, false];

        yield 'positive infinity lower bound excludes a finite value' => [NumericRange::fromString('[Infinity,)'), 5, false];
        yield 'positive infinity lower bound contains Infinity' => [NumericRange::fromString('[Infinity,)'), \INF, true];
        yield 'negative infinity upper bound excludes a finite value' => [NumericRange::fromString('(,-Infinity]'), 5, false];
        yield 'negative infinity upper bound contains -Infinity' => [NumericRange::fromString('(,-Infinity]'), -\INF, true];
        yield 'exclusive infinite upper bound excludes Infinity' => [new NumericRange(0, \INF), \INF, false];
        yield 'inclusive infinite upper bound contains Infinity' => [new NumericRange(0, \INF, true, true), \INF, true];
        yield 'inclusive negative infinite lower bound contains -Infinity' => [new NumericRange(-\INF, 0), -\INF, true];
        yield 'exclusive negative infinite lower bound excludes -Infinity' => [new NumericRange(-\INF, 0, false), -\INF, false];
        yield 'infinite upper bound contains a numeric string beyond the float range' => [new NumericRange(0, \INF), '1e999', true];
        yield 'infinite lower bound contains a negative numeric string beyond the float range' => [new NumericRange(-\INF, 0, false), '-1e999', true];
        yield 'float upper bound excludes the next integer, which a float cannot hold' => [new NumericRange(null, 9007199254740992.0, true, true), 9007199254740993, false];
        yield 'positive infinity bounds exclude a numeric string beyond the float range' => [NumericRange::fromString('[Infinity,Infinity]'), '1e999', false];
    }

    public static function provideFromStringTestCases(): \Generator
    {
        yield 'simple range' => ['[1.5,10.7)', new NumericRange(1.5, 10.7)];
        yield 'inclusive range' => ['[1,10]', new NumericRange(1, 10, true, true)];
        yield 'exclusive range' => ['(1,10)', new NumericRange(1, 10, false, false)];
        yield 'unbounded lower' => ['[,10)', new NumericRange(null, 10)];
        yield 'bounded by negative infinity' => ['[-Infinity,10)', new NumericRange(-INF, 10)];
        yield 'unbounded upper' => ['[1,)', new NumericRange(1, null)];
        yield 'bounded by positive infinity' => ['[1,Infinity)', new NumericRange(1, INF)];
        yield 'bounded by abbreviated negative infinity' => ['[-inf,10)', new NumericRange(-INF, 10)];
        yield 'bounded by abbreviated positive infinity' => ['[1,inf)', new NumericRange(1, INF)];
        yield 'integers beyond float precision' => ['[9007199254740993,9007199254740995)', new NumericRange(9007199254740993, 9007199254740995)];
        yield 'integer beyond the PHP integer range' => ['[1,100000000000000000000)', new NumericRange(1, 1.0E+20)];
        yield 'decimals beyond float precision' => ['[0.1000000000000000055511151231257827,12345678901234567890.123456789]', new NumericRange('0.1000000000000000055511151231257827', '12345678901234567890.123456789', true, true)];
        yield 'integer beyond the PHP integer range a float cannot hold' => ['[1,99999999999999999999)', new NumericRange(1, '99999999999999999999')];
        yield 'empty range' => ['empty', NumericRange::empty()];
    }

    #[Test]
    public function throws_exception_for_invalid_lower_bound(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Lower bound must be numeric');

        /* @phpstan-ignore-next-line Intentionally testing invalid input */
        new NumericRange('invalid', 10);
    }

    #[Test]
    public function throws_exception_for_invalid_upper_bound(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Upper bound must be numeric');

        /* @phpstan-ignore-next-line Intentionally testing invalid input */
        new NumericRange(1, 'invalid');
    }

    #[Test]
    public function throws_exception_for_invalid_numeric_bound_in_comparison_via_contains(): void
    {
        $numericRange = new NumericRange(1, 10);

        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Range bound must be numeric');

        $numericRange->contains('invalid');
    }

    #[Test]
    public function throws_exception_for_invalid_numeric_target_against_an_infinite_bound(): void
    {
        $numericRange = NumericRange::fromString('[Infinity,)');

        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Range bound must be numeric');

        $numericRange->contains('invalid');
    }

    #[DataProvider('provideInvalidFromStringInputs')]
    #[Test]
    public function throws_exception_for_invalid_from_string_input(string $input, string $expectedMessage): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage($expectedMessage);

        NumericRange::fromString($input);
    }

    /**
     * @return \Generator<string, array{string, string}>
     */
    public static function provideInvalidFromStringInputs(): \Generator
    {
        yield 'non-numeric value' => ['[not_numeric,10)', 'Range bound must be numeric'];
        yield 'invalid format' => ['invalid_format', 'Invalid range format'];
        yield 'missing brackets' => ['1,10', 'Invalid range format'];
    }

    #[Test]
    public function parses_integer_and_float_values_via_from_string(): void
    {
        $numericRange = NumericRange::fromString('[42,100)');
        $this->assertSame('[42,100)', (string) $numericRange);

        $range2 = NumericRange::fromString('[-123,0)');
        $this->assertSame('[-123,0)', (string) $range2);

        $range3 = NumericRange::fromString('[3.14,10)');
        $this->assertSame('[3.14,10)', (string) $range3);

        $range4 = NumericRange::fromString('[-2.5,0)');
        $this->assertSame('[-2.5,0)', (string) $range4);
    }

    #[Test]
    public function accepts_mixed_integer_and_float_values(): void
    {
        $range = new NumericRange(1, 10.5);
        $this->assertSame('[1,10.5)', (string) $range);

        $range2 = new NumericRange(1.5, 10);
        $this->assertSame('[1.5,10)', (string) $range2);
    }

    #[Test]
    public function compares_mixed_numeric_types_via_is_empty(): void
    {
        $normalRange = new NumericRange(5.0, 5.1);
        $this->assertFalse($normalRange->isEmpty());

        $equalRange = new NumericRange(5, 5.0, true, true);
        $this->assertFalse($equalRange->isEmpty());

        $equalExclusive = new NumericRange(5.0, 5.0, false, false);
        $this->assertTrue($equalExclusive->isEmpty());
    }

    #[Test]
    public function formats_numeric_values_via_to_string(): void
    {
        $range1 = new NumericRange(42, 100);
        $this->assertSame('[42,100)', (string) $range1);

        $range2 = new NumericRange(3.14, 10);
        $this->assertSame('[3.14,10)', (string) $range2);

        $range3 = new NumericRange(-2.5, 0);
        $this->assertSame('[-2.5,0)', (string) $range3);
    }

    #[DataProvider('providePhpInfConstantCases')]
    #[Test]
    public function creates_range_with_php_inf_constant(
        float|int|null $lower,
        float|int|null $upper,
        string $expectedString,
        bool $expectedLowerBoundedInfinity,
        bool $expectedUpperBoundedInfinity,
    ): void {
        $numericRange = new NumericRange($lower, $upper);

        $this->assertSame($expectedString, (string) $numericRange);
        $this->assertSame($expectedLowerBoundedInfinity, $numericRange->isLowerBoundedInfinity());
        $this->assertSame($expectedUpperBoundedInfinity, $numericRange->isUpperBoundedInfinity());
    }

    /**
     * @return \Generator<string, array{float|int|null, float|int|null, string, bool, bool}>
     */
    public static function providePhpInfConstantCases(): \Generator
    {
        yield 'upper bounded infinity' => [0, INF, '[0,Infinity)', false, true];
        yield 'lower bounded infinity' => [-INF, 100, '[-Infinity,100)', true, false];
        yield 'both bounds infinity' => [-INF, INF, '[-Infinity,Infinity)', true, true];
        yield 'lower bounded positive infinity' => [INF, null, '[Infinity,)', true, false];
        yield 'upper bounded negative infinity' => [null, -INF, '[,-Infinity)', false, true];
    }

    #[DataProvider('provideInfinitySpellings')]
    #[Test]
    public function parses_every_accepted_infinity_spelling(string $bound): void
    {
        $numericRange = NumericRange::fromString(\sprintf('[1,%s)', $bound));

        $this->assertSame('[1,Infinity)', (string) $numericRange);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInfinitySpellings(): array
    {
        return [
            'canonical' => ['Infinity'],
            'lowercase' => ['infinity'],
            'uppercase' => ['INFINITY'],
            'mixed case' => ['InFiNiTy'],
            'explicit plus' => ['+infinity'],
            'abbreviated' => ['inf'],
            'abbreviated uppercase' => ['INF'],
            'abbreviated with explicit plus' => ['+inf'],
        ];
    }

    #[DataProvider('provideNegativeInfinitySpellings')]
    #[Test]
    public function parses_every_accepted_negative_infinity_spelling(string $bound): void
    {
        $numericRange = NumericRange::fromString(\sprintf('[%s,1)', $bound));

        $this->assertSame('[-Infinity,1)', (string) $numericRange);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideNegativeInfinitySpellings(): array
    {
        return [
            'canonical' => ['-Infinity'],
            'lowercase' => ['-infinity'],
            'abbreviated' => ['-inf'],
            'abbreviated uppercase' => ['-INF'],
        ];
    }

    /**
     * PostgreSQL orders NaN above every other numeric bound instead of treating it as an open end.
     */
    #[DataProvider('provideNotANumberSpellings')]
    #[Test]
    public function parses_every_accepted_not_a_number_spelling(string $bound): void
    {
        $numericRange = NumericRange::fromString(\sprintf('[1,%s)', $bound));

        $this->assertNan($numericRange->getUpper());
        $this->assertSame('[1,NaN)', (string) $numericRange);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideNotANumberSpellings(): array
    {
        return [
            'canonical' => ['NaN'],
            'lowercase' => ['nan'],
            'uppercase' => ['NAN'],
        ];
    }

    /**
     * `numeric` reads a narrower NaN grammar than `float8` does:
     * `SELECT '-nan'::numeric` is an error while `SELECT '-nan'::float8` is not.
     */
    #[DataProvider('provideSignedNotANumberSpellings')]
    #[Test]
    public function throws_exception_for_a_signed_not_a_number_bound(string $bound): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Range bound must be numeric');

        NumericRange::fromString(\sprintf('[1,%s)', $bound));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideSignedNotANumberSpellings(): array
    {
        return [
            'negative' => ['-nan'],
            'explicitly positive' => ['+nan'],
        ];
    }

    #[Test]
    public function php_inf_constant_is_equivalent_to_infinity_flags(): void
    {
        $rangeWithInf = new NumericRange(0, INF);
        $rangeWithFlag = new NumericRange(0, null, true, false, false, false, true);

        $this->assertSame((string) $rangeWithInf, (string) $rangeWithFlag);
        $this->assertSame($rangeWithInf->isUpperBoundedInfinity(), $rangeWithFlag->isUpperBoundedInfinity());
    }

    /**
     * A bare `(string)` cast of NAN emits `NAN` and raises a PHP warning, neither of which PostgreSQL reads back.
     */
    #[Test]
    public function keeps_a_not_a_number_bound(): void
    {
        $this->assertSame('[1,NaN)', (string) new NumericRange(1, \NAN));
        $this->assertSame('[NaN,)', (string) new NumericRange(\NAN, null));
        $this->assertSame('[NaN,NaN]', (string) new NumericRange(\NAN, \NAN, true, true));
    }

    /**
     * PostgreSQL gives `numeric` a total order that puts NaN above every other value, `Infinity` included.
     * It treats NaN as equal to itself. PHP's spaceship operator returns 1 for every comparison involving NAN,
     * so the ordering has to be spelled out.
     */
    #[DataProvider('provideNotANumberOrderingCases')]
    #[Test]
    public function orders_a_not_a_number_bound_above_every_other_value(string $range, mixed $target, bool $isContained): void
    {
        $this->assertSame($isContained, NumericRange::fromString($range)->contains($target));
    }

    /**
     * @return array<string, array{string, mixed, bool}>
     */
    public static function provideNotANumberOrderingCases(): array
    {
        return [
            'exclusive NaN upper bound excludes NaN' => ['[1,NaN)', \NAN, false],
            'inclusive NaN upper bound contains NaN' => ['[1,NaN]', \NAN, true],
            'NaN upper bound contains a huge finite value' => ['[1,NaN)', 1e300, true],
            'NaN upper bound excludes a value below the lower bound' => ['[1,NaN)', 0, false],
            'NaN lower bound excludes a finite value' => ['[NaN,)', 5, false],
            'NaN lower bound contains NaN' => ['[NaN,)', \NAN, true],
            'infinite upper bound excludes NaN' => ['[1,Infinity)', \NAN, false],
            'inclusive infinite upper bound excludes NaN' => ['[1,Infinity]', \NAN, false],
            'negative infinite lower bound contains NaN' => ['[-Infinity,)', \NAN, true],
            'unbounded range contains NaN' => ['(,)', \NAN, true],
        ];
    }

    #[Test]
    public function treats_a_range_between_two_exclusive_not_a_number_bounds_as_empty(): void
    {
        $this->assertSame('empty', (string) NumericRange::fromString('[NaN,NaN)'));
        $this->assertSame('[NaN,NaN]', (string) NumericRange::fromString('[NaN,NaN]'));
    }

    /**
     * The bound is numeric, and PostgreSQL stores it. PHP casts it to INF, where an infinite bound already means an open end.
     * Reading it back as one would silently widen the range.
     */
    #[Test]
    public function throws_exception_for_an_overflowing_literal_bound(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Upper bound must be a number a PHP float can hold');

        new NumericRange(1, '1e999');
    }

    #[Test]
    public function throws_exception_for_an_overflowing_literal_when_parsing(): void
    {
        $this->expectException(InvalidRangeException::class);

        NumericRange::fromString('[1,1e999)');
    }

    #[Test]
    public function keeps_an_explicit_infinity_bound(): void
    {
        $this->assertSame('[1,Infinity)', (string) new NumericRange(1, \INF));
    }

    /**
     * PostgreSQL keeps the scale a `numeric` bound was written or computed with, so a whole number can arrive as `10.0` or `5.00`.
     */
    #[Test]
    public function parses_a_whole_number_printed_with_a_scale_as_an_integer(): void
    {
        $numericRange = NumericRange::fromString('[1.0,10.00)');

        $this->assertSame(1, $numericRange->getLower());
        $this->assertSame(10, $numericRange->getUpper());
    }

    #[Test]
    public function preserves_full_float_precision(): void
    {
        $bound = 0.30000000000000004;

        $numericRange = new NumericRange($bound, 1);

        $this->assertSame('[0.30000000000000004,1)', (string) $numericRange);
        $this->assertSame($bound, NumericRange::fromString((string) $numericRange)->getLower());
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
            'negative infinity lower bound' => ['[-Infinity,Infinity)'],
            'positive infinity lower bound' => ['[Infinity,)'],
            'negative infinity upper bound' => ['(,-Infinity]'],
            'both bounds positive infinity' => ['[Infinity,Infinity]'],
            'both bounds negative infinity' => ['[-Infinity,-Infinity]'],
        ];
    }

    public static function provideReversedRangeStrings(): array
    {
        return [
            'integer and decimal bounds' => ['[5.1,5)'],
            'negative decimal bounds a float cannot tell apart' => ['[-12345678901234567890.1,-12345678901234567890.2)'],
            'infinite bounds' => ['[Infinity,-Infinity]'],
            'infinite lower bound' => ['[Infinity,5]'],
            'NaN lower bound' => ['[NaN,5]'],
        ];
    }
}

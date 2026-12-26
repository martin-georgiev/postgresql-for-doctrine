<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidRangeException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int4Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends BaseRangeTestCase<int>
 */
final class Int4RangeTest extends BaseRangeTestCase
{
    protected function createSimpleRange(): Range
    {
        return new Int4Range(1, 1000);
    }

    protected function getExpectedSimpleRangeString(): string
    {
        return '[1,1000)';
    }

    protected function createEmptyRange(): Range
    {
        return Int4Range::empty();
    }

    protected function createInfiniteRange(): Range
    {
        return Int4Range::infinite();
    }

    protected function createInclusiveRange(): Range
    {
        return new Int4Range(1, 10, true, true);
    }

    protected function getExpectedInclusiveRangeString(): string
    {
        return '[1,10]';
    }

    protected function parseFromString(string $input): Range
    {
        return Int4Range::fromString($input);
    }

    protected function createBoundaryTestRange(): Range
    {
        return new Int4Range(1, 10, true, false); // [1, 10)
    }

    protected function getBoundaryTestCases(): array
    {
        return [
            'contains lower bound (inclusive)' => ['value' => 1, 'expected' => true],
            'does not contain value below range' => ['value' => 0, 'expected' => false],
            'does not contain upper bound (exclusive)' => ['value' => 10, 'expected' => false],
            'contains value just below upper' => ['value' => 9, 'expected' => true],
            'does not contain value above range' => ['value' => 11, 'expected' => false],
            'contains middle value' => ['value' => 5, 'expected' => true],
        ];
    }

    protected function getComparisonTestCases(): array
    {
        return [
            'normal range should not be empty' => [
                'range' => new Int4Range(5, 10),
                'expectedEmpty' => false,
            ],
            'equal bounds exclusive should be empty' => [
                'range' => new Int4Range(5, 5, false, false),
                'expectedEmpty' => true,
            ],
            'equal bounds inclusive should not be empty' => [
                'range' => new Int4Range(5, 5, true, true),
                'expectedEmpty' => false,
            ],
            'adjacent exclusive bounds should be empty' => [
                'range' => new Int4Range(1, 2, false, false),
                'expectedEmpty' => true,
            ],
            'exclusive bounds two apart should not be empty' => [
                'range' => new Int4Range(1, 3, false, false),
                'expectedEmpty' => false,
            ],
        ];
    }

    public static function provideContainsTestCases(): \Generator
    {
        $int4Range = new Int4Range(1, 10);

        yield 'contains middle value' => [$int4Range, 5, true];
        yield 'contains lower bound' => [$int4Range, 1, true];
        yield 'excludes upper bound' => [$int4Range, 10, false];
        yield 'excludes below range' => [$int4Range, 0, false];
        yield 'excludes above range' => [$int4Range, 11, false];
        yield 'excludes null' => [$int4Range, null, false];
        yield 'empty range excludes any value' => [Int4Range::empty(), 5, false];

        $unboundedLower = new Int4Range(null, 10);
        yield 'unbounded lower contains value in range' => [$unboundedLower, 5, true];
        yield 'unbounded lower excludes upper bound' => [$unboundedLower, 10, false];

        $unboundedUpper = new Int4Range(1, null);
        yield 'unbounded upper contains value in range' => [$unboundedUpper, 100, true];
        yield 'unbounded upper excludes below lower' => [$unboundedUpper, 0, false];
    }

    public static function provideFromStringTestCases(): \Generator
    {
        yield 'basic range' => ['[1,10)', new Int4Range(1, 10)];
        yield 'inclusive' => ['[1,10]', new Int4Range(1, 10, true, true)];
        yield 'exclusive' => ['(1,10)', new Int4Range(1, 10, false, false)];
        yield 'infinite lower' => ['[,10)', new Int4Range(null, 10)];
        yield 'infinite upper' => ['[1,)', new Int4Range(1, null)];
        yield 'empty' => ['empty', Int4Range::empty()];
    }

    #[DataProvider('provideNonIntegerBounds')]
    #[Test]
    public function throws_for_non_integer_bound_from_string(string $input): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Range bound must be an integer');

        Int4Range::fromString($input);
    }

    /**
     * @return \Generator<string, array{string}>
     */
    public static function provideNonIntegerBounds(): \Generator
    {
        yield 'non-numeric lower bound' => ['[abc,10)'];
        yield 'non-numeric upper bound' => ['[1,abc)'];
        yield 'decimal lower bound' => ['[1.5,10)'];
        yield 'trailing characters' => ['[10abc,20)'];
    }

    #[Test]
    public function validates_int4_bounds_for_lower(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Lower bound must be within [-2147483648, 2147483647], -2147483649 given');

        new Int4Range(-2147483649, 100);
    }

    #[Test]
    public function validates_int4_bounds_for_upper(): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Upper bound must be within [-2147483648, 2147483647], 2147483648 given');

        new Int4Range(100, 2147483648);
    }

    #[Test]
    public function allows_max_int4_values(): void
    {
        $int4Range = new Int4Range(-2147483648, 2147483647);

        $this->assertSame('[-2147483648,2147483647)', (string) $int4Range);
    }

    #[DataProvider('provideBoundedInfinityConstructorCases')]
    #[Test]
    public function throws_for_unsupported_bounded_infinity_from_constructor(
        ?int $lower,
        ?int $upper,
        bool $isLowerBracketInclusive,
        bool $isUpperBracketInclusive,
        bool $isExplicitlyEmpty,
        bool $isLowerBoundedInfinity,
        bool $isUpperBoundedInfinity,
    ): void {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Integer ranges do not have a concept of infinity');

        new Int4Range($lower, $upper, $isLowerBracketInclusive, $isUpperBracketInclusive, $isExplicitlyEmpty, $isLowerBoundedInfinity, $isUpperBoundedInfinity);
    }

    /**
     * @return \Generator<string, array{int|null, int|null, bool, bool, bool, bool, bool}>
     */
    public static function provideBoundedInfinityConstructorCases(): \Generator
    {
        yield 'lower bounded infinity' => [null, 100, true, false, false, true, false];
        yield 'upper bounded infinity' => [0, null, true, false, false, false, true];
        yield 'both bounds infinity' => [null, null, true, false, false, true, true];
    }

    #[DataProvider('provideBoundedInfinityStringCases')]
    #[Test]
    public function throws_for_unsupported_bounded_infinity_from_string(string $input): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Integer ranges do not have a concept of infinity');

        Int4Range::fromString($input);
    }

    /**
     * @return \Generator<string, array{string}>
     */
    public static function provideBoundedInfinityStringCases(): \Generator
    {
        yield 'lower bounded infinity' => ['[-infinity,100)'];
        yield 'upper bounded infinity' => ['[0,infinity)'];
        yield 'both bounds infinity' => ['[-infinity,infinity)'];
        yield 'lower bounded infinity uppercase' => ['[-INFINITY,100)'];
        yield 'upper bounded infinity uppercase' => ['[0,INFINITY)'];
        yield 'lower bounded infinity mixed case' => ['[-Infinity,100)'];
        yield 'upper bounded infinity mixed case' => ['[0,Infinity)'];
    }

    #[DataProvider('provideNumericInfinityAbbreviationCases')]
    #[Test]
    public function throws_for_numeric_infinity_abbreviation_from_string(string $input): void
    {
        $this->expectException(InvalidRangeException::class);
        $this->expectExceptionMessage('Range bound must be an integer');

        Int4Range::fromString($input);
    }

    /**
     * @return \Generator<string, array{string}>
     */
    public static function provideNumericInfinityAbbreviationCases(): \Generator
    {
        yield 'lower bounded abbreviated infinity' => ['[-inf,100)'];
        yield 'upper bounded abbreviated infinity' => ['[0,inf)'];
        yield 'upper bounded abbreviated infinity uppercase' => ['[0,INF)'];
    }

    #[Test]
    public function accepts_reversed_bounds_for_an_explicitly_empty_range(): void
    {
        $this->assertSame('empty', (string) new Int4Range(10, 1, isExplicitlyEmpty: true));
    }

    public static function provideReversedRangeStrings(): array
    {
        return [
            'inclusive lower bound' => ['[10,5)'],
            'inclusive bounds' => ['[10,5]'],
            'exclusive bounds' => ['(10,5)'],
            'bounds one apart' => ['[6,5]'],
        ];
    }
}

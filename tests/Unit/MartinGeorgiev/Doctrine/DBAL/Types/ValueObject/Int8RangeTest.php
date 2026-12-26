<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidRangeException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends BaseRangeTestCase<int>
 */
final class Int8RangeTest extends BaseRangeTestCase
{
    protected function createSimpleRange(): Range
    {
        return new Int8Range(1, 1000);
    }

    protected function getExpectedSimpleRangeString(): string
    {
        return '[1,1000)';
    }

    protected function createEmptyRange(): Range
    {
        return Int8Range::empty();
    }

    protected function createInfiniteRange(): Range
    {
        return Int8Range::infinite();
    }

    protected function createInclusiveRange(): Range
    {
        return new Int8Range(1, 10, true, true);
    }

    protected function getExpectedInclusiveRangeString(): string
    {
        return '[1,10]';
    }

    protected function parseFromString(string $input): Range
    {
        return Int8Range::fromString($input);
    }

    protected function createBoundaryTestRange(): Range
    {
        return new Int8Range(1, 10, true, false); // [1, 10)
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
                'range' => new Int8Range(5, 10),
                'expectedEmpty' => false,
            ],
            'equal bounds exclusive should be empty' => [
                'range' => new Int8Range(5, 5, false, false),
                'expectedEmpty' => true,
            ],
            'equal bounds inclusive should not be empty' => [
                'range' => new Int8Range(5, 5, true, true),
                'expectedEmpty' => false,
            ],
            'adjacent exclusive bounds should be empty' => [
                'range' => new Int8Range(1, 2, false, false),
                'expectedEmpty' => true,
            ],
            'exclusive bounds two apart should not be empty' => [
                'range' => new Int8Range(1, 3, false, false),
                'expectedEmpty' => false,
            ],
        ];
    }

    #[Test]
    public function accepts_large_values(): void
    {
        $int8Range = new Int8Range(PHP_INT_MIN, PHP_INT_MAX);

        $this->assertSame('['.PHP_INT_MIN.','.PHP_INT_MAX.')', (string) $int8Range);
        $this->assertFalse($int8Range->isEmpty());
    }

    public static function provideContainsTestCases(): \Generator
    {
        $int8Range = new Int8Range(1, 10);

        yield 'contains middle value' => [$int8Range, 5, true];
        yield 'contains lower bound' => [$int8Range, 1, true];
        yield 'excludes upper bound' => [$int8Range, 10, false];
        yield 'excludes below range' => [$int8Range, 0, false];
        yield 'excludes above range' => [$int8Range, 11, false];
        yield 'excludes null' => [$int8Range, null, false];
        yield 'empty range excludes any value' => [Int8Range::empty(), 5, false];

        $unboundedLower = new Int8Range(null, 10);
        yield 'unbounded lower contains value in range' => [$unboundedLower, 5, true];
        yield 'unbounded lower excludes upper bound' => [$unboundedLower, 10, false];

        $unboundedUpper = new Int8Range(1, null);
        yield 'unbounded upper contains value in range' => [$unboundedUpper, 100, true];
        yield 'unbounded upper excludes below lower' => [$unboundedUpper, 0, false];
    }

    public static function provideFromStringTestCases(): \Generator
    {
        yield 'basic range' => ['[1,10)', new Int8Range(1, 10)];
        yield 'inclusive' => ['[1,10]', new Int8Range(1, 10, true, true)];
        yield 'exclusive' => ['(1,10)', new Int8Range(1, 10, false, false)];
        yield 'infinite lower' => ['[,10)', new Int8Range(null, 10)];
        yield 'infinite upper' => ['[1,)', new Int8Range(1, null)];
        yield 'empty' => ['empty', Int8Range::empty()];
        yield 'large values' => ['['.PHP_INT_MIN.','.PHP_INT_MAX.')', new Int8Range(PHP_INT_MIN, PHP_INT_MAX)];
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

        new Int8Range($lower, $upper, $isLowerBracketInclusive, $isUpperBracketInclusive, $isExplicitlyEmpty, $isLowerBoundedInfinity, $isUpperBoundedInfinity);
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

        Int8Range::fromString($input);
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

        Int8Range::fromString($input);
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

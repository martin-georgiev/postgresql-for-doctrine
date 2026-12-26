<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidMultirangeException;

/**
 * Abstract base for PostgreSQL multirange value objects.
 *
 * A multirange is an ordered list of non-overlapping, non-adjacent ranges.
 * PostgreSQL format: {[1,3),[7,10)} or {} for empty.
 *
 * @template R of Range
 *
 * @phpstan-consistent-constructor
 *
 * @since 4.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
abstract class Multirange implements \Stringable
{
    /**
     * @param R[] $ranges
     */
    public function __construct(
        protected readonly array $ranges = [],
    ) {
        foreach ($ranges as $range) {
            if (!$range instanceof (static::getRangeClass())) {
                throw InvalidMultirangeException::forInvalidRangeType($range);
            }
        }
    }

    public function __toString(): string
    {
        if ($this->ranges === []) {
            return '{}';
        }

        return '{'.\implode(',', \array_map(static fn (Range $range): string => (string) $range, $this->ranges)).'}';
    }

    /**
     * @return R[]
     */
    public function getRanges(): array
    {
        return $this->ranges;
    }

    public function isEmpty(): bool
    {
        return $this->ranges === [];
    }

    public static function fromString(string $value): static
    {
        $value = \trim($value);

        if ($value === '{}') {
            return new static([]);
        }

        if (!\str_starts_with($value, '{') || !\str_ends_with($value, '}')) {
            throw InvalidMultirangeException::forInvalidFormat($value);
        }

        $inner = \substr($value, 1, -1);
        $ranges = static::splitRanges($inner);

        /** @var R[] $parsedRanges */
        $parsedRanges = \array_map(static::parseRange(...), $ranges);

        return new static($parsedRanges);
    }

    /**
     * Split the inner multirange string into individual range strings.
     * Handles both formats: "[1,3),[7,10)" and "empty,[7,10)".
     *
     * @return string[]
     */
    protected static function splitRanges(string $inner): array
    {
        $ranges = [];
        $depth = 0;
        $current = '';

        for ($i = 0, $len = \strlen($inner); $i < $len; $i++) {
            $char = $inner[$i];

            if ($char === '[' || $char === '(') {
                $depth++;
                $current .= $char;
            } elseif ($char === ']' || $char === ')') {
                $depth--;
                $current .= $char;
            } elseif ($char === ',' && $depth === 0) {
                $trimmedRange = \trim($current);
                if ($trimmedRange === '') {
                    throw InvalidMultirangeException::forEmptyRangeSegment($inner);
                }

                $ranges[] = $trimmedRange;
                $current = '';
            } else {
                $current .= $char;
            }
        }

        if ($depth !== 0) {
            throw InvalidMultirangeException::forUnbalancedBrackets($inner);
        }

        $trimmedRange = \trim($current);
        if ($trimmedRange === '') {
            throw InvalidMultirangeException::forEmptyRangeSegment($inner);
        }

        $ranges[] = $trimmedRange;

        return $ranges;
    }

    /**
     * @return class-string<R>
     */
    abstract protected static function getRangeClass(): string;

    /**
     * @return R
     */
    protected static function parseRange(string $rangeString): Range
    {
        return (static::getRangeClass())::fromString($rangeString);
    }
}

<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\Traits\PostgresEraConversionTrait;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidRangeException;

/**
 * @extends Range<\DateTimeInterface>
 *
 * @since 3.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
abstract class BaseTimestampRange extends Range
{
    use PostgresEraConversionTrait;

    public function __construct(
        ?\DateTimeInterface $lower,
        ?\DateTimeInterface $upper,
        bool $isLowerBracketInclusive = true,
        bool $isUpperBracketInclusive = false,
        bool $isExplicitlyEmpty = false,
        bool $isLowerBoundedInfinity = false,
        bool $isUpperBoundedInfinity = false,
        bool $isLowerInfinityNegative = true,
        bool $isUpperInfinityNegative = false,
    ) {
        $lower = !$lower instanceof \DateTimeInterface || $lower instanceof \DateTimeImmutable ? $lower : \DateTimeImmutable::createFromInterface($lower);
        $upper = !$upper instanceof \DateTimeInterface || $upper instanceof \DateTimeImmutable ? $upper : \DateTimeImmutable::createFromInterface($upper);

        parent::__construct($lower, $upper, $isLowerBracketInclusive, $isUpperBracketInclusive, $isExplicitlyEmpty, $isLowerBoundedInfinity, $isUpperBoundedInfinity, $isLowerInfinityNegative, $isUpperInfinityNegative);
    }

    protected function compareBounds(mixed $a, mixed $b): int
    {
        if (!$a instanceof \DateTimeInterface) {
            throw InvalidRangeException::forInvalidBoundType(\DateTimeInterface::class, $a);
        }

        if (!$b instanceof \DateTimeInterface) {
            throw InvalidRangeException::forInvalidBoundType(\DateTimeInterface::class, $b);
        }

        $timestampComparison = $a->getTimestamp() <=> $b->getTimestamp();
        if ($timestampComparison !== 0) {
            return $timestampComparison;
        }

        // PHP's getTimestamp() only returns seconds, so we need to separate the microsecond comparison.
        return (int) $a->format('u') <=> (int) $b->format('u');
    }

    protected static function parseValue(string $value): ?\DateTimeImmutable
    {
        if (static::isInfinityString($value)) {
            return null;
        }

        try {
            return new \DateTimeImmutable(self::signYearForPhpParser($value));
        } catch (\Exception $exception) {
            throw InvalidRangeException::forUnparsableBound($value, $exception);
        }
    }
}

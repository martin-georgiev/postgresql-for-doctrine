<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions;

use MartinGeorgiev\Utils\OffendingValue;

/**
 * Thrown when an Interval cannot be built from a string.
 *
 * @since 4.8
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidIntervalException extends \InvalidArgumentException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forEmptyValue(mixed $value): self
    {
        return self::create('Interval value must be a non-empty string, %s given', $value);
    }

    public static function forInvalidFormat(mixed $value): self
    {
        return self::create('Cannot parse interval string: %s', $value);
    }

    public static function forInvalidIso8601Format(mixed $value): self
    {
        return self::create('Invalid ISO 8601 interval string: %s', $value);
    }

    public static function forOutOfRangeAmount(mixed $value): self
    {
        return self::create('Interval amount is out of range: %s', $value);
    }

    public static function forUnsupportedInfinity(mixed $value): self
    {
        return self::create('Infinite intervals cannot be represented by DateInterval, %s given', $value);
    }
}

<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions;

use MartinGeorgiev\Utils\OffendingValue;

/**
 * Exception thrown when creating or manipulating Circle value objects with invalid data.
 *
 * @since 4.5
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidCircleException extends \InvalidArgumentException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidFormat(string $value, string $expectedPattern, ?\Throwable $throwable = null): self
    {
        return new self(\sprintf(
            'Invalid circle format. Expected format matching %s, got: %s',
            \var_export($expectedPattern, true),
            OffendingValue::describe($value)
        ), 0, $throwable);
    }

    public static function forNegativeRadius(float $radius): self
    {
        return self::create('Circle radius must be non-negative, %s given', $radius);
    }
}

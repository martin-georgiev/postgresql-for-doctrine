<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions;

use MartinGeorgiev\Utils\OffendingValue;

/**
 * Exception thrown when creating or manipulating Multirange value objects with invalid data.
 *
 * @since 4.9
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidMultirangeException extends \InvalidArgumentException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidFormat(mixed $value): self
    {
        return self::create('Invalid multirange format: %s', $value);
    }

    public static function forEmptyRangeSegment(mixed $value): self
    {
        return self::create('Invalid multirange format, it holds an empty range segment: %s', $value);
    }

    public static function forUnbalancedBrackets(mixed $value): self
    {
        return self::create('Invalid multirange format, its brackets are unbalanced: %s', $value);
    }

    public static function forInvalidRangeType(mixed $value): self
    {
        return self::create('A multirange must hold only ranges of its own type, %s given', $value);
    }
}

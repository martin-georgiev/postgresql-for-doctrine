<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 4.6
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidEnumForDatabaseException extends ConversionException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidType(mixed $value): self
    {
        return self::create('Database value must be a BackedEnum instance, %s given', $value);
    }

    public static function forWrongEnumClass(\BackedEnum $backedEnum, string $expectedClass): self
    {
        return self::create('Expected an instance of '.$expectedClass.', got %s', $backedEnum);
    }
}

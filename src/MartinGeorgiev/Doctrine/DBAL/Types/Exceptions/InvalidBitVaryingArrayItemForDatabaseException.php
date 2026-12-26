<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 4.5
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidBitVaryingArrayItemForDatabaseException extends ConversionException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidFormat(mixed $value): self
    {
        return self::create('Invalid bit varying string format in array, only "0" and "1" characters are allowed: %s', $value);
    }
}

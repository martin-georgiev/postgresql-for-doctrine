<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 3.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidRangeForPHPException extends ConversionException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidType(mixed $value): self
    {
        return self::create('Invalid database value type for range conversion. Expected string, %s given', $value);
    }

    public static function forInvalidFormat(string $value): self
    {
        return self::create('Invalid range format from database: %s', $value);
    }
}

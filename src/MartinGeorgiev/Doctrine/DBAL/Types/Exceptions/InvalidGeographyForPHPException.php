<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 3.5
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidGeographyForPHPException extends ConversionException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidType(mixed $value): self
    {
        return self::create('Database value must be a string, %s given', $value);
    }

    public static function forInvalidFormat(mixed $value): self
    {
        return self::create('Invalid Geography value object format: %s', $value);
    }
}

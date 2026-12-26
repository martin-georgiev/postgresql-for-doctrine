<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 3.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidRangeForDatabaseException extends ConversionException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidType(mixed $value, string $expectedClass = Range::class): self
    {
        return self::create('Database value must be a '.$expectedClass.' object, %s given', $value);
    }

    public static function forInvalidFormat(string $value): self
    {
        return self::create('Invalid range format: %s', $value);
    }
}

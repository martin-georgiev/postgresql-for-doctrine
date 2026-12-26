<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 4.4
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidTimestampTzArrayItemForDatabaseException extends ConversionException
{
    public static function forInvalidType(mixed $value): self
    {
        return new self(\sprintf('Array values must be instances of DateTimeInterface, %s given', OffendingValue::describe($value)));
    }
}

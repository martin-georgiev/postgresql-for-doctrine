<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Multirange;
use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 4.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidMultirangeForDatabaseException extends ConversionException
{
    private static function create(string $message, mixed $value): self
    {
        return new self(\sprintf($message, OffendingValue::describe($value)));
    }

    public static function forInvalidType(mixed $value, string $expectedClass = Multirange::class): self
    {
        return self::create('Invalid PHP value type for multirange conversion. Expected '.$expectedClass.' instance, %s given', $value);
    }
}

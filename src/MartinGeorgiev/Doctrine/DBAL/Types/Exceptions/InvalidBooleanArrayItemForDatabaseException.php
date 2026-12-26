<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;

/**
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidBooleanArrayItemForDatabaseException extends ConversionException
{
    public static function forInvalidType(mixed $value): self
    {
        $type = \is_object($value) ? $value::class : (\is_scalar($value) ? \var_export($value, true) : 'a nested array or a resource');

        return new self(\sprintf('Array items must be booleans, nulls, 0, 1 or boolean strings, %s given', $type));
    }
}

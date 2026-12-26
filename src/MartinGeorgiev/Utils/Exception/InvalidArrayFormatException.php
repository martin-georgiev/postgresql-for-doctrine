<?php

declare(strict_types=1);

namespace MartinGeorgiev\Utils\Exception;

use MartinGeorgiev\Utils\OffendingValue;

/**
 * @since 3.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidArrayFormatException extends \InvalidArgumentException
{
    public static function multiDimensionalArrayNotSupported(): self
    {
        return new self('Only single-dimensioned arrays are supported');
    }

    public static function forUnsupportedItemType(mixed $value): self
    {
        return new self(\sprintf('Array items must be scalars, nulls, backed enums or \Stringable objects, %s given', OffendingValue::describe($value)));
    }

    public static function invalidFormat(string $details = ''): self
    {
        $message = 'Invalid array format';
        if ($details !== '') {
            $message .= ': '.$details;
        }

        return new self($message);
    }
}

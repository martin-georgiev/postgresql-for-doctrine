<?php

declare(strict_types=1);

namespace MartinGeorgiev\Utils\Exception;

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
        // Dumping the item would walk its whole object graph, which for an entity reaches the connection credentials
        $type = \is_object($value) ? $value::class : 'resource';

        return new self(\sprintf('Array items must be scalars, nulls, backed enums or \Stringable objects, %s given', $type));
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

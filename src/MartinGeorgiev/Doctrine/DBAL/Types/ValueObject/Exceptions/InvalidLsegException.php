<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions;

use MartinGeorgiev\Utils\OffendingValue;

/**
 * Exception thrown when creating or manipulating Lseg value objects with invalid data.
 *
 * @since 4.5
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidLsegException extends \InvalidArgumentException
{
    public static function forInvalidFormat(string $value, string $expectedPattern): self
    {
        return new self(\sprintf(
            'Invalid lseg format. Expected format matching %s, got: %s',
            \var_export($expectedPattern, true),
            OffendingValue::describe($value)
        ));
    }
}

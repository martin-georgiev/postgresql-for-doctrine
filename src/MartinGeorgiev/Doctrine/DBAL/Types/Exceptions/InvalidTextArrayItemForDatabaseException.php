<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\Exceptions;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Utils\Exception\InvalidArrayFormatException;

/**
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class InvalidTextArrayItemForDatabaseException extends ConversionException
{
    public static function forInvalidFormat(InvalidArrayFormatException $invalidArrayFormatException): self
    {
        return new self($invalidArrayFormatException->getMessage(), 0, $invalidArrayFormatException);
    }
}

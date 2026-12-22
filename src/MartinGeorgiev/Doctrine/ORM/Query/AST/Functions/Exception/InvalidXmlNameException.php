<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception;

/**
 * Extends \InvalidArgumentException because this is a malformed-DQL error raised while parsing,
 * not a per-value conversion failure.
 *
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class InvalidXmlNameException extends \InvalidArgumentException
{
    public static function forEmptyName(string $functionName): self
    {
        return new self(\sprintf('%s() requires non-empty element and attribute names', $functionName));
    }

    public static function forTooLongName(string $functionName, string $name, int $maximumBytes): self
    {
        return new self(\sprintf(
            '%s() accepts element and attribute names of up to %d bytes because PostgreSQL truncates longer identifiers, %s given',
            $functionName,
            $maximumBytes,
            \var_export($name, true)
        ));
    }
}

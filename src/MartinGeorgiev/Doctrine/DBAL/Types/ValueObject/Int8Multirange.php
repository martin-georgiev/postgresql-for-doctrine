<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

/**
 * Represents a PostgreSQL INT8MULTIRANGE value.
 *
 * @extends Multirange<Int8Range>
 *
 * @see https://www.postgresql.org/docs/18/rangetypes.html
 * @since 4.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class Int8Multirange extends Multirange
{
    protected static function getRangeClass(): string
    {
        return Int8Range::class;
    }
}

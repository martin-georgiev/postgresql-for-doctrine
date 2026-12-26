<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types;

use MartinGeorgiev\Doctrine\DBAL\Type;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Multirange as Int8MultirangeValueObject;

/**
 * Implementation of PostgreSQL INT8MULTIRANGE data type.
 *
 * @see https://www.postgresql.org/docs/18/rangetypes.html
 * @since 4.3
 *
 * @phpstan-extends BaseMultirangeType<Int8MultirangeValueObject>
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class Int8Multirange extends BaseMultirangeType
{
    /**
     * @var string
     */
    protected const TYPE_NAME = Type::INT8MULTIRANGE;

    protected function getValueObjectClass(): string
    {
        return Int8MultirangeValueObject::class;
    }

    protected function createFromString(string $value): Int8MultirangeValueObject
    {
        return Int8MultirangeValueObject::fromString($value);
    }
}

<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types;

use MartinGeorgiev\Doctrine\DBAL\Type;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\TstzRange as TstzRangeValueObject;

/**
 * Implementation of PostgreSQL TSTZRANGE type.
 *
 * @extends BaseRangeType<TstzRangeValueObject>
 *
 * @see https://www.postgresql.org/docs/18/rangetypes.html
 * @since 3.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class TstzRange extends BaseRangeType
{
    /**
     * @var string
     */
    protected const TYPE_NAME = Type::TSTZRANGE;

    protected function getValueObjectClass(): string
    {
        return TstzRangeValueObject::class;
    }

    protected function createFromString(string $value): Range
    {
        return TstzRangeValueObject::fromString($value);
    }
}

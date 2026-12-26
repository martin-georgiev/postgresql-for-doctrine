<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types;

use MartinGeorgiev\Doctrine\DBAL\Type;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\NumericRange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Range;

/**
 * Implementation of PostgreSQL NUMRANGE type.
 *
 * @extends BaseRangeType<NumericRange>
 *
 * @see https://www.postgresql.org/docs/18/rangetypes.html
 * @since 3.3
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class NumRange extends BaseRangeType
{
    /**
     * @var string
     */
    protected const TYPE_NAME = Type::NUMRANGE;

    protected function getValueObjectClass(): string
    {
        return NumericRange::class;
    }

    protected function createFromString(string $value): Range
    {
        return NumericRange::fromString($value);
    }
}

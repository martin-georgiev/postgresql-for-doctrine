<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL NUM_NULLS().
 *
 * Returns the number of null arguments.
 *
 * @see https://www.postgresql.org/docs/18/functions-comparison.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT NUM_NULLS(e.text1, e.integer1) FROM Entity e"
 */
class NumNulls extends BaseVariadicFunction
{
    protected function getNodeMappingPattern(): array
    {
        return ['NewValue'];
    }

    protected function getFunctionName(): string
    {
        return 'num_nulls';
    }

    protected function getMinArgumentCount(): int
    {
        return 1;
    }

    protected function getMaxArgumentCount(): int
    {
        return PHP_INT_MAX;
    }
}

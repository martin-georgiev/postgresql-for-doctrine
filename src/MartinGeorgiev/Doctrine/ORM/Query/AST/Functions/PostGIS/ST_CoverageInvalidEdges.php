<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_CoverageInvalidEdges().
 *
 * Returns the edges that keep each polygon from forming a valid coverage with the others, or NULL when there are none.
 *
 * @see https://postgis.net/docs/ST_CoverageInvalidEdges.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_COVERAGEINVALIDEDGES(g.geometry)) FROM Entity g"
 * @example Using it in DQL with tolerance: "SELECT OVER(ST_COVERAGEINVALIDEDGES(g.geometry, 0.5)) FROM Entity g"
 */
class ST_CoverageInvalidEdges extends BaseVariadicFunction implements WindowFunction
{
    protected function getNodeMappingPattern(): array
    {
        return ['StringPrimary,SimpleArithmeticExpression'];
    }

    protected function getFunctionName(): string
    {
        return 'ST_CoverageInvalidEdges';
    }

    protected function getMinArgumentCount(): int
    {
        return 1;
    }

    protected function getMaxArgumentCount(): int
    {
        return 2;
    }
}

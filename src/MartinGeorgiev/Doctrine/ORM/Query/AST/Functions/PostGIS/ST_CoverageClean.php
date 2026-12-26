<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_CoverageClean().
 *
 * Returns each polygon of a coverage with the overlaps between the polygons repaired, and the gaps up to the given width closed (none by default).
 *
 * @see https://postgis.net/docs/ST_CoverageClean.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_COVERAGECLEAN(g.geometry)) FROM Entity g"
 * @example Using it in DQL with gap width, snapping distance and merge strategy: "SELECT OVER(ST_COVERAGECLEAN(g.geometry, 1, -1, 'MERGE_MIN_AREA')) FROM Entity g"
 */
class ST_CoverageClean extends BaseVariadicFunction implements WindowFunction
{
    protected function getNodeMappingPattern(): array
    {
        return ['StringPrimary,SimpleArithmeticExpression,SimpleArithmeticExpression,StringPrimary'];
    }

    protected function getFunctionName(): string
    {
        return 'ST_CoverageClean';
    }

    protected function getMinArgumentCount(): int
    {
        return 1;
    }

    protected function getMaxArgumentCount(): int
    {
        return 4;
    }
}

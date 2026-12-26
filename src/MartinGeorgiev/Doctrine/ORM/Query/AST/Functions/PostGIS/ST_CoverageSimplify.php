<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunctionWithOptionalBooleanLastArgument;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_CoverageSimplify().
 *
 * Returns each polygon of a coverage with its edges simplified, keeping the edges shared between polygons identical.
 *
 * @see https://postgis.net/docs/ST_CoverageSimplify.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry, 10)) FROM Entity g"
 * @example Using it in DQL without boundary simplification: "SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry, 10, 'false')) FROM Entity g"
 */
class ST_CoverageSimplify extends BaseVariadicFunctionWithOptionalBooleanLastArgument implements WindowFunction
{
    protected function getNodeMappingPattern(): array
    {
        return [
            'StringPrimary,SimpleArithmeticExpression,StringPrimary',
            'StringPrimary,SimpleArithmeticExpression',
        ];
    }

    protected function getFunctionName(): string
    {
        return 'ST_CoverageSimplify';
    }

    protected function getMinArgumentCount(): int
    {
        return 2;
    }

    protected function getMaxArgumentCount(): int
    {
        return 3;
    }
}

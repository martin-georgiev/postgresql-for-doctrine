<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_ClusterDBSCAN().
 *
 * Returns the number of the cluster each geometry falls in by the DBSCAN algorithm, or NULL for a geometry in none.
 *
 * @see https://postgis.net/docs/ST_ClusterDBSCAN.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_CLUSTERDBSCAN(g.geometry, 50, 5)) FROM Entity g"
 */
class ST_ClusterDBSCAN extends BaseVariadicFunction implements WindowFunction
{
    protected function getNodeMappingPattern(): array
    {
        return ['StringPrimary,SimpleArithmeticExpression,SimpleArithmeticExpression'];
    }

    protected function getFunctionName(): string
    {
        return 'ST_ClusterDBSCAN';
    }

    protected function getMinArgumentCount(): int
    {
        return 3;
    }

    protected function getMaxArgumentCount(): int
    {
        return 3;
    }
}

<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_ClusterWithinWin().
 *
 * Returns the number of the cluster each geometry falls in, where each geometry is within the distance of another one in its cluster.
 *
 * @see https://postgis.net/docs/ST_ClusterWithinWin.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_CLUSTERWITHINWIN(g.geometry, 100)) FROM Entity g"
 */
class ST_ClusterWithinWin extends BaseVariadicFunction implements WindowFunction
{
    protected function getNodeMappingPattern(): array
    {
        return ['StringPrimary,SimpleArithmeticExpression'];
    }

    protected function getFunctionName(): string
    {
        return 'ST_ClusterWithinWin';
    }

    protected function getMinArgumentCount(): int
    {
        return 2;
    }

    protected function getMaxArgumentCount(): int
    {
        return 2;
    }
}

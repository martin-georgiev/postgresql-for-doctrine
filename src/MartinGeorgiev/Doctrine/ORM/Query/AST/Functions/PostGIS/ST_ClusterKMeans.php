<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_ClusterKMeans().
 *
 * Returns the number of the cluster each geometry falls in by the k-means algorithm, with an optional maximum cluster radius.
 *
 * @see https://postgis.net/docs/ST_ClusterKMeans.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_CLUSTERKMEANS(g.geometry, 5)) FROM Entity g"
 * @example Using it in DQL with maximum radius: "SELECT OVER(ST_CLUSTERKMEANS(g.geometry, 5, 1000)) FROM Entity g"
 */
class ST_ClusterKMeans extends BaseVariadicFunction implements WindowFunction
{
    protected function getNodeMappingPattern(): array
    {
        return ['StringPrimary,SimpleArithmeticExpression,SimpleArithmeticExpression'];
    }

    protected function getFunctionName(): string
    {
        return 'ST_ClusterKMeans';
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

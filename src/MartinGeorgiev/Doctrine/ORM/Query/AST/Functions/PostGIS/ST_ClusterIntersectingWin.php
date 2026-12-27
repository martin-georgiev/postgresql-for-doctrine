<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WindowFunction;

/**
 * Implementation of PostGIS ST_ClusterIntersectingWin().
 *
 * Returns the number of the cluster each geometry falls in, where a cluster is a set of connected geometries.
 *
 * @see https://postgis.net/docs/ST_ClusterIntersectingWin.html
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT OVER(ST_CLUSTERINTERSECTINGWIN(g.geometry)) FROM Entity g"
 */
class ST_ClusterIntersectingWin extends BaseFunction implements WindowFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('ST_ClusterIntersectingWin(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

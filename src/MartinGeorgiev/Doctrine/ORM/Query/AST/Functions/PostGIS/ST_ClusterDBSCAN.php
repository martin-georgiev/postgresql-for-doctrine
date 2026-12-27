<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;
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
class ST_ClusterDBSCAN extends BaseFunction implements WindowFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('ST_ClusterDBSCAN(%s, %s, %s)');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('SimpleArithmeticExpression');
        $this->addNodeMapping('SimpleArithmeticExpression');
    }
}

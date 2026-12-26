<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseAggregateFunction;

/**
 * Implementation of PostGIS ST_Extent().
 *
 * Aggregates geometries into the 2D bounding box (box2d) that contains all of them.
 *
 * @see https://postgis.net/docs/ST_Extent.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_EXTENT(g.geometry) FROM Entity g"
 * @example Using it in DQL to read a bound: "SELECT ST_XMIN(ST_EXTENT(g.geometry)) FROM Entity g"
 */
class ST_Extent extends BaseAggregateFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('ST_Extent(%s%s%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

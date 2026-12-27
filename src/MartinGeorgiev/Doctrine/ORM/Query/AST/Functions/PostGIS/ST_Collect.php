<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseAggregateOrDyadicFunction;

/**
 * Implementation of PostGIS ST_Collect().
 *
 * Collects two geometries, or the geometries of all rows, into a geometry collection.
 * Useful for grouping multiple geometries together.
 *
 * @see https://postgis.net/docs/ST_Collect.html
 * @since 3.5
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_COLLECT(g.geometry1, g.geometry2) FROM Entity g"
 * @example Using it in DQL as an aggregate: "SELECT ST_COLLECT(g.geometry) FROM Entity g"
 */
class ST_Collect extends BaseAggregateOrDyadicFunction
{
    protected function getFunctionName(): string
    {
        return 'ST_Collect';
    }
}

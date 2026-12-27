<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseAggregateOrDyadicFunction;

/**
 * Implementation of PostGIS ST_MakeLine().
 *
 * Creates a LineString from Point, MultiPoint, or LineString geometries, either two of them or those of all rows.
 *
 * @see https://postgis.net/docs/ST_MakeLine.html
 * @since 4.7
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_MAKELINE(g.geometry1, g.geometry2) FROM Entity g"
 * @example Using it in DQL as an aggregate: "SELECT ST_MAKELINE(g.geometry ORDER BY g.id) FROM Entity g"
 */
class ST_MakeLine extends BaseAggregateOrDyadicFunction
{
    protected function getFunctionName(): string
    {
        return 'ST_MakeLine';
    }
}

<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseAggregateOrDyadicFunction;

/**
 * Implementation of PostGIS ST_Union().
 *
 * Returns a geometry that represents the point set union of two geometries, or of the geometries of all rows.
 * The result may be a heterogeneous geometry collection.
 *
 * @see https://postgis.net/docs/ST_Union.html
 * @since 3.5
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_UNION(g1.geometry, g2.geometry) FROM Entity g1, Entity g2"
 * @example Using it in DQL as an aggregate: "SELECT ST_UNION(g.geometry) FROM Entity g"
 */
class ST_Union extends BaseAggregateOrDyadicFunction
{
    protected function getFunctionName(): string
    {
        return 'ST_Union';
    }

    /**
     * With a grid size as the second argument PostGIS still aggregates, and DQL cannot tell that from a second geometry.
     */
    public function canBeAggregateCall(): bool
    {
        return true;
    }
}

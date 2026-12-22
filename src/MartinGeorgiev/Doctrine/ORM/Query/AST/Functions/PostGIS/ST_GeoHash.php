<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;

/**
 * Implementation of PostGIS ST_GeoHash().
 *
 * Returns the GeoHash of a geometry or geography in lon/lat coordinates.
 * The optional second argument sets the number of characters.
 *
 * @see https://postgis.net/docs/ST_GeoHash.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_GEOHASH(g.geometry) FROM Entity g"
 * @example Using it in DQL with a length: "SELECT ST_GEOHASH(g.geometry, 8) FROM Entity g"
 */
class ST_GeoHash extends BaseVariadicFunction
{
    protected function getNodeMappingPattern(): array
    {
        return [
            'StringPrimary,SimpleArithmeticExpression',
            'StringPrimary',
        ];
    }

    protected function getFunctionName(): string
    {
        return 'ST_GeoHash';
    }

    protected function getMinArgumentCount(): int
    {
        return 1;
    }

    protected function getMaxArgumentCount(): int
    {
        return 2;
    }
}

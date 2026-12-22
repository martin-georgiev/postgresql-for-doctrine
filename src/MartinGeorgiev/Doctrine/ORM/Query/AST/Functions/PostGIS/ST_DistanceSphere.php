<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;

/**
 * Implementation of PostGIS ST_DistanceSphere().
 *
 * Returns the minimum distance in meters between two lon/lat geometries, treating the Earth as a sphere.
 * The optional third argument is the sphere radius in meters.
 *
 * @see https://postgis.net/docs/ST_DistanceSphere.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2) FROM Entity g"
 * @example Using it in DQL with radius: "SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2, 6371000) FROM Entity g"
 */
class ST_DistanceSphere extends BaseVariadicFunction
{
    protected function getNodeMappingPattern(): array
    {
        return [
            'StringPrimary,StringPrimary,SimpleArithmeticExpression',
            'StringPrimary,StringPrimary',
        ];
    }

    protected function getFunctionName(): string
    {
        return 'ST_DistanceSphere';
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

<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;

/**
 * Implementation of PostGIS ST_AsBinary().
 *
 * Returns the geometry or geography as OGC Well-Known Binary, without the SRID.
 * The optional second argument is the byte order: 'NDR' (little-endian) or 'XDR' (big-endian).
 *
 * @see https://postgis.net/docs/ST_AsBinary.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_ASBINARY(g.geometry) FROM Entity g"
 * @example Using it in DQL with byte order: "SELECT ST_ASBINARY(g.geometry, 'XDR') FROM Entity g"
 */
class ST_AsBinary extends BaseVariadicFunction
{
    protected function getNodeMappingPattern(): array
    {
        return [
            'StringPrimary',
        ];
    }

    protected function getFunctionName(): string
    {
        return 'ST_AsBinary';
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

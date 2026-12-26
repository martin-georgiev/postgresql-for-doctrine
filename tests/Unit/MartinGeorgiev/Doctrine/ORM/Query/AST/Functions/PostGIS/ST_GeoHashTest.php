<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeoHash;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_GeoHashTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_GEOHASH' => ST_GeoHash::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'of a geometry' => 'SELECT ST_GeoHash(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with maximum characters' => 'SELECT ST_GeoHash(c0_.geometry1, 8) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'of a geometry' => \sprintf('SELECT ST_GEOHASH(g.geometry1) FROM %s g', ContainsGeometries::class),
            'with maximum characters' => \sprintf('SELECT ST_GEOHASH(g.geometry1, 8) FROM %s g', ContainsGeometries::class),
        ];
    }
}

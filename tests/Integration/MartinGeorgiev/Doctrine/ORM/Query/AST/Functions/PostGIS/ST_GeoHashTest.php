<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeoHash;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeomFromText;
use PHPUnit\Framework\Attributes\Test;

final class ST_GeoHashTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_GEOHASH' => ST_GeoHash::class,
            'ST_GEOMFROMTEXT' => ST_GeomFromText::class,
        ];
    }

    #[Test]
    public function returns_the_geohash_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_GEOHASH(ST_GEOMFROMTEXT('POINT(-0.1276 51.5074)')) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('gcpvj0eh6eq912uzr2yc', $result[0]['result']);
    }

    #[Test]
    public function returns_the_geohash_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_GEOHASH(g.geometry1) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('s0000000000000000000', $result[0]['result']);
    }

    #[Test]
    public function returns_the_geohash_with_maxchars(): void
    {
        $dql = 'SELECT ST_GEOHASH(g.geography1, 6) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('eycs21', $result[0]['result']);
    }
}

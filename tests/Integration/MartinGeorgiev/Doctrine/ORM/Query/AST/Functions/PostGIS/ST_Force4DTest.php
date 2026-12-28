<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoordDim;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Force4D;
use PHPUnit\Framework\Attributes\Test;

final class ST_Force4DTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_COORDDIM' => ST_CoordDim::class,
            'ST_FORCE4D' => ST_Force4D::class,
        ];
    }

    #[Test]
    public function returns_the_4d_geometry_from_entity_fields(): void
    {
        $dql = 'SELECT ST_COORDDIM(g.geometry1) as original,
                       ST_COORDDIM(ST_FORCE4D(g.geometry1)) as transformed
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(2, $result[0]['original']);
        $this->assertEquals(4, $result[0]['transformed']);
    }

    #[Test]
    public function converts_3d_point_to_4d(): void
    {
        $dql = 'SELECT ST_COORDDIM(g.geometry1) as original,
                       ST_COORDDIM(ST_FORCE4D(g.geometry1)) as transformed
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 11';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(3, $result[0]['original']);
        $this->assertEquals(4, $result[0]['transformed']);
    }

    #[Test]
    public function returns_the_4d_geometry_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_COORDDIM('POINT(0 0)') as original,
                       ST_COORDDIM(ST_FORCE4D('POINT(0 0)')) as transformed
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(2, $result[0]['original']);
        $this->assertEquals(4, $result[0]['transformed']);
    }
}

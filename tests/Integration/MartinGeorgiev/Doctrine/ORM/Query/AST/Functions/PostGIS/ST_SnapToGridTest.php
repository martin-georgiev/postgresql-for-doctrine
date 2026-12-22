<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_AsText;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_SnapToGrid;
use PHPUnit\Framework\Attributes\Test;

final class ST_SnapToGridTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ASTEXT' => ST_AsText::class,
            'ST_SNAPTOGRID' => ST_SnapToGrid::class,
        ];
    }

    #[Test]
    public function returns_the_snapped_geometry_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_ASTEXT(ST_SNAPTOGRID('LINESTRING(0.2 0.2, 1.7 2.2)', 1)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 10";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(0 0,2 2)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_snapped_geometry_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_ASTEXT(ST_SNAPTOGRID(g.geometry1, 600)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 10';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(0 0,1200 0,1200 1200)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_snapped_geometry_with_size_y(): void
    {
        $dql = 'SELECT ST_ASTEXT(ST_SNAPTOGRID(g.geometry1, 600, 300)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 10';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(0 0,1200 0,1200 900)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_snapped_geometry_with_origin(): void
    {
        $dql = 'SELECT ST_ASTEXT(ST_SNAPTOGRID(g.geometry1, 10, 20, 600, 300)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 10';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(10 20,1210 20,1210 920)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_snapped_geometry_with_point_origin(): void
    {
        $dql = "SELECT ST_ASTEXT(ST_SNAPTOGRID(g.geometry1, 'SRID=3857;POINT(10 20)', 600, 300, 0, 0)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 10";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(10 20,1210 20,1210 920)', $result[0]['result']);
    }
}

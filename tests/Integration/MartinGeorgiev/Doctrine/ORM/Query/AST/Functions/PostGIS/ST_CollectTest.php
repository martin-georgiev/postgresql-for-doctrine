<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Area;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Collect;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeomFromText;
use PHPUnit\Framework\Attributes\Test;

final class ST_CollectTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_AREA' => ST_Area::class,
            'ST_COLLECT' => ST_Collect::class,
            'ST_GEOMFROMTEXT' => ST_GeomFromText::class,
        ];
    }

    #[Test]
    public function returns_the_collected_geometry_from_entity_fields(): void
    {
        $dql = 'SELECT ST_AREA(ST_COLLECT(g.geometry1, g.geometry2)) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_collected_geometry_from_a_literal_operand(): void
    {
        $dql = "SELECT ST_AREA(ST_COLLECT(g.geometry1, 'SRID=4326;POINT(1 1)')) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_collected_geometry_from_an_entity_field(): void
    {
        $dql = "SELECT ST_AREA(ST_COLLECT(g.geometry1)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(8, $result[0]['result']);
    }

    #[Test]
    public function returns_the_collected_geometry_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_AREA(ST_COLLECT(ST_GEOMFROMTEXT('POLYGON((0 0, 0 2, 2 2, 2 0, 0 0))'))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(8, $result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_AsText;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeometryType;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_GeomFromText;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_MakeLine;
use PHPUnit\Framework\Attributes\Test;

final class ST_MakeLineTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ASTEXT' => ST_AsText::class,
            'ST_GEOMETRYTYPE' => ST_GeometryType::class,
            'ST_GEOMFROMTEXT' => ST_GeomFromText::class,
            'ST_MAKELINE' => ST_MakeLine::class,
        ];
    }

    #[Test]
    public function creates_the_linestring_from_entity_fields(): void
    {
        $dql = 'SELECT ST_GEOMETRYTYPE(ST_MAKELINE(g.geometry1, g.geometry2)) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals('ST_LineString', $result[0]['result']);
    }

    #[Test]
    public function creates_the_linestring_from_a_literal_operand(): void
    {
        $dql = "SELECT ST_GEOMETRYTYPE(ST_MAKELINE(g.geometry1, 'SRID=4326;POINT(1 1)')) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals('ST_LineString', $result[0]['result']);
    }

    #[Test]
    public function creates_the_linestring_from_an_entity_field(): void
    {
        $dql = "SELECT ST_ASTEXT(ST_MAKELINE(g.geometry1 ORDER BY g.id DESC)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (5, 9)";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(0 0,4 4,-1 -1,5 5)', $result[0]['result']);
    }

    #[Test]
    public function creates_the_linestring_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_ASTEXT(ST_MAKELINE(ST_GEOMFROMTEXT('LINESTRING(0 0,1 1)'))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 9";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(0 0,1 1)', $result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_AsText;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Difference;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_InteriorRingN;
use PHPUnit\Framework\Attributes\Test;

final class ST_InteriorRingNTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ASTEXT' => ST_AsText::class,
            'ST_DIFFERENCE' => ST_Difference::class,
            'ST_INTERIORRINGN' => ST_InteriorRingN::class,
        ];
    }

    #[Test]
    public function returns_the_nth_hole_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_ASTEXT(ST_INTERIORRINGN('POLYGON((0 4,4 4,4 0,0 0,0 4),(3 1,3 3,1 3,1 1,3 1))', 1)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 2";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(3 1,3 3,1 3,1 1,3 1)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_nth_hole_from_entity_fields(): void
    {
        $dql = 'SELECT ST_ASTEXT(ST_INTERIORRINGN(ST_DIFFERENCE(g.geometry1, g.geometry2), 1)) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 2';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('LINESTRING(3 1,3 3,1 3,1 1,3 1)', $result[0]['result']);
    }
}

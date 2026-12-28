<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_IsSimple;
use PHPUnit\Framework\Attributes\Test;

final class ST_IsSimpleTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ISSIMPLE' => ST_IsSimple::class,
        ];
    }

    #[Test]
    public function returns_whether_the_geometry_is_simple_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_ISSIMPLE('LINESTRING(0 0,1 1,0 1,1 0)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_geometry_is_simple_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_ISSIMPLE(g.geometry1) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 3';

        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }
}

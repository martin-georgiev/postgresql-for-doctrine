<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Distance;
use PHPUnit\Framework\Attributes\Test;

final class ST_DistanceTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_DISTANCE' => ST_Distance::class,
        ];
    }

    #[Test]
    public function returns_the_distance_from_entity_fields(): void
    {
        $dql = 'SELECT ST_DISTANCE(g.geometry1, g.geometry2) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.4142135623730951, $result[0]['result']);
    }

    #[Test]
    public function returns_the_distance_with_use_spheroid(): void
    {
        $dql = "SELECT ST_DISTANCE(g.geography1, g.geography2, 'true') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEqualsWithDelta(1585162.73961816, $result[0]['result'], 0.00000001);
    }

    #[Test]
    public function returns_the_distance_from_a_literal_operand(): void
    {
        $dql = "SELECT ST_DISTANCE(g.geometry1, 'SRID=4326;POINT(1 1)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.4142135623730951, $result[0]['result']);
    }
}

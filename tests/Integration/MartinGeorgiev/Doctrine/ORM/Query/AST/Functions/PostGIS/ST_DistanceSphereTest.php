<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_DistanceSphere;
use PHPUnit\Framework\Attributes\Test;

final class ST_DistanceSphereTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_DISTANCESPHERE' => ST_DistanceSphere::class,
        ];
    }

    #[Test]
    public function returns_the_distance_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_DISTANCESPHERE(g.geometry1, 'SRID=4326;POINT(0 1)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEqualsWithDelta(111195.07973463, $result[0]['result'], 0.000001);
    }

    #[Test]
    public function returns_the_distance_from_entity_fields(): void
    {
        $dql = 'SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEqualsWithDelta(157249.59776851, $result[0]['result'], 0.000001);
    }

    #[Test]
    public function returns_the_distance_with_radius(): void
    {
        $dql = 'SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2, 1000000) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEqualsWithDelta(24682.056391766437, $result[0]['result'], 0.000001);
    }
}

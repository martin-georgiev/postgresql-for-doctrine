<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_ClusterDBSCAN;
use PHPUnit\Framework\Attributes\Test;

final class ST_ClusterDBSCANTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_CLUSTERDBSCAN' => ST_ClusterDBSCAN::class,
        ];
    }

    #[Test]
    public function returns_the_cluster_from_a_wkt_literal(): void
    {
        $dql = "SELECT OVER(ST_CLUSTERDBSCAN('POINT(0 0)', 0, g.id), PARTITION BY g.id) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (1, 4)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([0, null], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_cluster_from_an_entity_field(): void
    {
        $dql = "SELECT OVER(ST_CLUSTERDBSCAN(g.geometry1, 0, 1)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 13)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([0, 0], \array_column($result, 'result'));
    }
}

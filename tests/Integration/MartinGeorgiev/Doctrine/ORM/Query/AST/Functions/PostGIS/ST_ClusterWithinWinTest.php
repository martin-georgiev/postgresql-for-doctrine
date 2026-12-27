<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_ClusterWithinWin;
use PHPUnit\Framework\Attributes\Test;

final class ST_ClusterWithinWinTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_CLUSTERWITHINWIN' => ST_ClusterWithinWin::class,
        ];
    }

    #[Test]
    public function returns_the_cluster_from_a_wkt_literal(): void
    {
        $dql = "SELECT OVER(ST_CLUSTERWITHINWIN('POINT(0 0)', g.id), PARTITION BY g.id) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 13)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([0, 0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_cluster_from_an_entity_field(): void
    {
        $dql = "SELECT OVER(ST_CLUSTERWITHINWIN(g.geometry1, 0)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 13)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([0, 0], \array_column($result, 'result'));
    }
}

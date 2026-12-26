<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoverageInvalidEdges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Length;
use PHPUnit\Framework\Attributes\Test;

final class ST_CoverageInvalidEdgesTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_COVERAGEINVALIDEDGES' => ST_CoverageInvalidEdges::class,
            'ST_LENGTH' => ST_Length::class,
        ];
    }

    #[Test]
    public function returns_the_invalid_edges_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_LENGTH(OVER(ST_COVERAGEINVALIDEDGES('POLYGON((0 0, 0 2, 2 2, 2 0, 0 0))'), PARTITION BY g.id)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([null, null], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_invalid_edges_from_an_entity_field(): void
    {
        $dql = "SELECT ST_LENGTH(OVER(ST_COVERAGEINVALIDEDGES(g.geometry1))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 4.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_invalid_edges_with_tolerance(): void
    {
        $dql = "SELECT ST_LENGTH(OVER(ST_COVERAGEINVALIDEDGES(g.geometry1, 0.5))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 4.0], \array_column($result, 'result'));
    }
}

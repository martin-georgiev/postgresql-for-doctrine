<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Area;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoverageSimplify;
use PHPUnit\Framework\Attributes\Test;

final class ST_CoverageSimplifyTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_AREA' => ST_Area::class,
            'ST_COVERAGESIMPLIFY' => ST_CoverageSimplify::class,
        ];
    }

    #[Test]
    public function returns_the_simplified_polygon_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGESIMPLIFY('POLYGON((0 0, 0 2, 2 2, 2 0, 0 0))', 0), PARTITION BY g.id)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 13)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 4.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_simplified_polygon_from_an_entity_field(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGESIMPLIFY(g.geometry1, 0))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 13)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 4.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_simplified_polygon_with_simplify_boundary(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGESIMPLIFY(g.geometry1, 0, 'false'))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 13)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 4.0], \array_column($result, 'result'));
    }
}

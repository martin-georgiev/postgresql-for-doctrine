<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Area;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoverageClean;
use PHPUnit\Framework\Attributes\Test;

final class ST_CoverageCleanTest extends SpatialOperatorTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->requirePostgisVersion(30600, 'ST_CoverageClean');
    }

    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_AREA' => ST_Area::class,
            'ST_COVERAGECLEAN' => ST_CoverageClean::class,
        ];
    }

    #[Test]
    public function returns_the_cleaned_polygon_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGECLEAN('POLYGON((0 0, 0 2, 2 2, 2 0, 0 0))'), PARTITION BY g.id)) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 4.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_cleaned_polygon_from_an_entity_field(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGECLEAN(g.geometry1))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 3.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_cleaned_polygon_with_gap_maximum_width(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGECLEAN(g.geometry1, 1))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 3.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_cleaned_polygon_with_snapping_distance(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGECLEAN(g.geometry1, 1, -1))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 3.0], \array_column($result, 'result'));
    }

    #[Test]
    public function returns_the_cleaned_polygon_with_overlap_merge_strategy(): void
    {
        $dql = "SELECT ST_AREA(OVER(ST_COVERAGECLEAN(g.geometry1, 1, -1, 'MERGE_MIN_AREA'))) as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id IN (4, 6)
                ORDER BY g.id";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame([4.0, 3.0], \array_column($result, 'result'));
    }
}

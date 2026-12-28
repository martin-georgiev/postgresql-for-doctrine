<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Extent;
use PHPUnit\Framework\Attributes\Test;

final class ST_ExtentTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_EXTENT' => ST_Extent::class,
        ];
    }

    #[Test]
    public function returns_the_extent_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_EXTENT('LINESTRING(1 2,3 4)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('BOX(1 2,3 4)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_extent_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_EXTENT(g.geometry1) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id IN (4, 13)';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('BOX(0 0,4 2)', $result[0]['result']);
    }
}

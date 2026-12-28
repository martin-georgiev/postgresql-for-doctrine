<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_ZMin;
use PHPUnit\Framework\Attributes\Test;

final class ST_ZMinTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ZMIN' => ST_ZMin::class,
        ];
    }

    #[Test]
    public function returns_the_minimum_z_coordinate_from_a_box3d_literal(): void
    {
        $dql = "SELECT ST_ZMIN('BOX3D(1 2 3,4 5 6)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(3.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_minimum_z_coordinate_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_ZMIN(g.geometry2) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 11';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(10.0, $result[0]['result']);
    }
}

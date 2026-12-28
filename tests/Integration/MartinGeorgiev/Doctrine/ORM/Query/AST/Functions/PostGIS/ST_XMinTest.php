<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_XMin;
use PHPUnit\Framework\Attributes\Test;

final class ST_XMinTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_XMIN' => ST_XMin::class,
        ];
    }

    #[Test]
    public function returns_the_minimum_x_coordinate_from_a_box3d_literal(): void
    {
        $dql = "SELECT ST_XMIN('BOX3D(1 2 3,4 5 6)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_minimum_x_coordinate_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_XMIN(g.geometry1) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 5';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(-1.0, $result[0]['result']);
    }
}

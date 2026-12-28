<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_XMax;
use PHPUnit\Framework\Attributes\Test;

final class ST_XMaxTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_XMAX' => ST_XMax::class,
        ];
    }

    #[Test]
    public function returns_the_maximum_x_coordinate_from_a_box3d_literal(): void
    {
        $dql = "SELECT ST_XMAX('BOX3D(1 2 3,4 5 6)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(4.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_maximum_x_coordinate_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_XMAX(g.geometry1) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 5';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(5.0, $result[0]['result']);
    }
}

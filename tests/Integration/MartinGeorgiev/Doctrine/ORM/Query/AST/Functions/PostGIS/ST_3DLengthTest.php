<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_3DLength;
use PHPUnit\Framework\Attributes\Test;

final class ST_3DLengthTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_3DLENGTH' => ST_3DLength::class,
        ];
    }

    #[Test]
    public function returns_the_3d_length_from_an_entity_field(): void
    {
        $dql = 'SELECT ST_3DLENGTH(g.geometry1) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 10';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(2000, $result[0]['result']);
    }

    #[Test]
    public function returns_the_3d_length_from_a_wkt_literal(): void
    {
        $dql = "SELECT ST_3DLENGTH('LINESTRING(0 0, 1000 0, 1000 1000)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 10";

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(2000, $result[0]['result']);
    }
}

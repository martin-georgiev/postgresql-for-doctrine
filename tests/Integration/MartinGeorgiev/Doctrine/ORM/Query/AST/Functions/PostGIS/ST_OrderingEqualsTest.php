<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_OrderingEquals;
use PHPUnit\Framework\Attributes\Test;

final class ST_OrderingEqualsTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ORDERINGEQUALS' => ST_OrderingEquals::class,
        ];
    }

    #[Test]
    public function returns_whether_the_geometries_are_ordering_equal_from_entity_fields(): void
    {
        $dql = 'SELECT ST_ORDERINGEQUALS(g.geometry1, g.geometry2) as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_geometries_are_ordering_equal_from_a_literal_operand(): void
    {
        $dql = "SELECT ST_ORDERINGEQUALS(g.geometry1, 'SRID=4326;POINT(1 1)') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }
}

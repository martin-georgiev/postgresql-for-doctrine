<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Relate;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_RelateMatch;
use PHPUnit\Framework\Attributes\Test;

final class ST_RelateMatchTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_RELATEMATCH' => ST_RelateMatch::class,
            'ST_RELATE' => ST_Relate::class,
        ];
    }

    #[Test]
    public function returns_whether_the_intersection_matrix_matches_the_pattern_from_entity_fields(): void
    {
        $dql = 'SELECT ST_RELATEMATCH(ST_RELATE(g.geometry1, g.geometry2), \'FF0FFF0F2\') as result
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_intersection_matrix_matches_the_pattern_from_a_literal_operand(): void
    {
        $dql = "SELECT ST_RELATEMATCH(ST_RELATE(g.geometry1, 'SRID=4326;POINT(1 1)'), 'FF0FFF0F2') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries g
                WHERE g.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }
}

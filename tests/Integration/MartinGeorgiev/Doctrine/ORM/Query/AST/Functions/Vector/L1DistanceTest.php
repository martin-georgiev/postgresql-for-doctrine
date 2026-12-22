<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\L1Distance;
use PHPUnit\Framework\Attributes\Test;

final class L1DistanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->requirePgvectorVersion(700, 'L1 distance operator');
    }

    protected function getStringFunctions(): array
    {
        return [
            'L1_DISTANCE' => L1Distance::class,
        ];
    }

    #[Test]
    public function returns_distance_from_a_vector_literal(): void
    {
        $dql = "SELECT L1_DISTANCE(t.vector1, '[1,2,3]') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 2";
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(5.0, $result[0]['result']);
    }

    #[Test]
    public function returns_distance_from_entity_fields(): void
    {
        $dql = 'SELECT L1_DISTANCE(t.vector1, t.vector2) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 3';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(9.0, $result[0]['result']);
    }
}

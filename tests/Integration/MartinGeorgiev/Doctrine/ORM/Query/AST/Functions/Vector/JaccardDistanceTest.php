<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\JaccardDistance;
use PHPUnit\Framework\Attributes\Test;

final class JaccardDistanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->requirePgvectorVersion(700, 'jaccard distance operator');
    }

    protected function getStringFunctions(): array
    {
        return [
            'JACCARD_DISTANCE' => JaccardDistance::class,
        ];
    }

    #[Test]
    public function returns_distance_from_a_bit_literal(): void
    {
        $dql = "SELECT JACCARD_DISTANCE(t.bits1, '1010') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 3";
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.5, $result[0]['result']);
    }

    #[Test]
    public function returns_distance_from_entity_fields(): void
    {
        $dql = 'SELECT JACCARD_DISTANCE(t.bits1, t.bits2) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 3';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.75, $result[0]['result']);
    }
}

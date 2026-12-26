<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\HammingDistance;
use PHPUnit\Framework\Attributes\Test;

final class HammingDistanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->requirePgvectorVersion(700, 'hamming distance operator');
    }

    protected function getStringFunctions(): array
    {
        return [
            'HAMMING_DISTANCE' => HammingDistance::class,
        ];
    }

    #[Test]
    public function returns_distance_from_a_bit_literal(): void
    {
        $dql = "SELECT HAMMING_DISTANCE(t.bits1, '1010') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 3";
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(2.0, $result[0]['result']);
    }

    #[Test]
    public function returns_distance_from_entity_fields(): void
    {
        $dql = 'SELECT HAMMING_DISTANCE(t.bits1, t.bits2) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 3';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(3.0, $result[0]['result']);
    }
}

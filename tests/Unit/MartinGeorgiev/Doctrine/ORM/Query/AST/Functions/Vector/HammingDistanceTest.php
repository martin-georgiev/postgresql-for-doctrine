<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsVectors;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\HammingDistance;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class HammingDistanceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'HAMMING_DISTANCE' => HammingDistance::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'calculates hamming distance between two bit columns' => 'SELECT (c0_.bits1 <~> (c0_.bits2)) AS sclr_0 FROM ContainsVectors c0_',
            'calculates hamming distance between column and literal bit string' => "SELECT (c0_.bits1 <~> ('1010')) AS sclr_0 FROM ContainsVectors c0_",
            'calculates hamming distance to a concatenated bit string' => 'SELECT (c0_.bits1 <~> (c0_.bits1 || c0_.bits2)) AS sclr_0 FROM ContainsVectors c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'calculates hamming distance between two bit columns' => \sprintf('SELECT HAMMING_DISTANCE(e.bits1, e.bits2) FROM %s e', ContainsVectors::class),
            'calculates hamming distance between column and literal bit string' => \sprintf("SELECT HAMMING_DISTANCE(e.bits1, '1010') FROM %s e", ContainsVectors::class),
            'calculates hamming distance to a concatenated bit string' => \sprintf('SELECT HAMMING_DISTANCE(e.bits1, CONCAT(e.bits1, e.bits2)) FROM %s e', ContainsVectors::class),
        ];
    }
}

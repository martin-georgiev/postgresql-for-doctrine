<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsVectors;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\JaccardDistance;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class JaccardDistanceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JACCARD_DISTANCE' => JaccardDistance::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'calculates jaccard distance between two bit columns' => 'SELECT (c0_.bits1 <%> (c0_.bits2)) AS sclr_0 FROM ContainsVectors c0_',
            'calculates jaccard distance between column and literal bit string' => "SELECT (c0_.bits1 <%> ('1010')) AS sclr_0 FROM ContainsVectors c0_",
            'calculates jaccard distance to a concatenated bit string' => 'SELECT (c0_.bits1 <%> (c0_.bits1 || c0_.bits2)) AS sclr_0 FROM ContainsVectors c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'calculates jaccard distance between two bit columns' => \sprintf('SELECT JACCARD_DISTANCE(e.bits1, e.bits2) FROM %s e', ContainsVectors::class),
            'calculates jaccard distance between column and literal bit string' => \sprintf("SELECT JACCARD_DISTANCE(e.bits1, '1010') FROM %s e", ContainsVectors::class),
            'calculates jaccard distance to a concatenated bit string' => \sprintf('SELECT JACCARD_DISTANCE(e.bits1, CONCAT(e.bits1, e.bits2)) FROM %s e', ContainsVectors::class),
        ];
    }
}

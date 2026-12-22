<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsVectors;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\L1Distance;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class L1DistanceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'L1_DISTANCE' => L1Distance::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'calculates l1 distance between two column vectors' => 'SELECT (c0_.vector1 <+> (c0_.vector2)) AS sclr_0 FROM ContainsVectors c0_',
            'calculates l1 distance between column and literal vector' => "SELECT (c0_.vector1 <+> ('[1,2,3]')) AS sclr_0 FROM ContainsVectors c0_",
            'calculates l1 distance to a concatenated vector' => 'SELECT (c0_.vector1 <+> (c0_.vector1 || c0_.vector2)) AS sclr_0 FROM ContainsVectors c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'calculates l1 distance between two column vectors' => \sprintf('SELECT L1_DISTANCE(e.vector1, e.vector2) FROM %s e', ContainsVectors::class),
            'calculates l1 distance between column and literal vector' => \sprintf("SELECT L1_DISTANCE(e.vector1, '[1,2,3]') FROM %s e", ContainsVectors::class),
            'calculates l1 distance to a concatenated vector' => \sprintf('SELECT L1_DISTANCE(e.vector1, CONCAT(e.vector1, e.vector2)) FROM %s e', ContainsVectors::class),
        ];
    }
}

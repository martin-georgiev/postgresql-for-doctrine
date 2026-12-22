<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsVectors;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\NegativeInnerProduct;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class NegativeInnerProductTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'NEGATIVE_INNER_PRODUCT' => NegativeInnerProduct::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'calculates negative inner product between two column vectors' => 'SELECT (c0_.vector1 <#> (c0_.vector2)) AS sclr_0 FROM ContainsVectors c0_',
            'calculates negative inner product between column and literal vector' => "SELECT (c0_.vector1 <#> ('[1,2,3]')) AS sclr_0 FROM ContainsVectors c0_",
            'calculates negative inner product with a concatenated vector' => 'SELECT (c0_.vector1 <#> (c0_.vector1 || c0_.vector2)) AS sclr_0 FROM ContainsVectors c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'calculates negative inner product between two column vectors' => \sprintf('SELECT NEGATIVE_INNER_PRODUCT(e.vector1, e.vector2) FROM %s e', ContainsVectors::class),
            'calculates negative inner product between column and literal vector' => \sprintf("SELECT NEGATIVE_INNER_PRODUCT(e.vector1, '[1,2,3]') FROM %s e", ContainsVectors::class),
            'calculates negative inner product with a concatenated vector' => \sprintf('SELECT NEGATIVE_INNER_PRODUCT(e.vector1, CONCAT(e.vector1, e.vector2)) FROM %s e', ContainsVectors::class),
        ];
    }
}

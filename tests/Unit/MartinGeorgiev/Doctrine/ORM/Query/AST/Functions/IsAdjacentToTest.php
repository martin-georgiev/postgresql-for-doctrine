<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\IsAdjacentTo;

final class IsAdjacentToTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'IS_ADJACENT_TO' => IsAdjacentTo::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            "SELECT (c0_.int4Range -|- '[10,20)') AS sclr_0 FROM ContainsRanges c0_",
            'SELECT (c0_.int4Range -|- c0_.int4Range) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf("SELECT IS_ADJACENT_TO(e.int4Range, '[10,20)') FROM %s e", ContainsRanges::class),
            \sprintf('SELECT IS_ADJACENT_TO(e.int4Range, e.int4Range) FROM %s e', ContainsRanges::class),
        ];
    }
}

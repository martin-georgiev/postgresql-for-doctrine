<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\IsEmpty;

final class IsEmptyTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ISEMPTY' => IsEmpty::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT isempty(c0_.int4Range) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf('SELECT ISEMPTY(e.int4Range) FROM %s e', ContainsRanges::class),
        ];
    }
}

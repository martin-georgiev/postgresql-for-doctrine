<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\LowerInf;

final class LowerInfTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'LOWER_INF' => LowerInf::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT lower_inf(c0_.int4Range) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf('SELECT LOWER_INF(e.int4Range) FROM %s e', ContainsRanges::class),
        ];
    }
}

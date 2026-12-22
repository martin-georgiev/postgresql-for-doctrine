<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\UpperInf;

final class UpperInfTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'UPPER_INF' => UpperInf::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT upper_inf(c0_.int4Range) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf('SELECT UPPER_INF(e.int4Range) FROM %s e', ContainsRanges::class),
        ];
    }
}

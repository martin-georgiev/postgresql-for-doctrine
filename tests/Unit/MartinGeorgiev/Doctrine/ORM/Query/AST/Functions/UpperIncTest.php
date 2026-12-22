<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\UpperInc;

final class UpperIncTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'UPPER_INC' => UpperInc::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT upper_inc(c0_.int4Range) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf('SELECT UPPER_INC(e.int4Range) FROM %s e', ContainsRanges::class),
        ];
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\LowerInc;

final class LowerIncTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'LOWER_INC' => LowerInc::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT lower_inc(c0_.int4Range) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf('SELECT LOWER_INC(e.int4Range) FROM %s e', ContainsRanges::class),
        ];
    }
}

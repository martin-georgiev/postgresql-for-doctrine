<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Replace;

final class ReplaceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'REPLACE' => Replace::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            "SELECT replace(c0_.text1, 'foo', 'bar') AS sclr_0 FROM ContainsTexts c0_",
            "SELECT replace(c0_.text1, c0_.text2, 'bar') AS sclr_0 FROM ContainsTexts c0_",
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf("SELECT REPLACE(e.text1, 'foo', 'bar') FROM %s e", ContainsTexts::class),
            \sprintf("SELECT REPLACE(e.text1, e.text2, 'bar') FROM %s e", ContainsTexts::class),
        ];
    }
}

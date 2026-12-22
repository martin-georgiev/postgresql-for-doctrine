<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Arr;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DeleteKey;

final class DeleteKeyTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ARRAY' => Arr::class,
            'DELETE_KEY' => DeleteKey::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            "SELECT ((c0_.jsonbObject1) - ('name')) AS sclr_0 FROM ContainsJsons c0_",
            "SELECT ((c0_.jsonbObject1) - (ARRAY['name', 'age'])) AS sclr_0 FROM ContainsJsons c0_",
            "SELECT ((c0_.jsonbObject1) - ('na' || 'me')) AS sclr_0 FROM ContainsJsons c0_",
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf("SELECT DELETE_KEY(e.jsonbObject1, 'name') FROM %s e", ContainsJsons::class),
            \sprintf("SELECT DELETE_KEY(e.jsonbObject1, ARRAY('name', 'age')) FROM %s e", ContainsJsons::class),
            \sprintf("SELECT DELETE_KEY(e.jsonbObject1, CONCAT('na', 'me')) FROM %s e", ContainsJsons::class),
        ];
    }
}

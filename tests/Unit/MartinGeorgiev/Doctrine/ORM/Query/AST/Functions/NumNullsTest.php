<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\NumNulls;
use PHPUnit\Framework\Attributes\Test;

final class NumNullsTest extends BaseVariadicFunctionTestCase
{
    protected function createFixture(): NumNulls
    {
        return new NumNulls('NUM_NULLS');
    }

    protected function getStringFunctions(): array
    {
        return [
            'NUM_NULLS' => NumNulls::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT num_nulls(c0_.jsonbObject1) AS sclr_0 FROM ContainsJsons c0_',
            "SELECT num_nulls(c0_.jsonbObject1, NULL, 'a', 1) AS sclr_0 FROM ContainsJsons c0_",
            'SELECT num_nulls(c0_.id, c0_.jsonObject1) AS sclr_0 FROM ContainsJsons c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf('SELECT NUM_NULLS(e.jsonbObject1) FROM %s e', ContainsJsons::class),
            \sprintf("SELECT NUM_NULLS(e.jsonbObject1, NULL, 'a', 1) FROM %s e", ContainsJsons::class),
            \sprintf('SELECT NUM_NULLS(e.id, e.jsonObject1) FROM %s e', ContainsJsons::class),
        ];
    }

    #[Test]
    public function throws_exception_for_too_few_arguments(): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $dql = \sprintf('SELECT NUM_NULLS() FROM %s e', ContainsJsons::class);
        $this->assertSqlFromDql('', $dql);
    }
}

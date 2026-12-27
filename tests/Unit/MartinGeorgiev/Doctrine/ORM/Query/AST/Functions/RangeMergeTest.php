<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsRanges;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\RangeAgg;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\RangeMerge;
use PHPUnit\Framework\Attributes\Test;

final class RangeMergeTest extends BaseVariadicFunctionTestCase
{
    protected function createFixture(): RangeMerge
    {
        return new RangeMerge('RANGE_MERGE');
    }

    protected function getStringFunctions(): array
    {
        return [
            'RANGE_AGG' => RangeAgg::class,
            'RANGE_MERGE' => RangeMerge::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            "SELECT range_merge(c0_.int4Range, '[20,30)') AS sclr_0 FROM ContainsRanges c0_",
            'SELECT range_merge(range_agg(c0_.int4Range)) AS sclr_0 FROM ContainsRanges c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf("SELECT RANGE_MERGE(e.int4Range, '[20,30)') FROM %s e", ContainsRanges::class),
            \sprintf('SELECT RANGE_MERGE(RANGE_AGG(e.int4Range)) FROM %s e', ContainsRanges::class),
        ];
    }

    #[Test]
    public function throws_exception_for_too_many_arguments(): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $dql = \sprintf('SELECT RANGE_MERGE(e.int4Range, e.int4Range, e.int4Range) FROM %s e', ContainsRanges::class);
        $this->assertSqlFromDql('', $dql);
    }
}

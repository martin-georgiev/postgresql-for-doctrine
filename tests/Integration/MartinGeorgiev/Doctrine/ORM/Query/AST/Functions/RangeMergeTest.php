<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\RangeAgg;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\RangeMerge;
use PHPUnit\Framework\Attributes\Test;

final class RangeMergeTest extends RangeTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'RANGE_AGG' => RangeAgg::class,
            'RANGE_MERGE' => RangeMerge::class,
        ];
    }

    #[Test]
    public function returns_the_merged_range_from_a_range_literal(): void
    {
        $dql = "SELECT RANGE_MERGE(t.int4Range, '[20,30)') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('[1,30)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_merged_range_from_entity_fields(): void
    {
        $dql = 'SELECT RANGE_MERGE(t.int4Range, u.int4Range) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t, Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges u WHERE t.id = 1 AND u.id = 2';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('[1,15)', $result[0]['result']);
    }

    #[Test]
    public function returns_the_merged_range_with_a_multirange(): void
    {
        $dql = 'SELECT RANGE_MERGE(RANGE_AGG(t.int4Range)) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('[1,10)', $result[0]['result']);
    }
}

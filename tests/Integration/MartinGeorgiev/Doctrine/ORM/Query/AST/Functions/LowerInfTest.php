<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Int4range;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\LowerInf;
use PHPUnit\Framework\Attributes\Test;

final class LowerInfTest extends RangeTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'LOWER_INF' => LowerInf::class,
            'INT4RANGE' => Int4range::class,
        ];
    }

    #[Test]
    public function returns_whether_the_range_is_unbounded_below_from_a_range_literal(): void
    {
        $dql = "SELECT LOWER_INF(INT4RANGE(:lower, '10')) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql, ['lower' => null]);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_range_is_unbounded_below_from_an_entity_field(): void
    {
        $dql = 'SELECT LOWER_INF(t.int4Range) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }
}

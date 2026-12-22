<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Int4range;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\UpperInf;
use PHPUnit\Framework\Attributes\Test;

final class UpperInfTest extends RangeTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'UPPER_INF' => UpperInf::class,
            'INT4RANGE' => Int4range::class,
        ];
    }

    #[Test]
    public function returns_whether_the_range_is_unbounded_above_from_a_range_literal(): void
    {
        $dql = "SELECT UPPER_INF(INT4RANGE('1', :upper)) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql, ['upper' => null]);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_range_is_unbounded_above_from_an_entity_field(): void
    {
        $dql = 'SELECT UPPER_INF(t.int4Range) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }
}

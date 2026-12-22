<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\IsAdjacentTo;
use PHPUnit\Framework\Attributes\Test;

final class IsAdjacentToTest extends RangeTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'IS_ADJACENT_TO' => IsAdjacentTo::class,
        ];
    }

    #[Test]
    public function returns_whether_the_ranges_are_adjacent_from_a_range_literal(): void
    {
        $dql = "SELECT IS_ADJACENT_TO(t.int4Range, '[10,20)') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_ranges_are_adjacent_from_entity_fields(): void
    {
        $dql = 'SELECT IS_ADJACENT_TO(t.int4Range, u.int4Range) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t, Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges u WHERE t.id = 1 AND u.id = 2';
        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Int4range;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\IsEmpty;
use PHPUnit\Framework\Attributes\Test;

final class IsEmptyTest extends RangeTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ISEMPTY' => IsEmpty::class,
            'INT4RANGE' => Int4range::class,
        ];
    }

    #[Test]
    public function returns_whether_the_range_is_empty_from_a_range_literal(): void
    {
        $dql = "SELECT ISEMPTY(INT4RANGE('1', '1')) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_range_is_empty_from_an_entity_field(): void
    {
        $dql = 'SELECT ISEMPTY(t.int4Range) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }
}

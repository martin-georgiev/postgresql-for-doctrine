<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Numrange;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\UpperInc;
use PHPUnit\Framework\Attributes\Test;

final class UpperIncTest extends RangeTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'UPPER_INC' => UpperInc::class,
            'NUMRANGE' => Numrange::class,
        ];
    }

    #[Test]
    public function returns_whether_the_range_includes_its_upper_bound_from_a_range_literal(): void
    {
        $dql = "SELECT UPPER_INC(NUMRANGE('1', '2', '[]')) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_range_includes_its_upper_bound_from_an_entity_field(): void
    {
        $dql = 'SELECT UPPER_INC(t.numRange) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsRanges t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertFalse($result[0]['result']);
    }
}

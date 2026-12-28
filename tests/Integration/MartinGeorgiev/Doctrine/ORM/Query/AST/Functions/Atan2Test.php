<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Atan2;
use PHPUnit\Framework\Attributes\Test;

final class Atan2Test extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ATAN2' => Atan2::class,
        ];
    }

    #[Test]
    public function returns_the_two_argument_arc_tangent_from_numeric_literals(): void
    {
        $dql = 'SELECT ATAN2(1.0, 1.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.7853981633974483, $result[0]['result']);
    }

    #[Test]
    public function returns_the_two_argument_arc_tangent_from_entity_fields(): void
    {
        $dql = 'SELECT ATAN2(n.decimal1, n.decimal2) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.47335604183491503, $result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Atan2d;
use PHPUnit\Framework\Attributes\Test;

final class Atan2dTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ATAN2D' => Atan2d::class,
        ];
    }

    #[Test]
    public function returns_the_two_argument_arc_tangent_in_degrees_from_numeric_literals(): void
    {
        $dql = 'SELECT ATAN2D(1.0, 1.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(45.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_two_argument_arc_tangent_in_degrees_from_entity_fields(): void
    {
        $dql = 'SELECT ATAN2D(n.decimal1, n.decimal2) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(27.121303404158663, $result[0]['result']);
    }
}

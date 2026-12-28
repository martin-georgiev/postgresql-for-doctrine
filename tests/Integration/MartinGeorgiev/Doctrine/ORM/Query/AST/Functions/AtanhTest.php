<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Atanh;
use PHPUnit\Framework\Attributes\Test;

final class AtanhTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ATANH' => Atanh::class,
        ];
    }

    #[Test]
    public function returns_the_inverse_hyperbolic_tangent_from_a_numeric_literal(): void
    {
        $dql = 'SELECT ATANH(0.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_inverse_hyperbolic_tangent_from_an_entity_field(): void
    {
        $dql = 'SELECT ATANH(n.decimal2 / 100.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.20794636563521174, $result[0]['result']);
    }
}

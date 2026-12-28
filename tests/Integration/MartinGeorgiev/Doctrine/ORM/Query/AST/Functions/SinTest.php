<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Sin;
use PHPUnit\Framework\Attributes\Test;

final class SinTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'SIN' => Sin::class,
        ];
    }

    #[Test]
    public function returns_the_sine_from_a_literal(): void
    {
        $dql = 'SELECT SIN(0.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_sine_from_an_entity_field(): void
    {
        $dql = 'SELECT SIN(n.decimal1) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(-0.87969575997167, $result[0]['result']);
    }
}

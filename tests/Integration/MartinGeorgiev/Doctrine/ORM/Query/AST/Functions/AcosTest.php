<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Acos;
use PHPUnit\Framework\Attributes\Test;

final class AcosTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ACOS' => Acos::class,
        ];
    }

    #[Test]
    public function returns_the_arc_cosine_from_a_numeric_literal(): void
    {
        $dql = 'SELECT ACOS(1.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_arc_cosine_from_an_entity_field(): void
    {
        $dql = 'SELECT ACOS(n.decimal2 / 100.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.3643326195339043, $result[0]['result']);
    }
}

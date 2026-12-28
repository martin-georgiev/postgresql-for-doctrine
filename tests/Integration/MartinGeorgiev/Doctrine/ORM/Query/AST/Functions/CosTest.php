<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Cos;
use PHPUnit\Framework\Attributes\Test;

final class CosTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'COS' => Cos::class,
        ];
    }

    #[Test]
    public function returns_the_cosine_from_a_numeric_literal(): void
    {
        $dql = 'SELECT COS(0.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_cosine_from_an_entity_field(): void
    {
        $dql = 'SELECT COS(n.decimal1) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(-0.47553692799599256, $result[0]['result']);
    }
}

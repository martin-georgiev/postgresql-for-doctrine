<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Gcd;
use PHPUnit\Framework\Attributes\Test;

final class GcdTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'GCD' => Gcd::class,
        ];
    }

    #[Test]
    public function returns_the_greatest_common_divisor_from_numeric_literals(): void
    {
        $dql = 'SELECT GCD(12, 8) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(4, $result[0]['result']);
    }

    #[Test]
    public function returns_the_greatest_common_divisor_from_entity_fields(): void
    {
        $dql = 'SELECT GCD(n.integer1, n.integer2) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(10, $result[0]['result']);
    }
}

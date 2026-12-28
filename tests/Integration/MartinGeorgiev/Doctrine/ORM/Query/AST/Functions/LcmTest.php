<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Lcm;
use PHPUnit\Framework\Attributes\Test;

final class LcmTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'LCM' => Lcm::class,
        ];
    }

    #[Test]
    public function returns_the_least_common_multiple_from_numeric_literals(): void
    {
        $dql = 'SELECT LCM(12, 8) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(24, $result[0]['result']);
    }

    #[Test]
    public function returns_the_least_common_multiple_from_entity_fields(): void
    {
        $dql = 'SELECT LCM(n.integer1, n.integer2) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(20, $result[0]['result']);
    }
}

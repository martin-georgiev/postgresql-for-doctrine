<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Erfc;
use PHPUnit\Framework\Attributes\Test;

final class ErfcTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ERFC' => Erfc::class,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->requirePostgresVersion(170000, 'ERFC');
    }

    #[Test]
    public function returns_the_complementary_error_function_from_a_numeric_literal(): void
    {
        $dql = 'SELECT ERFC(1.0) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.15729920705028513, $result[0]['result']);
    }

    #[Test]
    public function returns_the_complementary_error_function_from_an_entity_field(): void
    {
        $dql = 'SELECT ERFC(n.decimal1 - 10) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.4795001221869535, $result[0]['result']);
    }
}

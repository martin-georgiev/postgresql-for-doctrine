<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Replace;
use PHPUnit\Framework\Attributes\Test;

final class ReplaceTest extends TextTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'REPLACE' => Replace::class,
        ];
    }

    #[Test]
    public function returns_the_replaced_value_from_a_literal(): void
    {
        $dql = "SELECT REPLACE(t.text1, 'test', 'replaced') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('this is a replaced string', $result[0]['result']);
    }

    #[Test]
    public function returns_the_replaced_value_from_entity_fields(): void
    {
        $dql = 'SELECT REPLACE(t.text1, \'test\', t.text2) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('this is a another test string string', $result[0]['result']);
    }
}

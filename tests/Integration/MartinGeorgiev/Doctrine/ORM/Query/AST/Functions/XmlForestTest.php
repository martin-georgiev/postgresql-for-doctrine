<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlForest;
use PHPUnit\Framework\Attributes\Test;

final class XmlForestTest extends TextTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'XMLFOREST' => XmlForest::class,
        ];
    }

    #[Test]
    public function creates_elements_from_a_literal(): void
    {
        $dql = "SELECT XMLFOREST('a < b' AS title) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<title>a &lt; b</title>', $result[0]['result']);
    }

    #[Test]
    public function creates_elements_from_an_entity_field(): void
    {
        $dql = 'SELECT XMLFOREST(t.text1 AS title) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<title>foo</title>', $result[0]['result']);
    }

    #[Test]
    public function creates_elements_with_several_values(): void
    {
        $dql = "SELECT XMLFOREST(t.id AS order, t.text1 AS unitName, t.text2 AS 'data-sku') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<order>3</order><unitName>foo</unitName><data-sku>bar</data-sku>', $result[0]['result']);
    }
}

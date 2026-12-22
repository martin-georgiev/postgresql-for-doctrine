<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlElement;
use PHPUnit\Framework\Attributes\Test;

final class XmlElementTest extends TextTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'XMLELEMENT' => XmlElement::class,
        ];
    }

    #[Test]
    public function creates_an_element_from_a_literal(): void
    {
        $dql = "SELECT XMLELEMENT('item', 'a < b') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<item>a &lt; b</item>', $result[0]['result']);
    }

    #[Test]
    public function creates_an_element_from_an_entity_field(): void
    {
        $dql = "SELECT XMLELEMENT('item', t.text1) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<item>foo</item>', $result[0]['result']);
    }

    #[Test]
    public function creates_an_element_without_content(): void
    {
        $dql = "SELECT XMLELEMENT('item') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<item/>', $result[0]['result']);
    }

    #[Test]
    public function creates_an_element_with_attributes(): void
    {
        $dql = "SELECT XMLELEMENT('Item', XMLATTRIBUTES(t.id AS order, t.text2 AS 'data-sku'), t.text1) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<Item order="3" data-sku="bar">foo</Item>', $result[0]['result']);
    }

    #[Test]
    public function creates_an_element_with_several_contents(): void
    {
        $dql = "SELECT XMLELEMENT('item', t.text1, XMLELEMENT('note', t.text2)) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts t
                WHERE t.id = 3";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('<item>foo<note>bar</note></item>', $result[0]['result']);
    }
}

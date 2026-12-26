<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Doctrine\ORM\Query\QueryException;
use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidXmlNameException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlAgg;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlElement;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlForest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class XmlElementTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'XMLAGG' => XmlAgg::class,
            'XMLELEMENT' => XmlElement::class,
            'XMLFOREST' => XmlForest::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'creates an empty element' => 'SELECT xmlelement(NAME "item") AS sclr_0 FROM ContainsTexts c0_',
            'creates an element with content' => 'SELECT xmlelement(NAME "item", c0_.text1) AS sclr_0 FROM ContainsTexts c0_',
            'creates an element with several contents' => 'SELECT xmlelement(NAME "item", c0_.text1, \' \', c0_.id) AS sclr_0 FROM ContainsTexts c0_',
            'creates an element with attributes only' => 'SELECT xmlelement(NAME "item", xmlattributes(c0_.id AS "id")) AS sclr_0 FROM ContainsTexts c0_',
            'creates an element with attributes and contents' => 'SELECT xmlelement(NAME "item", xmlattributes(c0_.id AS "id", c0_.text2 AS "data-sku"), c0_.text1, c0_.text2) AS sclr_0 FROM ContainsTexts c0_',
            'accepts lowercase keywords' => 'SELECT xmlelement(NAME "item", xmlattributes(c0_.id AS "id")) AS sclr_0 FROM ContainsTexts c0_',
            'preserves the casing of names' => 'SELECT xmlelement(NAME "LineItem", xmlattributes(c0_.id AS "itemId")) AS sclr_0 FROM ContainsTexts c0_',
            'accepts DQL keywords as names' => 'SELECT xmlelement(NAME "order", xmlattributes(c0_.id AS "index", c0_.text1 AS "group")) AS sclr_0 FROM ContainsTexts c0_',
            'accepts numbers, arithmetic and parameters as content' => 'SELECT xmlelement(NAME "item", -1, 1.5, c0_.id + 1, ?) AS sclr_0 FROM ContainsTexts c0_',
            'accepts arithmetic on a function call as content' => 'SELECT xmlelement(NAME "item", COALESCE(c0_.id, 0) + 1) AS sclr_0 FROM ContainsTexts c0_',
            'accepts function calls and aggregates as content' => 'SELECT xmlelement(NAME "item", UPPER(c0_.text1), COUNT(c0_.id)) AS sclr_0 FROM ContainsTexts c0_',
            'accepts a subselect as content' => 'SELECT xmlelement(NAME "item", (SELECT MAX(c0_.text1) AS sclr_1 FROM ContainsTexts c0_)) AS sclr_0 FROM ContainsTexts c1_',
            'nests elements and forests' => 'SELECT xmlelement(NAME "order", xmlelement(NAME "item", xmlattributes(c0_.id AS "id"), c0_.text1), xmlforest(c0_.text2 AS "note")) AS sclr_0 FROM ContainsTexts c0_',
            'wraps aggregated elements' => 'SELECT xmlelement(NAME "items", xmlagg(xmlelement(NAME "item", xmlattributes(c0_.id AS "id"), c0_.text1) ORDER BY c0_.id ASC)) AS sclr_0 FROM ContainsTexts c0_',
            'confines an injection attempt to the element name' => 'SELECT xmlelement(NAME "a"", (SELECT version()) AS ""b") AS sclr_0 FROM ContainsTexts c0_',
            'confines an injection attempt to the attribute name' => 'SELECT xmlelement(NAME "item", xmlattributes(c0_.id AS "a"", (SELECT version()) AS ""b")) AS sclr_0 FROM ContainsTexts c0_',
            'accepts a name of the maximum length' => 'SELECT xmlelement(NAME "aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa") AS sclr_0 FROM ContainsTexts c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'creates an empty element' => \sprintf("SELECT XMLELEMENT('item') FROM %s e", ContainsTexts::class),
            'creates an element with content' => \sprintf("SELECT XMLELEMENT('item', e.text1) FROM %s e", ContainsTexts::class),
            'creates an element with several contents' => \sprintf("SELECT XMLELEMENT('item', e.text1, ' ', e.id) FROM %s e", ContainsTexts::class),
            'creates an element with attributes only' => \sprintf("SELECT XMLELEMENT('item', XMLATTRIBUTES(e.id AS id)) FROM %s e", ContainsTexts::class),
            'creates an element with attributes and contents' => \sprintf("SELECT XMLELEMENT('item', XMLATTRIBUTES(e.id AS id, e.text2 AS 'data-sku'), e.text1, e.text2) FROM %s e", ContainsTexts::class),
            'accepts lowercase keywords' => \sprintf("SELECT xmlelement('item', xmlattributes(e.id as id)) FROM %s e", ContainsTexts::class),
            'preserves the casing of names' => \sprintf("SELECT XMLELEMENT('LineItem', XMLATTRIBUTES(e.id AS itemId)) FROM %s e", ContainsTexts::class),
            'accepts DQL keywords as names' => \sprintf("SELECT XMLELEMENT('order', XMLATTRIBUTES(e.id AS index, e.text1 AS group)) FROM %s e", ContainsTexts::class),
            'accepts numbers, arithmetic and parameters as content' => \sprintf("SELECT XMLELEMENT('item', -1, 1.5, e.id + 1, :content) FROM %s e", ContainsTexts::class),
            'accepts arithmetic on a function call as content' => \sprintf("SELECT XMLELEMENT('item', COALESCE(e.id, 0) + 1) FROM %s e", ContainsTexts::class),
            'accepts function calls and aggregates as content' => \sprintf("SELECT XMLELEMENT('item', UPPER(e.text1), COUNT(e.id)) FROM %s e", ContainsTexts::class),
            'accepts a subselect as content' => \sprintf('SELECT XMLELEMENT(\'item\', (SELECT MAX(s.text1) FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsTexts s)) FROM %s e', ContainsTexts::class),
            'nests elements and forests' => \sprintf("SELECT XMLELEMENT('order', XMLELEMENT('item', XMLATTRIBUTES(e.id AS id), e.text1), XMLFOREST(e.text2 AS note)) FROM %s e", ContainsTexts::class),
            'wraps aggregated elements' => \sprintf("SELECT XMLELEMENT('items', XMLAGG(XMLELEMENT('item', XMLATTRIBUTES(e.id AS id), e.text1) ORDER BY e.id ASC)) FROM %s e", ContainsTexts::class),
            'confines an injection attempt to the element name' => \sprintf('SELECT XMLELEMENT(\'a", (SELECT version()) AS "b\') FROM %s e', ContainsTexts::class),
            'confines an injection attempt to the attribute name' => \sprintf('SELECT XMLELEMENT(\'item\', XMLATTRIBUTES(e.id AS \'a", (SELECT version()) AS "b\')) FROM %s e', ContainsTexts::class),
            'accepts a name of the maximum length' => \sprintf("SELECT XMLELEMENT('aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa') FROM %s e", ContainsTexts::class),
        ];
    }

    #[DataProvider('provideMalformedClauses')]
    #[Test]
    public function throws_exception_for_malformed_clause(string $clause): void
    {
        $this->expectException(QueryException::class);

        $dql = \sprintf('SELECT %s FROM %s e', $clause, ContainsTexts::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideMalformedClauses(): array
    {
        return [
            'missing name' => ['XMLELEMENT()'],
            'name given as an identifier' => ['XMLELEMENT(item)'],
            'name given as a field' => ['XMLELEMENT(e.text1)'],
            'SQL NAME keyword' => ['XMLELEMENT(NAME item)'],
            'attribute without AS' => ["XMLELEMENT('item', XMLATTRIBUTES(e.id))"],
            'attribute without a name after AS' => ["XMLELEMENT('item', XMLATTRIBUTES(e.id AS))"],
            'empty attribute list' => ["XMLELEMENT('item', XMLATTRIBUTES())"],
            'attributes after content' => ["XMLELEMENT('item', e.text1, XMLATTRIBUTES(e.id AS id))"],
            'attributes given twice' => ["XMLELEMENT('item', XMLATTRIBUTES(e.id AS id), XMLATTRIBUTES(e.text1 AS name))"],
            'content with AS' => ["XMLELEMENT('item', e.text1 AS name)"],
            'trailing comma' => ["XMLELEMENT('item', )"],
        ];
    }

    #[DataProvider('provideInvalidNames')]
    #[Test]
    public function throws_exception_for_invalid_name(string $clause): void
    {
        $this->expectException(InvalidXmlNameException::class);

        $dql = \sprintf('SELECT %s FROM %s e', $clause, ContainsTexts::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInvalidNames(): array
    {
        return [
            'empty element name' => ["XMLELEMENT('')"],
            'empty attribute name' => ["XMLELEMENT('item', XMLATTRIBUTES(e.id AS ''))"],
            'element name PostgreSQL would truncate' => [\sprintf("XMLELEMENT('%s')", \str_repeat('a', 64))],
            'attribute name PostgreSQL would truncate' => [\sprintf("XMLELEMENT('item', XMLATTRIBUTES(e.id AS %s))", \str_repeat('a', 64))],
        ];
    }
}

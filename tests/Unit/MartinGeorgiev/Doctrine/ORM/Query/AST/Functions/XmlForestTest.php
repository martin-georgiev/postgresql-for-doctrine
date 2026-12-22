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

final class XmlForestTest extends TestCase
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
            'creates one element' => 'SELECT xmlforest(c0_.text1 AS "title") AS sclr_0 FROM ContainsTexts c0_',
            'creates several elements' => 'SELECT xmlforest(c0_.text1 AS "title", c0_.id AS "id", \'x\' AS "mark") AS sclr_0 FROM ContainsTexts c0_',
            'accepts lowercase keywords' => 'SELECT xmlforest(c0_.text1 AS "title") AS sclr_0 FROM ContainsTexts c0_',
            'preserves the casing of names' => 'SELECT xmlforest(c0_.text1 AS "unitPrice") AS sclr_0 FROM ContainsTexts c0_',
            'accepts DQL keywords as names' => 'SELECT xmlforest(c0_.id AS "order", c0_.id AS "group", c0_.id AS "index", c0_.id AS "name", c0_.id AS "select") AS sclr_0 FROM ContainsTexts c0_',
            'accepts a string literal as a name' => 'SELECT xmlforest(c0_.text1 AS "unit-price") AS sclr_0 FROM ContainsTexts c0_',
            'accepts numbers, arithmetic and parameters as values' => 'SELECT xmlforest(-1 AS "a", c0_.id * 2 AS "b", ? AS "c") AS sclr_0 FROM ContainsTexts c0_',
            'nests elements and forests' => 'SELECT xmlforest(xmlforest(c0_.text1 AS "title") AS "head", xmlelement(NAME "p", c0_.text2) AS "body") AS sclr_0 FROM ContainsTexts c0_',
            'is aggregated' => 'SELECT xmlagg(xmlforest(c0_.text1 AS "title")) AS sclr_0 FROM ContainsTexts c0_',
            'confines an injection attempt to the name' => 'SELECT xmlforest(c0_.id AS "a"", (SELECT version()) AS ""b") AS sclr_0 FROM ContainsTexts c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'creates one element' => \sprintf('SELECT XMLFOREST(e.text1 AS title) FROM %s e', ContainsTexts::class),
            'creates several elements' => \sprintf("SELECT XMLFOREST(e.text1 AS title, e.id AS id, 'x' AS mark) FROM %s e", ContainsTexts::class),
            'accepts lowercase keywords' => \sprintf('SELECT xmlforest(e.text1 as title) FROM %s e', ContainsTexts::class),
            'preserves the casing of names' => \sprintf('SELECT XMLFOREST(e.text1 AS unitPrice) FROM %s e', ContainsTexts::class),
            'accepts DQL keywords as names' => \sprintf('SELECT XMLFOREST(e.id AS order, e.id AS group, e.id AS index, e.id AS name, e.id AS select) FROM %s e', ContainsTexts::class),
            'accepts a string literal as a name' => \sprintf("SELECT XMLFOREST(e.text1 AS 'unit-price') FROM %s e", ContainsTexts::class),
            'accepts numbers, arithmetic and parameters as values' => \sprintf('SELECT XMLFOREST(-1 AS a, e.id * 2 AS b, :value AS c) FROM %s e', ContainsTexts::class),
            'nests elements and forests' => \sprintf("SELECT XMLFOREST(XMLFOREST(e.text1 AS title) AS head, XMLELEMENT('p', e.text2) AS body) FROM %s e", ContainsTexts::class),
            'is aggregated' => \sprintf('SELECT XMLAGG(XMLFOREST(e.text1 AS title)) FROM %s e', ContainsTexts::class),
            'confines an injection attempt to the name' => \sprintf('SELECT XMLFOREST(e.id AS \'a", (SELECT version()) AS "b\') FROM %s e', ContainsTexts::class),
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
            'no values' => ['XMLFOREST()'],
            'value without AS' => ['XMLFOREST(e.text1)'],
            'later value without AS' => ['XMLFOREST(e.text1 AS title, e.text2)'],
            'name without AS' => ['XMLFOREST(e.text1 title)'],
            'missing name after AS' => ['XMLFOREST(e.text1 AS)'],
            'number as a name' => ['XMLFOREST(e.text1 AS 1)'],
            'trailing comma' => ['XMLFOREST(e.text1 AS title, )'],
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
            'empty name' => ["XMLFOREST(e.text1 AS '')"],
            'name PostgreSQL would truncate' => [\sprintf('XMLFOREST(e.text1 AS %s)', \str_repeat('a', 64))],
        ];
    }
}

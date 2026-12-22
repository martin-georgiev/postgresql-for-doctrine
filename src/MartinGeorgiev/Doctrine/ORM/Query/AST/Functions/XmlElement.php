<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits\KeywordIdentifierTrait;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits\XmlNamedValueTrait;
use MartinGeorgiev\Utils\DoctrineLexer;
use MartinGeorgiev\Utils\DoctrineOrm;

/**
 * Implementation of PostgreSQL XMLELEMENT().
 *
 * Creates an XML element with optional attributes and content.
 *
 * The element name is a string literal in DQL, as in XMLPI. It becomes a quoted SQL NAME identifier, so its casing is preserved
 * and PostgreSQL escapes any character illegal in an XML name.
 * XMLATTRIBUTES can only follow the element name, and every attribute requires AS with an identifier or a string literal.
 *
 * DQL: XMLELEMENT('item', XMLATTRIBUTES(e.id AS id), e.name) → SQL: xmlelement(NAME "item", xmlattributes(e.id AS "id"), e.name)
 *
 * @see https://www.postgresql.org/docs/18/functions-xml.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT XMLELEMENT('item', e.name) FROM Entity e"
 * @example Using it in DQL with attributes: "SELECT XMLELEMENT('item', XMLATTRIBUTES(e.id AS id, e.sku AS 'data-sku'), e.name) FROM Entity e"
 */
class XmlElement extends FunctionNode
{
    use KeywordIdentifierTrait;
    use XmlNamedValueTrait;

    private string $elementName = '';

    /**
     * @var list<array{value: Node, name: string}>
     */
    private array $attributes = [];

    /**
     * @var list<Node>
     */
    private array $contents = [];

    public function parse(Parser $parser): void
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        $lexer = $parser->getLexer();
        $commaType = $shouldUseLexer ? Lexer::T_COMMA : TokenType::T_COMMA;

        $parser->match($shouldUseLexer ? Lexer::T_IDENTIFIER : TokenType::T_IDENTIFIER);
        $parser->match($shouldUseLexer ? Lexer::T_OPEN_PARENTHESIS : TokenType::T_OPEN_PARENTHESIS);

        $parser->match($shouldUseLexer ? Lexer::T_STRING : TokenType::T_STRING);

        $this->elementName = $this->readMatchedXmlName($parser);

        $canTakeAttributes = true;
        while (DoctrineLexer::getLookaheadType($lexer) === $commaType) {
            $parser->match($commaType);

            if ($canTakeAttributes && $this->isNextXmlAttributes($parser)) {
                $this->attributes = $this->parseXmlAttributes($parser);
            } else {
                $this->contents[] = $this->parseXmlValue($parser);
            }

            $canTakeAttributes = false;
        }

        $parser->match($shouldUseLexer ? Lexer::T_CLOSE_PARENTHESIS : TokenType::T_CLOSE_PARENTHESIS);
    }

    private function isNextXmlAttributes(Parser $parser): bool
    {
        $lexer = $parser->getLexer();

        return $this->isKeywordIdentifier($lexer->lookahead, 'XMLATTRIBUTES')
            && DoctrineLexer::getTokenField($lexer->glimpse(), 'value') === '(';
    }

    /**
     * @return non-empty-list<array{value: Node, name: string}>
     */
    private function parseXmlAttributes(Parser $parser): array
    {
        $shouldUseLexer = DoctrineOrm::isPre219();

        $this->matchKeywordIdentifier($parser, 'XMLATTRIBUTES');
        $parser->match($shouldUseLexer ? Lexer::T_OPEN_PARENTHESIS : TokenType::T_OPEN_PARENTHESIS);

        $attributes = $this->parseNamedValues($parser);

        $parser->match($shouldUseLexer ? Lexer::T_CLOSE_PARENTHESIS : TokenType::T_CLOSE_PARENTHESIS);

        return $attributes;
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        $arguments = ['NAME '.$this->quoteXmlName($this->elementName)];
        if ($this->attributes !== []) {
            $arguments[] = \sprintf('xmlattributes(%s)', $this->getNamedValuesSql($this->attributes, $sqlWalker));
        }

        foreach ($this->contents as $content) {
            $arguments[] = $this->getXmlValueSql($content, $sqlWalker);
        }

        return \sprintf('xmlelement(%s)', \implode(', ', $arguments));
    }
}

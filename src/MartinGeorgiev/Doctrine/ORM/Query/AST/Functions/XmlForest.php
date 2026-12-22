<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits\XmlNamedValueTrait;
use MartinGeorgiev\Utils\DoctrineOrm;

/**
 * Implementation of PostgreSQL XMLFOREST().
 *
 * Creates a sequence of XML elements, one for each named value that is not null.
 *
 * AS is required for every value. The name after it is an identifier, or a string literal when it holds
 * characters an identifier cannot, such as a hyphen. Its casing is preserved.
 *
 * @see https://www.postgresql.org/docs/18/functions-xml.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT XMLFOREST(e.name AS name, e.price AS price) FROM Entity e"
 * @example Using it in DQL with a quoted name: "SELECT XMLFOREST(e.price AS 'unit-price') FROM Entity e"
 */
class XmlForest extends FunctionNode
{
    use XmlNamedValueTrait;

    /**
     * @var list<array{value: Node, name: string}>
     */
    private array $elements = [];

    public function parse(Parser $parser): void
    {
        $shouldUseLexer = DoctrineOrm::isPre219();

        $parser->match($shouldUseLexer ? Lexer::T_IDENTIFIER : TokenType::T_IDENTIFIER);
        $parser->match($shouldUseLexer ? Lexer::T_OPEN_PARENTHESIS : TokenType::T_OPEN_PARENTHESIS);

        $this->elements = $this->parseNamedValues($parser);

        $parser->match($shouldUseLexer ? Lexer::T_CLOSE_PARENTHESIS : TokenType::T_CLOSE_PARENTHESIS);
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        return \sprintf('xmlforest(%s)', $this->getNamedValuesSql($this->elements, $sqlWalker));
    }
}

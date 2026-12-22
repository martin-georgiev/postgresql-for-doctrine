<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits;

use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\AST\Subselect;
use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidXmlNameException;
use MartinGeorgiev\Utils\DoctrineLexer;
use MartinGeorgiev\Utils\DoctrineOrm;

/**
 * Parses the "value AS name" lists of XMLATTRIBUTES and XMLFOREST.
 *
 * @internal
 *
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
trait XmlNamedValueTrait
{
    /**
     * @var int
     */
    private const MAXIMUM_IDENTIFIER_BYTES = 63;

    /**
     * @return non-empty-list<array{value: Node, name: string}>
     */
    private function parseNamedValues(Parser $parser): array
    {
        $commaType = DoctrineOrm::isPre219() ? Lexer::T_COMMA : TokenType::T_COMMA;

        $namedValues = [$this->parseNamedValue($parser)];
        while (DoctrineLexer::getLookaheadType($parser->getLexer()) === $commaType) {
            $parser->match($commaType);
            $namedValues[] = $this->parseNamedValue($parser);
        }

        return $namedValues;
    }

    /**
     * @return array{value: Node, name: string}
     */
    private function parseNamedValue(Parser $parser): array
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        $lexer = $parser->getLexer();

        $value = $this->parseXmlValue($parser);

        $parser->match($shouldUseLexer ? Lexer::T_AS : TokenType::T_AS);

        $stringType = $shouldUseLexer ? Lexer::T_STRING : TokenType::T_STRING;
        $isAQuotedName = DoctrineLexer::getLookaheadType($lexer) === $stringType;
        // T_IDENTIFIER also matches every DQL keyword
        $parser->match($isAQuotedName ? $stringType : ($shouldUseLexer ? Lexer::T_IDENTIFIER : TokenType::T_IDENTIFIER));

        return ['value' => $value, 'name' => $this->readMatchedXmlName($parser)];
    }

    private function readMatchedXmlName(Parser $parser): string
    {
        $name = DoctrineLexer::getTokenValue($parser->getLexer());
        if (!\is_string($name) || $name === '') {
            throw InvalidXmlNameException::forEmptyName($this->name);
        }

        if (\strlen($name) > self::MAXIMUM_IDENTIFIER_BYTES) {
            throw InvalidXmlNameException::forTooLongName($this->name, $name, self::MAXIMUM_IDENTIFIER_BYTES);
        }

        return $name;
    }

    private function parseXmlValue(Parser $parser): Node
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        $lexer = $parser->getLexer();

        $isASubselect = DoctrineLexer::getLookaheadType($lexer) === ($shouldUseLexer ? Lexer::T_OPEN_PARENTHESIS : TokenType::T_OPEN_PARENTHESIS)
            && DoctrineLexer::getTokenField($lexer->glimpse(), 'type') === ($shouldUseLexer ? Lexer::T_SELECT : TokenType::T_SELECT);
        $value = $isASubselect ? $parser->StringExpression() : $parser->SimpleArithmeticExpression();
        if (!$value instanceof Node) {
            $parser->syntaxError('an expression');
        }

        return $value;
    }

    private function quoteXmlName(string $name): string
    {
        return '"'.\str_replace('"', '""', $name).'"';
    }

    private function getXmlValueSql(Node $value, SqlWalker $sqlWalker): string
    {
        $sql = $value->dispatch($sqlWalker);

        return $value instanceof Subselect ? '('.$sql.')' : $sql;
    }

    /**
     * @param list<array{value: Node, name: string}> $namedValues
     */
    private function getNamedValuesSql(array $namedValues, SqlWalker $sqlWalker): string
    {
        return \implode(', ', \array_map(
            fn (array $namedValue): string => $this->getXmlValueSql($namedValue['value'], $sqlWalker).' AS '.$this->quoteXmlName($namedValue['name']),
            $namedValues
        ));
    }
}

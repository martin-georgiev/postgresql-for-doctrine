<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits\DistinctableTrait;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits\OrderableTrait;
use MartinGeorgiev\Utils\DoctrineOrm;

/**
 * Parses a function that PostgreSQL overloads: a plain function with two values, an aggregate with one unless it is an array.
 *
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
abstract class BaseAggregateOrDyadicFunction extends BaseFunction implements OverloadedAggregateFunction
{
    use DistinctableTrait;
    use OrderableTrait;

    private ?Node $secondArgument = null;

    abstract protected function getFunctionName(): string;

    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype(\sprintf('%s(%%s)', $this->getFunctionName()));
    }

    public function parse(Parser $parser): void
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        $lexer = $parser->getLexer();
        $commaType = $shouldUseLexer ? Lexer::T_COMMA : TokenType::T_COMMA;

        $this->customizeFunction();

        $parser->match($shouldUseLexer ? Lexer::T_IDENTIFIER : TokenType::T_IDENTIFIER);
        $parser->match($shouldUseLexer ? Lexer::T_OPEN_PARENTHESIS : TokenType::T_OPEN_PARENTHESIS);

        $this->parseDistinctClause($parser);
        $this->expression = $parser->StringPrimary();

        $hasSecondArgument = !$this->isDistinct && $lexer->isNextToken($commaType);
        if ($hasSecondArgument) {
            $parser->match($commaType);
            $this->secondArgument = $parser->StringPrimary();

            if ($lexer->isNextToken($commaType)) {
                throw InvalidArgumentForVariadicFunctionException::between($this->getFunctionName(), 1, 2);
            }
        } else {
            $this->parseOrderByClause($parser);
        }

        $parser->match($shouldUseLexer ? Lexer::T_CLOSE_PARENTHESIS : TokenType::T_CLOSE_PARENTHESIS);
    }

    public function canBeAggregateCall(): bool
    {
        $hasSecondArgument = $this->secondArgument instanceof Node;

        return !$hasSecondArgument;
    }

    public function getSql(SqlWalker $sqlWalker): string
    {
        $firstArgument = $this->expression->dispatch($sqlWalker);
        $arguments = $this->secondArgument instanceof Node
            ? $firstArgument.', '.$this->secondArgument->dispatch($sqlWalker)
            : $this->getOptionalDistinctClause().$firstArgument.$this->getOptionalOrderByClause($sqlWalker);

        return \sprintf($this->functionPrototype, $arguments);
    }
}

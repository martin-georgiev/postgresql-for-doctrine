<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits;

use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\AST\OrderByClause;
use Doctrine\ORM\Query\AST\OrderByItem;
use Doctrine\ORM\Query\AST\Subselect;
use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\SqlWalker;
use Doctrine\ORM\Query\TokenType;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\ParserException;
use MartinGeorgiev\Utils\DoctrineOrm;

/**
 * @internal
 */
trait OrderableTrait
{
    use KeywordIdentifierTrait;

    protected Node $expression;

    protected ?OrderByClause $orderByClause = null;

    /**
     * Doctrine's OrderByItem has no slot for the nulls order, so it is kept here at the position of its item.
     *
     * @var list<'FIRST'|'LAST'|null>
     */
    private array $nullsOrders = [];

    protected function parseOrderByClause(Parser $parser): void
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        $lexer = $parser->getLexer();

        if ($lexer->isNextToken($shouldUseLexer ? Lexer::T_ORDER : TokenType::T_ORDER)) {
            $this->orderByClause = $this->parseRequiredOrderByClause($parser);
        }
    }

    protected function parseRequiredOrderByClause(Parser $parser): OrderByClause
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        $lexer = $parser->getLexer();

        $parser->match($shouldUseLexer ? Lexer::T_ORDER : TokenType::T_ORDER);
        $parser->match($shouldUseLexer ? Lexer::T_BY : TokenType::T_BY);

        $orderByItems = [$parser->OrderByItem()];
        $nullsOrders = [$this->parseNullsOrder($parser)];

        while ($lexer->isNextToken($shouldUseLexer ? Lexer::T_COMMA : TokenType::T_COMMA)) {
            $parser->match($shouldUseLexer ? Lexer::T_COMMA : TokenType::T_COMMA);

            $orderByItems[] = $parser->OrderByItem();
            $nullsOrders[] = $this->parseNullsOrder($parser);
        }

        $this->nullsOrders = $nullsOrders;

        return new OrderByClause($orderByItems);
    }

    /**
     * @return 'FIRST'|'LAST'|null
     */
    private function parseNullsOrder(Parser $parser): ?string
    {
        $lexer = $parser->getLexer();
        if (!$this->isKeywordIdentifier($lexer->lookahead, 'NULLS')) {
            return null;
        }

        $this->matchKeywordIdentifier($parser, 'NULLS');

        foreach (['FIRST', 'LAST'] as $nullsOrder) {
            if ($this->isKeywordIdentifier($lexer->lookahead, $nullsOrder)) {
                $this->matchKeywordIdentifier($parser, $nullsOrder);

                return $nullsOrder;
            }
        }

        $parser->syntaxError('FIRST or LAST');
    }

    protected function getOptionalOrderByClause(SqlWalker $sqlWalker): string
    {
        if (!$this->orderByClause instanceof OrderByClause) {
            return '';
        }

        return ' '.$this->walkOrderByClauseLeavingTheOuterQueryOrderIntact($sqlWalker, $this->orderByClause);
    }

    /**
     * Doctrine's walkOrderByClause() appends the #[OrderBy] columns of a fetch-joined collection, and walkOrderByItem()
     * records each column it renders so the outer query skips it. Both belong to the outer query, not to this ORDER BY.
     */
    private function walkOrderByClauseLeavingTheOuterQueryOrderIntact(SqlWalker $sqlWalker, OrderByClause $orderByClause): string
    {
        $orderByItems = \array_map(
            static function (OrderByItem $orderByItem, ?string $nullsOrder) use ($sqlWalker): string {
                $expression = $orderByItem->expression;
                $isASelectListAlias = !$expression instanceof Node;
                if ($isASelectListAlias) {
                    throw ParserException::forSelectListAliasInOrderBy();
                }

                $sql = $expression->dispatch($sqlWalker);

                return ($expression instanceof Subselect ? '('.$sql.')' : $sql).' '.\strtoupper($orderByItem->type).($nullsOrder === null ? '' : ' NULLS '.$nullsOrder);
            },
            $orderByClause->orderByItems,
            $this->nullsOrders
        );

        return 'ORDER BY '.\implode(', ', $orderByItems);
    }
}

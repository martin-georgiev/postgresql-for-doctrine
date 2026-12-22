<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Traits;

use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\TokenType;
use MartinGeorgiev\Utils\DoctrineLexer;
use MartinGeorgiev\Utils\DoctrineOrm;

/**
 * Matches SQL keywords DQL does not know, which the lexer therefore hands over as identifiers.
 *
 * @internal
 *
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
trait KeywordIdentifierTrait
{
    private function matchKeywordIdentifier(Parser $parser, string $keyword): void
    {
        if (!$this->isKeywordIdentifier($parser->getLexer()->lookahead, $keyword)) {
            $parser->syntaxError($keyword);
        }

        $parser->match(DoctrineOrm::isPre219() ? Lexer::T_IDENTIFIER : TokenType::T_IDENTIFIER);
    }

    private function isKeywordIdentifier(mixed $token, string $keyword): bool
    {
        $shouldUseLexer = DoctrineOrm::isPre219();
        if (DoctrineLexer::getTokenField($token, 'type') !== ($shouldUseLexer ? Lexer::T_IDENTIFIER : TokenType::T_IDENTIFIER)) {
            return false;
        }

        $value = DoctrineLexer::getTokenField($token, 'value');

        return \is_string($value) && \strtoupper($value) === $keyword;
    }
}

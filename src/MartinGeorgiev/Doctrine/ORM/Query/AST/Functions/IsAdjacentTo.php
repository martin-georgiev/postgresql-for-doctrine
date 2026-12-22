<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL -|- operator.
 *
 * Checks whether two ranges or multiranges are adjacent.
 *
 * @see https://www.postgresql.org/docs/18/functions-range.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE IS_ADJACENT_TO(e.period1, e.period2) = TRUE"
 */
class IsAdjacentTo extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s -|- %s)');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

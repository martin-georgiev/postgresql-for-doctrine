<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL LOWER_INF().
 *
 * Checks whether a range or multirange has no lower bound.
 *
 * @see https://www.postgresql.org/docs/18/functions-range.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE LOWER_INF(e.period) = TRUE"
 */
class LowerInf extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('lower_inf(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

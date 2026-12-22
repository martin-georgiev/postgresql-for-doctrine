<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL LOWER_INC().
 *
 * Checks whether the lower bound of a range or multirange is inclusive.
 *
 * @see https://www.postgresql.org/docs/18/functions-range.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE LOWER_INC(e.period) = TRUE"
 */
class LowerInc extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('lower_inc(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

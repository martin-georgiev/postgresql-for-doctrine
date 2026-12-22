<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL ISEMPTY().
 *
 * Checks whether a range or multirange is empty.
 *
 * @see https://www.postgresql.org/docs/18/functions-range.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE ISEMPTY(e.period) = TRUE"
 */
class IsEmpty extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('isempty(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

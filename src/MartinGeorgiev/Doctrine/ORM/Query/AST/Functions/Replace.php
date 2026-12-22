<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL REPLACE().
 *
 * Replaces every occurrence of a substring within a string with another substring.
 *
 * @see https://www.postgresql.org/docs/18/functions-string.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT REPLACE(e.text1, 'foo', 'bar') FROM Entity e"
 */
class Replace extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('replace(%s, %s, %s)');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

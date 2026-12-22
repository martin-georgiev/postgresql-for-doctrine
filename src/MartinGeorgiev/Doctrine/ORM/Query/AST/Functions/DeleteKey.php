<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Implementation of PostgreSQL jsonb - operator.
 *
 * Deletes a top-level key from a JSON object, or matching strings from a JSON array. A text array deletes several at once.
 *
 * @see https://www.postgresql.org/docs/18/functions-json.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT DELETE_KEY(e.jsonbObject, 'key') FROM Entity e"
 */
class DeleteKey extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('((%s) - (%s))');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

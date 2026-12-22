<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostgreSQL pgvector COSINE_DISTANCE().
 *
 * Returns the cosine distance between two vectors (1 - cosine similarity). Range: 0 to 2.
 * Uses the <=> operator, because ORDER BY cannot use an HNSW or IVFFlat index through the SQL function.
 *
 * @see https://github.com/pgvector/pgvector
 * @since 4.4
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT e.id, COSINE_DISTANCE(e.embedding, :vector) AS HIDDEN distance FROM Entity e ORDER BY distance"
 */
class CosineDistance extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s <=> (%s))');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

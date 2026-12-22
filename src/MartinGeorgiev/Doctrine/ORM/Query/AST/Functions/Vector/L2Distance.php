<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostgreSQL pgvector L2_DISTANCE().
 *
 * Returns the L2 distance between two vectors. A smaller value indicates greater similarity.
 * Uses the <-> operator, because ORDER BY cannot use an HNSW or IVFFlat index through the SQL function.
 *
 * @see https://github.com/pgvector/pgvector
 * @since 4.4
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT e.id, L2_DISTANCE(e.embedding, :vector) AS HIDDEN distance FROM Entity e ORDER BY distance"
 */
class L2Distance extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s <-> (%s))');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

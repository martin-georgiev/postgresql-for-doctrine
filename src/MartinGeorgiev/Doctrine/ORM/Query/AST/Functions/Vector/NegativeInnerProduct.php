<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostgreSQL pgvector <#> operator.
 *
 * Returns the negative inner product of two vectors, so that ascending order puts the most similar first.
 * ORDER BY can use an HNSW or IVFFlat index. Use INNER_PRODUCT for the actual inner product value.
 *
 * @see https://github.com/pgvector/pgvector
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT e.id, NEGATIVE_INNER_PRODUCT(e.embedding, :vector) AS HIDDEN distance FROM Entity e ORDER BY distance"
 */
class NegativeInnerProduct extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s <#> (%s))');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

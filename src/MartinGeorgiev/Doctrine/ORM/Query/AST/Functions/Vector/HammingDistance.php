<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostgreSQL pgvector <~> operator.
 *
 * Returns the number of differing bits between two bit strings of equal length.
 * Works on bit columns, not vector columns. ORDER BY can use an HNSW or IVFFlat index.
 * Requires pgvector 0.7.0 or later.
 *
 * @see https://github.com/pgvector/pgvector
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT e.id, HAMMING_DISTANCE(e.bits, :bits) AS HIDDEN distance FROM Entity e ORDER BY distance"
 */
class HammingDistance extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s <~> (%s))');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

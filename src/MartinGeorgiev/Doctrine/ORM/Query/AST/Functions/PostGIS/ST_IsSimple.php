<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostGIS ST_IsSimple().
 *
 * Returns true if the geometry has no anomalous points, such as self-intersection or self-tangency.
 *
 * @see https://postgis.net/docs/ST_IsSimple.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE ST_ISSIMPLE(g.geometry) = TRUE"
 */
class ST_IsSimple extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('ST_IsSimple(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

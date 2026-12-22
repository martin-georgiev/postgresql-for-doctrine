<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostGIS ST_ZMax().
 *
 * Returns the maximum Z coordinate of a geometry or bounding box.
 *
 * @see https://postgis.net/docs/ST_ZMax.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_ZMAX(g.geometry) FROM Entity g"
 */
class ST_ZMax extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('ST_ZMax(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

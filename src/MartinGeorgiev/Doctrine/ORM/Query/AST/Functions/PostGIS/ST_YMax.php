<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostGIS ST_YMax().
 *
 * Returns the maximum Y coordinate of a geometry or bounding box.
 *
 * @see https://postgis.net/docs/ST_YMax.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_YMAX(g.geometry) FROM Entity g"
 */
class ST_YMax extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('ST_YMax(%s)');
        $this->addNodeMapping('StringPrimary');
    }
}

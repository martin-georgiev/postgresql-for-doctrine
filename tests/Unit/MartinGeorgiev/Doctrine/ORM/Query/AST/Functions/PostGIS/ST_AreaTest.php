<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Area;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_AreaTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_AREA' => ST_Area::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT ST_Area(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            "SELECT ST_Area(c0_.geometry1, 'true') AS sclr_0 FROM ContainsGeometries c0_",
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'SELECT ST_AREA(g.geometry1) FROM '.ContainsGeometries::class.' g',
            "SELECT ST_AREA(g.geometry1, 'true') FROM ".ContainsGeometries::class.' g',
        ];
    }
}

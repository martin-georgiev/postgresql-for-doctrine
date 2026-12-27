<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Extent;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_XMin;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_ExtentTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_EXTENT' => ST_Extent::class,
            'ST_XMIN' => ST_XMin::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'basic usage' => 'SELECT ST_Extent(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with ORDER BY' => 'SELECT ST_Extent(c0_.geometry1 ORDER BY c0_.id ASC) AS sclr_0 FROM ContainsGeometries c0_',
            'read by ST_XMIN' => 'SELECT ST_XMin(ST_Extent(c0_.geometry1)) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'basic usage' => \sprintf('SELECT ST_EXTENT(g.geometry1) FROM %s g', ContainsGeometries::class),
            'with ORDER BY' => \sprintf('SELECT ST_EXTENT(g.geometry1 ORDER BY g.id) FROM %s g', ContainsGeometries::class),
            'read by ST_XMIN' => \sprintf('SELECT ST_XMIN(ST_EXTENT(g.geometry1)) FROM %s g', ContainsGeometries::class),
        ];
    }
}

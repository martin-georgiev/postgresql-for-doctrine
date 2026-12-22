<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_XMin;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_XMinTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_XMIN' => ST_XMin::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'of a geometry' => 'SELECT ST_XMin(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'of a geometry' => \sprintf('SELECT ST_XMIN(g.geometry1) FROM %s g', ContainsGeometries::class),
        ];
    }
}

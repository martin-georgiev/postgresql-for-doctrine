<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_MakeLine;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_MakeLineTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_MAKELINE' => ST_MakeLine::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'with two geometries' => 'SELECT ST_MakeLine(c0_.geometry1, c0_.geometry2) AS sclr_0 FROM ContainsGeometries c0_',
            'as an aggregate' => 'SELECT ST_MakeLine(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'with two geometries' => \sprintf('SELECT ST_MAKELINE(g.geometry1, g.geometry2) FROM %s g', ContainsGeometries::class),
            'as an aggregate' => \sprintf('SELECT ST_MAKELINE(g.geometry1) FROM %s g', ContainsGeometries::class),
        ];
    }
}

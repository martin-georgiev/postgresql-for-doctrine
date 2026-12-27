<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Union;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_UnionTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_UNION' => ST_Union::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'with two geometries' => 'SELECT ST_Union(c0_.geometry1, c0_.geometry2) AS sclr_0 FROM ContainsGeometries c0_',
            'as an aggregate' => 'SELECT ST_Union(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with OVER and a grid size' => 'SELECT ST_Union(c0_.geometry1, c0_.id) OVER (ORDER BY c0_.id ASC) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'with two geometries' => \sprintf('SELECT ST_UNION(g.geometry1, g.geometry2) FROM %s g', ContainsGeometries::class),
            'as an aggregate' => \sprintf('SELECT ST_UNION(g.geometry1) FROM %s g', ContainsGeometries::class),
            'with OVER and a grid size' => \sprintf('SELECT OVER(ST_UNION(g.geometry1, g.id), ORDER BY g.id) FROM %s g', ContainsGeometries::class),
        ];
    }
}

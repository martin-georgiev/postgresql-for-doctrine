<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoverageUnion;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_CoverageUnionTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_COVERAGEUNION' => ST_CoverageUnion::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'as an aggregate' => 'SELECT ST_CoverageUnion(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with ORDER BY' => 'SELECT ST_CoverageUnion(c0_.geometry1 ORDER BY c0_.id DESC) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'as an aggregate' => \sprintf('SELECT ST_COVERAGEUNION(g.geometry1) FROM %s g', ContainsGeometries::class),
            'with ORDER BY' => \sprintf('SELECT ST_COVERAGEUNION(g.geometry1 ORDER BY g.id DESC) FROM %s g', ContainsGeometries::class),
        ];
    }
}

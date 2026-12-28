<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_PointInsideCircle;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_PointInsideCircleTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_POINTINSIDECIRCLE' => ST_PointInsideCircle::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT ST_PointInsideCircle(c0_.geometry1, 0, 0, 1000) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'SELECT ST_POINTINSIDECIRCLE(g.geometry1, 0, 0, 1000) FROM '.ContainsGeometries::class.' g',
        ];
    }
}

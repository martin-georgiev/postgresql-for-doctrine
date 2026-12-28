<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CurveToLine;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_CurveToLineTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_CURVETOLINE' => ST_CurveToLine::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT ST_CurveToLine(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'SELECT ST_CurveToLine(c0_.geometry1, 0.01, 1, 0) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'SELECT ST_CURVETOLINE(g.geometry1) FROM '.ContainsGeometries::class.' g',
            'SELECT ST_CURVETOLINE(g.geometry1, 0.01, 1, 0) FROM '.ContainsGeometries::class.' g',
        ];
    }
}

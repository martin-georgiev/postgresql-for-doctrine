<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_HausdorffDistance;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_HausdorffDistanceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_HAUSDORFFDISTANCE' => ST_HausdorffDistance::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT ST_HausdorffDistance(c0_.geometry1, c0_.geometry2) AS sclr_0 FROM ContainsGeometries c0_',
            'SELECT ST_HausdorffDistance(c0_.geometry1, c0_.geometry2, 0.5) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'SELECT ST_HAUSDORFFDISTANCE(g.geometry1, g.geometry2) FROM '.ContainsGeometries::class.' g',
            'SELECT ST_HAUSDORFFDISTANCE(g.geometry1, g.geometry2, 0.5) FROM '.ContainsGeometries::class.' g',
        ];
    }
}

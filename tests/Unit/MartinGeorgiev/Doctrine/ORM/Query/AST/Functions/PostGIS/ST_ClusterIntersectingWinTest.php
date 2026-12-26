<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_ClusterIntersectingWin;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_ClusterIntersectingWinTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_CLUSTERINTERSECTINGWIN' => ST_ClusterIntersectingWin::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'clusters a field' => 'SELECT ST_ClusterIntersectingWin(c0_.geometry1) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'with PARTITION BY' => 'SELECT ST_ClusterIntersectingWin(c0_.geometry1) OVER (PARTITION BY c0_.id) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'clusters a field' => \sprintf('SELECT OVER(ST_CLUSTERINTERSECTINGWIN(g.geometry1)) FROM %s g', ContainsGeometries::class),
            'with PARTITION BY' => \sprintf('SELECT OVER(ST_CLUSTERINTERSECTINGWIN(g.geometry1), PARTITION BY g.id) FROM %s g', ContainsGeometries::class),
        ];
    }
}

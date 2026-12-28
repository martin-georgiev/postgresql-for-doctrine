<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_RemoveSmallParts;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_RemoveSmallPartsTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_REMOVESMALLPARTS' => ST_RemoveSmallParts::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'SELECT ST_RemoveSmallParts(c0_.geometry1, 1, 0) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'SELECT ST_REMOVESMALLPARTS(g.geometry1, 1, 0) FROM '.ContainsGeometries::class.' g',
        ];
    }
}

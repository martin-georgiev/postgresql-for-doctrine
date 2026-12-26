<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_AsBinary;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_AsBinaryTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_ASBINARY' => ST_AsBinary::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'of a geometry' => 'SELECT ST_AsBinary(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with a byte order' => "SELECT ST_AsBinary(c0_.geometry1, 'XDR') AS sclr_0 FROM ContainsGeometries c0_",
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'of a geometry' => \sprintf('SELECT ST_ASBINARY(g.geometry1) FROM %s g', ContainsGeometries::class),
            'with a byte order' => \sprintf("SELECT ST_ASBINARY(g.geometry1, 'XDR') FROM %s g", ContainsGeometries::class),
        ];
    }
}

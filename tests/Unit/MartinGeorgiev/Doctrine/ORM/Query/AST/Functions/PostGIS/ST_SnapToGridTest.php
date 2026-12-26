<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_SnapToGrid;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_SnapToGridTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_SNAPTOGRID' => ST_SnapToGrid::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'with a size' => 'SELECT ST_SnapToGrid(c0_.geometry1, 0.5) AS sclr_0 FROM ContainsGeometries c0_',
            'with a parameter size' => 'SELECT ST_SnapToGrid(c0_.geometry1, ?) AS sclr_0 FROM ContainsGeometries c0_',
            'with X and Y sizes' => 'SELECT ST_SnapToGrid(c0_.geometry1, 0.5, 0.25) AS sclr_0 FROM ContainsGeometries c0_',
            'with an origin' => 'SELECT ST_SnapToGrid(c0_.geometry1, 10, 20, 0.5, 0.25) AS sclr_0 FROM ContainsGeometries c0_',
            'with a negative origin' => 'SELECT ST_SnapToGrid(c0_.geometry1, -10, -20, 0.5, 0.25) AS sclr_0 FROM ContainsGeometries c0_',
            'with an arithmetic origin' => 'SELECT ST_SnapToGrid(c0_.geometry1, 1 + 1, 20, 0.5, 0.25) AS sclr_0 FROM ContainsGeometries c0_',
            'with a parameter origin' => 'SELECT ST_SnapToGrid(c0_.geometry1, ?, ?, 0.5, 0.25) AS sclr_0 FROM ContainsGeometries c0_',
            'with a literal point origin' => "SELECT ST_SnapToGrid(c0_.geometry1, 'POINT(0 0)', 0.5, 0.25, 1, 2) AS sclr_0 FROM ContainsGeometries c0_",
            'with a field point origin' => 'SELECT ST_SnapToGrid(c0_.geometry1, c0_.geometry2, 0.5, 0.25, 1, 2) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'with a size' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, 0.5) FROM %s g', ContainsGeometries::class),
            'with a parameter size' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, :size) FROM %s g', ContainsGeometries::class),
            'with X and Y sizes' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, 0.5, 0.25) FROM %s g', ContainsGeometries::class),
            'with an origin' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, 10, 20, 0.5, 0.25) FROM %s g', ContainsGeometries::class),
            'with a negative origin' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, -10, -20, 0.5, 0.25) FROM %s g', ContainsGeometries::class),
            'with an arithmetic origin' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, 1 + 1, 20, 0.5, 0.25) FROM %s g', ContainsGeometries::class),
            'with a parameter origin' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, :x, :y, 0.5, 0.25) FROM %s g', ContainsGeometries::class),
            'with a literal point origin' => \sprintf("SELECT ST_SNAPTOGRID(g.geometry1, 'POINT(0 0)', 0.5, 0.25, 1, 2) FROM %s g", ContainsGeometries::class),
            'with a field point origin' => \sprintf('SELECT ST_SNAPTOGRID(g.geometry1, g.geometry2, 0.5, 0.25, 1, 2) FROM %s g', ContainsGeometries::class),
        ];
    }

    #[DataProvider('provideInvalidArgumentCountCases')]
    #[Test]
    public function throws_exception_for_invalid_argument_count(string $arguments): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $dql = \sprintf('SELECT ST_SNAPTOGRID(%s) FROM %s g', $arguments, ContainsGeometries::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInvalidArgumentCountCases(): array
    {
        return [
            'one argument' => ['g.geometry1'],
            'four arguments' => ['g.geometry1, 1, 2, 3'],
            'seven arguments' => ['g.geometry1, g.geometry2, 1, 2, 3, 4, 5'],
        ];
    }
}

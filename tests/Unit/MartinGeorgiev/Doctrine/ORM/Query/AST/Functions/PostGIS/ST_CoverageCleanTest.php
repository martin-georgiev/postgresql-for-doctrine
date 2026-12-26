<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoverageClean;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_CoverageCleanTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_COVERAGECLEAN' => ST_CoverageClean::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'cleans a field' => 'SELECT ST_CoverageClean(c0_.geometry1) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'with a gap width' => 'SELECT ST_CoverageClean(c0_.geometry1, 1) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'with a snapping distance' => 'SELECT ST_CoverageClean(c0_.geometry1, 1, -1) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'with a merge strategy' => "SELECT ST_CoverageClean(c0_.geometry1, 1, -1, 'MERGE_MIN_AREA') OVER () AS sclr_0 FROM ContainsGeometries c0_",
            'with PARTITION BY' => 'SELECT ST_CoverageClean(c0_.geometry1) OVER (PARTITION BY c0_.id) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'cleans a field' => \sprintf('SELECT OVER(ST_COVERAGECLEAN(g.geometry1)) FROM %s g', ContainsGeometries::class),
            'with a gap width' => \sprintf('SELECT OVER(ST_COVERAGECLEAN(g.geometry1, 1)) FROM %s g', ContainsGeometries::class),
            'with a snapping distance' => \sprintf('SELECT OVER(ST_COVERAGECLEAN(g.geometry1, 1, -1)) FROM %s g', ContainsGeometries::class),
            'with a merge strategy' => \sprintf("SELECT OVER(ST_COVERAGECLEAN(g.geometry1, 1, -1, 'MERGE_MIN_AREA')) FROM %s g", ContainsGeometries::class),
            'with PARTITION BY' => \sprintf('SELECT OVER(ST_COVERAGECLEAN(g.geometry1), PARTITION BY g.id) FROM %s g', ContainsGeometries::class),
        ];
    }

    #[DataProvider('provideInvalidArgumentCountCases')]
    #[Test]
    public function throws_exception_for_invalid_argument_count(string $dql): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInvalidArgumentCountCases(): array
    {
        return [
            'too few arguments' => [\sprintf('SELECT OVER(ST_COVERAGECLEAN()) FROM %s g', ContainsGeometries::class)],
            'too many arguments' => [\sprintf("SELECT OVER(ST_COVERAGECLEAN(g.geometry1, 1, -1, 'MERGE_MIN_AREA', 1)) FROM %s g", ContainsGeometries::class)],
        ];
    }
}

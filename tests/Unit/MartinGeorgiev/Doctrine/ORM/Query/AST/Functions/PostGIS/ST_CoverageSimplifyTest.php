<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidBooleanException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_CoverageSimplify;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_CoverageSimplifyTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_COVERAGESIMPLIFY' => ST_CoverageSimplify::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'simplifies a field' => 'SELECT ST_CoverageSimplify(c0_.geometry1, 10) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'without boundary simplification' => "SELECT ST_CoverageSimplify(c0_.geometry1, 10, 'false') OVER () AS sclr_0 FROM ContainsGeometries c0_",
            'with PARTITION BY' => 'SELECT ST_CoverageSimplify(c0_.geometry1, 10) OVER (PARTITION BY c0_.id) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'simplifies a field' => \sprintf('SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry1, 10)) FROM %s g', ContainsGeometries::class),
            'without boundary simplification' => \sprintf("SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry1, 10, 'false')) FROM %s g", ContainsGeometries::class),
            'with PARTITION BY' => \sprintf('SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry1, 10), PARTITION BY g.id) FROM %s g', ContainsGeometries::class),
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
            'too few arguments' => [\sprintf('SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry1)) FROM %s g', ContainsGeometries::class)],
            'too many arguments' => [\sprintf("SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry1, 10, 'false', 1)) FROM %s g", ContainsGeometries::class)],
        ];
    }

    #[Test]
    public function throws_exception_for_invalid_simplify_boundary_parameter(): void
    {
        $this->expectException(InvalidBooleanException::class);

        $dql = \sprintf("SELECT OVER(ST_COVERAGESIMPLIFY(g.geometry1, 10, 'invalid')) FROM %s g", ContainsGeometries::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }
}

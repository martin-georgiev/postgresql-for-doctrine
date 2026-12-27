<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Doctrine\ORM\Query\QueryException;
use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Filter;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Union;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_UnionTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'FILTER' => Filter::class,
            'OVER' => Over::class,
            'ST_UNION' => ST_Union::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'with two geometries' => 'SELECT ST_Union(c0_.geometry1, c0_.geometry2) AS sclr_0 FROM ContainsGeometries c0_',
            'as an aggregate' => 'SELECT ST_Union(c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with DISTINCT' => 'SELECT ST_Union(DISTINCT c0_.geometry1) AS sclr_0 FROM ContainsGeometries c0_',
            'with ORDER BY' => 'SELECT ST_Union(c0_.geometry1 ORDER BY c0_.id DESC) AS sclr_0 FROM ContainsGeometries c0_',
            'with FILTER' => 'SELECT ST_Union(c0_.geometry1) FILTER (WHERE c0_.id > 1) AS sclr_0 FROM ContainsGeometries c0_',
            'with OVER' => 'SELECT ST_Union(c0_.geometry1) OVER (ORDER BY c0_.id ASC) AS sclr_0 FROM ContainsGeometries c0_',
            'with FILTER and a grid size' => 'SELECT ST_Union(c0_.geometry1, c0_.id) FILTER (WHERE c0_.id > 1) AS sclr_0 FROM ContainsGeometries c0_',
            'with OVER and a grid size' => 'SELECT ST_Union(c0_.geometry1, c0_.id) OVER (ORDER BY c0_.id ASC) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'with two geometries' => \sprintf('SELECT ST_UNION(g.geometry1, g.geometry2) FROM %s g', ContainsGeometries::class),
            'as an aggregate' => \sprintf('SELECT ST_UNION(g.geometry1) FROM %s g', ContainsGeometries::class),
            'with DISTINCT' => \sprintf('SELECT ST_UNION(DISTINCT g.geometry1) FROM %s g', ContainsGeometries::class),
            'with ORDER BY' => \sprintf('SELECT ST_UNION(g.geometry1 ORDER BY g.id DESC) FROM %s g', ContainsGeometries::class),
            'with FILTER' => \sprintf('SELECT FILTER(ST_UNION(g.geometry1), WHERE g.id > 1) FROM %s g', ContainsGeometries::class),
            'with OVER' => \sprintf('SELECT OVER(ST_UNION(g.geometry1), ORDER BY g.id) FROM %s g', ContainsGeometries::class),
            'with FILTER and a grid size' => \sprintf('SELECT FILTER(ST_UNION(g.geometry1, g.id), WHERE g.id > 1) FROM %s g', ContainsGeometries::class),
            'with OVER and a grid size' => \sprintf('SELECT OVER(ST_UNION(g.geometry1, g.id), ORDER BY g.id) FROM %s g', ContainsGeometries::class),
        ];
    }

    #[Test]
    public function throws_exception_for_distinct_with_two_geometries(): void
    {
        $this->expectException(QueryException::class);

        $dql = \sprintf('SELECT ST_UNION(DISTINCT g.geometry1, g.geometry2) FROM %s g', ContainsGeometries::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    #[Test]
    public function throws_exception_for_too_many_arguments(): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $dql = \sprintf('SELECT ST_UNION(g.geometry1, g.geometry2, g.geometry1) FROM %s g', ContainsGeometries::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }
}

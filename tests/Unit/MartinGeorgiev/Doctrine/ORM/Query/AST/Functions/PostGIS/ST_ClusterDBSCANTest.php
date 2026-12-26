<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Over;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_ClusterDBSCAN;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_ClusterDBSCANTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'OVER' => Over::class,
            'ST_CLUSTERDBSCAN' => ST_ClusterDBSCAN::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'clusters a field' => 'SELECT ST_ClusterDBSCAN(c0_.geometry1, 50, 5) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'with parameters' => 'SELECT ST_ClusterDBSCAN(c0_.geometry1, ?, ?) OVER () AS sclr_0 FROM ContainsGeometries c0_',
            'with PARTITION BY' => 'SELECT ST_ClusterDBSCAN(c0_.geometry1, 50, 5) OVER (PARTITION BY c0_.id) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'clusters a field' => \sprintf('SELECT OVER(ST_CLUSTERDBSCAN(g.geometry1, 50, 5)) FROM %s g', ContainsGeometries::class),
            'with parameters' => \sprintf('SELECT OVER(ST_CLUSTERDBSCAN(g.geometry1, :eps, :minPoints)) FROM %s g', ContainsGeometries::class),
            'with PARTITION BY' => \sprintf('SELECT OVER(ST_CLUSTERDBSCAN(g.geometry1, 50, 5), PARTITION BY g.id) FROM %s g', ContainsGeometries::class),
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
            'too few arguments' => [\sprintf('SELECT OVER(ST_CLUSTERDBSCAN(g.geometry1, 50)) FROM %s g', ContainsGeometries::class)],
            'too many arguments' => [\sprintf('SELECT OVER(ST_CLUSTERDBSCAN(g.geometry1, 50, 5, 1)) FROM %s g', ContainsGeometries::class)],
        ];
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_DistanceSphere;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class ST_DistanceSphereTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_DISTANCESPHERE' => ST_DistanceSphere::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'between two geometries' => 'SELECT ST_DistanceSphere(c0_.geometry1, c0_.geometry2) AS sclr_0 FROM ContainsGeometries c0_',
            'with a radius' => 'SELECT ST_DistanceSphere(c0_.geometry1, c0_.geometry2, 6371000) AS sclr_0 FROM ContainsGeometries c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'between two geometries' => \sprintf('SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2) FROM %s g', ContainsGeometries::class),
            'with a radius' => \sprintf('SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2, 6371000) FROM %s g', ContainsGeometries::class),
        ];
    }

    #[Test]
    public function throws_exception_for_too_few_arguments(): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $dql = \sprintf('SELECT ST_DISTANCESPHERE(g.geometry1) FROM %s g', ContainsGeometries::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    #[Test]
    public function throws_exception_for_too_many_arguments(): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);

        $dql = \sprintf('SELECT ST_DISTANCESPHERE(g.geometry1, g.geometry2, 6371000, 1) FROM %s g', ContainsGeometries::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }
}

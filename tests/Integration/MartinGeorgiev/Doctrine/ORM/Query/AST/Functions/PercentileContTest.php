<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PercentileCont;
use PHPUnit\Framework\Attributes\Test;

final class PercentileContTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'PERCENTILE_CONT' => PercentileCont::class,
        ];
    }

    #[Test]
    public function returns_the_continuous_percentile_from_a_literal(): void
    {
        $dql = 'SELECT PERCENTILE_CONT(0.5 WITHIN GROUP ORDER BY n.decimal1) as result FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(10.5, $result[0]['result']);
    }

    #[Test]
    public function returns_the_continuous_percentile_from_entity_fields(): void
    {
        $dql = 'SELECT PERCENTILE_CONT((n.decimal1 / n.decimal2) WITHIN GROUP ORDER BY n.decimal1) as result FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics n WHERE n.id = 1 GROUP BY n.decimal1, n.decimal2';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(10.5, $result[0]['result']);
    }

    #[Test]
    public function returns_the_continuous_percentile_with_nulls_last(): void
    {
        $dql = 'SELECT PERCENTILE_CONT(0.5 WITHIN GROUP ORDER BY n.decimal1 DESC NULLS LAST) as result FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(10.5, $result[0]['result']);
    }
}

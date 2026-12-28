<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PercentileDisc;
use PHPUnit\Framework\Attributes\Test;

final class PercentileDiscTest extends NumericTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'PERCENTILE_DISC' => PercentileDisc::class,
        ];
    }

    #[Test]
    public function returns_the_discrete_percentile_from_a_literal(): void
    {
        $dql = 'SELECT PERCENTILE_DISC(0.5 WITHIN GROUP ORDER BY n.decimal1) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('10.5', $result[0]['result']);
    }

    #[Test]
    public function returns_the_discrete_percentile_from_entity_fields(): void
    {
        $dql = 'SELECT PERCENTILE_DISC((n.decimal1 / n.decimal2) WITHIN GROUP ORDER BY n.decimal1) as result FROM '.ContainsNumerics::class.' n WHERE n.id = 1 GROUP BY n.decimal1, n.decimal2';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('10.5', $result[0]['result']);
    }
}

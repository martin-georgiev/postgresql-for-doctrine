<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsArrays;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\ArrayAgg;
use PHPUnit\Framework\Attributes\Test;

final class ArrayAggTest extends ArrayTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ARRAY_AGG' => ArrayAgg::class,
        ];
    }

    #[Test]
    public function returns_the_aggregated_arrays_from_an_entity_field(): void
    {
        $dql = 'SELECT ARRAY_AGG(t.textArray) as result FROM '.ContainsArrays::class.' t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('{{apple,banana,orange}}', $result[0]['result']);
    }

    #[Test]
    public function returns_the_aggregated_values_with_nulls_first(): void
    {
        $dql = 'SELECT ARRAY_AGG(t.id ORDER BY ABS(NULLIF(t.id, 2)) NULLS FIRST) as result FROM '.ContainsArrays::class.' t WHERE t.id IN (1, 2)';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('{2,1}', $result[0]['result']);
    }
}

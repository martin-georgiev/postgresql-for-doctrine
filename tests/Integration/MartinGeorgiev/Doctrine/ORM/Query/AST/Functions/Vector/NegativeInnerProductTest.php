<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector\NegativeInnerProduct;
use PHPUnit\Framework\Attributes\Test;

final class NegativeInnerProductTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'NEGATIVE_INNER_PRODUCT' => NegativeInnerProduct::class,
        ];
    }

    #[Test]
    public function returns_negative_inner_product_from_a_vector_literal(): void
    {
        $dql = "SELECT NEGATIVE_INNER_PRODUCT(t.vector1, '[1,2,3]') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(-14.0, $result[0]['result']);
    }

    #[Test]
    public function returns_negative_inner_product_from_entity_fields(): void
    {
        $dql = 'SELECT NEGATIVE_INNER_PRODUCT(t.vector1, t.vector2) as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsVectors t
                WHERE t.id = 3';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(-32.0, $result[0]['result']);
    }
}

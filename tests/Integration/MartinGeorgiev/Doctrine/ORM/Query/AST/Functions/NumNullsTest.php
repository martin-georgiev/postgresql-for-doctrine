<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\NumNulls;
use PHPUnit\Framework\Attributes\Test;

final class NumNullsTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'NUM_NULLS' => NumNulls::class,
        ];
    }

    #[Test]
    public function returns_the_null_count_from_literals(): void
    {
        $dql = "SELECT NUM_NULLS(t.jsonbObject1, NULL, 'a', 1, TRUE) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsJsons t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertSame(1, $result[0]['result']);
    }

    #[Test]
    public function returns_the_null_count_from_entity_fields(): void
    {
        $dql = 'SELECT NUM_NULLS(t.jsonbObject1, t.jsonObject1) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsJsons t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame(0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_null_count_with_a_single_argument(): void
    {
        $dql = 'SELECT NUM_NULLS(NULL) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsJsons t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame(1, $result[0]['result']);
    }
}

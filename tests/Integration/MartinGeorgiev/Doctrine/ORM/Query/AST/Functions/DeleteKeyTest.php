<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Arr;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DeleteKey;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonbBuildObject;
use PHPUnit\Framework\Attributes\Test;

final class DeleteKeyTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ARRAY' => Arr::class,
            'DELETE_KEY' => DeleteKey::class,
            'JSONB_BUILD_OBJECT' => JsonbBuildObject::class,
        ];
    }

    #[Test]
    public function returns_the_reduced_json_from_a_json_literal(): void
    {
        $dql = "SELECT DELETE_KEY(JSONB_BUILD_OBJECT('a', '1', 'b', '2'), 'a') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsJsons t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('{"b": "2"}', $result[0]['result']);
    }

    #[Test]
    public function returns_the_reduced_json_from_an_entity_field(): void
    {
        $dql = "SELECT DELETE_KEY(t.jsonbObject1, 'name') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsJsons t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('{"age": 30, "tags": ["developer", "manager"], "address": {"city": "New York"}}', $result[0]['result']);
    }

    #[Test]
    public function returns_the_reduced_json_with_a_key_array(): void
    {
        $dql = "SELECT DELETE_KEY(t.jsonbObject1, ARRAY('name', 'tags')) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsJsons t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('{"age": 30, "address": {"city": "New York"}}', $result[0]['result']);
    }
}

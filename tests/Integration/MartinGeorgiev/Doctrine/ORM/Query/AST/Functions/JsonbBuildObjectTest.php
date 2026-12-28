<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonbBuildObject;
use PHPUnit\Framework\Attributes\Test;

final class JsonbBuildObjectTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JSONB_BUILD_OBJECT' => JsonbBuildObject::class,
        ];
    }

    #[Test]
    public function creates_a_jsonb_object_from_text_literals(): void
    {
        $dql = 'SELECT JSONB_BUILD_OBJECT(\'name\', \'test\', \'value\', \'123\') as result
                FROM '.ContainsJsons::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame('test', $decoded['name']);
        $this->assertSame('123', $decoded['value']);
    }

    #[Test]
    public function creates_a_jsonb_object_from_an_entity_field(): void
    {
        $dql = 'SELECT JSONB_BUILD_OBJECT(\'id\', t.id) as result
                FROM '.ContainsJsons::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('{"id": 1}', $result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonbBuildArray;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonGetFieldAsText;
use PHPUnit\Framework\Attributes\Test;

final class JsonbBuildArrayTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JSONB_BUILD_ARRAY' => JsonbBuildArray::class,
            'JSON_GET_FIELD_AS_TEXT' => JsonGetFieldAsText::class,
        ];
    }

    #[Test]
    public function creates_a_jsonb_array_from_text_literals(): void
    {
        $dql = 'SELECT JSONB_BUILD_ARRAY(\'a\', \'b\', \'c\') as result 
                FROM '.ContainsJsons::class.' t 
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame(['a', 'b', 'c'], $decoded);
    }

    #[Test]
    public function creates_a_jsonb_array_from_entity_fields(): void
    {
        $dql = 'SELECT JSONB_BUILD_ARRAY(JSON_GET_FIELD_AS_TEXT(t.jsonbObject1, \'name\'), JSON_GET_FIELD_AS_TEXT(t.jsonbObject1, \'age\')) as result 
                FROM '.ContainsJsons::class.' t 
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame(['John', '30'], $decoded);
    }
}

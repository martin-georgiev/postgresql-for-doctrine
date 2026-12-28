<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonStripNulls;
use PHPUnit\Framework\Attributes\Test;

final class JsonStripNullsTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JSON_STRIP_NULLS' => JsonStripNulls::class,
        ];
    }

    #[Test]
    public function returns_the_json_without_nulls_from_an_entity_field(): void
    {
        $dql = 'SELECT JSON_STRIP_NULLS(t.jsonObject1) as result
                FROM '.ContainsJsons::class.' t
                WHERE t.id = 5';
        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $this->assertStringNotContainsString('"age": null', $result[0]['result']);
        $this->assertStringNotContainsString('"zip": null', $result[0]['result']);
    }

    #[Test]
    public function returns_the_json_without_nulls_with_null_value_treatment(): void
    {
        $this->requirePostgresVersion(180000, 'null_value_treatment parameter for json_strip_nulls');

        $dql = "SELECT JSON_STRIP_NULLS(t.jsonObject1, 'true') as result
                FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons t
                WHERE t.id = 5";
        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
    }
}

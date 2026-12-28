<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonSerialize;
use PHPUnit\Framework\Attributes\Test;

final class JsonSerializeTest extends JsonTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->requirePostgresVersion(170000, 'JSON_SERIALIZE function');
    }

    protected function getStringFunctions(): array
    {
        return [
            'JSON_SERIALIZE' => JsonSerialize::class,
        ];
    }

    #[Test]
    public function returns_the_serialised_json_from_an_entity_field(): void
    {
        $dql = 'SELECT JSON_SERIALIZE(t.jsonObject1) as result
                FROM '.ContainsJsons::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame('John', $decoded['name']);
        $this->assertSame(30, $decoded['age']);
    }
}

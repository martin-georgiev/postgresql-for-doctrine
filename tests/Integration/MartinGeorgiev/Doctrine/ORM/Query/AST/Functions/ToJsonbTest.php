<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\ToJsonb;
use PHPUnit\Framework\Attributes\Test;

final class ToJsonbTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'TO_JSONB' => ToJsonb::class,
        ];
    }

    #[Test]
    public function converts_the_value_to_jsonb_from_an_entity_field(): void
    {
        $dql = 'SELECT TO_JSONB(t.jsonbObject1) as result
                FROM '.ContainsJsons::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame('John', $decoded['name']);
    }
}

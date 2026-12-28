<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Hstore;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsHstores;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Hstore\HstoreToJsonLoose;
use PHPUnit\Framework\Attributes\Test;

final class HstoreToJsonLooseTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'HSTORE_TO_JSON_LOOSE' => HstoreToJsonLoose::class,
        ];
    }

    #[Test]
    public function converts_the_hstore_to_json_from_an_hstore_literal(): void
    {
        $dql = "SELECT HSTORE_TO_JSON_LOOSE('\"a\"=>\"1\",\"b\"=>\"2\"') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsHstores t
                WHERE t.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame(1, $decoded['a']);
        $this->assertSame(2, $decoded['b']);
    }

    #[Test]
    public function converts_the_hstore_to_json_from_an_entity_field(): void
    {
        $dql = 'SELECT HSTORE_TO_JSON_LOOSE(t.data) as result
                FROM '.ContainsHstores::class.' t
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $decoded = \json_decode($result[0]['result'], true);
        $this->assertIsArray($decoded);
        $this->assertSame(1, $decoded['a']);
        $this->assertSame(2, $decoded['b']);
        $this->assertSame(3, $decoded['c']);
    }
}

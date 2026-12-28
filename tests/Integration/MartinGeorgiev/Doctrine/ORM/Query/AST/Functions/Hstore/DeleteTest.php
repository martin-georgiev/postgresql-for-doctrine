<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Hstore;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsHstores;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Hstore\Delete;
use PHPUnit\Framework\Attributes\Test;

final class DeleteTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'HSTORE_DELETE' => Delete::class,
        ];
    }

    #[Test]
    public function returns_the_hstore_without_the_deleted_key_from_an_hstore_literal(): void
    {
        $dql = "SELECT HSTORE_DELETE('\"a\"=>\"1\",\"b\"=>\"2\"', 'a') as result
                FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsHstores t
                WHERE t.id = 1";

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('"b"=>"2"', $result[0]['result']);
    }

    #[Test]
    public function returns_the_hstore_without_the_deleted_key_from_an_entity_field(): void
    {
        $dql = 'SELECT HSTORE_DELETE(t.data, \'key1\') as result
                FROM '.ContainsHstores::class.' t
                WHERE t.id = 3';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('"key2"=>"value2"', $result[0]['result']);
    }
}

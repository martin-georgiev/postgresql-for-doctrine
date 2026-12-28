<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonbExtractPath;
use PHPUnit\Framework\Attributes\Test;

final class JsonbExtractPathTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JSONB_EXTRACT_PATH' => JsonbExtractPath::class,
        ];
    }

    #[Test]
    public function returns_the_jsonb_at_a_path_from_an_entity_field(): void
    {
        $dql = 'SELECT JSONB_EXTRACT_PATH(t.jsonbObject1, \'address\', \'city\') as result 
                FROM '.ContainsJsons::class.' t 
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('"New York"', $result[0]['result']);
    }
}

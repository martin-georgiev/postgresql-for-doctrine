<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonExtractPathText;
use PHPUnit\Framework\Attributes\Test;

final class JsonExtractPathTextTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JSON_EXTRACT_PATH_TEXT' => JsonExtractPathText::class,
        ];
    }

    #[Test]
    public function returns_the_text_at_a_path_from_an_entity_field(): void
    {
        $dql = 'SELECT JSON_EXTRACT_PATH_TEXT(t.jsonObject1, \'address\', \'city\') as result 
                FROM '.ContainsJsons::class.' t 
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('New York', $result[0]['result']);
    }
}

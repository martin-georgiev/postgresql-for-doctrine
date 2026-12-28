<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsJsons;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonbPathMatch;
use PHPUnit\Framework\Attributes\Test;

final class JsonbPathMatchTest extends JsonTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'JSONB_PATH_MATCH' => JsonbPathMatch::class,
        ];
    }

    #[Test]
    public function returns_whether_the_path_matches_from_a_bound_parameter(): void
    {
        $dql = 'SELECT JSONB_PATH_MATCH(:json, :path) as result 
                FROM '.ContainsJsons::class.' t 
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql, [
            'json' => '{"a": 1}',
            'path' => 'exists($.a)',
        ]);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_path_matches_from_an_entity_field(): void
    {
        $dql = 'SELECT JSONB_PATH_MATCH(t.jsonbObject1, :path) as result
                FROM '.ContainsJsons::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql, ['path' => 'exists($.name)']);
        $this->assertTrue($result[0]['result']);
    }
}

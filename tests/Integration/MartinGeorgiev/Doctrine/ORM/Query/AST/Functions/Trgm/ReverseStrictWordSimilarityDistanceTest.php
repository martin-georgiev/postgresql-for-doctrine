<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Trgm;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Trgm\ReverseStrictWordSimilarityDistance;
use PHPUnit\Framework\Attributes\Test;

final class ReverseStrictWordSimilarityDistanceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'REVERSE_STRICT_WORD_SIMILARITY_DISTANCE' => ReverseStrictWordSimilarityDistance::class,
        ];
    }

    #[Test]
    public function returns_the_distance_from_text_literals(): void
    {
        $dql = 'SELECT REVERSE_STRICT_WORD_SIMILARITY_DISTANCE(\'xyz\', \'word\') as result
                FROM '.ContainsTexts::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_distance_from_entity_fields(): void
    {
        $dql = 'SELECT REVERSE_STRICT_WORD_SIMILARITY_DISTANCE(t.text2, t.text1) as result
                FROM '.ContainsTexts::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.39999998, $result[0]['result']);
    }
}

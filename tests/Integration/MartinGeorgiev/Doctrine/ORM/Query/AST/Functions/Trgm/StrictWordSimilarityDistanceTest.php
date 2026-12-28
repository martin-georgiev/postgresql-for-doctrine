<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Trgm;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Trgm\StrictWordSimilarityDistance;
use PHPUnit\Framework\Attributes\Test;

final class StrictWordSimilarityDistanceTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'STRICT_WORD_SIMILARITY_DISTANCE' => StrictWordSimilarityDistance::class,
        ];
    }

    #[Test]
    public function returns_the_distance_from_text_literals(): void
    {
        $dql = 'SELECT STRICT_WORD_SIMILARITY_DISTANCE(\'word\', \'xyz\') as result
                FROM '.ContainsTexts::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(1.0, $result[0]['result']);
    }

    #[Test]
    public function returns_the_distance_from_entity_fields(): void
    {
        $dql = 'SELECT STRICT_WORD_SIMILARITY_DISTANCE(t.text1, t.text2) as result
                FROM '.ContainsTexts::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(0.39999998, $result[0]['result']);
    }
}

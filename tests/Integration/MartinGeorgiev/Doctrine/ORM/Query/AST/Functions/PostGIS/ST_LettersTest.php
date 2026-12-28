<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsGeometries;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Area;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS\ST_Letters;
use PHPUnit\Framework\Attributes\Test;

final class ST_LettersTest extends SpatialOperatorTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ST_LETTERS' => ST_Letters::class,
            'ST_AREA' => ST_Area::class,
        ];
    }

    #[Test]
    public function creates_the_letter_geometry_from_a_text_literal(): void
    {
        $dql = 'SELECT ST_AREA(ST_LETTERS(\'A\')) as area1, ST_AREA(ST_LETTERS(\'A\')) as area2
                FROM '.ContainsGeometries::class.' g
                WHERE g.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertEquals($result[0]['area1'], $result[0]['area2']);
    }
}

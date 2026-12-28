<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Row;
use PHPUnit\Framework\Attributes\Test;

final class RowTest extends TextTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ROW' => Row::class,
        ];
    }

    #[Test]
    public function creates_a_row_from_entity_fields(): void
    {
        $dql = 'SELECT t.id as result 
                FROM '.ContainsTexts::class.' t 
                WHERE ROW(t.text1, t.text2) = ROW(\'foo\', \'bar\')';
        $result = $this->executeDqlQuery($dql);
        $this->assertCount(1, $result);
        $this->assertSame(3, $result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Translate;
use PHPUnit\Framework\Attributes\Test;

final class TranslateTest extends TextTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'TRANSLATE' => Translate::class,
        ];
    }

    #[Test]
    public function returns_the_translated_value_from_a_literal(): void
    {
        $dql = 'SELECT TRANSLATE(\'hello\', \'el\', \'ip\') as result
                FROM '.ContainsTexts::class.' t
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('hippo', $result[0]['result']);
    }

    #[Test]
    public function returns_the_translated_value_from_an_entity_field(): void
    {
        $dql = 'SELECT TRANSLATE(t.text1, \'foo\', \'bar\') as result
                FROM '.ContainsTexts::class.' t
                WHERE t.id = 3';

        $result = $this->executeDqlQuery($dql);
        $this->assertSame('baa', $result[0]['result']);
    }
}

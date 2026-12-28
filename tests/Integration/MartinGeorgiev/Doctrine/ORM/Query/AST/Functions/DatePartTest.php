<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsDates;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DatePart;
use PHPUnit\Framework\Attributes\Test;

final class DatePartTest extends DateTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'DATE_PART' => DatePart::class,
        ];
    }

    #[Test]
    public function returns_the_requested_part_from_an_entity_field(): void
    {
        $dql = 'SELECT DATE_PART(\'year\', t.datetime1) as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertEquals(2023, $result[0]['result']);
    }
}

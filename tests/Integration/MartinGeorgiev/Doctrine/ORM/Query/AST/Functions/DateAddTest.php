<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsDates;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DateAdd;
use PHPUnit\Framework\Attributes\Test;

final class DateAddTest extends DateTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'DATE_ADD' => DateAdd::class,
        ];
    }

    #[Test]
    public function returns_the_shifted_timestamp_from_an_entity_field(): void
    {
        $dql = 'SELECT DATE_ADD(t.datetimetz1, \'1 day\') as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('2023-06-16 10:30:00+00', $result[0]['result']);
    }

    #[Test]
    public function returns_the_shifted_timestamp_with_a_time_zone(): void
    {
        $dql = 'SELECT DATE_ADD(t.datetimetz1, \'1 day\', \'UTC\') as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertSame('2023-06-16 10:30:00+00', $result[0]['result']);
    }
}

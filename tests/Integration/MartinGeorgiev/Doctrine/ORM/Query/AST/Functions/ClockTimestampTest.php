<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsDates;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\ClockTimestamp;
use PHPUnit\Framework\Attributes\Test;

final class ClockTimestampTest extends DateTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'CLOCK_TIMESTAMP' => ClockTimestamp::class,
        ];
    }

    #[Test]
    public function returns_the_clock_timestamp(): void
    {
        $dql = 'SELECT CLOCK_TIMESTAMP() as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
    }
}

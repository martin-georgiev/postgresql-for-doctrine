<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsDates;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\StatementTimestamp;
use PHPUnit\Framework\Attributes\Test;

final class StatementTimestampTest extends DateTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'STATEMENT_TIMESTAMP' => StatementTimestamp::class,
        ];
    }

    #[Test]
    public function returns_a_timestamp(): void
    {
        $dql = 'SELECT STATEMENT_TIMESTAMP() as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
    }
}

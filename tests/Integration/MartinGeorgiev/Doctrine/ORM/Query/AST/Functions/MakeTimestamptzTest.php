<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsDates;
use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNumerics;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Cast;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DatePart;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\MakeTimestamptz;
use PHPUnit\Framework\Attributes\Test;

final class MakeTimestamptzTest extends DateMakingTestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'CAST' => Cast::class,
            'DATE_PART' => DatePart::class,
            'MAKE_TIMESTAMPTZ' => MakeTimestamptz::class,
        ];
    }

    #[Test]
    public function creates_a_timestamptz_from_literals(): void
    {
        $dql = 'SELECT MAKE_TIMESTAMPTZ(
                    CAST(DATE_PART(\'year\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'month\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'day\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'hour\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'minute\', t.datetimetz1) AS INTEGER),
                    DATE_PART(\'second\', t.datetimetz1)
                ) as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $this->assertStringContainsString('2023-06-15 10:30:00', $result[0]['result']);
    }

    #[Test]
    public function creates_a_timestamptz_with_a_time_zone(): void
    {
        $dql = 'SELECT MAKE_TIMESTAMPTZ(
                    CAST(DATE_PART(\'year\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'month\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'day\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'hour\', t.datetimetz1) AS INTEGER),
                    CAST(DATE_PART(\'minute\', t.datetimetz1) AS INTEGER),
                    DATE_PART(\'second\', t.datetimetz1),
                    \'UTC\'
                ) as result
                FROM '.ContainsDates::class.' t
                WHERE t.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $this->assertStringContainsString('2023-06-15 10:30:00+00', $result[0]['result']);
    }

    #[Test]
    public function creates_a_timestamptz_from_entity_fields(): void
    {
        $dql = 'SELECT MAKE_TIMESTAMPTZ(2023, n.integer1, n.integer2, 10, 30, 0, \'UTC\') as result
                FROM '.ContainsNumerics::class.' n
                WHERE n.id = 1';

        $result = $this->executeDqlQuery($dql);
        $this->assertIsString($result[0]['result']);
        $this->assertStringContainsString('2023-10-20 10:30:00', $result[0]['result']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsDates;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DateTrunc;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidTimezoneException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class DateTruncTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'DATE_TRUNC' => DateTrunc::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            'with timezone' => /* @lang PostgreSQL */ "SELECT date_trunc('day', c0_.datetimetz1, 'Australia/Adelaide') AS sclr_0 FROM ContainsDates c0_",
            'without timezone' => /* @lang PostgreSQL */ "SELECT date_trunc('day', c0_.datetimetz1) AS sclr_0 FROM ContainsDates c0_",
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            'with timezone' => \sprintf("SELECT DATE_TRUNC('day', e.datetimetz1, 'Australia/Adelaide') FROM %s e", ContainsDates::class),
            'without timezone' => \sprintf("SELECT DATE_TRUNC('day', e.datetimetz1) FROM %s e", ContainsDates::class),
        ];
    }

    #[DataProvider('provideInvalidArgumentCountCases')]
    #[Test]
    public function throws_exception_for_invalid_argument_count(string $dql, string $expectedMessage): void
    {
        $this->expectException(InvalidArgumentForVariadicFunctionException::class);
        $this->expectExceptionMessage($expectedMessage);

        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideInvalidArgumentCountCases(): array
    {
        return [
            'too few arguments' => [
                \sprintf("SELECT DATE_TRUNC('day') FROM %s e", ContainsDates::class),
                'date_trunc() requires at least 2 arguments',
            ],
            'too many arguments' => [
                \sprintf("SELECT DATE_TRUNC('day', e.datetimetz1, 'Australia/Adelaide', 'extra_arg') FROM %s e", ContainsDates::class),
                'date_trunc() requires between 2 and 3 arguments',
            ],
        ];
    }

    #[Test]
    public function throws_exception_for_invalid_timezone(): void
    {
        $this->expectException(InvalidTimezoneException::class);
        $this->expectExceptionMessage('Invalid timezone "Invalid/Timezone" provided for date_trunc. Must be a valid PHP timezone identifier.');

        $dql = \sprintf("SELECT DATE_TRUNC('day', e.datetimetz1, 'Invalid/Timezone') FROM %s e", ContainsDates::class);
        $this->buildEntityManager()->createQuery($dql)->getSQL();
    }
}

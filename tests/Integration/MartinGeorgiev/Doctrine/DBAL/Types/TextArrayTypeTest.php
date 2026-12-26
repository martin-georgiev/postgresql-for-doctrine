<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use Fixtures\MartinGeorgiev\Doctrine\TrickyLabels;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTextArrayItemForDatabaseException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class TextArrayTypeTest extends ArrayTypeTestCase
{
    protected function getTypeName(): string
    {
        return 'text[]';
    }

    /**
     * @param array<int, string> $arrayValue
     */
    #[DataProvider('provideValidTransformations')]
    #[DataProvider('provideGithubIssue424TestCases')]
    #[DataProvider('provideGithubIssue482TestCases')]
    #[Test]
    public function roundtrips_value(array $arrayValue): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, $arrayValue);
    }

    public static function provideValidTransformations(): array
    {
        return [
            'simple text array' => [
                ['foo', 'bar', 'baz'],
            ],
            'text array with special chars' => [
                ['foo"bar', 'baz\qux', 'with,comma'],
            ],
            'text array with empty strings' => [
                ['', 'not empty', ''],
            ],
            'text array with unicode' => [
                ['café', 'naïve', 'résumé'],
            ],
            'text array with numbers as strings' => [
                ['123', '456', '789'],
            ],
            'text array with null element as string' => [
                ['foo', 'null', 'baz'],
            ],
            'text array with elements carrying the nested-array marker' => [
                ['a},{b', '{x}', '{{1,2},{3,4}}'],
            ],
        ];
    }

    /**
     * This test scenarios specifically verify the scenarios from GitHub issue #424
     * where PostgreSQL optimizes {"1","test"} to {1,test} and we have to ensure
     * that TextArray correctly preserves string types when converted back for PHP.
     *
     * @return array<string, array{array<int, string>}>
     */
    public static function provideGithubIssue424TestCases(): array
    {
        return [
            'numeric values' => [
                ['1', 'test'],
            ],
            'mixed values' => [
                ['1', '2.5', '3.14', 'test', 'true', ''],
            ],
            'boolean values' => [
                ['1', '', '1', ''],
            ],
            'null values' => [
                ['', 'null', 'NULL'],
            ],
        ];
    }

    /**
     * This test scenarios specifically verify the fix for GitHub issue #482
     * where decimal strings with trailing zeros (e.g., "502.00", "505.00") were
     * being truncated to "502" and "505" when round-tripping through the database.
     * PostgreSQL returns these unquoted as {502.00,505.00}, and the fix ensures
     * they are preserved as strings with trailing zeros intact.
     *
     * @return array<string, array{array<int, string>}>
     */
    public static function provideGithubIssue482TestCases(): array
    {
        return [
            'mixed decimal formats' => [
                ['42.00', '123.50', '0.00', '999.99', '1.0', '2.000'],
            ],
            'decimal zero variations' => [
                ['0.0', '0.00', '0.000'],
            ],
        ];
    }

    #[Test]
    public function converts_values_emitted_by_postgres(): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $result = $this->fetchConvertedValueForPostgresLiteral($typeName, $columnType, '[2:3]={a,b}');

        $this->assertSame(['a', 'b'], $result);
    }

    #[Test]
    public function roundtrips_backed_enums_as_their_values(): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTripExpectingDifferentRetrievedValue(
            $typeName,
            $columnType,
            TrickyLabels::cases(),
            \array_column(TrickyLabels::cases(), 'value')
        );
    }

    #[Test]
    public function rejects_date(): void
    {
        $this->expectException(InvalidTextArrayItemForDatabaseException::class);

        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();
        $this->runDbalBindingRoundTrip($typeName, $columnType, [new \DateTimeImmutable('2026-01-02')]);
    }
}

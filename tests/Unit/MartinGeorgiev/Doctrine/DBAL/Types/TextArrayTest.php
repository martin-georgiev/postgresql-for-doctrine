<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Fixtures\MartinGeorgiev\Doctrine\TrickyLabels;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTextArrayItemForDatabaseException;
use MartinGeorgiev\Doctrine\DBAL\Types\TextArray;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

final class TextArrayTest extends TestCase
{
    /**
     * @var AbstractPlatform&Stub
     */
    private Stub $platform;

    private TextArray $fixture;

    protected function setUp(): void
    {
        $this->platform = $this->createStub(AbstractPlatform::class);

        $this->fixture = new TextArray();
    }

    #[Test]
    public function has_name(): void
    {
        $this->assertSame('text[]', $this->fixture->getName());
    }

    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function converts_to_database_value(?array $phpValue, ?string $postgresValue): void
    {
        $this->assertSame($postgresValue, $this->fixture->convertToDatabaseValue($phpValue, $this->platform));
    }

    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function converts_to_php_value(?array $phpValue, ?string $postgresValue): void
    {
        $this->assertEquals($phpValue, $this->fixture->convertToPHPValue($postgresValue, $this->platform));
    }

    /**
     * @return array<string, array{
     *     phpValue: array|null,
     *     postgresValue: string|null
     * }>
     */
    public static function provideValidTransformations(): array
    {
        return [
            'null' => [
                'phpValue' => null,
                'postgresValue' => null,
            ],
            'empty array' => [
                'phpValue' => [],
                'postgresValue' => '{}',
            ],
            'single back-slash at the start and end' => [
                'phpValue' => ['\single-back-slash-at-the-start-and-end\\'],
                'postgresValue' => '{"\\\single-back-slash-at-the-start-and-end\\\"}',
            ],
            'double back-slash at the end' => [
                'phpValue' => ['double-back-slash-at-the-end\\\\'],
                'postgresValue' => '{"double-back-slash-at-the-end\\\\\\\"}',
            ],
            'triple back-slash in the middle' => [
                'phpValue' => ['triple-\\\\\-back-slash-in-the-middle'],
                'postgresValue' => '{"triple-\\\\\\\\\\\-back-slash-in-the-middle"}',
            ],
            'quadruple back-slash' => [
                'phpValue' => ['quadruple-back-slash\\\\\\\\'],
                'postgresValue' => '{"quadruple-back-slash\\\\\\\\\\\\\\\"}',
            ],
            'mixed scalars and quoted text' => [
                'phpValue' => [
                    1,
                    '2',
                    3.4,
                    '5.6',
                    'text',
                    'some text here',
                    'and some here',
                    <<<'END'
                        ''"quotes"'' ain't no """worry""", '''right''' Alexander O'Vechkin?
                        END,
                    'and "double-quotes"',
                ],
                'postgresValue' => <<<'END'
                    {1,"2",3.4,"5.6","text","some text here","and some here","''\"quotes\"'' ain't no \"\"\"worry\"\"\", '''right''' Alexander O'Vechkin?","and \"double-quotes\""}
                    END,
            ],
            'upper-case strings' => [
                'phpValue' => ['STRING_A', 'STRING_B', 'STRING_C', 'STRING_D'],
                'postgresValue' => '{"STRING_A","STRING_B","STRING_C","STRING_D"}',
            ],
        ];
    }

    #[Test]
    public function converts_unquoted_postgres_array_to_php_value(): void
    {
        $postgresValue = '{STRING_A,STRING_B,STRING_C,STRING_D}';
        $expectedValue = ['STRING_A', 'STRING_B', 'STRING_C', 'STRING_D'];

        $this->assertSame($expectedValue, $this->fixture->convertToPHPValue($postgresValue, $this->platform));
    }

    #[Test]
    public function converts_backslashes_correctly(): void
    {
        $postgresValue = '{"simple\\\backslash"}';
        $expectedValue = ['simple\backslash'];

        $this->assertSame($expectedValue, $this->fixture->convertToPHPValue($postgresValue, $this->platform));
    }

    /**
     * @param array<int, string> $expectedResult
     */
    #[DataProvider('provideGithubIssue424TestCases')]
    #[Test]
    public function preserves_string_types_retrieved_from_database_for_github_issue_424(string $postgresValue, array $expectedResult): void
    {
        $result = $this->fixture->convertToPHPValue($postgresValue, $this->platform);

        $this->assertSame($expectedResult, $result);

        foreach ($result as $value) {
            $this->assertIsString($value);
        }
    }

    /**
     * @return array<string, array{
     *     postgresValue: string,
     *     expectedResult: array{string}
     * }>
     */
    public static function provideGithubIssue424TestCases(): array
    {
        return [
            'numeric values should be preserved as strings' => [
                'postgresValue' => '{1,test}',
                'expectedResult' => ['1', 'test'],
            ],
            'mixed values should be preserved as strings' => [
                'postgresValue' => '{1,2.5,3.14,test,true,false}',
                'expectedResult' => ['1', '2.5', '3.14', 'test', 'true', 'false'],
            ],
            'boolean-like values should be converted to strings' => [
                'postgresValue' => '{true,false}',
                'expectedResult' => ['true', 'false'],
            ],
            'quoted boolean-like values should remain as strings' => [
                'postgresValue' => '{"true","false","t","f"}',
                'expectedResult' => ['true', 'false', 't', 'f'],
            ],
            'mixed quoted/unquoted values should all be strings' => [
                'postgresValue' => '{1,"2",true,"false",3.14,"test"}',
                'expectedResult' => ['1', '2', 'true', 'false', '3.14', 'test'],
            ],
        ];
    }

    #[Test]
    public function converts_unquoted_null_element_to_null(): void
    {
        $postgresValue = '{"",null,"null","NULL"}';
        $expectedResult = ['', null, 'null', 'NULL'];

        $this->assertSame($expectedResult, $this->fixture->convertToPHPValue($postgresValue, $this->platform));
    }

    #[Test]
    public function preserves_trailing_zeros_in_strings_that_look_like_decimals(): void
    {
        $postgresValue = '{42.00,123.50,0.00,999.99,502.00,505.00}';
        $expectedResult = ['42.00', '123.50', '0.00', '999.99', '502.00', '505.00'];

        $result = $this->fixture->convertToPHPValue($postgresValue, $this->platform);

        $this->assertSame($expectedResult, $result, 'Trailing zeros in decimal strings should be preserved');

        foreach ($result as $value) {
            $this->assertIsString($value, \sprintf('All values in text[] should be strings, but %s is not', $value));
        }
    }

    #[Test]
    public function converts_backed_enums_to_database_value(): void
    {
        $this->assertSame('{"with,comma"}', $this->fixture->convertToDatabaseValue([TrickyLabels::WITH_COMMA], $this->platform));
    }

    #[DataProvider('provideInvalidDatabaseValueInputs')]
    #[Test]
    public function throws_exception_for_invalid_database_value_inputs(array $phpValue): void
    {
        $this->expectException(InvalidTextArrayItemForDatabaseException::class);

        $this->fixture->convertToDatabaseValue($phpValue, $this->platform);
    }

    /**
     * @return array<string, array{array<int, mixed>}>
     */
    public static function provideInvalidDatabaseValueInputs(): array
    {
        return [
            'date' => [[new \DateTimeImmutable('2026-01-02')]],
            'nested array' => [[['nested']]],
        ];
    }
}

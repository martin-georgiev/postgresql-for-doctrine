<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Utils;

use Fixtures\MartinGeorgiev\Doctrine\IntegerBackedEnum;
use Fixtures\MartinGeorgiev\Doctrine\TrickyLabels;
use Fixtures\MartinGeorgiev\Doctrine\UnbackedEnum;
use MartinGeorgiev\Utils\Exception\InvalidArrayFormatException;
use MartinGeorgiev\Utils\PHPArrayToPostgresValueTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PHPArrayToPostgresValueTransformerTest extends TestCase
{
    /**
     * @param array<int, array<string, array|string>> $phpValue
     */
    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function converts_to_database_value(array $phpValue, string $postgresValue): void
    {
        $this->assertSame($postgresValue, PHPArrayToPostgresValueTransformer::transformToPostgresTextArray($phpValue));
    }

    /**
     * @return array<string, array{phpValue: array, postgresValue: string}>
     */
    public static function provideValidTransformations(): array
    {
        return [
            'empty array' => [
                'phpValue' => [],
                'postgresValue' => '{}',
            ],
            'simple integer strings as strings are preserved as strings' => [
                'phpValue' => [
                    0 => '1',
                    1 => '2',
                    2 => '3',
                    3 => '4',
                ],
                'postgresValue' => '{"1","2","3","4"}',
            ],
            'simple integer strings as integers are preserved as integers' => [
                'phpValue' => [
                    0 => 1,
                    1 => 2,
                    2 => 3,
                    3 => 4,
                ],
                'postgresValue' => '{1,2,3,4}',
            ],
            'float values' => [
                'phpValue' => [
                    0 => 1.5,
                    1 => 2.75,
                    2 => -3.25,
                ],
                'postgresValue' => '{1.5,2.75,-3.25}',
            ],
            'floats needing more than 14 significant digits' => [
                'phpValue' => [
                    0 => 0.30000000000000004,
                    1 => 12345678.901234567,
                ],
                'postgresValue' => '{0.30000000000000004,12345678.901234567}',
            ],
            'non-finite floats spelled the way PostgreSQL writes them' => [
                'phpValue' => [
                    0 => \INF,
                    1 => -\INF,
                    2 => \NAN,
                ],
                'postgresValue' => '{Infinity,-Infinity,NaN}',
            ],
            'boolean values' => [
                'phpValue' => [
                    0 => true,
                    1 => false,
                ],
                'postgresValue' => '{true,false}',
            ],
            'null values' => [
                'phpValue' => [
                    0 => null,
                    1 => 'not null',
                    2 => null,
                ],
                'postgresValue' => '{NULL,"not null",NULL}',
            ],
            'empty string' => [
                'phpValue' => [
                    0 => '',
                    1 => 'not empty',
                ],
                'postgresValue' => '{"","not empty"}',
            ],
            'simple strings' => [
                'phpValue' => [
                    0 => 'this',
                    1 => 'is',
                    2 => 'a',
                    3 => 'test',
                ],
                'postgresValue' => '{"this","is","a","test"}',
            ],
            'strings with special characters' => [
                'phpValue' => [
                    0 => 'this has "quotes"',
                    1 => 'this has \backslashes\\',
                ],
                'postgresValue' => '{"this has \"quotes\"","this has \\\backslashes\\\"}',
            ],
            'strings with backslashes' => [
                'phpValue' => ['path\to\file', 'C:\Windows\System32'],
                'postgresValue' => '{"path\\\to\\\file","C:\\\Windows\\\System32"}',
            ],
            'strings with unicode characters' => [
                'phpValue' => ['Hello 世界', '🌍 Earth'],
                'postgresValue' => '{"Hello 世界","🌍 Earth"}',
            ],
            'with only nulls' => [
                'phpValue' => [null, null],
                'postgresValue' => '{NULL,NULL}',
            ],
            'with only booleans' => [
                'phpValue' => [true, false, true],
                'postgresValue' => '{true,false,true}',
            ],
            'string-backed enums are written as their values' => [
                'phpValue' => [TrickyLabels::WITH_COMMA, TrickyLabels::EMPTY_LABEL, TrickyLabels::UPPERCASE_NULL],
                'postgresValue' => '{"with,comma","","NULL"}',
            ],
            'integer-backed enums are written as their values' => [
                'phpValue' => [IntegerBackedEnum::ZERO, IntegerBackedEnum::POSITIVE],
                'postgresValue' => '{0,5}',
            ],
            'with empty empty strings' => [
                'phpValue' => ['', ''],
                'postgresValue' => '{"",""}',
            ],
        ];
    }

    /**
     * @param array<int, mixed> $phpValue
     */
    #[DataProvider('provideInvalidPHPValuesForDatabaseTransformation')]
    #[Test]
    public function throws_invalid_argument_exception_when_tries_to_non_single_dimensioned_array_from_php_value(array $phpValue): void
    {
        $this->expectException(InvalidArrayFormatException::class);
        PHPArrayToPostgresValueTransformer::transformToPostgresTextArray($phpValue);
    }

    /**
     * @return array<string, array{phpValue: array}>
     */
    public static function provideInvalidPHPValuesForDatabaseTransformation(): array
    {
        return [
            'multi-dimensioned array' => [
                'phpValue' => [
                    0 => [
                        'this',
                        'is',
                        'a',
                        'test',
                    ],
                ],
            ],
        ];
    }

    #[Test]
    public function converts_object_with_to_string_method(): void
    {
        $object = new class implements \Stringable {
            public function __toString(): string
            {
                return 'object string representation';
            }
        };

        $this->assertSame('{"object string representation"}', PHPArrayToPostgresValueTransformer::transformToPostgresTextArray([$object]));
    }

    #[Test]
    public function converts_mixed_types_in_array(): void
    {
        $input = [
            'string',
            123,
            1.5,
            true,
            null,
            new class implements \Stringable {
                public function __toString(): string
                {
                    return 'object';
                }
            },
            '',
        ];

        $this->assertSame('{"string",123,1.5,true,NULL,"object",""}', PHPArrayToPostgresValueTransformer::transformToPostgresTextArray($input));
    }

    /**
     * @param array<int|string, mixed> $phpValue
     */
    #[DataProvider('provideMultiDimensionalArrays')]
    #[Test]
    public function throws_exception_for_multi_dimensional_arrays(array $phpValue): void
    {
        $this->expectException(InvalidArrayFormatException::class);
        $this->expectExceptionMessage('Only single-dimensioned arrays are supported');
        PHPArrayToPostgresValueTransformer::transformToPostgresTextArray($phpValue);
    }

    /**
     * @return array<string, array{phpValue: array}>
     */
    public static function provideMultiDimensionalArrays(): array
    {
        return [
            'array with nested array' => [
                'phpValue' => [
                    'nested' => ['array'],
                ],
            ],
            'array with multiple nested arrays' => [
                'phpValue' => [
                    ['array1'],
                    ['array2'],
                ],
            ],
            'deeply nested array' => [
                'phpValue' => [
                    'deeply' => [
                        'nested' => ['array'],
                    ],
                ],
            ],
        ];
    }

    #[DataProvider('provideInvalidDatabaseValueInputs')]
    #[Test]
    public function throws_exception_for_invalid_database_value_inputs(mixed $item): void
    {
        $this->expectException(InvalidArrayFormatException::class);
        PHPArrayToPostgresValueTransformer::transformToPostgresTextArray(['valid', $item]);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function provideInvalidDatabaseValueInputs(): array
    {
        $closedResource = \fopen('php://temp', 'r');
        \assert(\is_resource($closedResource));
        \fclose($closedResource);

        return [
            'object without a string form' => [new \stdClass()],
            'enum without a backing value' => [UnbackedEnum::ANY],
            'date' => [new \DateTimeImmutable('2026-01-02')],
            'open resource' => [\fopen('php://temp', 'r')],
            'closed resource' => [$closedResource],
        ];
    }

    #[Test]
    public function throws_exception_that_names_only_the_class_of_the_rejected_object(): void
    {
        $item = new \stdClass();
        $item->password = 'secret';
        $item->itself = $item;

        try {
            PHPArrayToPostgresValueTransformer::transformToPostgresTextArray([$item]);
            $this->fail('The item was not rejected');
        } catch (InvalidArrayFormatException $invalidArrayFormatException) {
            $this->assertSame(
                'Array items must be scalars, nulls, backed enums or \Stringable objects, stdClass given',
                $invalidArrayFormatException->getMessage()
            );
        }
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Types\ConversionException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBitArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBitForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBitVaryingArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBitVaryingForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBoxArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBoxForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBytesArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBytesForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidCidrArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidCidrForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidCircleArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidCircleForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidCubeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidCubeForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidDateArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidDateMultirangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidDateRangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidFloatArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidGeographyForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidGeometryForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidHalfvecForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidHstoreArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidHstoreForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInetArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInetForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInt4MultirangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInt4RangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInt8MultirangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInt8RangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidIntegerArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidIntervalArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidIntervalForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidJsonArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidJsonItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLineArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLineForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLsegArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLsegForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLtreeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLtreeForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidMacaddr8ArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidMacaddr8ForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidMacaddrArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidMacaddrForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidMultirangeForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidNumMultirangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidNumRangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPathArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPathForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPointArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPointForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPolygonArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPolygonForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidRangeForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidSparsevecForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTimestampArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTimestampTzArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTsMultirangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTsRangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTstzMultirangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidTstzRangeArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidUlidArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidUlidForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidUuidArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidVectorForPHPException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Integration\MartinGeorgiev\TestCase as BaseTestCase;

final class MismatchedColumnTypeTest extends BaseTestCase
{
    /**
     * @param class-string<\Throwable> $expectedException
     */
    #[DataProvider('provideTypesMappedToTextColumns')]
    #[Test]
    public function rejects_text_stored_in_a_column_of_another_type(string $typeName, string $storedValue, string $expectedException): void
    {
        $columnType = \str_ends_with($typeName, '[]') ? 'TEXT[]' : 'TEXT';
        $fetchedValue = $this->connection->fetchOne(\sprintf('SELECT CAST(? AS %s)', $columnType), [$storedValue]);
        $this->assertSame($storedValue, $fetchedValue);

        $this->expectException($expectedException);
        $this->connection->convertToPHPValue($fetchedValue, $typeName);
    }

    /**
     * @return array<string, array{string, string, class-string<\Throwable>}>
     */
    public static function provideTypesMappedToTextColumns(): array
    {
        return [
            'bigint[]' => ['bigint[]', '{"not a value"}', InvalidIntegerArrayItemForPHPException::class],
            'bit' => ['bit', 'not a value', InvalidBitForPHPException::class],
            'bit varying' => ['bit varying', 'not a value', InvalidBitVaryingForPHPException::class],
            'bit varying[]' => ['bit varying[]', '{"not a value"}', InvalidBitVaryingArrayItemForPHPException::class],
            'bit[]' => ['bit[]', '{"not a value"}', InvalidBitArrayItemForPHPException::class],
            'box' => ['box', 'not a value', InvalidBoxForPHPException::class],
            'box[]' => ['box[]', '{"not a value"}', InvalidBoxArrayItemForPHPException::class],
            'bytea' => ['bytea', 'not a value', InvalidBytesForPHPException::class],
            'bytea[]' => ['bytea[]', '{"not a value"}', InvalidBytesArrayItemForPHPException::class],
            'cidr' => ['cidr', 'not a value', InvalidCidrForPHPException::class],
            'cidr[]' => ['cidr[]', '{"not a value"}', InvalidCidrArrayItemForPHPException::class],
            'circle' => ['circle', 'not a value', InvalidCircleForPHPException::class],
            'circle[]' => ['circle[]', '{"not a value"}', InvalidCircleArrayItemForPHPException::class],
            'cube' => ['cube', 'not a value', InvalidCubeForPHPException::class],
            'cube[]' => ['cube[]', '{"not a value"}', InvalidCubeArrayItemForPHPException::class],
            'date[]' => ['date[]', '{"not a value"}', InvalidDateArrayItemForPHPException::class],
            'datemultirange' => ['datemultirange', 'not a value', InvalidMultirangeForPHPException::class],
            'datemultirange[]' => ['datemultirange[]', '{"not a value"}', InvalidDateMultirangeArrayItemForPHPException::class],
            'daterange' => ['daterange', 'not a value', InvalidRangeForPHPException::class],
            'daterange[]' => ['daterange[]', '{"not a value"}', InvalidDateRangeArrayItemForPHPException::class],
            'double precision[]' => ['double precision[]', '{"not a value"}', InvalidFloatArrayItemForPHPException::class],
            'geography' => ['geography', 'not a value', InvalidGeographyForPHPException::class],
            'geography[]' => ['geography[]', '{"not a value"}', InvalidGeographyForPHPException::class],
            'geometry' => ['geometry', 'not a value', InvalidGeometryForPHPException::class],
            'geometry[]' => ['geometry[]', '{"not a value"}', InvalidGeometryForPHPException::class],
            'halfvec' => ['halfvec', 'not a value', InvalidHalfvecForPHPException::class],
            'hstore' => ['hstore', 'not a value', InvalidHstoreForPHPException::class],
            'hstore[]' => ['hstore[]', '{"not a value"}', InvalidHstoreArrayItemForPHPException::class],
            'inet' => ['inet', 'not a value', InvalidInetForPHPException::class],
            'inet[]' => ['inet[]', '{"not a value"}', InvalidInetArrayItemForPHPException::class],
            'int4multirange' => ['int4multirange', 'not a value', InvalidMultirangeForPHPException::class],
            'int4multirange[]' => ['int4multirange[]', '{"not a value"}', InvalidInt4MultirangeArrayItemForPHPException::class],
            'int4range' => ['int4range', 'not a value', InvalidRangeForPHPException::class],
            'int4range[]' => ['int4range[]', '{"not a value"}', InvalidInt4RangeArrayItemForPHPException::class],
            'int8multirange' => ['int8multirange', 'not a value', InvalidMultirangeForPHPException::class],
            'int8multirange[]' => ['int8multirange[]', '{"not a value"}', InvalidInt8MultirangeArrayItemForPHPException::class],
            'int8range' => ['int8range', 'not a value', InvalidRangeForPHPException::class],
            'int8range[]' => ['int8range[]', '{"not a value"}', InvalidInt8RangeArrayItemForPHPException::class],
            'integer[]' => ['integer[]', '{"not a value"}', InvalidIntegerArrayItemForPHPException::class],
            'interval' => ['interval', 'not a value', InvalidIntervalForPHPException::class],
            'interval[]' => ['interval[]', '{"not a value"}', InvalidIntervalArrayItemForPHPException::class],
            'json[]' => ['json[]', '{"not a value"}', InvalidJsonArrayItemForPHPException::class],
            'jsonb' => ['jsonb', 'not a value', InvalidJsonItemForPHPException::class],
            'jsonb[]' => ['jsonb[]', '{"not a value"}', InvalidJsonArrayItemForPHPException::class],
            'line' => ['line', 'not a value', InvalidLineForPHPException::class],
            'line[]' => ['line[]', '{"not a value"}', InvalidLineArrayItemForPHPException::class],
            'lseg' => ['lseg', 'not a value', InvalidLsegForPHPException::class],
            'lseg[]' => ['lseg[]', '{"not a value"}', InvalidLsegArrayItemForPHPException::class],
            'ltree' => ['ltree', 'not a value', InvalidLtreeForPHPException::class],
            'ltree[]' => ['ltree[]', '{"not a value"}', InvalidLtreeArrayItemForPHPException::class],
            'macaddr' => ['macaddr', 'not a value', InvalidMacaddrForPHPException::class],
            'macaddr8' => ['macaddr8', 'not a value', InvalidMacaddr8ForPHPException::class],
            'macaddr8[]' => ['macaddr8[]', '{"not a value"}', InvalidMacaddr8ArrayItemForPHPException::class],
            'macaddr[]' => ['macaddr[]', '{"not a value"}', InvalidMacaddrArrayItemForPHPException::class],
            'nummultirange' => ['nummultirange', 'not a value', InvalidMultirangeForPHPException::class],
            'nummultirange[]' => ['nummultirange[]', '{"not a value"}', InvalidNumMultirangeArrayItemForPHPException::class],
            'numrange' => ['numrange', 'not a value', InvalidRangeForPHPException::class],
            'numrange[]' => ['numrange[]', '{"not a value"}', InvalidNumRangeArrayItemForPHPException::class],
            'path' => ['path', 'not a value', InvalidPathForPHPException::class],
            'path[]' => ['path[]', '{"not a value"}', InvalidPathArrayItemForPHPException::class],
            'point' => ['point', 'not a value', InvalidPointForPHPException::class],
            'point[]' => ['point[]', '{"not a value"}', InvalidPointArrayItemForPHPException::class],
            'polygon' => ['polygon', 'not a value', InvalidPolygonForPHPException::class],
            'polygon[]' => ['polygon[]', '{"not a value"}', InvalidPolygonArrayItemForPHPException::class],
            'real[]' => ['real[]', '{"not a value"}', InvalidFloatArrayItemForPHPException::class],
            'smallint[]' => ['smallint[]', '{"not a value"}', InvalidIntegerArrayItemForPHPException::class],
            'sparsevec' => ['sparsevec', 'not a value', InvalidSparsevecForPHPException::class],
            'timestamp[]' => ['timestamp[]', '{"not a value"}', InvalidTimestampArrayItemForPHPException::class],
            'timestamptz[]' => ['timestamptz[]', '{"not a value"}', InvalidTimestampTzArrayItemForPHPException::class],
            'tsmultirange' => ['tsmultirange', 'not a value', InvalidMultirangeForPHPException::class],
            'tsmultirange[]' => ['tsmultirange[]', '{"not a value"}', InvalidTsMultirangeArrayItemForPHPException::class],
            'tsrange' => ['tsrange', 'not a value', InvalidRangeForPHPException::class],
            'tsrange[]' => ['tsrange[]', '{"not a value"}', InvalidTsRangeArrayItemForPHPException::class],
            'tstzmultirange' => ['tstzmultirange', 'not a value', InvalidMultirangeForPHPException::class],
            'tstzmultirange[]' => ['tstzmultirange[]', '{"not a value"}', InvalidTstzMultirangeArrayItemForPHPException::class],
            'tstzrange' => ['tstzrange', 'not a value', InvalidRangeForPHPException::class],
            'tstzrange[]' => ['tstzrange[]', '{"not a value"}', InvalidTstzRangeArrayItemForPHPException::class],
            'ulid' => ['ulid', 'not a value', InvalidUlidForPHPException::class],
            'ulid[]' => ['ulid[]', '{"not a value"}', InvalidUlidArrayItemForPHPException::class],
            'uuid[]' => ['uuid[]', '{"not a value"}', InvalidUuidArrayItemForPHPException::class],
            'vector' => ['vector', 'not a value', InvalidVectorForPHPException::class],
        ];
    }

    #[Test]
    public function rejects_a_scalar_stored_in_a_column_of_an_array_type(): void
    {
        $fetchedValue = $this->connection->fetchOne("SELECT CAST('42' AS TEXT)");

        $this->expectException(ConversionException::class);
        $this->connection->convertToPHPValue($fetchedValue, 'integer[]');
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidPathForDatabaseException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Path as PathValueObject;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Point;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class PathTypeTest extends TestCase
{
    protected function getTypeName(): string
    {
        return 'path';
    }

    #[Test]
    public function roundtrips_null_value(): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, null);
    }

    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function roundtrips_value(PathValueObject $pathValueObject): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, $pathValueObject);
    }

    /**
     * @return array<string, array{PathValueObject}>
     */
    public static function provideValidTransformations(): array
    {
        return [
            'open path' => [PathValueObject::fromString('[(0,0),(1,1),(2,0)]')],
            'closed path' => [PathValueObject::fromString('((0,0),(1,1),(2,0))')],
            'path with floats' => [PathValueObject::fromString('[(1.5,2.5),(3.5,4.5)]')],
            'path with negative coordinates' => [PathValueObject::fromString('[(-1,-2),(-3,-4)]')],
            'path with infinite coordinates' => [PathValueObject::fromString('[(Infinity,2),(-Infinity,-2)]')],
        ];
    }

    #[DataProvider('provideValuesWithThousandsOfPoints')]
    #[Test]
    public function roundtrips_value_with_thousands_of_points(PathValueObject $value): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        // assertEquals() on this many objects takes over a minute
        $this->runDbalBindingRoundTripAssertingRepresentation($typeName, $columnType, $value);
    }

    /**
     * @return array<string, array{PathValueObject}>
     */
    public static function provideValuesWithThousandsOfPoints(): array
    {
        return [
            'open path with 100,000 points' => [new PathValueObject(true, ...\array_map(static fn (int $index): Point => new Point($index, -$index), \range(1, 100_000)))],
            'closed path with 100,000 points' => [new PathValueObject(false, ...\array_map(static fn (int $index): Point => new Point($index, -$index), \range(1, 100_000)))],
        ];
    }

    #[Test]
    public function roundtrips_nan_coordinate(): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $path = PathValueObject::fromString('[(NaN,2),(Infinity,-Infinity)]');

        $this->runDbalBindingRoundTripAssertingRepresentation($typeName, $columnType, $path);
    }

    #[Test]
    public function rejects_string_instead_of_value_object(): void
    {
        $this->expectException(InvalidPathForDatabaseException::class);

        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, '[(0,0),(1,1)]');
    }
}

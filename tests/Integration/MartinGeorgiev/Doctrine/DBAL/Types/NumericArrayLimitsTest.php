<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Exception\DriverException;
use Doctrine\DBAL\Types\ConversionException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Integration\MartinGeorgiev\TestCase as BaseTestCase;

final class NumericArrayLimitsTest extends BaseTestCase
{
    #[DataProvider('provideItemsAroundTheLimits')]
    #[Test]
    public function accepts_only_the_items_that_postgres_accepts(string $typeName, string $item): void
    {
        $this->assertSame($this->isAcceptedByPostgres($typeName, $item), $this->isAcceptedByTheType($typeName, $item));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideItemsAroundTheLimits(): array
    {
        return [
            'largest smallint' => ['smallint[]', '32767'],
            'above the largest smallint' => ['smallint[]', '32768'],
            'smallest integer' => ['integer[]', '-2147483648'],
            'below the smallest integer' => ['integer[]', '-2147483649'],
            'largest bigint' => ['bigint[]', '9223372036854775807'],
            'above the largest bigint' => ['bigint[]', '9223372036854775808'],
            'fraction as an integer' => ['integer[]', '1.5'],
            'text as an integer' => ['integer[]', 'one'],
            'largest real' => ['real[]', '3.4028235e38'],
            'real that rounds to infinity' => ['real[]', '340282356779733661637539395458142568448'],
            'negative real that rounds to infinity' => ['real[]', '-340282356779733661637539395458142568448'],
            'smallest real' => ['real[]', '1e-45'],
            'real that rounds to zero' => ['real[]', '1e-46'],
            'largest double precision' => ['double precision[]', '1.7976931348623157e308'],
            'above the largest double precision' => ['double precision[]', '1.8e308'],
            'below the smallest double precision' => ['double precision[]', '-1.8e308'],
            'double precision that rounds to zero' => ['double precision[]', '1e-400'],
            'text as a double precision' => ['double precision[]', 'one'],
        ];
    }

    private function isAcceptedByPostgres(string $typeName, string $item): bool
    {
        try {
            $this->connection->fetchOne(\sprintf('SELECT CAST(? AS %s)', $typeName), ['{'.$item.'}']);

            return true;
        } catch (DriverException) {
            return false;
        }
    }

    private function isAcceptedByTheType(string $typeName, string $item): bool
    {
        try {
            $this->connection->convertToDatabaseValue([$item], $typeName);

            return true;
        } catch (ConversionException) {
            return false;
        }
    }

    #[DataProvider('provideColumnsWiderThanTheMappedType')]
    #[Test]
    public function rejects_a_stored_value_beyond_the_mapped_type(string $columnType, string $storedValue, string $typeName): void
    {
        $fetchedValue = $this->connection->fetchOne(\sprintf('SELECT CAST(? AS %s)', $columnType), [$storedValue]);
        $this->assertSame($storedValue, $fetchedValue);

        $this->expectException(ConversionException::class);
        $this->connection->convertToPHPValue($fetchedValue, $typeName);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function provideColumnsWiderThanTheMappedType(): array
    {
        return [
            'bigint column mapped as integer' => ['bigint[]', '{2147483648}', 'integer[]'],
            'numeric column mapped as bigint' => ['numeric[]', '{9223372036854775808}', 'bigint[]'],
            'double precision column mapped as real' => ['double precision[]', '{1e+300}', 'real[]'],
        ];
    }
}

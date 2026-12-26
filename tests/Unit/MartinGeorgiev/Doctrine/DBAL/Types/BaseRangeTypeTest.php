<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use MartinGeorgiev\Doctrine\DBAL\Types\BaseRangeType;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int4Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BaseRangeTypeTest extends TestCase
{
    #[DataProvider('provideRangesOfDifferentTypes')]
    #[Test]
    public function accepts_any_range_when_a_custom_type_names_no_value_object(Int4Range|Int8Range $value, string $expectedValue): void
    {
        $customType = new /** @extends BaseRangeType<Int4Range|Int8Range> */ class extends BaseRangeType {
            /**
             * @var string
             */
            protected const TYPE_NAME = 'customrange';

            protected function createFromString(string $value): Int8Range
            {
                return Int8Range::fromString($value);
            }
        };

        $this->assertSame($expectedValue, $customType->convertToDatabaseValue($value, new PostgreSQLPlatform()));
    }

    /**
     * @return array<string, array{Int4Range|Int8Range, string}>
     */
    public static function provideRangesOfDifferentTypes(): array
    {
        return [
            'int4range' => [new Int4Range(1, 10), '[1,10)'],
            'int8range' => [new Int8Range(1, 10), '[1,10)'],
        ];
    }
}

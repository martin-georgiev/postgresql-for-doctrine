<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use MartinGeorgiev\Doctrine\DBAL\Types\BaseMultirangeType;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int4Multirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int4Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Multirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Range;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BaseMultirangeTypeTest extends TestCase
{
    #[DataProvider('provideMultirangesOfDifferentTypes')]
    #[Test]
    public function accepts_any_multirange_when_a_custom_type_names_no_value_object(Int4Multirange|Int8Multirange $value, string $expectedValue): void
    {
        $customType = new /** @extends BaseMultirangeType<Int4Multirange|Int8Multirange> */ class extends BaseMultirangeType {
            /**
             * @var string
             */
            protected const TYPE_NAME = 'custommultirange';

            protected function createFromString(string $value): Int8Multirange
            {
                return Int8Multirange::fromString($value);
            }
        };

        $this->assertSame($expectedValue, $customType->convertToDatabaseValue($value, new PostgreSQLPlatform()));
    }

    /**
     * @return array<string, array{Int4Multirange|Int8Multirange, string}>
     */
    public static function provideMultirangesOfDifferentTypes(): array
    {
        return [
            'int4multirange' => [new Int4Multirange([new Int4Range(1, 10)]), '{[1,10)}'],
            'int8multirange' => [new Int8Multirange([new Int8Range(1, 10)]), '{[1,10)}'],
        ];
    }
}

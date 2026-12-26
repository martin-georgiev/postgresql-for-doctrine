<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidFloatArrayItemForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\RealArray;
use PHPUnit\Framework\Attributes\Test;

final class RealArrayTest extends BaseFloatArrayTestCase
{
    protected function setUp(): void
    {
        $this->fixture = new RealArray();
    }

    #[Test]
    public function has_name(): void
    {
        $this->assertSame('real[]', $this->fixture->getName());
    }

    public static function provideInvalidDatabaseValueInputs(): array
    {
        return \array_merge(parent::provideInvalidDatabaseValueInputs(), [
            'too large' => ['3.5E+38'],
            'a float that is too large' => [3.5E+38],
            'a float that rounds to zero in real' => [7.0E-46],
            'too small' => ['-3.5E+38'],
            'rounds to zero in real' => ['7e-46'],
            'rounds to zero in real (negative)' => ['-7e-46'],
            'rounds up past the largest real' => ['3.40282357E+38'],
            'rounds up past the largest real (negative)' => ['-3.40282357E+38'],
            'the exact midpoint above the largest real' => ['340282356779733661637539395458142568448'],
            'too large with a trailing newline' => ["3.5E+38\n"],
            'rounds to zero in real with a trailing newline' => ["7e-46\n"],
            'in range with a trailing newline' => ["1.5\n"],
            'the exact midpoint above the largest real (negative)' => ['-340282356779733661637539395458142568448'],
            'just above the midpoint, where a PHP float still reads the midpoint' => ['3.40282356779733662E+38'],
            'the exact midpoint below the smallest real' => ['7.00649232162408535461864791644958065640130970938257885878534141944895541342930300743319094181060791015625E-46'],
        ]);
    }

    /**
     * PostgreSQL rounds a value to the nearest real, so digits past real's precision and subnormals are both stored.
     *
     * @return array<string, array{mixed}>
     */
    public static function provideValidArrayItemsForDatabase(): array
    {
        return \array_merge(parent::provideValidArrayItemsForDatabase(), [
            'more digits than real keeps' => ['1.1234567'],
            'trailing zeros past real precision' => ['1.123000000'],
            'large number with more digits than real keeps' => ['123456.1234567'],
            'negative with more digits than real keeps' => ['-1.1234567'],
            'subnormal' => ['1.17E-38'],
            'negative subnormal' => ['-1.17E-38'],
            'smallest subnormal' => ['1e-45'],
            'rounds down to the largest real' => ['3.4028235677973366E+38'],
            'rounds down to the largest real (negative)' => ['-3.4028235677973366E+38'],
            'float just above the rounded maximum real' => [3.4028235000000003E+38],
            'just below the midpoint above the largest real' => ['340282356779733661637539395458142568447'],
            'the float two to the minus 150, which PostgreSQL rounds up to the smallest real' => [7.0064923216240854E-46],
            'two to the minus 150 as PHP writes it' => ['7.0064923216240854E-46'],
        ]);
    }

    /**
     * @return array<string, array{postgresValue: string, expectedValue: float}>
     */
    public static function provideValidItemTransformationsToPHP(): array
    {
        return [
            'a large negative value in scientific notation' => [
                'postgresValue' => '-3.402823466E+8',
                'expectedValue' => -3.402823466E+8,
            ],
            'a large positive value in scientific notation' => [
                'postgresValue' => '3.402823466E+8',
                'expectedValue' => 3.402823466E+8,
            ],
            'six fractional digits' => [
                'postgresValue' => '1.123456',
                'expectedValue' => 1.123456,
            ],
            'a negative value with six fractional digits' => [
                'postgresValue' => '-1.123456',
                'expectedValue' => -1.123456,
            ],
            'one with a fractional zero' => [
                'postgresValue' => '1.0',
                'expectedValue' => 1.0,
            ],
            'zero' => [
                'postgresValue' => '0',
                'expectedValue' => 0.0,
            ],
            'seven significant digits' => [
                'postgresValue' => '1.1234567',
                'expectedValue' => 1.1234567,
            ],
            'eight fractional digits' => [
                'postgresValue' => '0.12345679',
                'expectedValue' => 0.12345679,
            ],
            'trailing zeros beyond the precision limit' => [
                'postgresValue' => '1.123000000',
                'expectedValue' => 1.123,
            ],
            'large number with excess precision' => [
                'postgresValue' => '123456.1234567',
                'expectedValue' => 123456.1234567,
            ],
            'negative with excess precision' => [
                'postgresValue' => '-1.1234567',
                'expectedValue' => -1.1234567,
            ],
            'scientific notation at the upper bound' => [
                'postgresValue' => '3.4028235e+38',
                'expectedValue' => 3.4028235E+38,
            ],
            'below the minimum normal magnitude' => [
                'postgresValue' => '1.17E-38',
                'expectedValue' => 1.17E-38,
            ],
            'subnormal' => [
                'postgresValue' => '1e-45',
                'expectedValue' => 1.0E-45,
            ],
        ];
    }

    #[Test]
    public function throws_exception_for_value_exceeding_range(): void
    {
        $this->expectException(InvalidFloatArrayItemForPHPException::class);
        $this->expectExceptionMessage('cannot be transformed to valid PHP float');

        $this->fixture->transformArrayItemForPHP('9999999999999999999999999999999999999999');
    }

    public static function provideValidScientificNotationStrings(): array
    {
        return [
            'no fractional part' => ['1e38'],
            'positive exponent' => ['1.5e2'],
            'negative exponent' => ['1.5e-20'],
            'explicit positive exponent' => ['3.4028235E+38'],
            'ten significant digits still inside the range' => ['3.402823467E+38'],
            'negative and inside the range' => ['-3.402823467E+38'],
        ];
    }

    #[Test]
    public function throws_exception_for_a_doubled_sign_before_a_non_finite_value(): void
    {
        $this->expectException(InvalidFloatArrayItemForPHPException::class);

        $this->fixture->convertToPHPValue('{++inf}', $this->createStub(AbstractPlatform::class));
    }

    #[Test]
    public function converts_non_finite_values_to_php_value(): void
    {
        $result = $this->fixture->convertToPHPValue('{Infinity,-Infinity,NaN,1.5}', $this->createStub(AbstractPlatform::class));

        $this->assertIsArray($result);
        $this->assertSame(\INF, $result[0]);
        $this->assertSame(-\INF, $result[1]);
        $this->assertNan($result[2]);
        $this->assertSame(1.5, $result[3]);
    }

    #[Test]
    public function converts_non_finite_values_to_database_value(): void
    {
        $this->assertSame(
            '{Infinity,-Infinity,NaN,1.5}',
            $this->fixture->convertToDatabaseValue([\INF, -\INF, \NAN, 1.5], $this->createStub(AbstractPlatform::class))
        );
    }

    #[Test]
    public function throws_exception_for_a_float_outside_the_range_a_subclass_narrows(): void
    {
        $fixture = new class extends RealArray {
            protected function getMaxValue(): string
            {
                return '100';
            }
        };

        $this->expectException(InvalidFloatArrayItemForPHPException::class);

        $fixture->transformArrayItemForPHP('150.5');
    }

    #[Test]
    public function validates_a_float_against_the_checks_a_subclass_overrides(): void
    {
        $fixture = new class extends RealArray {
            protected function isAboveMaxValue(string $value): bool
            {
                return (float) $value > 100;
            }
        };

        $this->assertFalse($fixture->isValidArrayItemForDatabase(150.5));
    }
}

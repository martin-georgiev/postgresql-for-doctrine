<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInetForDatabaseException;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidInetForPHPException;
use MartinGeorgiev\Doctrine\DBAL\Types\Inet;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

final class InetTest extends TestCase
{
    /**
     * @var AbstractPlatform&Stub
     */
    private Stub $platform;

    private Inet $fixture;

    protected function setUp(): void
    {
        $this->platform = $this->createStub(AbstractPlatform::class);
        $this->fixture = new Inet();
    }

    #[Test]
    public function has_name(): void
    {
        $this->assertSame('inet', $this->fixture->getName());
    }

    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function converts_to_database_value(?string $phpValue, ?string $postgresValue): void
    {
        $this->assertSame($postgresValue, $this->fixture->convertToDatabaseValue($phpValue, $this->platform));
    }

    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function converts_to_php_value(?string $phpValue, ?string $postgresValue): void
    {
        $this->assertSame($phpValue, $this->fixture->convertToPHPValue($postgresValue, $this->platform));
    }

    /**
     * @return array<string, array{phpValue: string|null, postgresValue: string|null}>
     */
    public static function provideValidTransformations(): array
    {
        return [
            'null' => [
                'phpValue' => null,
                'postgresValue' => null,
            ],
            'IPv4 address' => [
                'phpValue' => '192.168.0.1',
                'postgresValue' => '192.168.0.1',
            ],
            'IPv4 with CIDR' => [
                'phpValue' => '192.168.0.0/24',
                'postgresValue' => '192.168.0.0/24',
            ],
            'IPv6 address' => [
                'phpValue' => '2001:db8::1',
                'postgresValue' => '2001:db8::1',
            ],
            'IPv6 with CIDR' => [
                'phpValue' => '2001:db8::/32',
                'postgresValue' => '2001:db8::/32',
            ],
            'IPv4 loopback' => [
                'phpValue' => '127.0.0.1',
                'postgresValue' => '127.0.0.1',
            ],
            'IPv6 loopback' => [
                'phpValue' => '::1',
                'postgresValue' => '::1',
            ],
            'IPv4 with leading zeros' => [
                'phpValue' => '192.168.001.001',
                'postgresValue' => '192.168.001.001',
            ],
            'IPv6 compressed zeros' => [
                'phpValue' => '2001:db8::1',
                'postgresValue' => '2001:db8::1',
            ],
            'IPv6 full notation' => [
                'phpValue' => '2001:0db8:0000:0000:0000:0000:0000:0001',
                'postgresValue' => '2001:0db8:0000:0000:0000:0000:0000:0001',
            ],
            'IPv4-mapped IPv6' => [
                'phpValue' => '::ffff:192.168.1.1',
                'postgresValue' => '::ffff:192.168.1.1',
            ],
            'IPv4-mapped IPv6 with CIDR' => [
                'phpValue' => '::ffff:192.168.1.1/128',
                'postgresValue' => '::ffff:192.168.1.1/128',
            ],
            'IPv6 loopback with full-width CIDR' => [
                'phpValue' => '::1/128',
                'postgresValue' => '::1/128',
            ],
        ];
    }

    #[DataProvider('provideInvalidDatabaseValueInputs')]
    #[Test]
    public function throws_exception_for_invalid_database_value_inputs(mixed $phpValue): void
    {
        $this->expectException(InvalidInetForDatabaseException::class);
        $this->fixture->convertToDatabaseValue($phpValue, $this->platform);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function provideInvalidDatabaseValueInputs(): array
    {
        return [
            'non-string value' => [123],
            'empty string' => [''],
            'invalid IPv4' => ['256.256.256.256'],
            'invalid IPv6' => ['2001:xyz::1'],
            'invalid CIDR format' => ['192.168.1.0/xyz'],
            'invalid IPv4 CIDR netmask' => ['192.168.1.0/33'],
            'invalid IPv6 CIDR netmask' => ['2001:db8::/129'],
            'wrong format' => ['not-an-ip-address'],
            'incomplete IPv4' => ['192.168.1'],
            'incomplete IPv6' => ['2001:db8'],
            'IPv6 too many segments' => ['2001:db8:1:2:3:4:5:6:7'],
            'IPv6 invalid segment length' => ['2001:db8:xyz:1:1:1:1:1'],
            'IPv4 with invalid octet count' => ['192.168.1'],
            'IPv4 with character suffix' => ['192.168.1.1x'],
            'malformed IPv4-mapped IPv6' => ['::ffff:256.256.256.256'],
            'array input' => [['not', 'ip']],
            'boolean input' => [true],
            'object input' => [new \stdClass()],
            'triple segment IPv4 CIDR' => ['1.2.3.4/24/24'],
            'triple segment IPv6 CIDR' => ['::ffff:1.2.3.4/24/24'],
            'decimal netmask' => ['1.2.3.4/24.5'],
            'signed netmask' => ['1.2.3.4/+24'],
            'scientific notation netmask' => ['1.2.3.4/1e1'],
            'netmask with leading space' => ['1.2.3.4/ 24'],
            'netmask with trailing space' => ['1.2.3.4/24 '],
        ];
    }

    /**
     * The leading-zero pattern tries every split of such a run until PCRE's backtrack limit stops it, which costs
     * milliseconds per value and leaves that error behind. A value that is not digits and dots never needs the pattern.
     */
    #[Test]
    public function throws_exception_for_a_long_run_of_zeros_without_exhausting_pcre(): void
    {
        /*
         * preg_last_error() reports the last PCRE call anywhere in the process, so start from a clean one
         *
         * @phpstan-ignore-next-line
         */
        \preg_match('/^/', '');
        $thrown = null;

        try {
            $this->fixture->convertToDatabaseValue(\str_repeat('0', 10_000).'x', $this->platform);
        } catch (InvalidInetForDatabaseException $invalidInetForDatabaseException) {
            $thrown = $invalidInetForDatabaseException;
        }

        $this->assertInstanceOf(InvalidInetForDatabaseException::class, $thrown);
        $this->assertSame(\PREG_NO_ERROR, \preg_last_error());
    }

    #[DataProvider('provideInvalidPHPValueInputs')]
    #[Test]
    public function throws_exception_for_invalid_php_value_inputs(mixed $postgresValue): void
    {
        $this->expectException(InvalidInetForPHPException::class);
        $this->fixture->convertToPHPValue($postgresValue, $this->platform);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function provideInvalidPHPValueInputs(): array
    {
        return [
            'non-string value' => [123],
            'invalid IPv4' => ['256.256.256.256'],
            'invalid IPv6' => ['2001:xyz::1'],
            'invalid CIDR format' => ['192.168.1.0/xyz'],
            'invalid IPv4 CIDR netmask' => ['192.168.1.0/33'],
            'invalid IPv6 CIDR netmask' => ['2001:db8::/129'],
            'wrong format' => ['not-an-ip-address'],
            'incomplete IPv4' => ['192.168.1'],
            'incomplete IPv6' => ['2001:db8'],
            'IPv6 too many segments' => ['2001:db8:1:2:3:4:5:6:7'],
            'IPv6 invalid segment length' => ['2001:db8:xyz:1:1:1:1:1'],
            'IPv4 with invalid octet count' => ['192.168.1'],
            'IPv4 with character suffix' => ['192.168.1.1x'],
            'malformed IPv4-mapped IPv6' => ['::ffff:256.256.256.256'],
            'array input' => [['not', 'ip']],
            'boolean input' => [false],
            'object input' => [new \stdClass()],
            'triple segment IPv4 CIDR' => ['1.2.3.4/24/24'],
            'triple segment IPv6 CIDR' => ['::ffff:1.2.3.4/24/24'],
            'decimal netmask' => ['1.2.3.4/24.5'],
            'signed netmask' => ['1.2.3.4/+24'],
            'scientific notation netmask' => ['1.2.3.4/1e1'],
            'netmask with leading space' => ['1.2.3.4/ 24'],
            'netmask with trailing space' => ['1.2.3.4/24 '],
        ];
    }
}

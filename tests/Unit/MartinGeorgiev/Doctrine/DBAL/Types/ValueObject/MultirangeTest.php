<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\DBAL\Types\ValueObject;

use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\DateMultirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Exceptions\InvalidMultirangeException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int4Multirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int4Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Multirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Int8Range;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Multirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\NumericMultirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\TsMultirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\TsRange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\TstzMultirange;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\TstzRange;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class MultirangeTest extends TestCase
{
    /**
     * @param class-string<Multirange<*>> $multirangeClass
     */
    #[DataProvider('provideRangesOfAnotherType')]
    #[Test]
    public function throws_exception_for_a_range_of_another_type(string $multirangeClass, mixed $range): void
    {
        $this->expectException(InvalidMultirangeException::class);

        new $multirangeClass([$range]);
    }

    /**
     * @return array<string, array{class-string<Multirange<*>>, mixed}>
     */
    public static function provideRangesOfAnotherType(): array
    {
        return [
            'datemultirange' => [DateMultirange::class, TstzRange::empty()],
            'int4multirange' => [Int4Multirange::class, Int8Range::empty()],
            'int8multirange' => [Int8Multirange::class, Int4Range::empty()],
            'nummultirange' => [NumericMultirange::class, Int4Range::empty()],
            'tsmultirange' => [TsMultirange::class, TstzRange::empty()],
            'tstzmultirange' => [TstzMultirange::class, TsRange::empty()],
            'not a range' => [Int4Multirange::class, '[1,10)'],
        ];
    }
}

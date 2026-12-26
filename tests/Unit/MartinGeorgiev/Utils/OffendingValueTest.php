<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Utils;

use Fixtures\MartinGeorgiev\Doctrine\TrickyLabels;
use MartinGeorgiev\Utils\OffendingValue;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class OffendingValueTest extends TestCase
{
    #[DataProvider('provideValues')]
    #[Test]
    public function returns_the_description_of_a_value(mixed $value, string $expectedDescription): void
    {
        $this->assertSame($expectedDescription, OffendingValue::describe($value));
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function provideValues(): array
    {
        $objectReferencingItself = new \stdClass();
        $objectReferencingItself->password = 'secret';
        $objectReferencingItself->self = $objectReferencingItself;

        $closedResource = \fopen('php://temp', 'r');
        \assert(\is_resource($closedResource));
        \fclose($closedResource);

        return [
            'null' => [null, 'NULL'],
            'boolean' => [false, 'false'],
            'integer' => [42, '42'],
            'float' => [1.0, '1.0'],
            'string with a quote' => ["it's", "'it\\'s'"],
            'enum' => [TrickyLabels::BOOLEAN_LOOKING, '\\'.TrickyLabels::class.'::BOOLEAN_LOOKING'],
            'object that references itself' => [$objectReferencingItself, 'stdClass'],
            'open resource' => [\fopen('php://temp', 'r'), 'resource'],
            'closed resource' => [$closedResource, 'resource'],
            'array of scalars and nulls' => [[1, null], "array (\n  0 => 1,\n  1 => NULL,\n)"],
            'array holding an object' => [[1, $objectReferencingItself], 'array'],
            'array holding an array' => [[[$objectReferencingItself]], 'array'],
        ];
    }
}

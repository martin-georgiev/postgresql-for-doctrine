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

        $arrayHoldingItself = [];
        $arrayHoldingItself[0] = &$arrayHoldingItself;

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
            'empty array' => [[], '[]'],
            'list' => [[1, null, 'a'], "[1, NULL, 'a']"],
            'map' => [['a' => 1, 5 => true], "['a' => 1, 5 => true]"],
            'nested arrays' => [['tags' => ['a', 'b'], 'size' => ['width' => 1.5]], "['tags' => ['a', 'b'], 'size' => ['width' => 1.5]]"],
            'object deep inside an array' => [['user' => [1, $objectReferencingItself]], "['user' => [1, stdClass]]"],
            'array that holds itself' => [$arrayHoldingItself, \str_repeat('[', 10).'[...]'.\str_repeat(']', 10)],
        ];
    }
}

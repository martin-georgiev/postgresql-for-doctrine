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
            'object of an anonymous class' => [new class {}, 'class@anonymous'],
            'open resource' => [\fopen('php://temp', 'r'), 'resource'],
            'closed resource' => [$closedResource, 'resource'],
            'empty array' => [[], '[]'],
            'list' => [[1, null, 'a'], "[1, NULL, 'a']"],
            'map' => [['a' => 1, 5 => true], "['a' => 1, 5 => true]"],
            'nested arrays' => [['tags' => ['a', 'b'], 'size' => ['width' => 1.5]], "['tags' => ['a', 'b'], 'size' => ['width' => 1.5]]"],
            'object deep inside an array' => [['user' => [1, $objectReferencingItself]], "['user' => [1, stdClass]]"],
            'array that holds itself' => [$arrayHoldingItself, \str_repeat('[', 10).'[...]'.\str_repeat(']', 10)],
            'string at the length limit' => [\str_repeat('a', 500), "'".\str_repeat('a', 500)."'"],
            'string over the length limit' => [\str_repeat('a', 501), "'".\str_repeat('a', 500)."'... (501 bytes)"],
            'string cut inside a character' => ['a'.\str_repeat('é', 300), "'a".\str_repeat('é', 249)."'... (601 bytes)"],
            'array over the length limit' => [\array_fill(0, 100_000, 7), '['.\str_repeat('7, ', 1334).'... (98666 more)]'],
            'nested array over the length limit' => [
                ['rows' => \array_fill(0, 100_000, 7), 'total' => 1],
                "['rows' => [".\str_repeat('7, ', 1334).'... (98666 more)], ... (1 more)]',
            ],
        ];
    }
}

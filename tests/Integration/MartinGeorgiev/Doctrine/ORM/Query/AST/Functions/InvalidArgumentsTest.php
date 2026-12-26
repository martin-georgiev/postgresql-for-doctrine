<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\ArraySort;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\CompositeField;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\DateAdd;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidBooleanException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidFieldNameException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidTimezoneException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidXmlNameException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidXmlPiTargetException;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\JsonBuildObject;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Random;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\WidthBucket;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlElement;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\XmlPi;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Integration\MartinGeorgiev\TestCase;

final class InvalidArgumentsTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'ARRAY_SORT' => ArraySort::class,
            'COMPOSITE_FIELD' => CompositeField::class,
            'DATE_ADD' => DateAdd::class,
            'JSON_BUILD_OBJECT' => JsonBuildObject::class,
            'RANDOM' => Random::class,
            'WIDTH_BUCKET' => WidthBucket::class,
            'XMLELEMENT' => XmlElement::class,
            'XMLPI' => XmlPi::class,
        ];
    }

    /**
     * @param class-string<\Throwable> $expectedException
     */
    #[DataProvider('provideInvalidCalls')]
    #[Test]
    public function rejects_invalid_arguments_before_querying_the_database(string $call, string $expectedException): void
    {
        $this->expectException($expectedException);
        $this->executeDqlQuery(\sprintf('SELECT %s as result FROM Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsTexts t', $call));
    }

    /**
     * @return array<string, array{string, class-string<\Throwable>}>
     */
    public static function provideInvalidCalls(): array
    {
        return [
            'too few arguments' => ['DATE_ADD(t.text1)', InvalidArgumentForVariadicFunctionException::class],
            'too many arguments' => ["DATE_ADD(t.text1, '1 day', 'UTC', 'extra')", InvalidArgumentForVariadicFunctionException::class],
            'key without a value' => ["JSON_BUILD_OBJECT('key1', t.text1, 'key2')", InvalidArgumentForVariadicFunctionException::class],
            'one of two bounds' => ['RANDOM(1)', InvalidArgumentForVariadicFunctionException::class],
            'unsupported argument count' => ['WIDTH_BUCKET(t.id, 0, 20)', InvalidArgumentForVariadicFunctionException::class],
            'unknown boolean' => ["ARRAY_SORT(t.text1, 'maybe')", InvalidBooleanException::class],
            'field as a boolean' => ['ARRAY_SORT(t.text1, t.text2)', InvalidBooleanException::class],
            'unknown time zone' => ["DATE_ADD(t.text1, '1 day', 'Invalid/Timezone')", InvalidTimezoneException::class],
            'field as a time zone' => ["DATE_ADD(t.text1, '1 day', t.text2)", InvalidTimezoneException::class],
            'empty composite field name' => ["COMPOSITE_FIELD(t.text1, '')", InvalidFieldNameException::class],
            'empty XML element name' => ["XMLELEMENT('')", InvalidXmlNameException::class],
            'empty XML processing instruction target' => ["XMLPI('')", InvalidXmlPiTargetException::class],
        ];
    }
}

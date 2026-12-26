<?php

declare(strict_types=1);

namespace MartinGeorgiev\Utils;

use MartinGeorgiev\Utils\Exception\InvalidArrayFormatException;

/**
 * Handles transformation from PostgreSQL text arrays to PHP values.
 *
 * @internal
 *
 * @since 3.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
class PostgresArrayToPHPArrayTransformer
{
    private const string POSTGRESQL_EMPTY_ARRAY = '{}';

    private const string POSTGRESQL_NULL_VALUE = 'null';

    private const string POSTGRESQL_DEFAULT_TYPDELIM = ',';

    /**
     * Transforms a PostgreSQL text array to a PHP array.
     * This method supports only single-dimensional text arrays and
     * relies on the default escaping strategy in PostgreSQL (double quotes).
     *
     * @param bool $preserveStringTypes When true, all unquoted values are preserved as strings without type inference.
     *                                  This is useful for text arrays where PostgreSQL may omit quotes for values that look numeric.
     *
     * @return array<int, mixed>
     *
     * @throws InvalidArrayFormatException when the input is a multi-dimensional array or has an invalid format
     */
    public static function transformPostgresArrayToPHPArray(string $postgresArray, bool $preserveStringTypes = false, string $delimiter = self::POSTGRESQL_DEFAULT_TYPDELIM): array
    {
        $trimmed = self::withoutIndexBounds(\trim($postgresArray));

        if ($trimmed === '' || \strtolower($trimmed) === self::POSTGRESQL_NULL_VALUE) {
            return [];
        }

        // A nested array is always the first thing PostgreSQL emits for a multi-dimensional one,
        // and it never quotes it. Braces anywhere else are caught by the quote-aware scan below,
        // which is the only way to tell a nested array from the same characters inside a value.
        if (\str_starts_with($trimmed, '{{')) {
            throw InvalidArrayFormatException::multiDimensionalArrayNotSupported();
        }

        if ($trimmed === self::POSTGRESQL_EMPTY_ARRAY) {
            return [];
        }

        $content = \trim($trimmed, self::POSTGRESQL_EMPTY_ARRAY);
        $isAPlainDelimitedList = $content !== '' && \strlen($delimiter) === 1 && \strpbrk($content, '"{}') === false;
        if ($preserveStringTypes && $isAPlainDelimitedList) {
            return self::splitPlainDelimitedList($content, $delimiter);
        }

        // Check for malformed nesting - this is a more specific check than the one above
        // But we need to exclude cases where curly braces are part of quoted strings
        $length = \strlen($content);
        $position = 0;

        while ($position < $length) {
            $position += \strcspn($content, '"{}', $position);
            if ($position >= $length) {
                break;
            }

            if ($content[$position] !== '"') {
                throw InvalidArrayFormatException::invalidFormat('Malformed array nesting detected');
            }

            $position = self::findEndOfQuotedValue($content, $position)
                ?? throw InvalidArrayFormatException::invalidFormat('Unclosed quotes in array');
        }

        if ($preserveStringTypes) {
            return self::parsePostgresArrayManually($content, true, $delimiter);
        }

        // The JSON fast path below is comma-only by construction.
        if ($delimiter !== self::POSTGRESQL_DEFAULT_TYPDELIM) {
            return self::parsePostgresArrayManually($content, false, $delimiter);
        }

        $jsonArray = '['.\trim($trimmed, self::POSTGRESQL_EMPTY_ARRAY).']';

        /** @var array<int, mixed>|null $decoded */
        $decoded = \json_decode($jsonArray, true, 512, JSON_BIGINT_AS_STRING);
        $jsonDecodingFailed = $decoded === null && \json_last_error() !== JSON_ERROR_NONE;
        if ($jsonDecodingFailed) {
            return self::parsePostgresArrayManually($content, false, $delimiter);
        }

        return (array) $decoded;
    }

    /**
     * PostgreSQL prefixes an array whose index does not start at 1 with its bounds, as in [0:2]={5,1,2}.
     * A PHP list carries no such bounds, so a one-dimensional prefix is dropped. A prefix per dimension marks a multi-dimensional array.
     *
     * @throws InvalidArrayFormatException when the prefix belongs to a multi-dimensional array
     */
    public static function withoutIndexBounds(string $postgresArray): string
    {
        if (\preg_match('/^(?:\[[+-]?\d+:[+-]?\d+\])+=/', $postgresArray, $matches) !== 1) {
            return $postgresArray;
        }

        if (\substr_count($matches[0], '[') > 1) {
            throw InvalidArrayFormatException::multiDimensionalArrayNotSupported();
        }

        return \substr($postgresArray, \strlen($matches[0]));
    }

    /**
     * @param non-empty-string $delimiter
     *
     * @return list<string|null>
     */
    private static function splitPlainDelimitedList(string $content, string $delimiter): array
    {
        $items = [];
        foreach (\explode($delimiter, $content) as $item) {
            if ($item === '') {
                throw InvalidArrayFormatException::invalidFormat('Empty element in array');
            }

            $item = \trim($item);
            $items[] = self::isNullValue($item) ? null : $item;
        }

        return $items;
    }

    /**
     * @return array<int, mixed>
     */
    private static function parsePostgresArrayManually(string $content, bool $preserveStringTypes, string $delimiter = self::POSTGRESQL_DEFAULT_TYPDELIM): array
    {
        if ($content === '') {
            return [];
        }

        $result = [];
        $currentValue = '';
        $length = \strlen($content);
        $position = 0;
        // A delimiter longer than one character never matched a single character, so it splits nothing
        $unquotedStops = '"'.(\strlen($delimiter) === 1 ? $delimiter : '');

        // Copying each run of ordinary characters in one step, instead of one character at a time,
        // is what keeps reading a large array cheap
        while ($position < $length) {
            $runLength = \strcspn($content, $unquotedStops, $position);
            $currentValue .= \substr($content, $position, $runLength);
            $position += $runLength;
            if ($position >= $length) {
                break;
            }

            if ($content[$position] === '"') {
                $endOfQuotedValue = self::findEndOfQuotedValue($content, $position) ?? $length;
                // For quoted values, we include the quotes for later processing
                $currentValue .= \substr($content, $position, $endOfQuotedValue - $position);
                $position = $endOfQuotedValue;

                continue;
            }

            // PostgreSQL never emits an empty element unquoted: an empty string arrives as ""
            // and a null as the NULL token, so nothing between two delimiters is malformed.
            if ($currentValue === '') {
                throw InvalidArrayFormatException::invalidFormat('Empty element in array');
            }

            $result[] = self::processPostgresValue($currentValue, $preserveStringTypes);
            $currentValue = '';
            $position++;
        }

        // Content after the final delimiter is the last value; nothing there means the literal
        // ended on a delimiter, which is the same malformed shape as an empty element.
        if ($currentValue !== '') {
            $result[] = self::processPostgresValue($currentValue, $preserveStringTypes);
        } elseif ($result !== []) {
            throw InvalidArrayFormatException::invalidFormat('Empty element in array');
        }

        return $result;
    }

    /**
     * A quote after an odd run of backslashes is escaped, so the scan can jump from quote to quote.
     *
     * @return int|null just past the closing quote, or null when there is none
     */
    private static function findEndOfQuotedValue(string $content, int $openingQuotePosition): ?int
    {
        $quotePosition = $openingQuotePosition;
        while (($quotePosition = \strpos($content, '"', $quotePosition + 1)) !== false) {
            $lastNonBackslashPosition = $quotePosition - 1;
            while ($lastNonBackslashPosition > $openingQuotePosition && $content[$lastNonBackslashPosition] === '\\') {
                $lastNonBackslashPosition--;
            }

            $isEscaped = ($quotePosition - 1 - $lastNonBackslashPosition) % 2 === 1;
            if (!$isEscaped) {
                return $quotePosition + 1;
            }
        }

        return null;
    }

    /**
     * Process a single value from a PostgreSQL array.
     *
     * @param bool $preserveStringTypes When true, skip type inference for unquoted values
     */
    private static function processPostgresValue(string $value, bool $preserveStringTypes): mixed
    {
        $value = \trim($value);

        if ($preserveStringTypes) {
            if (self::isQuotedString($value)) {
                return self::processQuotedString($value);
            }

            // PostgreSQL quotes any element whose text would otherwise read as NULL,
            // so an unquoted one is always the SQL null and never the four-letter label.
            return self::isNullValue($value) ? null : $value;
        }

        if (self::isNullValue($value)) {
            return null;
        }

        if (self::isBooleanValue($value)) {
            return self::processBooleanValue($value);
        }

        if (self::isQuotedString($value)) {
            return self::processQuotedString($value);
        }

        if (self::isNumericValue($value)) {
            return self::processNumericValue($value);
        }

        // For unquoted strings, return as is
        return $value;
    }

    private static function isNullValue(string $value): bool
    {
        return $value === 'NULL' || $value === 'null';
    }

    private static function isBooleanValue(string $value): bool
    {
        return \in_array($value, ['true', 't', 'false', 'f'], true);
    }

    private static function processBooleanValue(string $value): bool
    {
        return $value === 'true' || $value === 't';
    }

    private static function isQuotedString(string $value): bool
    {
        return \strlen($value) >= 2 && $value[0] === '"' && $value[\strlen($value) - 1] === '"';
    }

    private static function processQuotedString(string $value): string
    {
        $unquoted = \substr($value, 1, -1);

        return PostgresBackslashEscaper::unescape($unquoted);
    }

    private static function isNumericValue(string $value): bool
    {
        return \is_numeric($value);
    }

    private static function processNumericValue(string $value): float|int|string
    {
        if (\str_contains($value, '.') || \stripos($value, 'e') !== false) {
            return (float) $value;
        }

        $asInteger = (int) $value;

        // An integer wider than PHP's range saturates to PHP_INT_MAX on cast, so anything the cast
        // cannot reproduce stays textual - the choice JSON_BIGINT_AS_STRING makes on the decoding path.
        return (string) $asInteger === $value ? $asInteger : $value;
    }
}

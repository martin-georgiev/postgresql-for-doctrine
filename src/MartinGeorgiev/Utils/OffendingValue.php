<?php

declare(strict_types=1);

namespace MartinGeorgiev\Utils;

/**
 * Describes a rejected value for an exception message.
 * An object is named by its class, and only a date, an interval or a time zone also shows its value: dumping an entity walks its whole object graph, which can expose credentials,
 * load lazy objects or run out of memory.
 *
 * @internal
 *
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
final class OffendingValue
{
    /**
     * An array can hold itself through a reference, so nesting has no natural end.
     */
    private const int MAXIMUM_ARRAY_DEPTH = 10;

    /**
     * Checked before each array item, so the last item may run past it.
     */
    private const int MAXIMUM_ARRAY_LENGTH = 4000;

    private const int MAXIMUM_STRING_LENGTH = 500;

    public static function describe(mixed $value): string
    {
        return self::describeWithin(self::MAXIMUM_ARRAY_LENGTH, $value, 0);
    }

    private static function describeWithin(int $maximumLength, mixed $value, int $depth): string
    {
        return match (true) {
            \is_string($value) => self::describeString($value),
            $value === null, \is_scalar($value), $value instanceof \UnitEnum => \var_export($value, true),
            \is_object($value) => self::describeObject($value),
            \is_array($value) => self::describeArray($maximumLength, $value, $depth + 1),
            default => 'resource',
        };
    }

    private static function describeObject(object $value): string
    {
        // PHP puts a NUL byte and the file path after the name of an anonymous class
        $className = \explode("\0", $value::class)[0];

        try {
            $content = match (true) {
                $value instanceof \DateTimeInterface => $value->format('Y-m-d H:i:s.u e'),
                $value instanceof \DateInterval => self::formatInterval($value),
                $value instanceof \DateTimeZone => $value->getName(),
                default => null,
            };

            return $content === null ? $className : \sprintf('%s(%s)', $className, self::describeString($content));
        } catch (\Throwable) {
            // A subclass can fail here, and its error would replace the exception being built
            return $className;
        }
    }

    private static function formatInterval(\DateInterval $dateInterval): string
    {
        $formatted = $dateInterval->format('%rP%yY%mM%dDT%hH%iM%s.%FS');

        // format() reads a relative interval such as "next weekday" as zero, and only the cast exposes the original text
        $relativeInterval = ((array) $dateInterval)['date_string'] ?? null;

        return \is_string($relativeInterval) ? $relativeInterval : $formatted;
    }

    private static function describeString(string $value): string
    {
        if (\strlen($value) <= self::MAXIMUM_STRING_LENGTH) {
            return \var_export($value, true);
        }

        $start = \substr($value, 0, self::MAXIMUM_STRING_LENGTH);
        $startWithoutASplitCharacter = \preg_replace('/[\xC0-\xFF][\x80-\xBF]*\z/', '', $start);

        return \sprintf('%s... (%d bytes)', \var_export($startWithoutASplitCharacter, true), \strlen($value));
    }

    /**
     * @param array<array-key, mixed> $items
     */
    private static function describeArray(int $maximumLength, array $items, int $depth): string
    {
        if ($depth > self::MAXIMUM_ARRAY_DEPTH) {
            return '[...]';
        }

        $isList = \array_is_list($items);
        $description = '';
        $describedItems = 0;
        foreach ($items as $key => $item) {
            $separator = $describedItems === 0 ? '' : ', ';
            $remainingLength = $maximumLength - \strlen($description);
            if ($remainingLength <= 0) {
                $description .= \sprintf('%s... (%d more)', $separator, \count($items) - $describedItems);

                break;
            }

            $prefix = $isList ? '' : self::describeWithin($remainingLength, $key, $depth).' => ';
            $description .= $separator.$prefix.self::describeWithin($remainingLength - \strlen($prefix), $item, $depth);
            $describedItems++;
        }

        return '['.$description.']';
    }
}

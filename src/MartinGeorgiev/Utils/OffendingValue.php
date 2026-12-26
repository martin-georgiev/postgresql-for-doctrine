<?php

declare(strict_types=1);

namespace MartinGeorgiev\Utils;

/**
 * Describes a rejected value for an exception message.
 * An object is named by its class only: dumping an entity walks its whole object graph, which can expose credentials,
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

    public static function describe(mixed $value): string
    {
        return self::describeAtDepth($value, 0);
    }

    private static function describeAtDepth(mixed $value, int $depth): string
    {
        return match (true) {
            $value === null, \is_scalar($value), $value instanceof \UnitEnum => \var_export($value, true),
            \is_object($value) => $value::class,
            \is_array($value) => self::describeArray($value, $depth + 1),
            default => 'resource',
        };
    }

    /**
     * @param array<array-key, mixed> $items
     */
    private static function describeArray(array $items, int $depth): string
    {
        if ($depth > self::MAXIMUM_ARRAY_DEPTH) {
            return '[...]';
        }

        $isList = \array_is_list($items);
        $descriptions = [];
        foreach ($items as $key => $item) {
            $description = self::describeAtDepth($item, $depth);
            $descriptions[] = $isList ? $description : \var_export($key, true).' => '.$description;
        }

        return '['.\implode(', ', $descriptions).']';
    }
}

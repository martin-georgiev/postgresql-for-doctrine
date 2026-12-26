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
    public static function describe(mixed $value): string
    {
        return match (true) {
            $value === null, \is_scalar($value), $value instanceof \UnitEnum => \var_export($value, true),
            \is_object($value) => $value::class,
            \is_array($value) => self::holdsOnlyScalarsAndNulls($value) ? \var_export($value, true) : 'array',
            default => 'resource',
        };
    }

    /**
     * @param array<array-key, mixed> $items
     */
    private static function holdsOnlyScalarsAndNulls(array $items): bool
    {
        foreach ($items as $item) {
            if ($item !== null && !\is_scalar($item)) {
                return false;
            }
        }

        return true;
    }
}

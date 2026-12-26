<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use MartinGeorgiev\Doctrine\DBAL\Type;
use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidBooleanArrayItemForDatabaseException;

/**
 * Implementation of PostgreSQL BOOL[] data type.
 *
 * @see https://www.postgresql.org/docs/9.4/static/arrays.html
 * @since 1.6
 *
 * @author Antonio J. García Lagar <aj@garcialagar.es>
 */
class BooleanArray extends BaseArray
{
    /**
     * @var string
     */
    protected const TYPE_NAME = Type::BOOL_ARRAY;

    /**
     * @var list<string>
     */
    private const array BOOLEAN_STRINGS = ['t', 'true', 'y', 'yes', 'on', '1', 'f', 'false', 'n', 'no', 'off', '0'];

    public function convertToDatabaseValue($phpArray, AbstractPlatform $platform): ?string
    {
        if (\is_array($phpArray)) {
            $items = [];
            foreach ($phpArray as $key => $item) {
                if (!$this->isValidArrayItemForDatabase($item)) {
                    $this->throwInvalidItemException($item);
                }

                // Doctrine reads a padded '0' as true
                $items[$key] = \is_string($item) ? \trim($item) : $item;
            }

            $phpArray = $platform->convertBooleansToDatabaseValue($items);
        }

        // @phpstan-ignore argument.type ($phpArray type will be checked by parent class)
        return parent::convertToDatabaseValue($phpArray, $platform);
    }

    public function isValidArrayItemForDatabase(mixed $item): bool
    {
        $isABooleanString = \is_string($item) && \in_array(\strtolower(\trim($item)), self::BOOLEAN_STRINGS, true);

        return $item === null || \is_bool($item) || $item === 0 || $item === 1 || $isABooleanString;
    }

    protected function throwInvalidItemException(mixed $item): never
    {
        throw InvalidBooleanArrayItemForDatabaseException::forInvalidType($item);
    }

    protected function transformArrayItemForPostgres(mixed $item): string
    {
        if ($item === null) {
            return 'NULL';
        }

        \assert(\is_scalar($item));

        return (string) $item;
    }

    public function convertToPHPValue($postgresArray, AbstractPlatform $platform): ?array
    {
        $phpArray = parent::convertToPHPValue($postgresArray, $platform);
        if (!\is_array($phpArray)) {
            return null;
        }

        return \array_map(
            static fn (mixed $item): ?bool => $item === null ? null : $platform->convertFromBoolean($item),
            $phpArray
        );
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\DBAL\Types;

use MartinGeorgiev\Doctrine\DBAL\Types\Exceptions\InvalidLtreeForDatabaseException;
use MartinGeorgiev\Doctrine\DBAL\Types\ValueObject\Ltree as LtreeValueObject;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

final class LtreeTypeTest extends TestCase
{
    use LtreeAssertionTrait;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ensurePostgresExtensionInSchema('ltree');
    }

    protected function getTypeName(): string
    {
        return 'ltree';
    }

    #[Test]
    public function roundtrips_null_value(): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, null);
    }

    #[Test]
    public function roundtrips_string_value(): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, 'root.child.grand-child');
    }

    /**
     * Override to handle Ltree value object comparison.
     */
    protected function assertTypeValueEquals(mixed $expected, mixed $actual, string $typeName): void
    {
        if (!$actual instanceof LtreeValueObject) {
            throw new \InvalidArgumentException('LtreeTypeTest expects actual value to be a Ltree object');
        }

        if (!$expected instanceof LtreeValueObject && !\is_string($expected)) {
            throw new \InvalidArgumentException('LtreeTypeTest expects expected value to be a Ltree object or string');
        }

        $this->assertLtreeEquals($expected, $actual, $typeName);
    }

    #[DataProvider('provideValidTransformations')]
    #[Test]
    public function roundtrips_value(LtreeValueObject $ltreeValueObject): void
    {
        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, $ltreeValueObject);
    }

    /**
     * @return array<string, array{LtreeValueObject}>
     */
    public static function provideValidTransformations(): array
    {
        return [
            'ltree simple string' => [new LtreeValueObject(['foo', 'bar', 'baz'])],
            'ltree simple numeric' => [new LtreeValueObject(['1', '2', '3'])],
            'ltree single numeric' => [new LtreeValueObject(['1'])],
            'ltree empty' => [new LtreeValueObject([])],
            'ltree unicode labels' => [new LtreeValueObject(['café', '日本語', 'ü'])],
        ];
    }

    #[DataProvider('providePairsOfPaths')]
    #[Test]
    public function returns_the_same_relations_as_postgres(string $path, string $otherPath): void
    {
        $row = $this->connection->fetchAssociative(
            'SELECT
                a, b,
                a @> b AND a <> b AS is_ancestor,
                a <@ b AND a <> b AS is_descendant,
                a @> b AND nlevel(b) = nlevel(a) + 1 AS is_parent,
                a <@ b AND nlevel(a) = nlevel(b) + 1 AS is_child,
                a <> b AND nlevel(a) = nlevel(b) AND subpath(a, 0, -1) = subpath(b, 0, -1) AS is_sibling
            FROM (SELECT CAST(? AS ltree) AS a, CAST(? AS ltree) AS b) AS paths',
            [$path, $otherPath]
        );
        $this->assertIsArray($row);

        $ltree = $this->connection->convertToPHPValue($row['a'], $this->getTypeName());
        $otherLtree = $this->connection->convertToPHPValue($row['b'], $this->getTypeName());
        $this->assertInstanceOf(LtreeValueObject::class, $ltree);
        $this->assertInstanceOf(LtreeValueObject::class, $otherLtree);

        $this->assertSame($row['is_ancestor'], $ltree->isAncestorOf($otherLtree));
        $this->assertSame($row['is_descendant'], $ltree->isDescendantOf($otherLtree));
        $this->assertSame($row['is_parent'], $ltree->isParentOf($otherLtree));
        $this->assertSame($row['is_child'], $ltree->isChildOf($otherLtree));
        $this->assertSame($row['is_sibling'], $ltree->isSiblingOf($otherLtree));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function providePairsOfPaths(): array
    {
        return [
            'parent and child' => ['root.child', 'root.child.leaf'],
            'child and parent' => ['root.child.leaf', 'root.child'],
            'grandparent and grandchild' => ['root', 'root.child.leaf'],
            'siblings' => ['root.left', 'root.right'],
            'equal paths' => ['root.child', 'root.child'],
            'label that is a prefix of another label' => ['root.a', 'root.ab.c'],
            'label that starts with another label' => ['root.ab.c', 'root.a'],
            'empty path and a root' => ['', 'root'],
            'root and an empty path' => ['root', ''],
        ];
    }

    #[Test]
    public function returns_the_same_parent_and_leaf_as_postgres(): void
    {
        $row = $this->connection->fetchAssociative("SELECT subpath(path, 0, -1) AS parent, path || 'leaf' AS with_leaf FROM (SELECT CAST('root.child' AS ltree) AS path) AS paths");
        $this->assertIsArray($row);

        $ltreeValueObject = LtreeValueObject::fromString('root.child');

        $this->assertSame($row['parent'], (string) $ltreeValueObject->getParent());
        $this->assertSame($row['with_leaf'], (string) $ltreeValueObject->withLeaf('leaf'));
    }

    #[DataProvider('provideInvalidValues')]
    #[Test]
    public function rejects_invalid_value(mixed $value): void
    {
        $this->expectException(InvalidLtreeForDatabaseException::class);

        $typeName = $this->getTypeName();
        $columnType = $this->getPostgresTypeName();

        $this->runDbalBindingRoundTrip($typeName, $columnType, $value);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function provideInvalidValues(): array
    {
        return [
            'consecutive dots produce an empty label' => ['root..child'],
            'non-string value' => [42],
            'label contains a space' => ['root.child branch'],
        ];
    }
}

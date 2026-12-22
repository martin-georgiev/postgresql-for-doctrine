<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Vector;

use Tests\Integration\MartinGeorgiev\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestTableForVectorFixture();
        $this->insertTestDataForVectorFixture();
    }

    protected function createTestTableForVectorFixture(): void
    {
        $tableName = 'containsvectors';

        $this->createTestSchema();
        $this->ensurePostgresExtensionInSchema('vector');
        $this->dropTestTableIfItExists($tableName);

        $fullTableName = \sprintf('%s.%s', self::DATABASE_SCHEMA, $tableName);
        $sql = \sprintf('
            CREATE TABLE %s (
                id SERIAL PRIMARY KEY,
                vector1 vector(3),
                vector2 vector(3),
                bits1 bit(4),
                bits2 bit(4)
            )
        ', $fullTableName);

        $this->connection->executeStatement($sql);
    }

    protected function insertTestDataForVectorFixture(): void
    {
        $sql = \sprintf('
            INSERT INTO %s.containsvectors (vector1, vector2, bits1, bits2) VALUES
            (\'[1,2,3]\', \'[1,2,3]\', \'1010\', \'1010\'),
            (\'[1,0,0]\', \'[0,1,0]\', \'1100\', \'0110\'),
            (\'[4,5,6]\', \'[1,2,3]\', \'1111\', \'1000\')
        ', self::DATABASE_SCHEMA);
        $this->connection->executeStatement($sql);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNetworks;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetContainedByOrEquals;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class InetContainedByOrEqualsTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'INET_CONTAINED_BY_OR_EQUALS' => InetContainedByOrEquals::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            "SELECT (c0_.ip <<= '192.168.1.0/24') AS sclr_0 FROM ContainsNetworks c0_",
            'SELECT (c0_.ip <<= c0_.cidr) AS sclr_0 FROM ContainsNetworks c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf("SELECT INET_CONTAINED_BY_OR_EQUALS(e.ip, '192.168.1.0/24') FROM %s e", ContainsNetworks::class),
            \sprintf('SELECT INET_CONTAINED_BY_OR_EQUALS(e.ip, e.cidr) FROM %s e', ContainsNetworks::class),
        ];
    }
}

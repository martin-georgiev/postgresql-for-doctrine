<?php

declare(strict_types=1);

namespace Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network;

use Fixtures\MartinGeorgiev\Doctrine\Entity\ContainsNetworks;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetContainsOrEquals;
use Tests\Unit\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\TestCase;

final class InetContainsOrEqualsTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'INET_CONTAINS_OR_EQUALS' => InetContainsOrEquals::class,
        ];
    }

    protected function getExpectedSqlStatements(): array
    {
        return [
            "SELECT (c0_.cidr >>= '192.168.1.5') AS sclr_0 FROM ContainsNetworks c0_",
            'SELECT (c0_.cidr >>= c0_.ip) AS sclr_0 FROM ContainsNetworks c0_',
        ];
    }

    protected function getDqlStatements(): array
    {
        return [
            \sprintf("SELECT INET_CONTAINS_OR_EQUALS(e.cidr, '192.168.1.5') FROM %s e", ContainsNetworks::class),
            \sprintf('SELECT INET_CONTAINS_OR_EQUALS(e.cidr, e.ip) FROM %s e', ContainsNetworks::class),
        ];
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetContainsOrEquals;
use PHPUnit\Framework\Attributes\Test;

final class InetContainsOrEqualsTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'INET_CONTAINS_OR_EQUALS' => InetContainsOrEquals::class,
        ];
    }

    #[Test]
    public function returns_whether_the_network_contains_or_equals_from_an_address_literal(): void
    {
        $dql = "SELECT INET_CONTAINS_OR_EQUALS(t.cidr, '192.168.1.5') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsNetworks t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_network_contains_or_equals_from_entity_fields(): void
    {
        $dql = 'SELECT INET_CONTAINS_OR_EQUALS(t.cidr, t.ip) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsNetworks t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }
}

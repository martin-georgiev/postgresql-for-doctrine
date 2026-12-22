<?php

declare(strict_types=1);

namespace Tests\Integration\MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetContainedByOrEquals;
use PHPUnit\Framework\Attributes\Test;

final class InetContainedByOrEqualsTest extends TestCase
{
    protected function getStringFunctions(): array
    {
        return [
            'INET_CONTAINED_BY_OR_EQUALS' => InetContainedByOrEquals::class,
        ];
    }

    #[Test]
    public function returns_whether_the_address_is_contained_or_equal_from_a_network_literal(): void
    {
        $dql = "SELECT INET_CONTAINED_BY_OR_EQUALS(t.cidr, '192.168.0.0/16') as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsNetworks t WHERE t.id = 1";
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }

    #[Test]
    public function returns_whether_the_address_is_contained_or_equal_from_entity_fields(): void
    {
        $dql = 'SELECT INET_CONTAINED_BY_OR_EQUALS(t.ip, t.cidr) as result FROM Fixtures\\MartinGeorgiev\\Doctrine\\Entity\\ContainsNetworks t WHERE t.id = 1';
        $result = $this->executeDqlQuery($dql);
        $this->assertTrue($result[0]['result']);
    }
}

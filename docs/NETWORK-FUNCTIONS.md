# <picture><source media="(prefers-color-scheme: dark)" srcset="assets/logo-dark.svg"><img src="assets/logo.svg" alt="" width="32" height="32" align="absmiddle"></picture> Network address functions

> **See also:** [Available types](AVAILABLE-TYPES.md) for the `inet`, `cidr`, `macaddr`, and `macaddr8` DBAL types

| [PostgreSQL functions](https://www.postgresql.org/docs/18/functions-net.html#CIDR-INET-FUNCTIONS-TABLE) | Register for DQL as | Implemented by |
|---|---|---|
| abbrev | ABBREV | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Abbrev` |
| broadcast | BROADCAST | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Broadcast` |
| family | FAMILY | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Family` |
| host | HOST | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Host` |
| hostmask | HOSTMASK | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Hostmask` |
| inet_merge | INET_MERGE | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetMerge` |
| inet_same_family | INET_SAME_FAMILY | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetSameFamily` |
| masklen | MASKLEN | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Masklen` |
| netmask | NETMASK | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Netmask` |
| network | NETWORK | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\Network` |
| set_masklen | SET_MASKLEN | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\SetMasklen` |

## Network containment operators

Both return a boolean, so [compare them with `= TRUE` or `= FALSE` in DQL](WRITING-DQL.md#boolean-functions-need-a-comparison).

| PostgreSQL operator | Register for DQL as | Description | Implemented by |
|---|---|---|---|
| <<= | INET_CONTAINED_BY_OR_EQUALS | Tests if the left address or network is inside, or equal to, the right subnet | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetContainedByOrEquals` |
| >>= | INET_CONTAINS_OR_EQUALS | Tests if the left subnet contains, or is equal to, the right address or network | `MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network\InetContainsOrEquals` |

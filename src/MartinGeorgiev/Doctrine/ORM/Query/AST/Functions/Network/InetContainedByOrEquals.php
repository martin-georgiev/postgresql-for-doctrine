<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostgreSQL <<= operator.
 *
 * Checks whether the left network or address is contained by, or equal to, the right subnet.
 *
 * @see https://www.postgresql.org/docs/18/functions-net.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE INET_CONTAINED_BY_OR_EQUALS(e.ip, e.cidr) = TRUE"
 */
class InetContainedByOrEquals extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s <<= %s)');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

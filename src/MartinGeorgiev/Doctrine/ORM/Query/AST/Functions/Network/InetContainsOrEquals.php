<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Network;

use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseFunction;

/**
 * Implementation of PostgreSQL >>= operator.
 *
 * Checks whether the left subnet contains, or is equal to, the right network or address.
 *
 * @see https://www.postgresql.org/docs/18/functions-net.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL with boolean comparison: "WHERE INET_CONTAINS_OR_EQUALS(e.cidr, e.ip) = TRUE"
 */
class InetContainsOrEquals extends BaseFunction
{
    protected function customizeFunction(): void
    {
        $this->setFunctionPrototype('(%s >>= %s)');
        $this->addNodeMapping('StringPrimary');
        $this->addNodeMapping('StringPrimary');
    }
}

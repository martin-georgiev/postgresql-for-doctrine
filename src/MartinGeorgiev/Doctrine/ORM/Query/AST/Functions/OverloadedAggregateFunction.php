<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions;

/**
 * Marks a DQL function whose SQL is an aggregate call only for some of its argument lists.
 *
 * @since 5.0
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 */
interface OverloadedAggregateFunction extends AggregateFunction
{
    /**
     * False only when the parsed arguments rule out an aggregate call.
     */
    public function canBeAggregateCall(): bool;
}

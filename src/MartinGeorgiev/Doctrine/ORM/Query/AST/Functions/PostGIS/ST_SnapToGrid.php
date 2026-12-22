<?php

declare(strict_types=1);

namespace MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\PostGIS;

use Doctrine\ORM\Query\AST\Node;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\BaseVariadicFunction;
use MartinGeorgiev\Doctrine\ORM\Query\AST\Functions\Exception\InvalidArgumentForVariadicFunctionException;

/**
 * Implementation of PostGIS ST_SnapToGrid().
 *
 * Snaps all points of a geometry to a grid, removing consecutive points that fall on the same cell.
 * The grid is given by one cell size, by X and Y cell sizes, by an X and Y origin with cell sizes,
 * or by a point origin with X, Y, Z and M cell sizes.
 *
 * @see https://postgis.net/docs/ST_SnapToGrid.html
 * @since 4.12
 *
 * @author Martin Georgiev <martin.georgiev@gmail.com>
 *
 * @example Using it in DQL: "SELECT ST_SNAPTOGRID(g.geometry, 0.5) FROM Entity g"
 * @example Using it in DQL with X and Y sizes: "SELECT ST_SNAPTOGRID(g.geometry, 0.5, 0.25) FROM Entity g"
 * @example Using it in DQL with origin: "SELECT ST_SNAPTOGRID(g.geometry, 10, 20, 0.5, 0.25) FROM Entity g"
 * @example Using it in DQL with point origin: "SELECT ST_SNAPTOGRID(g.geometry, 'POINT(10 20)', 0.5, 0.25, 1, 1) FROM Entity g"
 */
class ST_SnapToGrid extends BaseVariadicFunction
{
    protected function getNodeMappingPattern(): array
    {
        return [
            'StringPrimary,StringPrimary,SimpleArithmeticExpression,SimpleArithmeticExpression,SimpleArithmeticExpression,SimpleArithmeticExpression',
            'StringPrimary,SimpleArithmeticExpression,SimpleArithmeticExpression,SimpleArithmeticExpression,SimpleArithmeticExpression',
            'StringPrimary,SimpleArithmeticExpression,SimpleArithmeticExpression',
            'StringPrimary,SimpleArithmeticExpression',
        ];
    }

    protected function getFunctionName(): string
    {
        return 'ST_SnapToGrid';
    }

    protected function getMinArgumentCount(): int
    {
        return 2;
    }

    protected function getMaxArgumentCount(): int
    {
        return 6;
    }

    protected function validateArguments(Node ...$arguments): void
    {
        parent::validateArguments(...$arguments);

        if (\count($arguments) === 4) {
            throw InvalidArgumentForVariadicFunctionException::unsupportedCombination(
                $this->getFunctionName(),
                4,
                'PostGIS has no four-argument form'
            );
        }
    }
}

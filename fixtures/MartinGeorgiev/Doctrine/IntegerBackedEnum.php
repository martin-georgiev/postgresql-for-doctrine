<?php

declare(strict_types=1);

namespace Fixtures\MartinGeorgiev\Doctrine;

enum IntegerBackedEnum: int
{
    case ZERO = 0;
    case POSITIVE = 5;
}

<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums;

enum MovementStatus: string
{
    case Estimated = 'EST';
    case Actual = 'ACT';
}

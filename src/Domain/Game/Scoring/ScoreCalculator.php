<?php

declare(strict_types=1);

namespace Brisk\Domain\Game\Scoring;

final class ScoreCalculator
{
    public static function calculate(int $points, int|float $multiplier, bool $allPoints): int|float
    {
        return $points * $multiplier * ($allPoints ? 2 : 1);
    }
}

<?php

declare(strict_types=1);

namespace Brisk\Domain\Game\Outcome;

final class HandOutcomeEvaluator
{
    /**
     * Evaluates a bid using the legacy rule that can draw on a 61-point bid.
     *
     * The tie threshold is half the available points: 30 for three players
     * and 60 for five players.
     */
    public static function evaluateWithDraw(
        int $bidPoints,
        int $pointsMade,
        int $playerCount
    ): int {
        if ($bidPoints === 61) {
            $tieThreshold = $playerCount === 3 ? 30 : 60;
            if ($pointsMade > $tieThreshold) {
                return 1;
            }
            if ($pointsMade === $tieThreshold) {
                return 0;
            }

            return -1;
        }

        return $pointsMade >= $bidPoints ? 1 : -1;
    }

    /**
     * Evaluates a bid under rules where reaching the bid always wins.
     */
    public static function evaluateWithoutDraw(int $bidPoints, int $pointsMade): int
    {
        return $pointsMade >= $bidPoints ? 1 : -1;
    }
}

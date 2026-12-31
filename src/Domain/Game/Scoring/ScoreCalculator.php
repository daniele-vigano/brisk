<?php

declare(strict_types=1);

namespace Brisk\Domain\Game\Scoring;

/**
 * Provides the score multipliers and point calculation used for a game hand.
 *
 * Bid points are set during the auction, while score multipliers are applied
 * when the completed hand is scored.
 */
final class ScoreCalculator
{
    /**
     * Maps the bid points established by the auction to their scoring factor.
     *
     * This factor is used later, when the score multiplier is calculated for
     * hand scoring.
     *
     * @param int $bidPoints Points declared during the auction.
     * @return int The multiplier associated with the bid threshold.
     */
    public static function bidMultiplierForPoints(int $bidPoints): int
    {
        if ($bidPoints > 110) {
            return 6;
        }
        if ($bidPoints > 100) {
            return 5;
        }
        if ($bidPoints > 90) {
            return 4;
        }
        if ($bidPoints > 80) {
            return 3;
        }
        if ($bidPoints > 70) {
            return 2;
        }

        return 1;
    }

    /**
     * Combines the game's doubling level with the factor from the auction.
     *
     * Called when determining the score multiplier for end-of-hand scoring;
     * the same value is also used when presenting the hand result.
     *
     * @param int $doublingLevel Number of doubling steps accumulated during play.
     * @param int $bidMultiplier Factor derived from the auction's bid points.
     * @return int|float The combined score multiplier.
     */
    public static function calculateScoreMultiplier(int $doublingLevel, int $bidMultiplier): int|float
    {
        return pow(2, $doublingLevel) * $bidMultiplier;
    }

    /**
     * Applies the score multiplier to the points awarded for a completed hand.
     *
     * Called during end-of-hand settlement, after the hand's points and outcome
     * have been determined. A hand that scores all points receives a further
     * doubling.
     *
     * @param int $signedPoints Signed points awarded before applying the multiplier.
     * @param int|float $scoreMultiplier Score multiplier calculated for the hand.
     * @param bool $allPoints Whether the side scored all available points.
     * @return int|float The final signed score for the hand.
     */
    public static function calculateHandScore(int $signedPoints, int|float $scoreMultiplier, bool $allPoints): int|float
    {
        return $signedPoints * $scoreMultiplier * ($allPoints ? 2 : 1);
    }
}

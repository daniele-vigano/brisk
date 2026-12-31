<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RulesTogether17Test extends TestCase
{
    #[DataProvider('tournamentPointThresholds')]
    public function testMinimumTournamentPointsForBid(int $bidPoints, int $minimumPoints): void
    {
        $rules = new Rules_together17(null);

        self::assertSame($minimumPoints, $rules->min_tourn_points($bidPoints));
    }

    public static function tournamentPointThresholds(): array
    {
        return [
            'below 62' => [61, 0],
            'at 62' => [62, 13],
            'below 71' => [70, 13],
            'at 71' => [71, 19],
            'below 80' => [79, 19],
            'at 80' => [80, 23],
            'below 90' => [89, 23],
            'at 90' => [90, 25],
            'below 100' => [99, 25],
            'at 100' => [100, 28],
        ];
    }
}

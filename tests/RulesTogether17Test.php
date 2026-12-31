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

    public function testAcceptsHandAtMinimumTournamentPoints(): void
    {
        $rules = new Rules_together17(null);
        $message = '';

        self::assertTrue($rules->check_tourn_points(19, 71, 0, $message));
        self::assertSame('', $message);
    }

    public function testRejectsHandBelowMinimumTournamentPoints(): void
    {
        $rules = new Rules_together17(null);
        $message = '';

        self::assertFalse($rules->check_tourn_points(18, 71, 0, $message));
        self::assertSame(
            'Hai chiamato un due di coppe a 71 ma in mano per quel seme hai 18 punti-torneo, non puoi.',
            $message
        );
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

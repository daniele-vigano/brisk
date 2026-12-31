<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RulesNoDrawTest extends TestCase
{
    public function testDefaultRulesAllowTwoCallWithoutTournamentHandMinimum(): void
    {
        $table = (object) [
            'gstart' => 0,
            'asta_card' => -1,
            'asta_pnt' => 60,
        ];
        $user = (object) ['asta_card' => -1];
        $message = '';
        $brisk = null;
        $rules = new Rules_no_draw($table);

        self::assertTrue(
            $rules->rules_asta($brisk, 0, BIN5_RULES_ASTA, $user, $message, 9, 71)
        );
        self::assertSame(9, $table->asta_card);
        self::assertSame(71, $table->asta_pnt);
    }

    #[DataProvider('gameResultCases')]
    public function testGameResult(int $bidPoints, int $pointsMade, int $expectedResult): void
    {
        self::assertSame(
            $expectedResult,
            Rules_no_draw::game_result($bidPoints, $pointsMade)
        );
    }

    public static function gameResultCases(): array
    {
        return [
            'below the bid loses' => [71, 70, -1],
            'exactly the bid wins' => [71, 71, 1],
            'above the bid wins' => [71, 72, 1],
        ];
    }

    #[DataProvider('multiplierCases')]
    public function testBidPointsDetermineMultiplier(int $bidPoints, int $expectedMultiplier): void
    {
        self::assertSame($expectedMultiplier, Rules_no_draw::asta2mult($bidPoints));
    }

    public static function multiplierCases(): array
    {
        return [
            'at 70' => [70, 1],
            'at 71' => [71, 2],
            'at 80' => [80, 2],
            'at 81' => [81, 3],
            'at 90' => [90, 3],
            'at 91' => [91, 4],
            'at 100' => [100, 4],
            'at 101' => [101, 5],
            'at 110' => [110, 5],
            'at 111' => [111, 6],
        ];
    }

    #[DataProvider('pointCalculationCases')]
    public function testPointCalculation(int $pointsMade, int $multiplier, int $bidPoints, bool $allPoints, int $expectedPoints): void
    {
        self::assertSame(
            $expectedPoints,
            Rules_no_draw::s_point_calc($pointsMade, $multiplier, $bidPoints, $allPoints)
        );
    }

    public static function pointCalculationCases(): array
    {
        return [
            'normal score' => [10, 2, 71, false, 80],
            'all-points score doubles' => [10, 2, 71, true, 160],
        ];
    }
}

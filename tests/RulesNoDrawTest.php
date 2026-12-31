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

    #[DataProvider('twoCallBoundaryCases')]
    public function testTwoCallMustExceedPreviousBidAndNotExceed120(
        int $previousBid,
        int $newBid,
        bool $expectedResult
    ): void {
        $table = (object) [
            'gstart' => 0,
            'asta_card' => 9,
            'asta_pnt' => $previousBid,
        ];
        $user = (object) ['asta_card' => -1];
        $message = '';
        $brisk = null;
        $rules = new Rules_no_draw($table);

        self::assertSame(
            $expectedResult,
            $rules->rules_asta($brisk, 0, BIN5_RULES_ASTA, $user, $message, 9, $newBid)
        );

        if ($expectedResult) {
            self::assertSame($newBid, $table->asta_pnt);
            self::assertSame($newBid, $user->asta_pnt);
        } else {
            self::assertSame($previousBid, $table->asta_pnt);
            self::assertObjectNotHasProperty('asta_pnt', $user);
        }
    }

    public static function twoCallBoundaryCases(): array
    {
        return [
            'cannot call 60 when no bid has passed 60' => [60, 60, false],
            'can call 61 when no bid has passed 60' => [60, 61, true],
            'must raise an existing bid' => [71, 71, false],
            'can raise an existing bid by one' => [71, 72, true],
            'can call the maximum 120' => [119, 120, true],
            'cannot exceed the maximum 120' => [119, 121, false],
        ];
    }

    #[DataProvider('cardCallCases')]
    public function testCardCallMustExceedCurrentCard(int $currentCard, int $newCard, bool $expectedResult): void
    {
        $table = (object) [
            'gstart' => 0,
            'asta_card' => $currentCard,
            'asta_pnt' => 60,
        ];
        $user = (object) ['asta_card' => -1];
        $message = '';
        $brisk = null;
        $rules = new Rules_no_draw($table);

        self::assertSame(
            $expectedResult,
            $rules->rules_asta($brisk, 0, BIN5_RULES_ASTA, $user, $message, $newCard, 0)
        );

        if ($expectedResult) {
            self::assertSame($newCard, $table->asta_card);
            self::assertSame($newCard, $user->asta_card);
        } else {
            self::assertSame($currentCard, $table->asta_card);
            self::assertSame(-1, $user->asta_card);
        }
    }

    public static function cardCallCases(): array
    {
        return [
            'can call the first card' => [-1, 0, true],
            'cannot repeat the current card' => [4, 4, false],
            'can raise the current card by one' => [4, 5, true],
            'can call the highest card' => [7, 8, true],
        ];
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

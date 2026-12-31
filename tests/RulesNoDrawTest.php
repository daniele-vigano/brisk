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
}

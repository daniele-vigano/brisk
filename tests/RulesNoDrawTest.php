<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RulesNoDrawTest extends TestCase
{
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

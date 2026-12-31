<?php

namespace Brisk\Tests\Domain\Game\Outcome;

use Brisk\Domain\Game\Outcome\HandOutcomeEvaluator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HandOutcomeEvaluatorTest extends TestCase
{
    #[DataProvider('drawOutcomeCases')]
    public function testEvaluateWithDraw(
        int $bidPoints,
        int $pointsMade,
        int $playerCount,
        int $expectedOutcome
    ): void {
        self::assertSame(
            $expectedOutcome,
            HandOutcomeEvaluator::evaluateWithDraw($bidPoints, $pointsMade, $playerCount)
        );
    }

    #[DataProvider('noDrawOutcomeCases')]
    public function testEvaluateWithoutDraw(int $bidPoints, int $pointsMade, int $expectedOutcome): void
    {
        self::assertSame(
            $expectedOutcome,
            HandOutcomeEvaluator::evaluateWithoutDraw($bidPoints, $pointsMade)
        );
    }

    public static function drawOutcomeCases(): array
    {
        return [
            'ordinary bid below target loses' => [71, 70, 3, -1],
            'ordinary bid at target wins' => [71, 71, 5, 1],
            'three-player 61 bid below tie threshold loses' => [61, 29, 3, -1],
            'three-player 61 bid at tie threshold draws' => [61, 30, 3, 0],
            'three-player 61 bid above tie threshold wins' => [61, 31, 3, 1],
            'five-player 61 bid below tie threshold loses' => [61, 59, 5, -1],
            'five-player 61 bid at tie threshold draws' => [61, 60, 5, 0],
            'five-player 61 bid above tie threshold wins' => [61, 61, 5, 1],
        ];
    }

    public static function noDrawOutcomeCases(): array
    {
        return [
            'below target loses' => [61, 60, -1],
            'reaching target wins' => [61, 61, 1],
        ];
    }
}

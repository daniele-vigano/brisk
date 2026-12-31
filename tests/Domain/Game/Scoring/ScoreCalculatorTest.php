<?php

namespace Brisk\Tests\Domain\Game\Scoring;

use Brisk\Domain\Game\Scoring\ScoreCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ScoreCalculatorTest extends TestCase
{
    #[DataProvider('scoreMultiplierCases')]
    public function testCalculateScoreMultiplier(int $doublingLevel, int $bidMultiplier, int|float $expected): void
    {
        self::assertSame(
            $expected,
            ScoreCalculator::calculateScoreMultiplier($doublingLevel, $bidMultiplier)
        );
    }

    #[DataProvider('calculationCases')]
    public function testCalculateHandScore(int $signedPoints, int|float $scoreMultiplier, bool $allPoints, int|float $expected): void
    {
        self::assertSame(
            $expected,
            ScoreCalculator::calculateHandScore($signedPoints, $scoreMultiplier, $allPoints)
        );
    }

    public static function scoreMultiplierCases(): array
    {
        return [
            'no additional multiplier' => [0, 1, 1],
            'one doubling step' => [1, 2, 4],
            'multiple doubling steps' => [2, 3, 12],
        ];
    }

    public static function calculationCases(): array
    {
        return [
            'ordinary score' => [2, 4, false, 8],
            'negative score' => [-1, 6, false, -6],
            'all-points score doubles' => [2, 4, true, 16],
        ];
    }
}

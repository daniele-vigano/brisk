<?php

namespace Brisk\Tests\Domain\Game\Scoring;

use Brisk\Domain\Game\Scoring\ScoreCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ScoreCalculatorTest extends TestCase
{
    #[DataProvider('calculationCases')]
    public function testCalculate(int $points, int|float $multiplier, bool $allPoints, int|float $expected): void
    {
        self::assertSame(
            $expected,
            ScoreCalculator::calculate($points, $multiplier, $allPoints)
        );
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

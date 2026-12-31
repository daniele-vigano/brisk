<?php

use PHPUnit\Framework\TestCase;

final class RulesOldRulesGameResultTest extends TestCase
{
    public function testLegacyRuleUsesConfiguredPlayerCountFor61PointTie(): void
    {
        $tieThreshold = BIN5_PLAYERS_N === 3 ? 30 : 60;

        self::assertSame(0, Rules_old_rules::game_result(61, $tieThreshold));
    }
}

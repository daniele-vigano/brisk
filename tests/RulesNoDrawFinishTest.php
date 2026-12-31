<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

defined('PLAYERS_N') || define('PLAYERS_N', 3);
defined('MAX_POINTS') || define('MAX_POINTS', 5);
defined('TABLES_APPR_N') || define('TABLES_APPR_N', 12);

final class RulesNoDrawFinishTest extends TestCase
{
    #[DataProvider('finishScoreCases')]
    public function testFinishDistributesPointsAndResetsMultiplier(
        int $pointsPerCard,
        int $teamCardCount,
        int $bidPoints,
        int $expectedMadePoints,
        int $expectedStoredBid,
        array $expectedPoints
    ): void {
        $GLOBALS['G_all_points'] = array_fill(0, 10, 0);
        $GLOBALS['G_all_points'][4] = $pointsPerCard;

        $table = $this->createTable();
        $table->asta_pnt = $bidPoints;
        for ($i = 0; $i < BIN5_CARD_HAND * BIN5_PLAYERS_N; $i++) {
            $table->card[] = (object) [
                'value' => 4,
                'owner' => ($i < $teamCardCount ? $i % 2 : 2),
            ];
        }

        $users = [
            $this->createUser('declarer', 'code-0'),
            $this->createUser('friend', 'code-1'),
            $this->createUser('opponent', 'code-2'),
        ];
        $brisk = (object) ['user' => $users];
        $actingUser = $users[0];
        $rules = $this->createRules($table);

        self::assertTrue(
            $rules->engine($brisk, 0, BIN5_RULES_FINISH, $actingUser)
        );
        self::assertSame($expectedMadePoints, $table->old_pnt);
        self::assertSame($expectedStoredBid, $table->old_asta_pnt);
        self::assertSame($expectedPoints, $table->points[0]);
        self::assertSame(
            [
                3 + $expectedPoints[0],
                5 + $expectedPoints[1],
                7 + $expectedPoints[2],
            ],
            $table->total
        );
        self::assertSame(1, $table->old_mult);
        self::assertSame(0, $table->mult);
        self::assertSame(1, $table->game_next_delta);
        self::assertTrue($table->game_init_called);
    }

    public function testAllPassIncrementsMultiplierAndAdvancesGame(): void
    {
        $table = $this->createTable();
        $users = [
            $this->createUser('player-0', 'code-0'),
            $this->createUser('player-1', 'code-1'),
            $this->createUser('player-2', 'code-2'),
        ];
        $brisk = (object) ['user' => $users];
        $rules = $this->createRules($table);

        self::assertTrue(
            $rules->engine($brisk, 0, BIN5_RULES_ALLPASS, $users[0])
        );
        self::assertSame(BIN5_RULES_ALLPASS, $table->old_act);
        self::assertSame(-1, $table->old_asta_win);
        self::assertSame(0, $table->old_pnt);
        self::assertSame(1, $table->old_mult);
        self::assertSame(2, $table->mult);
        self::assertSame(1, $table->game_next_delta);
        self::assertSame(1, $table->mazzo);
        self::assertTrue($table->game_init_called);
    }

    public function testAbandonIsRejectedWhenPlayerHasMoreThanTwoPoints(): void
    {
        $table = $this->createTable();
        $user = $this->createUser('player', 'code');
        $user->handpt = 3;
        $brisk = (object) ['user' => [$user]];
        $rules = $this->createRules($table);

        self::assertFalse(
            $rules->engine($brisk, 0, BIN5_RULES_ABANDON, $user)
        );
        self::assertSame(1, $table->mult);
        self::assertNull($table->game_next_delta);
        self::assertFalse($table->game_init_called);
    }

    #[DataProvider('abandonAllowedPoints')]
    public function testAbandonAtTwoOrFewerPointsAdvancesWithoutChangingDealer(int $handPoints): void
    {
        $table = $this->createTable();
        $users = [
            $this->createUser('player-0', 'code-0'),
            $this->createUser('player-1', 'code-1'),
            $this->createUser('player-2', 'code-2'),
        ];
        $user = $users[1];
        $user->handpt = $handPoints;
        $user->table_pos = 1;
        $brisk = (object) ['user' => $users];
        $rules = $this->createRules($table);

        self::assertTrue(
            $rules->engine($brisk, 0, BIN5_RULES_ABANDON, $user)
        );
        self::assertSame(BIN5_RULES_ABANDON, $table->old_act);
        self::assertSame(1, $table->old_asta_win);
        self::assertSame(0, $table->old_pnt);
        self::assertSame(1, $table->old_mult);
        self::assertSame(2, $table->mult);
        self::assertSame(0, $table->game_next_delta);
        self::assertSame(0, $table->mazzo);
        self::assertTrue($table->game_init_called);
    }

    public static function abandonAllowedPoints(): array
    {
        return [
            'one point' => [1],
            'two points' => [2],
        ];
    }

    private function createRules($table): Rules_no_draw
    {
        return new class($table) extends Rules_no_draw {
            public static function game_description(
                $act,
                $form,
                $old_mult,
                $win = -1,
                $win_name = '?1?',
                $fri = -1,
                $fri_name = '?2?',
                $old_pnt = -1,
                $old_asta_pnt = -1,
                $old_tourn_pts = -1
            ) {
                return '';
            }
        };
    }

    private function createTable(): object
    {
        return new class extends Table {
            public $asta_pnt = 71;
            public $asta_win = 0;
            public $friend = 1;
            public $tourn_pts = 0;
            public $mult = 1;
            public $points_n = 0;
            public $points = [];
            public $total = [3, 5, 7];
            public $card = [];
            public $table_token = 'fixture';
            public $player_n = 3;
            public $player = [0, 1, 2];
            public $mazzo = 0;
            public $old_act;
            public $old_asta_win;
            public $old_asta_pnt;
            public $old_friend;
            public $old_mult;
            public $old_mazzo;
            public $old_pnt;
            public $old_reason;
            public $old_tourn_pts;
            public $game_next_delta = null;
            public $game_init_called = false;

            public function mult_inc($value): void
            {
                $this->old_mult = $this->mult;
                $this->mult += $value;
            }

            public function mult_set($value): void
            {
                $this->old_mult = $this->mult;
                $this->mult = $value;
            }

            public function game_next($delta): void
            {
                $this->old_mazzo = $this->mazzo;
                $this->mazzo = ($this->mazzo + $delta) % BIN5_PLAYERS_N;
                $this->game_next_delta = $delta;
            }

            public function game_init($userArray): void
            {
                $this->game_init_called = true;
            }
        };
    }

    private function createUser(string $name, string $code): object
    {
        return new class($name, $code) {
            public $table_orig = TABLES_APPR_N;
            public $ip = '127.0.0.1';
            public $handpt = 0;
            public $table_pos = 0;

            public function __construct(public string $name, private string $code)
            {
            }

            public function code_get(): string
            {
                return $this->code;
            }
        };
    }

    public static function finishScoreCases(): array
    {
        return [
            'ordinary win applies the bid and game multipliers' => [10, 8, 71, 80, 71, [8, 4, -4]],
            'failed bid reverses the score' => [10, 8, 81, 80, 81, [-12, -6, 6]],
            'a 60-point bid becomes 61 and does not draw at 60 points' => [10, 6, 60, 60, 61, [-4, -2, 2]],
            'cappotto doubles the multiplied points' => [15, 8, 71, 120, 71, [16, 8, -8]],
        ];
    }
}

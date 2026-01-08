<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use App\Score;
use App\ShotResult;

final class Scoretest extends TestCase
{
  public function test_team_a_score_increases_when_a_scores_a_goal():void
  {
    $score = new Score();
    $score -> applyShot('A', ShotResult::GOAL);
    $this -> assertSame(1, $score ->goalsA);
    $this -> assertSame(0, $score -> goalsB);
  }

  public function test_score_does_not_change_when_shot_is_not_a_goal():void
  {
    $score = new Score();
    $score -> applyShot('A', ShotResult::SAVED);
    $this -> assertSame(0, $score -> goalsA);
    $this ->assertSame(0, $score -> goalsB);

  }

}
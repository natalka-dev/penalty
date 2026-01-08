<?php
declare(strict_types = 1);
use PHPUnit\Framework\TestCase;
use App\ShotResult;

final class ShotResultIsGoalTest extends TestCase
{ public function test_goal_returns_true(): void
  { 
  $result = ShotResult::GOAL;
  $this-> assertTrue($result->isGoal());
  }

  public function test_saved_returns_false():void
  {
    $result = ShotResult::SAVED;
    $this->assertFalse($result->isGoal());
  }
  
}

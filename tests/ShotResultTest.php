<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use App\ShotResult;

final class ShotResultTest extends TestCase
{
public function test_goal_is_a_valid_shot_result():void
{
  $result = ShotResult::GOAL;
  $this -> assertSame(ShotResult::GOAL, $result);
}
}
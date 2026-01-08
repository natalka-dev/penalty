<?php
declare (strict_types=1);
namespace App;

enum ShotResult
{
  case GOAL;
  case SAVED;
  case MISSED;
  case POST;

  public function isGoal():bool
  {
    return $this === self::GOAL;
  }
}
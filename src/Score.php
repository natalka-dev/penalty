<?php
declare (strict_types=1);
namespace App;
final class Score 
{
 public int $goalsA=0;
 public int $goalsB=0;
 
public function applyShot (string $team, ShotResult $result):void{

  if (!$result->isGoal()){
    return;
  }
  if ($team ==='A'){
    $this->goalsA++;
    return;
  }
  if($team === 'B'){
    $this -> goalsB++;
    return;
  }
  throw new \InvalidArgumentException('Unknown team: ' . $team);
}
 
}
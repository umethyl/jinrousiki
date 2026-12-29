<?php
/*
  ◆白雪姫 (aspirate_returner)
  ○仕様
  ・処刑毒死：仮死
*/
RoleLoader::LoadFile('returner');
class Role_aspirate_returner extends RoleAbility_suspend_returner {
  public function VoteKillPoisonDeadCounter(User $user) {
    $this->SuspendReturnerCounter($user);
  }
}

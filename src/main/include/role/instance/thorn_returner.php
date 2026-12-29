<?php
/*
  ◆いばら姫 (thorn_returner)
  ○仕様
  ・暗殺死：仮死
*/
RoleLoader::LoadFile('returner');
class Role_thorn_returner extends RoleAbility_suspend_returner {
  public function AssassinKillCounter(User $user) {
    $this->SuspendReturnerCounter($user);
  }
}

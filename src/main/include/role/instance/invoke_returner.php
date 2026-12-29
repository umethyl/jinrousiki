<?php
/*
  ◆玉依姫 (invoke_returner)
  ○仕様
  ・神隠し死：仮死
*/
RoleLoader::LoadFile('returner');
class Role_invoke_returner extends RoleAbility_suspend_returner {
  public function TenguKillCounter(User $user) {
    $this->SuspendReturnerCounter($user);
  }
}

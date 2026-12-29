<?php
/*
  ◆いばら姫 (thorn_returner)
  ○仕様
  ・霊界非公開：能力有効
  ・暗殺死：仮死
*/
RoleLoader::LoadFile('returner');
class Role_thorn_returner extends RoleAbility_suspend_returner {
  public function AssassinKillCounter(User $user) {
    if (DB::$ROOM->IsOpenCast()) {
      return;
    }

    if ($user->IsActive() && false === RoleUser::IsContainLovers($user)) {
      $user->AddRole($this->GetReturnRole());
    }
  }
}

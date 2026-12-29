<?php
/*
  ◆白雪姫 (aspirate_returner)
  ○仕様
  ・霊界非公開：能力有効
  ・処刑毒死：仮死
*/
RoleLoader::LoadFile('returner');
class Role_aspirate_returner extends RoleAbility_suspend_returner {
  public function VoteKillPoisonDeadCounter(User $user) {
    if (DB::$ROOM->IsOpenCast()) {
      return;
    }

    if ($user->IsActive() && false === RoleUser::IsContainLovers($user)) {
      $user->AddRole($this->GetReturnRole());
    }
  }
}

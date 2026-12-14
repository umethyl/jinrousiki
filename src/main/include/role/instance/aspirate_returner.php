<?php
/*
  ◆白雪姫 (aspirate_returner)
  ○仕様
  ・霊界非公開：能力有効
  ・処刑毒死：仮死
*/
RoleLoader::LoadFile('returner');
class Role_aspirate_returner extends RoleAbility_returner {
  //霊界非公開 (未発動 + 生存 / 未発動 + 死亡 + 仮死所持)
  public function IsCloseCast() {
    $sub_role = $this->GetReturnRole();
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if ($user->IsActive() && false === $user->IsRole('jammer_ressurect')) {
	if ($user->IsLive() || $user->IsRole($sub_role)) {
	  return true;
	}
      }
    }
    return false;
  }

  public function VoteKillPoisonDeadCounter(User $user) {
    if (DB::$ROOM->IsOpenCast()) {
      return;
    }

    if ($user->IsActive() && false === RoleUser::IsContainLovers($user)) {
      $user->AddRole($this->GetReturnRole());
    }
  }

  //生還判定役職取得
  private function GetReturnRole() {
    return 'suspend_return';
  }
}

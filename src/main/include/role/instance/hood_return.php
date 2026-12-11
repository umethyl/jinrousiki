<?php
/*
  ◆頭巾 (hood_return)
  ○仕様
  ・生還：付与者能力有効 + 所持者死亡
*/
class Role_hood_return extends RoleAbility_revive_return {
}

//-- 生還能力の基礎クラス --//
abstract class RoleAbility_revive_return extends Role {
  //生還処理
  public function ReviveReturn(User $user) {
    //所持者無効判定
    if ($this->DisableReviveReturnActor($user)) {
      return false;
    }

    foreach ($user->GetPartner($this->role) as $id) {
      $target = DB::$USER->ByID($id);
      if (RoleUser::DisableReviveReturn($target)) {
	continue;
      }
      $target->Revive();
      $target->LostAbility();
    }
  }

  //所持者無効判定 (生存)
  private function DisableReviveReturnActor(User $user) {
    //夜投票実施時点で死亡している(例：前日に処刑)場合は有効
    return false === $user->IsDead() && $user->IsLive(true);
  }
}

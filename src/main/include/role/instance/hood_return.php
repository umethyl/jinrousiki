<?php
/*
  ◆頭巾 (hood_return)
  ○仕様
  ・生還：付与者能力有効 + 所持者死亡
  ・生還対象者：付与者
*/
//-- 生還能力の基礎クラス --//
abstract class RoleAbility_revive_return extends Role {
  //生還処理
  public function ReviveReturn(User $user) {
    //所持者無効判定
    if ($this->DisableReviveReturnActor($user)) {
      return false;
    }

    foreach ($this->GetReviveReturnTarget($user) as $id) {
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

  //生還対象者取得
  protected function GetReviveReturnTarget(User $user) {
    return $user->GetPartner($this->role);
  }
}

class Role_hood_return extends RoleAbility_revive_return {
}

<?php
/*
  ◆頭巾 (hood_return)
  ○仕様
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
      if ($this->DisableReviveReturnTarget($target)) {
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

  //対象者無効判定 (生存 / 能力喪失 / 恋人陣営 / 蘇生妨害)
  private function DisableReviveReturnTarget(User $user) {
    return $user->IsLive(true) || false === $user->IsActive() ||
      RoleUser::IsContainLovers($user) || $user->IsRole('jammer_ressurect');
  }
}

<?php
/*
  ◆仮死 (suspend_return)
  ○仕様
  ・役職表示：能力有効 (死亡時 + 能力喪失前 + 蘇生妨害なし)
  ・生還対象者：本人
  ・生還対象無効：仮死蘇生能力者以外
*/
RoleLoader::LoadFile('hood_return');
class Role_suspend_return extends RoleAbility_revive_return {
  protected function IgnoreImage() {
    $user = $this->GetActor();
    return $user->IsLive() || false === RoleUser::IsActiveReviveReturn($user);
  }

  protected function GetReviveReturnTarget(User $user) {
    return [$user->id];
  }

  protected function DisableReviveReturnTarget(User $user) {
    return false === $user->IsRole(RoleFilterData::$suspend_return);
  }
}

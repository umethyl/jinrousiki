<?php
/*
  ◆殺生石 (stone_return)
  ○仕様
  ・役職表示：無し
  ・生還対象無効：玉藻前以外
*/
RoleLoader::LoadFile('hood_return');
class Role_stone_return extends RoleAbility_revive_return {
  protected function IgnoreImage() {
    return true;
  }

  protected function DisableReviveReturnTarget(User $user) {
    return false === $user->IsRole('return_fox');
  }
}

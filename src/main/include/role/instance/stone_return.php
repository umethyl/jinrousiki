<?php
/*
  ◆殺生石 (stone_return)
  ○仕様
  ・役職表示：無し
*/
RoleLoader::LoadFile('hood_return');
class Role_stone_return extends RoleAbility_revive_return {
  protected function IgnoreImage() {
    return true;
  }
}

<?php
/*
  ◆夢還人 (dummy_returner)
  ○仕様
  ・霊界非公開：なし
  ・生還：なし
*/
RoleLoader::LoadFile('returner');
class Role_dummy_returner extends RoleAbility_returner {
  public $display_role = 'returner';
}

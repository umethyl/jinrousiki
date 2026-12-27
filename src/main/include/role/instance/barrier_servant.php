<?php
/*
  ◆番犬 (barrier_servant)
  ○仕様
  ・主支援役職：従者護衛
  ・主裏切り：主襲撃
  ・従者護衛(人狼襲撃耐性)：襲撃無効(生存＆支援中)
*/
RoleLoader::LoadFile('servant');
class Role_barrier_servant extends RoleAbility_protect_servant {
  public function ResistWolfEat() {
    return $this->EnableServe();
  }
}

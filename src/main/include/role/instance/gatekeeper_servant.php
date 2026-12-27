<?php
/*
  ◆用心棒 (gatekeeper_servant)
  ○仕様
  ・主支援役職：従者護衛
  ・主裏切り：主襲撃
  ・従者護衛(暗殺耐性)：暗殺無効(生存＆支援中)
*/
RoleLoader::LoadFile('servant');
class Role_gatekeeper_servant extends RoleAbility_protect_servant {
  public function ServantGuardAssassin() {
    return $this->EnableServe();
  }
}

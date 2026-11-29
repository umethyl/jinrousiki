<?php
/*
  ◆夢従者 (dummy_servant)
  ○仕様
  ・役職表示：従者
  ・主支援役職：なし
  ・主裏切り：痛恨付与
*/
RoleLoader::LoadFile('servant');
class Role_dummy_servant extends RoleAbility_servant {
  public $display_role = 'servant';

  protected function ServantEndAction(User $user) {
    if (false === RoleUser::Avoid($user)) {
      $user->AddRole('critical_luck');
    }
  }
}

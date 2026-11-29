<?php
/*
  ◆崇拝者 (miasma_servant)
  ○仕様
  ・主支援役職：従者支援 (主の処刑投票に熱病付与)
  ・主裏切り：熱病付与
  ・従者支援(処刑投票情報収集タイプ)：初期化
*/
RoleLoader::LoadFile('servant');
class Role_miasma_servant extends RoleAbility_servant {
  protected function GetServantTargetRole() {
    return $this->GetActor()->GetID('serve_support');
  }

  protected function ServantEndAction(User $user) {
    if (false === RoleUser::Avoid($user)) {
      $user->AddDoom(1, 'febris');
    }
  }

  protected function GetStackVoteKillType() {
    return RoleStackVoteKill::INIT;
  }
}

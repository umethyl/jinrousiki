<?php
/*
  ◆死人遣い (corpse_servant)
  ○仕様
  ・主支援役職：従者支援
  ・主裏切り：支援無効 + 蘇生妨害付与
  ・投票数補正無効：主生存時
  ・投票数：+1
*/
RoleLoader::LoadFile('servant');
class Role_corpse_servant extends RoleAbility_servant {
  public $mix_in = ['authority'];

  protected function IgnoreFilterVoteDo() {
    //主不在の場合は無効
    $id = $this->GetActor()->GetMainRoleTarget();
    if (null === $id) {
      return true;
    }
    return true !== $this->IsActorActive() || DB::$USER->IsVirtualLive($id, true);
  }

  //スコープの関係で mix_in 側の値を引けないので定義しておく
  protected function GetVoteDoCount() {
    return 1;
  }

  protected function GetServantTargetRole() {
    return $this->GetActor()->GetID('serve_support');
  }

  protected function ServantEndAction(User $user) {
    $user->AddRole('jammer_ressurect');
  }
}

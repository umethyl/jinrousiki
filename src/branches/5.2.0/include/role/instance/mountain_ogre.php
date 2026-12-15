<?php
/*
  ◆山姥 (mountain_ogre)
  ○仕様
  ・勝利：生存 + 従者系・恋人陣営(メイン役職)・鵺系全滅
  ・人攫い成功率低下：1/3
*/
RoleLoader::LoadFile('ogre');
class Role_mountain_ogre extends RoleAbility_ogre {
  protected function GetOgreReduceDenominator() {
    return 3;
  }

  protected function IgnoreOgreLoseSurvive() {
    return false;
  }

  protected function RequireOgreWinDead(User $user) {
    return $user->IsMainGroup(CampGroup::SERVANT, CampGroup::CUPID, CampGroup::ANGEL,
			      CampGroup::UNKNOWN_MANIA);
  }
}

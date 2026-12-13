<?php
/*
  ◆元興寺 (elder_ogre)
  ○仕様
  ・勝利：生存 + 投票数変化能力者(直接型)全滅
  ・人攫い成功率低下：1/2
  ・投票数：+1
*/
RoleLoader::LoadFile('ogre');
class Role_elder_ogre extends RoleAbility_ogre {
  public $mix_in = ['authority'];

  protected function GetOgreReduceDenominator() {
    return 2;
  }

  protected function IgnoreOgreLoseSurvive() {
    return false;
  }

  protected function RequireOgreWinDead(User $user) {
    if ($this->IsActor($user)) {
      return false;
    }

    return $user->IsRoleGroup('elder') ||
      $user->IsRole('scripter', 'eccentricer', 'critical_common', 'ascetic_wolf', 'possessed_mad',
		    'critical_duelist', 'cowboy_duelist');
  }
}

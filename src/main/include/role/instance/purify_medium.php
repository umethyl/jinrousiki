<?php
/*
  ◆祓魔師 (purify_medium)
  ○仕様
  ・処刑投票：ショック死 (子狐系)
*/
RoleLoader::LoadFile('medium');
class Role_purify_medium extends Role_medium {
  public $mix_in = ['critical_mad', 'chicken'];

  protected function GetStackVoteKillType() {
    return RoleStackVoteKill::INIT;
  }

  protected function EnableIgnoreVoteKillActionAvoid() {
    return false;
  }

  protected function EnableIgnoreVoteKillActionAvoidLovers() {
    return true;
  }

  protected function IsVoteKillActionTarget(User $user) {
    return $user->IsMainGroup(CampGroup::CHILD_FOX);
  }

  protected function SetVoteKillAction(User $user) {
    $this->SuddenDeathKill($user->id);
  }

  protected function GetSuddenDeathType() {
    return 'PURIFIED';
  }
}

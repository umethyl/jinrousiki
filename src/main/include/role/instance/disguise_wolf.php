<?php
/*
  ◆朔狼 (disguise_wolf)
  ○仕様
 ・処刑投票：囁き狂人変化 (人狼陣営限定)
*/
RoleLoader::LoadFile('wolf');
class Role_disguise_wolf extends Role_wolf {
  protected function GetStackVoteKillType() {
    return RoleStackVoteKill::INIT;
  }

  public function VoteKillAction() {
    foreach ($this->GetStack(fill: true) as $uname => $target_uname) {
      if ($this->IsVoteKill($uname)) {
	continue;
      }

      $target = DB::$USER->ByRealUname($target_uname);
      if ($target->IsDead(true) || false === $target->IsMainGroup(CampGroup::WOLF)) {
	continue;
      }

      $user = DB::$USER->ByUname($uname);
      if ($user->IsLive(true)) {
	$user->ReplaceRole($user->main_role, 'whisper_mad');
	$user->AddRole('changed_disguise');
      }
    }
  }
}

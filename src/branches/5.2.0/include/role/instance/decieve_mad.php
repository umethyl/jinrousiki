<?php
/*
  ◆鉄鼠 (decieve_mad)
  ○仕様
  ・処刑投票：遺言偽装
*/
RoleLoader::LoadFile('critical_mad');
class Role_decieve_mad extends Role_critical_mad {
  public function VoteKillAction() {
    foreach ($this->GetStack(fill: true) as $uname => $target_uname) {
      if ($this->IsVoteKill($target_uname)) {
	$user = DB::$USER->ByRealUname($uname);
	$user->StoreLastWords(DB::$USER->GetHandleName($target_uname, true)); //憑依追跡
	$user->Update('last_words', null);
      }
    }
  }
}

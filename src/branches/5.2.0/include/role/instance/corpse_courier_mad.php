<?php
/*
  ◆火車 (corpse_courier_mad)
  ○仕様
  ・処刑投票：霊能結果隠蔽 (処刑者投票限定)
*/
RoleLoader::LoadFile('critical_mad');
class Role_corpse_courier_mad extends Role_critical_mad {
  public function VoteKillAction() {
    foreach ($this->GetStack(fill: true) as $uname => $target_uname) {
      if ($this->IsVoteKill($target_uname)) {
	DB::$USER->ByRealUname($target_uname)->stolen_flag = true;
	return;
      }
    }
  }
}

<?php
/*
  ◆イタコ (evoke_scanner)
  ○仕様
  ・霊界非公開：投票前 / 口寄せ存在
  ・追加役職：口寄せ
*/
RoleLoader::LoadFile('mind_scanner');
class Role_evoke_scanner extends Role_mind_scanner {
  //霊界非公開 (生存 + 投票前 / 口寄せ対象者あり)
  public function IsCloseCast() {
    $main_list = [];
    $sub_list  = [];
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if ($user->IsLive()) {
	if (DateBorder::One()) {
	  return true;
	} else {
	  $main_list[] = $user->id;
	}
      }
    }

    if (count($main_list) < 1) {
      return false;
    }

    //非公開判定役職所持者の情報収集
    $sub_role = $this->GetMindRole();
    foreach (DB::$USER->GetRoleUser($sub_role) as $user) {
      ArrayFilter::AddMerge($sub_list, $user->GetPartner($sub_role));
    }

    return count(array_intersect($main_list, $sub_list)) > 0;
  }

  protected function IsAddVote() {
    return DB::$ROOM->IsCloseCast();
  }

  protected function GetMindRole() {
    return 'mind_evoke';
  }

  protected function GetDisabledAddVoteNightMessage() {
    return VoteRoleMessage::OPEN_CAST;
  }
}

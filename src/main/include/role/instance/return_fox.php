<?php
/*
  ◆玉藻前 (return_fox)
  ○仕様
  ・霊界非公開：能力有効
  ・占いカウンター：殺生石
*/
RoleLoader::LoadFile('fox');
class Role_return_fox extends Role_fox {
  //霊界非公開 (未発動 + 生存 / 未発動 + 死亡 + 殺生石所持者あり)
  public function IsCloseCast() {
    $main_list = [];
    $sub_list  = [];
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if (RoleUser::IsActiveReviveReturn($user)) {
	if ($user->IsLive()) {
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
    $sub_role = $this->GetReturnRole();
    foreach (DB::$USER->GetRoleUser($sub_role) as $user) {
      ArrayFilter::AddMerge($sub_list, $user->GetPartner($sub_role));
    }

    return count(array_intersect($main_list, $sub_list)) > 0;
  }

  //生還判定役職取得
  private function GetReturnRole() {
    return 'stone_return';
  }

  //占いカウンター
  public function MageReaction(User $user) {
    if (DB::$ROOM->IsOpenCast()) {
      return;
    }

    if ($user->IsActive() && false === RoleUser::IsContainLovers($user)) {
      $this->GetActor()->AddRole($user->GetID($this->GetReturnRole()));
    }
  }
}

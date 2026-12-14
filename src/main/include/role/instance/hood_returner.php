<?php
/*
  ◆赤ずきん (hood_returner)
  ○仕様
  ・霊界非公開：能力有効
  ・人狼襲撃：頭巾
*/
RoleLoader::LoadFile('returner');
class Role_hood_returner extends RoleAbility_returner {
  //霊界非公開 (未発動 + 生存 / 未発動 + 死亡 + 頭巾所持者あり)
  public function IsCloseCast() {
    $main_list = [];
    $sub_list  = [];
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if ($user->IsActive() && false === $user->IsRole('jammer_ressurect')) {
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

  public function WolfEatCounter(User $user) {
    if (DB::$ROOM->IsOpenCast()) {
      return;
    }

    $actor = $this->GetActor();
    if ($actor->IsActive() && false === RoleUser::IsContainLovers($actor)) {
      $user->AddRole($this->GetActor()->GetID($this->GetReturnRole()));
    }
  }

  //生還判定役職取得
  private function GetReturnRole() {
    return 'hood_return';
  }
}

<?php
/*
  ◆真祖 (return_vampire)
  ○仕様
  ・霊界非公開：生存 / 感染者存在
  ・生還対象者：本人 (20 * 自分の生存している感染者の人数 %)
  ・生還対象無効：真祖以外
  ・生還追加処理：なし
*/
RoleLoader::LoadFile('vampire');
class Role_return_vampire extends Role_vampire {
  //霊界非公開 (生存 / 感染者存在)
  public function IsCloseCast() {
    $main_list = [];
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if ($user->IsLive()) {
	return true;
      } else {
	$main_list[] = $user->id;
      }
    }

    if (count($main_list) < 1) {
      return false;
    }

    //非公開判定役職所持者の情報収集
    /*
      自分の感染者が全員死亡している場合は蘇生不可となるが、
      感染者が蘇生する可能性があり、追跡コストが高いので
      ここでは詳細は考慮しない
    */
    $sub_list = $this->GetCloseCastSubRole($this->GetPartnerRole());
    return count(array_intersect($main_list, $sub_list)) > 0;
  }

  //生還処理
  public function ReviveReturn(User $user) {
    //3日目以降に有効 + 身代わり君は対象外
    if (DateBorder::PreThree() || $user->IsDummyBoy()) {
      return;
    }

    //生還無効判定
    if (RoleUser::DisableReviveReturn($user)) {
      return;
    }

    $rate = $this->GetReviveReturnRate($user->id);
    //Text::p($rate, "◆Revive Rate[$this->role]");
    if (Lottery::Percent($rate)) {
      $user->Revive();
    }
  }

  //蘇生確率取得 (生還判定用)
  private function GetReviveReturnRate(int $id) {
    $count = $this->GetReviveReturnInfectedCount($id);
    if ($count == 0) { //感染者を持たない場合は蘇生不可
      return 0;
    } elseif (DB::$ROOM->IsEvent('full_revive')) { //天候補正
      return 100;
    } else {
      return min(100, 20 * $count);
    }
  }

  //自分の生存している感染者人数取得 (生還判定用)
  private function GetReviveReturnInfectedCount(int $id) {
    $role  = $this->GetPartnerRole();
    $count = 0;
    foreach (DB::$USER->GetRoleUser($role) as $user) {
      if ($user->IsLive(true) && $user->IsPartner($role, $id)) {
	$count++;
      }
    }
    return $count;
  }
}

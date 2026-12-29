<?php
/*
  ◆帰還者 (returner)
  ○仕様
  ・霊界非公開：能力有効
  ・処刑投票：帰還
  ・生還：能力有効
*/
//-- 帰還者の基礎クラス --//
abstract class RoleAbility_returner extends Role {
  public function IsCloseCast() {
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if (RoleUser::IsActiveReviveReturn($user)) {
	return true;
      }
    }
    return false;
  }

  //生還処理
  public function ReviveReturn(User $user) {
    //4日目以降に有効 + 身代わり君は対象外
    if (DateBorder::PreFour() || $user->IsDummyBoy()) {
      return;
    }

    //生還無効判定 > 生還処理
    if (RoleUser::DisableReviveReturn($user)) {
      //この時点で無効判定を受けて、能力有効だった場合は能力消失処理を行う
      if ($user->IsActive()) {
	$user->LostAbility();
      }
    } else {
      $user->Revive();
      $user->LostAbility();
    }
  }
}

//-- 帰還者の基礎クラス(仮死型) --//
abstract class RoleAbility_suspend_returner extends RoleAbility_returner {
  //霊界非公開 (未発動 + 生存 / 未発動 + 死亡 + 仮死所持)
  public function IsCloseCast() {
    $sub_role = $this->GetReturnRole();
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if (RoleUser::IsActiveReviveReturn($user)) {
	if ($user->IsLive() || $user->IsRole($sub_role)) {
	  return true;
	}
      }
    }
    return false;
  }

  //帰還者 (仮死型) の死亡カウンター
  final protected function SuspendReturnerCounter(User $user) {
    if (DB::$ROOM->IsOpenCast()) {
      return;
    }

    if ($user->IsActive() && false === RoleUser::IsContainLovers($user)) {
      $user->AddRole($this->GetReturnRole());
    }
  }

  //生還判定役職取得
  final protected function GetReturnRole() {
    return 'suspend_return';
  }
}

//-- 帰還者 --//
class Role_returner extends RoleAbility_returner {
  public function VoteKillAction() {
    //2日目限定
    if (DB::$ROOM->IsOpenCast() || false === DateBorder::Two()) {
      return;
    }

    //身代わり君 (無効) > 恋人 (能力喪失) > 生存 (帰還)
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy() || false === $user->IsActive()) {
	continue;
      }

      if (RoleUser::IsContainLovers($user)) {
	$user->LostAbility();
      } elseif ($user->IsLive(true)) {
	DB::$USER->Kill($user->id, DeadReason::TENGU_KILLED);
      }
    }
  }
}

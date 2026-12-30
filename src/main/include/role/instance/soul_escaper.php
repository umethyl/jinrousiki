<?php
/*
  ◆怪盗 (soul_escaper)
  ○仕様
  ・能力結果：潜入
  ・処刑投票：予告状
  ・逃亡失敗：共有者系・人狼系
  ・逃亡処理：役職取得
*/
RoleLoader::LoadFile('escaper');
class Role_soul_escaper extends Role_escaper {
  public $result = RoleAbility::ESCAPER;

  protected function IgnoreResult() {
    return DateBorder::PreThree();
  }

  protected function GetStackVoteKillType() {
    return RoleStackVoteKill::INIT;
  }

  public function VoteKillAction() {
    foreach ($this->GetStack(fill: true) as $uname => $target_uname) {
      if ($this->IsVoteKill($uname) || $this->IsVoteKill($target_uname)) {
	continue;
      }

      $user = DB::$USER->ByRealUname($uname);
      if ($user->IsDead(true)) {
	continue;
      }

      $target = DB::$USER->ByRealUname($target_uname);
      if ($target->IsDead(true)) {
	continue;
      }

      //システムメッセージは憑依を追跡する
      $target->AddRole($this->GetEscapeActionAddRole($user));
      DB::$ROOM->StoreDead(DB::$USER->GetHandleName($target_uname, true), DeadReason::CALLING_CARD);
    }
  }

  protected function EscapeFailed(User $user) {
    return $user->IsMainGroup(CampGroup::COMMON, CampGroup::WOLF);
  }

  protected function EscapeAction(User $user) {
    //予告状所持判定 (構造は [id-date] で同一IDの場合は最後に登録された date が入る)
    $sub_role = $this->GetEscapeActionRole();
    if (false === $user->IsRole($sub_role)) {
      return;
    }

    $list = $user->GetPartner($sub_role);
    if (count($list) < 1) {
      return;
    }

    //予告状送付者判定
    $actor = $this->GetActor();
    if (false === ArrayFilter::IsKey($list, $actor->id)) {
      return;
    }

    //当日送付判定
    if (false === DateBorder::On($list[$actor->id])) {
      return;
    }

    DB::$ROOM->StoreAbility($this->result, $user->main_role, $user->GetName(), $this->GetID());
  }

  //処刑投票追加役職取得
  private function GetEscapeActionAddRole(User $user) {
    //同日に複数から登録される可能性があるため、[id-date] の構造を取る
    return sprintf('%s[%d-%d]', $this->GetEscapeActionRole(), $user->id, DB::$ROOM->date);
  }

  //逃亡処理役職取得
  private function GetEscapeActionRole() {
    return 'calling_card';
  }
}

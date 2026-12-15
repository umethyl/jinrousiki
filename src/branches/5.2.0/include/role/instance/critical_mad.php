<?php
/*
  ◆釣瓶落とし (critical_mad)
  ○仕様
  ・処刑投票：痛恨
*/
class Role_critical_mad extends Role {
  protected function GetStackVoteKillType() {
    return RoleStackVoteKill::INIT;
  }

  public function VoteKillAction() {
    foreach ($this->GetStack(fill: true) as $uname => $target_uname) {
      if ($this->IsVoteKill($uname)) {
	continue;
      }

      if ($this->CallParent('IgnoreVoteKillActionActor', $uname)) {
	continue;
      }

      $user = DB::$USER->ByRealUname($target_uname);
      if ($user->IsDead(true) || $this->IgnoreVoteKillAction($user)) {
	continue;
      }

      if ($this->CallParent('IsVoteKillActionTarget', $user)) {
	$this->CallParent('SetVoteKillAction', $user);
      }
    }
  }

  //処刑投票能力実行者スキップ判定
  protected function IgnoreVoteKillActionActor($uname) {
    return false;
  }

  //処刑投票能力スキップ判定
  final protected function IgnoreVoteKillAction(User $user) {
    if ($this->CallParent('EnableIgnoreVoteKillActionAvoid')) {
      if (true === RoleUser::Avoid($user)) {
	return true;
      }
    }

    if ($this->CallParent('EnableIgnoreVoteKillActionAvoidLovers')) {
      if (true === RoleUser::AvoidLovers($user, true)) {
	return true;
      }
    }

    return false;
  }

  //処刑投票能力スキップ回避有効判定
  protected function EnableIgnoreVoteKillActionAvoid() {
    return true;
  }

  //処刑投票能力スキップ恋人回避有効判定
  protected function EnableIgnoreVoteKillActionAvoidLovers() {
    return false;
  }

  //処刑投票能力対象者判定
  protected function IsVoteKillActionTarget(User $user) {
    return true;
  }

  //処刑投票能力
  protected function SetVoteKillAction(User $user) {
    $user->AddRole($this->CallParent('GetVoteKillActionRole'));
  }

  //処刑投票能力追加役職
  protected function GetVoteKillActionRole() {
    return 'critical_luck';
  }
}

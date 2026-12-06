<?php
/*
  ◆仙狐 (revive_fox)
  ○仕様
  ・能力結果：蘇生追加 (天啓封印あり)
  ・霊界非公開：生存 + 能力有効
  ・蘇生率：100% / 誤爆有り
  ・蘇生後：能力喪失
*/
RoleLoader::LoadFile('fox');
class Role_revive_fox extends Role_fox {
  public $mix_in = ['vote' => 'poison_cat'];

  protected function IsReviveVote() {
    return $this->IsActorActive();
  }

  protected function OutputAddResult() {
    if (DateBorder::PreThree()) {
      return;
    }
    RoleHTML::OutputResult(RoleAbility::REVIVE);
  }

  public function IsCloseCast() {
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      if ($user->IsDummyBoy()) {
	continue;
      }

      if ($user->IsLive() && $user->IsActive()) {
	return true;
      }
    }
    return false;
  }

  protected function GetDisabledReviveVoteNightMessage() {
    return VoteRoleMessage::LOST_ABILITY;
  }

  protected function GetReviveRate() {
    return 100;
  }

  protected function ReviveAction() {
    $this->GetActor()->LostAbility();
  }
}

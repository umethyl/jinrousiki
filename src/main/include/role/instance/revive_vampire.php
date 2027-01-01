<?php
/*
  ◆毘陀羅 (revive_vampire)
  ○仕様
  ・能力結果：蘇生追加 (天啓封印あり)
  ・霊界非公開：生存
  ・吸血：死者も選択可能 + 確率で蘇生
  ・吸血無効生存状態：なし
  ・吸血死：対象生存
  ・蘇生率：25% / 誤爆なし
*/
RoleLoader::LoadFile('vampire');
class Role_revive_vampire extends Role_vampire {
  public $mix_in = ['poison_cat'];

  protected function OutputAddResult() {
    if (DateBorder::PreThree()) {
      return;
    }
    RoleHTML::OutputResult(RoleAbility::REVIVE);
  }

  public function IsCloseCast() {
    return $this->IsCloseCastLive();
  }

  protected function FixLiveVoteNightIconPath() {
    return true;
  }

  protected function IsVoteNightCheckboxLive($live) {
    return true;
  }

  protected function DisableVoteNightCheckboxDummyBoy() {
    return true;
  }

  protected function DisableSetInfectLive(User $user) {
    return false;
  }

  protected function EnableInfectKill(User $user) {
    return $user->IsLive(true);
  }

  protected function InfectAction(User $user) {
    //蘇生可能判定
    if (DB::$ROOM->IsOpenCast() || DB::$ROOM->IsEvent('no_revive')) {
      return;
    }

    //生存判定(憑依追跡)
    if (DB::$USER->IsVirtualLive($user->id)) {
      return;
    }

    //蘇生能力者の投票データに登録
    /*
      猩々が両方を検出して二重登録を行うが、投票先が同一なので、結果表示上は一つとなる
      仮に、表示が重複となっても猩々側の解像度アップと認定して挙動の調整は行わない
    */
    $vote_data = RoleManager::GetVoteData();
    $vote_data[VoteAction::REVIVE][$this->GetID()] = $user->id;
    RoleManager::SetVoteData($vote_data);
  }

  protected function GetReviveRate() {
    return 25;
  }

  protected function GetMissfireRate($revive) {
    return 0;
  }
}

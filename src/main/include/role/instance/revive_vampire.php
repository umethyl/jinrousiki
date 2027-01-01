<?php
/*
  ◆毘陀羅 (revive_vampire)
  ○仕様
  ・霊界非公開：生存
  ・吸血：死者も選択可能 + 確率で蘇生
  ・吸血無効生存状態：なし
  ・吸血死：対象生存
  ・蘇生率：25% / 誤爆なし
  ・蘇生制限：憑依能力者・憑依
*/
RoleLoader::LoadFile('vampire');
class Role_revive_vampire extends Role_vampire {
  public $mix_in = ['poison_cat'];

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

    //生存判定
    if ($this->EnableInfectKill($user)) {
      return;
    }

    //蘇生リスト登録判定 (誤爆なしなので、成立した場合は同一ユーザーになる)
    if (null === $this->GetReviveTarget($user)) {
      DB::$ROOM->StoreDead(DB::$USER->GetHandleName($user->uname), DeadReason::REVIVE_FAILED);
    } else {
      //この段階では蘇生妨害の情報が取れないので蘇生時に判定する
      $this->AddStack($user->id, RoleVoteSuccess::VAMPIRE_REVIVE, $this->GetID());
    }
  }

  protected function GetReviveRate() {
    return 25;
  }

  protected function GetMissfireRate($revive) {
    return 0;
  }

  protected function IgnoreReviveTarget(User $user) {
    //憑依関連を除外する
    if (RoleUser::IsPossessedTarget($user) || RoleUser::IsPossessedTarget($user)) {
      return true;
    }
    return false === $user->IsSame(DB::$USER->ByReal($user->id));
  }

  //蘇生
  final public function ReviveVampire() {
    $name = RoleVoteSuccess::VAMPIRE_REVIVE;
    foreach (RoleManager::Stack()->Get($name) as $id => $target_id) {
      $this->FilterGrave(DB::$USER->ByID($id), $target_id);
      DB::$USER->ByID($target_id)->Revive();
    }
  }
}

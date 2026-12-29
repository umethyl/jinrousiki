<?php
/*
  ◆龍神 (involve_common)
  ○仕様
  ・処刑：神隠し
  ・身代わり君人狼襲撃：神隠し
  ・人狼襲撃：神隠し
*/
RoleLoader::LoadFile('common');
class Role_involve_common extends Role_common {
  public function VoteKillCounter(array $list) {
    $stack     = [];
    $aspirator = [];
    foreach ($list as $uname) {
      $user = DB::$USER->ByRealUname($uname);
      if (RoleUser::Avoid($user)) { //対象外判定
	continue;
      }

      if ($user->IsRole(RoleFilterData::$aspirate_involve)) { //誘引判定
	$aspirator[] = $user->id;
      } else {
	$stack[]     = $user->id;
      }
    }

    if (count($aspirator) > 0) {
      $target_list = $aspirator;
      if (count($target_list) == 1 && count($stack) > 0) { //不足分を足す
	$target_list[] = Lottery::Get($stack);
      }
    } else {
      $target_list = $stack;
    }

    $this->InvolveCommonTenguKill($target_list, 2);
  }

  public function WolfEatDummyBoyCounter() {
    $this->InvolveCommonWolfEatTenguKill();
  }

  public function WolfEatCounter(User $user) {
    $this->InvolveCommonWolfEatTenguKill();
  }

  //龍神人狼襲撃カウンター処理
  private function InvolveCommonWolfEatTenguKill() {
    $stack     = [];
    $aspirator = [];
    foreach (DB::$USER->Get() as $user) {
      if ($user->IsDead(true)) {
	continue;
      }

      if ($user->IsRole('lovers') || RoleUser::Avoid($user)) { //対象外判定
	continue;
      }

      if ($user->IsRole(RoleFilterData::$aspirate_involve)) { //誘引判定
	$aspirator[] = $user->id;
      } else {
	$stack[]     = $user->id;
      }
    }
    $target_list = count($aspirator) > 0 ? $aspirator : $stack;

    $this->InvolveCommonTenguKill($target_list, 1);
  }

  //龍神巻き添え神隠し処理
  private function InvolveCommonTenguKill(array $list, int $count) {
    $loop_count = min(count($list), $count);

    $stack = Lottery::GetList($list);
    for ($i = 0; $i < $loop_count; $i++) {
      $id = $stack[$i];
      DB::$USER->Kill($id, DeadReason::TENGU_KILLED);
      RoleUser::TenguKillCounter(DB::$USER->ByID($id));
    }
  }
}

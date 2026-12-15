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
    $stack = [];
    foreach ($list as $uname) {
      $user = DB::$USER->ByRealUname($uname);
      if (false === RoleUser::Avoid($user)) {
	$stack[] = $user->id;
      }
    }
    $this->InvolveCommonTenguKill($stack, 2);
  }

  public function WolfEatDummyBoyCounter() {
    $this->InvolveCommonWolfEatTenguKill();
  }

  public function WolfEatCounter(User $user) {
    $this->InvolveCommonWolfEatTenguKill();
  }

  //龍神人狼襲撃カウンター処理
  private function InvolveCommonWolfEatTenguKill() {
    $stack = [];
    foreach (DB::$USER->Get() as $user) {
      if ($user->IsDead(true)) {
	continue;
      }

      if ($user->IsRole('lovers') || RoleUser::Avoid($user)) { //対象外判定
	continue;
      }
      $stack[] = $user->id;
    }
    $this->InvolveCommonTenguKill($stack, 1);
  }

  //龍神巻き添え神隠し処理
  private function InvolveCommonTenguKill(array $list, int $count) {
    $loop_count = min(count($list), $count);

    $stack = Lottery::GetList($list);
    for ($i = 0; $i < $loop_count; $i++) {
      DB::$USER->Kill($stack[$i], DeadReason::TENGU_KILLED);
    }
  }
}

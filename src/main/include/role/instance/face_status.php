<?php
/*
  ◆変装 (face_status)
  ○仕様
  ・役職表示：適合日のみ
  ・悪戯：アイコン差し替え
*/
class Role_face_status extends Role {
  protected function IgnoreAbility() {
    return false === $this->IsDoom();
  }

  public function BadStatus() {
    foreach (DB::$USER->GetRoleUser($this->role) as $user) {
      //悪戯対象者から該当日を抽出
      /*
	ログに反映させるにはこの関数を呼ぶ前に player の同期が必要
	正逆の違いで同期が必要なタイミングが異なるので、
	正確に追跡するのは難易度が非常に高い
       */
      $list = [];
      foreach ($user->GetPartner($this->role, true) as $id => $date) {
	if (DateBorder::On($date)) {
	  $list[] = $id;
	}
      }

      //差し替え対象者を選出して差し替え (重なっている場合はランダムで1つ)
      if (count($list) > 0) {
	$target = DB::$USER->ByID(Lottery::Get($list));
	$user->color         = $target->color;
	$user->icon_filename = $target->icon_filename;
      }
    }
  }
}

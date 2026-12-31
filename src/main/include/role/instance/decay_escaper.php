<?php
/*
  ◆脱走者 (decay_escaper)
  ○仕様
  ・逃亡失敗：確率 (10 + (5 * 経過日数)%)
*/
RoleLoader::LoadFile('escaper');
class Role_decay_escaper extends Role_escaper {
  protected function EscapeFailed(User $user) {
    $rate = min(100, 10 + (DB::$ROOM->date - 2) * 5);
    return Lottery::Percent($rate);
  }
}

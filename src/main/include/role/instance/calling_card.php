<?php
/*
  ◆予告状 (calling_card)
  ○仕様
  ・表示：発動日
*/
class Role_calling_card extends Role {
  protected function IgnoreAbility() {
    //複数から送られている場合でも表示は1つ (構造は [id-date])
    $list = $this->GetActor()->GetPartner($this->role);
    return false === ArrayFilter::IsInclude($list, DB::$ROOM->date);
  }
}

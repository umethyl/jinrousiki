<?php
/*
  ◆予告状 (calling_card)
  ○仕様
  ・表示：発動日
*/
class Role_calling_card extends Role {
  protected function IgnoreAbility() {
    //複数から送られている場合でも表示は1つ (構造は [id-date])
    return ArrayFilter::IsInclude($this->GetActor()->GetPartner($this->role), DB::$ROOM->date);
  }
}

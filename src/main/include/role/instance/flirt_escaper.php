<?php
/*
  ◆遊び人 (flirt_escaper)
  ○仕様
  ・逃亡失敗：恋人・恋人陣営(メイン役職)
*/
RoleLoader::LoadFile('escaper');
class Role_flirt_escaper extends Role_escaper {
  protected function EscapeFailed(User $user) {
    return RoleUser::IsContainLovers($user) ||
      $user->IsMainGroup(CampGroup::CUPID, CampGroup::ANGEL);
  }
}

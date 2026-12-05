<?php
/*
  ◆玉藻前 (return_fox)
  ○仕様
  ・占いカウンター：殺生石
*/
RoleLoader::LoadFile('fox');
class Role_return_fox extends Role_fox {
  //占いカウンター
  public function MageReaction(User $user) {
    if ($user->IsActive() && false === RoleUser::IsContainLovers($user)) {
      $this->GetActor()->AddRole($user->GetID('stone_return'));
    }
  }
}

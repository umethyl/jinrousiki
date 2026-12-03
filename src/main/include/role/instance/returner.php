<?php
/*
  ◆赤ずきん (returner)
  ○仕様
  ・人狼襲撃：頭巾
*/
class Role_returner extends Role {
  public function WolfEatCounter(User $user) {
    $actor = $this->GetActor();
    if ($actor->IsActive() && false === RoleUser::IsContainLovers($actor)) {
      $user->AddRole($this->GetActor()->GetID('hood_return'));
    }
  }
}

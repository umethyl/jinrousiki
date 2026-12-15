<?php
/*
  ◆風鬼 (east_ogre)
  ○仕様
  ・勝利条件：生存 + 自分と同列の右側にいる人の全滅 + 村人陣営勝利
  ・人攫い成功率低下：1/2
  ・人狼襲撃無効確率：40%
  ・暗殺反射確率：40%
*/
RoleLoader::LoadFile('west_ogre');
class Role_east_ogre extends RoleAbility_direction_ogre {
  protected function GetDirectionOgreWinTarget() {
    return Position::GetEast($this->GetID());
  }
}

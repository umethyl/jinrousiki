<?php
/*
  ◆夜叉 (yaksa)
  ○仕様
  ・勝利：生存 + 人狼系全滅
  ・人狼襲撃無効確率：20%
  ・暗殺反射確率：20%
  ・人攫い無効：人狼系以外
*/
RoleLoader::LoadFile('ogre');
//-- 夜叉の基礎クラス --//
abstract class RoleAbility_yaksa extends RoleAbility_ogre {
  protected function GetOgreResistWolfEatRate() {
    return 20;
  }

  public function GetReflectAssassinRate() {
    return 20;
  }

  protected function IgnoreSetOgreAssassin(User $user) {
    return false === $this->RequireOgreWinDead($user);
  }

  protected function IgnoreOgreLoseSurvive() {
    return false;
  }
}

class Role_yaksa extends RoleAbility_yaksa {
  protected function IsOgreLoseCamp($winner) {
    return $winner == WinCamp::WOLF;
  }

  protected function RequireOgreWinDead(User $user) {
    return $user->IsMainGroup(CampGroup::WOLF);
  }
}

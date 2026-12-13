<?php
/*
  ◆金鬼 (west_ogre)
  ○仕様
  ・勝利：生存 + 自分と同列の左側にいる人の全滅 + 村人陣営の勝利
  ・人攫い成功率低下：1/2
  ・人狼襲撃無効確率：40%
  ・暗殺反射確率：40%
*/
RoleLoader::LoadFile('ogre');
//-- 方角鬼の基礎クラス --//
abstract class RoleAbility_direction_ogre extends RoleAbility_ogre {
  protected function GetOgreResistWolfEatRate() {
    return 40;
  }

  public function GetReflectAssassinRate() {
    return 40;
  }

  protected function GetOgreReduceDenominator() {
    return 2;
  }

  protected function IsOgreLoseCamp($winner) {
    return $winner != WinCamp::HUMAN;
  }

  protected function OgreWin() {
    foreach ($this->GetDirectionOgreWinTarget() as $id) {
      if (DB::$USER->ById($id)->IsLive()) {
	return false;
      }
    }
    return true;
  }

  //方角鬼の殲滅対象者取得
  abstract protected function GetDirectionOgreWinTarget();
}

class Role_west_ogre extends RoleAbility_direction_ogre {
  protected function GetDirectionOgreWinTarget() {
    return Position::GetWest($this->GetID());
  }
}

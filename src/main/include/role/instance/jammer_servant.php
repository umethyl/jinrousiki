<?php
/*
  ◆参謀 (jammer_servant)
  ○仕様
  ・主支援役職：従者支援
  ・主裏切り：従者支援変化 / 霊能(雲外鏡相当)
  ・従者支援(霊能妨害)：支援：有効 / 裏切り：無効
  ・従者支援(占い妨害)：支援：有効 / 裏切り：無効
*/
RoleLoader::LoadFile('servant');
class Role_jammer_servant extends RoleAbility_servant {
  public $result = RoleAbility::SERVE_NECROMANCER;

  protected function GetServantTargetRole() {
    return $this->GetActor()->GetID('serve_support');
  }

  protected function ServantEndAction(User $user) {
    //投票実行時点で死亡してる場合のみ霊能結果を獲得する
    if ($user->IsDead()) {
      DB::$ROOM->StoreAbility($this->result, $user->main_role, $user->GetName(), $this->GetID());
    }
  }

  protected function JammerNecromancer() {
    return $this->EnableServe();
  }

  protected function JammerMage() {
    return $this->EnableServe();
  }
}

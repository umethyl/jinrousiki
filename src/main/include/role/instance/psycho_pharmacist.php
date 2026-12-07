<?php
/*
  ◆庭渡神 (psycho_pharmacist)
  ○仕様
  ・ショック死抑制
  ・薬師鑑定能力：心理鑑定
*/
RoleLoader::LoadFile('pharmacist');
class Role_psycho_pharmacist extends Role_pharmacist {
  public $mix_in = ['psycho_mage'];

  protected function DistinguishPharmacist(User $user) {
    if ($this->IsLiar($user) || $user->IsMainGroup(CampGroup::CHILD_FOX)) {
      return 'psycho_malice';
    } else {
      return 'psycho_normal';
    }
  }
}

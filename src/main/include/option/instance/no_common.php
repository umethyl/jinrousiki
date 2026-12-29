<?php
/*
  ◆共有者無し (no_common)
  ○仕様
  ・配役：共有者2 → 村人2
  ・配役発動：人数以下
*/
class Option_no_common extends OptionCheckbox {
  public function GetCaption() {
    return '共有者なし';
  }

  public function GetExplain() {
    return '共有者が出現しません [共有者2→村人2]';
  }

  public function CastEnableByOver() {
    return false;
  }

  public function FilterCastAddRole(array &$list, $count) {
    //一対一交換なので二回呼ぶ
    if ($count <= CastConfig::${$this->name}) {
      OptionManager::CastRoleReplace($list, 'common', 'human');
      OptionManager::CastRoleReplace($list, 'common', 'human');
    }
  }
}

<?php
/*
  ◆狼少年村 (liar)
  ○仕様
  ・配役：狼少年 / 全員 (ランダム)
*/
class Option_liar extends OptionCheckbox {
  public function GetCaption() {
    return '狼少年村';
  }

  public function GetExplain() {
    return '全員にランダムで「狼少年」がつきます';
  }

  protected function IgnoreCastUserSubRoleAll($id) {
    return false === Lottery::Percent(70);
  }
}

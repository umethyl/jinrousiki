<?php
/*
  ◆大声村 (strong_voice)
  ○仕様
  ・配役：全員に大声
*/
class Option_strong_voice extends OptionCheckbox {
  public function GetCaption() {
    return '大声村';
  }

  public function GetExplain() {
    return '全員に「大声」がつきます';
  }
}

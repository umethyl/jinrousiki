<?php
/*
  ◆新世代出現モード (generation_boost)
*/
OptionLoader::LoadFile('topping');
class Option_generation_boost extends Option_topping {
  use OptionChaosBoost;

  public function GetCaption() {
    return '新世代出現モード';
  }

  public function GetExplain() {
    return '直近バージョンの出現率に補正がかかります';
  }
}

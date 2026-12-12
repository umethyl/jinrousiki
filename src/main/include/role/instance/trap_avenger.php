<?php
/*
  ◆猪笹王 (trap_avenger)
  ○仕様
  ・能力結果：発動発現
  ・罠：罠死 (自動自己設置型)
*/
RoleLoader::LoadFile('avenger');
class Role_trap_avenger extends Role_avenger {
  public $mix_in = ['trap_wolf'];

  protected function IgnoreResult() {
    return DateBorder::PreThree();
  }

  protected function OutputAddResult() {
    RoleHTML::OutputAbilityResult('ability_trap_wolf', null);
  }
}

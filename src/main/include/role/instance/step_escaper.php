<?php
/*
  ◆小豆洗い (step_escaper)
  ○仕様
  ・逃亡失敗：占い師系・魔法使い系系
*/
RoleLoader::LoadFile('escaper');
class Role_step_escaper extends Role_escaper {
  public $mix_in = ['step_mage'];
  public $action = VoteAction::STEP_ESCAPE;
  public $submit = VoteAction::ESCAPE;

  protected function IsVoteNightCheckboxLive($live) {
    return true;
  }

  protected function GetVoteNightCheckboxType() {
    return OptionFormType::CHECKBOX;
  }

  protected function ValidateVoteNightTargetList(array $list) {
    return $this->ValidateStepVoteNightTargetList($list);
  }

  protected function EscapeFailed(User $user) {
    return $user->IsMainGroup(CampGroup::MAGE, CampGroup::WIZARD);
  }
}

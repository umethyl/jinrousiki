<?php
/*
  ◆従者支援 (serve_support)
  ○仕様
  ・役職表示：無し
  ・投票数：従者側に移譲
  ・得票数：従者側に移譲
  ・処刑：従者側に移譲
  ・占い妨害：従者側に移譲
*/
class Role_serve_support extends RoleAbility_serve_support {
  public $mix_in = ['authority', 'upper_luck'];

  protected function GetVoteDoCount() {
    return $this->FilterVoteCount(__FUNCTION__);
  }

  protected function GetVotePollCount() {
    return $this->FilterVoteCount(__FUNCTION__);
  }

  //投票数/得票数支援
  final protected function FilterVoteCount(string $method) {
    $list = $this->GetActor()->GetPartner($this->role);
    if (null === $list) {
      return 0;
    }

    $count = 0;
    foreach ($list as $id) {
      $count += $this->CallServant($id, $method);
    }
    return $count;
  }

  public function VoteKillCounter(array $list) {
    $list = $this->GetActor()->GetPartner($this->role);
    if (null === $list) {
      return;
    }

    $actor  = $this->GetActor();
    $method = 'JammerNecromancer';
    foreach ($list as $id) {
      if (true === $this->CallServant($id, $method)) {
	$actor->stolen_flag = true;
	return;
      }
    }
  }

  //占い妨害判定
  final public function JammerMage() {
    $list = $this->GetActor()->GetPartner($this->role);
    if (null === $list) {
      return false;
    }

    foreach ($list as $id) {
      if (true === $this->CallServant($id, __FUNCTION__)) {
	return true;
      }
    }
    return false;
  }
}

//-- 従者支援の基礎クラス --//
class RoleAbility_serve_support extends Role {
  protected function IgnoreImage() {
    return true;
  }

  //従者側関数呼び出し
  final protected function CallServant(int $id, string $method) {
    return RoleLoader::LoadMain(DB::$USER->ByID($id))->CallParent($method);
  }
}

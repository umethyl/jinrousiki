<?php
/*
  ◆従者支援 (serve_support)
  ○仕様
  ・役職表示：無し
  ・処刑投票情報収集タイプ：従者側に移譲
  ・処刑投票能力実行者スキップ判定：能力喪失時にスキップ
  ・投票数：従者側に移譲
  ・得票数：従者側に移譲
  ・処刑：従者側に移譲
  ・占い妨害：従者側に移譲
*/
//-- 従者支援の基礎クラス --//
abstract class RoleAbility_serve_support extends Role {
  protected function IgnoreImage() {
    return true;
  }

  //従者側関数呼び出し
  final protected function CallServant(int $id, string $method) {
    return RoleLoader::LoadMain(DB::$USER->ByID($id))->CallParent($method);
  }
}

//-- 従者支援 --//
class Role_serve_support extends RoleAbility_serve_support {
  public $mix_in = ['authority', 'upper_luck', 'miasma_mad'];

  protected function GetStackVoteKillType() {
    $list = $this->GetActor()->GetPartner($this->role);
    if (null === $list) {
      return null;
    }

    //情報収集タイプが混在する状況になった場合は
    //RoleVote::VoteKillSub() の $filter からループ判定関数を設置して対応すること
    $actor  = $this->GetActor();
    $method = __FUNCTION__;
    foreach ($list as $id) {
      $type = $this->CallServant($id, $method);
      if (null !== $type) {
	RoleLoader::SetActor($actor);
	return $type;
      }
    }

    RoleLoader::SetActor($actor);
    return null;
  }

  protected function IgnoreVoteKillActionActor($uname) {
    $list = DB::$USER->ByUname($uname)->GetPartner($this->role);
    if (null === $list) {
      return true;
    }

    //ここに来ている時点で配列には従者系しかいないはずなので
    //役職を参照せずに生存・能力喪失判定を行う
    foreach ($list as $id) {
      $user = DB::$USER->ByID($id);
      if (true === $user->IsLive() && true === $user->IsActive()) {
	return false;
      }
    }

    return true;
  }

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

<?php
/*
  ◆従者護衛 (serve_protect)
  ○仕様
  ・人狼襲撃耐性：従者側に移譲
  ・暗殺襲撃耐性：従者側に移譲
*/
RoleLoader::LoadFile('serve_support');
class Role_serve_protect extends RoleAbility_serve_support {
  public function ResistWolfEat() {
    //従者登録判定
    $list = $this->GetActor()->GetPartner($this->role);
    if (null === $list) {
      return false;
    }

    //護衛成功判定
    /*
      成功者に対する通知/リアクションは存在しないので
      誰か一人でも成功した時点で判定終了
    */
    foreach ($list as $id) {
      if ($this->CallServant($id, __FUNCTION__)) {
	return true;
      }
    }
    return false;
  }

  //暗殺襲撃耐性判定 (通知がある能力者の後に判定する)
  public function GuardAssassin($id) {
    //役職所持判定
    $user = DB::$USER->ByID($id);
    if (false === $user->IsRole($this->role)) {
      return false;
    }

    //従者登録判定
    $list = $user->GetPartner($this->role);
    if (null === $list) {
      return false;
    }

    //暗殺護衛成功判定
    /*
      成功者に対する通知/リアクションは存在しないので
      誰か一人でも成功した時点で判定終了
    */
    $method = 'ServantGuardAssassin';
    foreach ($list as $id) {
      if ($this->CallServant($id, $method)) {
	return true;
      }
    }
    return false;
  }
}

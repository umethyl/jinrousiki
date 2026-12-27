<?php
/*
  ◆従者 (servant)
  ○仕様
  ・投票コマンド：初日：主選択 / 二日目以降：主裏切り
  ・仲間表示：自分が選んだ主
  ・主支援役職：従者支援
  ・主裏切り：従者支援変化
  ・主裏切り追加処理：なし
  ・従者支援(処刑投票情報収集タイプ)：なし
  ・従者支援(投票数)：変化なし
  ・従者支援(得票数)：支援：-1 / 裏切り：+1 / 死亡：0
  ・従者支援(霊能妨害)：支援：無効 / 裏切り：無効
  ・従者支援(占い妨害)：支援：無効 / 裏切り：無効
  ・従者護衛(人狼襲撃耐性)：無効
  ・従者護衛(暗殺耐性)：無効
*/
//-- 従者の基礎クラス --//
abstract class RoleAbility_servant extends Role {
  public $result = RoleAbility::SERVANT;

  protected function GetAction(string $name) {
    switch ($name) {
    case RoleActionType::ACTION:
      if (DateBorder::One()) {
	return VoteAction::SERVE;
      } else {
	return VoteAction::SERVE_END;
      }

    case RoleActionType::NOT:
      if (DateBorder::One()) {
	return null;
      } else {
	return VoteAction::NOT_SERVE_END;
      }
    }
  }

  protected function SetAction() {
    foreach (RoleActionType::GetList() as $name) {
      $this->$name = $this->GetAction($name);
    }
  }

  protected function IsAddVote() {
    if (DateBorder::One()) {
      return true;
    } else {
      //主不在の場合は無効
      $user = $this->GetActor();
      if (null === $user->GetMainRoleTarget()) {
	return false;
      }

      //能力喪失判定
      return $user->IsActive();
    }
  }

  protected function IgnorePartner() {
    return DateBorder::PreTwo();
  }

  protected function GetPartner() {
    $id = $this->GetActor()->GetMainRoleTarget();
    if (null === $id) {
      return [];
    }

    $user  = DB::$USER->ByID($id);
    $stack = [$user->handle_name]; //憑依追跡なし
    return ['servant_target' => $stack];
  }

  protected function IgnoreResult() {
    return false === DateBorder::Two();
  }

  public function OutputAction() {
    if (DateBorder::One()) {
      $str = RoleAbilityMessage::SERVANT;
      RoleHTML::OutputVoteNight(VoteCSS::SERVANT, $str, $this->action);
    } else {
      $str = RoleAbilityMessage::SERVANT_END;
      RoleHTML::OutputVoteNight(VoteCSS::SERVANT, $str, $this->action, $this->not_action);
    }
  }

  protected function MatchVote() {
    //投票イベント実行時のみ判定する
    $post = RQ::Get(RequestDataVote::SITUATION);
    if (null === $post) {
      return true;
    }

    if (DateBorder::One()) {
      $list = [VoteAction::SERVE];
    } else {
      $list = [VoteAction::SERVE_END, VoteAction::NOT_SERVE_END];
    }
    return ArrayFilter::IsInclude($list, $post);
  }

  protected function GetDisabledAddVoteNightMessage() {
    return VoteRoleMessage::LOST_ABILITY;
  }

  protected function GetVoteNightTargetUserFilter(array $list) {
    if (DateBorder::One()) {
      return $list;
    } else {
      $id = $this->GetActor()->GetMainRoleTarget();
      return [$id => $list[$id]];
    }
  }

  protected function IsVoteNightCheckboxLive($live) {
    return true;
  }

  protected function DisableVoteNightCheckboxDummyBoy() {
    return true;
  }

  protected function IsVoteNightCheckboxFilter(User $user) {
    if (DateBorder::One()) {
      return true;
    } else {
      $id = $this->GetActor()->GetMainRoleTarget();
      return $user->GetID() == $id;
    }
  }

  protected function CheckedVoteNightCheckbox(User $user) {
    if (DateBorder::One()) {
      return false;
    } else {
      return true;
    }
  }

  protected function ValidateVoteNightTargetFilter(User $user) {
    if (true !== $this->IsVoteNightCheckboxFilter($user)) {
      throw new UnexpectedValueException(VoteRoleMessage::TARGET_INVALID);
    }
  }

  //-- 従者固有能力 --//
  //主選択処理
  final public function ServantSelect(User $user) {
    //選択した主を登録
    $actor = $this->GetActor();

    //従者同士は支援できない
    if ($user->IsMainGroup(CampGroup::SERVANT)) {
      DB::$ROOM->StoreAbility($this->result, 'serve_failed', $user->GetName(), $this->GetID());
      return;
    }
    $actor->AddMainRole($user->id);

    //主に支援役職を付与
    $role = $this->GetServantTargetRole();
    if (null !== $role) {
      $user->AddRole($role);
    }
  }

  //主支援役職取得
  protected function GetServantTargetRole() {
    return null;
  }

  //主裏切り処理
  final public function ServantEnd(User $user) {
    //支援終了 (能力喪失)
    $this->GetActor()->LostAbility();

    //追加処理
    $this->ServantEndAction($user);
  }

  //主裏切り追加処理
  protected function ServantEndAction(User $user) {}

  //主裏切り死亡処理
  final public function ServantEndKill() {
    foreach ($this->GetStack('servant_kill') as $id) {
      DB::$USER->Kill($id, DeadReason::SERVANT_KILLED);
    }
  }

  //-- 従者支援能力用 --//
  //従者支援能力有効判定
  final protected function EnableServe() {
    return $this->IsActorLive() && $this->IsActorActive();
  }
}

//-- 従者の基礎クラス(従者支援型) --//
abstract class RoleAbility_support_servant extends RoleAbility_servant {
  protected function GetServantTargetRole() {
    return $this->GetActor()->GetID('serve_support');
  }

  //-- 従者支援用 --//
  protected function GetStackVoteKillType() {
    return null;
  }

  protected function GetVoteDoCount() {
    return 0;
  }

  protected function GetVotePollCount() {
    return 0;
  }

  protected function JammerNecromancer() {
    return false;
  }

  protected function JammerMage() {
    return false;
  }
}

//-- 従者の基礎クラス(従者護衛型) --//
abstract class RoleAbility_protect_servant extends RoleAbility_servant {
  protected function GetServantTargetRole() {
    return $this->GetActor()->GetID('serve_protect');
  }

  protected function ServantEndAction(User $user) {
    if (true !== RoleUser::Avoid($user, true)) {
      $this->AddStack($user->id, 'servant_kill');
    }
  }

  //-- 従者護衛用 --//
  public function ResistWolfEat() {
    return false;
  }

  public function ServantGuardAssassin() {
    return false;
  }
}

//-- 従者 --//
class Role_servant extends RoleAbility_support_servant {
  protected function GetVotePollCount() {
    if (true === $this->IsActorDead()) {
      return 0;
    }
    return $this->IsActorActive() ? -1 : 1;
  }
}

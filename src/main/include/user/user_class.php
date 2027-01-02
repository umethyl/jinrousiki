<?php
//-- 個別ユーザクラス --//
final class User extends StackManager {
  public $id;
  public $uname;
  public $role;
  public $main_role;
  public $live;
  protected $role_list = [];
  protected $partner   = [];
  protected $updated   = [];

  public function __construct($role = null) {
    if (null === $role) {
      return;
    }

    $this->role = $role;
    $this->Parse();
  }

  //役職情報の展開処理
  public function Parse($role = null) {
    //初期化処理
    if (isset($role)) {
      $this->role = $role;
    }
    $this->partner = [];

    //展開用の正規表現をセット
    $regex_partner = '/([^\[]+)\[([^\]]+)\]/'; //恋人型 (role[id])
    $regex_status  = '/([^-]+)-(.+)/';         //憑依型 (role[date-id])

    /*
      憑依型の構造は key-value であり、key に対して value が上書きされる
      憑依は date に対して id は必ず1つとなる構造に対して
      悪戯は date, id ともに N になりうるので、踏襲すると「同日の悪戯 id」が1つしか取れなくなる
      そのため、「id に対して最新の date で上書きする」構造となるように [id-date] で登録されている
      ログで正確に追跡するには player を正しく同期すること
    */
    //展開処理
    $role_list = [];
    foreach (Text::Parse($this->role) as $role) {
      if (preg_match($regex_partner, $role, $match_partner)) {
	$role_list[] = $match_partner[1];
	if (preg_match($regex_status, $match_partner[2], $match_status)) {
	  $this->partner[$match_partner[1]][$match_status[1]] = $match_status[2];
	} else {
	  $this->partner[$match_partner[1]][] = $match_partner[2];
	}
      } else {
	$role_list[] = $role;
      }
    }

    //代入処理
    $this->role_list = array_unique($role_list);
    $this->main_role = $this->role_list[0] ?? '';
  }

  //役職の再パース処理
  public function Reparse() {
    $this->Parse($this->GetRole());
  }

  //役職再パース + Stack 処理
  public function StackReparse() {
    $role = $this->GetRole();
    if ($this->role == $role) {
      return;
    }

    //Text::p($role, "◆StackReparse [{$this->uname}]");
    $this->reparse = new self($role);
  }

  //player 入れ替え処理
  public function ChangePlayer($id) {
    //未定義、または変更なしならスキップ
    if (false === isset(DB::$USER->player) || false === isset($this->role_id) ||
	$this->role_id == $id) {
      return false;
    }

    $this->role_id = $id;
    $this->Parse(DB::$USER->player->role_list[$id]);
    return true;
  }

  //夜の投票取得
  public function LoadVote($type, $not_type = '') {
    return UserDB::GetVote($this->id, $type, $not_type);
  }

  //仮想ユーザ取得
  public function GetVirtual() {
    return DB::$USER->ByVirtual($this->id);
  }

  //実ユーザ取得
  public function GetReal() {
    return DB::$USER->ByReal($this->id);
  }

  //再パースユーザ取得
  public function GetReparse() {
    return $this->reparse ?? $this;
  }

  //ユーザ ID 取得
  public function GetID($role = null) {
    return isset($role) ? sprintf('%s[%d]', $role, $this->id) : $this->id;
  }

  //HN 取得
  public function GetName() {
    return $this->GetVirtual()->handle_name;
  }

  //役職取得
  public function GetRole() {
    return $this->updated['role'] ?? $this->role;
  }

  //メイン役職取得
  public function GetMainRole($virtual = false) {
    if (true === $virtual && isset($this->virtual_role)) {
      return $this->virtual_role;
    } else {
      return $this->main_role;
    }
  }

  //役職リスト取得
  public function GetRoleList() {
    return $this->role_list;
  }

  //サブ役職リスト取得
  public function GetSubRoleList() {
    $stack = $this->role_list;
    array_shift($stack);
    return $stack;
  }

  //役職数取得
  public function GetRoleCount($sub = false) {
    return count($this->role_list) - (true === $sub ? 1 : 0);
  }

  //所属陣営取得
  public function GetCamp($type = 'main_camp', $reparse = false) {
    if ($this->Stack()->IsEmpty($type)) {
      $this->Stack()->Set($type, RoleUser::GetCamp($this, $type, $reparse));
    }
    return $this->Stack()->Get($type);
  }

  //所属陣営取得 (勝利陣営)
  public function GetWinCamp($reparse = false) {
    return $this->GetCamp('win_camp', $reparse);
  }

  //所属陣営取得 (メイン + キャッシュなし)
  public function GetMainCamp($start = false) {
    return RoleDataManager::GetCamp($this->main_role, $start);
  }

  //拡張情報リスト取得
  public function GetPartnerList() {
    return $this->partner;
  }

  //拡張情報取得
  public function GetPartner($type, $fill = false) {
    return ArrayFilter::Cast(ArrayFilter::Get($this->partner, $type), $fill);
  }

  //メイン役職の拡張情報取得
  public function GetMainRoleTarget() {
    return ArrayFilter::Pick($this->GetPartner($this->main_role, true));
  }

  //日数に応じた憑依先の ID 取得
  public function GetPossessedTarget($type, $today) {
    $stack = $this->GetPartner($type);
    if (null === $stack) {
      return false;
    }

    $date_list = array_keys($stack);
    krsort($date_list);
    foreach ($date_list as $date) {
      if ($date <= $today) {
	return $stack[$date];
      }
    }
    return false;
  }

  //死の宣告系の宣告日取得
  public function GetDoomDate($role) {
    return max($this->GetPartner($role));
  }

  //発言数を取得
  public function GetTalkCount($lock = false) {
    if (false === isset($this->talk_count) || true === $lock) {
      $stack = TalkDB::GetUserTalkCount($lock);
      $this->talk_count = (DateBorder::On($stack['date']) ? $stack['talk_count'] : 0);
    }
    return $this->talk_count;
  }

  //生存フラグ判定
  public function IsLive($strict = false) {
    $dead = $this->IsDeadFlag($strict);
    return (null === $dead) ? $this->live == UserLive::LIVE : ! $dead;
  }

  //死亡フラグ判定
  public function IsDead($strict = false) {
    $dead = $this->IsDeadFlag($strict);
    return (null === $dead) ? ($this->live == UserLive::DEAD || $this->IsDrop()) : $dead;
  }

  //蘇生辞退フラグ判定
  public function IsDrop() {
    return $this->live == UserLive::DROP;
  }

  //行動不能判定
  public function IsInactive() {
    return $this->IsDead(true) || $this->IsOn(UserMode::REVIVE);
  }

  //同一ユーザ判定
  public function IsSame(User $user) {
    return $this === $user;
  }

  //同一名判定
  public function IsSameName($uname) {
    return $this->uname == $uname;
  }

  //自分と同一ユーザ判定
  public function IsSelf() {
    return $this->IsSame(DB::$SELF);
  }

  //身代わり君判定
  public function IsDummyBoy($strict = false) {
    return $this->IsSameName(GM::DUMMY_BOY) && ! ($strict && DB::$ROOM->IsQuiz());
  }

  //憑依判定
  public function IsPossessed(User $user = null) {
    return false === $this->IsSame($user ?? $this->GetReal());
  }

  //役職判定
  public function IsRole(...$target_list) {
    $role_list = $this->role_list;
    if (true === $target_list[0]) { //仮想役職対応
      array_shift($target_list);
      if (isset($this->virtual_role)) {
	$role_list[] = $this->virtual_role;
      }
    }
    $target_list = ArrayFilter::GetArg($target_list);

    if (count($target_list) > 1) {
      return count(array_intersect($target_list, $role_list)) > 0;
    } else {
      return in_array($target_list[0], $role_list);
    }
  }

  //役職グループ判定
  public function IsRoleGroup(...$target_list) {
    $role_list = $this->role_list;
    if (true === $target_list[0]) { //仮想役職対応
      array_shift($target_list);
      if (isset($this->virtual_role)) {
	$role_list[] = $this->virtual_role;
      }
    }
    $target_list = ArrayFilter::GetArg($target_list);

    foreach ($target_list as $target) {
      foreach ($role_list as $role) {
	if (Text::Search($role, $target)) {
	  return true;
	}
      }
    }
    return false;
  }

  //生存 + 役職判定
  public function IsLiveRole($role, $strict = false) {
    return $this->IsLive($strict) && $this->IsRole($role);
  }

  //生存 + 役職グループ判定
  public function IsLiveRoleGroup(...$target_list) {
    return $this->IsLive(true) && $this->IsRoleGroup($target_list);
  }

  //同一陣営判定
  public function IsCamp($camp) {
    return $this->GetCamp() == $camp;
  }

  //同一陣営判定 (勝利陣営)
  public function IsWinCamp($camp) {
    return $this->GetWinCamp() == $camp;
  }

  //同一陣営判定 (メイン役職限定)
  public function IsMainCamp($camp) {
    return $this->DistinguishCamp() == $camp;
  }

  //同一役職系判定
  public function IsMainGroup(...$target_list) {
    return in_array($this->DistinguishRoleGroup(), $target_list);
  }

  //拡張判定
  public function IsPartner($type, $target) {
    $partner = $this->GetPartner($type);
    if (null === $partner) {
      return false;
    }

    if (true === is_array($target)) {
      if (false === isset($target[$type])) {
	return false;
      }

      $target_list = $target[$type];
      if (true === is_array($target_list)) {
	return count(array_intersect($partner, $target_list)) > 0;
      } else {
	return false;
      }
    } else {
      return in_array($target, $partner);
    }
  }

  //能力喪失判定
  public function IsActive($role = null) {
    return ((null === $role) || $this->IsRole($role)) &&
      $this->IsOff(UserMode::LOST) && ! $this->IsRole('lost_ability');
  }

  //期間限定表示役職
  public function IsDoomRole($role) {
    return $this->IsRole($role) && DateBorder::On($this->GetDoomDate($role));
  }

  //所属陣営判別 (ラッパー)
  public function DistinguishCamp() {
    return RoleDataManager::GetCamp($this->main_role);
  }

  //所属役職グループ陣営判別 (ラッパー)
  public function DistinguishRoleGroup() {
    return RoleDataManager::GetGroup($this->main_role);
  }

  //有効シーン判定
  public function IsInvalidScene() {
    return $this->last_load_scene != DB::$ROOM->scene;
  }

  //投票済み判定
  public function ExistsVote() {
    if (DB::$ROOM->IsBeforeGame()) {
      return DB::$ROOM->Stack()->IsInclude('vote', $this->id);
    } else {
      return DB::$ROOM->Stack()->ExistsKey('vote', $this->id);
    }
  }

  //役職情報から表示情報を作成する
  public function GenerateRoleName($main_only = false) {
    $str = RoleDataHTML::Generate($this->main_role); //メイン役職
    if (true === $main_only) {
      return $str;
    }

    $role_count = $this->GetRoleList();
    if (count($role_count) < 2) { //サブ役職
      return $str;
    }

    $count = 1;
    foreach (RoleGroupSubData::$list as $class => $role_list) {
      foreach ($role_list as $sub_role) {
	if (false === $this->IsRole($sub_role)) {
	  continue;
	}

	switch ($sub_role) {
	case 'joker':
	  $css = RoleUser::IsJoker($this) ? $class : 'chiroptera';
	  break;

	case 'death_note':
	  $css = $this->IsDoomRole($sub_role) ? $class : 'chiroptera';
	  break;

	case 'male_status':
	  $css = RoleUser::GetSex($this, true) === Sex::MALE ? 'role-male' : $class;
	  break;

	case 'female_status':
	  $css = RoleUser::GetSex($this, true) === Sex::FEMALE ? 'role-female' : $class;
	  break;

	case 'gender_status':
	  switch (RoleUser::GetGenderStatus($this)) {
	  case Sex::MALE:
	    $css = 'role-male';
	    break;

	  case Sex::FEMALE:
	    $css = 'role-female';
	    break;

	  default:
	    $css = $class;
	    break;
	  }
	  break;

	default:
	  $css = $class;
	  break;
	}
	$str .= RoleDataHTML::Generate($sub_role, $css, true);
	if (++$count >= $role_count) {
	  break 2;
	}
      }
    }
    return $str;
  }

  //役職をパースして省略名を返す
  public function GenerateShortRoleName($heaven = false, $main_only = false) {
    if (empty($this->main_role)) {
      return;
    }

    if (isset($this->role_id)) { //キャッシュ判定
      if (true === $main_only && isset(DB::$USER->short_role_main[$this->role_id])) {
	return DB::$USER->short_role_main[$this->role_id];
      } elseif (isset(DB::$USER->short_role[$this->role_id])) {
	return DB::$USER->short_role[$this->role_id];
      }
    }

    //メイン役職を取得
    $camp = $this->GetCamp();
    $name = RoleDataManager::GetShortName($this->main_role);
    $str  = $camp == Camp::HUMAN ? $name : SpanHTML::CSS($name, $camp);
    if (true === $main_only) {
      $str = $this->handle_name . SpanHTML::CSS(' ' . Text::QuoteBracket($str), 'add-role');
      if (isset($this->role_id)) {
	DB::$USER->short_role_main[$this->role_id] = $str;
      }
      return $str;
    }

    //サブ役職を追加
    foreach (RoleDataManager::GetShortDiff($this->GetSubRoleList()) as $role => $name) {
      switch ($role) {
      case 'lovers':
      case 'challenge_lovers':
      case 'vega_lovers':
      case 'fake_lovers':
      case 'possessed_exchange':
      case 'letter_exchange':
	$str .= SpanHTML::CSS($name, 'lovers');
	break;

      case 'infected':
      case 'psycho_infected':
	$str .= SpanHTML::CSS($name, 'vampire');
	break;

      case 'rival':
      case 'enemy':
      case 'supported':
	$str .= SpanHTML::CSS($name, 'duelist');
	break;

      default:
	$str .= $name;
	break;
      }
    }
    $uname = (true === $heaven) ? $this->uname : DB::$USER->TraceExchange($this->id)->uname;
    $css   = 'add-role';
    $str   = SpanHTML::CSS(' ' . Text::QuoteBracket($str) . ' ' . Text::Quote($uname), $css);
    if (isset($this->role_id) && ! $this->IsRole('possessed_exchange')) {
      DB::$USER->short_role[$this->role_id] = $str;
    }
    return $str;
  }

  //発言数初期化処理
  public function InitializeTalkCount() {
    if (DB::$ROOM->IsTest()) {
      Text::p(sprintf('%d: %s', $this->id, $this->uname), '★Initialize Talk Count');
      return;
    }

    $list = [
      'room_no'    => DB::$ROOM->id,
      'user_no'    => $this->id,
      'date'       => DB::$ROOM->date,
      'talk_count' => 0
    ];

    return DB::Insert('user_talk_count', $list);
  }

  //個別 DB 更新処理
  public function Update($item, $value) {
    if (DB::$ROOM->IsTest()) {
      if (null === $value) {
	$value = 'NULL (reset)';
      }
      Text::p($value, sprintf('★Change [%s] (%s)', $item, $this->uname));
      return true;
    }

    $set = sprintf('%s = %s', $item, (null === $value) ? 'NULL' : "'{$value}'");
    return UserDB::Update($set, [], $this->id);
  }

  //更新処理
  public function UpdateList(array $list) {
    $stack     = [];
    $set_stack = [];
    foreach ($list as $key => $value) {
      $set_stack[] = sprintf('%s = ?', $key);
      $stack[] = $value;
    }
    return UserDB::Update(ArrayFilter::ToCSV($set_stack), $stack, $this->id);
  }

  //生存情報更新処理
  public function UpdateLive($live) {
    return $this->Update('live', $live);
  }

  //ID 更新処理 (KICK 後処理用)
  public function UpdateID($id) {
    if (DB::$ROOM->IsTest()) {
      Text::p(sprintf('%d -> %d: %s', $this->id, $id, $this->uname), '★Change ID');
      return;
    }

    return UserDB::UpdateID($id, $this->uname);
  }

  //player 更新処理
  public function UpdatePlayer() {
    if (false === isset($this->updated['role'])) {
      return true;
    }

    $role = $this->updated['role'];
    if (DB::$ROOM->IsTest()) {
      Text::p($role, sprintf('★Player (%s)', $this->uname));
      return true;
    }

    $list = [
      'room_no' => DB::$ROOM->id,
      'date'    => DB::$ROOM->date,
      'scene'   => DB::$ROOM->scene,
      'user_no' => $this->id,
      'role'    => $role
    ];

    if (false === DB::Insert('player', $list)) {
      return false;
    }
    return $this->Update('role_id', DB::GetInsertID());
  }

  //基幹死亡処理
  public function ToDead() {
    if ($this->IsDead(true)) {
      return false;
    }

    $this->UpdateLive(UserLive::DEAD);
    $this->Flag()->On(UserMode::DEAD);
    return true;
  }

  //蘇生処理
  public function Revive($virtual = false) {
    if ($this->IsLive(true)) {
      return false;
    }

    $this->UpdateLive(UserLive::LIVE);
    $this->Flag()->On(UserMode::REVIVE);
    if (false === $virtual) {
      DB::$ROOM->StoreDead($this->handle_name, DeadReason::REVIVE_SUCCESS);
    }
    return true;
  }

  //降参処理
  public function Fold() {
    if ($this->IsLive(true)) { //事前に死亡処理を実施しておく
      return false;
    }

    $this->UpdateLive(UserLive::FOLD);
    $this->Flag()->On(UserMode::FOLD);
    return true;
  }

  //役職更新処理
  public function ChangeRole($role) {
    $this->Update('role', $role);
    $this->updated['role'] = $role; //キャッシュ本体の更新は行わない
  }

  //役職置換処理
  public function ReplaceRole($from, $to) {
    $this->ChangeRole(Text::Replace($this->GetRole(), $from, $to));
  }

  //役職追加処理
  public function AddRole($role) {
    $base_role = $this->GetRole();
    if (in_array($role, Text::Parse($base_role))) { //同じ役職は追加しない
      return false;
    }
    $this->ChangeRole($base_role . ' ' . $role);
  }

  //仮想役職追加処理 (キャッシュ限定)
  public function AddVirtualRole($role) {
    if (false === in_array($role, $this->role_list)) {
      $this->role_list[] = $role;
    }
  }

  //メイン役職追加処理
  public function AddMainRole($role) {
    $this->ReplaceRole($this->main_role, $this->main_role . Text::QuoteBracket($role));
  }

  //死の宣告処理
  public function AddDoom($date, $role = 'death_warrant') {
    $this->AddRole(sprintf('%s[%d]', $role, DB::$ROOM->date + $date));
  }

  //能力喪失処理
  public function LostAbility() {
    $this->AddRole('lost_ability');
    $this->Flag()->On(UserMode::LOST);
  }

  //憑依解除処理
  public function ReturnPossessed($type) {
    $this->AddRole(sprintf('%s[%d-%d]', $type, DB::$ROOM->date + 1, $this->id));
  }

  //遺言登録
  public function StoreLastWords($handle_name = null) {
    if (false === $this->IsDummyBoy() && RoleUser::LimitedStoreLastWords($this)) { //スキップ判定
      return true;
    }

    if (null === $handle_name) {
      $handle_name = $this->handle_name;
    }
    if (DB::$ROOM->IsTest()) {
      Text::p(sprintf('%s (%s)', $handle_name, $this->uname), '★LastWords');
      return true;
    }

    $message = UserDB::GetLastWords($this->id);
    if (null === $message) {
      return true;
    }

    $list = [
      'room_no'     => DB::$ROOM->id,
      'date'        => DB::$ROOM->date,
      'handle_name' => $handle_name,
      'message'     => $message
    ];

    return DB::Insert('result_lastwords', $list);
  }

  //投票処理
  public function Vote($action, $target = null, $vote_number = null) {
    if (DB::$ROOM->IsTest()) {
      if (DB::$ROOM->IsDay()) {
	$stack = [
	  'user_no'     => $this->id,
	  'uname'       => $this->uname,
	  'target_no'   => $target,
	  'vote_number' => $vote_number
	];
	RQ::GetTest()->vote->day[$this->uname] = $stack;
	//Text::p($stack, '◆Vote');
      } else {
	Text::p(sprintf('%s: %s: %s', $action, $this->uname, $target), '★Vote');
      }
      return true;
    }

    $list = [
      'room_no'    => DB::$ROOM->id,
      'date'       => DB::$ROOM->date,
      'scene'      => DB::$ROOM->scene,
      'type'       => $action,
      'uname'      => $this->uname,
      'user_no'    => $this->id,
      'vote_count' => DB::$ROOM->vote_count
    ];
    if (isset($target)) {
      $list['target_no'] =$target;
    }
    if (isset($vote_number)) {
      $list['vote_number']  = $vote_number;
      $list['revote_count'] = RQ::Fetch()->revote_count;
    } else {
      //NULL 非許容なので初期値を設定する
      $list['revote_count'] = 0;
    }

    return DB::Insert('vote', $list);
  }

  //-- ログ処理用 --//
  //仮想役職リストの保存
  public function SaveRoleList() {
    $this->save_role_list = $this->role_list;
  }

  //仮想役職リストの初期化
  public function ResetRoleList() {
    $this->role_list = $this->save_role_list;
  }

  //デバッグ用
  public function p($data = null, $name = null) {
    Text::p((null === $data) ? $this : $this->$data, $name);
  }

  //-- private --//
  //仮想的な生死判定 (仮想なし > 突然死 > 降参 > 蘇生 > 死亡 > 変動なし)
  private function IsDeadFlag($strict = false) {
    if (false === $strict) {
      return null;
    } elseif ($this->IsOn(UserMode::SUICIDE)) {
      return true;
    } elseif ($this->IsOn(UserMode::FOLD)) {
      return true;
    } elseif ($this->IsOn(UserMode::REVIVE)) {
      return false;
    } elseif ($this->IsOn(UserMode::DEAD)) {
      return true;
    } else {
      return null;
    }
  }
}

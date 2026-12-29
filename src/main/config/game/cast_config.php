<?php
//-- 配役設定 --//
class CastConfig {
  /* 確率設定 */
  //役割希望制で希望が通る確率 (%) (身代わり君がいる場合は 100% にしても保証されない)
  const WISH_ROLE_RATE = 100;

  /* 配役テーブル */
  /*
    <ゲーム参加人数> => [<配役名1> => <配役名1の人数>, <配役名2> => <配役名2の人数>, ...],
    ゲーム参加人数と配役名の人数の合計が合わない場合はゲーム開始投票時にエラーが返る
  */
  //基本配役テーブル
  public static $role_list = [
     4 => ['human' =>  1, 'wolf' => 1, 'mage' => 1, 'mad' => 1],
     5 => ['wolf'  =>  1, 'mage' => 2, 'mad'  => 2],
     6 => ['human' =>  1, 'wolf' => 1, 'mage' => 1, 'poison' => 1, 'fox' => 1, 'cupid' => 1],
     7 => ['human' =>  3, 'wolf' => 1, 'mage' => 1, 'guard' => 1, 'fox' => 1],
     8 => ['human' =>  5, 'wolf' => 2, 'mage' => 1],
     9 => ['human' =>  5, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1],
    10 => ['human' =>  5, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1, 'mad' => 1],
    11 => ['human' =>  5, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1],
    12 => ['human' =>  6, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1],
    13 => ['human' =>  5, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common'=> 2],
    14 => ['human' =>  6, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2],
    15 => ['human' =>  6, 'wolf' => 2, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    16 => ['human' =>  6, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    17 => ['human' =>  7, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    18 => ['human' =>  8, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    19 => ['human' =>  9, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    20 => ['human' => 10, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    21 => ['human' => 11, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    22 => ['human' => 12, 'wolf' => 3, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    23 => ['human' => 12, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    24 => ['human' => 13, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 1],
    25 => ['human' => 13, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 2],
    26 => ['human' => 14, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 2],
    27 => ['human' => 15, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'fox' => 2],
    28 => ['human' => 14, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 2, 'guard' => 1, 'common' => 3, 'fox' => 2],
    29 => ['human' => 15, 'wolf' => 4, 'mage' => 1, 'necromancer' => 1, 'mad' => 2, 'guard' => 1, 'common' => 3, 'fox' => 2],
    30 => ['human' => 14, 'wolf' => 5, 'mage' => 2, 'necromancer' => 1, 'mad' => 2, 'guard' => 1, 'common' => 3, 'fox' => 2],
    31 => ['human' => 15, 'wolf' => 5, 'mage' => 2, 'necromancer' => 1, 'mad' => 2, 'guard' => 1, 'common' => 3, 'fox' => 2],
    32 => ['human' => 15, 'wolf' => 5, 'mage' => 2, 'necromancer' => 1, 'mad' => 2, 'guard' => 2, 'common' => 3, 'fox' => 2],
    33 => ['human' => 15, 'wolf' => 5, 'mage' => 2, 'necromancer' => 1, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    34 => ['human' => 16, 'wolf' => 5, 'mage' => 2, 'necromancer' => 1, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    35 => ['human' => 16, 'wolf' => 5, 'mage' => 2, 'necromancer' => 2, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    36 => ['human' => 17, 'wolf' => 5, 'mage' => 2, 'necromancer' => 2, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    37 => ['human' => 17, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    38 => ['human' => 18, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    39 => ['human' => 19, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 2, 'common' => 3, 'guard' => 2, 'fox' => 3],
    40 => ['human' => 19, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 3, 'guard' => 2, 'fox' => 3],
    41 => ['human' => 20, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 3, 'guard' => 2, 'fox' => 3],
    42 => ['human' => 20, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 3, 'guard' => 2, 'fox' => 4],
    43 => ['human' => 20, 'wolf' => 6, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    44 => ['human' => 20, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    45 => ['human' => 21, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    46 => ['human' => 22, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    47 => ['human' => 23, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    48 => ['human' => 24, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    49 => ['human' => 25, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4],
    50 => ['human' => 26, 'wolf' => 7, 'mage' => 2, 'necromancer' => 2, 'mad' => 3, 'common' => 4, 'guard' => 2, 'fox' => 4]
  ];

  //お祭り村専用配役テーブル
  public static $festival_role_list = [
     8 => ['human' => 2, 'mage' => 1, 'necromancer' => 1, 'wolf' => 1, 'mad' => 1, 'whisper_mad' => 1, 'fox' => 1],
     9 => ['human' => 3, 'guard' => 3, 'wolf' => 2, 'chiroptera' => 1],
    10 => ['human' => 2, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'escaper' => 1, 'wolf' => 2, 'mad' => 1, 'fox' => 1],
    11 => ['wise_wolf' => 1, 'jammer_mad' => 7, 'voodoo_fox' => 2, 'fairy' => 1],
    12 => ['human' => 5, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'wolf' => 2, 'mad' => 1, 'vampire' => 1],
    13 => ['human' => 4, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'doll' => 1, 'doll_master' => 1, 'wolf' => 2, 'fanatic_mad' => 1, 'chiroptera' => 1],
    14 => ['human' => 6, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'common' => 1, 'wolf' => 2, 'mad' => 1, 'jammer_mad' => 1],
    15 => ['poison' => 3, 'wolf' => 3, 'fanatic_mad' => 1, 'fox' => 1, 'chiroptera' => 6, 'boss_chiroptera' => 1],
    16 => ['human' => 7, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'common' => 2, 'wolf' => 3, 'whisper_mad' => 1],
    17 => ['human' => 6, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'common' => 2, 'escaper' => 1, 'wolf' => 3, 'mad' => 1, 'fox' => 1],
    18 => ['human' => 7, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'common' => 2, 'wolf' => 3, 'mad' => 1, 'fox' => 1, 'vampire' => 1],
    19 => ['human' => 7, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'common' => 2, 'poison_cat' => 1, 'wolf' => 4, 'mad' => 1, 'fox' => 1],
    20 => ['human' => 5, 'mage' => 1, 'necromancer' => 1, 'guard' => 1, 'common' => 2, 'doll' => 1, 'doll_master' => 1, 'wolf' => 4, 'fanatic_mad' => 1, 'fox' => 1, 'child_fox' => 1, 'chiroptera' => 1],
    21 => ['poison' => 7, 'chain_poison' => 2, 'poison_wolf' => 4, 'resist_wolf' => 1, 'poison_fox' => 2, 'quiz' => 3, 'poison_chiroptera' => 2],
    22 => ['human' => 8, 'mage' => 1, 'necromancer' => 1, 'mad' => 1, 'guard' => 1, 'common' => 2, 'poison_cat' => 1, 'wolf' => 4, 'boss_wolf' => 1, 'fox' => 1, 'child_fox' => 1]
  ];

  /* 役職出現人数 */
  //各役職の出現に必要な人数を設定する
  public static $no_common      = 14; //共有者なし	[共有者2 → 村人2]
  public static $poison         = 20; //埋毒者		[村人2 → 埋毒者1、人狼1]
  public static $assassin       = 22; //暗殺者		[村人2 → 暗殺者1、人狼1]
  public static $wolf           = 20; //人狼追加	[村人1 → 人狼1]
  public static $boss_wolf      = 18; //白狼		[人狼1 → 白狼1]
  public static $poison_wolf    = 20; //毒狼 (+ 薬師)	[人狼1 → 毒狼1、村人1 → 薬師1]
  public static $tongue_wolf    =  8; //舌禍狼		[人狼1 → 舌禍狼1]
  public static $possessed_wolf =  8; //憑狼		[人狼1 → 憑狼1]
  public static $sirius_wolf    =  8; //天狼		[人狼1 → 天狼1]
  public static $mad            = 10; //狂人追加	[村人1 → 狂人1]
  public static $fox            =  8; //妖狐追加	[村人1 → 妖狐1]
  public static $no_fox         = 15; //妖狐なし	[妖狐1 → 村人1]
  public static $child_fox      =  8; //子狐		[妖狐1 → 子狐1]
  public static $depraver       =  8; //背徳者		[村人1 → 背徳者1]
  public static $cupid          = 16; //キューピッド	[村人1 → キューピッド1]
  public static $medium         = 20; //巫女 (+ 女神)	[村人2 → 巫女1、女神1]
  public static $mania          = 16; //神話マニア	[村人1 → 神話マニア1]
  public static $decide         = 16; //決定者 [兼任]
  public static $authority      = 16; //権力者 [兼任]

  /* その他 */
  //身代わり君の配役対象外となる役職グループのリスト (人狼・妖狐は常時対象外なので設定不要)
  public static $disable_cast_dummy_boy_role_list = ['poison'];

  //役職置換モード (オプション名 => 置換先役職)
  public static $replace_role_list = [
    'replace_human' => 'escaper',
    'change_common' => 'leader_common',
    'change_mad'    => 'jammer_mad',
    'change_cupid'  => 'altair_cupid'
  ];

  //役職振替モード (オプション名 => 置換先役職)
  public static $shuffle_role_list = [
    'shuffle_human' => [
       'saint', 'executor', 'scarlet_peach', 'suspect', 'unconscious', 'crisis_priest',
       'widow_priest', 'chain_poison', 'dummy_scanner'
     ],
  ];
}

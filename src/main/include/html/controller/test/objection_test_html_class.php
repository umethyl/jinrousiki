<?php
//-- HTML 生成クラス (異議ありテスト拡張) --//
final class ObjectionTestHTML {
  const URL = 'objection_test.php';

  //出力
  public static function Output(array $list) {
    HTML::OutputHeader(ObjectionTestMessage::TITLE, null, true);
    HTML::OutputP(LinkHTML::Generate(self::URL, ObjectionTestMessage::RESET));
    TableHTML::OutputHeader(line: true);
    self::OutputList($list);
    TableHTML::OutputFooter(true);
  }

  //リスト出力
  private static function OutputList(array $list) {
    foreach ($list as $name) {
      TableHTML::OutputTrHeader(line: true);
      TableHTML::OutputTdHeader([HTML::CSS => 'objection']);
      self::OutputForm($name);
      TableHTML::OutputTdFooter();
      TableHTML::OutputTd(ObjectionTestMessage::$$name);
      TableHTML::OutputTrFooter();
    }
  }

  //フォーム出力
  private static function OutputForm($name) {
    $hidden = [FormHTML::NAME => RequestDataTalk::OBJECTION, FormHTML::VALUE => $name];
    $image_list = [
      FormHTML::TYPE => 'image',
      FormHTML::NAME => 'objection_image',
      FormHTML::SRC  => self::GetImage($name),
      'border'       => 0
    ];

    FormHTML::OutputHeader([FormHTML::ACTION => self::URL]);
    FormHTML::OutputHiddenExecute();
    FormHTML::OutputHidden($hidden);
    FormHTML::OutputInput($image_list);
    FormHTML::OutputFooter();
  }

  //画像取得
  private static function GetImage($name) {
    $image = URL::Combine(JINROU_ROOT, GameConfig::OBJECTION_IMAGE);
    switch ($name) {
    case 'objection_male':
    case 'objection_female':
      $image .= $name;
      break;

    default:
      $image .= 'objection';
      break;
    }
    return $image . '.gif';
  }
}

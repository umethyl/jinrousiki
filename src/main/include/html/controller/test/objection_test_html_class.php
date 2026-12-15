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
    FormHTML::OutputHeader([FormHTML::ACTION => self::URL]);
    FormHTML::OutputHiddenExecute();
    FormHTML::OutputHidden(self::GetHiddenList($name));
    FormHTML::OutputInput(self::GetImageList($name));
    FormHTML::OutputFooter();
  }

  //hidden パラメータ取得
  private static function GetHiddenList($name) {
    return [FormHTML::NAME => RequestDataTalk::OBJECTION, FormHTML::VALUE => $name];
  }

  //画像パラメータ取得
  private static function GetImageList($name) {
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
    $image .= '.gif';

    return [
      FormHTML::TYPE => 'image',
      FormHTML::NAME => 'objection_image',
      FormHTML::SRC  => $image,
      'border'       => 0
    ];
  }
}

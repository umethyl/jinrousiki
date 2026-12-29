<?php
//-- HTML 生成クラス (異議ありテスト拡張) --//
final class ObjectionTestHTML {
  const URL = 'objection_test.php';

  //出力
  public static function Output(array $list) {
    HTML::OutputHeader(ObjectionTestMessage::TITLE, null, true);
    TextHTML::OutputP(LinkHTML::Generate(self::URL, ObjectionTestMessage::RESET));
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
    FormInputHTML::OutputExecute();
    FormInputHTML::OutputHidden(self::GetHiddenList($name));
    FormInputHTML::OutputImage(self::GetImage($name), 'objection_image', ['border' => 0]);
    FormHTML::OutputFooter();
  }

  //hidden パラメータ取得
  private static function GetHiddenList($name) {
    return [FormHTML::NAME => RequestDataTalk::OBJECTION, FormInputHTML::VALUE => $name];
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

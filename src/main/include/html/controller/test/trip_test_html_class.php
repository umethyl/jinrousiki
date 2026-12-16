<?php
//-- HTML 生成クラス (トリップテスト拡張) --//
final class TripTestHTML {
  //出力
  public static function Output() {
    HTML::OutputHeader(TripTestMessage::TITLE, null, true);
    self::OutputForm();
  }

  //フォーム出力
  private static function OutputForm() {
    FormHTML::OutputHeader([FormHTML::ACTION => 'trip_test.php']);
    FormInputHTML::OutputExecute();
    FormHTML::OutputLabel(TripTestMessage::KEY . Message::COLON, 'trip', true);
    FormInputHTML::OutputTextID('trip', self::GetTextList(), true);
    FormHTML::OutputFooter();
  }

  //text パラメータ取得
  private static function GetTextList() {;
    return [FormInputHTML::SIZE => 20, FormInputHTML::VALUE => ''];
  }
}

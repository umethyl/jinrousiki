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
    FormHTML::OutputHiddenExecute();
    FormHTML::OutputLabel(TripTestMessage::KEY . Message::COLON, 'trip', true);
    FormHTML::OutputInput(self::GetInputList());
    FormHTML::OutputFooter();
  }

  //input パラメータ取得
  private static function GetInputList() {;
    return [
      FormHTML::TYPE  => 'text',
      HTML::ID        => 'trip',
      FormHTML::NAME  => 'trip',
      FormHTML::SIZE  => 20,
      FormHTML::VALUE => ''
    ];
  }
}

<?php
//-- HTML 生成クラス (fieldset 拡張) --//
final class FieldsetHTML {
  //-- タグ --//
  const TAG    = 'fieldset';
  const LEGEND = 'legend';

  //ヘッダ出力
  public static function OutputHeader(string $str) {
    echo HTML::TagHeader(self::TAG, line: true);
    echo HTML::Tag(self::LEGEND, $str, line: true);
  }

  //フッタ出力
  public static function OutputFooter(bool $line = true) {
    echo HTML::TagFooter(self::TAG, $line);
  }
}

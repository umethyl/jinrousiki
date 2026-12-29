<?php
//-- HTML 生成クラス (text 拡張) --//
final class TextHTML {
  const B = 'b';

  //b フッタ生成
  public static function BFooter(bool $line = false) {
    return HTML::TagFooter(self::B, $line);
  }
}

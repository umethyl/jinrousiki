<?php
//-- HTML 生成クラス (List 拡張) --//
final class ListHTML {
  //-- タグ --//
  const TAG    = 'ul';
  const TAG_LI = 'li';

  //ヘッダ生成
  public static function Header(array $list = [], bool $line = false) {
    return HTML::TagHeader(self::TAG, $list, $line);
  }

  //フッタ生成
  public static function Footer(bool $line = true) {
    return HTML::TagFooter(self::TAG, $line);
  }

  //li 生成
  public static function Li(string $str, array $list = [], bool $line = false, $header = '') {
    return self::LiHeader($list, header: $header) . $str . self::LiFooter($line);
  }

  //li ヘッダ生成
  public static function LiHeader(array $list = [], bool $line = false, $header = '') {
    return $header . HTML::TagHeader(self::TAG_LI, $list, $line);
  }

  //li フッタ生成
  public static function LiFooter(bool $line = true) {
    return HTML::TagFooter(self::TAG_LI, $line);
  }

  //ヘッダ出力
  public static function OutputHeader(array $list = [], bool $line = false) {
    echo self::Header($list, $line);
  }

  //フッタ出力
  public static function OutputFooter(bool $line = true) {
    echo self::Footer($line);
  }

  //li 出力
  public static function OutputLi(string $str, array $list = [], bool $line = false, $header = '') {
    echo self::Li($str, $list, $line, $header);
  }

  //li ヘッダ出力
  public static function OutputLiHeader(array $list = [], bool $line = false, $header = '') {
    echo self::LiHeader($list, $line, $header);
  }

  //li フッタ出力
  public static function OutputLiFooter() {
    echo self::LiFooter(true);
  }
}

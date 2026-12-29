<?php
//-- HTML 生成クラス (text 拡張) --//
final class TextHTML {
  //-- タグ --//
  const B  = 'b';
  const P  = 'p';
  const S  = 's';
  const DL = 'dl';

  //p 生成
  public static function P(string $str, array $list = [], bool $line = false) {
    return self::PHeader($list) . $str . self::PFooter($line);
  }

  //s 生成
  public static function S(string $str, array $list = [], bool $line = false) {
    return HTML::Tag(self::S, $str, $list, $line);
  }

  //dl 生成
  public static function Dl(string $str, array $list = [], bool $line = false) {
    return HTML::Tag(self::DL, $str, $list, $line);
  }

  //p ヘッダ生成
  public static function PHeader(array $list = [], bool $line = false) {
    return HTML::TagHeader(self::P, $list, $line);
  }

  //b フッタ生成
  public static function BFooter(bool $line = false) {
    return HTML::TagFooter(self::B, $line);
  }

  //p フッタ生成
  public static function PFooter(bool $line = false) {
    return HTML::TagFooter(self::P, $line);
  }

  //p 出力
  public static function OutputP(string $str, array $list = [], bool $line = true) {
    echo self::P($str, $list, $line);
  }
}

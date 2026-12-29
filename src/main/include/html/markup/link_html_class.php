<?php
//-- HTML 生成クラス (link 拡張) --//
final class LinkHTML {
  //-- タグ --//
  const TAG = 'a';

  //-- Attribute --//
  const URL = 'href';

  //タグ生成
  public static function Generate(string $url, $str) {
    return self::Header([self::URL => $url]) . $str . self::Footer();
  }

  //ログへのリンク生成
  public static function GenerateLog($url, $watch = false, $header = '', $css = '', $footer = '') {
    $str = sprintf(self::GetLog(), $header,
      $url, $css, Message::LOG_NORMAL,
      $url, $css, Message::LOG_REVERSE,
      $url, $css, Message::LOG_DEAD,
      $url, $css, Message::LOG_DEAD_REVERSE,
      $url, $css, Message::LOG_HEAVEN,
      $url, $css, Message::LOG_HEAVEN_REVERSE
    );

    if (true === $watch) {
      $str .= sprintf(Text::LF . self::GetWatchLog(),
	$url, $css, Message::LOG_WATCH,
	$url, $css, Message::LOG_WATCH_REVERSE
      );
    }
    return $str . $footer;
  }

  //ログへのリンク生成 (勝敗隠蔽モード用)
  public static function GenerateWolfSiteLog($url) {
    $str = sprintf(self::GetWolfSiteLogLink(),
      $url, Message::LOG_NORMAL,
      $url, Message::LOG_REVERSE,
      $url, Message::LOG_WOLF,
      $url, Message::LOG_WOLF_REVERSE
    );
    return Text::Quote($str, '( ', ' )');
  }

  //出力
  public static function Output($url, $str, $line = false) {
    Text::Output(self::Generate($url, $str), $line);
  }

  //ヘッダ生成
  private static function Header(array $list = [], bool $line = false) {
    return HTML::TagHeader(self::TAG, $list, $line);
  }

  //フッタ生成
  private static function Footer(bool $line = false) {
    return HTML::TagFooter(self::TAG, $line);
  }

  //ログのタグ
  private static function GetLog() {
    return <<<EOF
%s <a target="_top" href="%s"%s>%s</a>
<a target="_top" href="%s&reverse_log=on"%s>%s</a>
<a target="_top" href="%s&heaven_talk=on"%s>%s</a>
<a target="_top" href="%s&heaven_talk=on&reverse_log=on"%s>%s</a>
<a target="_top" href="%s&heaven_only=on"%s >%s</a>
<a target="_top" href="%s&heaven_only=on&reverse_log=on"%s>%s</a>
EOF;
  }

  //ログのタグ (観戦モード用)
  private static function GetWatchLog() {
    return <<<EOF
<a target="_top" href="%s&watch=on"%s>%s</a>
<a target="_top" href="%s&watch=on&reverse_log=on"%s>%s</a>
EOF;
  }

  //ログへのリンクタグ (勝敗隠蔽モード用)
  private static function GetWolfSiteLogLink() {
    return <<<EOF
<a target="_top" href="%s">%s</a>
<a target="_top" href="%s&reverse_log=on">%s</a>
<a target="_top" href="%s&wolf_sight=on">%s</a>
<a target="_top" href="%s&wolf_sight=on&reverse_log=on">%s</a>
EOF;
  }
}

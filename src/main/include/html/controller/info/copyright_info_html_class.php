<?php
//-- HTML 生成クラス (CopyrightInfo 拡張) --//
final class CopyrightInfoHTML {
  //出力
  public static function Output() {
    InfoHTML::OutputHeader(CopyrightInfoMessage::TITLE, 0, 'copyright');
    self::OutputCopyright();
    HTML::OutputFooter();
  }

  //謝辞・素材情報出力
  private static function OutputCopyright() {
    $stack = CopyrightConfig::$list;
    foreach (CopyrightConfig::$add_list as $class => $list) {
      $stack[$class] = isset($stack[$class]) ? array_merge($stack[$class], $list) : $list;
    }

    foreach ($stack as $class => $list) {
      HeaderHTML::Output(2, $class);
      ListHTML::OutputHeader(line: true);
      foreach ($list as $name => $url) {
	$link = sprintf('<a target="_blank" href="%s">%s</a>', $url, $name);
	ListHTML::OutputLi($link, line: true);
      }
      ListHTML::OutputFooter();
    }

    $php     = 'PHP Ver. ' . PHP_VERSION;
    $version = sprintf('%s %s (Rev. %s)',
      ScriptInfo::PACKAGE, ScriptInfo::VERSION, ScriptInfo::REVISION
    );
    $update  = 'LastUpdate: ' . ScriptInfo::LAST_UPDATE;

    HeaderHTML::Output(2, CopyrightInfoMessage::PACKAGE);
    ListHTML::OutputHeader(line: true);
    foreach ([$php, $version, $update] as $str) {
      ListHTML::OutputLi($str, line: true);
    }
    ListHTML::OutputFooter();
  }
}

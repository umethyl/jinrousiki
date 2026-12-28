<?php
//-- HTML 生成クラス (form 拡張) --//
final class FormHTML {
  //-- タグ --//
  const TAG   = 'form';
  const LABEL = 'label';

  //-- Attribute --//
  const METHOD = 'method';
  const ACTION = 'action';
  const NAME   = 'name';

  //ヘッダ生成
  public static function Header(array $list = [], bool $line = true) {
    //method 補完
    if (ArrayFilter::IsKey($list, self::METHOD)) {
      $stack = $list;
    } else {
      $stack = [self::METHOD => 'post'];
      ArrayFilter::AddMerge($stack, $list);
    }
    return HTML::TagHeader(self::TAG, $stack, $line);
  }

  //フッタ生成
  public static function Footer(bool $line = true) {
    return HTML::TagFooter(self::TAG, $line);
  }

  //チェック済み生成
  public static function Checked($flag) {
    return (true === $flag) ? HTML::GenerateAttribute('checked') : '';
  }

  //選択済み生成
  public static function Selected($flag) {
    return (true === $flag) ? HTML::GenerateAttribute('selected') : '';
  }

  //label 生成
  public static function Label($str, $for = '', bool $line = false) {
    return HTML::Tag(self::LABEL, $str, ['for' => $for], $line);
  }

  //label 生成 (onClick 版)
  public static function LabelClick($str, $javascript = '', bool $line = false) {
    return HTML::Tag(self::LABEL, $str, [HTML::ON => $javascript], $line);
  }

  //共通実行ヘッダ生成
  public static function GenerateExecute($url, $str) {
    $result  = self::Header([self::ACTION => $url]);
    $result .= FormInputHTML::Execute();
    $result .= FormInputHTML::Submit([FormInputHTML::VALUE => $str]);
    return $result;
  }

  //ヘッダ出力
  public static function OutputHeader(array $list = [], bool $line = true) {
    echo self::Header($list, $line);
  }

  //フッタ出力
  public static function OutputFooter(bool $line = true) {
    echo self::Footer($line);
  }

  //label 出力
  public static function OutputLabel($str, $for = '', bool $line = false) {
    echo self::Label($str, $for, $line);
  }

  //共通実行ヘッダ出力
  public static function OutputExecute($url) {
    echo self::GenerateExecute($url, Message::FORM_EXECUTE);
  }
}

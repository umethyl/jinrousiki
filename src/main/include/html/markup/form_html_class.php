<?php
//-- HTML 生成クラス (form 拡張) --//
final class FormHTML {
  //-- タグ --//
  const TAG   = 'form';
  const INPUT = 'input';
  const LABEL = 'label';

  //-- Attribute --//
  const METHOD = 'method';
  const ACTION = 'action';
  const TYPE   = 'type';
  const NAME   = 'name';
  const SIZE   = 'size';
  const VALUE  = 'value';
  const SRC    = 'src';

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

  //チェック済み生成
  public static function Checked($flag) {
    return (true === $flag) ? HTML::GenerateAttribute('checked') : '';
  }

  //選択済み生成
  public static function Selected($flag) {
    return (true === $flag) ? HTML::GenerateAttribute('selected') : '';
  }

  //input 生成
  public static function Input(array $list = [], bool $line = true) {
    return HTML::TagHeader(self::INPUT, $list, $line);
  }

  //label 生成
  public static function Label($str, $for = '', bool $line = false) {
    return HTML::Tag(self::LABEL, $str, ['for' => $for], $line);
  }

  //共通実行ヘッダ生成
  public static function GenerateExecute($url, $str) {
    return Text::Format(self::GetExecute(), $url, $str);
  }

  //フッタ生成
  public static function Footer(bool $line = true) {
    return HTML::TagFooter(self::TAG, $line);
  }

  //ヘッダ出力
  public static function OutputHeader(array $list = [], bool $line = true) {
    echo self::Header($list, $line);
  }

  //共通実行ヘッダ出力
  public static function OutputExecute($url) {
    Text::Output(self::GenerateExecute($url, Message::FORM_EXECUTE));
  }

  //input 出力
  public static function OutputInput(array $list = [], bool $line = true) {
    echo self::Input($list, $line);
  }

  //hidden 出力
  public static function OutputHidden(array $list = [], bool $line = true) {
    $stack = [self::TYPE => 'hidden'];
    ArrayFilter::AddMerge($stack, $list);
    self::OutputInput($stack, $line);
  }

  //実行用 hidden 出力
  public static function OutputHiddenExecute() {
    self::OutputHidden([self::NAME => 'execute', self::VALUE => Switcher::ON]);
  }

  //テキスト入力欄出力
  public static function OutputText($name, $size = 20, $placeholder = '') {
    $value = RQ::Get($name);
    Text::Printf(
      '<input type="text" name="%s" size="%d" placeholder="%s" value="%s">',
      $name, $size, $placeholder, $value
    );
  }

  //label 出力
  public static function OutputLabel($str, $for = '', bool $line = false) {
    echo self::Label($str, $for, $line);
  }

  //フッタ出力
  public static function OutputFooter(bool $line = true) {
    echo self::Footer($line);
  }

  //共通実行ヘッダタグ
  private static function GetExecute() {
    return <<<EOF
<form method="post" action="%s">
<input type="hidden" name="execute" value="on">
<input type="submit" value="%s">
EOF;
  }
}

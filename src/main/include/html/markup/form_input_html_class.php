<?php
//-- HTML 生成クラス (form/input 拡張) --//
final class FormInputHTML {
  //-- タグ --//
  const TAG = 'input';

  //-- Attribute --//
  const TYPE   = 'type';
  const NAME   = FormHTML::NAME;
  const VALUE  = 'value';
  const SIZE   = 'size';
  const HOLDER = 'placeholder';
  const SRC    = 'src';

  //生成
  public static function Generate($type, array $list = [], bool $line = false) {
    $stack = [self::TYPE => $type];
    ArrayFilter::AddMerge($stack, $list);
    return HTML::TagHeader(self::TAG, $stack, $line);
  }

  //hidden 生成
  public static function Hidden(array $list = [], bool $line = true) {
    return self::Generate('hidden', $list, $line);
  }

  //実行用 hidden 生成
  public static function Execute() {
    return self::Hidden([self::NAME => 'execute', self::VALUE => Switcher::ON]);
  }

  //submit 生成
  public static function Submit(array $list = [], bool $line = true) {
    return self::Generate('submit', $list, $line);
  }

  //テキスト入力欄生成
  public static function Text(array $list = [], bool $line = false) {
    return self::Generate(OptionFormType::TEXT, $list, $line);
  }

  //ID付きテキスト入力欄生成
  public static function TextID($id, array $list = [], bool $line = false) {
    $stack = [HTML::ID => $id, self::NAME => $id];
    ArrayFilter::AddMerge($stack, $list);
    return self::Text($stack, $line);
  }

  //radio 出力
  public static function OutputRadio(array $list = [], bool $line = false) {
    echo self::Generate(OptionFormType::RADIO, $list, $line);
  }

  //checkbox 出力
  public static function OutputCheckbox(array $list = [], bool $line = false) {
    echo self::Generate(OptionFormType::CHECKBOX, $list, $line);
  }

  //hidden 出力
  public static function OutputHidden(array $list = [], bool $line = true) {
    echo self::Hidden($list, $line);
  }

  //実行用 hidden 出力
  public static function OutputExecute() {
    echo self::Execute();
  }

  //テキスト入力欄出力
  public static function OutputText(array $list = [], bool $line = false) {
    echo self::Text($list, $line);
  }

  //ID付きテキスト入力欄出力
  public static function OutputTextID($id, array $list = [], bool $line = false) {
    echo self::TextID($id, $list, $line);
  }

  //image 出力
  public static function OutputImage($src, $name, array $list = [], bool $line = true) {
    $stack = [self::NAME => $name, self::SRC => $src];
    ArrayFilter::AddMerge($stack, $list);
    echo self::Generate('image', $stack, $line);
  }
}

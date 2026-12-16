<?php
//-- HTML 生成クラス (テスト拡張) --//
final class DevHTML {
  //リクエストロード
  public static function LoadRequest() {
    RQ::Fetch()->ParsePostOn('execute');
  }

  //実行判定
  public static function IsExecute() {
    return RQ::Fetch()->execute;
  }

  //配役テストヘッダ出力
  public static function OutputRoleTestHeader($title, $url) {
    HTML::OutputHeader($title, 'test/role', true);
    FormHTML::OutputExecute($url);

    $id_u = 'user_count';
    $id_t = 'try_count';
    foreach ([$id_u => 20, $id_t => 100] as $key => $value) {
      RQ::Fetch()->ParsePostInt($key);
      $$key = RQ::Get($key) > 0 ? RQ::Get($key) : $value;
    }

    $stack = [
      TestMessage::ROLE_USER  => $id_u,
      TestMessage::ROLE_COUNT => $id_t
    ];
    foreach ($stack as $name => $id) {
      $text_list = [FormInputHTML::SIZE => 2, FormInputHTML::VALUE => $$id];
      FormHTML::OutputLabel($name, $id);
      FormInputHTML::OutputTextID($id, $text_list, true);
    }
    Text::d();
  }

  //ラジオ型フォーム出力
  public static function OutputRadio($id, $name, $value, $checked, $label) {
    $list = [
      HTML::ID             => $id,
      FormInputHTML::NAME  => $name,
      FormInputHTML::VALUE => $value
    ];
    if (true === $checked) {
      $list['checked'] = null;
    }

    FormInputHTML::OutputRadio($list);
    FormHTML::OutputLabel($label, $id, true);
  }

  //チェックボックス型フォーム出力
  public static function OutputCheckbox($id, $name, $label, $checked = false) {
    $list = [
      HTML::ID             => $id,
      FormInputHTML::NAME  => $name,
      FormInputHTML::VALUE => Switcher::ON
    ];
    if (true === $checked) {
      $list['checked'] = null;
    }

    FormInputHTML::OutputCheckbox($list);
    FormHTML::OutputLabel($label, $id, true);
  }

  //テキスト型フォーム出力
  public static function OutputText($id, $name, $value) {
    $list = [
      HTML::ID             => $id,
      FormInputHTML::NAME  => $name,
      FormInputHTML::SIZE  => 4,
      FormInputHTML::VALUE => $value
    ];
    FormInputHTML::OutputText($list, true);
  }
}

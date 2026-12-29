<?php
//-- HTML 生成クラス (OptionForm 拡張) --//
final class OptionFormHTML {
  //村作成オプションフォーム出力
  public static function Output(Option $filter, $class, $str) {
    $list  = ($class != '') ? [HTML::CSS => $class] : [];
    $label = FormHTML::Label($filter->GetCaption() . Message::COLON, $filter->name);

    TableHTML::OutputTrHeader($list, true);
    TableHTML::OutputTd($label, [HTML::CSS => 'title']);
    TableHTML::OutputTd($str);
    TableHTML::OutputTrFooter();
  }

  //境界線出力
  public static function OutputSeparator() {
    TableHTML::OutputTr(TableHTML::Td('<hr>', [TableHTML::ATTR_COL => 2]), line: true);
  }

  //表示制御リンク出力
  public static function OutputToggle($group, $name) {
    $js_format = "toggle_option_display('%s', %s)";
    $url       = 'javascript:void(0)';

    $list_on   = [HTML::ID => $group . '_on', HTML::CSS => $group];
    $list_off  = [HTML::ID => $group . '_off'];
    $js_on     = sprintf($js_format, $group, Switcher::OK);
    $js_off    = sprintf($js_format, $group, Switcher::NG);
    $label_on  = FormHTML::LabelClick($name, $js_on);
    $label_off = FormHTML::LabelClick($name, $js_off);
    $link_on   = LinkHTML::Generate($url, OptionMessage::TOGGLE_OFF);
    $link_off  = LinkHTML::Generate($url, OptionMessage::TOGGLE_ON);

    TableHTML::OutputTrHeader($list_on, true);
    TableHTML::OutputTd($label_on, [HTML::CSS => 'title']);
    TableHTML::OutputTd($link_on,  [HTML::ON  => $js_on]);
    TableHTML::OutputTrFooter();

    TableHTML::OutputTrHeader($list_off, true);
    TableHTML::OutputTd($label_off, [HTML::CSS => 'title']);
    TableHTML::OutputTd($link_off,  [HTML::ON  => $js_off]);
    TableHTML::OutputTrFooter();
  }

  //JavaScript 出力
  public static function OutputJavaScript(array $list) {
    JavaScriptHTML::OutputHeader();
    foreach ($list as $code) {
      Text::Output($code);
    }
    JavaScriptHTML::OutputFooter();
  }

  //チェックボックス生成
  public static function GenerateCheckbox(OptionCheckbox $filter, $type, $footer) {
    return sprintf(self::GetCheckbox(),
      $type, $filter->name, $filter->form_name, $filter->form_value,
      FormHTML::Checked($filter->value), $footer
    );
  }

  //テキストボックス生成
  public static function GenerateTextbox(OptionText $filter) {
    $size = sprintf('%s_input', $filter->name);
    $str  = $filter->GetExplain();
    if (RoomOptionManager::IsChange()) {
      $name        = Text::ParsePop($filter->name);
      $placeholder = '';
      $value       = DB::$ROOM->$name;
    } else {
      $placeholder = $filter->GetPlaceholder();
      $value       = null;
    }

    return sprintf(self::GetTextbox(),
      $filter->type, $filter->name, $filter->name, RoomConfig::$$size,
      $placeholder, $value,
      isset($str) ? SpanHTML::GenerateCSS($str, 'explain') : ''
    );
  }

  //テキストボックス(チェック付き用)生成
  public static function GenerateTextCheckbox(OptionTextCheckbox $filter) {
    if (RoomOptionManager::IsChange()) {
      $placeholder = '';
      $value       = $filter->input_value;
    } else {
      $placeholder = $filter->GetPlaceholder();
      $value       = null;
    }

    return sprintf(self::GetTextCheckbox(),
      OptionFormType::TEXT, $filter->name, $filter->GetTextSize(),
      $placeholder, $value, Message::SPACER, $filter->GetExplain()
    );
  }

  //テキストボックス(制限付き用)生成
  public static function GenerateLimitedCheckbox(OptionLimitedCheckbox $filter) {
    return sprintf(self::GetLimitedCheckbox(),
      Text::ConvertLine($filter->GetExplain()), Message::SPACER, OptionFormType::TEXT,
      $filter->name, $filter->GetLimitedCount(), $filter->GetLimitedFormCaption()
    );
  }

  //テキストボックス生成 (リアルタイム制用)
  public static function GenerateRealtime(Option_real_time $filter, $day, $night) {
    return sprintf(self::GetRealTime(),
      Text::ConvertLine($filter->GetExplain()), Message::SPACER,
      OptionMessage::REALTIME_DAY,   Message::COLON, OptionFormType::TEXT,
      $filter->name, $day,   Message::MINUTE,
      OptionMessage::REALTIME_NIGHT, Message::COLON, OptionFormType::TEXT,
      $filter->name, $night, Message::MINUTE
    );
  }

  //セレクタ生成
  public static function GenerateSelector(OptionSelector $filter, $str) {
    return sprintf(self::GetSelector(),
      $filter->name, $filter->form_name, $filter->on_change, $filter->label,
      $str, Text::ConvertLine($filter->GetExplain())
    );
  }

  //セレクタ個別項目生成
  public static function GenerateSelectorOption($code, $selected, $label) {
    return Text::Format(self::GetSelectorOption(), $code, $selected, $label);
  }

  //チェックボックスタグ
  public static function GetCheckbox() {
    return '<input type="%s" id="%s" name="%s" value="%s"%s> <span class="explain">%s</span>';
  }

  //テキストボックスタグ
  private static function GetTextbox() {
    return '<input type="%s" id="%s" name="%s" size="%d" placeholder="%s" value="%s">%s';
  }

  //テキストボックスタグ(チェックボックス付き用)
  private static function GetTextCheckbox() {
    return '<input type="%s" name="%s_input" size="%d" placeholder="%s" value="%s">%s%s';
  }

  //テキストボックスタグ(制限付き用)
  private static function GetLimitedCheckbox() {
    return '%s%s(<input type="%s" name="%s_count" size="2" maxlength="2" value="%d">%s)';
  }

  //テキストボックスタグ(リアルタイム制用)
  private static function GetRealTime() {
    return '%s%s(' .
      '%s%s<input type="%s" name="%s_day" size="2" maxlength="2" value="%d">%s ' .
      '%s%s<input type="%s" name="%s_night" size="2" maxlength="2" value="%d">%s)';
  }

  //セレクタタグ
  private static function GetSelector() {
    return <<<EOF
<select id="%s" name="%s"%s>
<optgroup label="%s">
%s</optgroup>
</select>
<span class="explain">(%s)</span>
EOF;
  }

  //セレクタ個別項目タグ
  private static function GetSelectorOption() {
    return '  <option value="%s"%s>%s</option>';
  }
}

<?php
//-- HTML 生成クラス (index 拡張) --//
final class IndexHTML {
  //出力
  public static function Output() {
    self::OutputHeader();
    self::OutputMenu();
    self::OutputBody();
    self::OutputFooter();
  }

  //ヘッダ出力
  private static function OutputHeader() {
    HTML::OutputHeader(ServerConfig::TITLE . ServerConfig::COMMENT, 'index');
    JavaScriptHTML::Output('index');
    JavaScriptHTML::Output('room_manager');
    HTML::OutputBodyHeader();
    if (ServerConfig::BACK_PAGE != '') {
      LinkHTML::Output(ServerConfig::BACK_PAGE, Message::BACK, true);
    }
    LinkHTML::Output('./', self::GenerateHeaderImage());
    DivHTML::Output(ServerConfig::COMMENT, [HTML::CSS => 'comment']);
    JavaScriptHTML::OutputNoscript(TopPageMessage::CAUTION_JAVASCRIPT);
  }

  //ヘッダ画像生成
  private static function GenerateHeaderImage() {
    $path  = 'img/title/top.jpg';
    $title = ImageHTML::GenerateTitle(TopPageMessage::TITLE, TopPageMessage::TITLE);
    $css   = '';
    return ImageHTML::Generate($path, $title, $css);
  }

  //メニュー出力
  private static function OutputMenu() {
    TableHTML::OutputHeader([HTML::ID => 'main'], tr: true);
    TableHTML::OutputTdHeader();
    include('top/menu.html');
    self::OutputMenuLink();
    self::OutputAddMenuLink();
    TableHTML::OutputTdFooter();
  }

  //メニュー交流リンク出力
  private static function OutputMenuLink() {
    if (count(MenuConfig::$list) < 1) {
      return;
    }

    self::OutputMenuLinkHeader(TopPageMessage::MENU_COMMUNICATION);
    self::OutputMenuLinkList(MenuConfig::$list);
    ListHTML::OutputFooter();
  }

  //メニュー外部リンク出力
  private static function OutputAddMenuLink() {
    if (count(MenuConfig::$add_list) < 1) {
      return;
    }

    self::OutputMenuLinkHeader(TopPageMessage::MENU_OUTER);
    foreach (MenuConfig::$add_list as $group => $list) {
      self::OutputAddMenuLinkHeader($group);
      self::OutputMenuLinkList($list);
      ListHTML::OutputFooter();
    }
    ListHTML::OutputFooter();
  }

  //メニューリンクヘッダ出力
  private static function OutputMenuLinkHeader(string $str) {
    DivHTML::Output($str, [HTML::CSS => 'menu']);
    ListHTML::OutputHeader(line: true);
  }

  //メニューリンクリスト出力
  private static function OutputMenuLinkList(array $list) {
    $attribute = [HTML::CSS => 'menu-link'];
    foreach ($list as $name => $url) {
      ListHTML::OutputLi(LinkHTML::Generate($url, $name), $attribute, true, '  ');
    }
  }

  //メニュー外部リンクヘッダ出力
  private static function OutputAddMenuLinkHeader(string $str) {
    ListHTML::OutputHeader([HTML::CSS => 'submenu', HTML::ON => 'fold_menu(this)'], true);

    $url = LinkHTML::Generate('javascript:void(0)', '▼' . $str);
    ListHTML::OutputLi($url, [HTML::CSS => 'menu-name'], true, '  ');
  }

  //メイン情報出力
  private static function OutputBody() {
    TableHTML::OutputTdHeader();
    self::OutputField(TopPageMessage::INFORMATION, 'information', 'top/information.html');
    self::OutputNotice();
    self::OutputField(TopPageMessage::GAME_LIST,   'game-list',   'room_manager.php');
    if (false === TopPageConfig::DISABLE_SHARED_SERVER) {
      InfoHTML::OutputSharedRoomList(true);
    }
    self::OutputBBS();
    self::OutputCreateRoom();
    TableHTML::OutputTdFooter();
    TableHTML::OutputFooter(tr: true);
  }

  //一覧出力
  private static function OutputField($title, $class, $file) {
    HTML::OutputFieldsetHeader($title);
    DivHTML::OutputHeader([HTML::CSS => $class]);
    include($file);
    DivHTML::OutputFooter();
    HTML::OutputFieldsetFooter();
  }

  //警告メッセージ出力
  private static function OutputNotice() {
    JinrouAdmin::OutputNoticeMessage();
  }

  //掲示板情報出力
  private static function OutputBBS() {
    if (BBSConfig::DISABLE) {
      return;
    }

    if (! ExternalLinkBuilder::IsConnect(BBSConfig::RAW_URL)) {
      $title = sprintf(TopPageMessage::BBS_TITLE, BBSConfig::VIEW_URL, BBSConfig::THREAD);
      ExternalLinkBuilder::OutputTimeOut($title, BBSConfig::RAW_URL);
      return;
    }

    //スレッド情報を取得
    $url  = sprintf('%s%sl%dn', BBSConfig::RAW_URL, BBSConfig::THREAD, BBSConfig::SIZE);
    $data = @file_get_contents($url);
    if ($data == '') {
      return;
    }

    $format = self::GetBBS();
    $str = '';
    $str_stack = Text::Parse(Encoder::Convert($data, BBSConfig::ENCODE), Text::LF);
    array_pop($str_stack);
    foreach ($str_stack as $res_stack) {
      $res = Text::Parse($res_stack, '<>');
      $str .= sprintf($format, $res[0], $res[1], $res[3], $res[6], $res[4]);
    }
    $title = sprintf(TopPageMessage::BBS_TITLE, BBSConfig::VIEW_URL, BBSConfig::THREAD);
    ExternalLinkBuilder::Output($title, $str);
  }

  //村作成フォーム出力
  private static function OutputCreateRoom() {
    HTML::OutputFieldsetHeader(TopPageMessage::CREATE_ROOM);
    RoomEntry::Output();
    HTML::OutputFieldsetFooter();
  }

  //フッター出力
  private static function OutputFooter() {
    if (ServerConfig::ADMIN) {
      $str = sprintf(Text::BRLF . 'Founded by: %s', ServerConfig::ADMIN);
    } else {
      $str = '';
    }

    DivHTML::OutputHeader([HTML::ID => 'footer'], true);
    Text::Printf('Powered by %s %s from %s%s',
      ScriptInfo::PACKAGE, ScriptInfo::VERSION, ScriptInfo::DEVELOPER, $str
    );
    DivHTML::OutputFooter();
    HTML::OutputFooter();
  }

  //掲示板タグ
  private static function GetBBS() {
    return <<<EOF
<dt>%s : <span>%s</span> : %s ID : %s</dt>
<dd>%s</dd>
EOF;
  }
}

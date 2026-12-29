<?php
//-- HTML 生成クラス (frame 拡張) --//
final class FrameHTML {
  //-- タグ --//
  const TAG   = 'frameset';
  const FRAME = 'frame';

  //-- Attribute --//
  const COLS = 'cols';
  const ROWS = 'rows';
  const NAME = 'name';
  const SRC  = 'src';

  //ヘッダ出力
  public static function OutputHeader($title) {
    Text::Printf(self::GetHeader(), ServerConfig::ENCODE, $title);
  }

  //Frameset 出力 (縦分割)
  public static function OutputCol(array $list) {
    self::OutputSet(self::COLS, $list);
  }

  //Frameset 出力 (横分割)
  public static function OutputRow(array $list) {
    self::OutputSet(self::ROWS, $list);
  }

  //Frame 出力
  public static function OutputSrc(array $list) {
    foreach ($list as $name => $src) {
      echo HTML::TagHeader(self::FRAME, [self::NAME => $name, self::SRC => $src], true);
    }
  }

  //フッタ出力
  public static function OutputFooter() {
    printf(self::GetFooter(), Message::NO_FRAME);
  }

  //Frameset 出力
  private static function OutputSet(string $name, array $list) {
    $stack = [$name => ArrayFilter::Concat($list, ', ')];
    ArrayFilter::AddMerge($stack, self::GetAttribute());
    echo HTML::TagHeader(self::TAG, $stack, true);
  }

  //Frameset 共通 attribute 取得
  private static function GetAttribute() {
    return [
      'border'		=> 1,
      'frameborder'	=> 1,
      'framespacing'	=> 1,
      'bordercolor'	=> '#C0C0C0'
    ];
  }

  //ヘッダタグ
  private static function GetHeader() {
    return <<<EOF
<!DOCTYPE html>
<html lang="ja">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=%s">
<title>%s</title>
</head>
EOF;
  }

  //フッタタグ
  private static function GetFooter() {
    return <<<EOF
<noframes>
<body>
%s
</body>
</noframes>
</frameset>
</html>
EOF;
  }
}

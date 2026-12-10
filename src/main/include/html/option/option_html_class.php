<?php
//-- HTML 生成クラス (Option 拡張) --//
final class OptionHTML {
  //ゲームオプション画像出力
  public static function OutputImage($image) {
    $str = self::Generate([OptionMessage::GAME_OPTION, $image]);
    DivHTML::Output($str, [HTML::CSS => 'game-option']);
  }

  //村用オプション説明メッセージ生成
  public static function GenerateRoomCaption($image, $url, $caption, $explain) {
    $link = LinkHTML::Generate('info/' . $url, $caption);
    $str  = self::Generate([$image, $link, $explain]);
    return DivHTML::Generate($str, line: true);
  }

  //テキスト生成
  private static function Generate(array $list) {
    return ArrayFilter::Concat($list, Message::COLON);
  }
}

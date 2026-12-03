<?php
//-- バージョン判定クラス --//
final class JinrouVersion {
  const TYPE     = 'type';
  const REVISION = 'revision';

  //最新判定
  public static function Newer($current, $target) {
    $current_list = self::Parse($current);
    $target_list  = self::Parse($target);

    if ($current_list[self::TYPE] != $target_list[self::TYPE]) {
      return $current_list[self::TYPE] > $target_list[self::TYPE];
    } else {
      return $current_list[self::REVISION] >= $target_list[self::REVISION];
    }
  }

  //過去判定
  public static function Older($revision) {
    $current_list = self::Parse(ServerConfig::REVISION);
    $target_list  = self::Parse($revision);

    if ($current_list[self::TYPE] != $target_list[self::TYPE]) {
      return $current_list[self::TYPE] < $target_list[self::TYPE];
    } else {
      return Number::Within($current_list[self::REVISION], 0, $target_list[self::REVISION]);
    }
  }

  //Revision パース
  private static function Parse($revision) {
    if (is_int($revision)) {
      return [self::TYPE => 1, self::REVISION => $revision];
    } else {
      return [self::TYPE => 2, self::REVISION => Text::ParsePop($revision, '#')];
    }
  }
}

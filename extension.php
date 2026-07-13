<?php

final class TitleDecodeExtension extends Minz_Extension {
  #[\Override]
  public function init(): void {
    parent::init();

    $this->registerHook(Minz_HookType::EntryBeforeInsert, [$this, 'titleDecode'], 10);
  }

  public function titleDecode(FreshRSS_Entry $entry): FreshRSS_Entry {
    $entry->_title(htmlspecialchars_decode($entry->title()));
    return $entry;
  }
}

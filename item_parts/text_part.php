<? if (strlen($arItem['FIELDS']['NAME'])): ?>
  <? if ($documentsMode): ?>
    <div class="title">
      <? if ($arDocFile['SRC']): ?>
        <a href="<?= $arDocFile['SRC'] ?>" class="dark-color document-link <?= ($bDocImage ? 'fancy' : '') ?>" data-caption="<?= $arItem['NAME']; ?>" <?= ($bDocImage ? '' : 'download') ?> target="_blank">
        <? endif; ?>
        <?= $arItem['NAME'] ?>
        <? if ($arDocFile['SRC']): ?>
        </a>
      <? endif; ?>
      <? if ($docFileSize): ?>
        <div class="file-info muted font_xs">
          <span class="file-size"><?= $docFileSize; ?></span>
          <? if ($arItem['DISPLAY_ACTIVE_FROM']): ?>
            <span class="file-date"> • <?= $arItem['DISPLAY_ACTIVE_FROM'] ?></span>
          <? endif; ?>
        </div>
      <? endif; ?>
    </div>
  <? else: ?>
    <div class="title <?= ($licensesMode && $arParams['VIEW_TYPE'] == 'table' ? '' : 'font_mlg') ?> ">
      <? if ($bDetailLink): ?>
        <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="dark-color">
        <? endif; ?>
        <?= $arItem['NAME'] ?>
        <? if ($bDetailLink): ?>
        </a>
      <? endif; ?>
      <? if ($licensesMode && $fileSize): ?>
        <? if ($arParams['VIEW_TYPE'] == 'table'): ?>
          <div class="size muted font_xs"><?= $fileSize; ?></div>
        <? else: ?>
          <span class="size muted font_xs"><?= $fileSize; ?></span>
        <? endif; ?>
      <? endif; ?>
    </div>
  <? endif; ?>
<? endif; ?>

<? if (!(($licensesMode || $documentsMode) && $arParams['VIEW_TYPE'] == 'table')): ?>
  <? include 'item_parts/additional_content.php'; ?>
<? endif; ?>

<? if ($bImage || $onlyImgPart): ?>
  <div class="image <?= ($bImage ? ' w-picture' : ' wo-picture wpi') ?>">
    <? if ($bDetailLink): ?>
      <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="shine">
      <? elseif (isset($arItem['FIELDS']['DETAIL_PICTURE'])): ?>
        <a href="<?= isset($imageDetailSrc) ? $imageDetailSrc : $imageSrc; ?>" alt="<?= ($bImage ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']) ?>" title="<?= ($bImage ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']) ?>" data-caption="<?= $arItem['NAME']; ?>" class="img-inside fancy shine">
        <? endif; ?>

        <img src="<?= \Aspro\Functions\CAsproMax::showBlankImg($imageSrc); ?>" data-src="<?= $imageSrc ?>" alt="<?= ($bImage ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']) ?>" title="<?= ($bImage ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']) ?>" class="img-responsive lazy" />

        <? if ($bDetailLink): ?>
        </a>
      <? elseif (isset($arItem['FIELDS']['DETAIL_PICTURE'])): ?>
        <? if ($licensesMode && $arParams['VIEW_TYPE'] == 'table'): ?>
          <span class="zoom_wrap colored_theme_hover_bg-el bordered rounded3 muted">
            <?= CMax::showIconSvg("zoom-arrow", SITE_TEMPLATE_PATH . '/images/svg/enlarge.svg', '', ''); ?>
          </span>
        <? endif; ?>
      </a>
    <? endif; ?>
  </div>
<? elseif ($documentsMode && $arDocFile): ?>
  <div class="file-type-icon file-type-<?= $docFileIcon ?>">
    <div class="file-icon"></div>
    <div class="file-extension"><?= strtoupper($docFileType) ?></div>
  </div>
<? endif; ?>

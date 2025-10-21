<div class=" col-md-12">
  <div class="item colored_theme_hover_bg-block <?= ($bImage ? '' : ' wti') ?> box-shadow bordered clearfix " id="<?= $this->GetEditAreaId($arItem['ID']) ?>">
    <? if ($bImage || $arDocFile): ?>
      <?= $imagePart ?>
    <? endif; ?>
    <div class="body-info">
      <?= $textPart ?>

      <? if ($bDetailLink): ?>
        <div class="link-block-more">
          <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="btn-inline sm rounded black">
            <?= GetMessage('TO_ALL') ?><i class="fa fa-angle-right"></i>
          </a>
        </div>
      <? endif; ?>

      <? if (isset($arItem['FIELDS']['DETAIL_PICTURE']) && $imagePath): ?>
        <a href="<?= $imagePath; ?>" data-caption="<?= $arItem['NAME']; ?>" class="fancy zoom_wrap colored_theme_hover_bg-el bordered rounded3 muted ">
          <?= CMax::showIconSvg("zoom-arrow", SITE_TEMPLATE_PATH . '/images/svg/enlarge.svg', '', ''); ?>
        </a>
      <? endif; ?>

      <? if ($documentsMode && $arDocFile): ?>
        <a href="<?= $arDocFile['SRC'] ?>" class="colored_theme_hover_bg-el bordered dark-color rounded3 muted <?= ($bDocImage ? 'fancy zoom_wrap' : 'download_wrap') ?>" data-caption="<?= $arItem['NAME']; ?>" <?= ($bDocImage ? '' : 'download') ?> target="_blank">
          <? if ($bDocImage): ?>
            <?= CMax::showIconSvg("zoom-arrow", SITE_TEMPLATE_PATH . '/images/svg/enlarge.svg', '', ''); ?>
          <? else: ?>
            <?= CMax::showIconSvg("download-arrow", SITE_TEMPLATE_PATH . '/images/svg/download.svg', '', ''); ?>
          <? endif; ?>
        </a>
      <? endif; ?>
    </div>
  </div>
</div>

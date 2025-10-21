<div class="item-width-261 box-shadow bordered colored_theme_hover_bg-block item-wrap col-md-<?= floor(12 / $arParams['COUNT_IN_LINE']) ?> col-sm-<?= floor(12 / round($arParams['COUNT_IN_LINE'] / 2)) ?> col-xs-12">
  <div class="item <?= ($bImage ? '' : ' wti') ?>" id="<?= $this->GetEditAreaId($arItem['ID']) ?>">
    <div class="row">
      <div class="col-md-12">
        <? if (!($bImage || $arDocFile) && !$onlyImgPart): ?>
          <div class="text"><?= $textPart ?></div>
        <? elseif ($onlyImgPart): ?>
          <?= $imagePart ?>
          <? if (strlen($arItem['FIELDS']['NAME'])): ?>
            <div class="title font_upper muted">
              <? if ($bDetailLink): ?>
                <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>">
                <? endif; ?>
                <?= $arItem['NAME'] ?>
                <? if ($bDetailLink): ?>
                </a>
              <? endif; ?>
            </div>
          <? endif; ?>
        <? else: ?>
          <?= $imagePart ?>
          <div class="text"><?= $textPart ?></div>
        <? endif; ?>
      </div>
    </div>

    <? if ($documentsMode && $arDocFile): ?>
      <a href="<?= $arDocFile['SRC'] ?>"
        class="link_absolute <?= ($bDocImage ? 'fancy' : '') ?>"
        data-caption="<?= $arItem['NAME']; ?>"
        <?= ($bDocImage ? '' : 'download') ?>
        target="_blank"></a>
    <? endif; ?>
  </div>
</div>

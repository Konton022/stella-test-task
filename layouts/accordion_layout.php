<div class="accordion-type-1">
  <div class="item item-accordion-wrapper <?= ($bImage ? '' : ' wti') ?> bordered box-shadow" id="<?= $this->GetEditAreaId($arItem['ID']) ?>">
    <div class="accordion-head accordion-close colored_theme_hover_bg-block font_md" data-toggle="collapse" data-parent="#accordion<?= $arSection['ID'] ?>" href="#accordion<?= $arItem['ID'] ?>_<?= $arSection['ID'] ?>">
      <span class="arrow_open pull-right colored_theme_hover_bg-el"></span>
      <span><?= $arItem['NAME'] ?></span>

      <? if (in_array('PAY', $arParams['PROPERTY_CODE'])): ?>
        <div class="pay">
          <? if ($arItem['DISPLAY_PROPERTIES']['PAY']['VALUE']): ?>
            <?= GetMessage('PAY_ABOUT') ?>&nbsp;<b><?= $arItem['DISPLAY_PROPERTIES']['PAY']['VALUE'] ?></b>
          <? else: ?>
            <?= GetMessage('PAY_INTERVIEWS') ?>
          <? endif; ?>
        </div>
      <? endif; ?>
    </div>

    <div id="accordion<?= $arItem['ID'] ?>_<?= $arSection['ID'] ?>" class="panel-collapse collapse">
      <div class="accordion-body">
        <div class="row">
          <? if (!$bImage): ?>
            <div class="col-md-12">
              <div class="text"><?= $textPart ?></div>
            </div>
          <? elseif ($arParams["IMAGE_POSITION"] == "right"): ?>
            <div class="col-md-9">
              <div class="text"><?= $textPart ?></div>
            </div>
            <div class="col-md-3"><?= $imagePart ?></div>
          <? else: ?>
            <div class="col-md-3"><?= $imagePart ?></div>
            <div class="col-md-9">
              <div class="text"><?= $textPart ?></div>
            </div>
          <? endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<? if ($bActiveDate): ?>
  <div class="period">
    <? if (strlen($arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE'])): ?>
      <span class="date"><?= $arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE'] ?></span>
    <? else: ?>
      <span class="date"><?= $arItem['DISPLAY_ACTIVE_FROM'] ?></span>
    <? endif; ?>
  </div>
  <? unset($arItem['DISPLAY_PROPERTIES']['PERIOD']); ?>
<? endif; ?>

<? if (strlen($arItem['FIELDS']['PREVIEW_TEXT']) || strlen($arItem['FIELDS']['DETAIL_TEXT'])): ?>
  <div class="previewtext <?= ($arParams['VIEW_TYPE'] == 'list' ? 'font_sm line-h-165' : '') ?> <?= ($arParams['VIEW_TYPE'] == 'table' ? 'font_xs' : '') ?> muted777 ">
    <? if (strlen($arItem['FIELDS']['PREVIEW_TEXT'])): ?>
      <div>
        <? if ($arItem['PREVIEW_TEXT_TYPE'] == 'text'): ?>
          <p><?= $arItem['FIELDS']['PREVIEW_TEXT'] ?></p>
        <? else: ?>
          <?= $arItem['FIELDS']['PREVIEW_TEXT'] ?>
        <? endif; ?>
      </div>
    <? endif; ?>

    <? if (strlen($arItem['FIELDS']['DETAIL_TEXT'])): ?>
      <div>
        <? if ($arItem['DETAIL_TEXT_TYPE'] == 'text'): ?>
          <p><?= $arItem['FIELDS']['DETAIL_TEXT'] ?></p>
        <? else: ?>
          <?= $arItem['FIELDS']['DETAIL_TEXT'] ?>
        <? endif; ?>
      </div>
    <? endif; ?>
  </div>
<? endif; ?>

<? if (strlen($arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']['VALUE']) && strlen($arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']['VALUE'])): ?>
  <div class="button_wrap">
    <a class="btn btn-default btn-sm" href="<?= $arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']['VALUE'] ?>" target="_blank">
      <?= $arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']['VALUE'] ?>
    </a>
  </div>
  <? unset($arItem['DISPLAY_PROPERTIES']['TITLE_BUTTON']); ?>
  <? unset($arItem['DISPLAY_PROPERTIES']['LINK_BUTTON']); ?>
<? endif; ?>

<? include 'properties.php'; ?>

<? if ($arParams['FORM'] == 'Y'): ?>
  <button class="btn btn-default" data-event="jqm" data-name="resume" data-param-id="<?= $arParams["FORM_ID"] ?>" data-autoload-POST="<?= CMax::formatJsName($arItem['NAME']); ?>" data-autohide="">
    <?= $arParams["FORM_BUTTON_TITLE"]; ?>
  </button>
<? endif; ?>

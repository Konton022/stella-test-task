<? if ($arParams['SHOW_SECTION_PREVIEW_DESCRIPTION'] == 'Y'): ?>

  <? if ($arParams['SHOW_SECTION_NAME'] != 'N'): ?>
    <? if (strlen($arSection['NAME'])): ?>
      <h3><?= $arSection['NAME'] ?></h3>
    <? endif; ?>
  <? endif; ?>

  <? if (strlen($arSection['DESCRIPTION']) && strpos($_SERVER['REQUEST_URI'], 'PAGEN') === false): ?>
    <div class="text_before_items">
      <?= $arSection['DESCRIPTION'] ?>
    </div>
    <? if ($arParams['SHOW_SECTION_DESC_DIVIDER'] == 'Y'): ?>
      <hr class="sect-divider" />
    <? endif; ?>
  <? endif; ?>
<? endif; ?>

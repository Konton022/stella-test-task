<? if ($arParams['DISPLAY_BOTTOM_PAGER']): ?>
  <? if ($arParams['ONLY_AJAX_LINK'] === 'Y'): ?>
    <div class="bottom_nav_wrapper">
      <div class="bottom_nav animate-load-state" <?= ($bIsAjax ? "style='display: none; '" : ""); ?> data-parent=".item-views" data-append=".tab-pane > .row">
      <? endif; ?>

      <?= $arResult['NAV_STRING'] ?>

      <? if ($arParams['ONLY_AJAX_LINK'] === 'Y'): ?>
      </div>
    </div>
  <? endif; ?>
<? endif; ?>

<? if ($arItem['DISPLAY_PROPERTIES']): ?>
  <div class="properties">
    <? foreach ($arItem['DISPLAY_PROPERTIES'] as $PCODE => $arProperty): ?>
      <?
      // Пропускаем определенные свойства
      if (in_array($PCODE, array('PERIOD', 'TITLE_BUTTON', 'LINK_BUTTON'))) continue;
      if ($documentsMode && $PCODE == 'DOCUMENT') continue;

      $bIconBlock = ($PCODE == 'EMAIL' || $PCODE == 'PHONE' || $PCODE == 'SITE');
      ?>

      <div class="inner-wrapper">
        <div class="property <?= ($bIconBlock ? "icon-block" : ""); ?> <?= strtolower($PCODE); ?>">
          <? if (!$bIconBlock): ?>
            <div class="title-prop font_upper muted777"><?= $arProperty['NAME'] ?></div>
          <? endif; ?>

          <div class="value darken">
            <? if (is_array($arProperty['DISPLAY_VALUE'])): ?>
              <? $val = implode('&nbsp;/&nbsp;', $arProperty['DISPLAY_VALUE']); ?>
            <? else: ?>
              <? $val = $arProperty['DISPLAY_VALUE']; ?>
            <? endif; ?>

            <? if ($PCODE == 'SITE'): ?>
              <!--noindex-->
              <a href="<?= (strpos($arProperty['VALUE'], 'http') === false ? 'http://' : '') . $arProperty['VALUE']; ?>" rel="nofollow" target="_blank" class="dark-color">
                <?= strpos($arProperty['VALUE'], '?') === false ? $arProperty['VALUE'] : explode('?', $arProperty['VALUE'])[0] ?>
              </a>
              <!--/noindex-->
            <? elseif ($PCODE == 'EMAIL'): ?>
              <a href="mailto:<?= $val ?>"><?= $val ?></a>
            <? elseif ($PCODE == 'PHONE'): ?>
              <a href="tel:<?= str_replace(array(' ', ',', '-', '(', ')'), '', $arProperty['VALUE']); ?>" class="dark-color">
                <?= $arProperty['VALUE'] ?>
              </a>
            <? else: ?>
              <?= $val ?>
            <? endif; ?>
          </div>
        </div>
      </div>
    <? endforeach; ?>
  </div>
<? endif; ?>

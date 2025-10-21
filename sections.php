<? if ($arParams['SHOW_TITLE'] == 'Y'): ?>
  <div class="title-tab-heading visible-xs"><?= $arParams["T_TITLE"]; ?></div>
<? endif; ?>

<? if ($arParams['DISPLAY_TOP_PAGER']): ?>
  <?= $arResult['NAV_STRING'] ?>
<? endif; ?>

<? if ($arParams['SHOW_TABS'] == 'Y'): ?>
  <div class="tabs">
    <div class="arrow_scroll">
      <ul class="nav nav-tabs font_upper_md">
        <? $i = 0; ?>
        <? foreach ($arResult['SECTIONS'] as $SID => $arSection): ?>
          <? if (!$SID) continue; ?>
          <li class="<?= $i++ == 0 ? 'active' : '' ?> rounded3 bordered">
            <a data-toggle="tab" href="#<?= $this->GetEditAreaId($arSection['ID']) ?>">
              <?= $arSection['NAME'] ?>
            </a>
          </li>
        <? endforeach; ?>
      </ul>
    </div>
  <? endif; ?>

  <? if (!$bIsAjax): ?>
    <div class="<?= ($arParams['SHOW_TABS'] == 'Y' ? 'tab-content' : 'group-content') ?>">
    <? endif; ?>

    <? foreach ($arResult['SECTIONS'] as $SID => $arSection): ?>
      <?
      $arSectionButtons = CIBlock::GetPanelButtons(
        $arSection['IBLOCK_ID'],
        0,
        $arSection['ID'],
        array('SESSID' => false, 'CATALOG' => true)
      );
      $this->AddEditAction($arSection['ID'], $arSectionButtons['edit']['edit_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_EDIT'));
      $this->AddDeleteAction($arSection['ID'], $arSectionButtons['edit']['delete_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
      ?>

      <? if (!$bIsAjax): ?>
        <div id="<?= $this->GetEditAreaId($arSection['ID']) ?>" class="tab-pane <?= (!$si++ || !$arSection['ID'] ? 'active' : '') ?>">

          <? include 'section_header.php'; ?>

          <? if ($arParams['VIEW_TYPE'] !== 'accordion'): ?>
            <div class="row sid items <?= ($arParams['VIEW_TYPE'] == 'table' ? 'flexbox' : '') ?><?= ($arParams['MOBILE_SCROLLED'] === 'Y' ? ' mobile-overflow mobile-margin-16 mobile-compact swipeignore' : ''); ?>">
            <? endif; ?>
          <? endif; ?>

          <? foreach ($arSection['ITEMS'] as $i => $arItem): ?>
            <? include 'item.php'; ?>
          <? endforeach; ?>

          <? if (!$bIsAjax): ?>
            <? if ($arParams['VIEW_TYPE'] !== 'accordion'): ?>
            </div>
          <? endif; ?>
        </div>
      <? endif; ?>
    <? endforeach; ?>

    <? if (!$bIsAjax): ?>
    </div>
  <? endif; ?>

  <? if ($arParams['SHOW_TABS'] == 'Y'): ?>
  </div>
<? endif; ?>

<? include 'bottom.php'; ?>

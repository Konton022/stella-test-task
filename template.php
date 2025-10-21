<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<? $this->setFrameMode(true); ?>

<?
// Подключаем инициализацию
include 'init.php';
?>

<? if ($arResult['SECTIONS']): ?>
	<? if (!$bIsAjax): ?>
		<div class="item-views items-list1 <?= ($onlyImgPart ? 'only-img' : '') ?> <?= ($documentsMode ? 'documents-mode' : ''); ?> <?= ($licensesMode ? 'licenses-mode' : ''); ?> <?= $arParams['VIEW_TYPE'] ?> <?= $arParams['VIEW_TYPE'] ?>-type-block <?= ($arParams['SHOW_TABS'] == 'Y' ? 'with_tabs' : '') ?> <?= ($arParams['IMAGE_POSITION'] ? 'image_' . $arParams['IMAGE_POSITION'] : '') ?>" data-hash="Y">
		<? endif; ?>

		<? include 'sections.php'; ?>

		<? if (!$bIsAjax): ?>
		</div>
	<? endif; ?>

	<? if ($arParams['SHOW_TABS'] == 'Y'): ?>
		<script>
			tabsHistory();
			$(document).trigger('hashchange');
		</script>
	<? endif; ?>
<? endif; ?>

<?
$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

// Подготавливаем данные элемента
$itemData = prepareItemData($arItem, $arParams, $documentsMode, $licensesMode);
extract($itemData); // создает переменные из массива

// Получаем части элемента
ob_start();
include 'item_parts/text_part.php';
$textPart = ob_get_clean();

ob_start();
include 'item_parts/image_part.php';
$imagePart = ob_get_clean();

// Выводим элемент в нужном layout
include 'item_parts/item_layout.php';

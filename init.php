<?
$onlyImgPart = isset($arParams['ONLY_IMG_MODE']) && $arParams['ONLY_IMG_MODE'] == 'Y';
$licensesMode = isset($arParams['LICENSES_MODE']) && $arParams['LICENSES_MODE'] == 'Y';
$documentsMode = isset($arParams['DOCUMENTS_MODE']) && $arParams['DOCUMENTS_MODE'] == 'Y';
$bIsAjax = isset($arParams['IS_AJAX']) && $arParams['IS_AJAX'] == true;

// Функция для получения иконки типа файла
function getFileTypeIcon($fileType) {
  $iconMap = [
    'pdf' => 'pdf',
    'doc' => 'word',
    'docx' => 'word',
    'xls' => 'excel',
    'xlsx' => 'excel',
    'zip' => 'archive',
    'rar' => 'archive',
    'jpg' => 'image',
    'jpeg' => 'image',
    'png' => 'image',
    'gif' => 'image'
  ];

  return $iconMap[strtolower($fileType)] ?? 'file';
}

// Функция для подготовки данных элемента
function prepareItemData(&$arItem, $arParams, $documentsMode, $licensesMode) {
  // Обработка изображений
  $bImage = isset($arItem['FIELDS']['PREVIEW_PICTURE']) && strlen($arItem['PREVIEW_PICTURE']['SRC']);
  $imageSrc = ($bImage ? $arItem['PREVIEW_PICTURE']['SRC'] : SITE_TEMPLATE_PATH . '/images/svg/noimage_brand.svg');
  $imageDetailSrc = ($bImage ? $arItem['DETAIL_PICTURE']['SRC'] : false);

  $imagePath = false;
  if ($imageDetailSrc) {
    $imagePath = $imageDetailSrc;
  } elseif ($bImage) {
    $imagePath = $arItem['PREVIEW_PICTURE']['SRC'];
  }

  // Обработка файлов документа
  $bActiveDate = strlen($arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE']) ||
    ($arItem['DISPLAY_ACTIVE_FROM'] && in_array('DATE_ACTIVE_FROM', $arParams['FIELD_CODE']));

  $arFile = CMax::get_file_info($arItem['FIELDS']['DETAIL_PICTURE']['ID']);
  $fileSize = CMax::filesize_format($arFile['FILE_SIZE']);

  $arDocFile = [];
  $docFileSize = $docFileType = $docFileIcon = '';
  $bDocImage = false;

  if (isset($arItem['DISPLAY_PROPERTIES']['DOCUMENT']) && $arItem['DISPLAY_PROPERTIES']['DOCUMENT']['VALUE']) {
    $arDocFile = CMax::GetFileInfo($arItem['DISPLAY_PROPERTIES']['DOCUMENT']['VALUE']);
    $docFileSize = $arDocFile['FILE_SIZE_FORMAT'];
    $docFileType = $arDocFile['TYPE'];
    $docFileIcon = getFileTypeIcon($docFileType);
    $bDocImage = in_array(strtolower($docFileType), ['jpg', 'jpeg', 'png', 'gif', 'bmp']);
  }

  $bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' &&
    (!strlen($arItem['DETAIL_TEXT']) ?
      ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);

  return [
    'bImage' => $bImage,
    'imageSrc' => $imageSrc,
    'imageDetailSrc' => $imageDetailSrc,
    'imagePath' => $imagePath,
    'bActiveDate' => $bActiveDate,
    'fileSize' => $fileSize,
    'arDocFile' => $arDocFile,
    'docFileSize' => $docFileSize,
    'docFileType' => $docFileType,
    'docFileIcon' => $docFileIcon,
    'bDocImage' => $bDocImage,
    'bDetailLink' => $bDetailLink
  ];
}

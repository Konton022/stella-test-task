<?
// Определяем какой layout использовать
switch ($arParams['VIEW_TYPE']) {
  case 'list':
    include 'layouts/list_layout.php';
    break;
  case 'table':
    include 'layouts/table_layout.php';
    break;
  case 'accordion':
    include 'layouts/accordion_layout.php';
    break;
  default:
    // По умолчанию используем list layout
    include 'layouts/list_layout.php';
    break;
}

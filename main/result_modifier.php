<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
foreach($arResult["SECTIONS"] as $key => $section){
	
	$arFilter = Array('IBLOCK_ID'=>2, 'GLOBAL_ACTIVE'=>'Y', 'SECTION_ID'=>$section["ID"]);
	$db_list = CIBlockSection::GetList(Array(), $arFilter,  false, Array("UF_IMG"), false);
	while($ar_result = $db_list->GetNext())
	{
	 
		$arResult["SECTIONS"][$key]["ITEMS"][] = $ar_result;
	}
}






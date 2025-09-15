<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<section class="gates  animate-block">
    <div class='gates__container fade-up' data-watch data-watch-once>
        <div data-tabs="992" data-tabs-animate="800" class="gates__tabs tabs">
            <nav data-tabs-titles class=" tabs__navigation">


                <? foreach ($arResult['SECTIONS'] as $keys => $arSection) {
                    $this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
                    $this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);
                    if ($keys > 3) {
                        continue;
                    }
                    ?>
                    <button id="<? echo $this->GetEditAreaId($arSection['ID']); ?>" type="button"
                            class="tabs__title <?= $key == 0 ? "_tab-active" : ""; ?>"
                            style='--icon:url(<?= SITE_TEMPLATE_PATH ?>/img/select.svg)'><? echo $arSection['NAME']; ?></button>

                    <?
                }

                ?>
            </nav>

            <div data-tabs-body class="tabs__content">

                <? foreach ($arResult['SECTIONS'] as $key => $arSection) {
                    if ($key > 3) {
                        continue;
                    } ?>
                    <div class="tabs__body">
                        <div class="tabs__body-items">
                            <? foreach ($arSection['ITEMS'] as $item => $Section) {

                                if ($item > 2) {
                                    continue;
                                }
                                ?>
                                <div class="tabs__body-item">


                                    <a href="<?= $Section["SECTION_PAGE_URL"]; ?>" class="tabs__body-content">
                                        <div class="tabs__body-img">
                                            <?
                                            $renderImage1 = CFile::ResizeImageGet($Section["UF_IMG"], array("width" => 300, "height" => 267), BX_RESIZE_IMAGE_EXACT, false);
                                            $renderImage2 = CFile::ResizeImageGet($Section["UF_IMG"], array("width" => 600, "height" => 534), BX_RESIZE_IMAGE_EXACT, false);

                                            ?>
                                            <picture>
                                                <img src="<?= $renderImage1["src"] ?>"
                                                     srcset="<?= $renderImage2["src"] ?> 2x" alt="">
                                            </picture>
                                        </div>
                                        <div class="tabs__body-title"><?= $Section["NAME"] ?></div>
                                    </a>
                                    <div class="tabs__body-info">
                                        <div class="tabs__body-bottom">
                                            <div class="tabs__body-btn">
                                                <a href="/popup-callback.php" data-popup="#callback-popup"
                                                   class="tabs__body-link">оставить заявку</a>
                                            </div>
                                            <div class="tabs__body-next">
                                                <a href="<?= $Section["SECTION_PAGE_URL"]; ?>" class="tabs__body-arrow"
                                                   style='--icon:url(<?= SITE_TEMPLATE_PATH ?>/img/arrow.svg)'></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <? } ?>
                        </div>
                    </div>
                <? } ?>

            </div>
        </div>
    </div>
</section>

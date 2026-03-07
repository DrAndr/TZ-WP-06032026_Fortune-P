<?php
/** @var $event WP_Post */
/** @var $title string */
/** @var $date_iso string */
/** @var $place string */
/** @var $lat string */
/** @var $lng string */
/** @var $date_formatted string */


?>

<tr
        class="em-row"
        data-id="<?= $event->ID; ?>"
        data-date="<?= $date_iso; ?>"
        data-title="<?= $title; ?>"
        data-place="<?= $place; ?>"
        data-lat="<?= $lat; ?>"
        data-lng="<?= $lng; ?>"
        tabindex="0"
        role="button"
        aria-label="<?= $title; ?>"
>
    <td class="em-col-title"><?= $title; ?></td>
    <td class="em-col-place"><?= $place; ?></td>
    <td class="em-col-date"><?= $date_formatted; ?></td>
</tr>

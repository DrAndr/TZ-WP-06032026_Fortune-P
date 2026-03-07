<?php
/** @var $display_date */
/** @var $place */
/** @var $lat */
/** @var $lng */
/** @var $geo_status */
?>
<table class="form-table">
    <tr>
        <th><label for="em_event_date"><?= __('Дата события', 'events-manager'); ?></label></th>
        <td>
            <input type="date" id="em_event_date" name="em_event_date"
                   value="<?= trim($display_date); ?>" class="regular-text"/>
        </td>
    </tr>
    <tr>
        <th><label for="em_event_place"><?= __('Место проведения', 'events-manager'); ?></label></th>
        <td>
            <input type="text" id="em_event_place" name="em_event_place"
                   value="<?= trim($place); ?>" class="regular-text"
                   placeholder="<?= __('Например: Москва, ул. Пушкина, 1', 'events-manager'); ?>"/>
            <p class="description"><?= __('Локация будет определена через геокодер.', 'events-manager'); ?></p>
        </td>
    </tr>
    <tr>
        <th><?= __('Координаты', 'events-manager'); ?></th>
        <td>
            <div style="display:flex;gap:10px;align-items:center">
                <input type="text" value="<?= trim($lat); ?>"
                       placeholder="<?= __('Широта', 'events-manager'); ?>"
                       class="small-text" disabled
                       style="width:120px;background:#f6f7f7;color:#555"/>
                <input type="text" value="<?= trim($lng); ?>"
                       placeholder="<?= __('Долгота', 'events-manager'); ?>"
                       class="small-text" disabled
                       style="width:120px;background:#f6f7f7;color:#555"/>
            </div>
            <?php if ($geo_status) : ?>
                <p class="description" style="margin-top:6px"><?= $geo_status; ?></p>
            <?php else : ?>
                <p class="description"><?= __('Координаты будут определены при сохранении (в виду лимита на запросы к геокодеру)', 'events-manager'); ?></p>
            <?php endif; ?>
        </td>
    </tr>
</table>
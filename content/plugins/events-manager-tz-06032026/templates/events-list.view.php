<?php
/** @var int $per_page */
/** @var array $events */
/** @var callable $event_row_builder */
?>

<div class="em-wrapper" id="em-wrapper">
    <div class="em-table-wrap">
        <table class="em-table" id="em-table">
            <thead>
            <tr>
                <th data-col="date" data-dir="" aria-sort="none">
                    <span class="em-th-label"><?= __('Дата', 'events-manager'); ?></span>
                </th>
                <th data-col="title" data-dir="" aria-sort="none">
                    <span class="em-th-label"><?= __('Событие', 'events-manager'); ?></span>
                </th>
                <th data-col="place" data-dir="" aria-sort="none">
                    <span class="em-th-label"><?= __('Место', 'events-manager'); ?></span>
                </th>
            </tr>
            </thead>
            <tbody>
            <?php

            if (!empty($events)) {
       
                foreach ($events as $event) {
                    echo $event_row_builder($event);
                }
            } else {
                echo '<tr><td colspan="3" >'
                        . __('Нет запланированных мероприятий.', 'events-manager')
                        . '</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php
/** @var int $per_page */
/** @var array $events */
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
                    $event_date = get_post_meta($event->ID, 'em_event_date', true);
                    $event_place = get_post_meta($event->ID, 'em_event_place', true);
                    ?>
                    <tr>
                        <td><?= $event_date ?></td>
                        <td><?= get_the_title($event) ?></td>
                        <td><?= $event_place ?></td>
                    </tr>
                    <?php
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

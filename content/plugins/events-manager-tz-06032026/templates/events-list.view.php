<?php
/** @var int $per_page */
/** @var array $events */
/** @var callable $event_row_builder */
?>

<div class="em-wrapper" id="em-wrapper">
    <h2 class="em-title"><?= __('Ближайшие события', 'events-manager'); ?></h2>

    <div class="em-map-sticky" id="em-map-sticky">
        <div id="em-ymap"></div>
    </div>

    <div class="em-events-section">

        <div class="em-table-wrap">
            <table class="em-table" id="em-table">
                <thead>
                <tr>
                    <th class="em-col-title em-th-sortable" data-col="title" data-dir="" aria-sort="none">
                        <span class="em-th-label"><?= __('Евент', 'events-manager'); ?></span>
                        <span class="em-sort-arrows" aria-hidden="true"><i class="em-arr em-arr-up"></i><i
                                    class="em-arr em-arr-dn"></i></span>
                    </th>
                    <th class="em-col-place em-th-sortable" data-col="place" data-dir="" aria-sort="none">
                        <span class="em-th-label"><?= __('Место', 'events-manager'); ?></span>
                        <span class="em-sort-arrows" aria-hidden="true"><i class="em-arr em-arr-up"></i><i
                                    class="em-arr em-arr-dn"></i></span>
                    </th>
                    <th class="em-col-date em-th-sortable" data-col="date" data-dir="" aria-sort="none">
                        <span class="em-th-label"><?= __('Дата', 'events-manager'); ?></span>
                        <span class="em-sort-arrows" aria-hidden="true"><i class="em-arr em-arr-up"></i><i
                                    class="em-arr em-arr-dn"></i></span>
                    </th>
                </tr>
                </thead>
                <tbody id="em-tbody">

                <?php

                if (!empty($events)) {

                    foreach ($events as $event) {
                        echo em_get_event_row($event);
                    }
                } else {
                    echo '<tr><td colspan="3" class="em-no-events">'
                            . __('Нет запланированных мероприятий.', 'events-manager')
                            . '</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </div>

        <div class="em-load-more-wrap">
            <button
                    type="button"
                    id="em-load-more"
                    class="em-btn em-btn--load-more"
                    data-offset="<?= $per_page; ?>"
                    data-per-page="<?= $per_page; ?>"
                    data-nonce="<?= wp_create_nonce('em_load_more'); ?>"
                    <?= (count($events) < $per_page) ? 'style="display:none"' : ''; ?>
            >
                <?= __('Показать больше', 'events-manager'); ?>
            </button>
            <span class="em-spinner" id="em-spinner" style="display:none;"></span>
        </div>
    </div>
</div>

<script>
	window.emData = window.emData || {};
	window.emData.ajaxUrl = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
</script>



<?php
/**
 * Timeline Item
 * @package PK_Developer
 */
$period = get_query_var( 'timeline_period', '' );
$title  = get_query_var( 'timeline_title', '' );
$org    = get_query_var( 'timeline_org', '' );
$desc   = get_query_var( 'timeline_desc', '' );
?>
<div class="timeline__card">
    <span class="timeline__dot" aria-hidden="true"></span>
    <span class="timeline__period"><?php echo esc_html( $period ); ?></span>
    <h3 class="timeline__title"><?php echo esc_html( $title ); ?></h3>
    <?php if ( $org ) : ?>
        <span class="timeline__org"><?php echo esc_html( $org ); ?></span>
    <?php endif; ?>
    <?php if ( $desc ) : ?>
        <p class="timeline__desc"><?php echo esc_html( $desc ); ?></p>
    <?php endif; ?>
</div>

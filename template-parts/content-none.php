<?php
/**
 * No Results Template
 * @package PK_Developer
 */
?>
<div class="no-results" style="text-align: center; padding: var(--space-4xl) 0;">
    <h2><?php esc_html_e( 'Nothing Found', 'pk-developer' ); ?></h2>
    <p class="text-lead"><?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Try searching or check out the links below.', 'pk-developer' ); ?></p>
    <?php get_search_form(); ?>
    <div style="margin-top: var(--space-xl);">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Go Home', 'pk-developer' ); ?></a>
    </div>
</div>

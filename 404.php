<?php
/**
 * 404 Page
 * @package PK_Developer
 */

get_header();
?>

<section class="section" style="text-align: center; min-height: 60vh; display: flex; align-items: center;">
    <div class="container">
        <p style="font-size: 8rem; font-weight: 700; color: var(--color-primary); line-height: 1; margin-bottom: var(--space-md);">404</p>
        <h1 style="margin-bottom: var(--space-md);"><?php esc_html_e( 'Page Not Found', 'pk-developer' ); ?></h1>
        <p class="text-lead" style="max-width: 500px; margin: 0 auto var(--space-xl);">
            <?php esc_html_e( 'The page you\'re looking for doesn\'t exist or has been moved. Let\'s get you back on track.', 'pk-developer' ); ?>
        </p>
        <?php get_search_form(); ?>
        <div style="margin-top: var(--space-xl); display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Go Home', 'pk-developer' ); ?></a>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'pk_project' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'View Projects', 'pk-developer' ); ?></a>
        </div>
    </div>
</section>

<?php get_footer(); ?>

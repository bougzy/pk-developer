<?php
/**
 * Template Name: Portfolio
 * @package PK_Developer
 */

get_header();

$categories = get_terms( array(
    'taxonomy'   => 'project_category',
    'hide_empty' => true,
) );

$projects = new WP_Query( array(
    'post_type'      => 'pk_project',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
) );
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'My Projects', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'A collection of WordPress and web development projects showcasing my expertise.', 'pk-developer' ); ?></p>
    </div>
</section>

<section class="section portfolio-section">
    <div class="container">
        <?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
            <div class="portfolio-filters" data-animate="fade-up" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'pk-developer' ); ?>">
                <button class="filter-btn filter-btn--active" data-filter="*" aria-pressed="true">
                    <?php esc_html_e( 'All', 'pk-developer' ); ?>
                </button>
                <?php foreach ( $categories as $cat ) : ?>
                    <button class="filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>" aria-pressed="false">
                        <?php echo esc_html( $cat->name ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="sr-announce" aria-live="polite" id="portfolio-announce"></div>

        <?php if ( $projects->have_posts() ) : ?>
            <div class="portfolio-grid">
                <?php
                while ( $projects->have_posts() ) :
                    $projects->the_post();
                    $terms   = get_the_terms( get_the_ID(), 'project_category' );
                    $slugs   = array();
                    if ( $terms && ! is_wp_error( $terms ) ) {
                        $slugs = wp_list_pluck( $terms, 'slug' );
                    }
                    ?>
                    <div class="project-item" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
                        <?php get_template_part( 'template-parts/project-card' ); ?>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <p class="text-lead" style="text-align: center;"><?php esc_html_e( 'Projects coming soon. Check back later!', 'pk-developer' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>

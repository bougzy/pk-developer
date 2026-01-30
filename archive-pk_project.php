<?php
/**
 * Projects Archive Template
 * @package PK_Developer
 */

get_header();

$categories = get_terms( array(
    'taxonomy'   => 'project_category',
    'hide_empty' => true,
) );
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'Projects', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'Browse my portfolio of WordPress and web development projects.', 'pk-developer' ); ?></p>
    </div>
</section>

<section class="section portfolio-section">
    <div class="container">
        <?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
            <div class="portfolio-filters" data-animate="fade-up" role="group" aria-label="<?php esc_attr_e( 'Filter projects', 'pk-developer' ); ?>">
                <button class="filter-btn filter-btn--active" data-filter="*" aria-pressed="true"><?php esc_html_e( 'All', 'pk-developer' ); ?></button>
                <?php foreach ( $categories as $cat ) : ?>
                    <button class="filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>" aria-pressed="false"><?php echo esc_html( $cat->name ); ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="sr-announce" aria-live="polite" id="portfolio-announce"></div>

        <?php if ( have_posts() ) : ?>
            <div class="portfolio-grid">
                <?php while ( have_posts() ) :
                    the_post();
                    $terms = get_the_terms( get_the_ID(), 'project_category' );
                    $slugs = array();
                    if ( $terms && ! is_wp_error( $terms ) ) {
                        $slugs = wp_list_pluck( $terms, 'slug' );
                    }
                    ?>
                    <div class="project-item" data-category="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
                        <?php get_template_part( 'template-parts/project-card' ); ?>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => '&larr; ' . esc_html__( 'Previous', 'pk-developer' ),
                'next_text' => esc_html__( 'Next', 'pk-developer' ) . ' &rarr;',
            ) ); ?>
        <?php else : ?>
            <p class="text-lead" style="text-align: center;"><?php esc_html_e( 'No projects found.', 'pk-developer' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>

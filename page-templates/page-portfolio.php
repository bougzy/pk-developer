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

$has_db_projects = $projects->have_posts();

// Fallback projects when database has no project CPT entries.
$fallback_projects = array(
    array(
        'title'        => 'TechVista Corporate Website',
        'excerpt'      => 'A high-performance corporate website built with a custom WordPress theme featuring dynamic service pages, team profiles, and an integrated blog with advanced filtering.',
        'categories'   => array( 'wordpress' ),
        'cat_labels'   => array( 'WordPress' ),
        'technologies' => 'WordPress, PHP, Custom Theme, REST API, GSAP',
        'url'          => '#',
        'github'       => '#',
    ),
    array(
        'title'        => 'ShopEase E-Commerce Platform',
        'excerpt'      => 'A full-featured WooCommerce store with custom product filtering, AJAX cart, Stripe/Paystack payment integration, and a personalized checkout flow optimized for conversions.',
        'categories'   => array( 'ecommerce' ),
        'cat_labels'   => array( 'E-Commerce' ),
        'technologies' => 'WordPress, WooCommerce, PHP, JavaScript, Stripe, Paystack',
        'url'          => '#',
        'github'       => '#',
    ),
    array(
        'title'        => 'TaskFlow Project Manager',
        'excerpt'      => 'A real-time project management web application with drag-and-drop Kanban boards, team collaboration features, role-based access control, and REST API integration.',
        'categories'   => array( 'full-stack', 'web-application' ),
        'cat_labels'   => array( 'Full-Stack', 'Web Application' ),
        'technologies' => 'React, Node.js, Express, MongoDB, Socket.io, REST API',
        'url'          => '#',
        'github'       => '#',
    ),
    array(
        'title'        => 'HealthHub Patient Portal',
        'excerpt'      => 'A secure patient portal for a healthcare provider featuring appointment booking, medical records access, doctor-patient messaging, and HIPAA-compliant data handling.',
        'categories'   => array( 'wordpress', 'web-application' ),
        'cat_labels'   => array( 'WordPress', 'Web Application' ),
        'technologies' => 'WordPress Multisite, PHP, MySQL, JavaScript, REST API, AJAX',
        'url'          => '#',
        'github'       => '#',
    ),
);

$fallback_cats = array(
    array( 'slug' => 'wordpress', 'name' => 'WordPress' ),
    array( 'slug' => 'ecommerce', 'name' => 'E-Commerce' ),
    array( 'slug' => 'full-stack', 'name' => 'Full-Stack' ),
    array( 'slug' => 'web-application', 'name' => 'Web Application' ),
);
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
        <?php elseif ( ! $has_db_projects ) : ?>
            <div class="portfolio-filters" data-animate="fade-up" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'pk-developer' ); ?>">
                <button class="filter-btn filter-btn--active" data-filter="*" aria-pressed="true">
                    <?php esc_html_e( 'All', 'pk-developer' ); ?>
                </button>
                <?php foreach ( $fallback_cats as $fcat ) : ?>
                    <button class="filter-btn" data-filter="<?php echo esc_attr( $fcat['slug'] ); ?>" aria-pressed="false">
                        <?php echo esc_html( $fcat['name'] ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="sr-announce" aria-live="polite" id="portfolio-announce"></div>

        <?php if ( $has_db_projects ) : ?>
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
            <div class="portfolio-grid">
                <?php foreach ( $fallback_projects as $fp ) : ?>
                    <div class="project-item" data-category="<?php echo esc_attr( implode( ' ', $fp['categories'] ) ); ?>">
                        <article class="project-card card">
                            <div class="project-card__image-wrapper">
                                <div class="project-card__placeholder">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                            </div>
                            <div class="card__body">
                                <div class="project-card__categories">
                                    <?php foreach ( $fp['cat_labels'] as $cl ) : ?>
                                        <span class="badge"><?php echo esc_html( $cl ); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <h3 class="card__title"><?php echo esc_html( $fp['title'] ); ?></h3>
                                <p class="card__text"><?php echo esc_html( $fp['excerpt'] ); ?></p>
                                <div class="tags">
                                    <?php foreach ( array_map( 'trim', explode( ',', $fp['technologies'] ) ) as $tech ) : ?>
                                        <span class="tag"><?php echo esc_html( $tech ); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>

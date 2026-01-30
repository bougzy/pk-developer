<?php
/**
 * Front Page Template
 *
 * @package PK_Developer
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero' ); ?>

<?php get_template_part( 'template-parts/stats' ); ?>

<?php get_template_part( 'template-parts/featured-services' ); ?>

<section id="portfolio" class="section" aria-label="<?php esc_attr_e( 'Featured Projects', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'Featured Projects', 'pk-developer' ); ?></h2>
            <p class="section-header__subtitle"><?php esc_html_e( 'A selection of recent work showcasing my WordPress development expertise.', 'pk-developer' ); ?></p>
        </div>
        <div class="grid grid--3">
            <?php
            $projects = new WP_Query( array(
                'post_type'      => 'pk_project',
                'posts_per_page' => 6,
                'no_found_rows'  => true,
            ) );

            if ( $projects->have_posts() ) :
                $delay = 0;
                while ( $projects->have_posts() ) :
                    $projects->the_post();
                    ?>
                    <div data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
                        <?php get_template_part( 'template-parts/project-card' ); ?>
                    </div>
                    <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
            else :
                // Fallback projects when no CPT entries exist.
                $fp_list = array(
                    array(
                        'title'        => 'TechVista Corporate Website',
                        'excerpt'      => 'A high-performance corporate website built with a custom WordPress theme featuring dynamic service pages, team profiles, and an integrated blog.',
                        'cat_labels'   => array( 'WordPress' ),
                        'technologies' => 'WordPress, PHP, Custom Theme, REST API, GSAP',
                    ),
                    array(
                        'title'        => 'ShopEase E-Commerce Platform',
                        'excerpt'      => 'A full-featured WooCommerce store with custom product filtering, AJAX cart, Stripe/Paystack payment integration, and optimized checkout flow.',
                        'cat_labels'   => array( 'E-Commerce' ),
                        'technologies' => 'WordPress, WooCommerce, PHP, JavaScript, Stripe',
                    ),
                    array(
                        'title'        => 'TaskFlow Project Manager',
                        'excerpt'      => 'A real-time project management web application with drag-and-drop Kanban boards, team collaboration, and role-based access control.',
                        'cat_labels'   => array( 'Full-Stack', 'Web Application' ),
                        'technologies' => 'React, Node.js, Express, MongoDB, Socket.io',
                    ),
                );
                $delay = 0;
                foreach ( $fp_list as $fp ) :
                    ?>
                    <div data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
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
                    <?php
                    $delay += 100;
                endforeach;
            endif;
            ?>
        </div>
        <div style="text-align: center; margin-top: var(--space-2xl);">
            <?php
            $portfolio_page = get_page_by_path( 'portfolio' );
            $portfolio_url  = $portfolio_page ? get_permalink( $portfolio_page ) : home_url( '/portfolio/' );
            ?>
            <a href="<?php echo esc_url( $portfolio_url ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'View All Projects', 'pk-developer' ); ?>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_template_part( 'template-parts/latest-posts' ); ?>

<?php
get_footer();

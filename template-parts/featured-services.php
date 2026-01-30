<?php
/**
 * Featured Services Section
 * @package PK_Developer
 */
$services = new WP_Query( array(
    'post_type'      => 'pk_service',
    'posts_per_page' => 4,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'no_found_rows'  => true,
) );
?>
<section id="services" class="section" aria-label="<?php esc_attr_e( 'Services', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'What I Do', 'pk-developer' ); ?></h2>
            <p class="section-header__subtitle"><?php esc_html_e( 'Delivering end-to-end WordPress solutions tailored to your business needs.', 'pk-developer' ); ?></p>
        </div>
        <div class="grid grid--4">
            <?php
            if ( $services->have_posts() ) :
                $delay = 0;
                while ( $services->have_posts() ) :
                    $services->the_post();
                    ?>
                    <div data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
                        <?php get_template_part( 'template-parts/service-card' ); ?>
                    </div>
                    <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
            else :
                // Fallback static services
                $fallback_services = array(
                    array( 'icon' => 'dashicons-admin-appearance', 'title' => 'Custom Theme Development', 'desc' => 'Bespoke WordPress themes built from scratch, optimized for performance and tailored to your brand.' ),
                    array( 'icon' => 'dashicons-admin-plugins', 'title' => 'Plugin Development', 'desc' => 'Custom WordPress plugins that extend functionality and integrate seamlessly with your workflow.' ),
                    array( 'icon' => 'dashicons-cart', 'title' => 'WooCommerce Solutions', 'desc' => 'Full-featured e-commerce stores with custom payment gateways, shipping, and inventory management.' ),
                    array( 'icon' => 'dashicons-performance', 'title' => 'Performance Optimization', 'desc' => 'Speed up your WordPress site to achieve 90+ PageSpeed scores and superior user experience.' ),
                );
                foreach ( $fallback_services as $index => $service ) : ?>
                    <div class="service-card" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $index * 100 ); ?>">
                        <div class="service-card__icon icon-box">
                            <span class="dashicons <?php echo esc_attr( $service['icon'] ); ?>"></span>
                        </div>
                        <h3 class="service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
                        <p class="service-card__text"><?php echo esc_html( $service['desc'] ); ?></p>
                    </div>
                <?php endforeach;
            endif;
            ?>
        </div>
        <div style="text-align: center; margin-top: var(--space-2xl);">
            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'View All Services', 'pk-developer' ); ?>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

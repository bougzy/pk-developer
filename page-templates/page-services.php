<?php
/**
 * Template Name: Services
 * @package PK_Developer
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'Services', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'End-to-end WordPress and web development solutions tailored to your business needs.', 'pk-developer' ); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php
        while ( have_posts() ) :
            the_post();
            if ( get_the_content() ) : ?>
                <div class="entry-content" style="text-align: center; max-width: 700px; margin: 0 auto var(--space-3xl);" data-animate="fade-up">
                    <?php the_content(); ?>
                </div>
            <?php endif;
        endwhile;
        ?>

        <?php
        $services = new WP_Query( array(
            'post_type'      => 'pk_service',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ) );

        if ( $services->have_posts() ) : ?>
            <div class="service-detail">
                <?php
                $delay = 0;
                while ( $services->have_posts() ) :
                    $services->the_post();
                    $icon     = get_post_meta( get_the_ID(), '_pk_service_icon', true );
                    $features = get_post_meta( get_the_ID(), '_pk_service_features', true );
                    if ( ! $icon ) $icon = 'dashicons-admin-generic';
                    ?>
                    <div class="service-card service-card--detailed" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
                        <div class="service-card__icon icon-box">
                            <span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
                        </div>
                        <h3 class="service-card__title"><?php the_title(); ?></h3>
                        <div class="service-card__text"><?php the_excerpt(); ?></div>
                        <?php if ( $features ) :
                            $feature_list = array_filter( explode( "\n", $features ) );
                            if ( ! empty( $feature_list ) ) : ?>
                                <ul class="service-features">
                                    <?php foreach ( $feature_list as $feature ) : ?>
                                        <li><?php echo esc_html( trim( $feature ) ); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <?php // Fallback static services
            $static_services = array(
                array( 'icon' => 'dashicons-admin-appearance', 'title' => 'Custom WordPress Theme Development', 'desc' => 'Bespoke, responsive WordPress themes built from scratch following WordPress Codex standards. Clean code, SEO-friendly, and optimized for performance.', 'features' => array( 'Pixel-perfect designs', 'Mobile-first responsive layouts', 'Gutenberg block support', 'Theme customizer integration', 'Cross-browser compatible' ) ),
                array( 'icon' => 'dashicons-admin-plugins', 'title' => 'WordPress Plugin Development', 'desc' => 'Custom plugins that extend WordPress functionality to meet your unique business requirements.', 'features' => array( 'Custom functionality', 'Third-party API integration', 'WordPress REST API', 'Secure and scalable code', 'Regular updates and maintenance' ) ),
                array( 'icon' => 'dashicons-cart', 'title' => 'WooCommerce E-commerce Solutions', 'desc' => 'Full-featured online stores powered by WooCommerce with custom payment gateways and shipping integrations.', 'features' => array( 'Custom product types', 'Payment gateway integration', 'Inventory management', 'Custom checkout flows', 'Order management systems' ) ),
                array( 'icon' => 'dashicons-performance', 'title' => 'Performance Optimization', 'desc' => 'Speed up your WordPress site to achieve 90+ PageSpeed scores and deliver exceptional user experience.', 'features' => array( 'Core Web Vitals optimization', 'Image optimization & lazy loading', 'Caching implementation', 'Database optimization', 'CDN setup and configuration' ) ),
                array( 'icon' => 'dashicons-shield', 'title' => 'WordPress Security & Maintenance', 'desc' => 'Protect your WordPress site with security hardening, regular updates, and proactive monitoring.', 'features' => array( 'Security audits', 'Malware removal', 'Firewall setup', 'Regular backups', 'WordPress core and plugin updates' ) ),
                array( 'icon' => 'dashicons-migrate', 'title' => 'WordPress Migration & Upgrades', 'desc' => 'Seamless migration of your website to WordPress or between hosting providers with zero downtime.', 'features' => array( 'Host-to-host migration', 'Platform migration to WordPress', 'Domain changes', 'PHP version upgrades', 'Database migration' ) ),
                array( 'icon' => 'dashicons-rest-api', 'title' => 'Headless WordPress Development', 'desc' => 'Modern headless WordPress setups using React, Next.js, or other frontend frameworks with WordPress as the CMS.', 'features' => array( 'REST API development', 'GraphQL with WPGraphQL', 'React/Next.js frontend', 'Static site generation', 'Decoupled architecture' ) ),
                array( 'icon' => 'dashicons-networking', 'title' => 'WordPress Multisite Solutions', 'desc' => 'Centrally managed WordPress multisite networks for organizations managing multiple websites.', 'features' => array( 'Network setup and configuration', 'Shared themes and plugins', 'Domain mapping', 'User role management', 'Centralized updates' ) ),
            );
            ?>
            <div class="service-detail">
                <?php foreach ( $static_services as $index => $service ) : ?>
                    <div class="service-card service-card--detailed" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $index * 100 ); ?>">
                        <div class="service-card__icon icon-box">
                            <span class="dashicons <?php echo esc_attr( $service['icon'] ); ?>"></span>
                        </div>
                        <h3 class="service-card__title"><?php echo esc_html( $service['title'] ); ?></h3>
                        <p class="service-card__text"><?php echo esc_html( $service['desc'] ); ?></p>
                        <ul class="service-features">
                            <?php foreach ( $service['features'] as $feature ) : ?>
                                <li><?php echo esc_html( $feature ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>

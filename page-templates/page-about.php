<?php
/**
 * Template Name: About
 * @package PK_Developer
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'About Me', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'WordPress Developer & Full-Stack Engineer with 6+ years of experience', 'pk-developer' ); ?></p>
    </div>
</section>

<section class="section about-intro">
    <div class="container">
        <div class="about-intro__grid">
            <div class="about-intro__image" data-animate="fade-right">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large', array( 'class' => 'about-intro__photo' ) ); ?>
                <?php endif; ?>
            </div>
            <div class="about-intro__content" data-animate="fade-left">
                <h2><?php esc_html_e( 'Who I Am', 'pk-developer' ); ?></h2>
                <div class="divider"></div>
                <div class="entry-content">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        the_content();
                    endwhile;
                    ?>
                </div>
                <?php
                $cv_file = get_theme_mod( 'pk_cv_file', '' );
                if ( $cv_file ) : ?>
                    <a href="<?php echo esc_url( $cv_file ); ?>" class="btn btn--primary" download>
                        <?php esc_html_e( 'Download CV', 'pk-developer' ); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section section--alt about-skills" aria-label="<?php esc_attr_e( 'Core Skills', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'Core Competencies', 'pk-developer' ); ?></h2>
        </div>
        <div class="grid grid--4">
            <?php
            $competencies = array(
                array( 'icon' => 'dashicons-wordpress', 'title' => 'WordPress Development', 'desc' => 'Custom themes, plugins, Gutenberg blocks, and multisite networks.' ),
                array( 'icon' => 'dashicons-editor-code', 'title' => 'Full-Stack Engineering', 'desc' => 'PHP, JavaScript, React, Node.js, REST APIs, and database design.' ),
                array( 'icon' => 'dashicons-cart', 'title' => 'E-Commerce', 'desc' => 'WooCommerce stores, payment gateways, and custom checkout flows.' ),
                array( 'icon' => 'dashicons-performance', 'title' => 'Performance', 'desc' => 'PageSpeed optimization, caching, CDN setup, and Core Web Vitals.' ),
            );
            foreach ( $competencies as $index => $item ) : ?>
                <div class="service-card" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $index * 100 ); ?>">
                    <div class="service-card__icon icon-box">
                        <span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
                    </div>
                    <h3 class="service-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
                    <p class="service-card__text"><?php echo esc_html( $item['desc'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section about-timeline" aria-label="<?php esc_attr_e( 'Experience Timeline', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'Experience & Education', 'pk-developer' ); ?></h2>
        </div>
        <div class="timeline">
            <?php
            $timeline = array(
                array(
                    'period' => '2020 — Present',
                    'title'  => 'Senior WordPress Developer',
                    'org'    => 'Freelance / Independent Consultant',
                    'desc'   => 'Leading end-to-end WordPress projects including custom theme and plugin development, WooCommerce solutions, performance optimization, and headless WordPress implementations for clients worldwide.',
                ),
                array(
                    'period' => '2018 — 2020',
                    'title'  => 'WordPress Developer',
                    'org'    => 'Digital Agency',
                    'desc'   => 'Developed custom WordPress themes and plugins for corporate clients. Built WooCommerce stores, implemented multisite networks, and achieved 90+ PageSpeed scores consistently.',
                ),
                array(
                    'period' => '2017 — 2018',
                    'title'  => 'Junior Web Developer',
                    'org'    => 'Web Development Studio',
                    'desc'   => 'Started professional career building responsive websites using WordPress, HTML, CSS, JavaScript, and PHP. Gained foundational experience in web development best practices.',
                ),
                array(
                    'period' => '2013 — 2017',
                    'title'  => 'Bachelor of Science in Computer Science',
                    'org'    => 'University',
                    'desc'   => 'Studied computer science with focus on software engineering, database systems, and web technologies. Graduated with honors.',
                ),
            );
            foreach ( $timeline as $index => $item ) : ?>
                <div class="timeline__item" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $index * 100 ); ?>">
                    <?php
                    set_query_var( 'timeline_period', $item['period'] );
                    set_query_var( 'timeline_title', $item['title'] );
                    set_query_var( 'timeline_org', $item['org'] );
                    set_query_var( 'timeline_desc', $item['desc'] );
                    get_template_part( 'template-parts/timeline-item' );
                    ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>

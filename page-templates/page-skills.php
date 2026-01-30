<?php
/**
 * Template Name: Skills & Technologies
 * @package PK_Developer
 */

get_header();

$skill_categories = array(
    'WordPress Core' => array(
        array( 'name' => 'Custom Theme Development', 'level' => 95 ),
        array( 'name' => 'Plugin Development', 'level' => 90 ),
        array( 'name' => 'WooCommerce', 'level' => 90 ),
        array( 'name' => 'Gutenberg / Block Editor', 'level' => 85 ),
        array( 'name' => 'WordPress REST API', 'level' => 88 ),
        array( 'name' => 'Multisite Networks', 'level' => 80 ),
    ),
    'Programming Languages' => array(
        array( 'name' => 'PHP', 'level' => 92 ),
        array( 'name' => 'JavaScript (ES6+)', 'level' => 88 ),
        array( 'name' => 'TypeScript', 'level' => 78 ),
        array( 'name' => 'Python', 'level' => 70 ),
        array( 'name' => 'SQL', 'level' => 85 ),
    ),
    'Frontend Technologies' => array(
        array( 'name' => 'HTML5 / CSS3', 'level' => 95 ),
        array( 'name' => 'React', 'level' => 85 ),
        array( 'name' => 'Next.js', 'level' => 78 ),
        array( 'name' => 'Tailwind CSS', 'level' => 82 ),
        array( 'name' => 'SASS / SCSS', 'level' => 90 ),
    ),
    'Backend & DevOps' => array(
        array( 'name' => 'Node.js', 'level' => 80 ),
        array( 'name' => 'MySQL / MariaDB', 'level' => 85 ),
        array( 'name' => 'Git / GitHub', 'level' => 90 ),
        array( 'name' => 'Docker', 'level' => 72 ),
        array( 'name' => 'Linux / Server Admin', 'level' => 78 ),
        array( 'name' => 'CI/CD Pipelines', 'level' => 75 ),
    ),
);

$technologies = array(
    'Platforms' => array( 'WordPress', 'WooCommerce', 'Shopify', 'AWS', 'DigitalOcean' ),
    'Tools' => array( 'VS Code', 'PHPStorm', 'Figma', 'Postman', 'Webpack', 'Vite' ),
    'Testing' => array( 'PHPUnit', 'Jest', 'Cypress', 'WP_UnitTestCase' ),
    'Hosting' => array( 'Kinsta', 'WP Engine', 'Cloudways', 'Vercel', 'Netlify' ),
);
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'Skills & Technologies', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'A comprehensive overview of my technical expertise and the tools I use.', 'pk-developer' ); ?></p>
    </div>
</section>

<section class="section skills-section">
    <div class="container">
        <?php foreach ( $skill_categories as $category => $skills ) : ?>
            <div class="skills-group" data-animate="fade-up">
                <h2 class="skills-group__title"><?php echo esc_html( $category ); ?></h2>
                <div class="skills-group__bars">
                    <?php foreach ( $skills as $skill ) :
                        set_query_var( 'skill_name', $skill['name'] );
                        set_query_var( 'skill_level', $skill['level'] );
                        get_template_part( 'template-parts/skill-bar' );
                    endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--alt tech-section" aria-label="<?php esc_attr_e( 'Technologies', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'Technologies & Tools', 'pk-developer' ); ?></h2>
        </div>
        <div class="grid grid--2" style="gap: var(--space-3xl);">
            <?php foreach ( $technologies as $group_name => $items ) : ?>
                <div class="tech-group" data-animate="fade-up">
                    <h3 class="tech-group__title"><?php echo esc_html( $group_name ); ?></h3>
                    <div class="tags" style="gap: var(--space-sm);">
                        <?php foreach ( $items as $item ) : ?>
                            <span class="tag"><?php echo esc_html( $item ); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>

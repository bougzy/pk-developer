<?php
/**
 * Single Project Template
 * @package PK_Developer
 */

get_header();

while ( have_posts() ) :
    the_post();

    $project_url  = get_post_meta( get_the_ID(), '_pk_project_url', true );
    $github_url   = get_post_meta( get_the_ID(), '_pk_project_github', true );
    $client       = get_post_meta( get_the_ID(), '_pk_project_client', true );
    $date         = get_post_meta( get_the_ID(), '_pk_project_date', true );
    $technologies = get_post_meta( get_the_ID(), '_pk_project_technologies', true );
    $terms        = get_the_terms( get_the_ID(), 'project_category' );
?>

<section class="page-hero">
    <div class="container">
        <?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
            <div style="margin-bottom: var(--space-md);">
                <?php foreach ( $terms as $term ) : ?>
                    <span class="badge"><?php echo esc_html( $term->name ); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
        <?php if ( has_excerpt() ) : ?>
            <p class="page-hero__subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
        <?php endif; ?>
    </div>
</section>

<article class="section project-single" id="post-<?php the_ID(); ?>">
    <div class="container container--narrow">

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="project-single__hero-image" data-animate="fade-up">
                <?php the_post_thumbnail( 'large', array(
                    'class' => 'project-single__image',
                ) ); ?>
            </div>
        <?php endif; ?>

        <!-- Meta bar -->
        <div class="project-single__meta" data-animate="fade-up">
            <?php if ( $client ) : ?>
                <div class="project-single__meta-item">
                    <strong><?php esc_html_e( 'Client', 'pk-developer' ); ?></strong>
                    <span><?php echo esc_html( $client ); ?></span>
                </div>
            <?php endif; ?>
            <?php if ( $date ) : ?>
                <div class="project-single__meta-item">
                    <strong><?php esc_html_e( 'Completed', 'pk-developer' ); ?></strong>
                    <span><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ); ?></span>
                </div>
            <?php endif; ?>
            <?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
                <div class="project-single__meta-item">
                    <strong><?php esc_html_e( 'Category', 'pk-developer' ); ?></strong>
                    <span><?php echo esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ( $technologies ) : ?>
            <div class="project-single__tech" data-animate="fade-up">
                <strong><?php esc_html_e( 'Technologies Used:', 'pk-developer' ); ?></strong>
                <div class="tags">
                    <?php
                    $tech_list = array_map( 'trim', explode( ',', $technologies ) );
                    foreach ( $tech_list as $tech ) : ?>
                        <span class="tag"><?php echo esc_html( $tech ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Content -->
        <div class="entry-content" data-animate="fade-up">
            <?php the_content(); ?>
        </div>

        <!-- Action buttons -->
        <?php if ( $project_url || $github_url ) : ?>
            <div class="project-single__actions" data-animate="fade-up">
                <?php if ( $project_url ) : ?>
                    <a href="<?php echo esc_url( $project_url ); ?>" class="btn btn--primary" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e( 'Visit Live Site', 'pk-developer' ); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                <?php endif; ?>
                <?php if ( $github_url ) : ?>
                    <a href="<?php echo esc_url( $github_url ); ?>" class="btn btn--outline" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e( 'View on GitHub', 'pk-developer' ); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Project navigation -->
        <nav class="project-single__nav" aria-label="<?php esc_attr_e( 'Project navigation', 'pk-developer' ); ?>">
            <?php
            $prev = get_previous_post();
            $next = get_next_post();
            ?>
            <?php if ( $prev ) : ?>
                <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="project-single__nav-link project-single__nav-link--prev">
                    <span class="project-single__nav-label">&larr; <?php esc_html_e( 'Previous Project', 'pk-developer' ); ?></span>
                    <span class="project-single__nav-title"><?php echo esc_html( $prev->post_title ); ?></span>
                </a>
            <?php endif; ?>
            <?php if ( $next ) : ?>
                <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="project-single__nav-link project-single__nav-link--next">
                    <span class="project-single__nav-label"><?php esc_html_e( 'Next Project', 'pk-developer' ); ?> &rarr;</span>
                    <span class="project-single__nav-title"><?php echo esc_html( $next->post_title ); ?></span>
                </a>
            <?php endif; ?>
        </nav>

    </div>
</article>

<?php endwhile; ?>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>

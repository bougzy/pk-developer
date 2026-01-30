<?php
/**
 * Project Card
 * @package PK_Developer
 */

$project_url    = get_post_meta( get_the_ID(), '_pk_project_url', true );
$github_url     = get_post_meta( get_the_ID(), '_pk_project_github', true );
$technologies   = get_post_meta( get_the_ID(), '_pk_project_technologies', true );
$terms          = get_the_terms( get_the_ID(), 'project_category' );
?>
<article class="project-card card">
    <div class="project-card__image-wrapper">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'pk-portfolio-thumb', array(
                'class'   => 'project-card__image card__image',
                'loading' => 'lazy',
            ) ); ?>
        <?php else : ?>
            <div class="project-card__placeholder">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
        <?php endif; ?>
        <div class="project-card__overlay">
            <a href="<?php the_permalink(); ?>" class="btn btn--primary btn--sm"><?php esc_html_e( 'View Details', 'pk-developer' ); ?></a>
            <?php if ( $project_url ) : ?>
                <a href="<?php echo esc_url( $project_url ); ?>" class="btn btn--ghost btn--sm" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Live Site', 'pk-developer' ); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card__body">
        <?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
            <div class="project-card__categories">
                <?php foreach ( $terms as $term ) : ?>
                    <span class="badge"><?php echo esc_html( $term->name ); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <h3 class="card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
        <?php if ( $technologies ) : ?>
            <div class="tags">
                <?php
                $tech_list = array_map( 'trim', explode( ',', $technologies ) );
                foreach ( $tech_list as $tech ) : ?>
                    <span class="tag"><?php echo esc_html( $tech ); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</article>

<?php
/**
 * Blog Post Card (Archive)
 * @package PK_Developer
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card card' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" class="blog-card__image-link">
            <?php the_post_thumbnail( 'pk-blog-thumb', array(
                'class'   => 'card__image',
                'loading' => 'lazy',
            ) ); ?>
        </a>
    <?php endif; ?>
    <div class="card__body">
        <div class="blog-card__meta card__meta">
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
            <?php
            $categories = get_the_category();
            if ( $categories ) : ?>
                <span class="badge"><?php echo esc_html( $categories[0]->name ); ?></span>
            <?php endif; ?>
        </div>
        <h2 class="card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
        <a href="<?php the_permalink(); ?>" class="card__link" aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'pk-developer' ), get_the_title() ) ); ?>">
            <?php esc_html_e( 'Read More', 'pk-developer' ); ?>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>

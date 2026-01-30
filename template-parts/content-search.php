<?php
/**
 * Search Result Item
 * @package PK_Developer
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result' ); ?>>
    <div class="search-result__type badge badge--accent"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></div>
    <h2 class="search-result__title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <p class="search-result__url"><?php echo esc_url( get_permalink() ); ?></p>
    <p class="search-result__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
</article>

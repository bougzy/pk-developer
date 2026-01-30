<?php
/**
 * Single Blog Post Content
 * @package PK_Developer
 */

$word_count   = str_word_count( wp_strip_all_tags( get_the_content() ) );
$reading_time = max( 1, ceil( $word_count / 200 ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="single-post__hero">
            <?php the_post_thumbnail( 'large', array( 'class' => 'single-post__image' ) ); ?>
        </div>
    <?php endif; ?>

    <div class="single-post__meta">
        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
        <span class="single-post__separator">&middot;</span>
        <span><?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $reading_time, 'pk-developer' ), $reading_time ) ); ?></span>
        <span class="single-post__separator">&middot;</span>
        <span><?php esc_html_e( 'By', 'pk-developer' ); ?> <?php the_author(); ?></span>
    </div>

    <?php
    $categories = get_the_category();
    if ( $categories ) : ?>
        <div class="single-post__categories">
            <?php foreach ( $categories as $cat ) : ?>
                <a href="<?php echo esc_url( get_category_link( $cat ) ); ?>" class="badge"><?php echo esc_html( $cat->name ); ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>

    <?php
    $tags = get_the_tags();
    if ( $tags ) : ?>
        <div class="single-post__tags">
            <strong><?php esc_html_e( 'Tags:', 'pk-developer' ); ?></strong>
            <div class="tags">
                <?php foreach ( $tags as $tag ) : ?>
                    <a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="tag"><?php echo esc_html( $tag->name ); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Author bio -->
    <div class="author-box">
        <div class="author-box__avatar">
            <?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
        </div>
        <div class="author-box__content">
            <h3 class="author-box__name"><?php the_author(); ?></h3>
            <?php if ( get_the_author_meta( 'description' ) ) : ?>
                <p class="author-box__bio"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Post navigation -->
    <?php
    the_post_navigation( array(
        'prev_text' => '<span class="nav-label">&larr; ' . esc_html__( 'Previous Post', 'pk-developer' ) . '</span><span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-label">' . esc_html__( 'Next Post', 'pk-developer' ) . ' &rarr;</span><span class="nav-title">%title</span>',
    ) );
    ?>
</article>

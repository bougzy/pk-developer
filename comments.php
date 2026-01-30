<?php
/**
 * Comments Template
 * @package PK_Developer
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        <h2 class="comments-area__title">
            <?php
            $count = get_comments_number();
            printf(
                esc_html( _n( '%d Comment', '%d Comments', $count, 'pk-developer' ) ),
                intval( $count )
            );
            ?>
        </h2>

        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <nav class="comment-navigation" aria-label="<?php esc_attr_e( 'Comment navigation', 'pk-developer' ); ?>">
                <div class="nav-links">
                    <?php previous_comments_link( '&larr; ' . esc_html__( 'Older Comments', 'pk-developer' ) ); ?>
                    <?php next_comments_link( esc_html__( 'Newer Comments', 'pk-developer' ) . ' &rarr;' ); ?>
                </div>
            </nav>
        <?php endif; ?>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
            ) );
            ?>
        </ol>
    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'pk-developer' ); ?></p>
    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'        => esc_html__( 'Leave a Comment', 'pk-developer' ),
        'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'  => '</h3>',
        'comment_notes_before' => '',
        'label_submit'       => esc_html__( 'Post Comment', 'pk-developer' ),
        'class_submit'       => 'btn btn--primary',
    ) );
    ?>
</div>

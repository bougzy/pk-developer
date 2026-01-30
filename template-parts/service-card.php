<?php
/**
 * Service Card
 * @package PK_Developer
 */
$icon = get_post_meta( get_the_ID(), '_pk_service_icon', true );
if ( ! $icon ) {
    $icon = 'dashicons-admin-generic';
}
?>
<div class="service-card">
    <div class="service-card__icon icon-box">
        <span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
    </div>
    <h3 class="service-card__title"><?php the_title(); ?></h3>
    <p class="service-card__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
    <a href="<?php the_permalink(); ?>" class="card__link">
        <?php esc_html_e( 'Learn More', 'pk-developer' ); ?>
        <span aria-hidden="true">&rarr;</span>
    </a>
</div>

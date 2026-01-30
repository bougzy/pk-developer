<?php
/**
 * Stats Counter Section
 * @package PK_Developer
 */
$stats = array();
for ( $i = 1; $i <= 4; $i++ ) {
    $number = get_theme_mod( "pk_stat_{$i}_number", '' );
    $label  = get_theme_mod( "pk_stat_{$i}_label", '' );
    if ( $number && $label ) {
        $stats[] = array( 'number' => $number, 'label' => $label );
    }
}
if ( empty( $stats ) ) {
    $stats = array(
        array( 'number' => '50+', 'label' => 'Projects Completed' ),
        array( 'number' => '30+', 'label' => 'Happy Clients' ),
        array( 'number' => '6+', 'label' => 'Years Experience' ),
        array( 'number' => '95+', 'label' => 'PageSpeed Score' ),
    );
}
?>
<section class="stats section--alt" aria-label="<?php esc_attr_e( 'Statistics', 'pk-developer' ); ?>">
    <div class="container">
        <div class="stats__grid">
            <?php foreach ( $stats as $index => $stat ) : ?>
                <div class="stats__item" data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $index * 100 ); ?>">
                    <span class="stats__number" data-count="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $stat['number'] ) ); ?>" data-suffix="<?php echo esc_attr( preg_replace( '/[0-9]/', '', $stat['number'] ) ); ?>">
                        <?php echo esc_html( $stat['number'] ); ?>
                    </span>
                    <span class="stats__label"><?php echo esc_html( $stat['label'] ); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

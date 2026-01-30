<?php
/**
 * Skill Bar
 * @package PK_Developer
 */
$name  = get_query_var( 'skill_name', '' );
$level = get_query_var( 'skill_level', 0 );
$id    = 'skill-' . sanitize_title( $name );
?>
<div class="skill-bar">
    <div class="skill-bar__header">
        <span class="skill-bar__name" id="<?php echo esc_attr( $id ); ?>-label"><?php echo esc_html( $name ); ?></span>
        <span class="skill-bar__percent"><?php echo esc_html( $level ); ?>%</span>
    </div>
    <div class="skill-bar__track" role="progressbar" aria-valuenow="<?php echo esc_attr( $level ); ?>" aria-valuemin="0" aria-valuemax="100" aria-labelledby="<?php echo esc_attr( $id ); ?>-label">
        <div class="skill-bar__fill" data-level="<?php echo esc_attr( $level ); ?>"></div>
    </div>
</div>

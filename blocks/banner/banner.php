<?php 
    $titulo = get_field('titulo');
    $description = get_field( 'description' );
    $cta = get_field('cta');
    $imagen = get_field( 'imagen' )['url'] ?? '';
    $id_bloque = get_field( 'id_bloque' );
?>
<section class="block-banner" style="background-image:url(<?php echo esc_url($imagen);?>);" id="<?php echo wp_kses_post($id_bloque);?>">
    <div class="container">
        <div class="content" <?php animation('fade-in-bottom', 250);?>>
            <?php 
                insert_acf($titulo, 'h2');
                echo wp_kses_post($description);
                insert_button($cta, '', 'white-transparent');
            ?>
        </div>
    </div>
</section>
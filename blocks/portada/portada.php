<?php 
 $texto = get_field( 'texto' );
 $titulo = get_field( 'titulo' );
 $texto2 = get_field( 'texto2' );
 $link = get_field( 'cta' );
 $bg = get_the_post_thumbnail_url();
 $id_bloque = get_field( 'id_bloque' );
?>
<section class="hero" style="background-image:url(<?php echo $bg;?>);" id="<?php echo wp_kses_post($id_bloque);?>">
    <div class="container">
        <div class="hero-content fade-in-bottom" >
            <?php 
            insert_acf($texto, 'span');
            insert_acf($titulo, 'h1');
            insert_textarea($texto2);
            ?>
            <?php insert_button($link, '3', 'icon white-transparent', ''); ?>
        </div>
    </div>
</section>
<?php 

$titulo = get_field( 'titulo' );
$text = get_field( 'text' );
$link = get_field( 'cta' );
$imagen = get_field( 'imagen' );
$id_bloque = get_field( 'id_bloque' );
?>



<section class="block-conoceme" id="<?php echo wp_kses_post($id_bloque);?>">
    <div class="container row">
        <div class="col-sm-6 col-12">
            <div class="content" <?php animation('fade-in-bottom', 200);?>>
                <div class="title-block">
                    <div class="title">
                        <?php insert_acf($titulo, 'h2'); ?>
                    </div>
                  
                </div>
             
                <?php echo $text; ?>
                <?php insert_button($link, '', 'black-transparent'); ?>

            </div>
        </div>
        <div class="col-sm-6 col-12 col-img">
            <div class="image" <?php animation('fade-in-bottom', 200);?>>
                <?php insert_image($imagen); ?>
            </div>
        </div>
    </div>
</section>
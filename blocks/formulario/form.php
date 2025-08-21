<?php 
    $titulo = get_field('titulo');
    $texto = get_field('texto');
    $imagen = get_field('imagen');
    $id_bloque = get_field( 'id_bloque' );
?>



<section class="block-form p-relative scroll-margin" id="<?php echo wp_kses_post($id_bloque);?>">

        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-12" <?php animation('fade-in-bottom', 200);?>>
                     <div class="title-block">
                        <div class="title">
                                <?php insert_acf($titulo, 'h2'); ?>
                        </div>
                    </div>
                    <div class="content">
                        <?php echo wp_kses_post($texto); ?>
                    </div>
                    <?php
                    $flexibleContentPath = dirname(__FILE__) . '/flexible-content/';
                    if ( have_rows( 'formulario' ) ) :
                        while ( have_rows( 'formulario' ) ) :
                        the_row();
                        $layout = get_row_layout();
                        $file = ( $flexibleContentPath . str_replace( '_', '-', $layout) . '.php' );
                        if ( file_exists( $file ) ) {
                            include( $file );
                        }
                        endwhile;
                    endif; ?>
                </div>
                <div class="col-sm-6 col-12">
                    <div class="image" <?php animation('fade-in-top', 250);?>>
                        <?php echo insert_image($imagen); ?>
                    </div>
                </div>
            </div>

        </div>
 
</section>
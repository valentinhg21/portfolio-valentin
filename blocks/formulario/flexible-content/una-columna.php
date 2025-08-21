<?php 
$texto = get_field( 'texto' );
$current_page_slug = get_post_field( 'post_name', get_queried_object_id() );
$id = get_field( 'id' );
$asunto = get_field('asunto');

?>

<div class="row mt-lg-4 mt-2">
    <div class="col-12">
        <form 
        class="form form-dark <?php echo $current_page_slug;?>" 
        data-destinatario="<?php echo get_field( 'destinatario' );?>" 
        data-asunto="<?php echo $asunto?>"
        >
            <?php
            $flexibleContentPath = dirname(__FILE__) . '/form-content/';
            if ( have_rows( 'formulario_content' ) ) :
                while ( have_rows( 'formulario_content' ) ) :
                the_row();
                $layout = get_row_layout();
                $file = ( $flexibleContentPath . str_replace( '_', '-', $layout) . '.php' );
                if ( file_exists( $file ) ) {
                    include( $file );
                }
                endwhile;
            endif; ?>
        </form>
    </div>
</div>


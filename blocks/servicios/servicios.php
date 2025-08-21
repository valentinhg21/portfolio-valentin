<?php 
$titulo = get_field('titulo');
$descripcion = get_field('descripcion');
$i = 1;
$iTrans = 1;
$id_bloque = get_field( 'id_bloque' );
?>

<section class="block-servicios" id="<?php echo wp_kses_post($id_bloque);?>">
    <div class="hidden">   
        <div class="container">
            <div class="title-block two-columns">
                <div class="title" <?php animation('slide-in-left', 100);?>>
                    <?php insert_acf($titulo, 'h2'); ?>
                </div>
                <div class="texto" <?php animation('slide-in-right', 200);?>>
                    <?php echo $descripcion;?>
                </div>
            </div>
            <div class="row">
                <?php if ( have_rows( 'items' ) ) : ?>
                    <?php while ( have_rows( 'items' ) ) :
                        the_row(); ?>
                        <div class="col-sm-4 col-12">
                            <div class="card" <?php animation('slide-in-right', 150 * $iTrans++);?>>
                                <div class="content">
                                    
                                    <span>0<?php echo $i++; ?></span>
                                    <?php 
                                        $titulo = get_sub_field( 'titulo' ); 
                                        $texto = get_sub_field('texto');
                                        insert_acf($titulo, 'h3');
                                        insert_acf($texto, 'p');
                                    ?>
                            
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
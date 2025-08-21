
<?php 
$titulo = get_field( 'titulo' );
$texto = get_field( 'texto' );
$posts = get_field( 'proyectos' );
$id_bloque = get_field( 'id_bloque' );
?>

<section class="block-projects" id="<?php echo wp_kses_post($id_bloque);?>">
    <div class="container">
        <div class="title-block two-columns">
            <div class="title" <?php animation('fade-in-left', 100);?>>
                <?php insert_acf($titulo, 'h2'); ?>
            </div>
            <div class="texto" <?php animation('fade-in-left', 200);?>>
           
                <?php echo wp_kses_post( $texto ) ?>
            </div>
        </div>

    </div>
    <div class="container-fluid">
        <div class="swiper swiper-projects">
            <div class="swiper-wrapper">
                <?php
                $posts = get_field('proyectos');
                if ($posts) : ?>
                <?php $count = 1; ?>
                <?php $countTrans = 1; ?>
                <?php foreach ($posts as $post) : ?>
                    <?php setup_postdata($post); ?>
                    <?php
                    $ID = $post->ID;
                    $title = get_field('titulo', $ID);
                    $link = get_field('link', $ID);
                    $cat = get_field('categoria', $ID);
                    ?>
                    <div class="swiper-slide" <?php animation('fade-in-bottom', 100 * $countTrans++);?>>
                        <a href="<?php echo esc_url($link); ?>" class="card" aria-label="Proyecto <?php echo esc_html($title); ?>" target="_blank">
                            <div class="content">
                            <div class="content-head" style="order: 1;">
                                <div class="number">
                         
                                <?php echo esc_html($count++); ?>
                                </div>
                            </div>
                            <div class="content-title" style="order: 2;">
                                <?php insert_acf($title, 'h3'); ?>
                                <?php insert_acf($cat, 'p'); ?>
                            </div>
                            <div class="content-image" style="order: 3;">
                                <?php echo get_the_post_thumbnail($ID, 'large'); ?>
                            </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
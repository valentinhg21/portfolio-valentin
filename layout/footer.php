<footer>
    <div class="hidden">
        <div class="container">
            <nav class="row">
                <div class="col-sm-4 col-12">
                    <div class="logo">
                        <?php display_custom_logo(); ?>
                    </div>
                </div>
                <div class="col-sm-8 col-12 p-relative">
                    <?php 
                        if (has_nav_menu('main-footer')) {
                            wp_nav_menu(array(
                                'theme_location' => 'main-footer',
                                'menu' => '',
                                'menu_class' => 'menu-main',
                                'menu_id' => '',
                                'container_class' => '',
                                'walker' => new Walker_Zetenta_Menu_Footer()
                            ));
                        }   
                    ?>
                </div>
                <div class="col-12">
                    <div class="copy">
                        <?php $year = date("Y");?>
                        <p>
                            <a href="<?php echo get_home_url();?>" aria-label="Valentín Gutiérrez todos los derechos reservados">©<?php echo $year;?> Valentín Gutiérrez todos los derechos reservados</a>
                        </p>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</footer>
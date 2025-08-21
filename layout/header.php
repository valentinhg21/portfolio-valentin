<header>
    <nav class="container navbar">
        <div class="logo">
            <?php display_custom_logo(); ?>
        </div>
        <?php 
                if (has_nav_menu('main-menu')) {
                    wp_nav_menu(array(
                        'theme_location' => 'main-menu',
                        'menu' => '',
                        'menu_class' => 'menu',
                        'menu_id' => 'menu-menu',
                        'container_class' => 'menu__container',
                        'walker' => new Walker_Zetenta_Menu()
                    ));
                }
            ?>
        <div class="d-none-md">
            <div class="actions-mobile">
                <div class="hamburger hamburger--slider">
                    <div class="hamburger-box">
                    <div class="hamburger-inner"></div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
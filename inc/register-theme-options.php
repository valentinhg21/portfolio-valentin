<?php 



if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Opciones',
        'menu_title'    => 'Mi tema',
        'menu_slug'     => 'general',
        'capability'    => 'edit_posts',
        'redirect'      => false,
        'position'   => 80
    ));
 }




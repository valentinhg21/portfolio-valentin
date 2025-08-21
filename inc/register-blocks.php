<?php

$blocks = array(
    'portada',
    'servicios',
    'conoceme',
    'banner',
    'projects',
    'formulario'
);



function tt3child_register_acf_blocks() {
    global $blocks;
    foreach ($blocks as $block) {
        register_block_type(
            get_template_directory() . '/blocks/' . $block
        );
    }
  
}

// Registra todos los bloques al inicializar WordPress
add_action('init', 'tt3child_register_acf_blocks');

// Define una categoría personalizada para tus bloques
function register_custom_categories($categories) {
    return array_merge(
        $categories,
        array(
            array(
                'slug' => 'plenohotels',
                'title' => __('Pleno Hotels', 'Pleno Hotels'),
            ),
            array(
                'slug' => 'hotel',
                'title' => __('Hotel', 'Hotel'),
            ),
            array(
                'slug' => 'texto',
                'title' => __('texto', 'Texto'),
            )
        )
    );
}
add_action('block_categories_all', 'register_custom_categories', 10, 2);

// Permitir todos los bloques ACF
function allow_acf_blocks() {
    $permitir_bloques = array();
    global $blocks;


    foreach ($blocks as $block) {
        $permitir_bloques[] = 'acf/' . $block;
    }


    

    return $permitir_bloques;
}
add_filter('allowed_block_types_all', 'allow_acf_blocks');
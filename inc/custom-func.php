<?php 

function insert_download_button($acf, $title = '') {
    if ($acf) {
        $svg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M8 10L7.64645 10.3536L8 10.7071L8.35355 10.3536L8 10ZM8.5 1C8.5 0.723858 8.27614 0.5 8 0.5C7.72386 0.5 7.5 0.723858 7.5 1L8.5 1ZM2.64645 5.35355L7.64645 10.3536L8.35355 9.64645L3.35355 4.64645L2.64645 5.35355ZM8.35355 10.3536L13.3536 5.35355L12.6464 4.64645L7.64645 9.64645L8.35355 10.3536ZM8.5 10L8.5 1L7.5 1L7.5 10L8.5 10Z" fill="currentColor"/>
        <path d="M1 12L1 13C1 14.1046 1.89543 15 3 15L13 15C14.1046 15 15 14.1046 15 13V12" stroke="currentColor"/>
        </svg>';
        $url = esc_url($acf['url']);
        echo '<a class="btn btn-icon btn-red-transparent-icon" href="' . $url . '" download>' . $svg .'<span>' . $title . '</span></a>';
    }
    return '';
}

function insert_textarea($acf, $tag = 'p'){
    $cont = 1;
    $text_area_arr = explode("\n", $acf);
    $text_area_arr = array_map('trim', $text_area_arr);
    foreach ($text_area_arr as &$valor) {
        if($valor != ''){
            echo('<' . $tag . '>' . $valor . '</' . $tag . '>');
        }
    }
}

do_action( 'after_setup_theme', 'insert_textarea' );
function insert_button($acf, $mt, $classBtn, $icon=''){
    if($mt === ''){
        $mt = 3;
    }
    if($classBtn === ''){
        $classBtn = '';
    }

    if ( $acf ):
        $link_url = esc_url($acf['url']);
        $link_title = esc_html($acf['title']);
        $link_target = esc_attr($acf['target'] ? $acf['target'] : '_self');
        $buttonHTML = "<div class='button__container mt-sm-{$mt} mt-2'>";
        $buttonHTML .= "<a class='btn {$classBtn}' href='{$link_url}' target='{$link_target}'>{$icon}{$link_title}</a>";
        $buttonHTML .= "</div>";
        echo($buttonHTML);
    endif;

}

do_action( 'after_setup_theme', 'insert_button' );

function insert_image($acf, $size = false){
    if(!$size || $size === ''){
        $size = 1024;
    }
    if ( $acf ):
    $url = esc_url($acf['url']);
    $alt = esc_attr($acf['alt']);
    $size_type = 'large';
    $width = $acf['sizes'][ $size_type . '-width' ];
    $height = $acf['sizes'][ $size_type . '-height' ];
    $imageHTML = "<img loading='lazy' width='{$width}'" . img_responsive($acf['id'],"thumb-{$size}","{$size}px") . " 'height='{$height}' alt='{$alt}' />";
    echo $imageHTML;
    endif;
}

do_action( 'after_setup_theme', 'insert_image' );

function insert_slug($id = ''){
    if(empty($id)){
        return get_post_field( 'post_name', get_post());
    }else{
        return get_post_field( 'post_name', get_post($id));
    }

}

do_action( 'after_setup_theme', 'insert_slug' );


function insert_acf($acf, $tag, $class = ''){
    if($class === ''){
        $class = "";
    }else{
        $class = "class='{$class}'";
    }
    if ( $acf ):
        if($tag === ''):
            $HTML = $acf;
            echo $HTML;
        else:
            $HTML = "<{$tag} $class>";
            $HTML .= $acf;
            $HTML .= "</$tag>";
            echo $HTML;
        endif;
    endif;
}

do_action( 'after_setup_theme', 'insert_afc' );

function sanitizeString($cadena){
        $originales = 'ÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèéêëìíîïðñòóôõöøùúûýýþÿ';
        $modificadas = 'aaaaaaaceeeeiiiidnoooooouuuuybsaaaaaaaceeeeiiiidnoooooouuuyyby';
        $cadena = utf8_decode($cadena);
        $cadena = strtr($cadena, utf8_decode($originales), $modificadas);
        $cadena = str_replace(" ", "-", $cadena);
        return utf8_encode($cadena);
}
do_action( 'after_setup_theme', 'sanitizeString' );


function animation($animation = "fade-in-bottom", $delay = 400){
    $attr = "data-transition='$animation' data-delay='$delay' style='opacity: 0'";

    echo $attr;
}

do_action( 'after_setup_theme', 'add_animation' );

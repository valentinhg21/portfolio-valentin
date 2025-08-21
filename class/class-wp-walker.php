<?php 



class Walker_Zetenta_Menu extends Walker_Nav_menu {
    public function start_lvl(&$output, $depth = 0, $args = array()) {
        // Ajusta la clase 'sub-menu' y la clase 'menu-depth-{depth}' al submenú
        $indent = str_repeat("\t", $depth);
        $submenu_class = ($depth > 0) ? 'dropdown-child menu-depth-' . $depth : 'dropdown-menu';
        $output .= "\n$indent<div class=\"$submenu_class\"><ul>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        // Ajusta la salida del elemento según el nivel de profundidad
        $indent = ($depth > 0 ? str_repeat("\t", $depth) : '');
        $classes = array();
        $classes[] = 'link__container menu-item-' . $item->ID;
        // Agrega la clase 'menu-depth-{depth}' al elemento
        $classes[] = 'link__container menu-depth-' . $depth;

        // Agrega la clase 'custom-menu-item' al li principal del dropdown
        if (in_array('menu-item-has-children', $item->classes, true)) {
            $classes[] = ($depth === 1) ? 'link__container link-child' : 'link__container dropdown';
        }

        $output .= $indent . '<li id="menu-item-' . $item->ID . '" class="' . implode(' ', $classes) . '">';

        // Ajusta el enlace según el nivel de profundidad
        $atts = array(
            'title'  => !empty($item->title) ? $item->title : '',
            'target' => !empty($item->target) ? $item->target : '',
            'rel'    => !empty($item->xfn) ? $item->xfn : '',
            'href'   => !empty($item->url) ? esc_url($item->url) : ''
        );

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
            }
        }

        $item_output = $args->before;

        if ($args->walker->has_children) {
            if ($depth !== 1) {
                $item_output .= '<div class="drop-btn"><a href="' . esc_url($item->url) . '">' . $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after . '</a><i class="fa-solid fa-chevron-down"></i></div>';
            } else {
                $item_output .= '<a href="' . esc_url($item->url) . '" class="dropdown-button">' . $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after . '<i class="fa-solid fa-arrow-right-long"></i></a>';
            }
        } else {
            $item_output .= '<a' . $attributes . '>' . $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after . '</a>';
        }

        $item_output .= $args->after;
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}









class Walker_Zetenta_Menu_Footer extends Walker_Nav_menu {

    function start_lvl(&$output, $depth = 0, $args = null) {
        $submenu = ($depth > 0) ? ' sub-menu' : '';
        $output .= "<div class='dropdown-menu'>";
        $output .= "<ul>";
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $object = $item->object;
        $type = $item->type;
        $title = $item->title;
        $description = $item->description;
        $permalink = $item->url;
        $active_class = '';
    
        if (is_array($item->classes) && in_array('current-menu-item', $item->classes)) {
            $active_class = 'active';
        }
    
        // Obtén la instancia de Walker_Nav_Menu desde $args, asegurándote de que es un objeto
        $walker = is_object($args) && property_exists($args, 'walker') ? $args->walker : null;
    
        // Verifica si la función has_children está presente en $walker y es callable
        if ($walker && is_callable(array($walker, 'has_children')) && $walker->has_children($item)) {
            if ($depth !== 1) {
                $output .= "";
                $output .= "<li class='link__container dropdown  $active_class " . implode(" ", (array)$item->classes) . "'>";
                if ($permalink === '#' || $permalink === '') {
                    $output .= '<a href="javascript:void(0)" class="link__container">';
                } else {
                    $output .= '<a  href="' . esc_url($permalink) . '" class="link__container">';
                }
                $output .= $title;
                $output .= '</a>';
            } 
            else {
                $output .= "";
                $output .= "<li class='link__container dropdown-child $active_class " . implode(" ", (array)$item->classes) . "'>";
                if ($permalink === '#' || $permalink === '') {
                    $output .= '<a href="javascript:void(0)" class="link__container">';
                } else {
                    $output .= '<a  href="' . esc_url($permalink) . '" class="link__container">';
                }
                $output .= $title;
                $output .= '</a>';
            }
        } else {
            $output .= "<li class='link__container $active_class  " . implode(" ", (array)$item->classes) . "'>";
            $output .= '<a href="' . esc_url($permalink) . '" class="">';
            $output .= $title;
            $output .= '</a>';
        }
    }

}



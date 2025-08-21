<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="google-site-verification" content="9MNDb5ioK748C9XGvVU-455QhFGEtXe-Xkx-RdDIb4k" />
  <?php global $post; ?>
  <?php if (defined('WPSEO_VERSION') && class_exists('WPSEO_Frontend')): ?>
      <?php else: ?>
        <title>
          <?php 
          // Fallback si Yoast no está activo
            if (is_front_page() || is_home()) {
              echo get_bloginfo('name') . ' – ' . get_bloginfo('description');
            } else {
              wp_title('', true, 'right');
            }
            ?>
        </title>

  <?php endif; ?>

  <?php if ( $head = get_field( 'head', 'options', false ) ) : ?>
    <?php echo $head; ?>
  <?php endif;?>
  <?php wp_head(); ?>
</head>
<body class="theme" style="<?php echo is_page('Agencias') ? 'overflow-x: hidden;' : ""; ?>">
  <?php if ( $body = get_field( 'body', 'options', false ) ) : ?>
    <?php echo $body; ?>
  <?php endif;?>
  <?php $header_class = (function_exists('is_shop') && is_shop()) ? 'header-shop' : '';?>
  <?php if(is_front_page() || is_home()): ?>
      <?php require_once('layout/header.php');  ?>
    <?php else: ?>
        <?php require_once('layout/header.php');  ?>
  <?php endif; ?>

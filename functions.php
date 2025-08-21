<?php 
define('ROOT', get_template_directory_uri());
define('CSS', ROOT . '/dist/css' );
define('JS', ROOT . '/dist/js');
define('LIB', ROOT . '/lib');
define('BLOCK', ROOT . '/blocks');
require_once ('inc/performance/performance.php');
require_once ('inc/login/login.php');
require_once ('class/class-tgm-plugin-activation.php');
require_once ('class/requerid-plugins.php');
require_once ('class/class-wp-walker.php');
require_once ('inc/register-menus.php');
require_once ('inc/register-theme.php');
require_once ('inc/register-blocks.php');
require_once ('inc/custom-func.php');
require_once ('inc/register-scripts-style.php');
require_once ('inc/register-form.php');
require_once ('inc/register-theme-options.php');
require_once ('inc/register-sync-acf.php');




<?php
/**
 * Document head and site header (v2 design).
 *
 * @package Intellea
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?> prefix="og: https://ogp.me/ns#">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
<?php
iv2_head_assets();
wp_head();
?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();
iv2_header();
?>
<main id="main" class="main">

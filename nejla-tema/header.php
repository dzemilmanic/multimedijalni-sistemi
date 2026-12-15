<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="topbar"><div class="wrap">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
  <nav class="menu"><?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false)); ?></nav>
  <button class="toggle" aria-label="Otvori panel" aria-expanded="false">&#9776;</button>
</div></header>
<aside class="panel">
  <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false)); ?>
  <?php dynamic_sidebar('panel'); ?>
</aside>
<?php $front = is_front_page() || is_home(); ?>
<section class="hero<?php echo $front ? '' : ' small'; ?>" style="background-image:url('<?php echo esc_url(get_header_image()); ?>')">
  <h1><?php
    if ($front) bloginfo('name');
    elseif (is_singular()) single_post_title();
    elseif (is_search()) echo 'Rezultati pretrage';
    elseif (is_404()) echo 'Stranica nije pronađena';
    else the_archive_title();
  ?></h1>
  <?php if ($front) : ?><a class="down" href="#content" aria-label="Na sadržaj">&#8964;</a><?php endif; ?>
</section>

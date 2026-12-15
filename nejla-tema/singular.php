<?php get_header(); ?>
<div id="content" class="wrap layout">
  <main>
    <?php while (have_posts()) : the_post(); ?>
      <p><a href="<?php echo esc_url(home_url('/')); ?>">Početna</a> / <?php the_title(); ?></p>
      <article <?php post_class('entry'); ?>>
        <?php if (is_single()) nt_meta(); ?>
        <?php the_post_thumbnail('large'); the_content(); wp_link_pages(); ?>
      </article>
      <?php if (is_single()) the_post_navigation(); ?>
      <?php if (comments_open() || get_comments_number()) comments_template(); ?>
    <?php endwhile; ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>

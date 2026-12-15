<?php get_header(); ?>
<div id="content" class="wrap layout">
  <main>
    <?php if (have_posts()) : ?>
      <div class="cards">
      <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('card'); ?>>
          <?php the_post_thumbnail('medium_large'); ?>
          <?php nt_meta(); ?>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php the_excerpt(); ?>
          <a class="button" href="<?php the_permalink(); ?>">Pročitaj više</a>
        </article>
      <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <p>Nema sadržaja. Probajte pretragu.</p>
      <?php get_search_form(); ?>
    <?php endif; ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>

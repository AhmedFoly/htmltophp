<?php get_header(); ?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3"><?php printf(__('Search: %s', 'folytheme'), get_search_query()); ?></h1>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <?php if (have_posts()): while (have_posts()): the_post(); ?>
              <article class="mb-4 pb-4 border-bottom">
                <h2 class="h4"><a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a></h2>
                <p class="text-muted small"><?php echo get_the_date(); ?></p>
                <p class="text-muted"><?php the_excerpt(); ?></p>
              </article>
            <?php endwhile; the_posts_pagination(); ?>
            <?php else: ?>
              <p class="text-muted"><?php _e('No results found. Try a different search.', 'folytheme'); ?></p>
              <?php get_search_form(); ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>

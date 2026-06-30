<?php get_header(); ?>

  <main class="section-padding">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <?php if (have_posts()): ?>
            <?php while (have_posts()): the_post(); ?>
              <article id="post-<?php the_ID(); ?>" <?php post_class('mb-5'); ?>>
                <h2 class="h4"><a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a></h2>
                <div class="text-muted small mb-2"><?php echo get_the_date(); ?></div>
                <div class="text-muted"><?php the_excerpt(); ?></div>
              </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
          <?php else: ?>
            <p class="text-muted"><?php _e('No posts found.', 'folytheme'); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>

<?php get_footer(); ?>

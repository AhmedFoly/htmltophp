<?php get_header(); ?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3"><?php the_archive_title(); ?></h1>
        <p class="lead mb-0"><?php the_archive_description(); ?></p>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="row g-4">
          <?php if (have_posts()): while (have_posts()): the_post(); ?>
          <div class="col-md-6 col-lg-4">
            <article class="blog-card">
              <a href="<?php the_permalink(); ?>">
                <?php if (has_post_thumbnail()): ?>
                  <?php the_post_thumbnail('medium', ['class' => 'blog-image w-100', 'style' => 'object-fit:cover; height:200px;']); ?>
                <?php else: ?>
                  <div class="blog-image d-flex align-items-center justify-content-center"><i class="bi bi-file-text" style="font-size:3.5rem; opacity:0.3;"></i></div>
                <?php endif; ?>
              </a>
              <div class="p-4">
                <div class="blog-meta mb-2">
                  <span class="text-muted"><i class="bi bi-calendar3 me-1"></i><?php echo get_the_date('j F Y'); ?></span>
                </div>
                <h3 class="h5"><a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a></h3>
                <p class="text-muted small"><?php the_excerpt(); ?></p>
                <a href="<?php the_permalink(); ?>" class="blog-link text-decoration-none">اقرأ المزيد <i class="bi bi-arrow-left"></i></a>
              </div>
            </article>
          </div>
          <?php endwhile; ?>
        </div>
        <div class="mt-5">
          <?php the_posts_pagination(['class' => 'justify-content-center']); ?>
        </div>
        <?php else: ?>
          <p class="text-muted"><?php _e('No posts found.', 'folytheme'); ?></p>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>

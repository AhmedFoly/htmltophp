<?php get_header(); ?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3">المقالات</h1>
        <p class="lead mb-0">أحدث المواضيع في عالم التقنية والبرمجة</p>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8">
            <div class="row g-4">
              <?php if (have_posts()): while (have_posts()): the_post(); ?>
              <div class="col-md-6">
                <article class="blog-card">
                  <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()): ?>
                      <?php the_post_thumbnail('medium', ['class' => 'blog-image w-100', 'style' => 'object-fit:cover; height:200px;']); ?>
                    <?php else: ?>
                      <div class="blog-image d-flex align-items-center justify-content-center"><i class="bi bi-file-text"></i></div>
                    <?php endif; ?>
                  </a>
                  <div class="p-4">
                    <div class="blog-meta mb-2">
                      <?php $cats = get_the_category(); if ($cats): ?>
                        <span class="badge" style="background: var(--primary-color);"><?php echo $cats[0]->name; ?></span>
                      <?php endif; ?>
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
            <nav class="mt-5" aria-label="التنقل بين الصفحات">
              <?php the_posts_pagination(['class' => 'pagination justify-content-center']); ?>
            </nav>
            <?php else: ?>
              <p class="text-muted"><?php _e('No posts found.', 'folytheme'); ?></p>
            <?php endif; ?>
          </div>

          <aside class="col-lg-4">
            <div class="mb-4">
              <h3 class="h5 fw-bold mb-3">تصنيفات</h3>
              <ul class="list-group list-group-flush">
                <?php
                $categories = get_categories(['orderby' => 'count', 'order' => 'DESC', 'number' => 5]);
                foreach ($categories as $cat):
                ?>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                  <a href="<?php echo get_category_link($cat->term_id); ?>" class="text-decoration-none text-muted"><?php echo $cat->name; ?></a>
                  <span class="badge bg-primary rounded-pill"><?php echo $cat->count; ?></span>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="mb-4">
              <h3 class="h5 fw-bold mb-3">أحدث المقالات</h3>
              <?php
              $recent = new WP_Query(['posts_per_page' => 3, 'post__not_in' => [get_the_ID()]]);
              if ($recent->have_posts()):
                while ($recent->have_posts()): $recent->the_post();
              ?>
              <div class="d-flex gap-3 mb-3">
                <div class="rounded-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--dark-bg), #16213e); flex-shrink: 0;"></div>
                <div>
                  <h4 class="h6 mb-1"><a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a></h4>
                  <span class="text-muted small"><?php echo get_the_date('j F Y'); ?></span>
                </div>
              </div>
              <?php
                endwhile; wp_reset_postdata();
              endif;
              ?>
            </div>

            <div class="p-4 rounded-4 text-white text-center" style="background: linear-gradient(135deg, var(--dark-bg), #16213e);">
              <h3 class="h5">اشترك في النشرة البريدية</h3>
              <p class="small opacity-75">احصل على أحدث المقالات مباشرة</p>
              <form>
                <input type="email" class="form-control mb-2" placeholder="بريدك الإلكتروني">
                <button class="btn btn-primary w-100">اشتراك</button>
              </form>
            </div>
          </aside>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>

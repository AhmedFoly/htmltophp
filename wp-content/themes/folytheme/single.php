<?php get_header(); ?>

  <main>
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <?php $cats = get_the_category(); if ($cats): ?>
          <span class="badge mb-3" style="background: var(--primary-color); font-size:0.9rem;"><?php echo $cats[0]->name; ?></span>
        <?php endif; ?>
        <h1 class="display-5 fw-bold mb-3"><?php the_title(); ?></h1>
        <div class="d-flex justify-content-center gap-3 small">
          <span><i class="bi bi-calendar3 me-1"></i><?php echo get_the_date('j F Y'); ?></span>
          <span><i class="bi bi-person me-1"></i><?php the_author(); ?></span>
        </div>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="row justify-content-center">
          <article class="col-lg-8">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('large', ['class' => 'rounded-4 mb-5 w-100', 'style' => 'object-fit:cover; height:350px;']); ?>
            <?php endif; ?>
            <div class="mb-5">
              <?php the_content(); ?>
            </div>
            <div class="d-flex justify-content-between mt-5">
              <div><?php previous_post_link('%link', '<i class="bi bi-arrow-right me-1"></i> المقال السابق'); ?></div>
              <div><?php next_post_link('%link', 'المقال التالي <i class="bi bi-arrow-left me-1"></i>'); ?></div>
            </div>
          </article>
        </div>
      </div>
    </section>
    <?php endwhile; endif; ?>
  </main>

<?php get_footer(); ?>

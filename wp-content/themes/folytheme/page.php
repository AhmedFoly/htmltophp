<?php get_header(); ?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3"><?php the_title(); ?></h1>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <?php if (have_posts()): while (have_posts()): the_post(); ?>
              <?php the_content(); ?>
            <?php endwhile; endif; ?>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>

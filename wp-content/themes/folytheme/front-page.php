<?php get_header(); ?>

  <main>
    <section id="hero" class="hero-section">
      <div class="owl-carousel owl-theme hero-carousel">
        <div class="slide-item d-flex align-items-center">
          <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-3">حلول رقمية مبتكرة</h1>
            <p class="lead mb-4">نحوِّل أفكارك إلى واقع رقمي بأحدث التقنيات وأعلى معايير الجودة</p>
            <a href="<?php echo home_url('/about'); ?>" class="btn btn-primary btn-lg px-4">تعرف علينا</a>
          </div>
        </div>
        <div class="slide-item d-flex align-items-center">
          <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-3">تطوير مواقع وتطبيقات</h1>
            <p class="lead mb-4">نبني لك حلولاً مخصصة تلبي احتياجات عملك وتنمي وجودك الرقمي</p>
            <a href="<?php echo home_url('/services'); ?>" class="btn btn-primary btn-lg px-4">استعرض خدماتنا</a>
          </div>
        </div>
        <div class="slide-item d-flex align-items-center">
          <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-3">دعم فني على مدار الساعة</h1>
            <p class="lead mb-4">فريق متخصص جاهز لمساعدتك في أي وقت لضمان استمرارية أعمالك</p>
            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary btn-lg px-4">تواصل معنا</a>
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="section-padding bg-light">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <h2 class="fw-bold mb-3">من نحن</h2>
            <p class="text-muted">نحن فريق من المطورين والمصممين المتحمسين، نؤمن بقوة التكنولوجيا في تغيير العالم. منذ تأسيسنا عام 2020، قمنا بتنفيذ أكثر من 100 مشروع ناجح لعملاء في مختلف المجالات.</p>
            <p class="text-muted">نتميز بالالتزام بالمواعيد، الجودة العالية، والدعم المستمر بعد التسليم. هدفنا هو تحقيق رؤيتك الرقمية بأفضل صورة ممكنة.</p>
            <ul class="list-unstyled mt-4">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i> أكثر من 100 مشروع ناجح</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i> فريق يضم 30+ خبيراً</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i> دعم فني على مدار الساعة</li>
            </ul>
          </div>
          <div class="col-lg-6">
            <div class="about-image rounded-4 d-flex align-items-center justify-content-center">
              <i class="bi bi-people-fill" style="font-size: 8rem; color: var(--primary-color); opacity: 0.3;"></i>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="services" class="section-padding">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">خدماتنا</h2>
          <p class="text-muted">نقدم مجموعة متكاملة من الحلول الرقمية</p>
        </div>
        <div class="row g-4">
          <?php
          $services = [
            ['bi-code-slash', 'تطوير المواقع', 'نصمم ونطور مواقع ويب متجاوبة وآمنة باستخدام أحدث التقنيات'],
            ['bi-phone', 'تطوير التطبيقات', 'تطبيقات جوال مبتكرة لأنظمة iOS و Android بواجهات سلسة'],
            ['bi-palette', 'تصميم UX/UI', 'تصاميم جذابة تركز على تجربة المستخدم لتحقيق أفضل تفاعل'],
            ['bi-graph-up', 'التسويق الإلكتروني', 'استراتيجيات تسويق رقمية متكاملة لزيادة الوصول والمبيعات'],
            ['bi-database', 'إدارة قواعد البيانات', 'تصميم وإدارة قواعد بيانات آمنة وقابلة للتوسع'],
            ['bi-shield-check', 'الأمن السيبراني', 'حماية متكاملة لأنظمتك وبياناتك من التهديدات الإلكترونية'],
          ];
          foreach ($services as $s):
          ?>
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi <?php echo $s[0]; ?> service-icon"></i>
              <h3 class="h5 mt-3"><?php echo $s[1]; ?></h3>
              <p class="text-muted small"><?php echo $s[2]; ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="blog" class="section-padding bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">المقالات</h2>
          <p class="text-muted">أحدث المقالات في عالم التقنية والبرمجة</p>
        </div>
        <div class="row g-4">
          <?php
          $recent_posts = new WP_Query(['posts_per_page' => 3]);
          if ($recent_posts->have_posts()):
            while ($recent_posts->have_posts()): $recent_posts->the_post();
          ?>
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
          <?php
            endwhile; wp_reset_postdata();
          endif;
          ?>
        </div>
      </div>
    </section>

    <section id="team" class="section-padding">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">فريق العمل</h2>
          <p class="text-muted">نخبة من المحترفين في المجال الرقمي</p>
        </div>
        <div class="row g-4">
          <?php
          $team = [
            ['أحمد السالم', 'المدير التنفيذي'],
            ['سارة العنزي', 'مديرة التصميم'],
            ['خالد الحربي', 'مطور أول'],
            ['نورة القحطاني', 'أخصائية تسويق'],
          ];
          foreach ($team as $t):
          ?>
          <div class="col-sm-6 col-lg-3">
            <div class="team-card text-center">
              <div class="team-image mx-auto"><i class="bi bi-person-circle"></i></div>
              <h3 class="h5 mt-3 mb-1"><?php echo $t[0]; ?></h3>
              <p class="text-muted small mb-2"><?php echo $t[1]; ?></p>
              <div class="team-social">
                <a href="#" aria-label="linkedin"><i class="bi bi-linkedin"></i></a>
                <a href="#" aria-label="twitter"><i class="bi bi-twitter-x"></i></a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="testimonials" class="section-padding bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">آراء العملاء</h2>
          <p class="text-muted">ماذا يقول عملاؤنا عن خدماتنا</p>
        </div>
        <div class="owl-carousel owl-theme testimonial-carousel">
          <?php
          $testimonials = [
            ['محمد العلي', 'صاحب متجر إلكتروني', '"تعاملت مع الشركة في تطوير موقعي الإلكتروني، وكانت النتيجة أكثر من رائعة. فريق محترف وملتزم بالمواعيد."'],
            ['هند الدوسري', 'مديرة تسويق', '"تصاميمهم إبداعية وتناسب هوية علامتنا التجارية. سعداء جداً بالتعاون ونوصي بهم بشدة."'],
            ['فهد الزهراني', 'مؤسس شركة ناشئة', '"دعمهم الفني ممتاز وسريع. أي مشكلة نواجهها يتم حلها في أسرع وقت. شركة محترمة ونشكرهم على جهودهم."'],
            ['لينا الشمري', 'رائدة أعمال', '"احترافية في العمل وجودة في التنفيذ. أنصح الجميع بالتعامل معهم دون تردد."'],
            ['سامي المطيري', 'مدير شركة', '"من أفضل الشركات التي تعاملت معها في المجال الرقمي. سعر مناسب وجودة ممتازة."'],
          ];
          $i = 0;
          foreach ($testimonials as $t):
            $i++;
            $stars = ($i === 3) ? 'fill fill fill fill half' : 'fill fill fill fill fill';
          ?>
          <div class="testimonial-card">
            <div class="stars mb-2">
              <?php foreach (explode(' ', $stars) as $s): ?>
                <i class="bi bi-star-<?php echo $s; ?>"></i>
              <?php endforeach; ?>
            </div>
            <p class="text-muted small mb-3"><?php echo $t[2]; ?></p>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-circle" style="font-size: 2.5rem; color: var(--primary-color);"></i>
              <div>
                <h4 class="h6 mb-0"><?php echo $t[0]; ?></h4>
                <span class="text-muted small"><?php echo $t[1]; ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="contact" class="section-padding">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">تواصل معنا</h2>
          <p class="text-muted">يسعدنا استفسارك، تواصل معنا ونحن في خدمتك</p>
        </div>
        <div class="row g-5">
          <div class="col-lg-6">
            <?php echo do_shortcode('[contact-form-7 id="31" title="فورم التواصل"]'); ?>
          </div>
          <div class="col-lg-6">
            <div class="contact-info">
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-geo-alt-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">العنوان</h3>
                  <p class="text-muted small mb-0"><?php echo get_theme_mod('site_address', 'شارع التكنولوجيا، مبنى 15، الرياض'); ?></p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-envelope-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">البريد الإلكتروني</h3>
                  <p class="text-muted small mb-0"><?php echo get_theme_mod('site_email', 'info@example.com'); ?></p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-telephone-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">الهاتف</h3>
                  <p class="text-muted small mb-0"><?php echo get_theme_mod('site_phone', '+966 55 123 4567'); ?></p>
                </div>
              </div>
              <div class="d-flex align-items-start">
                <i class="bi bi-clock-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">ساعات العمل</h3>
                  <p class="text-muted small mb-0">السبت - الخميس: 9 صباحاً - 6 مساءً</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>

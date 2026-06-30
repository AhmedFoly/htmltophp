<?php get_header(); ?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3"><?php the_title(); ?></h1>
        <p class="lead mb-0">يسعدنا استفسارك، نحن هنا لمساعدتك</p>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-6">
            <h2 class="fw-bold mb-4">أرسل لنا رسالة</h2>
            <?php echo do_shortcode('[contact-form-7 id="31" title="فورم التواصل"]'); ?>
          </div>

          <div class="col-lg-6">
            <h2 class="fw-bold mb-4">معلومات الاتصال</h2>
            <div class="contact-info">
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-geo-alt-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">المقر الرئيسي</h3>
                  <p class="text-muted small mb-0"><?php echo get_theme_mod('site_address', 'شارع التكنولوجيا، مبنى 15، الرياض، المملكة العربية السعودية'); ?></p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-envelope-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">البريد الإلكتروني</h3>
                  <p class="text-muted small mb-0"><?php echo get_theme_mod('site_email', 'info@example.com'); ?><br><?php echo get_theme_mod('site_email', 'support@example.com'); ?></p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-telephone-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">الهاتف</h3>
                  <p class="text-muted small mb-0"><?php echo get_theme_mod('site_phone', '+966 55 123 4567'); ?><br>+966 11 234 5678</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-clock-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">ساعات العمل</h3>
                  <p class="text-muted small mb-0">السبت - الخميس: 9:00 صباحاً - 6:00 مساءً<br>الجمعة: إجازة</p>
                </div>
              </div>
            </div>

            <div class="mt-5">
              <h3 class="h5 fw-bold mb-3">تابعنا على</h3>
              <div class="d-flex gap-2">
                <a href="#" class="social-icon-lg" aria-label="فيسبوك"><i class="bi bi-facebook"></i></a>
                <a href="#" class="social-icon-lg" aria-label="تويتر"><i class="bi bi-twitter-x"></i></a>
                <a href="#" class="social-icon-lg" aria-label="لينكد إن"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="social-icon-lg" aria-label="انستغرام"><i class="bi bi-instagram"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="map-container">
      <div class="map-placeholder d-flex align-items-center justify-content-center">
        <div class="text-center text-white">
          <i class="bi bi-map fs-1 mb-2 d-block"></i>
          <p class="mb-0">الرياض، المملكة العربية السعودية</p>
        </div>
      </div>
    </div>

    <section class="section-padding bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">الأسئلة الشائعة</h2>
        </div>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
              <div class="accordion-item mb-2 border rounded-3">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    كيف يمكنني طلب خدمة؟
                  </button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">يمكنك ملء نموذج الاتصال وسنتواصل معك خلال 24 ساعة، أو الاتصال بنا مباشرة على الرقم الموحد.</div>
                </div>
              </div>
              <div class="accordion-item mb-2 border rounded-3">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    كم تستغرق الرد على الاستفسارات؟
                  </button>
                </h3>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">نحن نحرص على الرد على جميع الاستفسارات خلال 24 ساعة عمل كحد أقصى.</div>
                </div>
              </div>
              <div class="accordion-item mb-2 border rounded-3">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    هل تقدمون استشارات مجانية؟
                  </button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">نعم، نقدم استشارة أولية مجانية لمدة 30 دقيقة لفهم احتياجاتك وتقديم التوصية المناسبة.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>

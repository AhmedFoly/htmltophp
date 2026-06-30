<?php
$pageTitle = 'شركتنا - حلول رقمية مبتكرة';
$pageDescription = 'شركة رقمية متخصصة في تقديم حلول البرمجة والتصميم والتسويق الإلكتروني';
$pageCanonical = 'https://www.example.com';
$currentPage = 'index';
include 'includes/header.php';
?>

  <main>
    <section id="hero" class="hero-section">
      <div class="owl-carousel owl-theme hero-carousel">
        <div class="slide-item d-flex align-items-center">
          <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-3">حلول رقمية مبتكرة</h1>
            <p class="lead mb-4">نحوِّل أفكارك إلى واقع رقمي بأحدث التقنيات وأعلى معايير الجودة</p>
            <a href="about.php" class="btn btn-primary btn-lg px-4">تعرف علينا</a>
          </div>
        </div>
        <div class="slide-item d-flex align-items-center">
          <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-3">تطوير مواقع وتطبيقات</h1>
            <p class="lead mb-4">نبني لك حلولاً مخصصة تلبي احتياجات عملك وتنمي وجودك الرقمي</p>
            <a href="services.php" class="btn btn-primary btn-lg px-4">استعرض خدماتنا</a>
          </div>
        </div>
        <div class="slide-item d-flex align-items-center">
          <div class="container text-center text-white">
            <h1 class="display-4 fw-bold mb-3">دعم فني على مدار الساعة</h1>
            <p class="lead mb-4">فريق متخصص جاهز لمساعدتك في أي وقت لضمان استمرارية أعمالك</p>
            <a href="contact.php" class="btn btn-primary btn-lg px-4">تواصل معنا</a>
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
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi bi-code-slash service-icon"></i>
              <h3 class="h5 mt-3">تطوير المواقع</h3>
              <p class="text-muted small">نصمم ونطور مواقع ويب متجاوبة وآمنة باستخدام أحدث التقنيات</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi bi-phone service-icon"></i>
              <h3 class="h5 mt-3">تطوير التطبيقات</h3>
              <p class="text-muted small">تطبيقات جوال مبتكرة لأنظمة iOS و Android بواجهات سلسة</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi bi-palette service-icon"></i>
              <h3 class="h5 mt-3">تصميم UX/UI</h3>
              <p class="text-muted small">تصاميم جذابة تركز على تجربة المستخدم لتحقيق أفضل تفاعل</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi bi-graph-up service-icon"></i>
              <h3 class="h5 mt-3">التسويق الإلكتروني</h3>
              <p class="text-muted small">استراتيجيات تسويق رقمية متكاملة لزيادة الوصول والمبيعات</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi bi-database service-icon"></i>
              <h3 class="h5 mt-3">إدارة قواعد البيانات</h3>
              <p class="text-muted small">تصميم وإدارة قواعد بيانات آمنة وقابلة للتوسع</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <i class="bi bi-shield-check service-icon"></i>
              <h3 class="h5 mt-3">الأمن السيبراني</h3>
              <p class="text-muted small">حماية متكاملة لأنظمتك وبياناتك من التهديدات الإلكترونية</p>
            </div>
          </div>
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
          <div class="col-md-6 col-lg-4">
            <article class="blog-card">
              <div class="blog-image d-flex align-items-center justify-content-center"><i class="bi bi-laptop"></i></div>
              <div class="p-4">
                <div class="blog-meta mb-2">
                  <span class="badge" style="background: var(--primary-color);">تقنية</span>
                  <span class="text-muted"><i class="bi bi-calendar3 me-1"></i>15 يونيو</span>
                </div>
                <h3 class="h5">أفضل أدوات التطوير في 2026</h3>
                <p class="text-muted small">نظرة على أحدث الأدوات التي يحتاجها كل مطور لتحسين إنتاجيته وجودة كوده.</p>
                <a href="#" class="blog-link text-decoration-none">اقرأ المزيد <i class="bi bi-arrow-left"></i></a>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-lg-4">
            <article class="blog-card">
              <div class="blog-image d-flex align-items-center justify-content-center"><i class="bi bi-shield-lock"></i></div>
              <div class="p-4">
                <div class="blog-meta mb-2">
                  <span class="badge" style="background: #00b894;">أمن</span>
                  <span class="text-muted"><i class="bi bi-calendar3 me-1"></i>10 يونيو</span>
                </div>
                <h3 class="h5">أساسيات الأمن السيبراني</h3>
                <p class="text-muted small">دليل شامل لحماية تطبيقاتك وبيانات عملائك من الهجمات الإلكترونية.</p>
                <a href="#" class="blog-link text-decoration-none">اقرأ المزيد <i class="bi bi-arrow-left"></i></a>
              </div>
            </article>
          </div>
          <div class="col-md-6 col-lg-4">
            <article class="blog-card">
              <div class="blog-image d-flex align-items-center justify-content-center"><i class="bi bi-robot"></i></div>
              <div class="p-4">
                <div class="blog-meta mb-2">
                  <span class="badge" style="background: #fdcb6e; color: #2d3436;">AI</span>
                  <span class="text-muted"><i class="bi bi-calendar3 me-1"></i>5 يونيو</span>
                </div>
                <h3 class="h5">الذكاء الاصطناعي في البرمجة</h3>
                <p class="text-muted small">كيف يغير الذكاء الاصطناعي طريقة كتابة الأكواد وتطوير البرمجيات.</p>
                <a href="#" class="blog-link text-decoration-none">اقرأ المزيد <i class="bi bi-arrow-left"></i></a>
              </div>
            </article>
          </div>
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
          <div class="col-sm-6 col-lg-3">
            <div class="team-card text-center">
              <div class="team-image mx-auto"><i class="bi bi-person-circle"></i></div>
              <h3 class="h5 mt-3 mb-1">أحمد السالم</h3>
              <p class="text-muted small mb-2">المدير التنفيذي</p>
              <div class="team-social">
                <a href="#" aria-label="linkedin"><i class="bi bi-linkedin"></i></a>
                <a href="#" aria-label="twitter"><i class="bi bi-twitter-x"></i></a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="team-card text-center">
              <div class="team-image mx-auto"><i class="bi bi-person-circle"></i></div>
              <h3 class="h5 mt-3 mb-1">سارة العنزي</h3>
              <p class="text-muted small mb-2">مديرة التصميم</p>
              <div class="team-social">
                <a href="#" aria-label="linkedin"><i class="bi bi-linkedin"></i></a>
                <a href="#" aria-label="twitter"><i class="bi bi-twitter-x"></i></a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="team-card text-center">
              <div class="team-image mx-auto"><i class="bi bi-person-circle"></i></div>
              <h3 class="h5 mt-3 mb-1">خالد الحربي</h3>
              <p class="text-muted small mb-2">مطور أول</p>
              <div class="team-social">
                <a href="#" aria-label="linkedin"><i class="bi bi-linkedin"></i></a>
                <a href="#" aria-label="twitter"><i class="bi bi-twitter-x"></i></a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-3">
            <div class="team-card text-center">
              <div class="team-image mx-auto"><i class="bi bi-person-circle"></i></div>
              <h3 class="h5 mt-3 mb-1">نورة القحطاني</h3>
              <p class="text-muted small mb-2">أخصائية تسويق</p>
              <div class="team-social">
                <a href="#" aria-label="linkedin"><i class="bi bi-linkedin"></i></a>
                <a href="#" aria-label="twitter"><i class="bi bi-twitter-x"></i></a>
              </div>
            </div>
          </div>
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
          <div class="testimonial-card">
            <div class="stars mb-2">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            </div>
            <p class="text-muted small mb-3">"تعاملت مع الشركة في تطوير موقعي الإلكتروني، وكانت النتيجة أكثر من رائعة. فريق محترف وملتزم بالمواعيد."</p>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-circle" style="font-size: 2.5rem; color: var(--primary-color);"></i>
              <div>
                <h4 class="h6 mb-0">محمد العلي</h4>
                <span class="text-muted small">صاحب متجر إلكتروني</span>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="stars mb-2">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            </div>
            <p class="text-muted small mb-3">"تصاميمهم إبداعية وتناسب هوية علامتنا التجارية. سعداء جداً بالتعاون ونوصي بهم بشدة."</p>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-circle" style="font-size: 2.5rem; color: var(--primary-color);"></i>
              <div>
                <h4 class="h6 mb-0">هند الدوسري</h4>
                <span class="text-muted small">مديرة تسويق</span>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="stars mb-2">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
            </div>
            <p class="text-muted small mb-3">"دعمهم الفني ممتاز وسريع. أي مشكلة نواجهها يتم حلها في أسرع وقت. شركة محترمة ونشكرهم على جهودهم."</p>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-circle" style="font-size: 2.5rem; color: var(--primary-color);"></i>
              <div>
                <h4 class="h6 mb-0">فهد الزهراني</h4>
                <span class="text-muted small">مؤسس شركة ناشئة</span>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="stars mb-2">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            </div>
            <p class="text-muted small mb-3">"احترافية في العمل وجودة في التنفيذ. أنصح الجميع بالتعامل معهم دون تردد."</p>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-circle" style="font-size: 2.5rem; color: var(--primary-color);"></i>
              <div>
                <h4 class="h6 mb-0">لينا الشمري</h4>
                <span class="text-muted small">رائدة أعمال</span>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="stars mb-2">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
            </div>
            <p class="text-muted small mb-3">"من أفضل الشركات التي تعاملت معها في المجال الرقمي. سعر مناسب وجودة ممتازة."</p>
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-circle" style="font-size: 2.5rem; color: var(--primary-color);"></i>
              <div>
                <h4 class="h6 mb-0">سامي المطيري</h4>
                <span class="text-muted small">مدير شركة</span>
              </div>
            </div>
          </div>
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
            <form method="post" action="contact.php">
              <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" required>
                <div class="invalid-feedback">يرجى إدخال الاسم</div>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="invalid-feedback">يرجى إدخال بريد إلكتروني صحيح</div>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">الرسالة</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                <div class="invalid-feedback">يرجى كتابة رسالتك</div>
              </div>
              <button type="submit" class="btn btn-primary w-100">إرسال</button>
            </form>
          </div>
          <div class="col-lg-6">
            <div class="contact-info">
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-geo-alt-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">العنوان</h3>
                  <p class="text-muted small mb-0">شارع التكنولوجيا، مبنى 15، الرياض</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-envelope-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">البريد الإلكتروني</h3>
                  <p class="text-muted small mb-0">info@example.com</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-telephone-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">الهاتف</h3>
                  <p class="text-muted small mb-0">+966 55 123 4567</p>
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

<?php include 'includes/footer.php'; ?>

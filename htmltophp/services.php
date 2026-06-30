<?php
$pageTitle = 'خدماتنا - شركتنا';
$pageDescription = 'خدماتنا في تطوير المواقع والتطبيقات والتصميم والتسويق الإلكتروني والأمن السيبراني';
$pageCanonical = 'https://www.example.com/services';
$currentPage = 'services';
include 'includes/header.php';
?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3">خدماتنا</h1>
        <p class="lead mb-0">حلول رقمية متكاملة تناسب عملك</p>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">ماذا نقدم</h2>
          <p class="text-muted">مجموعة متكاملة من الخدمات الرقمية المصممة خصيصاً لتنمية أعمالك</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-4">
            <div class="service-card p-4">
              <i class="bi bi-code-slash service-icon d-block"></i>
              <h3 class="h5 mt-3">تطوير المواقع</h3>
              <p class="text-muted small">نصمم ونطور مواقع ويب متجاوبة وآمنة باستخدام أحدث التقنيات مثل React و Vue و Laravel.</p>
              <ul class="list-unstyled mt-3 small text-muted" style="padding-right: 1.2rem;">
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>متوافقة مع معايير SEO</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>سرعة عالية في التحميل</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>لوحة تحكم مخصصة</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card p-4">
              <i class="bi bi-phone service-icon d-block"></i>
              <h3 class="h5 mt-3">تطوير التطبيقات</h3>
              <p class="text-muted small">تطبيقات جوال مبتكرة لأنظمة iOS و Android بأحدث التقنيات مثل Flutter و React Native.</p>
              <ul class="list-unstyled mt-3 small text-muted" style="padding-right: 1.2rem;">
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>واجهات مستخدم سلسة</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>أداء عالي واستقرار</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>متجر إلكتروني متكامل</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card p-4">
              <i class="bi bi-palette service-icon d-block"></i>
              <h3 class="h5 mt-3">تصميم UX/UI</h3>
              <p class="text-muted small">تصاميم جذابة تركز على تجربة المستخدم لتحقيق أفضل تفاعل وزيادة التحويلات.</p>
              <ul class="list-unstyled mt-3 small text-muted" style="padding-right: 1.2rem;">
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>بحث وتحليل المستخدم</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>نماذج تفاعلية (Prototype)</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>اختبارات قابلية الاستخدام</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card p-4">
              <i class="bi bi-graph-up service-icon d-block"></i>
              <h3 class="h5 mt-3">التسويق الإلكتروني</h3>
              <p class="text-muted small">استراتيجيات تسويق رقمية متكاملة تشمل تحسين محركات البحث ووسائل التواصل.</p>
              <ul class="list-unstyled mt-3 small text-muted" style="padding-right: 1.2rem;">
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>تحسين محركات البحث (SEO)</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>إعلانات مدفوعة (SEM)</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>تحليل البيانات والتقارير</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card p-4">
              <i class="bi bi-database service-icon d-block"></i>
              <h3 class="h5 mt-3">إدارة قواعد البيانات</h3>
              <p class="text-muted small">تصميم وإدارة قواعد بيانات آمنة وقابلة للتوسع تناسب نمو عملك.</p>
              <ul class="list-unstyled mt-3 small text-muted" style="padding-right: 1.2rem;">
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>تصميم ERD ونمذجة بيانات</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>تحسين استعلامات SQL</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>نسخ احتياطي واستعادة</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="service-card p-4">
              <i class="bi bi-shield-check service-icon d-block"></i>
              <h3 class="h5 mt-3">الأمن السيبراني</h3>
              <p class="text-muted small">حماية متكاملة لأنظمتك وبياناتك من التهديدات الإلكترونية.</p>
              <ul class="list-unstyled mt-3 small text-muted" style="padding-right: 1.2rem;">
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>اختبارات اختراق</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>تأمين الشبكات</li>
                <li class="mb-1"><i class="bi bi-check text-primary me-1"></i>استشارات أمنية</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section-padding bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">كيف نعمل</h2>
          <p class="text-muted">خطوات عملنا لضمان أفضل النتائج</p>
        </div>
        <div class="row g-4">
          <div class="col-md-3">
            <div class="process-step text-center p-4">
              <div class="step-number mx-auto">1</div>
              <h3 class="h5 mt-3">الاستشارة</h3>
              <p class="text-muted small mb-0">نفهم احتياجاتك وأهدافك بدقة</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="process-step text-center p-4">
              <div class="step-number mx-auto">2</div>
              <h3 class="h5 mt-3">التخطيط</h3>
              <p class="text-muted small mb-0">نضع خطة عمل واضحة ومتكاملة</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="process-step text-center p-4">
              <div class="step-number mx-auto">3</div>
              <h3 class="h5 mt-3">التنفيذ</h3>
              <p class="text-muted small mb-0">ننفذ المشروع بأعلى معايير الجودة</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="process-step text-center p-4">
              <div class="step-number mx-auto">4</div>
              <h3 class="h5 mt-3">التسليم</h3>
              <p class="text-muted small mb-0">نسلم المشروع مع دعم مستمر</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">باقات الأسعار</h2>
          <p class="text-muted">اختر الباقة المناسبة لعملك</p>
        </div>
        <div class="row g-4 justify-content-center">
          <div class="col-md-4">
            <div class="pricing-card text-center p-4">
              <h3 class="h5">الباقة الأساسية</h3>
              <div class="pricing-price">2,999 <span>ريال</span></div>
              <p class="text-muted small">مناسبة للشركات الناشئة</p>
              <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>موقع 5 صفحات</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>تصميم متجاوب</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>استضافة لمدة عام</li>
                <li class="mb-2 text-muted opacity-50"><i class="bi bi-x-circle me-1"></i>SEO متقدم</li>
                <li class="mb-2 text-muted opacity-50"><i class="bi bi-x-circle me-1"></i>لوحة تحكم</li>
              </ul>
              <a href="contact.php" class="btn btn-outline-primary w-100">اطلب الآن</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="pricing-card text-center p-4 featured">
              <div class="badge bg-primary mb-2">الأكثر طلباً</div>
              <h3 class="h5">الباقة المتقدمة</h3>
              <div class="pricing-price">7,999 <span>ريال</span></div>
              <p class="text-muted small">مناسبة للشركات المتوسطة</p>
              <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>موقع غير محدود الصفحات</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>تصميم متجاوب + SEO</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>لوحة تحكم متكاملة</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>دعم فني 24/7</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>تدريب فريق العمل</li>
              </ul>
              <a href="contact.php" class="btn btn-primary w-100">اطلب الآن</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="pricing-card text-center p-4">
              <h3 class="h5">الباقة الاحترافية</h3>
              <div class="pricing-price">14,999 <span>ريال</span></div>
              <p class="text-muted small">مناسبة للشركات الكبيرة</p>
              <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>جميع مزايا المتقدمة</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>تطبيق جوال (iOS + Android)</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>استشارات أمنية</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>إدارة حملات تسويقية</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-1"></i>دعم فني مخصص 24/7</li>
              </ul>
              <a href="contact.php" class="btn btn-outline-primary w-100">اطلب الآن</a>
            </div>
          </div>
        </div>
      </div>
    </section>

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
                    كم يستغرق تطوير موقع إلكتروني؟
                  </button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">تختلف المدة حسب حجم المشروع وتعقيداته. المواقع البسيطة تستغرق من 2-4 أسابيع، بينما المشاريع الأكبر قد تستغرق 2-3 أشهر.</div>
                </div>
              </div>
              <div class="accordion-item mb-2 border rounded-3">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    هل تقدمون خدمات صيانة بعد التسليم؟
                  </button>
                </h3>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">نعم، نوفر عقود صيانة شهرية وسنوية تشمل التحديثات والدعم الفني وإصلاح الأخطاء.</div>
                </div>
              </div>
              <div class="accordion-item mb-2 border rounded-3">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    هل تدعمون متطلبات SEO؟
                  </button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">جميع مواقعنا تُبنى وفق أفضل ممارسات SEO لضمان ظهورك في محركات البحث.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include 'includes/footer.php'; ?>

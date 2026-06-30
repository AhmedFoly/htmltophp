<?php
$pageTitle = 'تواصل معنا - شركتنا';
$pageDescription = 'تواصل معنا - شركتنا، يسعدنا استفسارك وتقديم المساعدة';
$pageCanonical = 'https://www.example.com/contact';
$currentPage = 'contact';

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'يرجى إدخال الاسم';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'يرجى إدخال بريد إلكتروني صحيح';
    }
    if ($message === '') {
        $errors[] = 'يرجى كتابة رسالتك';
    }

    if (empty($errors)) {
        $to = 'info@example.com';
        $mailSubject = "رسالة جديدة من $name" . ($subject ? " - $subject" : '');
        $mailBody = "الاسم: $name\n";
        $mailBody .= "البريد الإلكتروني: $email\n";
        if ($phone) {
            $mailBody .= "الهاتف: $phone\n";
        }
        if ($subject) {
            $mailBody .= "الموضوع: $subject\n";
        }
        $mailBody .= "\nالرسالة:\n$message\n";
        $headers = "From: $email\r\nReply-To: $email\r\n";

        if (mail($to, $mailSubject, $mailBody, $headers)) {
            $success = 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.';
        } else {
            $errors[] = 'حدث خطأ أثناء الإرسال، يرجى المحاولة لاحقاً.';
        }
    }
}

include 'includes/header.php';
?>

  <main>
    <section class="page-hero d-flex align-items-center">
      <div class="container text-center text-white">
        <h1 class="display-4 fw-bold mb-3">تواصل معنا</h1>
        <p class="lead mb-0">يسعدنا استفسارك، نحن هنا لمساعدتك</p>
      </div>
    </section>

    <section class="section-padding">
      <div class="container">
        <?php if ($success): ?>
          <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <div class="row g-5">
          <div class="col-lg-6">
            <h2 class="fw-bold mb-4">أرسل لنا رسالة</h2>
            <form method="post" action="contact.php" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="name" class="form-label">الاسم الكامل</label>
                  <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                  <div class="invalid-feedback">يرجى إدخال الاسم</div>
                </div>
                <div class="col-md-6">
                  <label for="phone" class="form-label">رقم الهاتف</label>
                  <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                  <label for="email" class="form-label">البريد الإلكتروني</label>
                  <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                  <div class="invalid-feedback">يرجى إدخال بريد إلكتروني صحيح</div>
                </div>
                <div class="col-12">
                  <label for="subject" class="form-label">الموضوع</label>
                  <select class="form-select" id="subject" name="subject">
                    <option value="">اختر الموضوع</option>
                    <option value="استفسار عن خدمة" <?= ($_POST['subject'] ?? '') === 'استفسار عن خدمة' ? 'selected' : '' ?>>استفسار عن خدمة</option>
                    <option value="طلب عرض سعر" <?= ($_POST['subject'] ?? '') === 'طلب عرض سعر' ? 'selected' : '' ?>>طلب عرض سعر</option>
                    <option value="شكوى أو اقتراح" <?= ($_POST['subject'] ?? '') === 'شكوى أو اقتراح' ? 'selected' : '' ?>>شكوى أو اقتراح</option>
                    <option value="طلب توظيف" <?= ($_POST['subject'] ?? '') === 'طلب توظيف' ? 'selected' : '' ?>>طلب توظيف</option>
                    <option value="أخرى" <?= ($_POST['subject'] ?? '') === 'أخرى' ? 'selected' : '' ?>>أخرى</option>
                  </select>
                </div>
                <div class="col-12">
                  <label for="message" class="form-label">الرسالة</label>
                  <textarea class="form-control" id="message" name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                  <div class="invalid-feedback">يرجى كتابة رسالتك</div>
                </div>
              </div>
              <button type="submit" class="btn btn-primary w-100 mt-3">إرسال الرسالة</button>
            </form>
          </div>

          <div class="col-lg-6">
            <h2 class="fw-bold mb-4">معلومات الاتصال</h2>
            <div class="contact-info">
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-geo-alt-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">المقر الرئيسي</h3>
                  <p class="text-muted small mb-0">شارع التكنولوجيا، مبنى 15، الرياض، المملكة العربية السعودية</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-envelope-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">البريد الإلكتروني</h3>
                  <p class="text-muted small mb-0">info@example.com<br>support@example.com</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-4">
                <i class="bi bi-telephone-fill contact-icon"></i>
                <div>
                  <h3 class="h6 mb-1">الهاتف</h3>
                  <p class="text-muted small mb-0">+966 55 123 4567<br>+966 11 234 5678</p>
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

<?php include 'includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config.php';
$pageTitle = cp_t('CoralPost — محتواك، في وقته', 'CoralPost — Your content, in rhythm');
$pageDescription = cp_t('CoralPost مساحة هادئة لتنظيم فيديوهاتك وتجهيز جدول نشر واضح.', 'CoralPost is a calm workspace to organize videos and prepare a clear publishing schedule.');
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
  <div class="hero-glow hero-glow-one"></div><div class="hero-glow hero-glow-two"></div>
  <div class="container hero-grid">
    <div class="hero-copy reveal">
      <div class="eyebrow"><span class="eyebrow-dot"></span><?= cp_t('مساحة تنظيم للمبدعين', 'A thoughtful workspace for creators') ?></div>
      <h1><?= cp_t('خلّ محتواك<br><em>في وقته.</em>', 'Let your content<br><em>find its moment.</em>') ?></h1>
      <p class="hero-lead"><?= cp_t('من فكرة الفيديو إلى موعد نشره، اجمع خطواتك في مساحة بسيطة وهادئة تساعدك تركز على الإبداع.', 'From the first idea to the planned publish time, bring your workflow into one calm space and stay focused on creating.') ?></p>
      <div class="hero-actions">
        <a class="button button-primary" href="#how-it-works"><?= cp_t('اكتشف طريقة العمل', 'See how it works') ?><span class="button-arrow" aria-hidden="true">↗</span></a>
        <a class="text-link" href="<?= cp_url('support.php') ?>"><?= cp_t('لديك سؤال؟', 'Have a question?') ?> <span aria-hidden="true">←</span></a>
      </div>
      <div class="hero-note"><span class="status-pill"><i></i><?= cp_t('قيد التطوير', 'In development') ?></span><span><?= cp_t('نعمل على تجهيز تجربة النشر والربط الرسمي.', 'The publishing and official connection experience is being prepared.') ?></span></div>
    </div>
    <div class="hero-visual reveal" data-tilt>
      <div class="visual-orbit orbit-a"></div><div class="visual-orbit orbit-b"></div>
      <div class="visual-glass glass-back"></div>
      <div class="floating-chip chip-top"><span class="chip-icon">✦</span><span><?= cp_t('مساحة مرتبة', 'A clearer workflow') ?></span></div>
      <div class="app-card-3d">
        <div class="app-card-top"><span class="mini-brand"><b></b> CoralPost</span><span class="live-dot"></span></div>
        <div class="app-icon-frame"><img src="assets/images/coralpost-app-icon.png" alt="CoralPost 3D app icon" width="230" height="230"></div>
        <div class="app-card-caption"><strong><?= cp_t('محتواك، في وقته', 'Your content, in rhythm') ?></strong><span><?= cp_t('خطط بهدوء. انشر بوضوح.', 'Plan calmly. Publish clearly.') ?></span></div>
        <div class="mini-timeline"><span></span><span></span><span></span><span></span><span></span></div>
      </div>
      <div class="floating-chip chip-bottom"><span class="clock-symbol">◷</span><span><b><?= cp_t('موعدك القادم', 'Your next moment') ?></b><small><?= cp_t('نموذج توضيحي', 'Visual concept') ?></small></span></div>
      <div class="visual-spark spark-one">✦</div><div class="visual-spark spark-two">✧</div>
    </div>
  </div>
  <div class="container hero-bottom-line"><span><?= cp_t('بساطة في التخطيط', 'Simple planning') ?></span><span class="line"></span><span><?= cp_t('وضوح في المتابعة', 'Clear tracking') ?></span><span class="line"></span><span><?= cp_t('تركيز على الإبداع', 'More room to create') ?></span></div>
</section>

<section class="section intro-section" id="features">
  <div class="container">
    <div class="section-heading reveal"><div><span class="section-kicker"><?= cp_t('فلسفة CoralPost', 'The CoralPost approach') ?></span><h2><?= cp_t('كل شيء في مكانه.<br><em>ولا شيء يشتت انتباهك.</em>', 'Everything in its place.<br><em>Nothing in your way.</em>') ?></h2></div><p><?= cp_t('صممنا الفكرة حول احتياج بسيط: مساحة تمنحك رؤية واضحة لما تريد نشره، ومتى تريد نشره، دون تعقيد.', 'We built the idea around a simple need: a clear view of what you want to publish and when, without unnecessary complexity.') ?></p></div>
    <div class="feature-grid">
      <article class="feature-card feature-large reveal"><div class="feature-icon coral-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4M17 3v4M3 10h18M8 14h3M8 17h7"/></svg></div><span class="feature-number">01</span><h3><?= cp_t('جدول واضح', 'A clear schedule') ?></h3><p><?= cp_t('رتّب أفكار النشر في تقويم واحد، وراجع المواعيد القادمة بسهولة.', 'Organize planned content in one calendar and see upcoming moments at a glance.') ?></p><div class="feature-decoration calendar-deco"><span>MON</span><b>18</b><i></i><i></i><i></i><i></i></div></article>
      <article class="feature-card reveal"><div class="feature-icon cream-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5z"/><path d="m10 9 5 3-5 3z"/></svg></div><span class="feature-number">02</span><h3><?= cp_t('إدارة الفيديوهات', 'Video organization') ?></h3><p><?= cp_t('جهّز الفيديو والوصف والوسوم في تدفق عمل منظم.', 'Prepare videos, captions, and hashtags in one organized workflow.') ?></p></article>
      <article class="feature-card reveal"><div class="feature-icon sage-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 19 6v5c0 4.7-3 8-7 10-4-2-7-5.3-7-10V6z"/><path d="m9 12 2 2 4-4"/></svg></div><span class="feature-number">03</span><h3><?= cp_t('خصوصية أوضح', 'Privacy with clarity') ?></h3><p><?= cp_t('تعرّف على البيانات المستخدمة وكيفية ربط حسابك قبل تفعيل أي ميزة.', 'Understand how account connection and data use work before enabling a feature.') ?></p></article>
    </div>
  </div>
</section>

<section class="section workflow-section" id="how-it-works">
  <div class="container workflow-layout">
    <div class="workflow-copy reveal"><span class="section-kicker"><?= cp_t('تدفق بسيط', 'A simple flow') ?></span><h2><?= cp_t('من الاختيار<br><em>إلى الاطمئنان.</em>', 'From selection<br><em>to peace of mind.</em>') ?></h2><p><?= cp_t('التجربة التي نعمل على بنائها تجعل خطوات التحضير والمتابعة مفهومة من البداية للنهاية.', 'The experience we are building keeps preparation and tracking understandable from start to finish.') ?></p><a class="text-link" href="<?= cp_url('support.php') ?>"><?= cp_t('اقرأ الأسئلة الشائعة', 'Read the FAQs') ?> <span aria-hidden="true">←</span></a></div>
    <div class="workflow-steps">
      <article class="workflow-step reveal"><div class="step-index">01</div><div><h3><?= cp_t('اختر الفيديو', 'Choose a video') ?></h3><p><?= cp_t('ابدأ بتحديد المقطع الذي تريد تجهيزه.', 'Start with the clip you want to prepare.') ?></p></div><span class="step-symbol">▣</span></article>
      <article class="workflow-step reveal"><div class="step-index">02</div><div><h3><?= cp_t('أضف التفاصيل', 'Add the details') ?></h3><p><?= cp_t('اكتب الوصف والوسوم وراجع الخيارات المتاحة.', 'Write the caption, add hashtags, and review available options.') ?></p></div><span class="step-symbol">✎</span></article>
      <article class="workflow-step reveal"><div class="step-index">03</div><div><h3><?= cp_t('حدد الموعد', 'Set the time') ?></h3><p><?= cp_t('اختر التاريخ والوقت والمنطقة الزمنية المناسبة.', 'Choose the date, time, and preferred time zone.') ?></p></div><span class="step-symbol">◷</span></article>
      <article class="workflow-step workflow-step-muted reveal"><div class="step-index">04</div><div><h3><?= cp_t('تابع الحالة', 'Track the status') ?></h3><p><?= cp_t('ستظهر حالة النشر بعد تفعيل الربط الرسمي واعتماد الصلاحيات.', 'Publishing status will be available after the official integration and permissions are enabled.') ?></p></div><span class="step-symbol">↗</span></article>
    </div>
  </div>
</section>

<section class="section roadmap-section" id="roadmap">
  <div class="container roadmap-panel reveal">
    <div class="roadmap-copy"><span class="section-kicker"><?= cp_t('نبنيها بعناية', 'Built with care') ?></span><h2><?= cp_t('الخطوة القادمة،<br><em>بشفافية.</em>', 'What comes next,<br><em>with transparency.</em>') ?></h2><p><?= cp_t('CoralPost ما زال قيد التطوير. نعمل على استكمال الخادم الآمن، وربط TikTok الرسمي، واختبار تدفق النشر قبل الإعلان عن توفر الخدمة.', 'CoralPost is still in development. We are working on the secure backend, official TikTok connection, and publishing-flow tests before announcing availability.') ?></p></div>
    <div class="roadmap-list"><div class="roadmap-item done"><span class="roadmap-mark">✓</span><div><b><?= cp_t('هوية وتجربة التطبيق', 'App identity and experience') ?></b><small><?= cp_t('الأساس البصري والواجهات الأولية', 'Visual system and initial app screens') ?></small></div><span class="roadmap-state"><?= cp_t('منجز أولياً', 'Initial') ?></span></div><div class="roadmap-item current"><span class="roadmap-mark">02</span><div><b><?= cp_t('الموقع والصفحات القانونية', 'Website and legal pages') ?></b><small><?= cp_t('تعريف المشروع وتجهيز الروابط العامة', 'Project information and public links') ?></small></div><span class="roadmap-state"><?= cp_t('الآن', 'Now') ?></span></div><div class="roadmap-item"><span class="roadmap-mark">03</span><div><b><?= cp_t('الخادم والجدولة', 'Backend and scheduling') ?></b><small><?= cp_t('قاعدة البيانات والمهام السحابية', 'Database and cloud jobs') ?></small></div><span class="roadmap-state"><?= cp_t('قادم', 'Next') ?></span></div><div class="roadmap-item"><span class="roadmap-mark">04</span><div><b><?= cp_t('اعتماد TikTok والاختبارات', 'TikTok review and testing') ?></b><small><?= cp_t('وفق الصلاحيات ومتطلبات المنصة', 'Subject to platform permissions and requirements') ?></small></div><span class="roadmap-state"><?= cp_t('لاحقاً', 'Later') ?></span></div></div>
  </div>
</section>

<section class="closing-section"><div class="container closing-inner reveal"><div class="closing-mark"><img src="assets/images/coralpost-app-icon.png" alt="" width="88" height="88"></div><div><span class="section-kicker"><?= cp_t('مساحة للمحتوى الذي تحبه', 'A space for the work you love') ?></span><h2><?= cp_t('خطط بهدوء.<br><em>واصنع أكثر.</em>', 'Plan with calm.<br><em>Create with focus.</em>') ?></h2></div><a class="button button-light" href="<?= cp_url('support.php') ?>"><?= cp_t('تواصل مع المشروع', 'Get in touch') ?><span class="button-arrow" aria-hidden="true">↗</span></a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>

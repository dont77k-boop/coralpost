</main>
<footer class="site-footer">
  <div class="container footer-top">
    <div class="footer-brand-block">
      <a class="brand footer-brand" href="<?= cp_url('index.php') ?>">
        <img src="assets/images/logo-mark.svg" alt="" width="38" height="38">
        <span class="brand-word">Coral<span>Post</span><small><?= cp_t('مساحة أهدأ لصناعة المحتوى', 'A calmer space for creators') ?></small></span>
      </a>
      <p><?= cp_t('نساعد صنّاع المحتوى على ترتيب أفكارهم وفيديوهاتهم ومواعيدهم في مكان واحد.', 'A thoughtful workspace for organizing ideas, videos, and publishing plans in one place.') ?></p>
    </div>
    <div class="footer-links">
      <strong><?= cp_t('استكشف', 'Explore') ?></strong>
      <a href="<?= cp_url('index.php', '#features') ?>"><?= cp_t('المميزات', 'Features') ?></a>
      <a href="<?= cp_url('support.php') ?>"><?= cp_t('الدعم والأسئلة', 'Support & FAQ') ?></a>
    </div>
    <div class="footer-links">
      <strong><?= cp_t('معلومات قانونية', 'Legal') ?></strong>
      <a href="<?= cp_url('privacy.php') ?>"><?= cp_t('سياسة الخصوصية', 'Privacy policy') ?></a>
      <a href="<?= cp_url('terms.php') ?>"><?= cp_t('شروط الاستخدام', 'Terms of service') ?></a>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <?= date('Y') ?> CoralPost. <?= cp_t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></span>
    <span class="independent-note"><?= cp_t('CoralPost مشروع مستقل وغير تابع لـ TikTok.', 'CoralPost is an independent project and is not affiliated with TikTok.') ?></span>
  </div>
</footer>
<script src="assets/js/site.js?v=1.0.0" defer></script>
</body>
</html>

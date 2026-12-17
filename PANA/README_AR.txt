CORALPOST WEBSITE — PHP PACKAGE
================================

محتويات الحزمة
- index.php: الصفحة الرئيسية.
- privacy.php: سياسة الخصوصية.
- terms.php: شروط الاستخدام.
- support.php: الدعم والأسئلة الشائعة.
- config.php: إعدادات الموقع واللغة وبريد الدعم.
- includes/: القالب المشترك للهيدر والفوتر.
- assets/: ملفات التصميم والشعار وأيقونة التطبيق والخطوط والـ JavaScript.

المتطلبات
- PHP 8.0 أو أحدث (الكود متوافق مع PHP 8.0+).
- لا يحتاج Composer أو Node.js أو قاعدة بيانات.
- مصمم للرفع إلى مجلد htdocs على InfinityFree.

الدومين المجاني المقترح
1) coralpost.free.je
2) coralpost.ifree.page
3) coralpost.infy.click
التوفر غير مضمون؛ اختر أول اسم متاح في لوحة InfinityFree.

طريقة الرفع من الهاتف
1) أنشئ حساباً في https://app.infinityfree.com/.
2) أنشئ Hosting Account جديداً واختر Free Subdomain.
3) جرّب coralpost.free.je، وإذا لم يكن متاحاً جرّب ifree.page أو infy.click.
4) بعد إنشاء الحساب افتح File Manager.
5) افتح مجلد htdocs.
6) احذف ملف index.html الافتراضي إن وجد.
7) ارفع ملف CoralPost_Website_PHP.zip إلى htdocs ثم فك الضغط هناك.
8) تأكد أن index.php موجود مباشرة داخل htdocs، وليس داخل مجلد فرعي.
9) افتح رابط الموقع عبر HTTPS وجرب العربية والإنجليزية وصفحات Privacy وTerms وSupport.
10) فعّل SSL من لوحة InfinityFree إذا لم يظهر HTTPS تلقائياً، ثم انتظر تفعيل الشهادة.

قبل إرسال روابط TikTok للمراجعة
- أضف بريد دعم حقيقياً تراقبه في config.php داخل CORALPOST_SUPPORT_EMAIL.
- ضع اسم الدومين النهائي في CORALPOST_SITE_URL.
- راجع سياسة الخصوصية والشروط لتطابق وظائف التطبيق الفعلية قبل إرسال الطلب.
- لا ترسل للمراجعة وصفاً يدعي أن النشر التلقائي يعمل قبل إكمال التكامل واختباره.
- روابط الصفحات ستكون مثلاً:
  https://YOUR-DOMAIN/privacy.php
  https://YOUR-DOMAIN/terms.php
  https://YOUR-DOMAIN/support.php

ملاحظة تقنية مهمة
InfinityFree مناسب لاستضافة الموقع التعريفي وصفحات PHP القانونية. الخطة المجانية لا توفر Cron Jobs أو عمليات خلفية مستمرة أو SSH/Node.js. لذلك لا تستضف Queue Worker الخاص بجدولة TikTok على هذه الخطة. نحتاج لاحقاً Backend منفصلاً يدعم المهام المجدولة والتشغيل المستمر وقاعدة البيانات والتخزين الآمن للفيديوهات.

الأمان
- لا ترفع Client Secret أو Access Token أو Refresh Token إلى ملفات الموقع العامة.
- لا تطلب كلمة مرور TikTok من المستخدم.
- لا تستخدم هذا الموقع لتخزين ملفات فيديو خاصة أو رموز OAuth.
- لا يوجد نموذج اتصال يخزن بيانات المستخدم؛ أضف بريد دعم مراقب قبل الإطلاق.

التخصيص
- الألوان في assets/css/style.css ضمن متغيرات :root.
- الشعار المتجهي: assets/images/logo-mark.svg.
- أيقونة التطبيق ثلاثية الأبعاد: assets/images/coralpost-app-icon.png.
- اللغة الافتراضية عربية، ويمكن التبديل إلى الإنجليزية من أعلى الموقع.

# Sanayeeweekly — جلا وېب‌پاڼه او Android/iPhone تجربه

دا Repository یوازې د Sanayeeweekly خپل کوډ لري؛ له Afghan Voice سره هېڅ اړیکه نه لري. په دې کې د WordPress ځانګړی قالب، د Android عامه لوستونکو اپ، PWA او GitHub Actions شامل دي. د WordPress اصلي فایلونه به د نوي سایټ په جلا کوربه‌توب کې د Softaculous له لارې نصب شي؛ د WordPress اصلي core دلته د GitHub د غیرضروري لویوالي د مخنیوي لپاره نه دی ساتل شوی.

## د پروژې جوړښت
- `wordpress-theme/sanayeeweekly/` — د نوي سایټ ځانګړی WordPress قالب.
- `release-files/sanayeeweekly-theme.zip` — د WordPress لپاره د نصب تیار قالب.
- `android-app/` — د عامو لوستونکو Android اپ.
- `.github/workflows/build-android.yml` — د Android APK اتومات جوړول.
- `sanayeeweekly-logo-original.jpg` — اصلي لوګو.

## د وېب‌پاڼې نصب
1. د Sanayeeweekly لپاره جلا WordPress نصب او نوی database جوړ کړه.
2. HTTPS فعال کړه.
3. WordPress Dashboard > Appearance > Themes > Add New > Upload Theme ته لاړ شه.
4. قالب پورته او Activate کړه.
5. Settings > Permalinks کې Post name وټاکه.
6. د «خبر خپور کړئ» فورمه وکاروه؛ د «اوونیزه» کټګورۍ لپاره PDF هم پورته کېدای شي.

## Android
په GitHub Actions کې `Build Sanayeeweekly Android App` workflow اجرا کړه او د وېب‌پاڼې HTTPS پته ورکړه. د بریالي build وروسته `Sanayeeweekly-Android-APK` artifact ښکته کړه.

## iPhone
د Safari له لارې وېب‌پاڼه پرانیزه > Share > Add to Home Screen. دا PWA ده، نه اصلي App Store IPA. د IPA لپاره Apple Developer حساب او Mac/Xcode ته اړتیا ده.

## د افغان غږ خوندي ساتل
د افغان غږ ډیټابېس، `wp-config.php`، uploads، فایلونه، قالب او ډومېن مه بدلوئ. Sanayeeweekly باید د جلا WordPress نصب، database او login له لارې وچلېږي.

# Sanayeeweekly — جلا وېب‌پاڼه او موبایل اپ

دا پروژه د Sanayeeweekly لپاره ده. د Afghan Voice پخوانی وېب‌سایټ، ډیټابېس، اپلوډونه او ډومېن نه بدلوي.

## جوړښت
- `wordpress-theme/sanayeeweekly/` — ځانګړی WordPress قالب.
- `.github/workflows/build-android.yml` — د WordPress قالب ZIP او Android APK جوړوي.
- `android-app/` — د عامو لوستونکو لپاره Android WebView اپ.
- PWA manifest او service worker — د iPhone لپاره د Safari له لارې Add to Home Screen.

## د WordPress نصب
1. په `https://sanayeeweekly.wuaze.com` کې جلا WordPress نصب کړئ او نوی database ورته جوړ کړئ.
2. HTTPS فعال کړئ.
3. GitHub Actions د `Sanayeeweekly-WordPress-Theme` په نوم ZIP جوړوي.
4. د WordPress Dashboard > Appearance > Themes > Add New > Upload Theme له لارې یې نصب او Activate کړئ.
5. د خبرونو خپرولو لپاره د Dashboard «خبر خپور کړئ» وکاروئ.
6. د PDF د پورته کولو لپاره د «اوونیزه» کټګوري انتخاب او PDF فایل ورزیات کړئ. یوازې حقیقي PDF او تر ۱۰ MB پورې فایل منل کېږي.

## Android
د GitHub Actions د `Build Android APK` job له بریالي کېدو وروسته `Sanayeeweekly-Android-APK` artifact ښکته کړئ. APK د عامو لوستونکو لپاره دی.

## iPhone
Safari کې وېب‌پاڼه خلاصه کړئ > Share > Add to Home Screen. دا PWA ده، د App Store اصلي IPA نه دی. د اصلي iOS اپ لپاره Apple Developer حساب او Mac/Xcode ته اړتیا ده.

## امنیت او د افغان غږ ساتنه
د افغان غږ ډیټابېس، wp-config.php، uploads، قالب او ډومېن مه بدلوئ. د Sanayeeweekly لپاره نوی WordPress نصب، نوی database او جلا اداري حساب وکاروئ. د WordPress بشپړ core فایلونه په دې Repository کې نه ساتل کېږي؛ کوربه‌توب کې یې د Softaculous له لارې نصب کړئ.

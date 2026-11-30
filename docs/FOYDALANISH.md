# Foydalanish qo'llanmasi

Sayt: **https://mt.regofis.uz**. Interfeys qoraqalpoqcha ochiladi, o'zbekchaga yuqoridagi til tugmasi bilan o'tiladi.

Tizimda uchta rol bor. Bir xodimda bir nechta rol bo'lishi mumkin: masalan, O'quv bo'limi xodimi o'zi ham dars o'tsa — unga O'qituvchi roli ham beriladi.

| Rol | Nima qila oladi |
|---|---|
| **O'qituvchi** | Dars yaratadi, boshlaydi, yakunlaydi; haftalik darslar jadvalini yuritadi. Faqat o'z darslarini, ularning davomati va video yozuvlarini ko'radi |
| **O'quv bo'limi** | Barcha guruhlar va darslarni ko'radi, efirdagi darslarni kuzatadi, hisobot va Excel fayllarini oladi, guruh talabalarini yuritadi (HEMIS ID, HEMIS SYNC), yangi foydalanuvchilarni tasdiqlaydi. Dars yaratmaydi; rollar, Zoom, sozlamalar va o'quv yillarini o'zgartirmaydi |
| **Administrator** | Hammasi: foydalanuvchilar va rollar, Zoom akkauntlar, guruhlar, dars vaqtlari, o'quv yillari, umumiy sozlamalar, amallar tarixi |

---

## Hamma uchun

### Tizimga kirish

1. **mt.regofis.uz** ni oching va **"HEMIS orqali kirish"** tugmasini bosing.
2. HEMIS sahifasida odatdagi login va parolingizni kiriting.
3. Birinchi marta kirsangiz, hisobingiz **"Tasdiq kutmoqda"** holatida bo'ladi. Administrator tasdiqlagach, ishlashingiz mumkin.

Tizim HEMIS'dan faqat familiya, ism, otasining ismi, HEMIS ID va rasmingizni oladi va har kirishda yangilaydi. Saytda ismlar **FAMILIYA ISM** ko'rinishida chiqadi.

### Telegram'ni ulash (bir marta)

1. Chap menyuning pastidagi ismingizni bosing, **Profil** sahifasi ochiladi.
2. **"Telegram'ni ulash"** → telefonda QR kodni skanerlang yoki kompyuterda **"Telegram'da ochish"** ni bosing.
3. Botda **Start** tugmasini bosing. Sahifada "Telegram ulandi" xabari chiqadi.

Har bir dars uchun Telegram'ga **"Darsni boshlash"** va **"Guruhga yuborish"** tugmalari keladi.

---

## O'qituvchi uchun

### Dars yaratish

1. **"Dars yaratish"** tugmasini bosing.
2. **Qachon?** — kunni (bugun yoki keyingi kunlar) va juftlikni tanlang. Dars faqat jadvaldagi juftlikka yaratiladi; boshlangan juftlik tanlanmaydi (soat 11:30 dan keyin 11:30–12:50 juftligi yopiq). Yakshanba — dam olish kuni: bu kunga dars ham, haftalik dars ham qo'shib bo'lmaydi.
3. **Qaysi guruh?** — kursni, keyin guruhni tanlang. Shu vaqtda boshqa darsi bor guruhlar **"Band"** deb ko'rsatiladi. Bir nechta guruhga birga o'tiladigan dars uchun **Ma'ruza** ni yoqing va guruhlarni belgilang (pastga qarang).
4. **Zoom host** — dars o'tkaziladigan Zoom hisobi. **Avtomatik** qoldirilsa, birinchi bo'sh host olinadi. Band hostlar tanlanmaydi: bir host bir vaqtda faqat bitta dars o'tkaza oladi.
5. **Mavzu** — ixtiyoriy.
6. **Har hafta takrorlash** — belgilansa, dars har hafta shu kuni va shu juftlikda avtomatik yaratiladi (pastga qarang).
7. **"Darsni yaratish"**.

Dars yaratilgach, oynada talabalar havolasi va kirish kodi chiqadi:

- **Darsni boshlash** — Zoom'ni host (boshlovchi) sifatida ochadi;
- **Nusxalash** — havolani nusxalaydi;
- **Guruhga Telegram orqali yuborish** — Telegram'ni ochadi, guruh chatini tanlab havolani yuborasiz.

### Ma'ruza: bir nechta guruh birga

**Ma'ruza** yoqilsa, 2–3 (ko'pi bilan 6) guruhni belgilaysiz — hammasi **bitta Zoom uchrashuviga** kiradi, havola bitta. Har xil kurs guruhlarini ham tanlash mumkin. Guruhlardan birida shu vaqtda boshqa dars bo'lsa, ma'ruza yaratilmaydi va qaysi guruh band ekani yoziladi; ma'ruzadagi guruhlarga shu vaqtga alohida dars ham yaratib bo'lmaydi. Haftalik dars ham ma'ruza bo'lishi mumkin.

Ro'yxatlarda, kalendarda va monitoringda ma'ruza **"Ma'ruza"** belgisi va barcha guruhlar nomi bilan chiqadi; guruh bo'yicha filtrda ma'ruza har bir guruhida ko'rinadi.

**Davomat** guruhlar bo'yicha bo'linadi: har bir talaba o'z guruhida. Zoom'dagi ismi hech bir guruh talabasiga mos kelmagan qatnashchi **"Guruhi aniqlanmagan"** bo'limiga tushadi (ma'ruzada tizim yangi talabani o'zi yaratmaydi — qaysi guruhga tegishli ekani noma'lum). Uning guruhini tanlang — u shu guruhga qo'shiladi va keyingi darslarda avtomatik taniladi. Guruhlarning amaliy darslari o'tgani sari talabalar ismlari eslab qolinadi, shuning uchun aniqlanmaganlar odatda kamayib boradi.

Semestr hisobotida ma'ruza va amaliy darslardagi qatnashuv **alohida ustunlarda** ko'rsatiladi (saytda va Excel'da).

### Kalendar va haftalik darslar

**Kalendar** sahifasi haftani kunlar bo'yicha ko'rsatadi: yaratilgan darslar va haftalik jadvaldan kelayotgan darslar. **Oldingi hafta / Bu hafta / Keyingi hafta** bilan o'tiladi.

**Haftalik dars qo'shish**: hafta kuni, juftlik, guruh, Zoom host (yoki avtomatik), boshlanish va (ixtiyoriy) tugash sanasi. Tizim har hafta **dars kuni, boshlanishidan 1 soat oldin** Zoom uchrashuvini yaratadi, **30 daqiqa oldin** esa Telegram'ingizga eslatma yuboradi: guruh, vaqt, mavzu, kirish kodi, talabalar havolasi hamda **Darsni boshlash** va **Guruhga yuborish** tugmalari. Kalendar orqali boshqa kunga oldindan qo'yilgan darslar uchun ham shunday eslatma keladi. Tanlangan host o'sha kuni band bo'lsa, boshqa bo'sh host olinadi; bo'sh host bo'lmasa, dars yaratilmaydi va sababi Kalendar'da hamda Telegram'da yoziladi.

Kalendar'dagi darsni bossangiz:

- **Shu kunni bekor qilish** — faqat shu haftadagi dars o'tkazilmaydi (masalan, bayram). **Qayta rejaga qo'shish** bilan qaytariladi;
- **Jadvalni to'xtatish** — keyingi haftalarda dars yaratilmaydi. O'tgan darslar va hisobotlar saqlanadi.

Administrator kalendarni boshqarish huquqini o'chirib qo'ygan bo'lsa, siz jadvalni faqat ko'rasiz.

### Darsni boshlash va yakunlash

Bosh sahifadagi **"Efirda"** paneli hozir davom etayotgan darslarni ko'rsatadi: qancha vaqt qolgani, Zoom'ni ochish va havolani yuborish tugmalari shu yerda.

**Darsni boshlash** bosilganda (saytda yoki Telegram'da) Zoom host akkauntining ismi sizning nomingizga o'zgaradi — masalan, **QUDAYNAZAROV M.S.**: talabalar darsni kim o'tayotganini ko'radi. Bitta host bir vaqtda faqat bitta darsda bo'lgani uchun ismlar aralashmaydi. Zoom'ga host akkaunti bilan to'g'ridan-to'g'ri (tizimni chetlab) kirsangiz, ism o'zgarmaydi.

**Yakunlash** tugmasi Zoom uchrashuvini barcha ishtirokchilar uchun yopadi. Hali boshlanmagan dars yakunlansa, u **"Bekor qilingan"** bo'ladi. Vaqti tugagan dars avtomatik **"Yakunlangan"** holatiga o'tadi.

**Bekor qilingan darsni o'chirish** (faqat Administrator): darslar ro'yxatida yoki dars sahifasida bekor qilingan dars yonidagi **O'chirish** tugmasi. Dars ro'yxat, kalendar va hisobotlardan butunlay o'chiriladi, Zoom'da uchrashuv qolgan bo'lsa — u ham. Haftalik darsning kuni bo'lsa, kalendarda shu kun "bekor qilingan" bo'lib qoladi va tizim darsni qayta yaratmaydi. O'tkazilgan yoki rejalashtirilgan darslarni o'chirib bo'lmaydi.

> Host havolasi faqat sizga beriladi va har safar yangidan olinadi. Uni boshqalarga yubormang. Talabalarga faqat **talabalar havolasini** yuboring.

### Darslar ro'yxati

**Darslar** sahifasida holat, guruh, **semestr** (o'tgan o'quv yillari — arxiv) va sana bo'yicha filtrlash mumkin. Har bir dars ostida Zoom'dagi haqiqiy holat belgilar bilan ko'rinadi: haqiqiy vaqt va davomiyligi, necha daqiqa kech boshlangani, nechta talaba qatnashgani.

### Dars sahifasi: qatnashish va video

Guruh nomini yoki **Davomat** (qoraqalpoqchada **Qatnastı biliw**) tugmasini bosing:

- **Jadval bo'yicha / Zoom'da boshlandi / Davom etdi / Qatnashdi** — rejadagi va haqiqiy vaqt;
- har bir talaba uchun vaqt chizig'i: darsda qachon bo'lgani (uzilib qayta kirgan bo'lsa — bo'laklar bilan), necha daqiqa kechikkani, jami vaqti va foizi; foizi **"Darsda qatnashgan hisoblanish chegarasi"**dan (Umumiy sozlamalar) kam bo'lgan talaba xira yozuv va sariq chiziq bilan ko'rsatiladi — u darsda bo'lgan hisoblanmaydi;
- **Excel (.xlsx)** — ro'yxatni yuklab olish;
- **Video yozuv** — yozish yoqilgan bo'lsa, dars tugagach yozuv shu yerda paydo bo'ladi: sahifaning o'zida ko'riladi (istalgan joyiga o'tish mumkin) yoki **Yuklab olish**.

Qatnashuv dars tugaganidan bir necha daqiqa keyin Zoom hisobotidan olinadi. Talabalar tizimga kirmaydi — ular Zoom'dagi ismi bo'yicha aniqlanadi, shuning uchun talabalarga Zoom'ga **to'liq familiya va ism** bilan kirishni ayting.

---

## O'quv bo'limi uchun

### Monitoring

**Monitoring** sahifasi bugungi darslarni ko'rsatadi:

- **Efirda** — hozir Zoom'da davom etayotgan darslar va har birida nechta talaba borligi. Darsni tanlasangiz, o'ng tomonda kim hozir darsda ekani va qachon kirgani chiqadi. Ro'yxat har **30 soniyada** yangilanadi.
- **Zoom ochish** — darsga oddiy qatnashchi sifatida kirasiz (host emas). Ismingiz qatnashchilar ro'yxatiga tushadi; u talabalar orasida chiqsa, guruh talabalari sahifasida **"Talaba emas"** deb belgilang. Belgilangan qatnashchi umumiy ro'yxatdan olinadi (HEMIS ID maydoni ham chiqmaydi, HEMIS SYNC unga so'rov yubormaydi) va jadval ostidagi **"Talaba emas deb belgilanganlar"** bo'limiga o'tadi — u yerdan **Talaba sifatida hisoblash** bilan qaytariladi.

**Boshqa guruhga o'tkazish** — talaba noto'g'ri guruhda aniqlangan bo'lsa (masalan, boshqa guruh darsiga kirgan) yoki guruhi almashgan bo'lsa: qatordagi **⋯ → Boshqa guruhga o'tkazish** yoki bir nechtasini belgilab, pastdagi paneldan **Guruhga o'tkazish**. Talabaning Zoom ID va ismlari ham yangi guruhga o'tadi — keyingi darslarda u shu guruhda taniladi; o'tgan darslardagi qatnashuvi saqlanadi. Yangi guruhda xuddi shu HEMIS ID li talaba bo'lsa, ikkalasi avtomatik birlashtiriladi.
- **Bugun kutilmoqda** — jadvaldagi, lekin host hali boshlamagan darslar.
- **Bugun yakunlangan** — tugagan darslar, qatnashgan talabalar soni va **Hisobot** tugmasi (dars sahifasi, Excel).

### Hisobotlar

**Hisobotlar** sahifasida ikki tur bor.

**Semestr yakuni** — o'quv yili va semestrni tanlang. Guruhlar kesimida: o'tkazilgan va o'tkazilmagan darslar, Zoom'dagi umumiy vaqt, dars boshiga o'rtacha qatnashuv. Guruhni bossangiz — talabalar bo'yicha: nechta darsda qatnashgani, jami vaqti, vaqt foizi, o'rtacha kechikishi va **O'zlashtirish taxmini** (Qoniqarsiz, Sust, Qoniqarli, O'rtacha, Yaxshi, A'lo). Hisobot birinchi darsdan keyinoq ko'rinadi va har dars bilan yangilanadi. **Excel (.xlsx)** — bitta guruh yoki barcha guruhlar.

> O'zlashtirish taxmini faqat Zoom'dagi qatnashuvdan hisoblanadi — bu baho emas. Mezonni Administrator **Umumiy sozlamalar** da belgilaydi.

Ma'ruzalar bo'lsa, guruh hisobotida **Ma'ruza** va **Amaliy** ustunlari qo'shiladi: talaba nechta ma'ruza va nechta amaliy darsda qatnashgani va foizi. Ma'ruza unga qo'shilgan har bir guruh hisobotida hisoblanadi, lekin har guruhda faqat shu guruh talabalari.

**Davr bo'yicha** — tanlangan sanalar oralig'idagi umumiy ko'rsatkichlar (shundan nechtasi ma'ruza): o'qituvchilar va guruhlar kesimida darslar soni, o'tkazilmagan va kech boshlangan darslar, o'qituvchilarning o'rtacha kechikishi. **Darslar** sahifasidagi filtrlangan ro'yxat ham Excel'ga yuklanadi.

### Guruh talabalari

**Guruhlar** → guruh nomi. Tanlangan davr bo'yicha har bir talaba: qatnashgan darslar, jami vaqt va foiz, o'rtacha kechikish.

- **HEMIS ID** — har bir talaba qatorida maydon bor. ID'larni kiriting va pastdagi **HEMIS SYNC** tugmasini bosing: HEMIS'dan haqiqiy F.I.Sh. va rasm olinadi. Faqat yangi kiritilgan yoki o'zgargan ID'lar so'raladi, oldin olinganlari qayta so'ralmaydi. Topilmagan ID qatorida **"HEMIS'da topilmadi"** yoziladi.
- **Birlashtirish** — bir talaba turli ism bilan kirgan bo'lsa ("Madina T." va "Madina Tursınbaeva"), qatorlarni belgilang → **Birlashtirish** → qaysi nom qolishini tanlang. Davomat qayta hisoblanadi, keyingi darslarda bu ismlar avtomatik taniladi.
- **Nomini o'zgartirish** (⋯) — hisobotlarda ko'rinadigan nom.
- **Talaba emas** (⋯) — o'qituvchining shaxsiy hisobi, kuzatuvchi yoki "iPhone" kabi yozuvlar hisobotlarda hisobga olinmaydi.

### Yangi foydalanuvchilarni tasdiqlash

Xodim birinchi marta HEMIS orqali kirganda **"Tasdiq kutmoqda"** holatida bo'ladi, sizga Telegram'da xabar keladi. **Foydalanuvchilar** sahifasida uning qatoridagi **Tasdiqlash** tugmasini bosing. Rolni (O'qituvchi, O'quv bo'limi, Administrator) berish, bloklash va o'chirish — Administrator vakolatida.

**Faollik** ustunida foydalanuvchi hozir **Onlayn** (avatarida yashil nuqta) yoki **Oflayn** ekani va oxirgi marta qachon faol bo'lgani ("12 daqiqa oldin", "kecha 18:20") ko'rinadi. Sayt ochiq va ko'rinib turgan bo'lsa, foydalanuvchi onlayn hisoblanadi; 3 daqiqa faollik bo'lmasa — oflayn. Ustunni (yoki **⋯ → Kirish tarixi**) bossangiz, **kirish tarixi** ochiladi: har kuni qachon kirgan va chiqqan, qancha vaqt bo'lgan, qaysi qurilma (brauzer, tizim) va IP manzildan. "Chiqdi" — chiqish tugmasini bosgan; "Sahifani yopgan" — sahifani yopgan yoki 15 daqiqadan ko'p faol bo'lmagan. Tarix 180 kun saqlanadi.

### O'quv yillari

**O'quv yillari** sahifasida yillar va ularning **Kuzgi** va **Bahorgi** semestrlari ko'rinadi. Har bir dars sanasiga qarab semestrga biriktiriladi va o'quv yili arxivlangach ham hisobotlarda saqlanadi. O'zgartirish — Administrator vakolatida.

---

## Administrator uchun

### Birinchi sozlash tartibi

1. **Zoom akkauntlar**: Server-to-Server OAuth ma'lumotlarini kiriting → **Ulanishni tekshirish** → **Zoom hostlar → Zoom'dan yangilash** ([O'rnatish, 12-bo'lim](ORNATISH.md#12-zoom-ulash)).
2. **Dars vaqtlari**: juftliklarni tekshiring (standart: 13:00, 14:30, 16:00, 17:30, 19:00; 80 daqiqa).
3. **O'quv yillari**: joriy o'quv yili va ikki semestr sanalarini kiriting.
4. **Guruhlar → Guruh qo'shish**: nomi, kursi, Zoom akkaunt, (ixtiyoriy) standart host.
5. **Foydalanuvchilar**: O'quv bo'limi xodimlariga rol bering.
6. **Umumiy sozlamalar**: o'zlashtirish taxmini mezoni, video yozuvlar.

### Foydalanuvchilar

**Foydalanuvchilar** sahifasida xodimlarni holat bo'yicha (Tasdiq kutmoqda, Faol, Bloklangan) va ism yoki HEMIS ID bo'yicha topasiz. Yangi xodim kirganda menyuda son ko'rinadi va Telegram'ga xabar keladi.

- **Tasdiqlash** — xodim ishlay boshlaydi.
- **Bloklash / Faollashtirish** — bloklangan xodimning ochiq sessiyasi darhol tugaydi va u qayta kira olmaydi.
- **⋯ → Rol va sozlamalar**:
  - **Rollar** — O'qituvchi, O'quv bo'limi, Administrator. O'z rolingizni o'zgartira olmaysiz (tasodifan tizimdan chiqib qolmaslik uchun);
  - **Ism-sharif** — vaqtincha tuzatish: xodim keyingi safar HEMIS orqali kirganda HEMIS'dagi ism bilan yangilanadi;
  - **Kalendarni boshqarish** — haftalik darslarni rejalashtirish va bekor qilish huquqi (standart: yoqilgan);
  - **HEMIS ID** — eski tizimdan ko'chirilgan xodimni HEMIS hisobiga bog'lash uchun.
- **⋯ → O'chirish** — xodim kira olmaydi, uning darslari tarixi hisobotlarda qoladi.

### Guruhlar va hostlar

**Guruhlar** sahifasida guruh qo'shiladi va tahrirlanadi. **"Faol"** kalitini o'chirsangiz, bu guruhga dars yaratilmaydi (masalan, ta'til yoki amaliyot paytida).

**Zoom akkauntlar** sahifasida har bir akkaunt hostlari ro'yxati bor: litsenziyasi (Licensed yoki Basic, 40 daqiqa) va ochiq darslari. Zoom'da yangi foydalanuvchi qo'shilsa, **Zoom'dan yangilash** ni bosing.

### O'quv yillari

**O'quv yili qo'shish**: nomi (masalan, 2026–2027), Kuzgi va Bahorgi semestr boshlanish va tugash sanalari. Holatlar:

- **Rejada** — keyingi yil, oldindan kiritilgan;
- **Joriy** — hozirgi yil. Joriy yil bitta bo'ladi: **Joriy qilish** bosilsa, avvalgi joriy yil arxivga o'tadi;
- **Arxiv** — tugagan yil. Darslari va hisobotlari saqlanadi, Darslar va Hisobotlar sahifalarida semestr bo'yicha ochiladi.

Semestr sanalari o'zgartirilsa, darslar yangi sanalarga qarab qayta biriktiriladi. Faqat darslari yo'q o'quv yilini o'chirish mumkin.

### Umumiy sozlamalar

**O'zlashtirish taxmini mezoni:**

- **Nima bo'yicha hisoblansin** — *Jami qatnashgan vaqt* (talaba Zoom'da bo'lgan vaqt ÷ barcha darslar davomiyligi) yoki *Qatnashgan darslar soni* (qatnashgan darslar ÷ o'tkazilgan darslar);
- **Darsda qatnashgan hisoblanish chegarasi** — talaba darsning kamida shuncha foizida bo'lsa, shu darsga qatnashgan hisoblanadi (standart 50%);
- **Darajalar chegarasi** — Sust 30%, Qoniqarli 50%, O'rtacha 65%, Yaxshi 80%, A'lo 90% dan (standart). Hech bir chegaraga yetmagan — Qoniqarsiz.

O'zgartirish barcha semestr hisobotlariga darhol ta'sir qiladi.

**Zoom darslari:**

- **Zoom'ni avtomatik yakunlash, %** — juftlik davomiyligining necha foizida Zoom avtomatik yopilsin. **0** — uzilmaydi; **50** — 80 daqiqalik juftlikda 40-daqiqada; **10** — 8-daqiqada. Masalan, darsning 40 daqiqasi Zoom'da, qolgani Moodle'da topshiriq bo'lsa — 50 kiriting. Yangi yaratiladigan darslar shu davomiylik bilan yaratiladi (dars vaqti va davomat foizi ham shu qismga nisbatan), host vaqtidan keyin ham davom ettirsa, tizim bir daqiqa ichida uchrashuvni yopadi.

- **Host ismini o'qituvchi nomiga o'zgartirish** — darsni boshlashda Zoom host akkauntining ismi o'qituvchining nomiga o'zgaradi (Familiya I.Sh., masalan **QUDAYNAZAROV M.S.**). Zoom ilovasida `user:update:user:admin` ruxsati kerak; ruxsat bo'lmasa dars baribir boshlanadi, sababi shu yerda sariq ogohlantirishda ko'rsatiladi. Tizimdagi host nomi ("KarSU Zoom 1") o'zgarmaydi.

**Video yozuvlar:**

- **Darslarni avtomatik yozib olish** — yangi yaratiladigan darslar Zoom bulutiga yoziladi;
- **Serverga ko'chirgach Zoom'dan o'chirish** — **Savatga** (tavsiya etiladi: 30 kun ichida Zoom'da tiklash mumkin) yoki **Butunlay**. Fayl serverga to'liq ko'chib, hajmi tekshirilmaguncha Zoom'dan hech narsa o'chirilmaydi;
- **Alohida audio faylni ham saqlash** — standart: faqat video;
- **Server xotirasi** — saqlangan hajm, bo'sh joy, Zoom bulutida qolganlar va xato bilan qolganlar.

**Video yozuvlar** sahifasida barcha yozuvlar va ularning holati (Serverda, Navbatda, Xato) ko'rinadi. Xato bilan qolgan yozuvni **Qayta urinish** bilan qayta yuklaysiz.

Tizim faqat **o'z darslarining** yozuvlarini yuklab oladi va Zoom'dan o'chiradi. Shu Zoom akkauntlar bilan tizimdan tashqari o'tkazilgan uchrashuvlar (masalan, PhD seminar) yozuviga tegilmaydi — ular Zoom bulutida qoladi. Avvalroq yuklab olinib qolganlari **"Darsga tegishli emas"** bo'limida ko'rinadi. Ularni Administrator savatcha belgisi bilan serverdan o'chiradi. Dars yozuvlarini o'chirib bo'lmaydi. O'chirish Zoom bulutidagi nusxaga tegmaydi va o'chirilgan yozuv qayta yuklab olinmaydi. Zoom'dagi nusxa avvalroq o'chirilgan bo'lsa, oyna buni ogohlantiradi: Zoom savatida 30 kun saqlanadi, kerak bo'lsa avval yuklab oling.

### Amallar tarixi

Kim, qachon, qaysi amalni bajargani: kirishlar, dars yaratish va yakunlash, rollar, guruh, Zoom va sozlamalar o'zgarishi, video yozuvlarning Zoom'dan o'chirilishi. Yozuvlar 2 yil saqlanadi.

### Profil: ism va parol

**Profil** sahifasida Administrator o'z ism-sharifini (**Ism-sharifni o'zgartirish**) va zaxira login parolini (**Parolni almashtirish**, kamida 12 belgi, harf va raqam) o'zgartiradi.

### HEMIS ishlamay qolsa

Kirish sahifasida HEMIS tugmasi ostida **"Login orqali kirish"** tugmasi bor. Zaxira login serverda `php artisan app:create-admin` buyrug'i bilan yaratiladi ([O'rnatish, 9-bo'lim](ORNATISH.md#9-administrator)). O'qituvchilar uchun zaxira login yo'q.

---

## Ko'p beriladigan savollar

**Guruh "Band" ko'rinyapti, lekin u yerda dars yo'q.**
Shu guruhda tanlangan vaqt bilan kesishadigan dars bor. **Darslar → Efirda / Rejalashtirilgan** da tekshiring. Kerak bo'lsa, darsni **Yakunlash** orqali bo'shating.

**"Bu vaqtda bo'sh host yo'q".**
Akkauntdagi barcha Licensed hostlar shu vaqtda band. Boshqa juftlikni tanlang yoki Administratordan yangi host qo'shishni so'rang.

**Haftalik dars bu hafta yaratilmadi.**
Kalendar'da shu kunni bosing — sababi yozilgan (masalan, bo'sh host yo'q yoki guruh nofaol).

**"Darsni boshlash" bosilganda Zoom ochilmadi.**
Brauzer yangi oynani bloklagan bo'lishi mumkin: manzil satridagi "popup" belgisini bosib ruxsat bering.

**Telegram'dagi "Darsni boshlash" tugmasi ishlamayapti.**
Tugma dars tugashi bilan eskiradi. Dars davom etayotgan bo'lsa, saytdagi tugmadan foydalaning.

**Video yozuv chiqmadi.**
Yozuv faqat Administrator yozishni yoqqandan keyin **yaratilgan** darslarda va Licensed hostlarda bo'ladi. Zoom yozuvni tayyorlashiga odatda dars davomiyligicha vaqt ketadi.

**Ism-familiyam noto'g'ri yozilgan.**
Ma'lumotlar HEMIS'dan olinadi va har kirishda yangilanadi. HEMIS'dagi ma'lumotni to'g'rilating.

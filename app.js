(() => {
  'use strict';

  // 1. Full 6-Language i18n Switcher
  const i18n = {
    hi: {
      liveTv: 'लाइव टीवी',
      brandSub: 'न्यूज़',
      explore: 'एक्सप्लोरर',
      navHome: 'होम',
      navIndia: 'देश',
      navWorld: 'दुनिया',
      navVideo: 'वीडियो',
      navSports: 'खेल',
      navBusiness: 'बिज़नेस',
      navGames: 'गेम्स',
      more: 'अन्य',
      breaking: 'ब्रेकिंग न्यूज़',
      leadBadge: 'बड़ी ख़बर',
      latestNews: 'ताजा ख़बरें',
      videoHeading: 'वीडियो न्यूज़',
      featuredStories: 'प्रमुख श्रेणियाँ',
      gamesTitle: 'डेली गेम्स',
      pollTitle: 'आज का सवाल',
      liveUpdates: 'लाइव अपडेट्स',
      newsletterTitle: 'ABP डेली ब्रीफिंग'
    },
    en: {
      liveTv: 'LIVE TV',
      brandSub: 'NEWS',
      explore: 'Explore',
      navHome: 'Home',
      navIndia: 'India',
      navWorld: 'World',
      navVideo: 'Videos',
      navSports: 'Sports',
      navBusiness: 'Business',
      navGames: 'Games',
      more: 'MORE',
      breaking: 'BREAKING NEWS',
      leadBadge: 'TOP STORY',
      latestNews: 'Latest News',
      videoHeading: 'Video News',
      featuredStories: 'Featured Categories',
      gamesTitle: 'Daily Games',
      pollTitle: 'Poll of the Day',
      liveUpdates: 'Live Updates',
      newsletterTitle: 'ABP Daily Briefing'
    },
    mr: {
      liveTv: 'लाईव्ह टीव्ही',
      brandSub: 'माझा',
      explore: 'एक्सप्लोर',
      navHome: 'मुख्यपृष्ठ',
      navIndia: 'देश',
      navWorld: 'जग',
      navVideo: 'व्हिडिओ',
      navSports: 'क्रीडा',
      navBusiness: 'बिझनेस',
      navGames: 'गेम्स',
      more: 'इतर',
      breaking: 'ताज्या बातम्या',
      leadBadge: 'मोठी बातमी',
      latestNews: 'ताज्या बातम्या',
      videoHeading: 'व्हिडिओ बातम्या',
      featuredStories: 'प्रमुख विभाग',
      gamesTitle: 'डेली गेम्स',
      pollTitle: 'आजचा प्रश्न',
      liveUpdates: 'लाईव्ह अपडेट्स',
      newsletterTitle: 'ABP डेली ब्रीफिंग'
    },
    pa: {
      liveTv: 'ਲਾਈਵ ਟੀਵੀ',
      brandSub: 'ਸਾਂਝਾ',
      explore: 'ਐਕਸਪਲੋਰ',
      navHome: 'ਹੋਮ',
      navIndia: 'ਦੇਸ਼',
      navWorld: 'ਦੁਨੀਆ',
      navVideo: 'ਵੀਡੀਓ',
      navSports: 'ਖੇਡਾਂ',
      navBusiness: 'ਬਿਜ਼ਨਸ',
      navGames: 'ਗੇਮਜ਼',
      more: 'ਹੋਰ',
      breaking: 'ਬ੍ਰੇਕਿੰਗ ਨਿਊਜ਼',
      leadBadge: 'ਵੱਡੀ ਖ਼ਬਰ',
      latestNews: 'ਤਾਜ਼ਾ ਖ਼ਬਰਾਂ',
      videoHeading: 'ਵੀਡੀਓ ਨਿਊਜ਼',
      featuredStories: 'ਮੁੱਖ ਸ਼੍ਰੇਣੀਆਂ',
      gamesTitle: 'ਡੇਲੀ ਗੇਮਜ਼',
      pollTitle: 'ਅੱਜ ਦਾ ਸਵਾਲ',
      liveUpdates: 'ਲਾਈਵ ਅਪਡੇਟਸ',
      newsletterTitle: 'ABP ਡੇਲੀ ਬ੍ਰੀਫਿੰਗ'
    },
    bn: {
      liveTv: 'লাইভ টিভি',
      brandSub: 'আনন্দ',
      explore: 'এক্সপ্লোর',
      navHome: 'হোম',
      navIndia: 'দেশ',
      navWorld: 'বিশ্ব',
      navVideo: 'ভিডিও',
      navSports: 'খেলা',
      navBusiness: 'ব্যবসা',
      navGames: 'গেমস',
      more: 'আরও',
      breaking: 'ব্রেকিং নিউজ',
      leadBadge: 'বড় খবর',
      latestNews: 'তাজা খবর',
      videoHeading: 'ভিডিও নিউজ',
      featuredStories: 'প্রধান বিভাগ',
      gamesTitle: 'ডেইলি গেমস',
      pollTitle: 'আজকের প্রশ্ন',
      liveUpdates: 'লাইভ আপডেটস',
      newsletterTitle: 'ABP ডেইলি ব্রিফিং'
    },
    gu: {
      liveTv: 'લાઈવ ટીવી',
      brandSub: 'અસ્મિતા',
      explore: 'એક્સપ્લોર',
      navHome: 'હોમ',
      navIndia: 'દેશ',
      navWorld: 'દુનિયા',
      navVideo: 'વીડિયો',
      navSports: 'રમતગમત',
      navBusiness: 'બિઝનેસ',
      navGames: 'ગેમ્સ',
      more: 'અન્ય',
      breaking: 'બ્રેકિંગ ન્યૂઝ',
      leadBadge: 'મોટા સમાચાર',
      latestNews: 'તાજા સમાચાર',
      videoHeading: 'વીડિયો ન્યૂઝ',
      featuredStories: 'મુખ્ય શ્રેણીઓ',
      gamesTitle: 'ડેલી ગેમ્સ',
      pollTitle: 'આજનો સવાલ',
      liveUpdates: 'લાઈવ અપડેટ્સ',
      newsletterTitle: 'ABP ડેલી બ્રીફિંગ'
    }
  };

  const langSelect = document.getElementById('language-select');
  if (langSelect) {
    langSelect.addEventListener('change', (e) => {
      const code = e.target.value;
      const dict = i18n[code] || i18n.hi;
      document.documentElement.lang = code;
      document.querySelectorAll('[data-i18n]').forEach((el) => {
        const key = el.getAttribute('data-i18n');
        if (dict[key]) el.textContent = dict[key];
      });
    });
  }

  // 2. Breaking News Ticker
  const breakingItems = [
    'संसद के शीतकालीन सत्र में आर्थिक सुधारों पर बड़ी चर्चा जारी, प्रमुख सूचकांकों में मजबूती का रुख',
    'उत्तर भारत के कई जिलों में सुबह के कोहरे के लिए मौसम विभाग ने जारी किया अलर्ट',
    'टीम इंडिया ने टेस्ट सीरीज से पहले कड़ा अभ्यास किया, युवा तेज गेंदबाजों पर विशेष फोकस',
    'सेमीकंडक्टर और हरित ऊर्जा क्षेत्र में नए निवेश के लिए राष्ट्रीय कार्ययोजना घोषित'
  ];
  let tickerIndex = 0;
  const tickerEl = document.getElementById('breaking-ticker-text');
  const tickerNextBtn = document.getElementById('ticker-next-btn');

  function updateTicker() {
    if (tickerEl) tickerEl.textContent = breakingItems[tickerIndex];
  }
  updateTicker();
  setInterval(() => {
    tickerIndex = (tickerIndex + 1) % breakingItems.length;
    updateTicker();
  }, 6000);

  if (tickerNextBtn) {
    tickerNextBtn.addEventListener('click', () => {
      tickerIndex = (tickerIndex + 1) % breakingItems.length;
      updateTicker();
    });
  }

  // 3. Explore Drawer & More Category Dropdown
  const exploreBtn = document.getElementById('explore');
  const exploreDrawer = document.getElementById('explore-drawer');
  if (exploreBtn && exploreDrawer) {
    exploreBtn.addEventListener('click', () => {
      const isOpen = exploreDrawer.classList.toggle('open');
      exploreBtn.setAttribute('aria-expanded', String(isOpen));
    });
  }

  const moreBtn = document.getElementById('more_category');
  const moreMenu = document.getElementById('more-dropdown-menu');
  if (moreBtn && moreMenu) {
    moreBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = moreMenu.classList.toggle('open');
      moreBtn.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('click', () => {
      moreMenu.classList.remove('open');
      moreBtn.setAttribute('aria-expanded', 'false');
    });
  }

  // 4. Articles Dataset, Category Filtering & Article Reader Modal
  const articles = [
    {
      id: 'lead-1',
      category: 'देश',
      tag: 'बड़ी ख़बर',
      title: 'डिजिटल बुनियादी ढांचे और हरित ऊर्जा निवेश के लिए नई राष्ट्रीय नीति का ऐलान',
      meta: 'नई दिल्ली • 12 मिनट पहले • ABP न्यूज़ ब्यूरो',
      gradient: 'linear-gradient(135deg, var(--surface-teal), var(--hmc-blue))',
      body: [
        'राजधानी में आयोजित उच्च-स्तरीय बैठक के बाद औद्योगिक गलियारों, सेमीकंडक्टर विनिर्माण और स्वच्छ ऊर्जा परियोजनाओं के लिए समयबद्ध रोडमैप जारी किया गया।',
        'नई नीति के तहत राज्यों के बीच डिजिटल कनेक्टिविटी को मजबूत करने, सौर ऊर्जा पार्कों के विस्तार और स्थानीय विनिर्माण को प्रोत्साहन देने के लिए विशेष फंड का प्रावधान किया गया है।',
        'आर्थिक विशेषज्ञों का मानना है कि इससे अगले तीन वर्षों में रोजगार के नए अवसर पैदा होंगे और आपूर्ति श्रृंखला अधिक सुदृढ़ बनेगी।'
      ]
    },
    {
      id: 'art-1',
      category: 'पर्सनल फाइनेंस',
      tag: 'पर्सनल फाइनेंस',
      title: "What If ₹20,000/Month Invested for 10 Years Could Have Grown Into ₹3.95 Cr* Over 20 Years? Customized Investment Plan",
      meta: 'मुंबई • 25 मिनट पहले • बिज़नेस डेस्क',
      gradient: 'linear-gradient(135deg, var(--surface-ochre), var(--dark-brown))',
      body: [
        'नियमित मासिक निवेश (SIP) और कंपाउंडिंग की शक्ति के माध्यम से लंबी अवधि में बड़ा कॉर्पस तैयार किया जा सकता है।',
        'वित्तीय सलाहकारों के अनुसार, लक्ष्य आधारित पोर्टफोलियो में इक्विटी और डेट का संतुलन जोखिम को कम करते हुए बेहतर रिटर्न दे सकता है।'
      ]
    },
    {
      id: 'art-2',
      category: 'पर्यावरण',
      tag: 'पर्यावरण',
      title: 'प्रमुख महानगरों में वायु गुणवत्ता सूचकांक (AQI) की ताज़ा स्थिति और सुधार के उपाय',
      meta: 'नई दिल्ली • 40 मिनट पहले • पर्यावरण डेस्क',
      gradient: 'linear-gradient(135deg, var(--aqi-blue), var(--hmc-blue))',
      body: [
        'सर्दियों के मौसम में हवा की रफ्तार कम होने से महानगरों में वायु गुणवत्ता पर असर पड़ा है।',
        'प्रशासन ने निर्माण स्थलों पर धूल नियंत्रण और सार्वजनिक परिवहन के उपयोग को बढ़ावा देने के लिए विशेष अभियान शुरू किया है।'
      ]
    },
    {
      id: 'art-3',
      category: 'करियर',
      tag: 'करियर',
      title: 'बोर्ड परीक्षा 2027 और प्रतियोगी परीक्षाओं के नए शेड्यूल से जुड़े महत्वपूर्ण दिशा-निर्देश',
      meta: 'लखनऊ • 1 घंटा पहले • शिक्षा डेस्क',
      gradient: 'linear-gradient(135deg, var(--surface-teal), var(--default-category))',
      body: [
        'परीक्षा बोर्ड ने विद्यार्थियों की सुविधा के लिए प्रैक्टिकल और मुख्य परीक्षाओं की तिथियों का प्रारूप जारी किया है।',
        'छात्र आधिकारिक पोर्टल पर जाकर मॉडल प्रश्नपत्र और सैंपल गाइडलाइंस डाउनलोड कर सकते हैं।'
      ]
    },
    {
      id: 'art-4',
      category: 'मनोरंजन',
      tag: 'बॉलीवुड',
      title: 'वीकेंड बॉक्स ऑफिस पर नई फिल्मों की शानदार शुरुआत, दर्शकों की सकारात्मक प्रतिक्रिया',
      meta: 'मुंबई • 1 घंटा पहले • मनोरंजन डेस्क',
      gradient: 'linear-gradient(135deg, var(--prime-logo-color), var(--cc-E13282))',
      body: [
        'इस शुक्रवार रिलीज हुई पारिवारिक और थ्रिलर फिल्मों ने पहले दो दिनों में मजबूत कलेक्शन दर्ज किया है।',
        'मल्टीप्लेक्स के साथ-साथ सिंगल स्क्रीन थिएटरों में भी दर्शकों की अच्छी भीड़ देखी जा रही है।'
      ]
    },
    {
      id: 'art-5',
      category: 'बिज़नेस',
      tag: 'बिज़नेस',
      title: 'बैंकिंग और आईटी शेयरों में खरीदारी से घरेलू बाज़ार में सकारात्मक बढ़त',
      meta: 'मुंबई • 38 मिनट पहले • मार्केट डेस्क',
      gradient: 'linear-gradient(135deg, var(--surface-ochre), var(--orange))',
      body: [
        'विदेशी निवेशकों की लिवाली और तिमाही नतीजों की उम्मीदों से प्रमुख सूचकांकों में मजबूती दर्ज की गई।',
        'मिडकैप और स्मॉलकैप इंडेक्स भी हरे निशान में कारोबार करते नजर आए।'
      ]
    },
    {
      id: 'art-6',
      category: 'खेल',
      tag: 'खेल',
      title: 'टेस्ट सीरीज से पहले भारतीय टीम का अभ्यास सत्र, युवा गेंदबाजों पर खास नज़र',
      meta: 'बेंगलुरु • 1 घंटा पहले • स्पोर्ट्स डेस्क',
      gradient: 'linear-gradient(135deg, var(--surface-umber), var(--crick-new))',
      body: [
        'टीम प्रबंधन ने नेट्स में स्विंग और बाउंस पर काम करने के लिए विशेष सत्र आयोजित किया।',
        'कप्तान और कोचिंग स्टाफ ने युवा खिलाड़ियों के फिटनेस और लाइन-लेंथ की सराहना की।'
      ]
    },
    {
      id: 'art-7',
      category: 'टेक्नोलॉजी',
      tag: 'टेक्नोलॉजी',
      title: 'एआई आधारित क्षेत्रीय भाषा अनुवाद उपकरणों के नए संस्करण लॉन्च',
      meta: 'हैदराबाद • 2 घंटे पहले • टेक डेस्क',
      gradient: 'linear-gradient(135deg, var(--surface-word-art), var(--hmc-blue))',
      body: [
        'नए वॉइस-टू-टेक्स्ट और रियल-टाइम ट्रांसलेशन मॉडल से भारतीय भाषाओं में डिजिटल सामग्री निर्माण और आसान होगा।'
      ]
    },
    {
      id: 'art-8',
      category: 'दुनिया',
      tag: 'दुनिया',
      title: 'वैश्विक ऊर्जा शिखर सम्मेलन में स्वच्छ तकनीक साझेदारी पर प्रमुख देशों की सहमति',
      meta: 'जिनेवा • 3 घंटे पहले • विश्व डेस्क',
      gradient: 'linear-gradient(135deg, var(--hmc-blue), var(--aqi-blue))',
      body: [
        'सम्मेलन में ग्रिड आधुनिकीकरण और बैटरी स्टोरेज रिसर्च में संयुक्त निवेश बढ़ाने पर जोर दिया गया।'
      ]
    }
  ];

  const sideStoriesList = document.getElementById('side-stories-list');
  const categoryGrid = document.getElementById('category-cards-grid');
  const categoryBadge = document.getElementById('category-count-badge');
  let activeCategory = 'all';

  function openArticleModal(article) {
    const backdrop = document.getElementById('article-modal-backdrop');
    if (!backdrop || !article) return;
    document.getElementById('article-modal-tag').textContent = article.tag;
    document.getElementById('article-modal-meta').textContent = article.meta;
    document.getElementById('article-modal-title').textContent = article.title;
    document.getElementById('article-modal-banner').style.background = article.gradient;
    document.getElementById('article-modal-body').innerHTML = article.body.map((p) => `<p style="margin:0;">${p}</p>`).join('');
    document.getElementById('article-copy-status').textContent = '';
    backdrop.classList.add('open');
  }

  function renderSideStories() {
    if (!sideStoriesList) return;
    const thumbs = ['thumb-teal', 'thumb-ochre', 'thumb-umber', 'thumb-purple'];
    const items = articles.slice(5, 9);
    sideStoriesList.innerHTML = items
      .map(
        (a, idx) => `
        <div class="compact-story" data-article-id="${a.id}" tabindex="0" role="button">
          <div class="compact-thumb ${thumbs[idx % thumbs.length]}">${a.category}</div>
          <div>
            <div class="compact-title">${a.title}</div>
            <div class="story-meta">${a.meta.split('•')[1] || 'ताजा'}</div>
          </div>
        </div>`
      )
      .join('');
    sideStoriesList.querySelectorAll('[data-article-id]').forEach((el) => {
      el.addEventListener('click', () => {
        const found = articles.find((x) => x.id === el.getAttribute('data-article-id'));
        openArticleModal(found);
      });
    });
  }

  function renderCategoryGrid() {
    if (!categoryGrid) return;
    const filtered = activeCategory === 'all'
      ? articles.slice(1)
      : articles.filter((a) => a.category === activeCategory);

    if (categoryBadge) {
      categoryBadge.textContent = `${filtered.length} ख़बरें`;
    }

    categoryGrid.innerHTML = filtered
      .map(
        (a) => `
        <article class="news-card" data-article-id="${a.id}" tabindex="0" role="button">
          <div class="news-card-img" style="background: ${a.gradient};">${a.category}</div>
          <div class="news-card-body">
            <span class="news-card-tag">${a.tag}</span>
            <div class="news-card-title">${a.title}</div>
          </div>
        </article>`
      )
      .join('');

    categoryGrid.querySelectorAll('[data-article-id]').forEach((el) => {
      el.addEventListener('click', () => {
        const found = articles.find((x) => x.id === el.getAttribute('data-article-id'));
        openArticleModal(found);
      });
    });
  }

  function setCategory(cat) {
    activeCategory = cat;
    document.querySelectorAll('[data-category]').forEach((btn) => {
      btn.classList.toggle('active', btn.getAttribute('data-category') === cat);
    });
    renderCategoryGrid();
    if (exploreDrawer) exploreDrawer.classList.remove('open');
    if (moreMenu) moreMenu.classList.remove('open');
  }

  document.querySelectorAll('[data-category]').forEach((btn) => {
    btn.addEventListener('click', () => {
      setCategory(btn.getAttribute('data-category'));
      const target = document.getElementById('category-news');
      if (target && btn.getAttribute('data-category') !== 'all') {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  const resetCatBtn = document.getElementById('reset-category-btn');
  if (resetCatBtn) resetCatBtn.addEventListener('click', () => setCategory('all'));

  const leadCard = document.getElementById('lead-story-card');
  if (leadCard) leadCard.addEventListener('click', () => openArticleModal(articles[0]));

  renderSideStories();
  renderCategoryGrid();

  // Article Modal Actions
  const closeArticleBtn = document.getElementById('close-article-modal');
  const articleBackdrop = document.getElementById('article-modal-backdrop');
  if (closeArticleBtn && articleBackdrop) {
    closeArticleBtn.addEventListener('click', () => articleBackdrop.classList.remove('open'));
    articleBackdrop.addEventListener('click', (e) => {
      if (e.target === articleBackdrop) articleBackdrop.classList.remove('open');
    });
  }

  let likes = 24;
  const likeBtn = document.getElementById('article-like-btn');
  const likeCountEl = document.getElementById('article-like-count');
  if (likeBtn && likeCountEl) {
    likeBtn.addEventListener('click', () => {
      likes += 1;
      likeCountEl.textContent = String(likes);
    });
  }

  const copyBtn = document.getElementById('article-copy-btn');
  const copyStatus = document.getElementById('article-copy-status');
  if (copyBtn && copyStatus) {
    copyBtn.addEventListener('click', () => {
      copyStatus.textContent = 'लिंक कॉपी हो गया!';
    });
  }

  // 5. Video Carousel & Live TV / Video Modal
  const videos = [
    { title: 'बजट और आर्थिक सुधारों पर विशेष विश्लेषण', duration: '04:12' },
    { title: 'उत्तर भारत में सर्दी और कोहरे का ताजा हाल', duration: '02:45' },
    { title: 'क्रिकेट: आगामी सीरीज के लिए टीम इंडिया की रणनीति', duration: '03:30' },
    { title: 'टेक्नोलॉजी: भारत में एआई स्टार्टअप्स की नई उड़ान', duration: '05:08' },
    { title: 'शेयर बाज़ार: इस हफ्ते किन सेक्टरों पर रहेगी नज़र', duration: '03:54' },
    { title: 'ऑटोमोबाइल: नई इलेक्ट्रिक एसयूवी का फर्स्ट लुक', duration: '04:40' }
  ];

  let videoOffset = 0;
  const videoCarousel = document.getElementById('video-carousel');
  const prevBtn = document.getElementById('video-prev-btn');
  const nextBtn = document.getElementById('video-next-btn');
  const videoModal = document.getElementById('video-modal-backdrop');
  const videoModalTitle = document.getElementById('video-modal-title');
  const videoStageCaption = document.getElementById('video-stage-caption');

  function openVideoPlayer(title) {
    if (!videoModal) return;
    if (videoModalTitle) videoModalTitle.textContent = title;
    if (videoStageCaption) videoStageCaption.textContent = `${title} — प्लेबैक सक्रिय`;
    videoModal.classList.add('open');
  }

  function renderVideos() {
    if (!videoCarousel) return;
    const visible = [];
    for (let i = 0; i < 4; i++) {
      visible.push(videos[(videoOffset + i) % videos.length]);
    }
    videoCarousel.innerHTML = visible
      .map(
        (v) => `
        <article class="video-card" data-video-title="${v.title}" tabindex="0" role="button">
          <div class="video-poster">
            <div class="play-circle" aria-hidden="true">▶</div>
            <span class="video-duration">${v.duration}</span>
          </div>
          <div class="video-card-body">
            <div class="video-card-title">${v.title}</div>
          </div>
        </article>`
      )
      .join('');

    videoCarousel.querySelectorAll('[data-video-title]').forEach((card) => {
      card.addEventListener('click', () => openVideoPlayer(card.getAttribute('data-video-title')));
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      videoOffset = (videoOffset - 1 + videos.length) % videos.length;
      renderVideos();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      videoOffset = (videoOffset + 1) % videos.length;
      renderVideos();
    });
  }

  const openLiveTvBtn = document.getElementById('open-live-tv-btn');
  const drawerLiveTvBtn = document.getElementById('drawer-live-tv');
  if (openLiveTvBtn) openLiveTvBtn.addEventListener('click', () => openVideoPlayer('ABP न्यूज़ लाइव टीवी'));
  if (drawerLiveTvBtn) drawerLiveTvBtn.addEventListener('click', () => openVideoPlayer('ABP न्यूज़ लाइव टीवी'));

  const closeVideoBtn = document.getElementById('close-video-modal');
  if (closeVideoBtn && videoModal) {
    closeVideoBtn.addEventListener('click', () => videoModal.classList.remove('open'));
    videoModal.addEventListener('click', (e) => {
      if (e.target === videoModal) videoModal.classList.remove('open');
    });
  }

  let muted = false;
  const muteBtn = document.getElementById('video-mute-btn');
  if (muteBtn) {
    muteBtn.addEventListener('click', () => {
      muted = !muted;
      muteBtn.textContent = muted ? '🔇 ऑडियो: बंद' : '🔊 ऑडियो: चालू';
    });
  }

  renderVideos();

  // 8. Quick Poll Widget
  const pollData = [
    { label: 'हाँ, बड़ा लाभ होगा', votes: 890 },
    { label: 'आंशिक असर दिखेगा', votes: 370 },
    { label: 'कहना अभी जल्दी है', votes: 160 }
  ];
  let pollVoted = false;
  const pollOptionsEl = document.getElementById('poll-options');
  const pollTotalEl = document.getElementById('poll-total-votes');

  function renderPoll() {
    if (!pollOptionsEl) return;
    const total = pollData.reduce((sum, o) => sum + o.votes, 0);
    if (pollTotalEl) pollTotalEl.textContent = `कुल वोट: ${total.toLocaleString('en-IN')}`;
    pollOptionsEl.innerHTML = pollData
      .map((o, idx) => {
        const pct = Math.round((o.votes / total) * 100);
        return `
          <button type="button" class="poll-option-btn" data-poll-idx="${idx}">
            <span class="poll-bar-fill" style="width:${pollVoted ? pct : 0}%;"></span>
            <span class="poll-option-inner">
              <span>${o.label}</span>
              <span>${pollVoted ? pct + '%' : ''}</span>
            </span>
          </button>`;
      })
      .join('');

    pollOptionsEl.querySelectorAll('[data-poll-idx]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (pollVoted) return;
        const idx = Number(btn.getAttribute('data-poll-idx'));
        pollData[idx].votes += 1;
        pollVoted = true;
        renderPoll();
      });
    });
  }
  renderPoll();

  // 9. Newsletter Subscription
  const newsletterForm = document.getElementById('newsletter-form');
  const newsletterEmail = document.getElementById('newsletter-email');
  const newsletterFeedback = document.getElementById('newsletter-feedback');
  if (newsletterForm && newsletterEmail && newsletterFeedback) {
    newsletterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = newsletterEmail.value.trim();
      if (!email) return;
      newsletterFeedback.textContent = `${email} पर ABP डेली ब्रीफिंग सक्रिय कर दी गई है!`;
      newsletterEmail.value = '';
    });
  }

  // 10. Enhanced Interactive Word Guess (with On-Screen Keyboard + Reset)
  const wordBank = ['INDIA', 'NEWSY', 'MEDIA', 'PRESS', 'DAILY'];
  let wordIndex = 0;
  let targetWord = wordBank[wordIndex];
  const maxTries = 6;
  let guesses = [];

  const openGameCard = document.getElementById('open-word-guess');
  const gameModal = document.getElementById('word-guess-modal');
  const closeGameBtn = document.getElementById('close-word-guess');
  const wordGrid = document.getElementById('word-grid');
  const wordInput = document.getElementById('word-guess-input');
  const wordSubmit = document.getElementById('word-guess-submit');
  const wordReset = document.getElementById('word-guess-reset');
  const wordKeyboard = document.getElementById('word-keyboard');
  const wordStatus = document.getElementById('word-guess-status');

  function renderWordGrid() {
    if (!wordGrid) return;
    let html = '';
    for (let r = 0; r < maxTries; r++) {
      const guess = guesses[r] || '';
      html += '<div class="word-row">';
      for (let c = 0; c < 5; c++) {
        const ch = guess[c] || '';
        let cls = 'word-cell';
        if (guess) {
          if (ch === targetWord[c]) cls += ' correct';
          else if (targetWord.includes(ch)) cls += ' present';
          else cls += ' absent';
        }
        html += `<div class="${cls}">${ch}</div>`;
      }
      html += '</div>';
    }
    wordGrid.innerHTML = html;
  }

  function renderKeyboard() {
    if (!wordKeyboard) return;
    const rows = ['QWERTYUIOP', 'ASDFGHJKL', 'ZXCVBNM'];
    wordKeyboard.innerHTML = rows
      .map(
        (row) =>
          `<div class="kb-row">${row
            .split('')
            .map((k) => `<button type="button" class="kb-key" data-kb-key="${k}">${k}</button>`)
            .join('')}</div>`
      )
      .join('');

    wordKeyboard.querySelectorAll('[data-kb-key]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!wordInput || wordInput.disabled) return;
        if (wordInput.value.length < 5) {
          wordInput.value += btn.getAttribute('data-kb-key');
        }
      });
    });
  }

  function submitWordGuess() {
    if (!wordInput || !wordStatus) return;
    const val = wordInput.value.trim().toUpperCase();
    if (val.length !== 5 || !/^[A-Z]{5}$/.test(val)) {
      wordStatus.textContent = 'Please enter a valid 5-letter word.';
      return;
    }
    if (guesses.length >= maxTries) return;

    guesses.push(val);
    wordInput.value = '';
    renderWordGrid();

    if (val === targetWord) {
      wordStatus.textContent = `Solved in ${guesses.length}/${maxTries} tries!`;
      wordInput.disabled = true;
      if (wordSubmit) wordSubmit.disabled = true;
    } else if (guesses.length === maxTries) {
      wordStatus.textContent = `Game over! The word was ${targetWord}.`;
      wordInput.disabled = true;
      if (wordSubmit) wordSubmit.disabled = true;
    } else {
      wordStatus.textContent = `${maxTries - guesses.length} tries remaining.`;
    }
  }

  function resetWordGame() {
    wordIndex = (wordIndex + 1) % wordBank.length;
    targetWord = wordBank[wordIndex];
    guesses = [];
    if (wordInput) {
      wordInput.value = '';
      wordInput.disabled = false;
    }
    if (wordSubmit) wordSubmit.disabled = false;
    if (wordStatus) wordStatus.textContent = 'New 5-letter word ready!';
    renderWordGrid();
  }

  if (openGameCard && gameModal) {
    openGameCard.addEventListener('click', (e) => {
      e.preventDefault();
      renderWordGrid();
      renderKeyboard();
      gameModal.classList.add('open');
      if (wordInput) wordInput.focus();
    });
  }

  if (closeGameBtn && gameModal) {
    closeGameBtn.addEventListener('click', () => gameModal.classList.remove('open'));
    gameModal.addEventListener('click', (e) => {
      if (e.target === gameModal) gameModal.classList.remove('open');
    });
  }

  if (wordSubmit) wordSubmit.addEventListener('click', submitWordGuess);
  if (wordReset) wordReset.addEventListener('click', resetWordGame);
  if (wordInput) {
    wordInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') submitWordGuess();
    });
  }
})();

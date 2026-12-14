(() => {
  'use strict';

  const data = window.ABP_CMS_DATA || {};
  const articles = data.articles || [];
  const breakingItems = data.breaking && data.breaking.length ? data.breaking : ['ABP न्यूज़ पर ताजा समाचार'];
  const videos = data.videos || [];
  let pollOptions = data.pollOptions || [];

  // 1. 6-Language i18n Switcher
  const i18n = {
    hi: { liveTv: 'लाइव टीवी', explore: 'एक्सप्लोरर', more: 'अन्य', breaking: 'ब्रेकिंग न्यूज़', leadBadge: 'बड़ी ख़बर', latestNews: 'ताजा ख़बरें', videoHeading: 'वीडियो न्यूज़', featuredStories: 'प्रमुख श्रेणियाँ', gamesTitle: 'डेली गेम्स', pollTitle: 'आज का सवाल', liveUpdates: 'लाइव अपडेट्स' },
    en: { liveTv: 'LIVE TV', explore: 'Explore', more: 'MORE', breaking: 'BREAKING NEWS', leadBadge: 'TOP STORY', latestNews: 'Latest News', videoHeading: 'Video News', featuredStories: 'Featured Categories', gamesTitle: 'Daily Games', pollTitle: 'Poll of the Day', liveUpdates: 'Live Updates' },
    mr: { liveTv: 'लाईव्ह टीव्ही', explore: 'एक्सप्लोर', more: 'इतर', breaking: 'ताज्या बातम्या', leadBadge: 'मोठी बातमी', latestNews: 'ताज्या बातम्या', videoHeading: 'व्हिडिओ बातम्या', featuredStories: 'प्रमुख विभाग', gamesTitle: 'डेली गेम्स', pollTitle: 'आजचा प्रश्न', liveUpdates: 'लाईव्ह अपडेट्स' },
    pa: { liveTv: 'ਲਾਈਵ ਟੀਵੀ', explore: 'ਐਕਸਪਲੋਰ', more: 'ਹੋਰ', breaking: 'ਬ੍ਰੇਕਿੰਗ ਨਿਊਜ਼', leadBadge: 'ਵੱਡੀ ਖ਼ਬਰ', latestNews: 'ਤਾਜ਼ਾ ਖ਼ਬਰਾਂ', videoHeading: 'ਵੀਡੀਓ ਨਿਊਜ਼', featuredStories: 'ਮੁੱਖ ਸ਼੍ਰੇਣੀਆਂ', gamesTitle: 'ਡੇਲੀ ਗੇਮਜ਼', pollTitle: 'ਅੱਜ ਦਾ ਸਵਾਲ', liveUpdates: 'ਲਾਈਵ ਅਪਡੇਟਸ' },
    bn: { liveTv: 'লাইভ টিভি', explore: 'এক্সপ্লোর', more: 'আরও', breaking: 'ব্রেকিং নিউজ', leadBadge: 'বড় খবর', latestNews: 'তাজা খবর', videoHeading: 'ভিডিও নিউজ', featuredStories: 'প্রধান বিভাগ', gamesTitle: 'ডেইলি গেমস', pollTitle: 'আজকের প্রশ্ন', liveUpdates: 'লাইভ আপডেটস' },
    gu: { liveTv: 'લાઈવ ટીવી', explore: 'એક્સપ્લોર', more: 'અન્ય', breaking: 'બ્રેકિંગ ન્યૂઝ', leadBadge: 'મોટા સમાચાર', latestNews: 'તાજા સમાચાર', videoHeading: 'વીડિયો ન્યૂઝ', featuredStories: 'મુખ્ય શ્રેણીઓ', gamesTitle: 'ડેલી ગેમ્સ', pollTitle: 'આજનો સવાલ', liveUpdates: 'લાઈવ અપਡੇટ્સ' }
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

  // 2. Auto-Sliding Hero News Carousel
  const heroTrack = document.getElementById('hero-slider-track');
  const heroCard = document.getElementById('hero-slider-card');
  const heroDots = document.querySelectorAll('[data-hero-dot]');
  const heroPrev = document.getElementById('hero-prev-btn');
  const heroNext = document.getElementById('hero-next-btn');
  const heroTotal = heroTrack ? heroTrack.children.length : 0;
  let heroIndex = 0;
  let heroTimer = null;

  function goHeroSlide(idx) {
    if (!heroTrack || heroTotal === 0) return;
    heroIndex = (idx + heroTotal) % heroTotal;
    heroTrack.style.transform = `translateX(-${heroIndex * 100}%)`;
    heroDots.forEach((d, i) => d.classList.toggle('active', i === heroIndex));
  }

  function startHeroAuto() {
    if (heroTotal <= 1) return;
    stopHeroAuto();
    heroTimer = setInterval(() => goHeroSlide(heroIndex + 1), 4000);
  }

  function stopHeroAuto() {
    if (heroTimer) {
      clearInterval(heroTimer);
      heroTimer = null;
    }
  }

  if (heroPrev) heroPrev.addEventListener('click', (e) => { e.preventDefault(); goHeroSlide(heroIndex - 1); });
  if (heroNext) heroNext.addEventListener('click', (e) => { e.preventDefault(); goHeroSlide(heroIndex + 1); });
  heroDots.forEach((dot) => {
    dot.addEventListener('click', (e) => {
      e.preventDefault();
      goHeroSlide(Number(dot.getAttribute('data-hero-dot')));
    });
  });
  if (heroCard) {
    heroCard.addEventListener('mouseenter', stopHeroAuto);
    heroCard.addEventListener('mouseleave', startHeroAuto);
  }
  startHeroAuto();

  // 3. Explore Drawer & More Menu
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

  // 4. Articles Grid & Reader Modal (DB-backed likes)
  const categoryGrid = document.getElementById('category-cards-grid');
  const categoryBadge = document.getElementById('category-count-badge');
  let activeCategory = 'all';
  let currentArticleId = null;

  function openArticleModal(article) {
    const backdrop = document.getElementById('article-modal-backdrop');
    if (!backdrop || !article) return;
    currentArticleId = article.id;
    document.getElementById('article-modal-tag').textContent = article.category_name || 'ख़बर';
    document.getElementById('article-modal-meta').textContent = `${article.location_name || 'नई दिल्ली'} • ${article.author || 'ABP न्यूज़ ब्यूरो'}`;
    document.getElementById('article-modal-title').textContent = article.title;
    const bannerBg = article.image_path ? `url('${article.image_path}') center/cover no-repeat` : (article.gradient_css || 'linear-gradient(135deg, #3E6472, #12134c)');
    document.getElementById('article-modal-banner').style.background = bannerBg;
    const paras = String(article.body || article.summary || '').split(/\n+/).filter(Boolean);
    document.getElementById('article-modal-body').innerHTML = paras.map((p) => `<p style="margin:0;">${p}</p>`).join('');
    document.getElementById('article-like-count').textContent = String(article.likes || 0);
    document.getElementById('article-copy-status').textContent = '';
    backdrop.classList.add('open');
  }

  function renderCategoryGrid() {
    if (!categoryGrid) return;
    const filtered = activeCategory === 'all'
      ? articles.slice(1)
      : articles.filter((a) => a.category_slug === activeCategory);

    if (categoryBadge) categoryBadge.textContent = `${filtered.length} ख़बरें`;
    categoryGrid.innerHTML = filtered.length
      ? filtered
          .map(
            (a) => {
              const cardBg = a.image_path ? `url('${a.image_path}') center/cover no-repeat` : a.gradient_css;
              return `
          <a href="/news/${a.slug}" class="news-card">
            <div class="news-card-img" style="background: ${cardBg};"><span style="background:rgba(0,0,0,0.55);padding:2px 8px;border-radius:4px;">${a.category_name || ''}</span></div>
            <div class="news-card-body">
              <span class="news-card-tag">${a.category_name || ''}</span>
              <div class="news-card-title">${a.title}</div>
            </div>
          </a>`;
            }
          )
          .join('')
      : '<p style="color:var(--gray-color);">इस श्रेणी में अभी कोई समाचार उपलब्ध नहीं है।</p>';
  }

  function setCategory(slug) {
    activeCategory = slug;
    document.querySelectorAll('[data-category]').forEach((btn) => {
      btn.classList.toggle('active', btn.getAttribute('data-category') === slug);
    });
    renderCategoryGrid();
    if (exploreDrawer) exploreDrawer.classList.remove('open');
    if (moreMenu) moreMenu.classList.remove('open');
  }

  document.querySelectorAll('[data-category]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const slug = btn.getAttribute('data-category');
      setCategory(slug);
      const target = document.getElementById('category-news');
      if (target && slug !== 'all') target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  const resetCatBtn = document.getElementById('reset-category-btn');
  if (resetCatBtn) resetCatBtn.addEventListener('click', () => setCategory('all'));

  document.querySelectorAll('#lead-story-card, #side-stories-list [data-article-id]').forEach((el) => {
    el.addEventListener('click', () => {
      const id = Number(el.getAttribute('data-article-id'));
      openArticleModal(articles.find((x) => Number(x.id) === id));
    });
  });

  renderCategoryGrid();

  const closeArticleBtn = document.getElementById('close-article-modal');
  const articleBackdrop = document.getElementById('article-modal-backdrop');
  if (closeArticleBtn && articleBackdrop) {
    closeArticleBtn.addEventListener('click', () => articleBackdrop.classList.remove('open'));
    articleBackdrop.addEventListener('click', (e) => {
      if (e.target === articleBackdrop) articleBackdrop.classList.remove('open');
    });
  }

  const likeBtn = document.getElementById('article-like-btn');
  if (likeBtn) {
    likeBtn.addEventListener('click', async () => {
      if (!currentArticleId) return;
      try {
        const res = await fetch(`/api/article/like/${currentArticleId}`, { method: 'POST' });
        const json = await res.json();
        if (typeof json.likes === 'number') {
          document.getElementById('article-like-count').textContent = String(json.likes);
          const item = articles.find((x) => Number(x.id) === Number(currentArticleId));
          if (item) item.likes = json.likes;
        }
      } catch (_) {}
    });
  }

  const copyBtn = document.getElementById('article-copy-btn');
  const copyStatus = document.getElementById('article-copy-status');
  if (copyBtn && copyStatus) {
    copyBtn.addEventListener('click', () => {
      copyStatus.textContent = 'लिंक कॉपी हो गया!';
    });
  }

  // 5. Video Carousel & Live TV Modal
  let videoOffset = 0;
  const videoCarousel = document.getElementById('video-carousel');
  const prevBtn = document.getElementById('video-prev-btn');
  const nextBtn = document.getElementById('video-next-btn');
  const videoModal = document.getElementById('video-modal-backdrop');
  const videoModalTitle = document.getElementById('video-modal-title');
  const videoStageCaption = document.getElementById('video-stage-caption');

  const videoStage = document.getElementById('video-player-stage');
  const defaultStageHtml = videoStage ? videoStage.innerHTML : '';

  function openVideoPlayer(videoObj) {
    if (!videoModal) return;
    const title = typeof videoObj === 'string' ? videoObj : (videoObj.title || 'वीडियो न्यूज़');
    if (videoModalTitle) videoModalTitle.textContent = title;

    if (videoStage) {
      if (typeof videoObj === 'object' && videoObj.youtube_id) {
        videoStage.innerHTML = `<iframe width="100%" height="100%" style="border:0;border-radius:10px;min-height:320px;" src="https://www.youtube.com/embed/${videoObj.youtube_id}?autoplay=1" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
      } else if (typeof videoObj === 'object' && videoObj.video_url && /\.(mp4|webm|ogg|mov)(\?.*)?$/i.test(videoObj.video_url)) {
        videoStage.innerHTML = `<video src="${videoObj.video_url}" controls autoplay style="width:100%;height:100%;max-height:340px;border-radius:10px;background:#000;"></video>`;
      } else {
        videoStage.innerHTML = defaultStageHtml;
        const cap = document.getElementById('video-stage-caption');
        if (cap) cap.textContent = `${title} — प्लेबैक सक्रिय`;
      }
    }
    videoModal.classList.add('open');
  }

  function closeVideoPlayer() {
    if (!videoModal) return;
    videoModal.classList.remove('open');
    if (videoStage) videoStage.innerHTML = defaultStageHtml;
  }

  function renderVideos() {
    if (!videoCarousel || !videos.length) return;
    const count = Math.min(4, videos.length);
    const visible = [];
    for (let i = 0; i < count; i++) {
      visible.push(videos[(videoOffset + i) % videos.length]);
    }
    videoCarousel.innerHTML = visible
      .map(
        (v, idx) => {
          const posterBg = v.thumbnail_url ? `url('${v.thumbnail_url}') center/cover no-repeat` : (v.poster_gradient || '');
          return `
        <article class="video-card" data-video-idx="${(videoOffset + idx) % videos.length}" tabindex="0" role="button">
          <div class="video-poster" style="background:${posterBg};">
            <div class="play-circle" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg></div>
            <span class="video-duration">${v.duration}</span>
          </div>
          <div class="video-card-body">
            <div class="video-card-title">${v.title}</div>
          </div>
        </article>`;
        }
      )
      .join('');

    videoCarousel.querySelectorAll('[data-video-idx]').forEach((card) => {
      card.addEventListener('click', () => {
        const idx = Number(card.getAttribute('data-video-idx'));
        openVideoPlayer(videos[idx]);
      });
    });
  }

  if (prevBtn) prevBtn.addEventListener('click', () => { videoOffset = (videoOffset - 1 + videos.length) % videos.length; renderVideos(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { videoOffset = (videoOffset + 1) % videos.length; renderVideos(); });
  renderVideos();

  const openLiveTvBtn = document.getElementById('open-live-tv-btn');
  const drawerLiveTvBtn = document.getElementById('drawer-live-tv');
  if (openLiveTvBtn) openLiveTvBtn.addEventListener('click', () => openVideoPlayer(data.liveTvCaption || 'ABP न्यूज़ लाइव टीवी'));
  if (drawerLiveTvBtn) drawerLiveTvBtn.addEventListener('click', () => openVideoPlayer(data.liveTvCaption || 'ABP न्यूज़ लाइव टीवी'));

  const closeVideoBtn = document.getElementById('close-video-modal');
  if (closeVideoBtn && videoModal) {
    closeVideoBtn.addEventListener('click', closeVideoPlayer);
    videoModal.addEventListener('click', (e) => { if (e.target === videoModal) closeVideoPlayer(); });
  }

  let muted = false;
  const muteBtn = document.getElementById('video-mute-btn');
  if (muteBtn) {
    const svgOn = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>';
    const svgOff = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>';
    muteBtn.addEventListener('click', () => {
      muted = !muted;
      muteBtn.innerHTML = muted ? `${svgOff} ऑडियो: बंद` : `${svgOn} ऑडियो: चालू`;
    });
  }

  // 6. Quick Poll Widget (MySQL-backed)
  let pollVoted = false;
  const pollOptionsEl = document.getElementById('poll-options');
  const pollTotalEl = document.getElementById('poll-total-votes');

  function renderPoll() {
    if (!pollOptionsEl || !pollOptions.length) return;
    const total = pollOptions.reduce((sum, o) => sum + Number(o.votes || 0), 0);
    if (pollTotalEl) pollTotalEl.textContent = `कुल वोट: ${total.toLocaleString('en-IN')}`;
    pollOptionsEl.innerHTML = pollOptions
      .map((o) => {
        const pct = total > 0 ? Math.round((Number(o.votes) / total) * 100) : 0;
        return `
          <button type="button" class="poll-option-btn" data-poll-opt-id="${o.id}">
            <span class="poll-bar-fill" style="width:${pollVoted ? pct : 0}%;"></span>
            <span class="poll-option-inner">
              <span>${o.label}</span>
              <span>${pollVoted ? pct + '%' : ''}</span>
            </span>
          </button>`;
      })
      .join('');

    pollOptionsEl.querySelectorAll('[data-poll-opt-id]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        if (pollVoted) return;
        const optId = btn.getAttribute('data-poll-opt-id');
        try {
          const form = new URLSearchParams({ option_id: optId });
          const res = await fetch('/api/poll/vote', { method: 'POST', body: form });
          const json = await res.json();
          if (json.options) {
            pollOptions = json.options;
            pollVoted = true;
            renderPoll();
          }
        } catch (_) {}
      });
    });
  }
  renderPoll();

  // 7. Newsletter Subscription (MySQL-backed)
  const newsletterForm = document.getElementById('newsletter-form');
  const newsletterEmail = document.getElementById('newsletter-email');
  const newsletterFeedback = document.getElementById('newsletter-feedback');
  if (newsletterForm && newsletterEmail && newsletterFeedback) {
    newsletterForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = newsletterEmail.value.trim();
      if (!email) return;
      try {
        const res = await fetch('/api/newsletter/subscribe', {
          method: 'POST',
          body: new URLSearchParams({ email })
        });
        const json = await res.json();
        newsletterFeedback.textContent = json.message || json.error || '';
        if (res.ok) newsletterEmail.value = '';
      } catch (_) {}
    });
  }

  // 8. Word Guess Game (CMS-driven Word Bank)
  const wordBank = (data.wordBank && data.wordBank.length) ? data.wordBank : ['INDIA', 'NEWSY', 'MEDIA', 'PRESS', 'DAILY'];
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
      .map((row) => `<div class="kb-row">${row.split('').map((k) => `<button type="button" class="kb-key" data-kb-key="${k}">${k}</button>`).join('')}</div>`)
      .join('');
    wordKeyboard.querySelectorAll('[data-kb-key]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!wordInput || wordInput.disabled) return;
        if (wordInput.value.length < 5) wordInput.value += btn.getAttribute('data-kb-key');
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
    if (wordInput) { wordInput.value = ''; wordInput.disabled = false; }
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
    gameModal.addEventListener('click', (e) => { if (e.target === gameModal) gameModal.classList.remove('open'); });
  }
  if (wordSubmit) wordSubmit.addEventListener('click', submitWordGuess);
  if (wordReset) wordReset.addEventListener('click', resetWordGame);
  if (wordInput) wordInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') submitWordGuess(); });
})();

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const CHAPTERS = [
  {
    tag: '01 / 07 • WALK INTO THE RESTAURANT',
    title: 'Walk Into the Restaurant',
    desc: 'Watch the guest approach the entrance, step through the open doors, look around the dining room, pull out a chair, and sit down.',
    phoneScreen: null,
    showRealPhone: false,
    phoneRotY: -18,
    phoneRotX: 5,
    showMenuCards: false,
    showKds: false,
    showServed: false,
    progress: 0.04,
  },
  {
    tag: '02 / 07 • SCAN QR CODE',
    title: 'Scan QR Code',
    desc: 'Seated comfortably at Table 04, the guest lifts his smartphone to scan the Scan to Order QR stand.',
    phoneScreen: null,
    showRealPhone: false,
    phoneRotY: -10,
    phoneRotX: 3,
    showMenuCards: false,
    showKds: false,
    showServed: false,
    progress: 0.21,
  },
  {
    tag: '03 / 07 • EXPLORE DIGITAL MENU',
    title: 'Explore Digital Menu',
    desc: 'The Geni Menu interface opens instantly — browse categories, Hot Beverages, veg/halal filters, prep times, and prices.',
    phoneScreen: null,
    showRealPhone: true,
    phoneRotY: -10,
    phoneRotX: 4,
    showMenuCards: true,
    showKds: false,
    showServed: false,
    progress: 0.35,
  },
  {
    tag: '04 / 07 • SELECT & PLACE ORDER',
    title: 'Select & Place Order',
    desc: 'Tap items into the cart, review sub-total & notes, tap Place Order, and get instant Order Placed confirmation.',
    phoneScreen: null,
    showRealPhone: true,
    phoneRotY: -6,
    phoneRotX: 2,
    showMenuCards: false,
    showKds: false,
    showServed: false,
    progress: 0.5,
  },
  {
    tag: '05 / 07 • KITCHEN RECEIVES ORDER',
    title: 'Kitchen Receives Order',
    desc: 'KOT #143 (1× Badam Milk) lights up on All Kitchen KOT display as the chef reviews and starts preparing it.',
    phoneScreen: null,
    showRealPhone: false,
    phoneRotY: 10,
    phoneRotX: 2,
    showMenuCards: false,
    showKds: true,
    showServed: false,
    progress: 0.65,
  },
  {
    tag: '06 / 07 • FOOD IS SERVED',
    title: 'Food Is Served',
    desc: 'KOT #143 flips to Food is Ready — chef passes the Badam Milk to the waiter, who serves Table 04 as the guest enjoys every sip.',
    phoneScreen: null,
    showRealPhone: false,
    phoneRotY: -8,
    phoneRotX: -4,
    showMenuCards: false,
    showKds: false,
    showServed: true,
    progress: 0.8,
  },
  {
    tag: '07 / 07 • PAY & ENJOY',
    title: 'Pay & Enjoy',
    desc: 'At the Geni POS counter, the guest completes digital payment ($4.00 Paid ✓) with a smile and seamless billing sync.',
    phoneScreen: null,
    showRealPhone: false,
    phoneRotY: 0,
    phoneRotX: 0,
    showMenuCards: false,
    showKds: false,
    showServed: false,
    progress: 0.96,
  },
];

function initRealPhotoWalkExperience() {
  const section = document.getElementById('exp-cinema-section');
  if (!section) return;

  const photoStage = document.getElementById('exp-photo-stage');
  const actorsLayer = document.getElementById('exp-actors-layer');
  const ambientBokeh = section.querySelector('.exp-ambient-bokeh');
  const photoLayers = section.querySelectorAll('.exp-photo-layer');
  const walkerWrap = document.getElementById('exp-actor-walker');
  const scanningWrap = document.getElementById('exp-actor-scanning');

  const acSteps = section.querySelectorAll('#exp-animated-cart-hud .exp-ac-step');
  const acConfirmTxt = document.getElementById('exp-ac-confirm-txt');
  const acDishEl = document.getElementById('exp-ac-dish');
  const acCustomEl = document.getElementById('exp-ac-custom');
  const acPriceEl = document.getElementById('exp-ac-price');
  const acQtyPill = document.getElementById('exp-ac-qty-pill');
  const kdsMiniStages = section.querySelectorAll('#exp-kds-mini-stages span');
  const servedMiniStages = section.querySelectorAll('#exp-served-mini-stages span');

  const realPhoneStage = document.getElementById('exp-real-phone-stage');
  const realPhoneTilt = document.getElementById('exp-real-phone-tilt');
  const realPhoneLabel = document.getElementById('exp-real-phone-label');
  const realPhoneImgs = section.querySelectorAll('.exp-rphone-img');

  const floatingPhone = document.getElementById('exp-floating-phone');
  const menuCardsOverlay = document.getElementById('exp-menu-cards-overlay');
  const flyingKot = document.getElementById('exp-flying-kot');
  const kdsTimerEl = document.getElementById('exp-kds-timer');
  const kdsSubEl = document.getElementById('exp-kds-sub');
  const kdsHeadlineEl = document.getElementById('exp-kds-headline');
  const servedSubEl = document.getElementById('exp-served-sub');
  const servedHeadlineEl = document.getElementById('exp-served-headline');
  const paySubEl = document.getElementById('exp-pay-sub');
  const payHeadlineEl = document.getElementById('exp-pay-headline');
  const payDetailEl = document.getElementById('exp-pay-detail');

  const wtSubEl = document.getElementById('exp-wt-sub');
  const wtMsgEl = document.getElementById('exp-wt-msg');
  const tfStatusEl = document.getElementById('exp-tf-status');

  const progressFill = document.getElementById('exp-progress-fill');
  const storyTag = document.getElementById('exp-story-tag');
  const storyTitle = document.getElementById('exp-story-title');
  const storyDesc = document.getElementById('exp-story-desc');
  const scrollCue = document.getElementById('exp-scroll-cue');
  const finalCtaCard = document.getElementById('exp-final-cta-card');
  const chapPills = section.querySelectorAll('.exp-chap-pill');
  const autoPlayBtn = document.getElementById('exp-autoplay-btn');
  const resetBtn = document.getElementById('exp-reset-btn');

  let activeChapter = -1;
  let activeSubstep = '';
  let scrollTriggerInst = null;
  let autoPlayTween = null;

  function setSubstep(key) {
    if (key === activeSubstep) return;
    activeSubstep = key;
    section.setAttribute('data-substep', key);

    // Activate matching photorealistic background frame (2a-2b -> "2", 3a-3c -> "3")
    const bgKey = key.startsWith('2') ? '2' : key.startsWith('3') ? '3' : key;
    photoLayers.forEach((layer) => {
      layer.classList.toggle('is-active', layer.dataset.photoKey === bgKey);
    });

    if (scanningWrap) {
      scanningWrap.style.opacity = key === '1b' ? '1' : '0';
    }

    // Real Geni Menu iPhone screen transitions (2a-2b, 3a-3c)
    if (realPhoneImgs.length && ['2a', '2b', '3a', '3b', '3c'].includes(key)) {
      realPhoneImgs.forEach((img) => {
        img.classList.toggle('is-active', img.dataset.rphone === key);
      });
    }

    // Dynamic story titles & HUD copy per real-time beat
    if (key === '0a') {
      if (wtSubEl) wtSubEl.textContent = 'ENTRANCE • APPROACHING';
      if (wtMsgEl) wtMsgEl.textContent = '“Arriving at the restaurant entrance...”';
      if (storyTitle) storyTitle.textContent = 'Walking Up to the Restaurant';
      if (storyDesc) storyDesc.textContent = 'The guest walks along the evening sidewalk toward the glowing restaurant glass doors.';
    } else if (key === '0b') {
      if (wtSubEl) wtSubEl.textContent = 'DOORS OPEN • WELCOME';
      if (wtMsgEl) wtMsgEl.textContent = '“Welcome! Doors swing open for you.”';
      if (storyTitle) storyTitle.textContent = 'Glass Doors Opening Wide';
      if (storyDesc) storyDesc.textContent = 'Both glass doors swing open to welcome the guest into the warm dining ambiance.';
    } else if (key === '0c') {
      if (wtSubEl) wtSubEl.textContent = 'STEPPING INSIDE • HOST WELCOME';
      if (wtMsgEl) wtMsgEl.textContent = '“Right this way — our dining hall is open.”';
      if (storyTitle) storyTitle.textContent = 'Stepping Inside the Restaurant';
      if (storyDesc) storyDesc.textContent = 'Crossing the illuminated entrance past the Restaurant sign into the glowing hall.';
    } else if (key === '0d') {
      if (tfStatusEl) tfStatusEl.textContent = 'Scanning Floor...';
      if (storyTitle) storyTitle.textContent = 'Looking Around for an Open Table';
      if (storyDesc) storyDesc.textContent = 'Smiling warmly inside the dining room, the guest spots open tables ahead.';
    } else if (key === '0e') {
      if (tfStatusEl) tfStatusEl.textContent = 'Table 04 Open ✓';
      if (storyTitle) storyTitle.textContent = 'Spotting Open Table 04';
      if (storyDesc) storyDesc.textContent = 'A bright candlelit wooden table set with glasses and flowers awaits right ahead.';
    } else if (key === '0f') {
      if (storyTitle) storyTitle.textContent = 'Pulling Out the Chair';
      if (storyDesc) storyDesc.textContent = 'The woven rattan dining chair slides back cleanly so the guest can take his seat.';
    } else if (key === '0g') {
      if (wtSubEl) wtSubEl.textContent = 'TABLE 04 • SEATED';
      if (wtMsgEl) wtMsgEl.textContent = '“Seated comfortably! QR stand is ready.”';
      if (storyTitle) storyTitle.textContent = 'Seated Comfortably at Table 04';
      if (storyDesc) storyDesc.textContent = 'Seated with smartphone in hand, the Scan to Order QR stand sits right beside him.';
    } else if (key === '1a') {
      if (storyTitle) storyTitle.textContent = 'Aiming Smartphone at QR Stand';
      if (storyDesc) storyDesc.textContent = 'Camera targets the Scan to Order acrylic stand resting on Table 04.';
    } else if (key === '1b') {
      if (storyTitle) storyTitle.textContent = 'Scanning Table QR Code';
      if (storyDesc) storyDesc.textContent = 'The smartphone locks onto the QR matrix and launches the Geni Menu web app instantly.';
    } else if (key === '2a') {
      if (realPhoneLabel) realPhoneLabel.textContent = 'OPENING GENI MENU';
      if (storyTitle) storyTitle.textContent = 'Explore Digital Menu Categories';
      if (storyDesc) storyDesc.textContent = 'Geni Menu opens directly — browse Starters, Breakfast, Lunch, and Hot Beverages live.';
    } else if (key === '2b') {
      if (realPhoneLabel) realPhoneLabel.textContent = 'SCROLLING HOT BEVERAGES';
      if (storyTitle) storyTitle.textContent = 'Scrolling Dishes, Prices & Prep Time';
      if (storyDesc) storyDesc.textContent = 'Smoothly scroll through Badam Milk, Hot Chocolate, Filter Coffee, Masala & Ginger Tea.';
    } else if (key === '3a') {
      if (realPhoneLabel) realPhoneLabel.textContent = 'ADDING ITEM TO CART';
      if (acQtyPill) acQtyPill.textContent = '1 ITEM';
      if (acDishEl) acDishEl.textContent = 'Hot Chocolate (Rich Cocoa)';
      if (acCustomEl) acCustomEl.textContent = '+ Added from Hot Beverages';
      if (acPriceEl) acPriceEl.textContent = '$5.00';
      if (acConfirmTxt) acConfirmTxt.textContent = '1 Item in Cart • View Cart →';
      acSteps.forEach((s) => {
        s.classList.toggle('is-active', s.dataset.ac === '3a');
        s.classList.remove('is-done');
      });
      if (storyTitle) storyTitle.textContent = 'Selecting & Customizing Order';
      if (storyDesc) storyDesc.textContent = 'Guest taps + on Hot Chocolate ($5.00) and checks the live sticky View Cart bar.';
    } else if (key === '3b') {
      if (realPhoneLabel) realPhoneLabel.textContent = 'REVIEWING ORDER • PLACE ORDER';
      if (acQtyPill) acQtyPill.textContent = 'CHECKOUT';
      if (acDishEl) acDishEl.textContent = 'Badam Milk (Regular)';
      if (acCustomEl) acCustomEl.textContent = '+ Add Note • Total $4.00';
      if (acPriceEl) acPriceEl.textContent = '$4.00';
      if (acConfirmTxt) acConfirmTxt.textContent = 'Tapping Place Order ($4.00)...';
      acSteps.forEach((s) => {
        s.classList.toggle('is-done', s.dataset.ac === '3a');
        s.classList.toggle('is-active', s.dataset.ac === '3b');
      });
      if (storyTitle) storyTitle.textContent = 'Review Cart & Add Kitchen Notes';
      if (storyDesc) storyDesc.textContent = 'Guest reviews items, tax, and custom preparation notes before tapping Place Order.';
    } else if (key === '3c') {
      if (realPhoneLabel) realPhoneLabel.textContent = 'ORDER PLACED ✓';
      if (acQtyPill) acQtyPill.textContent = 'CONFIRMED ✓';
      if (acConfirmTxt) acConfirmTxt.textContent = 'Order Confirmed! KOT #143 Sent ✓';
      acSteps.forEach((s) => {
        s.classList.remove('is-active');
        s.classList.add('is-done');
      });
      if (storyTitle) storyTitle.textContent = 'Instant Order Confirmation Sent!';
      if (storyDesc) storyDesc.textContent = 'Order Placed appears immediately while KOT #143 flies straight to the Kitchen Display.';
    } else if (key === '4a') {
      if (kdsSubEl) kdsSubEl.textContent = 'KOT #143 • IN KITCHEN';
      if (kdsHeadlineEl) kdsHeadlineEl.textContent = '1× Badam Milk • Appears Live on KDS';
      kdsMiniStages.forEach((s, i) => {
        s.classList.toggle('is-active', i === 0);
        s.classList.remove('is-done');
      });
      if (storyTitle) storyTitle.textContent = 'Order Appears on Kitchen KOT Display';
      if (storyDesc) storyDesc.textContent = 'KOT #143 (1× Badam Milk) shows live on the kitchen monitor in real time.';
    } else if (key === '4b') {
      if (kdsSubEl) kdsSubEl.textContent = 'KOT #143 • CHEF REVIEW';
      if (kdsHeadlineEl) kdsHeadlineEl.textContent = 'Chef Checks KOT #143 Order Queue';
      kdsMiniStages.forEach((s, i) => {
        s.classList.toggle('is-done', i === 0);
        s.classList.toggle('is-active', i === 1);
      });
      if (storyTitle) storyTitle.textContent = 'Chef Inspects Incoming KOT Ticket';
      if (storyDesc) storyDesc.textContent = 'Standing before the All Kitchen KOT board, the chef verifies 1× Badam Milk.';
    } else if (key === '4c') {
      if (kdsSubEl) kdsSubEl.textContent = 'KOT #143 • PREPARING';
      if (kdsHeadlineEl) kdsHeadlineEl.textContent = 'Pouring Fresh Saffron Badam Milk';
      kdsMiniStages.forEach((s, i) => {
        s.classList.toggle('is-done', i < 2);
        s.classList.toggle('is-active', i === 2);
      });
      if (storyTitle) storyTitle.textContent = 'Chef Prepares Fresh Badam Milk';
      if (storyDesc) storyDesc.textContent = 'Fresh warm saffron-pistachio Badam Milk is poured neatly at the prep counter.';
    } else if (key === '5a') {
      if (servedSubEl) servedSubEl.textContent = 'FOOD IS READY ✓ • KOT #143';
      if (servedHeadlineEl) servedHeadlineEl.textContent = 'Chef passes ready tray to waiter';
      servedMiniStages.forEach((s, i) => {
        s.classList.toggle('is-active', i === 0);
        s.classList.remove('is-done');
      });
      if (storyTitle) storyTitle.textContent = 'Food Is Ready & Handed to Waiter';
      if (storyDesc) storyDesc.textContent = 'The KOT flips to green “Food is Ready” as the chef hands the tray to the waiter.';
    } else if (key === '5b') {
      if (servedSubEl) servedSubEl.textContent = 'SERVED AT TABLE 04';
      if (servedHeadlineEl) servedHeadlineEl.textContent = 'Delivering Badam Milk to Table 04';
      servedMiniStages.forEach((s, i) => {
        s.classList.toggle('is-done', i === 0);
        s.classList.toggle('is-active', i === 1);
      });
      if (storyTitle) storyTitle.textContent = 'Waiter Serves Customer at Table';
      if (storyDesc) storyDesc.textContent = 'The smiling waiter delivers fresh saffron Badam Milk right to Table 04.';
    } else if (key === '5c') {
      if (servedSubEl) servedSubEl.textContent = 'TASTED & LOVED 👌';
      if (servedHeadlineEl) servedHeadlineEl.textContent = 'Customer approves taste & service';
      servedMiniStages.forEach((s) => {
        s.classList.remove('is-active');
        s.classList.add('is-done');
      });
      if (storyTitle) storyTitle.textContent = 'Savoring Every Sip';
      if (storyDesc) storyDesc.textContent = 'Taking the first sip, the customer gives a joyful 👌 sign to the waiter.';
    } else if (key === '6a') {
      if (paySubEl) paySubEl.innerHTML = '<i class="bi bi-wallet2"></i> GENI POS COUNTER';
      if (payHeadlineEl) payHeadlineEl.textContent = 'Approaching Billing Desk';
      if (payDetailEl) payDetailEl.textContent = 'Friendly cashier & POS screen ready for checkout';
      if (storyTitle) storyTitle.textContent = 'Heading to POS Billing Counter';
      if (storyDesc) storyDesc.textContent = 'After finishing at the table, the customer walks to the sleek POS counter to settle the bill.';
    } else if (key === '6b') {
      if (paySubEl) paySubEl.innerHTML = '<i class="bi bi-check-circle-fill"></i> PAYMENT SUCCESSFUL';
      if (payHeadlineEl) payHeadlineEl.textContent = 'Table 04 • $4.00 Paid ✓';
      if (payDetailEl) payDetailEl.textContent = 'Digital receipt & analytics synced live';
      if (storyTitle) storyTitle.textContent = 'Payment Successful — Thank You!';
      if (storyDesc) storyDesc.textContent = 'Instant digital payment confirmed ($4.00 ✓) — a happy guest completes the Geni Menu journey.';
    }
  }

  function applyChapterUI(idx) {
    if (idx === activeChapter) return;
    activeChapter = idx;
    const ch = CHAPTERS[idx] || CHAPTERS[0];

    section.setAttribute('data-step', String(idx));

    chapPills.forEach((pill, i) => {
      pill.classList.toggle('is-active', i === idx);
    });

    if (storyTag) storyTag.textContent = ch.tag;

    if (realPhoneStage) {
      realPhoneStage.classList.toggle('is-visible', Boolean(ch.showRealPhone));
      if (realPhoneTilt && ch.showRealPhone) {
        gsap.to(realPhoneTilt, {
          rotateY: ch.phoneRotY || 0,
          rotateX: ch.phoneRotX || 0,
          duration: 0.65,
          ease: 'power3.out',
          overwrite: 'auto',
        });
      }
    }

    if (floatingPhone) {
      if (ch.phoneScreen) {
        floatingPhone.classList.add('is-visible');
        floatingPhone.querySelectorAll('.exp-pscreen').forEach((s) => {
          s.classList.toggle('is-active', s.dataset.pscreen === ch.phoneScreen);
        });
        gsap.to(floatingPhone, {
          x: 0,
          rotateY: ch.phoneRotY,
          rotateX: ch.phoneRotX,
          scale: 1,
          duration: 0.7,
          ease: 'power3.out',
          overwrite: 'auto',
        });
      } else {
        floatingPhone.classList.remove('is-visible');
        gsap.to(floatingPhone, {
          x: 40,
          scale: 0.9,
          duration: 0.4,
          ease: 'power2.in',
          overwrite: 'auto',
        });
      }
    }

    if (menuCardsOverlay) {
      menuCardsOverlay.classList.toggle('is-visible', Boolean(ch.showMenuCards));
      if (ch.showMenuCards) {
        gsap.fromTo(
          menuCardsOverlay.querySelectorAll('.exp-mini-food-card'),
          { x: -24, opacity: 0 },
          { x: 0, opacity: 1, duration: 0.5, stagger: 0.12, ease: 'power3.out', overwrite: 'auto' }
        );
      }
    }

    if (scrollCue) {
      scrollCue.style.opacity = idx >= 6 ? '0' : '1';
    }
    if (finalCtaCard) {
      finalCtaCard.classList.toggle('is-visible', idx >= 6);
    }
  }

  // Master Scroll-Scrubbed Timeline (7 Chapters: Real Photos + Animated Cutouts)
  const walkMotion = { phase: 0 };
  const tl = gsap.timeline({
    paused: true,
    onUpdate: () => {
      const p = tl.progress();
      if (progressFill) {
        progressFill.style.transform = `scaleX(${p})`;
      }
      const timelinePos = p * CHAPTERS.length;
      const idx = Math.min(CHAPTERS.length - 1, Math.floor(timelinePos));
      applyChapterUI(idx);

      if (idx === 0) {
        if (timelinePos < 0.14) {
          setSubstep('0a');
        } else if (timelinePos < 0.28) {
          setSubstep('0b');
        } else if (timelinePos < 0.44) {
          setSubstep('0c');
        } else if (timelinePos < 0.62) {
          setSubstep('0d');
        } else if (timelinePos < 0.74) {
          setSubstep('0e');
        } else if (timelinePos < 0.86) {
          setSubstep('0f');
        } else {
          setSubstep('0g');
        }
      } else if (idx === 1) {
        setSubstep(timelinePos < 1.48 ? '1a' : '1b');
      } else if (idx === 2) {
        setSubstep(timelinePos < 2.5 ? '2a' : '2b');
      } else if (idx === 3) {
        if (timelinePos < 3.35) {
          setSubstep('3a');
        } else if (timelinePos < 3.7) {
          setSubstep('3b');
        } else {
          setSubstep('3c');
        }
      } else if (idx === 4) {
        if (timelinePos < 4.34) {
          setSubstep('4a');
        } else if (timelinePos < 4.68) {
          setSubstep('4b');
        } else {
          setSubstep('4c');
        }
      } else if (idx === 5) {
        if (timelinePos < 5.34) {
          setSubstep('5a');
        } else if (timelinePos < 5.68) {
          setSubstep('5b');
        } else {
          setSubstep('5c');
        }
      } else {
        setSubstep(timelinePos < 6.48 ? '6a' : '6b');
      }

      if (idx === 4 && kdsTimerEl) {
        const localP = timelinePos - 4;
        const secs = Math.min(45, Math.floor(8 + localP * 37));
        kdsTimerEl.textContent = `00:${String(secs).padStart(2, '0')}`;
      }
    },
  });

  // Chapter 01 (0.00 -> 1.00): Frontview -> Door Open -> Inside -> See Inside -> Table -> Chair Move -> Table Sit
  const l0a = section.querySelector('[data-photo-key="0a"]');
  const l0b = section.querySelector('[data-photo-key="0b"]');
  const l0c = section.querySelector('[data-photo-key="0c"]');
  const l0d = section.querySelector('[data-photo-key="0d"]');
  const l0e = section.querySelector('[data-photo-key="0e"]');
  const l0f = section.querySelector('[data-photo-key="0f"]');
  const l0g = section.querySelector('[data-photo-key="0g"]');
  const l1a = section.querySelector('[data-photo-key="1a"]');

  if (l0a) tl.fromTo(l0a, { scale: 1.0 }, { scale: 1.04, duration: 0.14, ease: 'none' }, 0);
  if (l0b) tl.fromTo(l0b, { scale: 1.01 }, { scale: 1.06, duration: 0.14, ease: 'none' }, 0.14);

  if (l0c) tl.fromTo(l0c, { scale: 1.0 }, { scale: 1.04, duration: 0.16, ease: 'none' }, 0.28);
  if (l0d) tl.fromTo(l0d, { scale: 1.0 }, { scale: 1.04, duration: 0.18, ease: 'none' }, 0.44);
  if (l0e) tl.fromTo(l0e, { scale: 1.0 }, { scale: 1.03, duration: 0.12, ease: 'none' }, 0.62);
  if (l0f) tl.fromTo(l0f, { scale: 1.0 }, { scale: 1.03, duration: 0.12, ease: 'none' }, 0.74);
  if (l0g) tl.fromTo(l0g, { scale: 1.0 }, { scale: 1.03, duration: 0.14, ease: 'none' }, 0.86);

  // Chapter 02 (1.00 -> 2.00): Zoom toward Table QR -> Close-up QR scanning cutout
  if (l1a) tl.fromTo(l1a, { scale: 1.03 }, { scale: 1.08, duration: 0.48, ease: 'power1.inOut' }, 1.0);
  if (scanningWrap) {
    tl.fromTo(
      scanningWrap,
      { xPercent: -50, scale: 0.94, y: 12 },
      { xPercent: -50, scale: 1.02, y: 0, duration: 0.52, ease: 'power2.out' },
      1.48
    );
  }

  // Chapters 03 -> 04 (2.00 -> 4.00): Soft Dining Ambiance Behind Real Geni Menu iPhone
  for (const key of ['2', '3']) {
    const layer = section.querySelector(`[data-photo-key="${key}"]`);
    if (!layer) continue;
    tl.fromTo(layer, { scale: 1.0 }, { scale: 1.04, duration: 1, ease: 'none' }, Number(key));
  }

  // Chapters 05 -> 07 (4.00 -> 7.00): Kitchen KOT -> Preparing -> Give to Waiter -> Served -> Tasted -> Counter -> Paid
  const sceneSegments = [
    ['4a', 4.0, 0.34],
    ['4b', 4.34, 0.34],
    ['4c', 4.68, 0.32],
    ['5a', 5.0, 0.34],
    ['5b', 5.34, 0.34],
    ['5c', 5.68, 0.32],
    ['6a', 6.0, 0.48],
    ['6b', 6.48, 0.52],
  ];
  for (const [key, at, dur] of sceneSegments) {
    const layer = section.querySelector(`[data-photo-key="${key}"]`);
    if (!layer) continue;
    tl.fromTo(layer, { scale: 1.0 }, { scale: 1.03, duration: dur, ease: 'none' }, at);
  }

  // Step 04 -> 05: Flying Order Ticket (Order Placed -> Kitchen KDS)
  if (flyingKot) {
    tl.set(flyingKot, { opacity: 1, x: 0, y: 0, scale: 0.9 }, 3.72)
      .to(flyingKot, { opacity: 1, x: 220, y: -70, scale: 1.08, duration: 0.35, ease: 'power2.inOut' }, 3.74)
      .to(flyingKot, { opacity: 0, duration: 0.14 }, 4.0);
  }

  const syncHomeOverlayVisibility = (inExperience) => {
    document.body.classList.toggle('exp-section-active', Boolean(inExperience));
  };

  scrollTriggerInst = ScrollTrigger.create({
    trigger: section,
    start: 'top top',
    end: () => (window.innerWidth < 992 ? '+=3800' : '+=6400'),
    pin: true,
    anticipatePin: 1,
    scrub: 0.5,
    animation: tl,
    onEnter: () => syncHomeOverlayVisibility(true),
    onEnterBack: () => syncHomeOverlayVisibility(true),
    onLeave: () => syncHomeOverlayVisibility(false),
    onLeaveBack: () => syncHomeOverlayVisibility(true),
  });

  syncHomeOverlayVisibility(window.scrollY < (scrollTriggerInst ? scrollTriggerInst.end : 6400));
  applyChapterUI(0);
  setSubstep('0a');

  // Subtle 3D Mouse Tilt on Interactive Phone
  section.addEventListener(
    'mousemove',
    (e) => {
      if (window.innerWidth < 992) return;
      const nx = (e.clientX / window.innerWidth - 0.5) * 2;
      const ny = (e.clientY / window.innerHeight - 0.5) * 2;

      if (photoStage) {
        gsap.to(photoStage, {
          x: -nx * 6,
          y: -ny * 4,
          duration: 0.65,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      }
      if (actorsLayer) {
        gsap.to(actorsLayer, {
          x: nx * 10,
          y: ny * 5,
          duration: 0.55,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      }
      if (ambientBokeh) {
        gsap.to(ambientBokeh, {
          x: nx * 16,
          y: ny * 10,
          duration: 0.8,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      }

      if (floatingPhone && floatingPhone.classList.contains('is-visible')) {
        const ch = CHAPTERS[activeChapter] || CHAPTERS[0];
        gsap.to(floatingPhone, {
          rotateY: (ch.phoneRotY || 0) + nx * 7,
          rotateX: (ch.phoneRotX || 0) - ny * 5,
          duration: 0.45,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      }
      if (realPhoneTilt && realPhoneStage && realPhoneStage.classList.contains('is-visible')) {
        const ch = CHAPTERS[activeChapter] || CHAPTERS[0];
        gsap.to(realPhoneTilt, {
          rotateY: (ch.phoneRotY || 0) + nx * 6,
          rotateX: (ch.phoneRotX || 0) - ny * 4,
          duration: 0.45,
          ease: 'power2.out',
          overwrite: 'auto',
        });
      }
    },
    { passive: true }
  );

  // Interactive Phone Menu Category Tabs & Cart Quantity Stepper
  const catButtons = section.querySelectorAll('#exp-menu-cats button');
  const menuItems = section.querySelectorAll('#exp-pmenu-list .exp-pmenu-card');
  catButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.cat || 'all';
      catButtons.forEach((b) => b.classList.toggle('active', b === btn));
      menuItems.forEach((item) => {
        item.classList.toggle('is-hidden', cat !== 'all' && item.dataset.cat !== cat);
      });
    });
  });

  const cartPrices = [5, 4, 2];
  const cartQtys = [1, 1, 1];
  const cartTotalEl = document.getElementById('exp-cart-total');
  const cartCountEl = document.getElementById('exp-cart-count');
  const paidAmountEl = document.getElementById('exp-paid-amount');
  const menuCartHint = document.getElementById('exp-menu-cart-hint');

  function syncCartUI() {
    let totalItems = 0;
    let totalAmount = 0;
    const rows = section.querySelectorAll('#exp-pcart-list .exp-pcart-item');
    rows.forEach((row, i) => {
      totalItems += cartQtys[i];
      totalAmount += cartQtys[i] * cartPrices[i];
      const valEl = row.querySelector('.exp-qty-val');
      if (valEl) valEl.textContent = String(cartQtys[i]);
    });
    if (cartCountEl) cartCountEl.textContent = `${totalItems} Items`;
    if (cartTotalEl) cartTotalEl.textContent = `$${totalAmount.toFixed(2)}`;
    if (paidAmountEl) paidAmountEl.textContent = `$${totalAmount.toFixed(2)} Paid!`;
  }
  syncCartUI();

  section.querySelectorAll('.exp-qty-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = Number(btn.dataset.idx || 0);
      const delta = Number(btn.dataset.delta || 0);
      cartQtys[idx] = Math.max(0, Math.min(9, cartQtys[idx] + delta));
      syncCartUI();
    });
  });

  section.querySelectorAll('.exp-add-dish-btn').forEach((btn, idx) => {
    btn.addEventListener('click', () => {
      cartQtys[idx] = Math.min(9, cartQtys[idx] + 1);
      syncCartUI();
      btn.textContent = 'Added ✓';
      if (menuCartHint) {
        menuCartHint.textContent = `${btn.dataset.name} added to cart!`;
      }
      setTimeout(() => {
        btn.textContent = '+ Add';
      }, 900);
    });
  });

  const placeOrderBtn = document.getElementById('exp-place-order-btn');
  if (placeOrderBtn) {
    placeOrderBtn.addEventListener('click', () => {
      if (scrollTriggerInst) {
        const y = scrollTriggerInst.start + (scrollTriggerInst.end - scrollTriggerInst.start) * CHAPTERS[4].progress;
        window.scrollTo({ top: y, behavior: 'smooth' });
      }
    });
  }

  function stopAutoPlay() {
    if (autoPlayTween) {
      autoPlayTween.kill();
      autoPlayTween = null;
    }
    if (autoPlayBtn) {
      autoPlayBtn.classList.remove('is-playing');
      autoPlayBtn.innerHTML = '<i class="bi bi-play-fill"></i><span>Auto-Play Story</span>';
    }
  }

  chapPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      stopAutoPlay();
      const idx = Number(pill.dataset.chapter || 0);
      const targetProg = (CHAPTERS[idx] || CHAPTERS[0]).progress;
      if (scrollTriggerInst) {
        const y = scrollTriggerInst.start + (scrollTriggerInst.end - scrollTriggerInst.start) * targetProg;
        window.scrollTo({ top: y, behavior: 'smooth' });
      }
    });
  });

  if (autoPlayBtn) {
    autoPlayBtn.addEventListener('click', () => {
      if (autoPlayTween) {
        stopAutoPlay();
        return;
      }
      if (!scrollTriggerInst) return;

      const startY = window.scrollY;
      const endY = scrollTriggerInst.end;
      if (startY >= endY - 40) {
        window.scrollTo({ top: scrollTriggerInst.start });
      }

      const proxy = { y: window.scrollY >= endY - 40 ? scrollTriggerInst.start : window.scrollY };
      const remainingRatio = Math.max(0.1, (endY - proxy.y) / (scrollTriggerInst.end - scrollTriggerInst.start));

      autoPlayBtn.classList.add('is-playing');
      autoPlayBtn.innerHTML = '<i class="bi bi-pause-fill"></i><span>Pause Story</span>';

      autoPlayTween = gsap.to(proxy, {
        y: endY,
        duration: 24 * remainingRatio,
        ease: 'none',
        onUpdate: () => window.scrollTo(0, proxy.y),
        onComplete: () => stopAutoPlay(),
      });
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      stopAutoPlay();
      if (scrollTriggerInst) {
        window.scrollTo({ top: scrollTriggerInst.start, behavior: 'smooth' });
      }
    });
  }

  window.addEventListener('wheel', stopAutoPlay, { passive: true });
  window.addEventListener('touchstart', stopAutoPlay, { passive: true });

  window.addEventListener(
    'load',
    () => {
      ScrollTrigger.refresh();
    },
    { once: true }
  );
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initRealPhotoWalkExperience);
} else {
  initRealPhotoWalkExperience();
}

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initRestaurantScene } from './restaurant-scene.js';

gsap.registerPlugin(ScrollTrigger);

const DINING_STAGES = [
  { id: 'hero', key: 'hero', label: 'Table Seated • Welcome', short: 'Welcome' },
  { id: 'trusted-by', key: 'trust', label: 'Hospitality Worldwide', short: 'Trusted' },
  { id: 'why-geni', key: 'why', label: 'Browsing Digital Menu', short: 'Why Geni' },
  { id: 'customer-journey', key: 'how', label: '7-Step Dining Journey', short: '7-Step Story' },
  { id: 'features', key: 'features', label: 'Kitchen KOT & POS Active', short: 'Kitchen' },
  { id: 'integrations', key: 'integrations', label: 'Delivery & UPI Synced', short: 'Synced' },
  { id: 'how-it-works', key: 'how', label: 'Scan • Explore • Enjoy', short: 'How It Works' },
  { id: 'reviews', key: 'reviews', label: '5-Star Guest Delight', short: 'Reviews' },
  { id: 'social-showcase', key: 'social', label: 'Live Dining Moments', short: 'Moments' },
  { id: 'faq', key: 'faq', label: 'Chef Answering Questions', short: 'FAQ' },
  { id: 'cta-banner', key: 'cta', label: 'Ready to Serve Your Venue', short: 'Serve' },
];

const JOURNEY_STEPS = [
  {
    step: 0,
    label: '01 • Walk Into Restaurant',
    phoneRotY: -18,
    phoneRotX: 6,
    phoneScale: 0.94,
    dashTitle: '',
    dashBadge: '',
    dashBody: '',
    sceneKey: 'hero',
  },
  {
    step: 1,
    label: '02 • Scan Table QR Code',
    phoneRotY: 0,
    phoneRotX: 2,
    phoneScale: 1.0,
    dashTitle: '',
    dashBadge: '',
    dashBody: '',
    sceneKey: 'trust',
  },
  {
    step: 2,
    label: '03 • Explore Digital Menu',
    phoneRotY: 16,
    phoneRotX: -4,
    phoneScale: 1.02,
    dashTitle: '',
    dashBadge: '',
    dashBody: '',
    sceneKey: 'why',
  },
  {
    step: 3,
    label: '04 • Select & Place Order',
    phoneRotY: -12,
    phoneRotX: 4,
    phoneScale: 1.02,
    dashTitle: 'CART SYNCED',
    dashBadge: '3 ITEMS',
    dashBody: 'Sending order from Table 04 mobile...',
    sceneKey: 'how',
  },
  {
    step: 4,
    label: '05 • Kitchen Receives KOT',
    phoneRotY: 14,
    phoneRotX: 3,
    phoneScale: 0.98,
    dashTitle: 'KDS KITCHEN LIVE',
    dashBadge: 'KOT #104',
    dashBody: 'Chef Preparing • Est. 10 mins',
    sceneKey: 'features',
  },
  {
    step: 5,
    label: '06 • Food Is Served Fresh',
    phoneRotY: -8,
    phoneRotX: -5,
    phoneScale: 1.03,
    dashTitle: '',
    dashBadge: '',
    dashBody: '',
    sceneKey: 'social',
  },
  {
    step: 6,
    label: '07 • Pay & Enjoy Dining',
    phoneRotY: 0,
    phoneRotX: 0,
    phoneScale: 1.02,
    dashTitle: 'POS BILL SETTLED',
    dashBadge: '₹840 PAID',
    dashBody: 'UPI Verified • GST Receipt Synced',
    sceneKey: 'cta',
  },
];

function initScrollExperience() {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const stageEl = document.getElementById('geni-restaurant-stage');
  const canvasEl = document.getElementById('geni-scene-canvas');
  const captionTextEl = document.getElementById('geni-caption-text');
  const railEl = document.getElementById('geni-journey-rail');
  const progressBarEl = document.getElementById('geni-dining-progress-bar');

  if (prefersReducedMotion) {
    if (stageEl) stageEl.style.display = 'none';
    if (railEl) railEl.style.display = 'none';
    return;
  }

  // Initialize Three.js Restaurant Companion on tablet/laptop/desktop viewports (>= 768px)
  let restaurantScene = null;
  if (window.innerWidth >= 768 && canvasEl) {
    restaurantScene = initRestaurantScene(canvasEl);
    if (!restaurantScene && stageEl) {
      stageEl.classList.add('is-fallback');
    }
  }

  // Top Dining Progress Bar tied to full-page scroll
  if (progressBarEl) {
    gsap.to(progressBarEl, {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: document.body,
        start: 'top top',
        end: 'bottom bottom',
        scrub: 0.2,
      },
    });
  }

  // Build interactive Dining Journey Rail dots
  const railButtons = new Map();
  if (railEl) {
    DINING_STAGES.forEach((stage) => {
      const targetSection = document.getElementById(stage.id);
      if (!targetSection || window.getComputedStyle(targetSection).display === 'none') return;

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'geni-rail-dot';
      btn.setAttribute('aria-label', `Jump to ${stage.short}`);
      btn.innerHTML = `<span class="geni-rail-tooltip">${stage.short}</span><span class="geni-rail-pip"></span>`;
      btn.addEventListener('click', () => {
        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
      railEl.appendChild(btn);
      railButtons.set(stage.id, btn);
    });
  }

  function setActiveStage(stage) {
    if (captionTextEl && captionTextEl.textContent !== stage.label) {
      gsap.fromTo(
        captionTextEl,
        { opacity: 0.35, y: 4 },
        { opacity: 1, y: 0, duration: 0.32, ease: 'power2.out', overwrite: 'auto' }
      );
      captionTextEl.textContent = stage.label;
    }

    railButtons.forEach((btn, id) => {
      btn.classList.toggle('is-active', id === stage.id);
    });

    if (restaurantScene) {
      restaurantScene.setStage(stage.key);
    }
  }

  // --------------------------------------------------------------------------
  // PINNED 7-STEP CUSTOMER JOURNEY SCROLLTELLING (#customer-journey)
  // --------------------------------------------------------------------------
  const journeySectionRaw = document.getElementById('customer-journey');
  const journeySection =
    journeySectionRaw && window.getComputedStyle(journeySectionRaw).display !== 'none'
      ? journeySectionRaw
      : null;
  const phone3dEl = document.getElementById('geni-j-phone-3d');
  const trackFillEl = document.getElementById('geni-journey-track-fill');
  const jDashTitleEl = document.getElementById('geni-jdash-title');
  const jDashBadgeEl = document.getElementById('geni-jdash-badge');
  const jDashBodyEl = document.getElementById('geni-jdash-body');
  let activeJourneyIdx = -1;
  let journeyTrigger = null;

  function applyJourneyStep(idx) {
    if (!journeySection || idx === activeJourneyIdx) return;
    activeJourneyIdx = idx;
    const cfg = JOURNEY_STEPS[idx] || JOURNEY_STEPS[0];

    journeySection.setAttribute('data-active-step', String(idx));

    journeySection.querySelectorAll('.geni-jnav-btn').forEach((btn, i) => {
      btn.classList.toggle('is-active', i === idx);
    });
    journeySection.querySelectorAll('.geni-journey-step').forEach((panel, i) => {
      panel.classList.toggle('is-active', i === idx);
    });
    journeySection.querySelectorAll('.geni-jscene-bg').forEach((bg, i) => {
      bg.classList.toggle('is-active', i === idx);
    });
    journeySection.querySelectorAll('.geni-j-screen').forEach((scr, i) => {
      scr.classList.toggle('is-active', i === idx);
    });

    if (trackFillEl) {
      trackFillEl.style.width = `${((idx + 1) / JOURNEY_STEPS.length) * 100}%`;
    }

    if (cfg.dashTitle && jDashTitleEl && jDashBadgeEl && jDashBodyEl) {
      jDashTitleEl.textContent = cfg.dashTitle;
      jDashBadgeEl.textContent = cfg.dashBadge;
      jDashBodyEl.textContent = cfg.dashBody;
    }

    if (phone3dEl) {
      gsap.to(phone3dEl, {
        rotateY: cfg.phoneRotY,
        rotateX: cfg.phoneRotX,
        scale: cfg.phoneScale,
        duration: 0.65,
        ease: 'power3.out',
        overwrite: 'auto',
      });
    }

    if (captionTextEl) {
      captionTextEl.textContent = cfg.label;
    }
    if (restaurantScene) {
      restaurantScene.setStage(cfg.sceneKey, idx / (JOURNEY_STEPS.length - 1));
    }
  }

  if (journeySection) {
    applyJourneyStep(0);

    // Clickable 01..07 step pills (scrolls on desktop pin, switches directly on mobile)
    journeySection.querySelectorAll('.geni-jnav-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetIdx = Number(btn.dataset.step || 0);
        if (journeyTrigger && window.innerWidth >= 992) {
          const targetScroll =
            journeyTrigger.start +
            ((journeyTrigger.end - journeyTrigger.start) * (targetIdx + 0.15)) / JOURNEY_STEPS.length;
          window.scrollTo({ top: targetScroll, behavior: 'smooth' });
        } else {
          applyJourneyStep(targetIdx);
        }
      });
    });
  }

  // Bind ScrollTrigger stage tracking for each section
  DINING_STAGES.forEach((stage) => {
    const section = document.getElementById(stage.id);
    if (!section || window.getComputedStyle(section).display === 'none') return;

    ScrollTrigger.create({
      trigger: section,
      start: 'top 55%',
      end: 'bottom 45%',
      onEnter: () => setActiveStage(stage),
      onEnterBack: () => setActiveStage(stage),
      onUpdate: (self) => {
        if (restaurantScene && self.isActive && stage.id !== 'customer-journey') {
          restaurantScene.setStage(stage.key, self.progress);
        }
      },
    });
  });

  setActiveStage(DINING_STAGES[0]);

  // --------------------------------------------------------------------------
  // SECTION-BY-SECTION GSAP RESTAURANT STORYTELLING ANIMATIONS
  // --------------------------------------------------------------------------
  const ctx = gsap.context(() => {
    // Pinned 7-step Customer Journey on desktop (>= 992px)
    if (journeySection && window.innerWidth >= 992) {
      journeyTrigger = ScrollTrigger.create({
        trigger: journeySection,
        start: 'top top',
        end: '+=3100',
        pin: true,
        anticipatePin: 1,
        scrub: 0.45,
        onUpdate: (self) => {
          const idx = Math.min(
            JOURNEY_STEPS.length - 1,
            Math.floor(self.progress * JOURNEY_STEPS.length)
          );
          applyJourneyStep(idx);
        },
      });
    }

    // 1. Hero Entrance & Showcase Parallax
    const heroLeftItems = document.querySelectorAll(
      '#hero .geni-hero-eyebrow, #hero .geni-hero-title, #hero .geni-hero-desc, #hero .geni-hero-ctas, #hero .geni-hero-features-wrap'
    );
    if (heroLeftItems.length) {
      gsap.from(heroLeftItems, {
        y: 26,
        opacity: 0,
        duration: 0.78,
        stagger: 0.1,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
      });
    }

    const heroShowcase = document.querySelector('#hero .geni-hero-showcase-box');
    if (heroShowcase) {
      gsap.from(heroShowcase, {
        scale: 0.94,
        y: 24,
        opacity: 0,
        duration: 0.9,
        delay: 0.15,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
      });

      gsap.to(heroShowcase, {
        y: -26,
        ease: 'none',
        scrollTrigger: {
          trigger: '#hero',
          start: 'top top',
          end: 'bottom top',
          scrub: 0.8,
        },
      });
    }

    // 2. Trusted Hospitality Categories
    const trustCats = document.querySelectorAll('#trusted-by .geni-trust-cat');
    if (trustCats.length) {
      gsap.from(trustCats, {
        y: 28,
        opacity: 0,
        duration: 0.65,
        stagger: 0.07,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#trusted-by',
          start: 'top 84%',
          once: true,
        },
      });
    }

    // 3. Why Geni Menu (Editorial reveal + underline swoosh draw)
    const whyCols = document.querySelectorAll('#why-geni .geni-why-feat-col');
    if (whyCols.length) {
      gsap.from(whyCols, {
        y: 24,
        opacity: 0,
        duration: 0.6,
        stagger: 0.09,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#why-geni .geni-why-features-row',
          start: 'top 86%',
          once: true,
        },
      });
    }

    const swooshPath = document.querySelector('#why-geni .geni-why-swoosh path');
    if (swooshPath && typeof swooshPath.getTotalLength === 'function') {
      const len = swooshPath.getTotalLength();
      gsap.set(swooshPath, { strokeDasharray: len, strokeDashoffset: len });
      gsap.to(swooshPath, {
        strokeDashoffset: 0,
        duration: 0.95,
        ease: 'power2.out',
        scrollTrigger: {
          trigger: '#why-geni',
          start: 'top 78%',
          once: true,
        },
      });
    }

    // 4. Powerful Features (Bento Grid + Floating Dishes + KDS Kitchen Tickets)
    const heroBentoCards = document.querySelectorAll('#features .geni-bento-card');
    if (heroBentoCards.length) {
      gsap.from(heroBentoCards, {
        y: 34,
        opacity: 0,
        duration: 0.72,
        stagger: 0.14,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#features .geni-bento-hero-grid',
          start: 'top 84%',
          once: true,
        },
      });
    }

    const floatingDishLeft = document.querySelector('#features .floating-dish-left');
    const floatingDishRight = document.querySelector('#features .floating-dish-right');
    if (floatingDishLeft) {
      gsap.to(floatingDishLeft, {
        y: -14,
        ease: 'none',
        scrollTrigger: {
          trigger: '#features',
          start: 'top bottom',
          end: 'bottom top',
          scrub: 0.8,
        },
      });
    }
    if (floatingDishRight) {
      gsap.to(floatingDishRight, {
        y: 14,
        ease: 'none',
        scrollTrigger: {
          trigger: '#features',
          start: 'top bottom',
          end: 'bottom top',
          scrub: 0.8,
        },
      });
    }

    const kdsTickets = document.querySelectorAll('#features .kds-ticket-card');
    if (kdsTickets.length) {
      gsap.from(kdsTickets, {
        scale: 0.92,
        y: 18,
        opacity: 0,
        duration: 0.55,
        stagger: 0.14,
        ease: 'back.out(1.4)',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#features .kds-screen-frame',
          start: 'top 85%',
          once: true,
        },
      });
    }

    const subBentoCards = document.querySelectorAll('#features .geni-bento-mini-card');
    if (subBentoCards.length) {
      gsap.from(subBentoCards, {
        y: 26,
        opacity: 0,
        duration: 0.6,
        stagger: 0.08,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#features .geni-bento-sub-grid',
          start: 'top 86%',
          once: true,
        },
      });
    }

    // 5. Integrations Board
    const intRows = document.querySelectorAll('#integrations .geni-int-board-row');
    if (intRows.length) {
      gsap.from(intRows, {
        y: 24,
        opacity: 0,
        duration: 0.6,
        stagger: 0.12,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#integrations .geni-integrations-board',
          start: 'top 85%',
          once: true,
        },
      });
    }

    // 6. How It Works (Table -> Menu -> Enjoy sequential flow)
    const howSteps = document.querySelectorAll('#how-it-works .geni-how-card-wrap, #how-it-works .geni-how-arrow');
    if (howSteps.length) {
      gsap.from(howSteps, {
        y: 28,
        opacity: 0,
        duration: 0.65,
        stagger: 0.12,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#how-it-works .geni-how-grid',
          start: 'top 84%',
          once: true,
        },
      });
    }

    // 7. Customer Reviews
    const reviewCards = document.querySelectorAll('#reviews .geni-testimonial-card');
    if (reviewCards.length) {
      gsap.from(reviewCards, {
        y: 28,
        opacity: 0,
        duration: 0.65,
        stagger: 0.1,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#reviews .geni-reviews-grid',
          start: 'top 85%',
          once: true,
        },
      });
    }

    // 8. Portrait Reels Showcase
    const socialCards = document.querySelectorAll('#social-showcase .geni-social-card');
    if (socialCards.length) {
      gsap.from(socialCards, {
        y: 30,
        scale: 0.96,
        opacity: 0,
        duration: 0.65,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#social-showcase .geni-social-gallery',
          start: 'top 86%',
          once: true,
        },
      });
    }

    // 9. FAQ Cascade
    const faqItems = document.querySelectorAll('#faq .geni-faq-item');
    if (faqItems.length) {
      gsap.from(faqItems, {
        x: 20,
        opacity: 0,
        duration: 0.52,
        stagger: 0.07,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#faq .geni-faq-accordion-list',
          start: 'top 86%',
          once: true,
        },
      });
    }

    // 10. Final CTA Banner Reveal
    const ctaElements = document.querySelectorAll(
      '#cta-banner .geni-final-cta-title, #cta-banner .geni-final-cta-desc, #cta-banner .geni-final-cta-btn-wrap'
    );
    if (ctaElements.length) {
      gsap.from(ctaElements, {
        y: 22,
        opacity: 0,
        duration: 0.65,
        stagger: 0.1,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: '#cta-banner',
          start: 'top 85%',
          once: true,
        },
      });
    }
  });

  // Refresh ScrollTrigger once all lazy images/fonts finish loading
  window.addEventListener(
    'load',
    () => {
      ScrollTrigger.refresh();
    },
    { once: true }
  );

  window.addEventListener('beforeunload', () => {
    ctx.revert();
    if (restaurantScene) restaurantScene.destroy();
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initScrollExperience);
} else {
  initScrollExperience();
}

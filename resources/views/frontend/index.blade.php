@php
    $meta = [
        'title' => 'Geni Menu | Digital Menu & Restaurant Management Platform',
        'description' => 'Simplify restaurant operations with Geni Menu, an integrated platform for digital menus, QR ordering, POS billing and kitchen order management. Enhance guest experiences, streamline daily operations and manage your restaurant more efficiently.',
        'keywords' => 'restaurants, hotels, menu, canteen, food, software, restaurant billing software with GST, GST billing software for cafe, captain ordering app India, restaurant KOT billing software, offline restaurant POS software India, sweet shop billing software, bakery POS software India, cloud kitchen software India, juice shop and cafe POS, food truck billing machine and software, Swiggy Zomato integrated POS, restaurant POS with UPI QR billing, WhatsApp billing software for restaurants, QR code digital menu ordering India, restaurant billing software near me, restaurant management system in Tamil Nadu, cloud restaurant POS system, hospitality POS software, iPad POS for restaurants, quick service restaurant QSR POS, full service restaurant management system, kitchen display system KDS software, table management and waitlist software, tableside ordering and payment system, self-ordering kiosk software for restaurants, food cost and recipe management software, restaurant inventory and food waste software, automated vendor ordering software, multi-unit restaurant enterprise software, geni menu',
        'og_title' => 'Geni Menu | Digital Menu & Restaurant Management Platform',
        'og_description' => 'Simplify restaurant operations with Geni Menu, an integrated platform for digital menus, QR ordering, POS billing and kitchen order management. Enhance guest experiences, streamline daily operations and manage your restaurant more efficiently.',
        'og_image' => 'landing/geni-restaurant-logo.jpg',
        'og_image_width' => '1200',
        'og_image_height' => '630',
        'og_image_alt' => 'Geni Menu - One Platform. Smarter Restaurant Management.',
    ];
@endphp

@extends('layouts.frontend-master')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&display=swap');
@import url('https://fonts.cdnfonts.com/css/glacial-indifference-2');

/* ==========================================================================
   GENI MENU — LUXURY HOSPITALITY TYPOGRAPHY & SOPHISTICATED PALETTE
   - Headings & Titles: Cinzel Regular, Uppercase
   - Body & Supporting Text: Glacial Indifference Regular
   - Palette: Deep Chocolate (#27130D), Deep Brown (#32180F), Coffee Brown (#4A291B),
              Caramel Accent (#C58B50), Champagne Gold (#F2C58D), Warm Cream (#FFF8F0)
   ========================================================================== */

:root {
  --geni-chocolate: #27130D;
  --geni-deep-brown: #32180F;
  --geni-coffee: #4A291B;
  --geni-coffee-light: #5A3524;
  --geni-caramel: #C58B50;
  --geni-champagne: #F2C58D;
  --geni-champagne-light: #FBE6CE;
  --geni-cream: #FFF8F0;
  --geni-cream-card: #FAF4ED;
  --geni-cream-alt: #F6EDE2;
  --geni-text-dark: #2A170F;
  --geni-text-muted: #6B5549;
  --geni-text-light: #FFF8F0;
  --geni-text-sec-light: #E4D3C4;
  --geni-border-dark: rgba(197, 139, 80, 0.22);
  --geni-border-light: rgba(197, 139, 80, 0.20);
}

* { box-sizing: border-box; }
html, body {
  overflow-x: clip !important;
  overflow-y: visible !important;
  max-width: 100vw;
}

body {
  font-family: 'Glacial Indifference', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  background-color: var(--geni-cream) !important;
  color: var(--geni-text-dark);
  font-size: 15px;
  line-height: 1.65;
  font-weight: 400;
  margin: 0;
  padding: 0;
  overflow-x: clip !important;
  overflow-y: visible !important;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/* Global Headings: Cinzel Regular, Uppercase */
h1, h2, h3, h4, h5, h6,
.geni-hero-title,
.geni-trust-heading,
.geni-features-title,
.geni-integrations-title,
.geni-reviews-title,
.geni-faq-title,
.geni-final-cta-title,
.geni-eyebrow-text,
.geni-section-eyebrow {
  font-family: 'Cinzel', serif !important;
  text-transform: uppercase !important;
  font-weight: 400 !important;
  letter-spacing: 0.03em;
}

/* Supporting accents within headings */
.geni-hero-title .gold-highlight,
.geni-final-cta-title .gold-accent {
  font-weight: 600 !important;
  text-transform: uppercase !important;
}

/* Body & Paragraph text: Glacial Indifference Regular */
p, li, .geni-hero-desc, .geni-why-desc, .geni-integrations-desc,
.geni-faq-subtitle, .geni-final-cta-desc, .geni-testimonial-text {
  font-family: 'Glacial Indifference', sans-serif !important;
  font-weight: 400 !important;
}

/* ==========================================================================
   1. HERO SECTION (Dark Chocolate & Ambient Restaurant Scene)
   ========================================================================== */
.geni-hero {
  position: relative;
  background: radial-gradient(circle at 85% 30%, rgba(197, 139, 80, 0.18) 0%, transparent 48%),
              radial-gradient(circle at 18% 45%, rgba(96, 58, 40, 0.26) 0%, transparent 55%),
              linear-gradient(135deg, #27130D 0%, #32180F 55%, #221008 100%) !important;
  color: var(--geni-text-light) !important;
  padding: 104px 0 64px 0 !important;
  min-height: 620px;
  overflow: hidden;
  display: flex;
  align-items: center;
}

.geni-hero-ambient-glow {
  position: absolute;
  top: 45%;
  right: 15%;
  transform: translate(20%, -50%);
  width: 600px;
  height: 600px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(197, 139, 80, 0.18) 0%, rgba(242, 197, 141, 0.06) 45%, transparent 70%);
  pointer-events: none;
  z-index: 1;
}

.geni-hero-container {
  max-width: 1260px;
  width: 100%;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: 0.9fr 1.2fr;
  align-items: center;
  gap: 36px;
}

.geni-hero-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  text-align: left;
  z-index: 3;
}

.geni-hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 16px;
}

.geni-eyebrow-line {
  display: inline-block;
  width: 28px;
  height: 1.5px;
  background-color: var(--geni-caramel);
  border-radius: 1px;
}

.geni-eyebrow-text {
  font-family: 'Cinzel', serif;
  font-size: 11.5px;
  font-weight: 400;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--geni-champagne);
  line-height: 1;
}

/* Hero Heading: 42-46px on desktop with 600 weight */
.geni-hero-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(32px, 3.8vw, 44px);
  font-weight: 400;
  line-height: 1.25;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  color: var(--geni-text-light);
  margin: 0 0 18px 0;
}

.geni-hero-title .gold-highlight {
  color: var(--geni-champagne);
  font-weight: 600;
  text-transform: uppercase;
  display: inline-block;
}

.geni-hero-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 15px;
  line-height: 1.65;
  color: var(--geni-text-sec-light);
  max-width: 490px;
  margin: 0 0 28px 0;
  font-weight: 400;
  letter-spacing: 0.01em;
}

.geni-hero-ctas {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 30px;
  flex-wrap: wrap;
}

.btn-primary-gold {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%) !important;
  color: #32180F !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  padding: 11.5px 24px !important;
  border-radius: 9999px !important;
  border: none !important;
  text-decoration: none;
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.28) !important;
  transition: all 0.22s ease;
  cursor: pointer;
  letter-spacing: 0.03em !important;
}

.btn-primary-gold:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%) !important;
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(242, 197, 141, 0.42) !important;
}

.btn-ghost-gold {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background-color: transparent !important;
  color: var(--geni-text-light) !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  padding: 11px 24px !important;
  border-radius: 9999px !important;
  border: 1.5px solid rgba(242, 197, 141, 0.60) !important;
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
  letter-spacing: 0.03em !important;
}

.btn-ghost-gold:hover {
  background-color: rgba(242, 197, 141, 0.15) !important;
  border-color: #F2C58D !important;
  color: #F2C58D !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.20) !important;
}

.geni-hero-features-wrap {
  display: flex;
  align-items: center;
  gap: 12px;
  padding-top: 20px;
  border-top: 1px solid rgba(197, 139, 80, 0.20);
  max-width: 500px;
  width: 100%;
}

.geni-hero-feature {
  flex: 1;
  display: flex;
  align-items: center;
  gap: 8px;
}

.geni-hero-feature .feat-icon {
  width: 24px;
  height: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--geni-champagne);
  flex-shrink: 0;
}

.geni-hero-feature .feat-icon svg {
  width: 16px;
  height: 16px;
}

.geni-hero-feature .feat-name {
  font-size: 11.5px;
  font-weight: 500;
  color: var(--geni-text-light);
  line-height: 1.25;
}

.geni-hero-feat-sep {
  width: 1px;
  height: 28px;
  background-color: rgba(197, 139, 80, 0.22);
  flex-shrink: 0;
}

.geni-hero-right {
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  z-index: 2;
  width: 100%;
}

.geni-hero-showcase-box {
  position: relative;
  width: 100%;
  max-width: 630px;
  animation: geniFloat 6s ease-in-out infinite;
  transition: transform 0.3s ease;
}

.geni-hero-showcase-box:hover {
  transform: scale(1.02);
}

.geni-hero-showcase-img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 14px;
  filter: drop-shadow(0 20px 45px rgba(10, 5, 3, 0.65));
}

@keyframes geniFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}

/* ==========================================================================
   2. TRUSTED BY HOSPITALITY BUSINESSES (Light Cream Section)
   ========================================================================== */
.geni-trust-strip {
  background: var(--geni-cream) !important;
  padding: 56px 0 64px;
  border-bottom: 1px solid rgba(197, 139, 80, 0.16);
  position: relative;
}

.geni-trust-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
}

.geni-trust-header {
  max-width: 720px;
  margin: 0 auto 36px;
  text-align: center;
}

.geni-trust-heading {
  font-family: 'Cinzel', serif !important;
  font-size: clamp(22px, 2.4vw, 28px);
  font-weight: 400 !important;
  line-height: 1.3;
  letter-spacing: 0.04em;
  text-transform: uppercase !important;
  color: var(--geni-text-dark);
  margin: 0 0 12px 0;
}

.geni-trust-desc {
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14.5px;
  line-height: 1.62;
  font-weight: 400 !important;
  color: var(--geni-text-muted);
  margin: 0;
}

.geni-trust-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 14px;
}

.geni-trust-cat {
  background: #FAF4ED;
  border: 1px solid rgba(197, 139, 80, 0.20);
  border-radius: 12px;
  padding: 18px 10px 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 10px;
  transition: all 0.22s ease;
  cursor: default;
}

.geni-trust-cat:hover {
  background: #FFFFFF;
  border-color: var(--geni-caramel);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(50, 24, 15, 0.08);
}

.geni-trust-cat .cat-icon {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: rgba(197, 139, 80, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--geni-coffee);
  font-size: 21px;
  line-height: 1;
  transition: all 0.22s ease;
}

.geni-trust-cat:hover .cat-icon {
  background: var(--geni-champagne);
  color: #32180F;
  transform: scale(1.08);
}

.geni-trust-cat .cat-label {
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 12.5px;
  font-weight: 500;
  color: var(--geni-text-dark);
  line-height: 1.35;
}

/* Explore Solutions CTA Button in Trusted By Section */
.geni-trust-cta-wrap {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 38px;
  text-align: center;
}

.btn-trust-solutions {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%) !important;
  color: #32180F !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.03em !important;
  padding: 11.5px 24px !important;
  border-radius: 9999px !important;
  border: none !important;
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.28) !important;
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
}

.btn-trust-solutions:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%) !important;
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(242, 197, 141, 0.42) !important;
}

.btn-trust-solutions .btn-arrow {
  font-size: 15px;
  transition: transform 0.22s ease;
  display: inline-block;
}

.btn-trust-solutions:hover .btn-arrow {
  transform: translateX(4px);
}

/* ==========================================================================
   3. WHY GENI MENU (Background Image: genimenu.png with Content on Left)
   ========================================================================== */
.geni-why-section {
  position: relative;
  background-color: #FCF2EA !important;
  background-image: url('{{ asset("assets/images/home/genimenu.webp") }}') !important;
  background-repeat: no-repeat !important;
  background-position: right center !important;
  background-size: cover !important;
  min-height: 480px;
  padding: 42px 0 44px;
  display: flex;
  align-items: center;
  overflow: hidden;
}

.geni-why-container {
  max-width: 1260px;
  width: 100%;
  margin: 0 auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  align-items: center;
  gap: 20px;
  position: relative;
  z-index: 2;
}

.geni-why-content {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  text-align: left;
  max-width: 580px;
  width: 100%;
}

.geni-section-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: 'Cinzel', serif;
  font-size: 11px;
  font-weight: 500;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #603A28;
  margin-bottom: 8px;
}

.geni-section-eyebrow .dash {
  width: 24px;
  height: 2px;
  background: #C58B50;
  display: inline-block;
  border-radius: 1px;
}

.geni-why-title {
  font-family: 'Cinzel', serif !important;
  font-size: clamp(23px, 2.3vw, 30px) !important;
  font-weight: 600 !important;
  line-height: 1.3 !important;
  letter-spacing: 0.02em !important;
  color: #27130D !important;
  text-transform: uppercase !important;
  margin: 0 0 10px 0 !important;
  max-width: 520px;
}

.geni-why-highlight-wrap {
  position: relative;
  display: inline-block;
  color: #A35C2E;
  white-space: nowrap;
}

.geni-why-italic {
  font-family: 'Cinzel', serif !important;
  font-style: normal !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  color: #A35C2E !important;
  letter-spacing: 0.02em !important;
}

.geni-why-swoosh {
  position: absolute;
  left: 0;
  bottom: -5px;
  width: 100%;
  height: 10px;
  pointer-events: none;
}

.geni-why-desc {
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 15px !important;
  line-height: 1.58;
  color: #634C40;
  margin: 0 0 20px 0;
  max-width: 540px;
  font-weight: 400 !important;
}

/* 4 Feature highlight tiles in a horizontal row */
.geni-why-features-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  max-width: 540px;
  width: 100%;
  margin-bottom: 24px;
}

.geni-why-feat-col {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 6px;
}

.geni-why-feat-icon-box {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  background: #FAF1E6;
  border: 1px solid #E5D2C0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #A35C2E;
  box-shadow: 0 2px 6px rgba(50, 24, 15, 0.04);
  transition: all 0.22s ease;
}

.geni-why-feat-icon-box svg {
  width: 20px;
  height: 20px;
}

.geni-why-feat-col:hover .geni-why-feat-icon-box {
  background: #FFFFFF;
  border-color: #C58B50;
  transform: translateY(-2px);
  box-shadow: 0 6px 14px rgba(50, 24, 15, 0.08);
}

.geni-why-feat-label {
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 11px !important;
  font-weight: 600;
  line-height: 1.3;
  color: #27130D;
  text-align: center;
  display: block;
  max-width: 86px;
}

/* Action Buttons in Why Geni Section */
.geni-why-cta-wrap {
  display: flex;
  align-items: center;
  gap: 14px;
  flex-wrap: wrap;
}

.btn-why-view-menu {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%) !important;
  color: #32180F !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.03em !important;
  padding: 11.5px 24px !important;
  border-radius: 9999px !important;
  border: none !important;
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.28) !important;
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
}

.btn-why-view-menu:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%) !important;
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(242, 197, 141, 0.42) !important;
}

.btn-why-view-menu .arrow {
  font-size: 15px;
  transition: transform 0.22s ease;
  display: inline-block;
}

.btn-why-view-menu:hover .arrow {
  transform: translateX(4px);
}

.btn-why-solutions {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%) !important;
  color: #32180F !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.03em !important;
  padding: 11.5px 24px !important;
  border-radius: 9999px !important;
  border: none !important;
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.28) !important;
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
}

.btn-why-solutions:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%) !important;
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(242, 197, 141, 0.42) !important;
}

.btn-why-demo-outline {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: transparent !important;
  color: #32180F !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.03em !important;
  padding: 11px 24px !important;
  border-radius: 9999px !important;
  border: 1.5px solid rgba(197, 139, 80, 0.65) !important;
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
}

.btn-why-demo-outline:hover {
  background: #32180F !important;
  border-color: #32180F !important;
  color: #FFF8F0 !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(39, 19, 13, 0.20) !important;
}

.btn-why-demo-outline .arrow {
  font-size: 15px;
  transition: transform 0.22s ease;
  display: inline-block;
}

.btn-why-demo-outline:hover .arrow {
  transform: translateX(4px);
}

.btn-why-demo {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #3A1B10;
  color: #FFF8F0 !important;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 0.2px;
  padding: 10px 22px;
  border-radius: 9999px;
  border: 1px solid rgba(197, 139, 80, 0.40);
  box-shadow: 0 4px 14px rgba(39, 19, 13, 0.22);
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
}

.btn-why-demo:hover {
  background: #4E2517;
  border-color: #F2C58D;
  color: #F2C58D !important;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(39, 19, 13, 0.35);
}

.geni-why-spacer {
  display: block;
  min-height: 360px;
}

/* Responsive */
@media (max-width: 991px) {
  .geni-why-section {
    background-image: none !important;
    padding: 48px 0;
    min-height: auto;
  }
  .geni-why-container {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .geni-why-content {
    align-items: center;
    text-align: center;
    max-width: 100%;
  }
  .geni-why-features-row {
    margin: 0 auto 24px;
  }
  .geni-why-cta-wrap {
    justify-content: center;
  }
  .geni-why-spacer {
    display: none !important;
  }
}

@media (max-width: 520px) {
  .geni-why-features-row {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px 10px;
  }
  .geni-why-cta-wrap {
    width: 100% !important;
    display: flex !important;
    flex-direction: row !important;
    gap: 8px !important;
    justify-content: center !important;
  }
  .btn-why-solutions,
  .btn-why-view-menu,
  .btn-why-demo-outline,
  .btn-why-demo {
    flex: 1 1 0 !important;
    width: auto !important;
    min-width: 0 !important;
    padding: 11px 8px !important;
    font-size: 12.5px !important;
    white-space: nowrap !important;
    justify-content: center !important;
    text-align: center !important;
  }
  .btn-why-view-menu span,
  .btn-why-demo-outline span {
    font-size: 12px !important;
  }
  .btn-why-view-menu .arrow,
  .btn-why-demo-outline .arrow {
    display: none !important;
  }
  .geni-why-spacer {
    min-height: 220px;
  }
}

/* ==========================================================================
   4. POWERFUL FEATURES (Bento Grid Layout: Deep Chocolate & Champagne Gold)
   ========================================================================== */
.geni-features-section {
  background: linear-gradient(135deg, #27130D 0%, #32180F 60%, #200E07 100%) !important;
  color: var(--geni-text-light);
  padding: 85px 0 95px;
  position: relative;
  overflow: hidden;
}

.geni-features-section::before {
  content: '';
  position: absolute;
  top: -150px;
  right: -100px;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(197, 139, 80, 0.08) 0%, transparent 70%);
  pointer-events: none;
  z-index: 1;
}

.geni-features-section::after {
  content: '';
  position: absolute;
  bottom: -150px;
  left: -100px;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(197, 139, 80, 0.06) 0%, transparent 70%);
  pointer-events: none;
  z-index: 1;
}

.geni-features-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
}

.geni-features-header {
  max-width: 680px;
  margin: 0 auto 46px;
  text-align: center;
}

.geni-features-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(24px, 2.6vw, 32px);
  font-weight: 400;
  color: var(--geni-text-light);
  letter-spacing: 0.03em;
  text-transform: uppercase;
  margin: 0;
  line-height: 1.3;
}

/* --- Top Bento Row: 2 Large Hero Cards --- */
.geni-bento-hero-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  margin-bottom: 24px;
}

.geni-bento-card {
  background: rgba(74, 41, 27, 0.42);
  border: 1px solid rgba(197, 139, 80, 0.22);
  border-radius: 18px;
  padding: 28px 28px 24px;
  position: relative;
  overflow: hidden;
  transition: all 0.28s ease;
  display: flex;
  flex-direction: column;
}

.geni-bento-card:hover {
  background: rgba(85, 46, 30, 0.55);
  border-color: rgba(242, 197, 141, 0.5);
  transform: translateY(-3px);
  box-shadow: 0 16px 36px rgba(10, 5, 3, 0.45);
}

.geni-bento-header {
  margin-bottom: 20px;
}

.geni-bento-icon-badge {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: rgba(197, 139, 80, 0.16);
  border: 1px solid rgba(197, 139, 80, 0.35);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: var(--geni-champagne);
  margin-bottom: 14px;
}

.geni-bento-icon-badge svg {
  width: 22px;
  height: 22px;
  stroke: var(--geni-champagne);
}

.geni-bento-title {
  font-family: 'Cinzel', serif;
  font-size: 20px;
  font-weight: 500;
  color: #FFF8F0;
  margin: 0 0 6px 0;
  letter-spacing: 0.02em;
}

.geni-bento-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 13.5px;
  color: rgba(255, 248, 240, 0.72);
  line-height: 1.45;
  margin: 0;
}

/* --- Hero Card 1: Order Management UI Mockup --- */
.geni-bento-mockup-order {
  margin-top: auto;
  padding-top: 14px;
  position: relative;
  min-height: 200px;
}

.order-modal-box {
  background: rgba(32, 14, 7, 0.85);
  border: 1px solid rgba(197, 139, 80, 0.28);
  border-radius: 14px;
  padding: 16px 18px;
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(8px);
  position: relative;
  z-index: 1;
}

.order-modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(197, 139, 80, 0.15);
  margin-bottom: 12px;
}

.order-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 12px;
  font-weight: 600;
  color: #FFF8F0;
}

.order-badge-pill .pill-num {
  background: var(--geni-champagne);
  color: #27130D;
  padding: 1px 7px;
  border-radius: 6px;
  font-weight: 700;
  font-size: 11px;
}

.order-modal-time {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 11.5px;
  color: rgba(255, 248, 240, 0.6);
}

.order-items-list {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 14px;
}

.order-item-row {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 12px;
  color: rgba(255, 248, 240, 0.85);
}

.order-item-dot {
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--geni-champagne);
}

.order-modal-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 10px;
  border-top: 1px solid rgba(197, 139, 80, 0.15);
}

.order-footer-note {
  font-size: 11px;
  color: rgba(255, 248, 240, 0.55);
}

.order-footer-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.order-btn-details {
  font-size: 11.5px;
  color: rgba(255, 248, 240, 0.75);
  text-decoration: none;
}

.order-btn-pay {
  background: var(--geni-champagne);
  color: #27130D;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 11.5px;
  font-weight: 700;
  padding: 5px 14px;
  border-radius: 8px;
  border: none;
  cursor: default;
}

/* Floating dish preview cards over Order Mockup */
.floating-dish-card {
  position: absolute;
  background: rgba(45, 20, 10, 0.95);
  border: 1px solid rgba(197, 139, 80, 0.35);
  border-radius: 10px;
  padding: 6px 10px 6px 6px;
  display: flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(6px);
  z-index: 2;
  transition: transform 0.24s ease;
}

.floating-dish-left {
  top: -8px;
  left: -8px;
}

.floating-dish-right {
  bottom: 22px;
  right: -8px;
}

.geni-bento-card:hover .floating-dish-left {
  transform: translateY(-3px) scale(1.02);
}

.geni-bento-card:hover .floating-dish-right {
  transform: translateY(3px) scale(1.02);
}

.floating-dish-img {
  width: 38px;
  height: 38px;
  border-radius: 8px;
  object-fit: cover;
}

.floating-dish-info {
  display: flex;
  flex-direction: column;
}

.floating-dish-name {
  font-size: 11px;
  font-weight: 600;
  color: #FFF8F0;
  line-height: 1.2;
}

.floating-dish-price {
  font-size: 11px;
  color: var(--geni-champagne);
  font-weight: 700;
}

/* --- Hero Card 2: KOT & Kitchen Display System Mockup --- */
.geni-bento-mockup-kds {
  margin-top: auto;
  padding-top: 14px;
  position: relative;
  min-height: 200px;
}

.kds-screen-frame {
  background: rgba(30, 13, 6, 0.9);
  border: 1px solid rgba(197, 139, 80, 0.28);
  border-radius: 14px;
  padding: 12px 14px;
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
  transform: perspective(900px) rotateY(-4deg) rotateX(2deg);
  transition: transform 0.28s ease;
}

.geni-bento-card:hover .kds-screen-frame {
  transform: perspective(900px) rotateY(0deg) rotateX(0deg);
}

.kds-screen-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 8px;
  border-bottom: 1px solid rgba(197, 139, 80, 0.15);
  margin-bottom: 10px;
}

.kds-screen-tabs {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  font-family: 'Glacial Indifference', sans-serif;
}

.kds-tab {
  color: rgba(255, 248, 240, 0.6);
  padding: 2px 8px;
  border-radius: 6px;
}

.kds-tab.active {
  background: rgba(197, 139, 80, 0.22);
  color: var(--geni-champagne);
  font-weight: 600;
}

.kds-screen-status {
  font-size: 10.5px;
  color: rgba(255, 248, 240, 0.55);
}

.kds-tickets-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
}

.kds-ticket-card {
  background: rgba(45, 20, 10, 0.7);
  border: 1px solid rgba(197, 139, 80, 0.18);
  border-radius: 10px;
  padding: 8px 10px;
}

.kds-ticket-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 6px;
}

.kds-ticket-id {
  font-size: 10.5px;
  font-weight: 700;
  color: var(--geni-champagne);
}

.kds-ticket-timer {
  font-size: 9.5px;
  color: #FFF8F0;
  background: rgba(197, 139, 80, 0.25);
  padding: 1px 5px;
  border-radius: 4px;
}

.kds-ticket-items {
  font-size: 10.5px;
  color: rgba(255, 248, 240, 0.8);
  line-height: 1.35;
  margin-bottom: 6px;
}

.kds-ticket-btn {
  width: 100%;
  border: 1px solid rgba(197, 139, 80, 0.35);
  background: transparent;
  color: var(--geni-champagne);
  font-size: 9.5px;
  font-weight: 600;
  padding: 3px 0;
  border-radius: 6px;
  text-align: center;
}

/* --- Bottom 6 Bento Cards (3 Columns x 2 Rows) --- */
.geni-bento-sub-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.geni-bento-mini-card {
  background: rgba(74, 41, 27, 0.42);
  border: 1px solid rgba(197, 139, 80, 0.22);
  border-radius: 16px;
  padding: 24px 22px;
  transition: all 0.26s ease;
  display: flex;
  flex-direction: column;
}

.geni-bento-mini-card:hover {
  background: rgba(85, 46, 30, 0.55);
  border-color: rgba(242, 197, 141, 0.5);
  transform: translateY(-3px);
  box-shadow: 0 14px 30px rgba(10, 5, 3, 0.42);
}

.geni-bento-mini-title {
  font-family: 'Cinzel', serif;
  font-size: 17px;
  font-weight: 500;
  color: #FFF8F0;
  margin: 0 0 6px 0;
  letter-spacing: 0.02em;
}

.geni-bento-mini-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 13px;
  color: rgba(255, 248, 240, 0.70);
  line-height: 1.45;
  margin: 0;
}

/* --- Card 8: Dark Highlight Accent Card --- */
.geni-bento-accent-card {
  background: linear-gradient(145deg, #1A0B06 0%, #36170C 100%) !important;
  border: 1.5px solid rgba(197, 139, 80, 0.55) !important;
  box-shadow: 0 12px 32px rgba(10, 5, 3, 0.55);
  justify-content: space-between;
}

.geni-bento-accent-card:hover {
  border-color: var(--geni-champagne) !important;
  box-shadow: 0 16px 40px rgba(197, 139, 80, 0.25);
}

.geni-bento-accent-title {
  font-family: 'Cinzel', serif;
  font-size: 19px;
  font-weight: 500;
  color: #FFF8F0;
  line-height: 1.35;
  margin: 0 0 16px 0;
}

.geni-bento-accent-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--geni-champagne);
  color: #27130D !important;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 12.5px;
  font-weight: 700;
  padding: 8px 18px;
  border-radius: 999px;
  text-decoration: none;
  align-self: flex-start;
  transition: all 0.22s ease;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.geni-bento-accent-btn:hover {
  background: #FFF8F0;
  color: #27130D !important;
  transform: translateX(3px);
}

/* Explore All Features CTA Button */
.geni-features-cta-wrap {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 45px;
  text-align: center;
}

.btn-features-explore {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%) !important;
  color: #32180F !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.03em !important;
  padding: 11.5px 24px !important;
  border-radius: 9999px !important;
  border: none !important;
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.28) !important;
  text-decoration: none;
  transition: all 0.22s ease;
  cursor: pointer;
}

.btn-features-explore:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%) !important;
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(242, 197, 141, 0.42) !important;
}

.btn-features-explore .btn-arrow {
  font-size: 15px;
  transition: transform 0.22s ease;
  display: inline-block;
}

.btn-features-explore:hover .btn-arrow {
  transform: translateX(4px);
}

/* ==========================================================================
   5. INTEGRATIONS (Spacious Category Cards with Sizable Rounded Box-Cards)
   ========================================================================== */
.geni-integrations-section {
  background: var(--geni-cream) !important;
  padding: 90px 0 100px;
  position: relative;
  overflow: hidden;
  border-bottom: 1px solid rgba(197, 139, 80, 0.16);
}

.geni-integrations-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
}

.geni-integrations-header {
  max-width: 680px;
  margin: 0 auto 50px;
  text-align: center;
}

.geni-integrations-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(24px, 2.6vw, 32px);
  font-weight: 500;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  color: var(--geni-text-dark);
  margin: 0 0 12px 0;
  line-height: 1.3;
}

.geni-integrations-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 15.5px;
  line-height: 1.6;
  color: var(--geni-text-muted);
  margin: 0 auto;
  max-width: 620px;
}

/* Unified Integrations Board (Clean, Gap-Free Showcase) */
.geni-integrations-board {
  background: #FFFFFF;
  border: 1px solid rgba(197, 139, 80, 0.22);
  border-radius: 24px;
  padding: 34px 38px;
  box-shadow: 0 8px 30px rgba(50, 24, 15, 0.05);
}

.geni-int-board-row {
  display: flex;
  align-items: center;
  gap: 28px;
  padding: 22px 0;
}

.geni-int-board-row:first-child {
  padding-top: 4px;
}

.geni-int-board-row:last-child {
  padding-bottom: 4px;
}

.geni-int-board-header {
  flex-shrink: 0;
  width: 210px;
}

.geni-int-board-tag {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 10px 18px;
  background: rgba(197, 139, 80, 0.08);
  border: 1px solid rgba(197, 139, 80, 0.28);
  border-radius: 999px;
  font-family: 'Cinzel', serif;
  font-size: 14.5px;
  font-weight: 700;
  color: #27130D;
  letter-spacing: 0.03em;
  white-space: nowrap;
}

.geni-int-board-tag svg {
  stroke: #C58B50;
  flex-shrink: 0;
}

.geni-int-board-divider {
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(197, 139, 80, 0.22) 15%, rgba(197, 139, 80, 0.22) 85%, transparent);
}

/* Logos Row: Spacious, Beautifully-Fit White Box Cards */
.geni-int-platforms-row {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 14px;
  flex-wrap: wrap;
  flex: 1;
}

.geni-int-box-card {
  min-width: 106px;
  height: 84px;
  background: #FFFFFF;
  border: 1.5px solid rgba(197, 139, 80, 0.22);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 10px 14px;
  box-shadow: 0 3px 12px rgba(50, 24, 15, 0.03);
  transition: all 0.24s ease;
  flex-shrink: 0;
  box-sizing: border-box;
}

.geni-int-box-card:hover {
  transform: translateY(-3px);
  border-color: rgba(197, 139, 80, 0.55);
  box-shadow: 0 8px 22px rgba(50, 24, 15, 0.10);
}

.geni-int-box-img {
  max-height: 48px;
  max-width: 82px;
  width: auto;
  height: auto;
  object-fit: contain;
  transition: transform 0.22s ease;
}

.geni-int-box-card:hover .geni-int-box-img {
  transform: scale(1.06);
}

.geni-int-box-more {
  background: rgba(197, 139, 80, 0.05) !important;
  border-style: dashed !important;
  border-color: rgba(197, 139, 80, 0.45) !important;
}

.geni-int-box-more span {
  font-family: 'Cinzel', serif;
  font-weight: 700;
  color: #C58B50;
  font-size: 13.5px;
  letter-spacing: 0.5px;
}

@media (max-width: 991px) {
  .geni-integrations-board {
    padding: 24px 20px;
  }
  .geni-int-board-row {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
    padding: 20px 0;
  }
  .geni-int-board-header {
    width: auto;
  }
}

/* Hardware Grid (5 devices with Real Cutout Images) */
.geni-int-hardware-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 14px;
  margin-top: auto;
  padding-top: 6px;
}

.geni-hardware-item {
  background: #FFFFFF;
  border: 1.5px solid rgba(197, 139, 80, 0.22);
  border-radius: 18px;
  padding: 18px 10px 16px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 12px;
  box-shadow: 0 4px 14px rgba(50, 24, 15, 0.03);
  transition: all 0.24s ease;
}

.geni-hardware-item:hover {
  border-color: rgba(197, 139, 80, 0.55);
  transform: translateY(-4px);
  box-shadow: 0 10px 24px rgba(50, 24, 15, 0.10);
}

.geni-hardware-img-wrap {
  height: 72px;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.geni-hardware-real-img {
  max-height: 68px;
  max-width: 92%;
  object-fit: contain;
  filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.08));
  transition: transform 0.24s ease;
}

.geni-hardware-item:hover .geni-hardware-real-img {
  transform: scale(1.06);
}

.geni-hardware-label {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 12.5px;
  font-weight: 600;
  color: #3E2417;
  line-height: 1.25;
}

/* Hardware View More Button */
.btn-hw-view-more {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%);
  color: #27130D !important;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 13px;
  font-weight: 700;
  padding: 8px 18px;
  border-radius: 9999px;
  text-decoration: none;
  box-shadow: 0 3px 12px rgba(242, 197, 141, 0.32);
  transition: all 0.22s ease;
  white-space: nowrap;
}

.btn-hw-view-more:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%);
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(242, 197, 141, 0.48);
}

/* Bottom Explore CTA Button */
.geni-integrations-cta-wrap {
  text-align: center;
}

.btn-integration-explore {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #27130D;
  color: #FFF8F0 !important;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 14.5px;
  font-weight: 600;
  padding: 13px 30px;
  border-radius: 999px;
  border: 1px solid #C58B50;
  text-decoration: none;
  transition: all 0.24s ease;
  box-shadow: 0 4px 14px rgba(39, 19, 13, 0.18);
}

.btn-integration-explore:hover {
  background: #4A291B;
  color: var(--geni-champagne) !important;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(39, 19, 13, 0.28);
}

@media (max-width: 991px) {
  .geni-integrations-category-grid {
    grid-template-columns: 1fr;
    gap: 22px;
  }
}

@media (max-width: 600px) {
  .geni-int-hardware-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
  }
  .geni-int-hardware-grid .geni-hardware-item:last-child:nth-child(odd) {
    grid-column: 1 / -1;
    max-width: 200px;
    margin: 0 auto;
    width: 100%;
  }
  .geni-int-platforms-row {
    gap: 10px;
  }
  .geni-int-box-card {
    min-width: 86px;
    height: 78px;
    padding: 8px 10px;
  }
  .geni-int-box-img {
    max-height: 42px;
    max-width: 72px;
  }
}

/* ==========================================================================
   6. OUR CUSTOMERS SAY (Deep Coffee Brown Testimonials)
   ========================================================================== */
.geni-reviews-section {
  background: linear-gradient(135deg, #27130D 0%, #3A1E13 60%, #200E07 100%) !important;
  color: var(--geni-text-light);
  padding: 68px 0;
  position: relative;
}

.geni-reviews-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: 0.9fr 2fr;
  align-items: center;
  gap: 40px;
}

.geni-reviews-left {
  text-align: left;
}

.geni-reviews-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(23px, 2.5vw, 29px);
  font-weight: 400;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  color: var(--geni-text-light);
  line-height: 1.3;
  margin: 0 0 22px 0;
}

.geni-reviews-arrows {
  display: flex;
  align-items: center;
  gap: 10px;
}

.geni-arrow-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: rgba(74, 41, 27, 0.6);
  border: 1px solid rgba(197, 139, 80, 0.30);
  color: var(--geni-champagne);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
}

.geni-arrow-btn:hover {
  background: var(--geni-champagne);
  color: #32180F;
  border-color: var(--geni-champagne);
}

.geni-reviews-grid {
  display: flex;
  gap: 18px;
  overflow-x: auto;
  scroll-behavior: smooth;
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
  padding: 6px 2px 14px;
}

.geni-reviews-grid::-webkit-scrollbar {
  display: none;
}

.geni-testimonial-card {
  flex: 0 0 calc(50% - 9px);
  min-width: calc(50% - 9px);
  scroll-snap-align: start;
  background: rgba(74, 41, 27, 0.50);
  border: 1px solid rgba(197, 139, 80, 0.25);
  border-radius: 14px;
  padding: 22px 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 16px;
  transition: transform 0.2s ease, border-color 0.2s ease;
}

.geni-testimonial-card:hover {
  transform: translateY(-3px);
  border-color: var(--geni-champagne);
}

@media (max-width: 768px) {
  .geni-testimonial-card {
    flex: 0 0 100%;
    min-width: 100%;
  }
}

.geni-quote-mark {
  font-family: 'Georgia', serif;
  font-size: 32px;
  line-height: 1;
  color: var(--geni-champagne);
  opacity: 0.85;
}

.geni-testimonial-text {
  font-size: 13.5px;
  line-height: 1.58;
  color: var(--geni-text-sec-light);
  margin: 0;
  font-style: normal;
}

.geni-testimonial-author {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 14px;
  border-top: 1px solid rgba(197, 139, 80, 0.16);
}

.geni-author-info {
  display: flex;
  align-items: center;
  gap: 12px;
}

.geni-author-avatar {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: linear-gradient(135deg, rgba(197, 139, 80, 0.32) 0%, rgba(200, 16, 46, 0.42) 100%);
  border: 1.5px solid var(--geni-champagne);
  color: #FFF8F0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Cinzel', serif;
  font-size: 16px;
  font-weight: 700;
  text-transform: uppercase;
  flex-shrink: 0;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.22);
}

.geni-author-meta {
  display: flex;
  flex-direction: column;
  line-height: 1.25;
}

.geni-author-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--geni-text-light);
}

.geni-author-role {
  font-size: 11px;
  font-weight: 400;
  color: var(--geni-champagne);
  opacity: 0.9;
}

.geni-stars {
  color: #F59E0B;
  font-size: 12px;
  letter-spacing: 2px;
}

/* ==========================================================================
   7. FREQUENTLY ASKED QUESTIONS (Minimalist Luxury SaaS Editorial Layout)
   ========================================================================== */
.geni-faq-section {
  background: var(--geni-cream) !important;
  padding: 95px 0 105px;
  position: relative;
  border-bottom: 1px solid rgba(197, 139, 80, 0.16);
}

.geni-faq-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: 1fr 1.6fr;
  align-items: start;
  gap: 64px;
}

.geni-faq-left {
  text-align: left;
  position: sticky;
  top: 120px;
}

.geni-faq-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(32px, 3.6vw, 46px);
  font-weight: 500;
  letter-spacing: -0.01em;
  color: var(--geni-text-dark);
  line-height: 1.15;
  margin: 0 0 14px 0;
  text-transform: none;
}

.geni-faq-subtitle {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 15px;
  line-height: 1.6;
  color: var(--geni-text-muted);
  margin: 0 0 28px 0;
  max-width: 360px;
}

/* Left CTA Button matching unified design system */
.geni-faq-cta-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #F2C58D 0%, #E8BA80 100%) !important;
  color: #32180F !important;
  border: none !important;
  border-radius: 9999px !important;
  padding: 11.5px 24px !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  letter-spacing: 0.03em !important;
  text-decoration: none;
  transition: all 0.22s ease;
  box-shadow: 0 4px 16px rgba(242, 197, 141, 0.28) !important;
  cursor: pointer;
}

.geni-faq-cta-btn svg {
  width: 15px;
  height: 15px;
  stroke: #32180F;
  transition: transform 0.24s ease;
}

.geni-faq-cta-btn:hover {
  background: linear-gradient(135deg, #FFF8F0 0%, #F2C58D 100%) !important;
  color: #27130D !important;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(242, 197, 141, 0.42) !important;
}

.geni-faq-cta-btn:hover svg {
  transform: translate(2px, -2px);
}

/* Right Column: Clean single-column accordion list with horizontal line dividers */
.geni-faq-accordion-list {
  display: flex;
  flex-direction: column;
  border-top: 1px solid rgba(197, 139, 80, 0.24);
  width: 100%;
}

.geni-faq-item {
  background: transparent;
  border: none;
  border-bottom: 1px solid rgba(197, 139, 80, 0.24);
  border-radius: 0;
  overflow: hidden;
  transition: background-color 0.2s ease;
}

.geni-faq-trigger {
  width: 100%;
  background: transparent;
  border: none;
  padding: 22px 4px 20px 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  cursor: pointer;
  text-align: left;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 16.5px;
  font-weight: 700;
  color: var(--geni-text-dark);
  transition: color 0.2s ease;
}

.geni-faq-trigger:hover {
  color: #9C582B;
}

.geni-faq-icon {
  font-size: 22px;
  font-weight: 300;
  color: #A35C2E;
  line-height: 1;
  transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s ease;
  flex-shrink: 0;
  width: 24px;
  height: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.geni-faq-item.is-open .geni-faq-icon {
  transform: rotate(45deg);
  color: #27130D;
}

.geni-faq-content {
  display: none;
  padding: 0 40px 24px 0;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 15px;
  line-height: 1.65;
  font-weight: 400;
  color: var(--geni-text-muted);
}

.geni-faq-item.is-open .geni-faq-content {
  display: block;
}

@media (max-width: 991px) {
  .geni-faq-container {
    grid-template-columns: 1fr;
    gap: 40px;
  }
  .geni-faq-left {
    position: static;
  }
}

/* ==========================================================================
   8. FINAL CTA (Full-Width Section with cta.png Background & Centered Content)
   ========================================================================== */
.geni-final-cta-section {
  position: relative;
  background-color: #27130D !important;
  background-image: linear-gradient(180deg, rgba(39, 19, 13, 0.60) 0%, rgba(39, 19, 13, 0.72) 100%), url('{{ asset("assets/images/home/cta.webp") }}') !important;
  background-size: cover !important;
  background-position: center center !important;
  background-repeat: no-repeat !important;
  padding: 60px 0 !important;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.geni-final-cta-container {
  max-width: 860px;
  width: 100%;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.geni-final-cta-title {
  font-family: 'Cinzel', serif !important;
  font-size: clamp(26px, 3vw, 38px) !important;
  font-weight: 500 !important;
  letter-spacing: 0.03em !important;
  text-transform: uppercase !important;
  color: #FFF8F0 !important;
  line-height: 1.25 !important;
  margin: 0 0 10px 0 !important;
  text-align: center !important;
}

.geni-final-cta-title .gold-accent {
  color: #F2C58D !important;
  font-weight: 700 !important;
  text-transform: uppercase !important;
}

.geni-final-cta-desc {
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 15.5px !important;
  line-height: 1.55 !important;
  color: #EBD8C7 !important;
  margin: 0 auto 22px auto !important;
  max-width: 640px !important;
  text-align: center !important;
  font-weight: 400 !important;
}

.geni-final-cta-btn-wrap {
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  gap: 14px !important;
  flex-wrap: wrap !important;
  margin: 0 auto !important;
}

.geni-final-cta-btn-wrap .btn-primary-gold {
  display: inline-flex !important;
  align-items: center !important;
  gap: 10px !important;
  padding: 12px 30px !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14.5px !important;
  font-weight: 700 !important;
  border-radius: 999px !important;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
  transition: all 0.28s ease !important;
}

.geni-final-cta-btn-wrap .btn-primary-gold:hover {
  transform: translateY(-3px) scale(1.02) !important;
  box-shadow: 0 14px 32px rgba(0, 0, 0, 0.45) !important;
}

.geni-final-cta-btn-wrap .btn-secondary-outline-gold {
  display: inline-flex !important;
  align-items: center !important;
  gap: 8px !important;
  padding: 12px 28px !important;
  font-family: 'Glacial Indifference', sans-serif !important;
  font-size: 14.5px !important;
  font-weight: 600 !important;
  color: #FFF8F0 !important;
  background: transparent !important;
  border: 1.5px solid rgba(242, 197, 141, 0.75) !important;
  border-radius: 999px !important;
  text-decoration: none !important;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2) !important;
  transition: all 0.28s ease !important;
}

.geni-final-cta-btn-wrap .btn-secondary-outline-gold:hover {
  background: rgba(242, 197, 141, 0.15) !important;
  border-color: #F2C58D !important;
  color: #F2C58D !important;
  transform: translateY(-3px) scale(1.02) !important;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35) !important;
}

@media (max-width: 768px) {
  .geni-final-cta-section {
    padding: 50px 0 !important;
  }
  .geni-final-cta-desc {
    font-size: 14.5px !important;
    margin-bottom: 20px !important;
  }
}

/* ==========================================================================
   RESPONSIVE BREAKPOINTS (Desktop, Tablet, Mobile)
   ========================================================================== */
@media (max-width: 1199px) and (min-width: 992px) {
  .geni-hero { padding: 95px 0 55px !important; }
  .geni-hero-title { font-size: 40px; }
  .geni-bento-hero-grid { grid-template-columns: 1fr 1fr; gap: 16px; }
  .geni-bento-sub-grid { grid-template-columns: repeat(3, 1fr); gap: 14px; }
}

@media (max-width: 991px) and (min-width: 769px) {
  .geni-hero { padding: 90px 0 50px !important; }
  .geni-hero-container { grid-template-columns: 1fr; gap: 34px; text-align: left !important; }
  .geni-hero-left { align-items: flex-start !important; text-align: left !important; max-width: 620px; margin: 0 !important; }
  .geni-hero-desc { margin-left: 0 !important; margin-right: auto; text-align: left !important; }
  .geni-hero-ctas { justify-content: flex-start !important; }
  .geni-hero-features-wrap { margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .geni-hero-feat-sep { display: none; }
  .geni-trust-grid { grid-template-columns: repeat(4, 1fr); gap: 12px; }
  .geni-why-container { grid-template-columns: 1fr; gap: 36px; text-align: center; }
  .geni-why-content { align-items: center; text-align: center; }
  .geni-why-desc { margin-left: auto; margin-right: auto; }
  .geni-bento-hero-grid { grid-template-columns: 1fr; gap: 16px; }
  .geni-bento-sub-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
  .geni-integrations-desc { margin: 0 auto; }
  .geni-reviews-container { grid-template-columns: 1fr; text-align: center; }
  .geni-reviews-left { text-align: center; }
  .geni-reviews-arrows { justify-content: center; margin-bottom: 20px; }
  .geni-faq-container { grid-template-columns: 1fr; }
  .geni-faq-left { text-align: center; }
  .geni-faq-subtitle { margin: 0 auto; }
  .geni-final-cta-btn-wrap { justify-content: center; }
}

@media (max-width: 768px) {
  .geni-hero { padding: 80px 0 45px !important; min-height: auto; }
  .geni-hero-container { display: flex; flex-direction: column; gap: 24px; padding: 0 16px; text-align: left !important; }
  .geni-hero-left { width: 100%; max-width: 100%; align-items: flex-start !important; text-align: left !important; margin: 0 !important; }
  .geni-hero-eyebrow { justify-content: flex-start !important; text-align: left !important; }
  .geni-hero-title { font-size: clamp(23px, 6vw, 28px); line-height: 1.22; margin-bottom: 14px; text-align: left !important; }
  .geni-hero-desc { font-size: 14px; margin-bottom: 20px; text-align: left !important; margin-left: 0 !important; margin-right: 0 !important; }
  .geni-hero-ctas { display: flex !important; flex-direction: row !important; width: 100% !important; gap: 8px !important; margin-bottom: 20px !important; justify-content: flex-start !important; }
  .btn-primary-gold, .btn-ghost-gold { flex: 1 1 0 !important; width: auto !important; min-width: 0 !important; justify-content: center !important; padding: 11px 6px !important; font-size: 12px !important; white-space: nowrap !important; text-align: center !important; letter-spacing: 0 !important; }
  .geni-hero-right { display: none !important; }
  .geni-hero-features-wrap { order: 3; display: grid !important; grid-template-columns: repeat(2, 1fr) !important; gap: 10px 8px !important; width: 100% !important; max-width: 100%; padding-top: 14px; }
  .geni-hero-feat-sep { display: none !important; }
  .geni-hero-feature { display: flex !important; align-items: center !important; gap: 6px !important; min-width: 0 !important; }
  .geni-hero-feature .feat-name { font-size: 11.5px !important; line-height: 1.25 !important; white-space: normal !important; }

  .geni-trust-strip { padding: 44px 0 48px; }
  .geni-trust-header { margin-bottom: 24px; }
  .geni-trust-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .geni-trust-cat { padding: 14px 8px 12px; }
  .geni-trust-cat .cat-icon { width: 38px; height: 38px; font-size: 18px; }
  .geni-trust-cat .cat-label { font-size: 11.5px; }
  .geni-trust-cta-wrap { margin-top: 24px; }
  .btn-trust-solutions { width: 100%; justify-content: center; }

  .geni-why-section { padding: 50px 0; background-image: none !important; }
  .geni-why-spacer { display: none !important; }
  .geni-why-container { grid-template-columns: 1fr; gap: 30px; padding: 0 16px; }
  .geni-why-title { font-size: 24px; }
  .geni-why-highlight-wrap { white-space: normal; }

  .geni-features-section { padding: 50px 0; }
  .geni-features-container { padding: 0 16px; }
  .geni-features-header { margin-bottom: 28px; }
  .geni-features-title { font-size: 24px; }
  .geni-bento-hero-grid { grid-template-columns: 1fr !important; gap: 16px !important; margin-bottom: 16px !important; }
  .geni-bento-sub-grid { grid-template-columns: 1fr !important; gap: 14px !important; }
  .geni-bento-card { padding: 22px 16px !important; border-radius: 16px !important; }
  .geni-bento-mini-card { padding: 20px 16px !important; border-radius: 14px !important; }
  .floating-dish-card { display: none !important; }
  .kds-screen-frame { transform: none !important; }
  .geni-features-cta-wrap { margin-top: 28px; }
  .btn-features-explore { width: 100%; justify-content: center; }

  .geni-integrations-section { padding: 45px 0 !important; }
  .geni-integrations-container { padding: 0 10px !important; }
  .geni-integrations-board { padding: 20px 10px !important; border-radius: 16px !important; }
  .geni-int-board-row { padding: 14px 0 !important; gap: 12px !important; }
  .geni-int-board-header { width: 100% !important; margin-bottom: 4px !important; }
  .geni-int-board-tag { font-size: 13.5px !important; padding: 7px 14px !important; }
  /* Food Delivery: 3 columns x 2 rows (6 tiles, edge-to-edge, zero gap) */
  .geni-int-board-row:nth-child(1) .geni-int-platforms-row {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 6px !important;
    width: 100% !important;
  }
  /* Payments: 4 columns x 2 rows (8 tiles, edge-to-edge, zero gap) */
  .geni-int-board-row:nth-child(3) .geni-int-platforms-row {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 5px !important;
    width: 100% !important;
  }
  /* Communication: 2 columns x 1 row (2 tiles, edge-to-edge, zero gap) */
  .geni-int-board-row:nth-child(5) .geni-int-platforms-row {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 6px !important;
    width: 100% !important;
  }
  .geni-int-box-card {
    min-width: 0 !important;
    width: 100% !important;
    height: 68px !important;
    padding: 6px 4px !important;
    border-radius: 12px !important;
  }
  .geni-int-box-img {
    max-height: 36px !important;
    max-width: 90% !important;
  }

  .geni-reviews-section { padding: 55px 0; }
  .geni-reviews-container { grid-template-columns: 1fr; gap: 28px; padding: 0 16px; }
  .geni-reviews-grid { grid-template-columns: 1fr; gap: 14px; }
  .geni-reviews-left { text-align: center; }
  .geni-reviews-arrows { justify-content: center; margin-bottom: 16px; }

  .geni-faq-section { padding: 50px 0; }
  .geni-faq-container { grid-template-columns: 1fr; gap: 28px; padding: 0 16px; }
  .geni-faq-left { position: static !important; text-align: center; }
  .geni-faq-subtitle { margin: 0 auto 20px auto; }
  .geni-faq-cta-btn { margin: 0 auto; }
  .geni-faq-accordion-grid { grid-template-columns: 1fr; gap: 10px; }

  .geni-final-cta-section { padding: 50px 0 !important; }
  .geni-final-cta-container { padding: 0 16px !important; }
  .geni-final-cta-title { font-size: 24px !important; }
  .geni-final-cta-desc { font-size: 13.5px !important; margin: 0 auto 18px auto !important; }
  .geni-final-cta-btn-wrap {
    flex-direction: column !important;
    width: 100% !important;
    gap: 10px !important;
  }
  .geni-final-cta-btn-wrap a {
    width: 100% !important;
    justify-content: center !important;
    text-align: center !important;
    box-sizing: border-box !important;
  }
}

@media (max-width: 480px) {
  .geni-hero { padding: 75px 0 35px !important; }
  .geni-hero-title { font-size: clamp(21px, 5.8vw, 24px) !important; line-height: 1.25 !important; }
  .geni-hero-ctas { display: flex !important; flex-direction: row !important; gap: 6px !important; }
  .btn-primary-gold, .btn-ghost-gold {
    padding: 10px 4px !important;
    font-size: 11px !important;
  }
  .btn-primary-gold span:last-child,
  .btn-ghost-gold span:last-child {
    display: none !important;
  }
  .geni-hero-features-wrap { grid-template-columns: repeat(2, 1fr) !important; gap: 8px 6px !important; }
  .geni-hero-feature .feat-name { font-size: 10.5px !important; }
  .geni-trust-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 10px !important; }
  .geni-trust-cat { padding: 14px 6px 12px !important; }
  .geni-trust-cat .cat-icon { width: 38px !important; height: 38px !important; font-size: 18px !important; }
  .geni-trust-cat .cat-label { font-size: 11.5px !important; line-height: 1.3 !important; }
  .geni-int-box-card { height: 62px !important; }
  .geni-int-box-img { max-height: 30px !important; }
  .geni-how-section { padding: 44px 0 48px !important; }
  .geni-how-container { padding: 0 14px !important; }
  .geni-how-title { font-size: 23px !important; }
  .geni-social-section { padding: 44px 0 48px !important; }
  .geni-social-container { padding: 0 14px !important; }
  .geni-social-title { font-size: 23px !important; }
}
/* ==========================================================================
   5B. HOW IT WORKS (3-Step Section matching Integrations Cream Theme)
   ========================================================================== */
.geni-how-section {
  background: var(--geni-cream) !important;
  padding: 85px 0 95px;
  position: relative;
  overflow: hidden;
  border-bottom: 1px solid rgba(197, 139, 80, 0.16);
}

.geni-how-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
}

.geni-how-header {
  max-width: 700px;
  margin: 0 auto 52px;
  text-align: center;
}

.geni-how-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: 'Cinzel', serif;
  font-size: 12px;
  font-weight: 500;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #603A28;
  margin-bottom: 12px;
}

.geni-how-eyebrow .dash {
  width: 24px;
  height: 2px;
  background: #C58B50;
  display: inline-block;
  border-radius: 1px;
}

.geni-how-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(26px, 2.8vw, 36px);
  font-weight: 600;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  color: #27130D;
  margin: 0 0 14px 0;
  line-height: 1.3;
}

.geni-how-title .title-accent {
  color: #A35C2E;
}

.geni-how-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 16px;
  line-height: 1.65;
  color: #6B5549;
  margin: 0 auto;
  max-width: 640px;
}

/* 3-Card Process Grid with Directional Arrows */
.geni-how-grid {
  display: grid;
  grid-template-columns: 1fr 36px 1fr 36px 1fr;
  align-items: center;
  gap: 14px;
}

.geni-how-card-wrap {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* Luxury Step Pill Badge (matching site dark chocolate & gold button theme) */
.geni-how-step-badge {
  position: absolute;
  top: -14px;
  z-index: 3;
  background: linear-gradient(135deg, #27130D 0%, #3D1F14 100%);
  color: #FFF8F0;
  border: 1px solid rgba(197, 139, 80, 0.45);
  font-family: 'Cinzel', serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  padding: 5px 18px;
  border-radius: 999px;
  box-shadow: 0 4px 12px rgba(39, 19, 13, 0.25);
}

.geni-how-card {
  width: 100%;
  background: #FFFFFF;
  border: 1px solid rgba(197, 139, 80, 0.22);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 10px 26px rgba(60, 40, 20, 0.05);
  transition: all 0.26s ease;
  display: flex;
  flex-direction: column;
}

.geni-how-card:hover {
  transform: translateY(-4px);
  border-color: #C58B50;
  box-shadow: 0 16px 36px rgba(50, 24, 15, 0.10);
}

/* Top Image Container: Square aspect-ratio ensures 1:1 image is never cut */
.geni-how-img-box {
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #FFFFFF;
  overflow: hidden;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}

.geni-how-step-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.3s ease;
}

.geni-how-card:hover .geni-how-step-img {
  transform: scale(1.03);
}

/* Bottom Content Area */
.geni-how-content {
  padding: 22px 20px 24px;
  background: #FFFFFF;
  text-align: left;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.geni-how-step-header {
  display: flex;
  align-items: center;
  gap: 12px;
}

.geni-how-step-icon {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: #FAF1E6;
  border: 1px solid #E5D2C0;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  color: #A35C2E;
  box-shadow: 0 2px 6px rgba(50, 24, 15, 0.04);
}

.geni-how-step-icon i {
  font-size: 19px;
  color: #A35C2E;
  display: flex;
  align-items: center;
  justify-content: center;
}

.geni-how-step-title {
  font-family: 'Cinzel', serif;
  font-size: 17px;
  font-weight: 700 !important;
  -webkit-text-stroke: 0.35px #27130D;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: #27130D;
  margin: 0;
  line-height: 1.25;
}

.geni-how-step-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 14.5px;
  line-height: 1.55;
  color: #6B5549;
  margin: 0;
  padding-left: 52px;
}

/* Directional Arrow between Cards */
.geni-how-arrow {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #FAF1E6;
  border: 1px solid rgba(197, 139, 80, 0.35);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #4A291B;
  margin: 0 auto;
  box-shadow: 0 2px 8px rgba(50, 24, 15, 0.06);
  transition: all 0.22s ease;
}

.geni-how-arrow:hover {
  background: #27130D;
  color: #FFF8F0;
  border-color: #C58B50;
}

.geni-how-arrow svg {
  width: 18px;
  height: 18px;
  stroke: currentColor;
}

@media (max-width: 991px) {
  .geni-how-grid {
    grid-template-columns: 1fr;
    gap: 32px;
    max-width: 440px;
    margin: 0 auto;
  }
  .geni-how-arrow {
    transform: rotate(90deg);
  }
}

@media (max-width: 540px) {
  .geni-how-step-desc {
    padding-left: 0;
    margin-top: 4px;
  }
}

/* ==========================================================================
   6B. SOCIAL MEDIA SHOWCASE (Warm Cream & Champagne-Gold Instagram Gallery)
   ========================================================================== */
.geni-social-section {
  background: var(--geni-cream) !important;
  position: relative;
  padding: 85px 0 95px;
  overflow: hidden;
  border-bottom: 1px solid rgba(197, 139, 80, 0.16);
}

.geni-social-curve {
  position: absolute;
  pointer-events: none;
  z-index: 1;
  opacity: 0.7;
}

.geni-social-curve-tl {
  top: 0;
  left: 0;
  width: 240px;
  height: 200px;
  background: radial-gradient(ellipse at top left, rgba(242, 197, 141, 0.45) 0%, rgba(197, 139, 80, 0.14) 50%, transparent 75%);
}

.geni-social-curve-br {
  bottom: 0;
  right: 0;
  width: 260px;
  height: 210px;
  background: radial-gradient(ellipse at bottom right, rgba(242, 197, 141, 0.45) 0%, rgba(197, 139, 80, 0.14) 50%, transparent 75%);
}

.geni-social-container {
  max-width: 1220px;
  margin: 0 auto;
  padding: 0 24px;
  position: relative;
  z-index: 2;
}

.geni-social-header {
  max-width: 720px;
  margin: 0 auto 38px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.geni-social-eyebrow-wrap {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.geni-social-eyebrow-wrap .dash {
  width: 28px;
  height: 1.5px;
  background: #C58B50;
  display: inline-block;
  border-radius: 1px;
}

.geni-social-eyebrow-pill {
  background: #FBE6CE;
  border: 1px solid rgba(197, 139, 80, 0.38);
  border-radius: 999px;
  padding: 5px 18px;
  font-family: 'Cinzel', serif;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #4A291B;
  box-shadow: 0 2px 6px rgba(74, 41, 27, 0.04);
}

.geni-social-title {
  font-family: 'Cinzel', serif;
  font-size: clamp(28px, 3.2vw, 40px);
  font-weight: 600;
  letter-spacing: -0.01em;
  color: #27130D;
  margin: 0 0 12px 0;
  line-height: 1.25;
}

.geni-social-title .title-accent {
  color: #C58B50;
}

.geni-social-desc {
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 15.5px;
  line-height: 1.6;
  color: #603A28;
  margin: 0 auto 22px;
  max-width: 600px;
}

.geni-social-btn-wrap {
  display: flex;
  justify-content: center;
}

.geni-social-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: transparent;
  color: #32180F;
  border: 1.5px solid #C58B50;
  border-radius: 999px;
  padding: 10px 24px;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 14.5px;
  font-weight: 600;
  letter-spacing: 0.02em;
  text-decoration: none;
  transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 2px 8px rgba(74, 41, 27, 0.04);
}

.geni-social-btn i {
  font-size: 18px;
  color: #C58B50;
  transition: transform 0.28s ease, color 0.28s ease;
}

.geni-social-btn:hover {
  background: #27130D;
  color: #FFF8F0;
  border-color: #27130D;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(39, 19, 13, 0.16);
}

.geni-social-btn:hover i {
  color: #F2C58D;
  transform: scale(1.1);
}

/* 5-Card Portrait Reels Video Gallery Grid */
.geni-social-gallery {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 16px;
  width: 100%;
  max-width: 1220px;
  margin: 40px auto 0;
}

.geni-social-card {
  position: relative;
  border-radius: 20px;
  overflow: hidden;
  background: #1B0D08;
  border: 1px solid rgba(197, 139, 80, 0.28);
  box-shadow: 0 12px 30px rgba(50, 24, 15, 0.12);
  transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.32s ease, box-shadow 0.32s ease;
  display: flex;
  text-decoration: none;
  cursor: pointer;
}

.geni-social-card:hover {
  transform: translateY(-6px);
  border-color: #C58B50;
  box-shadow: 0 20px 42px rgba(39, 19, 13, 0.22);
}

.geni-social-img-wrap {
  width: 100%;
  aspect-ratio: 9 / 16;
  overflow: hidden;
  position: relative;
  background: #1B0D08;
}

.geni-social-video {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  z-index: 1;
  background: #1B0D08;
}

.geni-social-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
}

.geni-social-img.is-animated-portrait {
  animation: geniPortraitKenBurns 14s ease-in-out infinite alternate;
  will-change: transform;
}

@keyframes geniPortraitKenBurns {
  0% {
    transform: scale(1) translate3d(0, 0, 0);
  }
  100% {
    transform: scale(1.08) translate3d(0, -1.5%, 0);
  }
}

.geni-social-card:hover .geni-social-img:not(.is-animated-portrait) {
  transform: scale(1.04);
}

/* Top Reel Badges & Sound Toggle */
.geni-reel-top-bar {
  position: absolute;
  top: 12px;
  left: 12px;
  right: 12px;
  z-index: 4;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  pointer-events: none;
}

.geni-reel-badge {
  background: rgba(24, 11, 6, 0.65);
  backdrop-filter: blur(6px);
  color: #F2C58D;
  border: 1px solid rgba(242, 197, 141, 0.32);
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-left: auto;
}

.geni-reel-sound-btn {
  pointer-events: auto;
  background: rgba(24, 11, 6, 0.68);
  backdrop-filter: blur(6px);
  color: #FFF8F0;
  border: 1px solid rgba(242, 197, 141, 0.35);
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding: 0;
  font-size: 14px;
  transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.geni-reel-sound-btn:hover {
  background: rgba(197, 139, 80, 0.92);
  color: #27130D;
  transform: scale(1.08);
}

/* Bottom Gradient Scrim & Caption Bar */
.geni-reel-bottom-bar {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 3;
  padding: 44px 14px 14px;
  background: linear-gradient(to top, rgba(18, 8, 4, 0.9) 0%, rgba(18, 8, 4, 0.45) 55%, transparent 100%);
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 8px;
  pointer-events: none;
}

.geni-reel-caption {
  color: #FFF8F0;
  font-family: 'Glacial Indifference', sans-serif;
  font-size: 12.5px;
  font-weight: 600;
  line-height: 1.35;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-shadow: 0 1px 4px rgba(0, 0, 0, 0.65);
}

.geni-reel-ig-chip {
  flex-shrink: 0;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: rgba(255, 248, 240, 0.14);
  border: 1px solid rgba(242, 197, 141, 0.35);
  color: #F2C58D;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
}

.geni-social-card:hover .geni-reel-ig-chip {
  background: #F2C58D;
  color: #27130D;
  transform: scale(1.08);
}

/* Subtle Hover Play Icon for static fallback cards only */
.geni-social-overlay {
  position: absolute;
  inset: 0;
  background: rgba(39, 19, 13, 0.24);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.28s ease;
  z-index: 2;
}

.geni-social-overlay i {
  font-size: 36px;
  color: #FFF8F0;
  transform: scale(0.82);
  transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
  filter: drop-shadow(0 2px 10px rgba(0, 0, 0, 0.55));
}

.geni-social-card:hover .geni-social-overlay {
  opacity: 1;
}

.geni-social-card:hover .geni-social-overlay i {
  transform: scale(1);
}

@media (max-width: 991px) {
  .geni-social-gallery {
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
  }
}

@media (max-width: 640px) {
  .geni-social-gallery {
    display: flex;
    overflow-x: auto;
    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    padding-bottom: 12px;
  }
  .geni-social-gallery::-webkit-scrollbar {
    display: none;
  }
  .geni-social-card {
    flex: 0 0 215px;
    min-width: 215px;
    scroll-snap-align: start;
  }
}

</style>

<!-- ==========================================================================
     0A. REAL-TIME DINING EXPERIENCE SECTION (First Section on Homepage)
     ========================================================================== -->
@include('frontend.partials.dining-experience-section')

<!-- ==========================================================================
     0. RESTAURANT SCROLL EXPERIENCE OVERLAY & DINING JOURNEY RAIL
     ========================================================================== -->
<div id="geni-dining-progress-wrap" aria-hidden="true">
  <div id="geni-dining-progress-bar"></div>
</div>

<nav id="geni-journey-rail" aria-label="Dining journey navigation"></nav>

<!-- ==========================================================================
     1. HERO SECTION (Dark Chocolate & Ambient Restaurant Scene)
     ========================================================================== -->
<header class="hero geni-hero" id="hero">
  <div class="geni-hero-ambient-glow" aria-hidden="true"></div>

  <div class="geni-hero-container">
    <!-- Left Column: Content Area -->
    <div class="geni-hero-left">
      <!-- Eyebrow text -->
      <div class="geni-hero-eyebrow">
        <span class="geni-eyebrow-line" aria-hidden="true"></span>
        <span class="geni-eyebrow-text">THE ART OF DIGITAL DINING</span>
      </div>

      <!-- Main Headline: 42-44px desktop with 600 weight -->
      <h1 class="geni-hero-title">
        Great Food Deserves a Better <span class="gold-highlight">Digital Experience.</span>
      </h1>

      <!-- Description: 14.5px with 400 weight -->
      <p class="geni-hero-desc">
        Smart POS billing and digital QR menu software designed for restaurants, hotels, canteens, cafes, and food courts. Showcase signature dishes, speed up counter ordering, and give guests an unforgettable food dining experience.
      </p>

      <!-- CTA Buttons: 13.5px with 600 weight -->
      <div class="geni-hero-ctas">
        <a href="{{ route('restaurant_signup') }}" target="_blank" rel="noopener noreferrer" class="btn-primary-gold">
          <span>Start Your Free Trial</span>
          <span style="font-size: 15px;">&rarr;</span>
        </a>
        <a href="{{ route('enquiry') }}" class="btn-ghost-gold">
          <span>Book a Personalised Demo</span>
          <span style="font-size: 15px;">&rarr;</span>
        </a>
      </div>

      <!-- Four Compact Feature Highlights: 11.5px with 500 weight -->
      <div class="geni-hero-features-wrap">
        <!-- 1. Interactive Digital Menus -->
        <div class="geni-hero-feature">
          <div class="feat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 2v8a3 3 0 0 1-3 3h-1a3 3 0 0 1-3-3V2"></path>
              <path d="M15 13v9"></path>
              <path d="M5 2c0 3.5 2 6 5 6v14"></path>
            </svg>
          </div>
          <span class="feat-name">Interactive Digital Menus</span>
        </div>

        <div class="geni-hero-feat-sep" aria-hidden="true"></div>

        <!-- 2. Instant Menu Updates -->
        <div class="geni-hero-feature">
          <div class="feat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
          </div>
          <span class="feat-name">Instant Menu Updates</span>
        </div>

        <div class="geni-hero-feat-sep" aria-hidden="true"></div>

        <!-- 3. QR Code Access -->
        <div class="geni-hero-feature">
          <div class="feat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7"></rect>
              <rect x="14" y="3" width="7" height="7"></rect>
              <rect x="14" y="14" width="7" height="7"></rect>
              <rect x="3" y="14" width="7" height="7"></rect>
              <line x1="7" y1="7" x2="7.01" y2="7"></line>
              <line x1="17" y1="7" x2="17.01" y2="7"></line>
              <line x1="7" y1="17" x2="7.01" y2="17"></line>
              <line x1="17" y1="17" x2="17.01" y2="17"></line>
            </svg>
          </div>
          <span class="feat-name">QR Code Access</span>
        </div>

        <div class="geni-hero-feat-sep" aria-hidden="true"></div>

        <!-- 4. Real-Time Menu Insights -->
        <div class="geni-hero-feature">
          <div class="feat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="20" x2="18" y2="10"></line>
              <line x1="12" y1="20" x2="12" y2="4"></line>
              <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
          </div>
          <span class="feat-name">Real-Time Menu Insights</span>
        </div>
      </div>
    </div>

    <!-- Right Column: Product Showcase -->
    <div class="geni-hero-right">
      <div class="geni-hero-showcase-box">
        <img src="{{ asset('assets/images/home/hero1.webp') }}"
             alt="Geni Menu Digital Restaurant Tablet and QR Stand on Wooden Table"
             class="geni-hero-showcase-img"
             loading="eager"
             fetchpriority="high"
             decoding="async" width="1400" height="788">
      </div>
    </div>
  </div>
</header>

<!-- ==========================================================================
     2. TRUSTED BY HOSPITALITY BUSINESSES (Light Cream Section)
     ========================================================================== -->
<section class="geni-trust-strip" id="trusted-by">
  <div class="geni-trust-container">
    <div class="geni-trust-header">
      <h2 class="geni-trust-heading">
        Trusted by Hospitality Businesses Worldwide
      </h2>
      <p class="geni-trust-desc">
        A flexible digital menu platform designed to bring every food experience together. Showcase your offerings, simplify menu access and create a seamless experience for every guest.
      </p>
    </div>

    <div class="geni-trust-grid">
      <!-- 1. Restaurants -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-shop"></i>
        </div>
        <span class="cat-label">Restaurants</span>
      </div>

      <!-- 2. Cafés & Coffee Shops -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-cup-hot"></i>
        </div>
        <span class="cat-label">Cafés & Coffee Shops</span>
      </div>

      <!-- 3. Quick Service Restaurants -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-lightning-charge"></i>
        </div>
        <span class="cat-label">Quick Service Restaurants</span>
      </div>

      <!-- 4. Hotels & Resorts -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-buildings"></i>
        </div>
        <span class="cat-label">Hotels & Resorts</span>
      </div>

      <!-- 5. Food Courts -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-shop-window"></i>
        </div>
        <span class="cat-label">Food Courts</span>
      </div>

      <!-- 6. Cloud Kitchens -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-cloud-check"></i>
        </div>
        <span class="cat-label">Cloud Kitchens</span>
      </div>

      <!-- 7. Bakeries & Dessert Shops -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-basket2"></i>
        </div>
        <span class="cat-label">Bakeries & Dessert Shops</span>
      </div>

      <!-- 8. Juice & Beverage Bars -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-cup-straw"></i>
        </div>
        <span class="cat-label">Juice & Beverage Bars</span>
      </div>

      <!-- 9. Pizzerias -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-pie-chart"></i>
        </div>
        <span class="cat-label">Pizzerias</span>
      </div>

      <!-- 10. Catering Services -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-people"></i>
        </div>
        <span class="cat-label">Catering Services</span>
      </div>

      <!-- 11. Food Trucks -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-truck"></i>
        </div>
        <span class="cat-label">Food Trucks</span>
      </div>

      <!-- 12. Canteens & Institutional Dining -->
      <div class="geni-trust-cat">
        <div class="cat-icon" aria-hidden="true">
          <i class="bi bi-mortarboard"></i>
        </div>
        <span class="cat-label">Canteens & Institutional Dining</span>
      </div>
    </div>

    <!-- Explore Solutions CTA Button -->
    <div class="geni-trust-cta-wrap">
      <a href="{{ route('solutions') }}" class="btn-trust-solutions">
        <span>Explore Solutions</span>
        <span class="btn-arrow">&rarr;</span>
      </a>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var grid = document.querySelector('.geni-reviews-grid');
  var prevBtn = document.querySelector('.geni-arrow-btn[aria-label="Previous review"]');
  var nextBtn = document.querySelector('.geni-arrow-btn[aria-label="Next review"]');
  if (grid && prevBtn && nextBtn) {
    prevBtn.addEventListener('click', function () {
      grid.scrollBy({ left: -(grid.offsetWidth * 0.85), behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', function () {
      grid.scrollBy({ left: (grid.offsetWidth * 0.85), behavior: 'smooth' });
    });
  }
});
</script>

<!-- ==========================================================================
     3. WHY GENI MENU (Background Image: genimenu.png with Content on Left)
     ========================================================================== -->
<section class="geni-why-section" id="why-geni">
  <div class="geni-why-container">
    <!-- Left Column: Editorial Content over Cream Background Area -->
    <div class="geni-why-content">
      <div class="geni-section-eyebrow">
        <span class="dash"></span>
        <span>WHY GENI MENU</span>
      </div>

      <h2 class="geni-why-title">
        A SMARTER DIGITAL MENU FOR <br>
        <span class="geni-why-highlight-wrap">
          <span class="geni-why-italic">MODERN RESTAURANTS.</span>
          <svg class="geni-why-swoosh" viewBox="0 0 320 20" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M 4,14 Q 160,2 316,12" stroke="#C58B50" stroke-width="3.5" stroke-linecap="round" fill="none"/>
          </svg>
        </span>
      </h2>

      <p class="geni-why-desc">
        Give your guests the freedom to explore your menu, discover new favourites and make confident dining choices through a simple, engaging digital experience.
      </p>

      <!-- 4 Compact Feature Highlights in a Horizontal Row -->
      <div class="geni-why-features-row">
        <!-- 1. Explore Every Dish with Ease -->
        <div class="geni-why-feat-col">
          <div class="geni-why-feat-icon-box">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A35C2E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 18h18"></path>
              <path d="M4 18a8 8 0 0 1 16 0"></path>
              <circle cx="12" cy="7" r="1.5"></circle>
            </svg>
          </div>
          <span class="geni-why-feat-label">Explore Every Dish with Ease</span>
        </div>

        <!-- 2. View Food Images Before Ordering -->
        <div class="geni-why-feat-col">
          <div class="geni-why-feat-icon-box">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A35C2E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="3.5"></rect>
              <circle cx="8.5" cy="8.5" r="1.5"></circle>
              <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
          </div>
          <span class="geni-why-feat-label">View Food Images Before Ordering</span>
        </div>

        <!-- 3. Find Favourite Dishes Faster -->
        <div class="geni-why-feat-col">
          <div class="geni-why-feat-icon-box">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A35C2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="7"></circle>
              <line x1="21" y1="21" x2="16.5" y2="16.5"></line>
            </svg>
          </div>
          <span class="geni-why-feat-label">Find Favourite Dishes Faster</span>
        </div>

        <!-- 4. Access Menus Anytime with a QR Scan -->
        <div class="geni-why-feat-col">
          <div class="geni-why-feat-icon-box">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#A35C2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7" rx="2.5"></rect>
              <rect x="14" y="3" width="7" height="7" rx="2.5"></rect>
              <rect x="14" y="14" width="7" height="7" rx="2.5"></rect>
              <rect x="3" y="14" width="7" height="7" rx="2.5"></rect>
            </svg>
          </div>
          <span class="geni-why-feat-label">Access Menus Anytime with a QR Scan</span>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="geni-why-cta-wrap">
        <a href="{{ route('about.us') }}" class="btn-why-view-menu" title="Learn more about Geni Menu">
          <span>View Geni Menu</span>
          <span class="arrow">&rarr;</span>
        </a>
        <a href="{{ route('enquiry') }}" class="btn-why-demo-outline" title="Book a Demo">
          <i class="bi bi-calendar3" style="font-size: 14px;"></i>
          <span>Book a Demo</span>
          <span class="arrow">&rarr;</span>
        </a>
      </div>
    </div>

    <!-- Right Column Placeholder (visual devices are directly in the background) -->
    <div class="geni-why-spacer" aria-hidden="true"></div>
  </div>
</section>

<!-- ==========================================================================
     3B. 7-STEP CUSTOMER DINING JOURNEY (Pinned Scroll Storytelling Experience)
     ========================================================================== -->
<section class="geni-journey-section" id="customer-journey" style="display: none !important;" aria-hidden="true">
  <div class="geni-journey-shell">
    <!-- Top Header & Interactive 7-Stage Progress Bar -->
    <div class="geni-journey-top">
      <div class="geni-journey-heading-row">
        <div class="geni-section-eyebrow" style="margin-bottom: 6px;">
          <span class="dash"></span>
          <span style="color: var(--geni-champagne);">CUSTOMER DINING JOURNEY</span>
        </div>
        <h2 class="geni-journey-main-title">
          From Entry to Checkout — <span class="gold-accent">Experience Every Moment</span>
        </h2>
      </div>

      <div class="geni-journey-steps-nav" role="tablist" aria-label="Customer Dining Journey Steps">
        <button type="button" class="geni-jnav-btn is-active" data-step="0"><span>01</span><em>Enter</em></button>
        <button type="button" class="geni-jnav-btn" data-step="1"><span>02</span><em>Scan QR</em></button>
        <button type="button" class="geni-jnav-btn" data-step="2"><span>03</span><em>Menu</em></button>
        <button type="button" class="geni-jnav-btn" data-step="3"><span>04</span><em>Order</em></button>
        <button type="button" class="geni-jnav-btn" data-step="4"><span>05</span><em>Kitchen</em></button>
        <button type="button" class="geni-jnav-btn" data-step="5"><span>06</span><em>Served</em></button>
        <button type="button" class="geni-jnav-btn" data-step="6"><span>07</span><em>Pay</em></button>
      </div>

      <div class="geni-journey-track">
        <div class="geni-journey-track-fill" id="geni-journey-track-fill"></div>
      </div>
    </div>

    <!-- Main Pinned Split Stage -->
    <div class="geni-journey-stage-grid">
      <!-- Left: 7-Step Story Panels -->
      <div class="geni-journey-narrative">
        <article class="geni-journey-step is-active" data-journey-step="0">
          <div class="geni-jstep-counter">STEP 01 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Walk Into the Restaurant</h3>
          <p class="geni-jstep-desc">
            Guests step into a warm, modern dining atmosphere and take their seat at a thoughtfully set table — welcomed instantly without waiting for paper menus.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-door-open"></i> Table Seated</span>
            <span class="geni-jstep-pill"><i class="bi bi-sparkles"></i> Zero Wait Time</span>
          </div>
        </article>

        <article class="geni-journey-step" data-journey-step="1">
          <div class="geni-jstep-counter">STEP 02 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Scan Table QR Code</h3>
          <p class="geni-jstep-desc">
            A quick smartphone scan of the branded Geni Menu table stand launches the restaurant&rsquo;s digital menu right in the browser — no app download needed.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-qr-code-scan"></i> Instant QR Launch</span>
            <span class="geni-jstep-pill"><i class="bi bi-phone"></i> App-Free Access</span>
          </div>
        </article>

        <article class="geni-journey-step" data-journey-step="2">
          <div class="geni-jstep-counter">STEP 03 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Explore Digital Menu</h3>
          <p class="geni-jstep-desc">
            Guests browse curated categories with mouth-watering food photography, chef specials, transparent prices, dietary tags, and real-time offers.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-images"></i> Visual Dish Cards</span>
            <span class="geni-jstep-pill"><i class="bi bi-tag"></i> Live Combo Offers</span>
          </div>
        </article>

        <article class="geni-journey-step" data-journey-step="3">
          <div class="geni-jstep-counter">STEP 04 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Select &amp; Place Order</h3>
          <p class="geni-jstep-desc">
            Customize spice levels or add-ons, adjust quantities effortlessly in the interactive cart, and confirm the table order in a single tap.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-sliders"></i> Custom Add-Ons</span>
            <span class="geni-jstep-pill"><i class="bi bi-bag-check"></i> 1-Tap Cart Confirm</span>
          </div>
        </article>

        <article class="geni-journey-step" data-journey-step="4">
          <div class="geni-jstep-counter">STEP 05 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Kitchen Receives Order</h3>
          <p class="geni-jstep-desc">
            The order routes directly to the Kitchen Display System (KDS) &amp; KOT printer with table number and modifiers — chefs start prepping immediately.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-display"></i> Live KDS Sync</span>
            <span class="geni-jstep-pill"><i class="bi bi-fire"></i> Instant KOT Ticket</span>
          </div>
        </article>

        <article class="geni-journey-step" data-journey-step="5">
          <div class="geni-jstep-counter">STEP 06 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Food Is Served Fresh</h3>
          <p class="geni-jstep-desc">
            As soon as the chef marks the ticket ready, staff deliver piping-hot signature dishes straight to Table 04 with flawless timing.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-bell"></i> Ready Notification</span>
            <span class="geni-jstep-pill"><i class="bi bi-cup-hot"></i> Served Hot &amp; Accurate</span>
          </div>
        </article>

        <article class="geni-journey-step" data-journey-step="6">
          <div class="geni-jstep-counter">STEP 07 <span class="muted">/ 07</span></div>
          <h3 class="geni-jstep-title">Pay &amp; Enjoy</h3>
          <p class="geni-jstep-desc">
            Guests review their live itemized bill and pay seamlessly via UPI, GPay, or card — synced automatically with Geni POS billing &amp; GST reports.
          </p>
          <div class="geni-jstep-pills">
            <span class="geni-jstep-pill"><i class="bi bi-upi"></i> UPI &amp; Card Pay</span>
            <span class="geni-jstep-pill"><i class="bi bi-check2-circle"></i> POS Auto-Settled</span>
          </div>
        </article>

        <div class="geni-journey-scroll-hint">
          <span class="mouse-dot"></span>
          <span>Scroll to step through the dining experience</span>
        </div>
      </div>

      <!-- Right: Pinned Cinematic Scene + 3D Mobile + Floating Dishes & KDS/POS Cards -->
      <div class="geni-journey-visual-stage">
        <!-- Layered Cinematic Restaurant Backdrops -->
        <div class="geni-jscene-bg-frame">
          <img src="{{ asset('assets/images/home/hero1.webp') }}" alt="Walk Into Restaurant" class="geni-jscene-bg is-active" data-bg-step="0" width="1400" height="788" loading="lazy">
          <img src="{{ asset('assets/images/home/how-step-1.webp') }}" alt="Scan Table QR Code" class="geni-jscene-bg" data-bg-step="1" width="1254" height="1254" loading="lazy">
          <img src="{{ asset('assets/images/home/how-step-2.webp') }}" alt="Explore Digital Menu" class="geni-jscene-bg" data-bg-step="2" width="1254" height="1254" loading="lazy">
          <img src="{{ asset('assets/images/home/social-2.webp') }}" alt="Select and Place Order" class="geni-jscene-bg" data-bg-step="3" width="368" height="402" loading="lazy">
          <img src="{{ asset('assets/images/conv-right-chef-hd.webp') }}" alt="Kitchen Receives Order" class="geni-jscene-bg" data-bg-step="4" width="780" height="614" loading="lazy">
          <img src="{{ asset('assets/images/home/how-step-3.webp') }}" alt="Food Is Served" class="geni-jscene-bg" data-bg-step="5" width="1254" height="1254" loading="lazy">
          <img src="{{ asset('assets/images/counter_payment_1.jpg') }}" alt="Pay and Enjoy" class="geni-jscene-bg" data-bg-step="6" width="800" height="533" loading="lazy">
          <div class="geni-jscene-scrim"></div>
        </div>

        <!-- Animated QR Scanner Laser Overlay (Active on Step 02) -->
        <div class="geni-j-qr-reticle" aria-hidden="true">
          <div class="qr-corner tl"></div>
          <div class="qr-corner tr"></div>
          <div class="qr-corner bl"></div>
          <div class="qr-corner br"></div>
          <div class="qr-scan-beam"></div>
          <span class="qr-scan-label">GENI MENU QR DETECTED</span>
        </div>

        <!-- 3D Rotating Phone Mockup -->
        <div class="geni-j-phone-perspective">
          <div class="geni-j-phone-3d" id="geni-j-phone-3d">
            <div class="geni-j-phone-notch"></div>
            <div class="geni-j-phone-screen">
              <!-- Screen 01: Welcome Table -->
              <div class="geni-j-screen is-active" data-phone-step="0">
                <div class="jphone-topbar"><span>GENI MENU</span><span>Table 04</span></div>
                <div class="jphone-welcome-box">
                  <div class="jphone-crest"><i class="bi bi-shop"></i></div>
                  <h4>Welcome, Guest</h4>
                  <p>Point your camera at the table QR stand to begin dining.</p>
                  <div class="jphone-cta-chip">Table 04 Ready</div>
                </div>
              </div>

              <!-- Screen 02: QR Scan Transition -->
              <div class="geni-j-screen" data-phone-step="1">
                <div class="jphone-topbar"><span>SCANNER</span><span>Live</span></div>
                <div class="jphone-qr-box">
                  <i class="bi bi-qr-code"></i>
                  <div class="jphone-qr-laser"></div>
                </div>
                <div class="jphone-status-chip">Opening Digital Menu...</div>
              </div>

              <!-- Screen 03: Digital Menu -->
              <div class="geni-j-screen" data-phone-step="2">
                <div class="jphone-topbar"><span>DIGITAL MENU</span><span>48 Dishes</span></div>
                <div class="jphone-cat-pills">
                  <span class="active">Chef Specials</span><span>Starters</span><span>Beverages</span>
                </div>
                <div class="jphone-menu-list">
                  <div class="jphone-menu-item">
                    <img src="{{ asset('assets/images/thumb-paneer-tikka.jpg') }}" alt="Paneer Tikka" width="160" height="107" loading="lazy">
                    <div><strong>Paneer Sizzler</strong><span>&#8377;340</span></div>
                  </div>
                  <div class="jphone-menu-item">
                    <img src="{{ asset('assets/images/thumb-masala-dosa.jpg') }}" alt="Masala Dosa" width="160" height="107" loading="lazy">
                    <div><strong>Ghee Roast Dosa</strong><span>&#8377;180</span></div>
                  </div>
                  <div class="jphone-menu-item">
                    <img src="{{ asset('assets/images/cinnamon-swirl-latte.webp') }}" alt="Latte" width="1024" height="1024" loading="lazy">
                    <div><strong>Cinnamon Latte</strong><span>&#8377;210</span></div>
                  </div>
                </div>
              </div>

              <!-- Screen 04: Cart & Place Order -->
              <div class="geni-j-screen" data-phone-step="3">
                <div class="jphone-topbar"><span>YOUR CART</span><span>3 Items</span></div>
                <div class="jphone-cart-rows">
                  <div class="jphone-cart-row"><span>1&times; Paneer Sizzler</span><strong>&#8377;340</strong></div>
                  <div class="jphone-cart-row sub"><span>+ Extra Mint Chutney</span><span>&#8377;40</span></div>
                  <div class="jphone-cart-row"><span>2&times; Cinnamon Latte</span><strong>&#8377;420</strong></div>
                </div>
                <div class="jphone-cart-total"><span>Total (incl. GST)</span><strong>&#8377;840</strong></div>
                <div class="jphone-place-btn">Place Order &rarr;</div>
              </div>

              <!-- Screen 05: Order Sent to Kitchen -->
              <div class="geni-j-screen" data-phone-step="4">
                <div class="jphone-topbar"><span>ORDER #104</span><span>In Kitchen</span></div>
                <div class="jphone-kot-live">
                  <div class="pulse-ring"><i class="bi bi-fire"></i></div>
                  <h4>Preparing Your Food</h4>
                  <p>Chef received KOT #104 &bull; Est. 10 mins</p>
                  <div class="jphone-progress-steps">
                    <span class="done">Confirmed</span>
                    <span class="active">Cooking</span>
                    <span>Serving</span>
                  </div>
                </div>
              </div>

              <!-- Screen 06: Food Is Served -->
              <div class="geni-j-screen" data-phone-step="5">
                <div class="jphone-topbar"><span>TABLE 04</span><span>Served</span></div>
                <div class="jphone-served-box">
                  <img src="{{ asset('assets/images/paneer-tikka-sizzler.webp') }}" alt="Served Dish" width="1024" height="1024" loading="lazy">
                  <h4>Enjoy Your Meal!</h4>
                  <p>All dishes served fresh to your table.</p>
                </div>
              </div>

              <!-- Screen 07: Pay & Enjoy -->
              <div class="geni-j-screen" data-phone-step="6">
                <div class="jphone-topbar"><span>CHECKOUT</span><span>Paid</span></div>
                <div class="jphone-paid-box">
                  <div class="paid-check"><i class="bi bi-check-lg"></i></div>
                  <h4>&#8377;840 Paid via UPI</h4>
                  <p>Receipt sent &bull; Synced to Geni POS</p>
                  <div class="jphone-cta-chip">Thank You! &#9733;&#9733;&#9733;&#9733;&#9733;</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Floating Dish Reveals (Steps 03, 04, 06) -->
        <div class="geni-j-float-dish dish-a">
          <img src="{{ asset('assets/images/paneer-tikka-sizzler.webp') }}" alt="Paneer Tikka Sizzler" width="1024" height="1024" loading="lazy">
          <div>
            <strong>Paneer Tikka Sizzler</strong>
            <span>&#8377;340 &bull; Chef&rsquo;s Choice</span>
          </div>
        </div>

        <div class="geni-j-float-dish dish-b">
          <img src="{{ asset('assets/images/cinnamon-swirl-latte.webp') }}" alt="Cinnamon Latte" width="1024" height="1024" loading="lazy">
          <div>
            <strong>Cinnamon Latte</strong>
            <span>&#8377;210 &bull; Fresh Brew</span>
          </div>
        </div>

        <!-- Floating Order -> KDS -> POS Dashboard Transition Card (Steps 04, 05, 07) -->
        <div class="geni-j-dashboard-card" id="geni-j-dashboard-card">
          <div class="jdash-head">
            <span class="jdash-dot"></span>
            <span class="jdash-label" id="geni-jdash-title">KDS KITCHEN LIVE</span>
            <span class="jdash-badge" id="geni-jdash-badge">#104</span>
          </div>
          <div class="jdash-body" id="geni-jdash-body">
            Table 04 &bull; 3 Items &bull; Preparing
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     4. POWERFUL FEATURES (Bento Grid: 2 Hero Cards + 6 Sub Cards)
     ========================================================================== -->
<section class="geni-features-section" id="features">
  <div class="geni-features-container">
    <div class="geni-features-header">
      <div class="geni-section-eyebrow" style="justify-content: center;">
        <span class="dash"></span>
        <span style="color: var(--geni-champagne);">POWERFUL FEATURES</span>
        <span class="dash"></span>
      </div>
      <h2 class="geni-features-title">
        Everything You Need for a Modern Digital Menu.
      </h2>
    </div>

    <!-- Top Bento Grid: 2 Large Hero Feature Cards with Interactive Mockups -->
    <div class="geni-bento-hero-grid">
      <!-- 1. Order Management Hero Card -->
      <div class="geni-bento-card">
        <div class="geni-bento-header">
          <div class="geni-bento-icon-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
              <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
              <path d="m9 14 2 2 4-4"></path>
            </svg>
          </div>
          <h3 class="geni-bento-title">Order Management</h3>
          <p class="geni-bento-desc">No mix-ups, no delays — just fast, seamless order handling every time.</p>
        </div>

        <div class="geni-bento-mockup-order">
          <!-- Floating mini dish card (Left) -->
          <div class="floating-dish-card floating-dish-left">
            <img src="{{ asset('assets/images/thumb-paneer-tikka.jpg') }}" alt="Margherita Pizza" class="floating-dish-img" width="160" height="107" loading="lazy">
            <div class="floating-dish-info">
              <span class="floating-dish-name">Margherita Pizza</span>
              <span class="floating-dish-price">$14.50</span>
            </div>
          </div>

          <!-- Main Order Ticket Modal Box -->
          <div class="order-modal-box">
            <div class="order-modal-header">
              <div class="order-badge-pill">
                <span class="pill-num">#10</span>
                <span>Dine In &bull; Table 2B</span>
              </div>
              <span class="order-modal-time">12:14 AM</span>
            </div>

            <div class="order-items-list">
              <div class="order-item-row"><span class="order-item-dot"></span><span>1x Bruschetta</span></div>
              <div class="order-item-row"><span class="order-item-dot"></span><span>2x Garlic Bread</span></div>
              <div class="order-item-row"><span class="order-item-dot"></span><span>1x Cheeseburger</span></div>
              <div class="order-item-row"><span class="order-item-dot"></span><span>1x Veggie Burger</span></div>
            </div>

            <div class="order-modal-footer">
              <span class="order-footer-note">Collect payment & finish order</span>
              <div class="order-footer-actions">
                <span class="order-btn-details">Details</span>
                <button type="button" class="order-btn-pay">Pay &amp; Complete</button>
              </div>
            </div>
          </div>

          <!-- Floating mini dish card (Right) -->
          <div class="floating-dish-card floating-dish-right">
            <img src="{{ asset('assets/images/thumb-fried-rice.jpg') }}" alt="Garlic Bread" class="floating-dish-img" width="160" height="128" loading="lazy">
            <div class="floating-dish-info">
              <span class="floating-dish-name">Garlic Bread</span>
              <span class="floating-dish-price">$8.00</span>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. KOT & Kitchen Display Hero Card -->
      <div class="geni-bento-card">
        <div class="geni-bento-header">
          <div class="geni-bento-icon-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
              <path d="M6 8h4"></path>
              <path d="M6 12h8"></path>
            </svg>
          </div>
          <h3 class="geni-bento-title">KOT &amp; Kitchen Display</h3>
          <p class="geni-bento-desc">Keep chefs in sync with real-time orders on screen for quicker prep, happier guests.</p>
        </div>

        <div class="geni-bento-mockup-kds">
          <div class="kds-screen-frame">
            <div class="kds-screen-nav">
              <div class="kds-screen-tabs">
                <span class="kds-tab active">All Orders</span>
                <span class="kds-tab">In-Prep (4)</span>
                <span class="kds-tab">Ready (2)</span>
              </div>
              <span class="kds-screen-status">&bull; Live Sync</span>
            </div>

            <div class="kds-tickets-grid">
              <!-- Ticket 1 -->
              <div class="kds-ticket-card">
                <div class="kds-ticket-top">
                  <span class="kds-ticket-id">#01 Dine In</span>
                  <span class="kds-ticket-timer">04:12</span>
                </div>
                <div class="kds-ticket-items">
                  &bull; 1x Pepperoni Pizza<br>
                  &bull; 2x French Fries
                </div>
                <div class="kds-ticket-btn">In Kitchen</div>
              </div>

              <!-- Ticket 2 -->
              <div class="kds-ticket-card">
                <div class="kds-ticket-top">
                  <span class="kds-ticket-id">#02 Online</span>
                  <span class="kds-ticket-timer">02:30</span>
                </div>
                <div class="kds-ticket-items">
                  &bull; 1x Veggie Burger<br>
                  &bull; 1x Garlic Bread
                </div>
                <div class="kds-ticket-btn">Preparing</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Bento Grid: 6 Sub Cards (3 Columns x 2 Rows) -->
    <div class="geni-bento-sub-grid">
      <!-- 3. QR Menu -->
      <div class="geni-bento-mini-card">
        <div class="geni-bento-icon-badge" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
            <line x1="7" y1="7" x2="7.01" y2="7"></line>
            <line x1="17" y1="7" x2="17.01" y2="7"></line>
            <line x1="7" y1="17" x2="7.01" y2="17"></line>
            <line x1="17" y1="17" x2="17.01" y2="17"></line>
          </svg>
        </div>
        <h4 class="geni-bento-mini-title">QR Menu</h4>
        <p class="geni-bento-mini-desc">No more waiting for menus. One quick scan, and your guests are ready to explore, order, and enjoy.</p>
      </div>

      <!-- 4. Food Delivery App Integration -->
      <div class="geni-bento-mini-card">
        <div class="geni-bento-icon-badge" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="5.5" cy="17.5" r="2.5"></circle>
            <circle cx="18.5" cy="17.5" r="2.5"></circle>
            <path d="M15 6h4l3 5v6h-3.5"></path>
            <path d="M2 17h1"></path>
            <path d="M8 17h8"></path>
            <path d="M2 5h13v12H2z"></path>
          </svg>
        </div>
        <h4 class="geni-bento-mini-title">Food Delivery App Integration</h4>
        <p class="geni-bento-mini-desc">Connect your POS with popular food delivery platforms and manage online orders from a single system.</p>
      </div>

      <!-- 5. Multi-Platform -->
      <div class="geni-bento-mini-card">
        <div class="geni-bento-icon-badge" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="13" height="10" rx="1.5"></rect>
            <path d="M5 18h7"></path>
            <path d="M8 14v4"></path>
            <rect x="16" y="8" width="6" height="11" rx="1.5"></rect>
          </svg>
        </div>
        <h4 class="geni-bento-mini-title">Multi-Platform</h4>
        <p class="geni-bento-mini-desc">Access your restaurant data from anywhere. Works seamlessly on Web, Android, iOS, and Windows.</p>
      </div>

      <!-- 6. Online Ordering -->
      <div class="geni-bento-mini-card">
        <div class="geni-bento-icon-badge" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
            <path d="M3 6h18"></path>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
        </div>
        <h4 class="geni-bento-mini-title">Online Ordering</h4>
        <p class="geni-bento-mini-desc">Allow customers to discover your menu, customize their choices, and order directly online for a convenient ordering experience.</p>
      </div>

      <!-- 7. Inventory & Menu Control -->
      <div class="geni-bento-mini-card">
        <div class="geni-bento-icon-badge" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
        </div>
        <h4 class="geni-bento-mini-title">Inventory &amp; Menu Control</h4>
        <p class="geni-bento-mini-desc">Know what's in your kitchen at a glance. Automatic updates keep your inventory and menus always accurate.</p>
      </div>

      <!-- 8. Highlight Accent Card -->
      <div class="geni-bento-mini-card geni-bento-accent-card">
        <div>
          <h4 class="geni-bento-accent-title">
            Tables,<br>Reservation,<br>Waiter Calls, Reports
          </h4>
        </div>
        <a href="{{ route('enquiry') }}" class="geni-bento-accent-btn" title="Enquire about more features">
          <span>10+ More</span>
          <span style="font-size: 14px; margin-left: 4px;">&rarr;</span>
        </a>
      </div>
    </div>

    <!-- Explore All Features CTA Button -->
    <div class="geni-features-cta-wrap">
      <a href="{{ route('features') }}" class="btn-features-explore">
        <span>Explore All Features</span>
        <span class="btn-arrow">&rarr;</span>
      </a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     5. INTEGRATIONS (Spacious Category Cards with Sizable Rounded Box-Cards)
     ========================================================================== -->
<section class="geni-integrations-section" id="integrations">
  <div class="geni-integrations-container">
    <div class="geni-integrations-header">
      <div class="geni-section-eyebrow" style="justify-content: center;">
        <span class="dash"></span>
        <span>INTEGRATIONS</span>
        <span class="dash"></span>
      </div>
      <h2 class="geni-integrations-title">
        Connect Your Restaurant to the Platforms You Love.
      </h2>
      <p class="geni-integrations-desc">
        Bring food delivery, digital payments, and customer communication together in one platform.
      </p>
    </div>

    <!-- Unified Integrations Board (Gap-Free Clean Showcase) -->
    <div class="geni-integrations-board">
      <!-- 1. Food Delivery Row -->
      <div class="geni-int-board-row">
        <div class="geni-int-board-header">
          <div class="geni-int-board-tag">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"></path>
              <path d="M15 18H9"></path>
              <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"></path>
              <circle cx="17" cy="18" r="2"></circle>
              <circle cx="7" cy="18" r="2"></circle>
            </svg>
            <span>Food Delivery</span>
          </div>
        </div>

        <div class="geni-int-platforms-row">
          <!-- Swiggy -->
          <div class="geni-int-box-card" title="Swiggy">
            <img src="{{ asset('assets/images/home/tile_swiggy.png') }}" alt="Swiggy" class="geni-int-box-img" width="181" height="165" loading="lazy">
          </div>

          <!-- Zomato -->
          <div class="geni-int-box-card" title="Zomato">
            <img src="{{ asset('assets/images/home/icon_zomato.png') }}" alt="Zomato" class="geni-int-box-img" width="225" height="131" loading="lazy">
          </div>

          <!-- Uber Eats -->
          <div class="geni-int-box-card" title="Uber Eats">
            <div style="display:flex;align-items:center;gap:3px;font-family:'Inter',sans-serif;font-weight:800;font-size:15px;letter-spacing:-0.3px;">
              <span style="color:#000000;">Uber</span><span style="color:#06C167;">Eats</span>
            </div>
          </div>

          <!-- DoorDash -->
          <div class="geni-int-box-card" title="DoorDash">
            <div style="display:flex;align-items:center;gap:6px;">
              <svg width="20" height="14" viewBox="0 0 76 43" fill="#FF3008">
                <path d="M72.2 0H14.8C6.6 0 0 6.6 0 14.8c0 8.2 6.6 14.8 14.8 14.8h37.4c1.8 0 3.3-1.5 3.3-3.3s-1.5-3.3-3.3-3.3H14.8C9.9 23 6 19.3 6 14.8S9.9 6.6 14.8 6.6h57.4c2.8 0 4.4 3.1 3 5.4L64 30.5c-.8 1.4-2.3 2.2-3.9 2.2H36.3c-1.8 0-3.3 1.5-3.3 3.3s1.5 3.3 3.3 3.3h23.8c4.2 0 8-2.2 10.1-5.8l11.1-18.5c3.2-5.4-.7-15-9.1-15z"/>
              </svg>
              <span style="font-family:'Inter',sans-serif;font-weight:800;color:#FF3008;font-size:11.5px;letter-spacing:0.2px;">DOORDASH</span>
            </div>
          </div>

          <!-- Deliveroo -->
          <div class="geni-int-box-card" title="Deliveroo">
            <div style="display:flex;align-items:center;gap:5px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="#00CDBC">
                <path d="M18.8 3.5c-.5-.4-1.2-.5-1.8-.2l-5.6 2.8-2.9-4.8c-.4-.7-1.1-1.1-1.9-1.1-.8 0-1.5.4-1.9 1.1L.7 9.8c-.5.8-.4 1.8.2 2.5l7.9 9.3c.5.6 1.3 1 2.1 1h7.6c1.4 0 2.5-1.1 2.5-2.5V5.1c0-.6-.3-1.2-.7-1.6zm-6.2 13c-.9 0-1.7-.8-1.7-1.7s.8-1.7 1.7-1.7 1.7.8 1.7 1.7-.8 1.7-1.7 1.7zm4.3 0c-.9 0-1.7-.8-1.7-1.7s.8-1.7 1.7-1.7 1.7.8 1.7 1.7-.8 1.7-1.7 1.7z"/>
              </svg>
              <span style="font-family:'Inter',sans-serif;font-weight:700;color:#00CDBC;font-size:13px;">deliveroo</span>
            </div>
          </div>

          <!-- & More -->
          <div class="geni-int-box-card geni-int-box-more" title="And More">
            <span>&amp; MORE</span>
          </div>
        </div>
      </div>

      <div class="geni-int-board-divider"></div>

      <!-- 2. Payments Row -->
      <div class="geni-int-board-row">
        <div class="geni-int-board-header">
          <div class="geni-int-board-tag">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="5" width="20" height="14" rx="2"></rect>
              <line x1="2" y1="10" x2="22" y2="10"></line>
            </svg>
            <span>Payments</span>
          </div>
        </div>

        <div class="geni-int-platforms-row">
          <!-- PhonePe -->
          <div class="geni-int-box-card" title="PhonePe">
            <img src="{{ asset('assets/images/home/tile_phonepe.png') }}" alt="PhonePe" class="geni-int-box-img" width="643" height="476" loading="lazy">
          </div>

          <!-- Google Pay -->
          <div class="geni-int-box-card" title="Google Pay">
            <img src="{{ asset('assets/images/home/tile_gpay.png') }}" alt="Google Pay" class="geni-int-box-img" width="508" height="206" loading="lazy">
          </div>

          <!-- Paytm -->
          <div class="geni-int-box-card" title="Paytm">
            <img src="{{ asset('assets/images/home/tile_paytm.png') }}" alt="Paytm" class="geni-int-box-img" width="512" height="170" loading="lazy">
          </div>

          <!-- Razorpay -->
          <div class="geni-int-box-card" title="Razorpay">
            <img src="{{ asset('assets/images/home/tile_razorpay.png') }}" alt="Razorpay" class="geni-int-box-img" width="256" height="63" loading="lazy">
          </div>

          <!-- UPI -->
          <div class="geni-int-box-card" title="UPI">
            <img src="{{ asset('assets/images/home/tile_upi.png') }}" alt="UPI" class="geni-int-box-img" width="508" height="185" loading="lazy">
          </div>

          <!-- Stripe -->
          <div class="geni-int-box-card" title="Stripe">
            <span style="font-family:'Inter',sans-serif;font-weight:700;color:#635BFF;font-size:18px;letter-spacing:-0.5px;">stripe</span>
          </div>

          <!-- PayPal -->
          <div class="geni-int-box-card" title="PayPal">
            <span style="font-family:'Inter',sans-serif;font-weight:800;font-size:15.5px;font-style:italic;"><span style="color:#003087;">Pay</span><span style="color:#0079C1;">Pal</span></span>
          </div>

          <!-- & More -->
          <div class="geni-int-box-card geni-int-box-more" title="And More">
            <span>&amp; MORE</span>
          </div>
        </div>
      </div>

      <div class="geni-int-board-divider"></div>

      <!-- 3. Communication Row -->
      <div class="geni-int-board-row">
        <div class="geni-int-board-header">
          <div class="geni-int-board-tag">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
            <span>Communication</span>
          </div>
        </div>

        <div class="geni-int-platforms-row">
          <!-- WhatsApp Business -->
          <div class="geni-int-box-card" style="padding: 10px 18px; gap: 9px;" title="WhatsApp Business">
            <img src="{{ asset('assets/images/home/tile_whatsapp.png') }}" alt="WhatsApp Business" class="geni-int-box-img" style="max-height: 42px;" width="554" height="554" loading="lazy">
            <span style="font-family:'Glacial Indifference',sans-serif; font-weight:700; font-size:13.5px; color:#27130D; white-space:nowrap;">WhatsApp Business</span>
          </div>

          <!-- & More -->
          <div class="geni-int-box-card geni-int-box-more" title="And More">
            <span>&amp; MORE</span>
          </div>
        </div>
      </div>
    </div>
</div>
</section>

<!-- ==========================================================================
     5B. HOW IT WORKS (Cream Background, Bootstrap Icons, Uncut Images, Bold Titles)
     ========================================================================== -->
<section class="geni-how-section" id="how-it-works">
  <div class="geni-how-container">
    <div class="geni-how-header">
      <div class="geni-how-eyebrow">
        <span class="dash"></span>
        <span>HOW IT WORKS</span>
        <span class="dash"></span>
      </div>
      <h2 class="geni-how-title">
        <span class="title-accent">FROM SCAN TO SELECTION</span> IN JUST A FEW STEPS.
      </h2>
      <p class="geni-how-desc">
        A simple and contactless way for your guests to explore your menu and choose their favourites.
      </p>
    </div>

    <!-- 3-Step Horizontal Layout with Directional Arrows -->
    <div class="geni-how-grid">
      <!-- STEP 01 -->
      <div class="geni-how-card-wrap">
        <span class="geni-how-step-badge">STEP 01</span>
        <div class="geni-how-card">
          <!-- Replaceable Step 1 Image Container (1:1 uncut) -->
          <div class="geni-how-img-box">
            <img src="{{ asset('assets/images/home/how-step-1.webp') }}" alt="STEP 01 – SCAN THE QR CODE" class="geni-how-step-img" width="1254" height="1254" loading="lazy">
          </div>
          <!-- Step 1 Content Area -->
          <div class="geni-how-content">
            <div class="geni-how-step-header">
              <div class="geni-how-step-icon" aria-hidden="true">
                <i class="bi bi-qr-code-scan"></i>
              </div>
              <h3 class="geni-how-step-title">SCAN THE QR CODE</h3>
            </div>
            <p class="geni-how-step-desc">
              Use your phone camera to scan the QR code at your table.
            </p>
          </div>
        </div>
      </div>

      <!-- Arrow 1 -->
      <div class="geni-how-arrow" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </div>

      <!-- STEP 02 -->
      <div class="geni-how-card-wrap">
        <span class="geni-how-step-badge">STEP 02</span>
        <div class="geni-how-card">
          <!-- Replaceable Step 2 Image Container (1:1 uncut) -->
          <div class="geni-how-img-box">
            <img src="{{ asset('assets/images/home/how-step-2.webp') }}" alt="STEP 02 – EXPLORE THE DIGITAL MENU" class="geni-how-step-img" width="1254" height="1254" loading="lazy">
          </div>
          <!-- Step 2 Content Area -->
          <div class="geni-how-content">
            <div class="geni-how-step-header">
              <div class="geni-how-step-icon" aria-hidden="true">
                <i class="bi bi-grid-fill"></i>
              </div>
              <h3 class="geni-how-step-title">EXPLORE THE DIGITAL MENU</h3>
            </div>
            <p class="geni-how-step-desc">
              Browse dishes, view images, check prices and discover new favourites.
            </p>
          </div>
        </div>
      </div>

      <!-- Arrow 2 -->
      <div class="geni-how-arrow" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </div>

      <!-- STEP 03 -->
      <div class="geni-how-card-wrap">
        <span class="geni-how-step-badge">STEP 03</span>
        <div class="geni-how-card">
          <!-- Replaceable Step 3 Image Container (1:1 uncut) -->
          <div class="geni-how-img-box">
            <img src="{{ asset('assets/images/home/how-step-3.webp') }}" alt="STEP 03 – DISCOVER YOUR FAVOURITE DISHES" class="geni-how-step-img" width="1254" height="1254" loading="lazy">
          </div>
          <!-- Step 3 Content Area -->
          <div class="geni-how-content">
            <div class="geni-how-step-header">
              <div class="geni-how-step-icon" aria-hidden="true">
                <i class="bi bi-cup-hot-fill"></i>
              </div>
              <h3 class="geni-how-step-title">DISCOVER YOUR FAVOURITE DISHES</h3>
            </div>
            <p class="geni-how-step-desc">
              Choose what you love and enjoy a seamless dining experience.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     6. OUR CUSTOMERS SAY (Deep Coffee Brown Background)
     ========================================================================== -->
<section class="geni-reviews-section" id="reviews">
  <div class="geni-reviews-container">
    <div class="geni-reviews-left">
      <div class="geni-section-eyebrow">
        <span class="dash"></span>
        <span style="color: var(--geni-champagne);">OUR CUSTOMERS SAY</span>
      </div>
      <h2 class="geni-reviews-title">
        Loved by Food Owners Worldwide.
      </h2>
      <div class="geni-reviews-arrows" aria-hidden="true">
        <button type="button" class="geni-arrow-btn" aria-label="Previous review">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <button type="button" class="geni-arrow-btn" aria-label="Next review">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
      </div>
    </div>

    <div class="geni-reviews-grid">
      <!-- Testimonial 1: Daniel Morris -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;Geni Menu made our menu updates quick and effortless. Our guests love the clean and visual menu experience.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">D</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Daniel Morris</span>
              <span class="geni-author-role">Restaurant Owner, USA</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 2: Emma Clarke -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;A simple and reliable digital menu solution. It&rsquo;s easy to manage and has improved our overall dining experience.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">E</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Emma Clarke</span>
              <span class="geni-author-role">Caf&eacute; Owner, UK</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 3: Rajesh Patel -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;Switching to QR ordering reduced our table wait times by 30%. The multi-language support is a huge bonus for our diverse guests.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">R</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Rajesh Patel</span>
              <span class="geni-author-role">Fine Dining Owner, India</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 4: Sofia Rossi -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;Our average order value increased immediately because guests can see vibrant, high-res photos of every pasta and dessert before ordering.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">S</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Sofia Rossi</span>
              <span class="geni-author-role">Trattoria Owner, Italy</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 5: Marcus Chen -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;Managing multiple branch menus from one dashboard used to take hours. Geni Menu centralised everything seamlessly with zero downtime.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">M</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Marcus Chen</span>
              <span class="geni-author-role">Bistro Chain Founder, Singapore</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 6: Lucas Moreau -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;The POS integration and instant WhatsApp alerts keep our staff completely in sync during busy dinner rushes. Truly indispensable.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">L</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Lucas Moreau</span>
              <span class="geni-author-role">Boulangerie &amp; Caf&eacute;, France</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 7: Aisha Al-Mansoor -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;Customer feedback has been overwhelmingly positive. The sleek design matches our luxury ambiance and makes reordering effortless.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">A</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Aisha Al-Mansoor</span>
              <span class="geni-author-role">Lounge &amp; Grill, UAE</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>

      <!-- Testimonial 8: Carlos Mendez -->
      <div class="geni-testimonial-card">
        <div>
          <div class="geni-quote-mark">&ldquo;</div>
          <p class="geni-testimonial-text">
            &ldquo;Real-time inventory syncing and daily sales reports give us total operational control. The best technology upgrade we made this year.&rdquo;
          </p>
        </div>
        <div class="geni-testimonial-author">
          <div class="geni-author-info">
            <div class="geni-author-avatar">C</div>
            <div class="geni-author-meta">
              <span class="geni-author-name">Carlos Mendez</span>
              <span class="geni-author-role">Restobar Director, Spain</span>
            </div>
          </div>
          <div class="geni-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var grid = document.querySelector('.geni-reviews-grid');
  var prevBtn = document.querySelector('.geni-arrow-btn[aria-label="Previous review"]');
  var nextBtn = document.querySelector('.geni-arrow-btn[aria-label="Next review"]');
  if (grid && prevBtn && nextBtn) {
    prevBtn.addEventListener('click', function () {
      grid.scrollBy({ left: -(grid.offsetWidth * 0.85), behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', function () {
      grid.scrollBy({ left: (grid.offsetWidth * 0.85), behavior: 'smooth' });
    });
  }
});
</script>

@php
  // ============================================================================
  // INSTAGRAM CONFIGURATION & DYNAMIC META FEED INTEGRATION
  // ============================================================================
  // Profile URL from config or .env (INSTAGRAM_USERNAME)
  $geni_instagram_url = \App\Services\InstagramService::getProfileUrl();

  // Dynamic cards fetched from Meta Instagram Graph API (with seamless fallback)
  $geni_social_cards  = \App\Services\InstagramService::getLatestCards(5);
@endphp

<!-- ==========================================================================
     6B. SOCIAL MEDIA SHOWCASE (Warm Cream & Champagne-Gold Instagram Gallery)
     ========================================================================== -->
<section class="geni-social-section" id="social-showcase">
  <!-- Subtle decorative ambient gold corner curves -->
  <div class="geni-social-curve geni-social-curve-tl" aria-hidden="true"></div>
  <div class="geni-social-curve geni-social-curve-br" aria-hidden="true"></div>

  <div class="geni-social-container">
    <!-- Centered Editorial Header -->
    <div class="geni-social-header">
      <div class="geni-social-eyebrow-wrap">
        <span class="dash"></span>
        <span class="geni-social-eyebrow-pill">FOLLOW THE EXPERIENCE</span>
        <span class="dash"></span>
      </div>

      <h2 class="geni-social-title">
        A Taste of <span class="title-accent">What&rsquo;s Happening</span>
      </h2>

      <p class="geni-social-desc">
        Discover menu inspiration, restaurant moments and fresh ideas from the world of digital dining.
      </p>

      <div class="geni-social-btn-wrap">
        <a href="{{ $geni_instagram_url }}" target="_blank" rel="noopener noreferrer" class="geni-social-btn" title="Follow Geni Menu on Instagram">
          <i class="bi bi-instagram"></i>
          <span>Follow Geni Menu</span>
        </a>
      </div>
    </div>

    <!-- 5-Card Portrait Reels Video Gallery (Auto-playing Reels + Clickable to Instagram) -->
    <div class="geni-social-gallery">
      @foreach ($geni_social_cards as $card)
        @php
          $hasVideo = !empty($card['video']);
        @endphp
        <a href="{{ $card['url'] }}"
           target="_blank"
           rel="noopener noreferrer"
           class="geni-social-card {{ $hasVideo ? 'is-video-card' : 'is-portrait-fallback' }}"
           title="Watch Reel on Instagram – {{ $card['theme'] }}"
           aria-label="Watch Reel on Instagram – {{ $card['theme'] }}">
          <div class="geni-social-img-wrap">
            <!-- Poster / Fallback Image -->
            <img src="{{ $card['image'] }}"
                 alt="{{ $card['alt'] }}"
                 class="geni-social-img {{ $hasVideo ? '' : 'is-animated-portrait' }}"
                 loading="lazy"
                 referrerpolicy="no-referrer">

            @if ($hasVideo)
              <!-- Auto-playing Portrait Reel Video -->
              <video class="geni-social-video"
                     autoplay
                     muted
                     loop
                     playsinline
                     preload="none"
                     poster="{{ $card['image'] }}"
                     disablepictureinpicture
                     onerror="this.style.display='none';">
                <source src="{{ $card['video'] }}" type="video/mp4" onerror="this.parentElement.style.display='none';">
              </video>
            @else
              <!-- Hover Play Indicator for static fallback cards -->
              <div class="geni-social-overlay" aria-hidden="true">
                <i class="bi bi-play-circle-fill"></i>
              </div>
            @endif

            <!-- Top Controls: Mute/Unmute Toggle or Reel Badge -->
            <div class="geni-reel-top-bar">
              @if ($hasVideo)
                <button type="button"
                        class="geni-reel-sound-btn"
                        onclick="toggleGeniReelSound(event, this)"
                        aria-label="Toggle video sound"
                        title="Mute / Unmute">
                  <i class="bi bi-volume-mute-fill"></i>
                </button>
              @else
                <div class="geni-reel-badge" title="Instagram Reel">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4 3h16a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm0 2v14h16V5H4zm6 3.5l6 3.5-6 3.5v-7z"/>
                  </svg>
                </div>
              @endif
            </div>

            <!-- Bottom Portrait Gradient & Caption -->
            <div class="geni-reel-bottom-bar">
              <span class="geni-reel-caption">{{ $card['theme'] }}</span>
              <span class="geni-reel-ig-chip" aria-hidden="true">
                <i class="bi bi-instagram"></i>
              </span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

<!-- ==========================================================================
     7. FREQUENTLY ASKED QUESTIONS (Minimalist Luxury SaaS Editorial Layout)
     ========================================================================== -->
<section class="geni-faq-section" id="faq">
  <div class="geni-faq-container">
    <!-- Left Column: Heading + CTA Button -->
    <div class="geni-faq-left">
      <div class="geni-section-eyebrow">
        <span class="dash"></span>
        <span>FAQ</span>
      </div>
      <h2 class="geni-faq-title">
        Frequently<br>asked questions
      </h2>
      <p class="geni-faq-subtitle">
        Find quick answers to common questions about Geni Menu.
      </p>
      <a href="{{ route('enquiry') }}" class="geni-faq-cta-btn">
        <span>Get a demo</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="7" y1="17" x2="17" y2="7"></line>
          <polyline points="7 7 17 7 17 17"></polyline>
        </svg>
      </a>
    </div>

    <!-- Right Column: Single Vertical Accordion List with Horizontal Line Dividers -->
    <div class="geni-faq-accordion-list">
      <!-- Q1 -->
      <div class="geni-faq-item is-open">
        <button type="button" class="geni-faq-trigger" onclick="toggleGeniFaq(this)">
          <span>What is Geni Menu?</span>
          <span class="geni-faq-icon">+</span>
        </button>
        <div class="geni-faq-content">
          Geni Menu is an all-in-one digital menu and restaurant technology platform that allows hospitality businesses to create, manage, and share modern interactive menus instantly through QR codes and online links.
        </div>
      </div>

      <!-- Q2 -->
      <div class="geni-faq-item">
        <button type="button" class="geni-faq-trigger" onclick="toggleGeniFaq(this)">
          <span>How do customers access the menu?</span>
          <span class="geni-faq-icon">+</span>
        </button>
        <div class="geni-faq-content">
          Customers simply point their smartphone camera at the customized QR code on table stands, coasters, or counters. No app download or registration is required.
        </div>
      </div>

      <!-- Q3 -->
      <div class="geni-faq-item">
        <button type="button" class="geni-faq-trigger" onclick="toggleGeniFaq(this)">
          <span>Can I update menu items and prices?</span>
          <span class="geni-faq-icon">+</span>
        </button>
        <div class="geni-faq-content">
          Yes! You can update item descriptions, photos, prices, categories, and item availability in real time from your Geni Menu dashboard. Changes reflect immediately across all customer devices.
        </div>
      </div>

      <!-- Q4 -->
      <div class="geni-faq-item">
        <button type="button" class="geni-faq-trigger" onclick="toggleGeniFaq(this)">
          <span>Does it work on smartphones and tablets?</span>
          <span class="geni-faq-icon">+</span>
        </button>
        <div class="geni-faq-content">
          Absolutely. Geni Menu is fully responsive and optimized for all iOS and Android smartphones, iPad/Android tablets, laptops, and desktop browsers.
        </div>
      </div>

      <!-- Q5 -->
      <div class="geni-faq-item">
        <button type="button" class="geni-faq-trigger" onclick="toggleGeniFaq(this)">
          <span>Can I customise my digital menu?</span>
          <span class="geni-faq-icon">+</span>
        </button>
        <div class="geni-faq-content">
          Yes, you can customize your digital menu with your restaurant logo, custom brand colors, high-resolution food photography, dietary badges (Veg, Vegan, Gluten-Free), and special chef recommendations.
        </div>
      </div>

      <!-- Q6 -->
      <div class="geni-faq-item">
        <button type="button" class="geni-faq-trigger" onclick="toggleGeniFaq(this)">
          <span>Can I use it for multiple locations?</span>
          <span class="geni-faq-icon">+</span>
        </button>
        <div class="geni-faq-content">
          Yes, Geni Menu features complete multi-outlet and franchise support. You can manage multiple branches, sync master menus, or customize individual branch pricing and availability seamlessly.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     8. FINAL CTA (Full-Width Section with cta.png Background & Centered Content)
     ========================================================================== -->
<section class="geni-final-cta-section" id="cta-banner">
  <div class="geni-final-cta-container">
    <h2 class="geni-final-cta-title">
      Ready to Transform Your <span class="gold-accent">Digital Dining Experience?</span>
    </h2>
    <p class="geni-final-cta-desc">
      Create a stunning digital menu, connect with your guests and simplify the way your restaurant manages its offerings.
    </p>
    <div class="geni-final-cta-btn-wrap">
      <a href="{{ route('restaurant_signup') }}" target="_blank" rel="noopener noreferrer" class="btn-primary-gold">
        <span>Start Your Free Trial</span>
        <span style="font-size: 15px; margin-left: 4px;">&rarr;</span>
      </a>
    </div>
  </div>
</section>

<script>
  function toggleGeniFaq(button) {
    var item = button.closest('.geni-faq-item');
    if (!item) return;
    item.classList.toggle('is-open');
  }

  function toggleGeniReelSound(event, button) {
    event.preventDefault();
    event.stopPropagation();
    var card = button.closest('.geni-social-card');
    if (!card) return;
    var video = card.querySelector('.geni-social-video');
    if (!video) return;

    var willUnmute = video.muted;
    // Mute all other reel videos before unmuting this one
    if (willUnmute) {
      document.querySelectorAll('.geni-social-video').forEach(function (v) {
        if (v !== video) {
          v.muted = true;
          var otherBtn = v.closest('.geni-social-card')?.querySelector('.geni-reel-sound-btn i');
          if (otherBtn) otherBtn.className = 'bi bi-volume-mute-fill';
        }
      });
    }

    video.muted = !willUnmute;
    if (video.paused) {
      video.play().catch(function () {});
    }
    var icon = button.querySelector('i');
    if (icon) {
      icon.className = video.muted ? 'bi bi-volume-mute-fill' : 'bi bi-volume-up-fill';
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    var reelVideos = document.querySelectorAll('.geni-social-video');
    if (!reelVideos.length) return;

    function tryPlayVideo(video) {
      video.muted = true;
      video.defaultMuted = true;
      video.playsInline = true;
      var p = video.play();
      if (p && typeof p.catch === 'function') {
        p.catch(function () {});
      }
    }

    reelVideos.forEach(function (video) {
      tryPlayVideo(video);
      video.addEventListener('canplay', function () {
        if (video.paused) tryPlayVideo(video);
      }, { once: true });
    });

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          var video = entry.target;
          if (entry.isIntersecting) {
            if (video.paused) {
              video.play().catch(function () {
                tryPlayVideo(video);
              });
            }
          } else if (!video.paused) {
            video.pause();
          }
        });
      }, { threshold: 0.15 });

      reelVideos.forEach(function (video) {
        observer.observe(video);
      });
    }
  });
</script>

@push('scripts')
  @php
    $viteHot = file_exists(public_path('build/hot'));
    $viteManifestPath = public_path('build/manifest.json');
    $viteManifest = (!$viteHot && file_exists($viteManifestPath))
      ? (json_decode(file_get_contents($viteManifestPath), true) ?: [])
      : [];
    $requestedVite = [
      'resources/css/dining-experience.css',
      'resources/css/geni-animation.css',
      'resources/js/animations/dining-experience.js',
      'resources/js/animations/scroll-controller.js',
    ];
    $availableVite = $viteHot
      ? $requestedVite
      : array_values(array_filter($requestedVite, fn ($entry) => array_key_exists($entry, $viteManifest)));
  @endphp

  @if(!empty($availableVite))
    @vite($availableVite)
  @endif

  @if(!$viteHot && !array_key_exists('resources/css/dining-experience.css', $viteManifest))
    <link rel="stylesheet" href="{{ asset('assets/experience/dining-experience.css') }}?v={{ @filemtime(public_path('assets/experience/dining-experience.css')) ?: '1' }}">
  @endif
  @if(!$viteHot && !array_key_exists('resources/js/animations/dining-experience.js', $viteManifest))
    <script defer src="{{ asset('assets/experience/dining-experience.js') }}?v={{ @filemtime(public_path('assets/experience/dining-experience.js')) ?: '1' }}"></script>
  @endif
@endpush

@endsection

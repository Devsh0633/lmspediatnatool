<?php
/**
 * Template Name: TNA Landing Page
 * Template Post Type: page
 * Description: Free Training Needs Assessment Tool — Full Landing Page with Embedded TNA Tool
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<style>
/* ================================================================
   TNA LANDING PAGE — ROOT VARIABLES & RESET
================================================================ */
:root {
  --lp-green:       #1D9E75;
  --lp-green-l:     #E1F5EE;
  --lp-green-m:     #0F6E56;
  --lp-green-d:     #04342C;
  --lp-dark:        #0D1F17;
  --lp-dark-2:      #162A1F;
  --lp-bg:          #F7F6F2;
  --lp-white:       #FFFFFF;
  --lp-surface:     #FFFFFF;
  --lp-border:      rgba(0,0,0,0.08);
  --lp-border-m:    rgba(0,0,0,0.14);
  --lp-text:        #1A1A18;
  --lp-text-2:      #4A4A46;
  --lp-text-3:      #9A9893;
  --lp-crit:        #DC3545;
  --lp-high:        #D97706;
  --lp-font:        'Plus Jakarta Sans', -apple-system, sans-serif;
  --lp-font-serif:  'DM Serif Display', Georgia, serif;
  --lp-r:           12px;
  --lp-r-lg:        18px;
  --lp-shadow:      0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.05);
  --lp-shadow-lg:   0 8px 48px rgba(0,0,0,0.12);
  --lp-transition:  0.22s ease;
}

/* Scoped reset — only within .tna-lp */
.tna-lp *, .tna-lp *::before, .tna-lp *::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
.tna-lp {
  font-family: var(--lp-font);
  color: var(--lp-text);
  line-height: 1.6;
  overflow-x: hidden;
}
.tna-lp a { color: var(--lp-green); text-decoration: none; }
.tna-lp a:hover { text-decoration: underline; }
.tna-lp img { max-width: 100%; height: auto; }

/* ================================================================
   LAYOUT UTILITIES
================================================================ */
.tna-lp .lp-container {
  max-width: 1080px;
  margin: 0 auto;
  padding: 0 24px;
}
.tna-lp .lp-container--narrow {
  max-width: 760px;
  margin: 0 auto;
  padding: 0 24px;
}
.tna-lp .lp-section {
  padding: 80px 0;
}
.tna-lp .lp-section--dark {
  background: var(--lp-dark);
  color: #fff;
}
.tna-lp .lp-section--warm {
  background: var(--lp-bg);
}
.tna-lp .lp-section--white {
  background: var(--lp-white);
}

/* ================================================================
   SCROLL ANIMATION BASE
================================================================ */
.tna-lp [data-reveal] {
  opacity: 0;
  transform: translateY(28px);
  transition: opacity 0.55s cubic-bezier(.22,.68,0,1.2), transform 0.55s cubic-bezier(.22,.68,0,1.2);
}
.tna-lp [data-reveal].is-visible {
  opacity: 1;
  transform: none;
}
.tna-lp [data-reveal-delay="1"] { transition-delay: 0.1s; }
.tna-lp [data-reveal-delay="2"] { transition-delay: 0.2s; }
.tna-lp [data-reveal-delay="3"] { transition-delay: 0.3s; }
.tna-lp [data-reveal-delay="4"] { transition-delay: 0.4s; }
.tna-lp [data-reveal-delay="5"] { transition-delay: 0.5s; }

/* ================================================================
   SECTION LABELS & HEADINGS
================================================================ */
.tna-lp .lp-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.07em;
  text-transform: uppercase;
  color: var(--lp-green-m);
  background: var(--lp-green-l);
  padding: 5px 14px;
  border-radius: 20px;
  margin-bottom: 18px;
}
.tna-lp .lp-section--dark .lp-eyebrow {
  color: var(--lp-green);
  background: rgba(29,158,117,0.18);
}
.tna-lp .lp-h2 {
  font-family: var(--lp-font-serif);
  font-size: clamp(28px, 4vw, 42px);
  font-weight: 400;
  line-height: 1.2;
  letter-spacing: -0.01em;
  color: var(--lp-text);
  margin-bottom: 18px;
}
.tna-lp .lp-section--dark .lp-h2 {
  color: #fff;
}
.tna-lp .lp-h3 {
  font-size: 22px;
  font-weight: 700;
  letter-spacing: -0.02em;
  margin-bottom: 12px;
  line-height: 1.3;
}
.tna-lp .lp-lead {
  font-size: 17px;
  color: var(--lp-text-2);
  line-height: 1.7;
  margin-bottom: 28px;
}
.tna-lp .lp-section--dark .lp-lead {
  color: rgba(255,255,255,0.72);
}

/* ================================================================
   BUTTONS
================================================================ */
.tna-lp .lp-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: var(--lp-font);
  font-size: 15px;
  font-weight: 700;
  padding: 14px 28px;
  border-radius: 10px;
  cursor: pointer;
  border: none;
  transition: transform var(--lp-transition), box-shadow var(--lp-transition), opacity var(--lp-transition);
  text-decoration: none !important;
}
.tna-lp .lp-btn--primary {
  background: var(--lp-green);
  color: #fff;
  box-shadow: 0 4px 20px rgba(29,158,117,0.35);
}
.tna-lp .lp-btn--primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 32px rgba(29,158,117,0.45);
  color: #fff;
}
.tna-lp .lp-btn--primary:active { transform: translateY(0); }
.tna-lp .lp-btn--ghost {
  background: transparent;
  color: var(--lp-green);
  border: 2px solid var(--lp-green);
}
.tna-lp .lp-btn--ghost:hover {
  background: var(--lp-green-l);
  transform: translateY(-2px);
  color: var(--lp-green-m);
}
.tna-lp .lp-btn--lg {
  font-size: 17px;
  padding: 18px 36px;
  border-radius: 12px;
}

/* ================================================================
   HERO SECTION
================================================================ */
.tna-lp .lp-hero {
  background: var(--lp-dark);
  padding: 96px 0 72px;
  position: relative;
  overflow: hidden;
}
.tna-lp .lp-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 50% 0%, rgba(29,158,117,0.18) 0%, transparent 70%),
    radial-gradient(ellipse 40% 40% at 80% 80%, rgba(29,158,117,0.08) 0%, transparent 60%);
  pointer-events: none;
}
.tna-lp .lp-hero::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(29,158,117,0.4), transparent);
}
.tna-lp .lp-hero .lp-container {
  position: relative;
  z-index: 1;
  text-align: center;
}
.tna-lp .lp-hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(29,158,117,0.15);
  border: 1px solid rgba(29,158,117,0.35);
  color: var(--lp-green);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  padding: 6px 16px;
  border-radius: 20px;
  margin-bottom: 24px;
  animation: lp-badge-in 0.6s ease both;
}
.tna-lp .lp-hero h1 {
  font-family: var(--lp-font-serif);
  font-size: clamp(32px, 5.5vw, 58px);
  font-weight: 400;
  line-height: 1.15;
  color: #fff;
  letter-spacing: -0.02em;
  margin-bottom: 24px;
  animation: lp-hero-in 0.7s 0.1s cubic-bezier(.22,.68,0,1.15) both;
}
.tna-lp .lp-hero h1 em {
  color: var(--lp-green);
  font-style: italic;
}
.tna-lp .lp-hero-sub {
  font-size: clamp(15px, 2vw, 18px);
  color: rgba(255,255,255,0.68);
  max-width: 640px;
  margin: 0 auto 36px;
  line-height: 1.65;
  animation: lp-hero-in 0.7s 0.2s cubic-bezier(.22,.68,0,1.15) both;
}
.tna-lp .lp-hero-actions {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 20px;
  animation: lp-hero-in 0.7s 0.3s cubic-bezier(.22,.68,0,1.15) both;
}
.tna-lp .lp-hero-note {
  font-size: 12px;
  color: rgba(255,255,255,0.42);
  animation: lp-hero-in 0.7s 0.4s cubic-bezier(.22,.68,0,1.15) both;
}

@keyframes lp-badge-in {
  from { opacity: 0; transform: translateY(-12px); }
  to   { opacity: 1; transform: none; }
}
@keyframes lp-hero-in {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: none; }
}

/* ================================================================
   STATS BAR
================================================================ */
.tna-lp .lp-stats {
  background: var(--lp-dark-2);
  border-top: 1px solid rgba(255,255,255,0.06);
  border-bottom: 1px solid rgba(255,255,255,0.06);
  padding: 0;
}
.tna-lp .lp-stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
}
.tna-lp .lp-stat {
  padding: 36px 32px;
  text-align: center;
  border-right: 1px solid rgba(255,255,255,0.08);
}
.tna-lp .lp-stat:last-child { border-right: none; }
.tna-lp .lp-stat-num {
  font-family: var(--lp-font-serif);
  font-size: 44px;
  font-weight: 400;
  color: var(--lp-green);
  line-height: 1;
  margin-bottom: 8px;
  display: block;
}
.tna-lp .lp-stat-desc {
  font-size: 12px;
  color: rgba(255,255,255,0.55);
  line-height: 1.45;
  max-width: 200px;
  margin: 0 auto;
}

/* ================================================================
   WHAT IS TNA — DEFINITION SECTION
================================================================ */
.tna-lp .lp-definition-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: start;
}
.tna-lp .lp-callout-quote {
  background: var(--lp-dark);
  border-left: 4px solid var(--lp-green);
  border-radius: 12px;
  padding: 24px 28px;
  font-size: 15px;
  font-style: italic;
  color: rgba(255,255,255,0.85);
  line-height: 1.65;
  margin: 28px 0;
}
.tna-lp .lp-bullet-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.tna-lp .lp-bullet-list li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  font-size: 15px;
  color: var(--lp-text-2);
  line-height: 1.55;
}
.tna-lp .lp-bullet-list li::before {
  content: '';
  display: block;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--lp-green);
  flex-shrink: 0;
  margin-top: 7px;
}

/* ================================================================
   WHY IT MATTERS — PAIN POINTS
================================================================ */
.tna-lp .lp-pain-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
  margin-top: 40px;
}
.tna-lp .lp-pain-card {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.09);
  border-radius: var(--lp-r-lg);
  padding: 28px;
  transition: border-color var(--lp-transition), transform var(--lp-transition);
}
.tna-lp .lp-pain-card:hover {
  border-color: rgba(29,158,117,0.35);
  transform: translateY(-3px);
}
.tna-lp .lp-pain-card-title {
  font-size: 14px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 8px;
}
.tna-lp .lp-pain-card-body {
  font-size: 13px;
  color: rgba(255,255,255,0.6);
  line-height: 1.6;
}
.tna-lp .lp-pain-note {
  margin-top: 48px;
  background: rgba(29,158,117,0.1);
  border: 1px solid rgba(29,158,117,0.2);
  border-radius: var(--lp-r-lg);
  padding: 22px 28px;
  font-size: 14px;
  color: rgba(255,255,255,0.7);
  line-height: 1.6;
}

/* ================================================================
   HOW THE TOOL WORKS
================================================================ */
.tna-lp .lp-steps-list {
  display: flex;
  flex-direction: column;
  gap: 0;
  margin: 40px 0;
}
.tna-lp .lp-step {
  display: flex;
  gap: 24px;
  position: relative;
  padding-bottom: 32px;
}
.tna-lp .lp-step:last-child { padding-bottom: 0; }
.tna-lp .lp-step-num-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-shrink: 0;
}
.tna-lp .lp-step-num {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: var(--lp-green);
  color: #fff;
  font-size: 15px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  position: relative;
  z-index: 1;
}
.tna-lp .lp-step-line {
  width: 1px;
  flex: 1;
  background: linear-gradient(to bottom, var(--lp-green), transparent);
  margin-top: 4px;
  min-height: 20px;
}
.tna-lp .lp-step:last-child .lp-step-line { display: none; }
.tna-lp .lp-step-content {
  padding-top: 10px;
  font-size: 15px;
  color: var(--lp-text-2);
  line-height: 1.65;
}

/* ================================================================
   FEATURE GRID (6-CELL)
================================================================ */
.tna-lp .lp-feature-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 40px;
}
.tna-lp .lp-feature-card {
  background: var(--lp-white);
  border: 1px solid var(--lp-border);
  border-radius: var(--lp-r-lg);
  padding: 28px 24px;
  box-shadow: var(--lp-shadow);
  transition: transform var(--lp-transition), box-shadow var(--lp-transition);
}
.tna-lp .lp-feature-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--lp-shadow-lg);
}
.tna-lp .lp-section--warm .lp-feature-card {
  background: var(--lp-white);
}
.tna-lp .lp-feature-icon {
  font-size: 26px;
  margin-bottom: 12px;
  display: block;
}
.tna-lp .lp-feature-title {
  font-size: 14px;
  font-weight: 700;
  color: var(--lp-text);
  margin-bottom: 8px;
}
.tna-lp .lp-feature-body {
  font-size: 13px;
  color: var(--lp-text-2);
  line-height: 1.55;
}

/* ================================================================
   INDUSTRY TABLE & CARDS
================================================================ */
.tna-lp .lp-table-wrap {
  overflow-x: auto;
  border-radius: var(--lp-r-lg);
  box-shadow: var(--lp-shadow);
  margin: 32px 0 48px;
}
.tna-lp .lp-table {
  width: 100%;
  border-collapse: collapse;
  background: var(--lp-white);
  font-size: 14px;
}
.tna-lp .lp-table thead th {
  background: var(--lp-dark);
  color: rgba(255,255,255,0.85);
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  padding: 16px 20px;
  text-align: left;
}
.tna-lp .lp-table tbody td {
  padding: 16px 20px;
  border-bottom: 1px solid var(--lp-border);
  vertical-align: top;
  line-height: 1.55;
  color: var(--lp-text-2);
}
.tna-lp .lp-table tbody tr:last-child td { border-bottom: none; }
.tna-lp .lp-table tbody tr:hover td { background: #FAFAF8; }
.tna-lp .lp-table .lp-table-industry {
  font-weight: 700;
  color: var(--lp-text);
  white-space: nowrap;
}

.tna-lp .lp-industry-sections {
  display: flex;
  flex-direction: column;
  gap: 48px;
  margin-top: 20px;
}
.tna-lp .lp-industry-block {
  border-left: 4px solid var(--lp-green);
  padding-left: 28px;
}
.tna-lp .lp-industry-block h3 {
  font-size: 20px;
  font-weight: 700;
  letter-spacing: -0.01em;
  margin-bottom: 12px;
  color: var(--lp-text);
}
.tna-lp .lp-industry-block p {
  font-size: 15px;
  color: var(--lp-text-2);
  line-height: 1.7;
}

/* ================================================================
   LMS SECTION QUOTE
================================================================ */
.tna-lp .lp-lms-quote {
  background: var(--lp-green-l);
  border: 1px solid rgba(29,158,117,0.2);
  border-radius: var(--lp-r-lg);
  padding: 28px 32px;
  font-size: 15px;
  font-style: italic;
  color: var(--lp-green-d);
  line-height: 1.65;
  margin: 40px 0 0;
}

/* ================================================================
   QUESTIONNAIRE PREVIEW
================================================================ */
.tna-lp .lp-q-level {
  background: var(--lp-white);
  border: 1px solid var(--lp-border);
  border-radius: var(--lp-r-lg);
  overflow: hidden;
  margin-bottom: 16px;
  box-shadow: var(--lp-shadow);
}
.tna-lp .lp-q-level-header {
  background: var(--lp-dark);
  padding: 14px 22px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  color: var(--lp-green);
}
.tna-lp .lp-q-level-body {
  padding: 20px 22px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.tna-lp .lp-q-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 14px;
  color: var(--lp-text-2);
  line-height: 1.55;
}
.tna-lp .lp-q-item::before {
  content: '—';
  color: var(--lp-green);
  flex-shrink: 0;
  font-weight: 700;
  margin-top: 0;
}

/* ================================================================
   HOW-TO FRAMEWORK STEPS
================================================================ */
.tna-lp .lp-howto-grid {
  display: flex;
  flex-direction: column;
  gap: 0;
}
.tna-lp .lp-howto-step {
  display: grid;
  grid-template-columns: 52px 1fr;
  gap: 20px;
  padding: 24px 0;
  border-bottom: 1px solid var(--lp-border);
  align-items: start;
}
.tna-lp .lp-howto-step:last-child { border-bottom: none; }
.tna-lp .lp-howto-num {
  font-family: var(--lp-font-serif);
  font-size: 32px;
  color: var(--lp-green);
  font-weight: 400;
  line-height: 1;
  padding-top: 4px;
}
.tna-lp .lp-howto-content strong {
  display: block;
  font-size: 16px;
  font-weight: 700;
  color: var(--lp-text);
  margin-bottom: 4px;
}
.tna-lp .lp-howto-content p {
  font-size: 14px;
  color: var(--lp-text-2);
  line-height: 1.6;
}

/* ================================================================
   IDENTIFICATION METHODS
================================================================ */
.tna-lp .lp-methods-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
  margin-top: 32px;
}
.tna-lp .lp-method-card {
  background: var(--lp-white);
  border: 1px solid var(--lp-border);
  border-radius: var(--lp-r);
  padding: 22px;
  box-shadow: var(--lp-shadow);
  transition: border-color var(--lp-transition), transform var(--lp-transition);
}
.tna-lp .lp-method-card:hover {
  border-color: var(--lp-green);
  transform: translateY(-2px);
}
.tna-lp .lp-method-title {
  font-size: 14px;
  font-weight: 700;
  color: var(--lp-text);
  margin-bottom: 6px;
}
.tna-lp .lp-method-body {
  font-size: 13px;
  color: var(--lp-text-2);
  line-height: 1.55;
}

/* ================================================================
   WHY LMSPEDIA GRID
================================================================ */
.tna-lp .lp-why-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 40px;
}
.tna-lp .lp-why-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: var(--lp-r-lg);
  padding: 28px 24px;
  transition: border-color var(--lp-transition), transform var(--lp-transition);
}
.tna-lp .lp-why-card:hover {
  border-color: rgba(29,158,117,0.4);
  transform: translateY(-4px);
}
.tna-lp .lp-why-icon {
  font-size: 24px;
  margin-bottom: 14px;
  display: block;
}
.tna-lp .lp-why-title {
  font-size: 14px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 8px;
}
.tna-lp .lp-why-body {
  font-size: 13px;
  color: rgba(255,255,255,0.58);
  line-height: 1.55;
}

/* ================================================================
   SOCIAL PROOF / TESTIMONIALS
================================================================ */
.tna-lp .lp-testimonials {
  display: flex;
  flex-direction: column;
  gap: 24px;
  max-width: 820px;
  margin: 40px auto 0;
}
.tna-lp .lp-testimonial {
  background: var(--lp-white);
  border: 1px solid var(--lp-border);
  border-radius: var(--lp-r-lg);
  padding: 32px 36px;
  box-shadow: var(--lp-shadow);
  position: relative;
}
.tna-lp .lp-testimonial::before {
  content: '"';
  font-family: var(--lp-font-serif);
  font-size: 80px;
  color: var(--lp-green-l);
  line-height: 1;
  position: absolute;
  top: 16px;
  left: 28px;
  pointer-events: none;
}
.tna-lp .lp-testimonial-text {
  font-size: 16px;
  font-style: italic;
  color: var(--lp-text-2);
  line-height: 1.7;
  padding-left: 20px;
  margin-bottom: 16px;
}
.tna-lp .lp-testimonial-author {
  font-size: 12px;
  font-weight: 700;
  color: var(--lp-text-3);
  letter-spacing: 0.04em;
  text-transform: uppercase;
  padding-left: 20px;
}

/* ================================================================
   PRIMARY CTA SECTION
================================================================ */
.tna-lp .lp-cta-section {
  background: linear-gradient(135deg, var(--lp-dark) 0%, var(--lp-dark-2) 60%, #0A2218 100%);
  padding: 96px 0;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.tna-lp .lp-cta-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(ellipse 70% 80% at 50% 50%, rgba(29,158,117,0.15) 0%, transparent 70%);
  pointer-events: none;
}
.tna-lp .lp-cta-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
  align-items: center;
  margin: 28px 0 36px;
}
.tna-lp .lp-cta-list-item {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15px;
  color: rgba(255,255,255,0.78);
}
.tna-lp .lp-cta-note {
  margin-top: 20px;
  font-size: 13px;
  color: rgba(255,255,255,0.45);
}
.tna-lp .lp-cta-note a {
  color: var(--lp-green);
}

/* ================================================================
   TOOL SECTION WRAPPER
================================================================ */
.tna-lp .lp-tool-section {
  padding: 80px 0;
  background: var(--lp-bg);
}
.tna-lp .lp-tool-header {
  text-align: center;
  margin-bottom: 48px;
}
.tna-lp .lp-tool-header .lp-h2 {
  font-family: var(--lp-font-serif);
  font-size: clamp(26px, 3.5vw, 38px);
}

/* ================================================================
   FAQ SECTION
================================================================ */
.tna-lp .lp-faq-list {
  max-width: 800px;
  margin: 40px auto 0;
  display: flex;
  flex-direction: column;
  gap: 0;
}
.tna-lp .lp-faq-item {
  border-bottom: 1px solid var(--lp-border);
}
.tna-lp .lp-faq-item:first-child {
  border-top: 1px solid var(--lp-border);
}
.tna-lp .lp-faq-q {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 22px 0;
  font-size: 16px;
  font-weight: 700;
  color: var(--lp-text);
  cursor: pointer;
  user-select: none;
  list-style: none;
}
.tna-lp .lp-faq-q::-webkit-details-marker { display: none; }
.tna-lp .lp-faq-q::after {
  content: '+';
  font-size: 24px;
  font-weight: 400;
  color: var(--lp-green);
  flex-shrink: 0;
  transition: transform var(--lp-transition);
}
.tna-lp details[open] .lp-faq-q::after {
  transform: rotate(45deg);
}
.tna-lp .lp-faq-a {
  font-size: 15px;
  color: var(--lp-text-2);
  line-height: 1.7;
  padding: 0 0 24px 0;
}

/* ================================================================
   RESPONSIVE
================================================================ */
@media (max-width: 768px) {
  .tna-lp .lp-definition-grid { grid-template-columns: 1fr; gap: 32px; }
  .tna-lp .lp-feature-grid { grid-template-columns: 1fr 1fr; }
  .tna-lp .lp-why-grid { grid-template-columns: 1fr 1fr; }
  .tna-lp .lp-stats-grid { grid-template-columns: 1fr; }
  .tna-lp .lp-stat { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.08); }
  .tna-lp .lp-stat:last-child { border-bottom: none; }
  .tna-lp .lp-hero { padding: 64px 0 48px; }
  .tna-lp .lp-section { padding: 60px 0; }
  .tna-lp .lp-testimonial { padding: 24px; }
}
@media (max-width: 560px) {
  .tna-lp .lp-feature-grid { grid-template-columns: 1fr; }
  .tna-lp .lp-why-grid { grid-template-columns: 1fr; }
  .tna-lp .lp-pain-grid { grid-template-columns: 1fr; }
  .tna-lp .lp-hero-actions { flex-direction: column; align-items: stretch; }
  .tna-lp .lp-btn--lg { text-align: center; justify-content: center; }
}

/* ================================================================
   TNA TOOL — FULLY SCOPED CSS (inside #tna-app-root)
   These override nothing in the WordPress theme
================================================================ */
#tna-app-root {
  /* Re-declare tool variables scoped here */
  --ind:#1D9E75;--ind-l:#E1F5EE;--ind-m:#0F6E56;--ind-d:#04342C;
  --bg:#F5F4F0;--surface:#FFFFFF;--border:rgba(0,0,0,0.08);--border-m:rgba(0,0,0,0.14);
  --tna-text:#1A1A18;--text-2:#56544F;--text-3:#9A9893;
  --r:12px;--r-lg:16px;
  --shadow:0 1px 3px rgba(0,0,0,0.05),0 4px 14px rgba(0,0,0,0.04);
  --shadow-lg:0 8px 40px rgba(0,0,0,0.13);
  --crit:#DC3545;--crit-bg:#FFF0F1;--high:#D97706;--high-bg:#FEF3E0;
  --med:#2D6BE4;--med-bg:#EDF3FF;--low:#6B7280;--low-bg:#F3F4F6;
  --ok:#1D9E75;--ok-bg:#E1F5EE;
  font-family:'Plus Jakarta Sans',-apple-system,sans-serif;
  max-width:880px;
  margin:0 auto;
  padding:0 1rem 3rem;
}
/* ── HEADER ── */
#tna-app-root .hdr{display:flex;align-items:center;gap:.9rem;margin-bottom:2rem;padding:1.5rem 0 0}
#tna-app-root .hdr-logo{width:42px;height:42px;background:var(--ind);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
#tna-app-root .hdr-logo svg{width:24px;height:24px}
#tna-app-root .hdr h2{font-size:17px;font-weight:700;letter-spacing:-.01em;color:var(--tna-text);margin:0}
#tna-app-root .hdr p{font-size:11px;color:var(--text-3);margin-top:2px}
/* ── PROGRESS ── */
#tna-app-root #prog{display:none;align-items:center;background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:.7rem 1.25rem;margin-bottom:1.75rem;gap:0}
#tna-app-root #prog.vis{display:flex}
#tna-app-root .ps{display:flex;align-items:center;gap:5px;flex:1;font-size:11px;color:var(--text-3);white-space:nowrap}
#tna-app-root .ps.act{color:var(--tna-text);font-weight:600}
#tna-app-root .ps.done{color:var(--ok)}
#tna-app-root .pn{width:21px;height:21px;border-radius:50%;background:var(--bg);border:1.5px solid var(--border-m);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0}
#tna-app-root .ps.act .pn{background:var(--ind);border-color:var(--ind);color:#fff}
#tna-app-root .ps.done .pn{background:var(--ok-bg);border-color:var(--ok);color:var(--ok)}
#tna-app-root .pl{flex-shrink:0;width:20px;height:1px;background:var(--border);margin:0 3px}
/* ── SCREENS ── */
#tna-app-root .scr{display:none}
#tna-app-root .scr.on{display:block}
/* ── WELCOME ── */
#tna-app-root .w-hero{text-align:center;padding:2.5rem 1rem 2rem}
#tna-app-root .w-badge{display:inline-flex;align-items:center;gap:6px;background:var(--ind-l);color:var(--ind-m);font-size:10px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:1.1rem}
#tna-app-root .w-hero h2{font-size:26px;font-weight:700;letter-spacing:-.03em;line-height:1.2;margin-bottom:.65rem;color:var(--tna-text)}
#tna-app-root .w-hero h2 span{color:var(--ind)}
#tna-app-root .w-hero>p{font-size:14px;color:var(--text-2);max-width:520px;margin:0 auto 2.25rem;line-height:1.65}
#tna-app-root .ind-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.7rem;max-width:720px;margin:0 auto}
#tna-app-root .ic{background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r-lg);padding:1.25rem 1rem;cursor:pointer;transition:border-color .15s,transform .12s,box-shadow .15s;text-align:center;position:relative;user-select:none}
#tna-app-root .ic:hover:not(.lk){border-color:var(--ind);transform:translateY(-2px);box-shadow:var(--shadow)}
#tna-app-root .ic.lk{opacity:.5;cursor:default}
#tna-app-root .ic-em{font-size:28px;display:block;margin-bottom:.5rem}
#tna-app-root .ic-name{font-size:13px;font-weight:700;margin-bottom:.18rem;color:var(--tna-text)}
#tna-app-root .ic-sub{font-size:10px;color:var(--text-3);line-height:1.35}
#tna-app-root .ic-badge{position:absolute;top:7px;right:7px;font-size:9px;font-weight:700;padding:2px 6px;border-radius:8px;text-transform:uppercase}
#tna-app-root .ic-avail{background:var(--ok-bg);color:var(--ok)}
#tna-app-root .ic-soon{background:var(--bg);color:var(--text-3)}
/* ── STEP CARD ── */
#tna-app-root .sc{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);padding:2rem;box-shadow:var(--shadow)}
#tna-app-root .s-tag{display:inline-flex;align-items:center;gap:5px;font-size:10px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--ind-m);margin-bottom:.8rem}
#tna-app-root .s-tag::before{content:'';width:5px;height:5px;border-radius:50%;background:var(--ind)}
#tna-app-root .sc h2{font-size:20px;font-weight:700;letter-spacing:-.02em;margin-bottom:.3rem;color:var(--tna-text)}
#tna-app-root .sc>p{font-size:13px;color:var(--text-2);line-height:1.55;margin-bottom:1.6rem}
/* ── FORM ── */
#tna-app-root .fl{margin-bottom:1.15rem}
#tna-app-root .fr{display:grid;grid-template-columns:1fr 1fr;gap:.9rem}
#tna-app-root .fl label{display:block;font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--text-2);margin-bottom:.38rem}
#tna-app-root .fl select,#tna-app-root .fl input{width:100%;padding:10px 13px;border:1.5px solid var(--border-m);border-radius:10px;font-size:13px;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;color:var(--tna-text);background:var(--surface);appearance:none;outline:none;transition:border-color .15s}
#tna-app-root .fl select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='9' height='6'%3E%3Cpath d='M0 0l4.5 6L9 0z' fill='%239A9893'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;cursor:pointer;padding-right:32px}
#tna-app-root .fl select:focus,#tna-app-root .fl input:focus{border-color:var(--ind)}
#tna-app-root .fn{font-size:11px;color:var(--text-3);margin-top:.3rem;line-height:1.4}
#tna-app-root .fe{font-size:11px;color:var(--crit);margin-top:.3rem;display:none}
#tna-app-root .fe.sh{display:block}
/* ── EXP PILLS ── */
#tna-app-root .ep-grid{display:flex;gap:.45rem;flex-wrap:wrap}
#tna-app-root .ep{padding:8px 15px;border-radius:20px;border:1.5px solid var(--border-m);font-size:12px;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;cursor:pointer;background:transparent;color:var(--text-2);transition:all .14s}
#tna-app-root .ep.sel{border-color:var(--ind);background:var(--ind-l);color:var(--ind-d);font-weight:700}
/* ── HAZARD PILLS ── */
#tna-app-root .hz-grid{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.45rem}
#tna-app-root .hz{padding:6px 11px;border-radius:8px;border:1.5px solid var(--border-m);font-size:11px;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;cursor:pointer;background:transparent;color:var(--text-2);transition:all .14s}
#tna-app-root .hz.sel{border-color:var(--high);background:var(--high-bg);color:#7C3500;font-weight:600}
/* ── CERTS ── */
#tna-app-root .cg{display:grid;grid-template-columns:1fr 1fr;gap:.4rem}
#tna-app-root .ci{display:flex;align-items:flex-start;gap:8px;padding:.6rem .7rem;border:1.5px solid var(--border);border-radius:9px;cursor:pointer;transition:all .12s}
#tna-app-root .ci:hover{border-color:var(--ind)}
#tna-app-root .ci.sel{border-color:var(--ind);background:var(--ind-l)}
#tna-app-root .ci input[type=checkbox]{width:14px;height:14px;flex-shrink:0;margin-top:2px;accent-color:var(--ind);cursor:pointer}
#tna-app-root .ci-n{font-size:11px;font-weight:600;line-height:1.3;color:var(--tna-text)}
#tna-app-root .ci-m{font-size:10px;color:var(--crit);display:block;margin-top:1px}
#tna-app-root .ci-s{font-size:10px;color:var(--text-3);display:block;margin-top:1px}
/* ── SLIDERS ── */
#tna-app-root .di{background:var(--bg);border-radius:10px;padding:1rem;margin-bottom:.65rem}
#tna-app-root .di-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:.55rem}
#tna-app-root .di-name{font-size:13px;font-weight:600;color:var(--tna-text)}
#tna-app-root .di-val{font-size:11px;font-weight:700;color:var(--ind);background:var(--ind-l);padding:3px 10px;border-radius:12px}
#tna-app-root .ds{width:100%;accent-color:var(--ind);cursor:pointer;height:5px;
  background:linear-gradient(to right,var(--ind) var(--pct,20%),var(--border-m) var(--pct,20%));
  -webkit-appearance:none;border-radius:3px;outline:none}
#tna-app-root .ds::-webkit-slider-thumb{-webkit-appearance:none;width:20px;height:20px;border-radius:50%;background:var(--ind);cursor:pointer;box-shadow:0 0 0 3px var(--ind-l)}
#tna-app-root .sl-labels{display:flex;justify-content:space-between;font-size:9px;color:var(--text-3);margin-top:.35rem}
/* ── NAV BUTTONS ── */
#tna-app-root .nav{display:flex;justify-content:space-between;margin-top:1.8rem;gap:.8rem}
#tna-app-root .btn{padding:10px 22px;border-radius:9px;font-size:13px;font-weight:700;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;cursor:pointer;border:none;transition:all .15s}
#tna-app-root .btn-p{background:var(--ind);color:#fff;box-shadow:0 2px 10px rgba(29,158,117,.3)}
#tna-app-root .btn-p:hover{opacity:.88;transform:translateY(-1px)}
#tna-app-root .btn-s{background:var(--bg);color:var(--text-2);border:1.5px solid var(--border-m)}
#tna-app-root .btn-s:hover{background:#eee}
/* ── INFO NOTE ── */
#tna-app-root .inote{display:flex;gap:10px;background:var(--ind-l);border-radius:9px;padding:.8rem 1rem;font-size:12px;color:var(--ind-m);line-height:1.5;margin-top:1.2rem}
#tna-app-root .inote span:first-child{flex-shrink:0}
/* ── RESULTS ── */
#tna-app-root .rh{display:grid;grid-template-columns:1fr auto;gap:1.5rem;align-items:start;background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);padding:1.75rem;box-shadow:var(--shadow);margin-bottom:1.25rem}
#tna-app-root .rm h2{font-size:18px;font-weight:700;letter-spacing:-.015em;color:var(--tna-text);margin-bottom:.25rem}
#tna-app-root .rm p{font-size:11px;color:var(--text-2);margin-bottom:.85rem}
#tna-app-root .rbgs{display:flex;flex-wrap:wrap;gap:.4rem}
#tna-app-root .rbg{font-size:10px;font-weight:700;padding:3px 10px;border-radius:8px}
#tna-app-root .rbg-c{background:var(--crit-bg);color:var(--crit)}
#tna-app-root .rbg-h{background:var(--high-bg);color:var(--high)}
#tna-app-root .rbg-m{background:var(--med-bg);color:var(--med)}
#tna-app-root .rbg-l{background:var(--low-bg);color:var(--low)}
/* Score ring */
#tna-app-root .sr-wrap{display:flex;flex-direction:column;align-items:center;gap:.5rem}
#tna-app-root .sr{width:90px;height:90px;position:relative;flex-shrink:0}
#tna-app-root .sr svg{position:absolute;top:0;left:0;width:100%;height:100%;transform:rotate(-90deg)}
#tna-app-root .sr-in{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column}
#tna-app-root .sr-n{font-size:22px;font-weight:700;line-height:1}
#tna-app-root .sr-p{font-size:10px;color:var(--text-3)}
#tna-app-root .sr-lbl{font-size:10px;font-weight:600;color:var(--text-2);text-align:center}
/* Results cards */
#tna-app-root .rc{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);padding:1.5rem;box-shadow:var(--shadow);margin-bottom:1.25rem}
#tna-app-root .rst{font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--text-3);margin-bottom:.8rem;padding-bottom:.45rem;border-bottom:1px solid var(--border)}
/* Priority items */
#tna-app-root .pi{display:flex;align-items:center;gap:.9rem;padding:.7rem 0;border-bottom:1px solid var(--border)}
#tna-app-root .pi:last-child{border-bottom:none}
#tna-app-root .pk{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0}
#tna-app-root .pk-c{background:var(--crit-bg);color:var(--crit)}
#tna-app-root .pk-h{background:var(--high-bg);color:var(--high)}
#tna-app-root .pk-m{background:var(--med-bg);color:var(--med)}
#tna-app-root .pk-l{background:var(--low-bg);color:var(--low)}
#tna-app-root .pb{flex:1}
#tna-app-root .pn2{font-size:13px;font-weight:600;color:var(--tna-text)}
#tna-app-root .pm{font-size:11px;color:var(--text-2);margin-top:2px}
#tna-app-root .pt{font-size:9px;font-weight:700;padding:3px 9px;border-radius:6px;flex-shrink:0}
/* Gap bars */
#tna-app-root .gr{margin-bottom:.9rem}
#tna-app-root .gr:last-child{margin-bottom:0}
#tna-app-root .gt{display:flex;justify-content:space-between;margin-bottom:.35rem}
#tna-app-root .gd{font-size:12px;font-weight:600;color:var(--tna-text)}
#tna-app-root .gv{font-size:11px;color:var(--text-2)}
#tna-app-root .gtr{height:10px;background:#ECEAE4;border-radius:5px;overflow:hidden;position:relative}
#tna-app-root .gr-req{position:absolute;height:100%;background:#DEDAD3;border-radius:5px;transition:width .6s .2s}
#tna-app-root .gr-cur{position:absolute;height:100%;border-radius:5px;transition:width .6s .3s}
/* Compliance rows */
#tna-app-root .cr2{display:flex;align-items:flex-start;gap:.75rem;padding:.7rem 0;border-bottom:1px solid var(--border)}
#tna-app-root .cr2:last-child{border-bottom:none}
#tna-app-root .cr2-ok{opacity:1}
#tna-app-root .cr2-fail{}
#tna-app-root .cr2-ic{font-size:16px;flex-shrink:0;margin-top:2px}
#tna-app-root .cr2-n{display:block;font-size:13px;font-weight:600;color:var(--tna-text);margin-bottom:2px}
#tna-app-root .cr2-s{display:block;font-size:11px;color:var(--text-2);line-height:1.4}
/* Downloads */
#tna-app-root .dl-grid{display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1rem}
#tna-app-root .dl-btn{display:flex;align-items:center;gap:.85rem;padding:1rem 1.1rem;border:1.5px solid var(--border-m);border-radius:var(--r);background:var(--surface);cursor:pointer;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;text-align:left;transition:all .15s;position:relative}
#tna-app-root .dl-r{border-color:var(--ind);background:var(--ind-l)}
#tna-app-root .dl-q{border-color:var(--border-m)}
#tna-app-root .dl-btn:hover{opacity:.9;transform:translateY(-1px)}
#tna-app-root .dl-ic{font-size:22px;flex-shrink:0}
#tna-app-root .dl-tm{display:block;font-size:12px;font-weight:700;color:var(--tna-text)}
#tna-app-root .dl-ts{display:block;font-size:10px;color:var(--text-3);margin-top:2px}
#tna-app-root .dl-restart{text-align:center;font-size:12px;color:var(--text-3);cursor:pointer;padding-top:.5rem}
#tna-app-root .dl-restart:hover{color:var(--ind);text-decoration:underline}
#tna-app-root .dl-spin{display:none;position:absolute;right:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;animation:tna-spin .7s linear infinite}
@keyframes tna-spin{to{transform:translateY(-50%) rotate(360deg)}}
/* ── LEAD MODAL ── */
#tna-lo{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:9999;align-items:center;justify-content:center;padding:1rem;backdrop-filter:blur(4px)}
#tna-lo.op{display:flex}
#tna-lm{background:var(--surface);border-radius:var(--r-lg);padding:2rem;width:100%;max-width:460px;box-shadow:var(--shadow-lg)}
.tna-lm-badge{display:inline-flex;align-items:center;gap:5px;background:var(--ok-bg);color:var(--ok);font-size:10px;font-weight:700;padding:3px 11px;border-radius:20px;margin-bottom:.9rem;text-transform:uppercase;letter-spacing:.04em}
#tna-lm h3{font-size:18px;font-weight:700;letter-spacing:-.015em;margin-bottom:.5rem;color:var(--tna-text)}
#tna-lm>p{font-size:13px;color:var(--text-2);line-height:1.55;margin-bottom:1.25rem}
.tna-lr{display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-bottom:.55rem}
.tna-li{width:100%;padding:10px 13px;border:1.5px solid var(--border-m);border-radius:9px;font-size:13px;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;color:var(--tna-text);background:var(--surface);outline:none;transition:border-color .15s;box-sizing:border-box}
.tna-li:focus{border-color:var(--ind)}
.tna-ls{width:100%;padding:10px 13px;border:1.5px solid var(--border-m);border-radius:9px;font-size:13px;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;color:var(--tna-text);background:var(--surface);appearance:none;outline:none;cursor:pointer;box-sizing:border-box;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='9' height='6'%3E%3Cpath d='M0 0l4.5 6L9 0z' fill='%239A9893'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:32px}
.tna-l-err{font-size:12px;color:var(--crit);margin:.35rem 0;display:none}
.tna-l-err.sh{display:block}
.tna-l-sub{width:100%;padding:12px 20px;background:var(--ind);color:#fff;border:none;border-radius:9px;font-size:14px;font-weight:700;font-family:'Plus Jakarta Sans',-apple-system,sans-serif;cursor:pointer;transition:opacity .15s;margin-top:.4rem}
.tna-l-sub:hover{opacity:.88}
.tna-l-priv{font-size:10px;color:var(--text-3);text-align:center;margin-top:.7rem;line-height:1.45}

@media(max-width:560px){
  #tna-app-root .ind-grid,#tna-app-root .fr,#tna-app-root .cg,#tna-app-root .dl-grid,.tna-lr,#tna-app-root .rh{grid-template-columns:1fr}
  #tna-app-root .sc{padding:1.4rem}
  #tna-app-root .w-hero h2{font-size:20px}
  #tna-app-root .rh{display:block}
  #tna-app-root .sr-wrap{flex-direction:row;justify-content:flex-start;margin-top:.75rem}
}
</style>

<div class="tna-lp">

<!-- ============================================================
     HERO SECTION
============================================================ -->
<section class="lp-hero">
  <div class="lp-container">
    <div class="lp-hero-badge">🆓 Free Tool — No Signup Required</div>
    <h1>Free Training Needs Assessment Tool —<br><em>Know Exactly Where Your Team Needs to Grow</em></h1>
    <p class="lp-hero-sub">Stop guessing what your employees need to learn. LMSpedia's Training Needs Assessment tool helps L&amp;D managers, HR leaders, and training coordinators identify real skill gaps, prioritize development programs, and allocate training budgets with confidence.</p>
    <div class="lp-hero-actions">
      <a href="#tna-tool" class="lp-btn lp-btn--primary lp-btn--lg lp-scroll-cta">🚀&nbsp; Start Your Free Assessment</a>
    </div>
    <p class="lp-hero-note">No signup required. Get actionable results in under 10 minutes.</p>
  </div>
</section>

<!-- ============================================================
     STATS BAR
============================================================ -->
<section class="lp-stats">
  <div class="lp-container">
    <div class="lp-stats-grid">
      <div class="lp-stat" data-reveal>
        <span class="lp-stat-num" data-count="40">40%</span>
        <span class="lp-stat-desc">Average reduction in wasted training spend after a structured TNA</span>
      </div>
      <div class="lp-stat" data-reveal data-reveal-delay="2">
        <span class="lp-stat-num" data-count="68">68%</span>
        <span class="lp-stat-desc">Of L&amp;D teams report misaligned training programs without a formal TNA process</span>
      </div>
      <div class="lp-stat" data-reveal data-reveal-delay="4">
        <span class="lp-stat-num">3×</span>
        <span class="lp-stat-desc">Higher employee engagement with training programs built from assessed needs</span>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     WHAT IS A TRAINING NEEDS ASSESSMENT?
============================================================ -->
<section class="lp-section lp-section--white" id="what-is-tna">
  <div class="lp-container">
    <div class="lp-definition-grid">
      <div data-reveal>
        <span class="lp-eyebrow">Training Needs Definition</span>
        <h2 class="lp-h2">What Is a Training Needs Assessment?</h2>
        <p class="lp-lead">A training needs assessment (TNA) — also called a training needs analysis — is a systematic process of identifying the gap between your employees' current skills and the competencies required for them to perform their roles effectively. It answers the fundamental question every L&amp;D professional should ask before designing a single course: <strong>What does our workforce actually need to learn?</strong></p>
        <p style="font-size:15px;color:var(--lp-text-2);line-height:1.7;margin-bottom:20px;">Training needs assessment meaning goes beyond simply listing desired skills. It involves collecting data at three levels — organizational, operational (job/task), and individual — to diagnose root causes of performance gaps and determine whether training is even the right solution.</p>
        <div class="lp-callout-quote">
          In short: a training needs assessment tells you <strong>WHO</strong> needs training, on <strong>WHAT</strong> topics, and <strong>WHY</strong> — so you don't spend budget on programs that don't move the needle.
        </div>
      </div>
      <div data-reveal data-reveal-delay="2">
        <p style="font-size:14px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--lp-text-3);margin-bottom:16px;">A well-executed TNA typically covers:</p>
        <ul class="lp-bullet-list">
          <li>Skill gap analysis across teams and departments</li>
          <li>Competency mapping against current and future job requirements</li>
          <li>Employee performance data review and manager input</li>
          <li>Organizational goal alignment with workforce development plans</li>
          <li>Learning and development (L&amp;D) priority-setting and ROI forecasting</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     WHY IT MATTERS
============================================================ -->
<section class="lp-section lp-section--dark" id="why-tna">
  <div class="lp-container">
    <span class="lp-eyebrow">Why It Matters</span>
    <h2 class="lp-h2">Why Organizations Need a Formal<br>Training Needs Assessment Process</h2>
    <p class="lp-lead">Without a structured training needs assessment, most organizations end up in what L&amp;D professionals call the 'spray and pray' cycle — deploying training content broadly and hoping something sticks. The result? Low completion rates, poor knowledge retention, and training budgets that are impossible to justify to leadership.</p>
    <p style="font-size:15px;color:rgba(255,255,255,0.6);margin-bottom:8px;">Here's what happens when training skips the needs analysis step:</p>
    <div class="lp-pain-grid" data-reveal>
      <div class="lp-pain-card">
        <div class="lp-pain-card-title">Misaligned Programs</div>
        <div class="lp-pain-card-body">Training is built around vendor capabilities or historical patterns rather than actual workforce deficiencies.</div>
      </div>
      <div class="lp-pain-card">
        <div class="lp-pain-card-title">Wasted Budget</div>
        <div class="lp-pain-card-body">Resources get funneled into areas where employees are already competent or where training isn't the root solution.</div>
      </div>
      <div class="lp-pain-card">
        <div class="lp-pain-card-title">Low Learner Engagement</div>
        <div class="lp-pain-card-body">Employees disengage from training that feels irrelevant to their day-to-day responsibilities.</div>
      </div>
      <div class="lp-pain-card">
        <div class="lp-pain-card-title">Compliance Risk</div>
        <div class="lp-pain-card-body">Critical regulatory training (HIPAA, OSHA, safety certifications) gets overlooked without a systematic audit.</div>
      </div>
      <div class="lp-pain-card">
        <div class="lp-pain-card-title">Inability to Measure Impact</div>
        <div class="lp-pain-card-body">Without a baseline from TNA, it's impossible to demonstrate L&amp;D's return on investment.</div>
      </div>
    </div>
    <div class="lp-pain-note">
      A formal training needs assessment process is the foundation of any high-performance learning strategy. It's also required documentation for organizations pursuing <strong>ISO 10015</strong>, <strong>OSHA compliance programs</strong>, and accredited professional development frameworks.
    </div>
  </div>
</section>

<!-- ============================================================
     HOW THE TOOL WORKS
============================================================ -->
<section class="lp-section lp-section--warm" id="how-it-works">
  <div class="lp-container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;">
      <div data-reveal>
        <span class="lp-eyebrow">About the Tool</span>
        <h2 class="lp-h2">How LMSpedia's Training Needs Assessment Tool Works</h2>
        <p class="lp-lead">LMSpedia's TNA tool is designed for L&amp;D teams who need structured, data-informed results without spending weeks on manual surveys and spreadsheet analysis.</p>
        <div class="lp-steps-list">
          <div class="lp-step">
            <div class="lp-step-num-wrap"><div class="lp-step-num">1</div><div class="lp-step-line"></div></div>
            <div class="lp-step-content">Answer a guided questionnaire about your organization's strategic goals, current workforce structure, and performance challenges.</div>
          </div>
          <div class="lp-step">
            <div class="lp-step-num-wrap"><div class="lp-step-num">2</div><div class="lp-step-line"></div></div>
            <div class="lp-step-content">Input department-level data including role profiles, manager assessments, and any existing performance review findings.</div>
          </div>
          <div class="lp-step">
            <div class="lp-step-num-wrap"><div class="lp-step-num">3</div><div class="lp-step-line"></div></div>
            <div class="lp-step-content">The tool maps responses across three levels of training needs: organizational, occupational, and individual.</div>
          </div>
          <div class="lp-step">
            <div class="lp-step-num-wrap"><div class="lp-step-num">4</div><div class="lp-step-line"></div></div>
            <div class="lp-step-content">Receive a prioritized training needs report with recommended learning interventions, suggested delivery formats, and budget allocation guidance.</div>
          </div>
          <div class="lp-step">
            <div class="lp-step-num-wrap"><div class="lp-step-num">5</div><div class="lp-step-line"></div></div>
            <div class="lp-step-content">Export your training needs assessment results directly into LMSpedia's LMS to begin building or sourcing learning programs immediately.</div>
          </div>
        </div>
        <p style="font-size:13px;color:var(--lp-text-3);margin-top:16px;">The entire process takes <strong>under 10 minutes</strong> for an initial assessment, with the option to run deeper departmental analyses as needed.</p>
      </div>
      <div data-reveal data-reveal-delay="2">
        <h3 class="lp-h3" style="margin-bottom:20px;">What the Tool Assesses</h3>
        <div class="lp-feature-grid" style="grid-template-columns:1fr 1fr;gap:14px;margin-top:0;">
          <div class="lp-feature-card">
            <span class="lp-feature-icon">📊</span>
            <div class="lp-feature-title">Skill Gap Analysis</div>
            <div class="lp-feature-body">Compares current vs. required competencies across roles and teams</div>
          </div>
          <div class="lp-feature-card">
            <span class="lp-feature-icon">🏢</span>
            <div class="lp-feature-title">Organizational Alignment</div>
            <div class="lp-feature-body">Maps training needs to company-level strategic objectives and KPIs</div>
          </div>
          <div class="lp-feature-card">
            <span class="lp-feature-icon">👤</span>
            <div class="lp-feature-title">Individual Training Needs</div>
            <div class="lp-feature-body">Surfaces employee-level gaps using role benchmarks and self-assessments</div>
          </div>
          <div class="lp-feature-card">
            <span class="lp-feature-icon">📋</span>
            <div class="lp-feature-title">Compliance &amp; Regulatory</div>
            <div class="lp-feature-body">Flags mandatory training requirements by industry, role, and jurisdiction</div>
          </div>
          <div class="lp-feature-card">
            <span class="lp-feature-icon">💰</span>
            <div class="lp-feature-title">Budget Prioritization</div>
            <div class="lp-feature-body">Scores training needs by urgency and business impact to guide spend decisions</div>
          </div>
          <div class="lp-feature-card">
            <span class="lp-feature-icon">📤</span>
            <div class="lp-feature-title">LMS Integration Export</div>
            <div class="lp-feature-body">Pushes assessment outputs directly into LMSpedia's unified LMS platform</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     INDUSTRY APPLICATIONS
============================================================ -->
<section class="lp-section lp-section--white" id="industries">
  <div class="lp-container">
    <div style="text-align:center;max-width:660px;margin:0 auto 12px;" data-reveal>
      <span class="lp-eyebrow">Industry Applications</span>
      <h2 class="lp-h2">Training Needs Assessment Across Key Industries</h2>
      <p class="lp-lead">Training needs vary significantly by sector. LMSpedia's TNA tool is built with industry-specific logic to surface the most relevant gaps in your context.</p>
    </div>
    <div class="lp-table-wrap" data-reveal>
      <table class="lp-table">
        <thead>
          <tr>
            <th>Industry</th>
            <th>Key Training Needs Identified</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="lp-table-industry">🏥 Healthcare</td>
            <td>Clinical competency updates, HIPAA compliance training, patient safety protocols, new medical technology adoption, mandatory continuing education (CME/CEU)</td>
          </tr>
          <tr>
            <td class="lp-table-industry">🏨 Hospitality</td>
            <td>Guest experience standards, food safety and hygiene (ServSafe), POS and booking system proficiency, upselling techniques, seasonal onboarding at scale</td>
          </tr>
          <tr>
            <td class="lp-table-industry">🏭 Manufacturing</td>
            <td>OSHA safety certifications, equipment operation and maintenance, lean/Six Sigma methodologies, quality control procedures, ISO compliance training</td>
          </tr>
          <tr>
            <td class="lp-table-industry">💻 Software/Tech</td>
            <td>Agile and DevOps practices, cybersecurity awareness, cloud platform proficiency (AWS, Azure), coding language updates, product knowledge for customer-facing teams</td>
          </tr>
          <tr>
            <td class="lp-table-industry">🏦 Finance</td>
            <td>Regulatory compliance (SOX, FINRA, AML), financial product knowledge, risk management frameworks, data privacy regulations, ESG reporting standards</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="lp-industry-sections">
      <div class="lp-industry-block" data-reveal>
        <h3>Training Needs Assessment in the Healthcare Industry</h3>
        <p>The healthcare industry operates under some of the most stringent training compliance requirements of any sector. Training needs assessment in healthcare goes beyond skill development — it directly impacts patient safety outcomes, regulatory standing, and clinical accreditation. Key areas include HIPAA training (federally mandated and typically required annually), Joint Commission standards, nurse competency validation, and new EMR/EHR system adoption. A structured TNA helps healthcare organizations identify which staff groups are at compliance risk and which clinical skills require urgent upskilling.</p>
        <p style="margin-top:12px;font-size:14px;color:var(--lp-text-3);font-style:italic;">Related compliance question: <em>How often does HIPAA training need to be completed?</em> Most healthcare organizations require HIPAA training at hire and annually thereafter, though specific intervals may vary by state law and internal policy.</p>
      </div>
      <div class="lp-industry-block" data-reveal>
        <h3>Training Needs Assessment in the Hospitality Industry</h3>
        <p>High turnover, seasonal staffing surges, and direct impact on customer experience make training needs assessment in the hospitality industry both critical and challenging. A TNA helps hospitality operators move beyond generic onboarding toward targeted skill-building: identifying which front-of-house staff need service recovery training, which kitchen teams need food safety refreshers, and where technology adoption (contactless payments, booking platforms) is lagging.</p>
      </div>
      <div class="lp-industry-block" data-reveal>
        <h3>Training Needs Assessment in the Manufacturing Industry</h3>
        <p>In manufacturing, training gaps carry direct operational risk. Undertrained machine operators create safety incidents; under-certified workers create compliance violations. Training needs assessment in manufacturing must account for OSHA requirements (who needs OSHA training depends on role, work environment, and task-specific hazards), shift-based workforce logistics, and the growing need for digital literacy as factories adopt automation and IoT technologies.</p>
      </div>
      <div class="lp-industry-block" data-reveal>
        <h3>Training Needs Assessment in the Software Industry</h3>
        <p>The software industry faces a uniquely dynamic training challenge: the skills required today may be partially obsolete within 18 months. Training needs assessment in the software industry requires identifying not just current skill gaps but emerging capability requirements — AI/ML literacy, cloud-native architecture, zero-trust security practices. A good TNA in this sector also examines cross-functional training needs between engineering, product, and customer success teams.</p>
      </div>
      <div class="lp-industry-block" data-reveal>
        <h3>Training Needs Assessment in the Finance Industry</h3>
        <p>Financial services is one of the most compliance-heavy industries for workforce training. Training needs assessment in the finance industry must capture mandatory regulatory training schedules (SOX, FINRA Series certifications, AML/KYC), identify gaps in financial product knowledge across advisor and relationship manager populations, and surface soft skills training needs in client-facing roles. A robust TNA process protects the organization from regulatory penalties and client trust erosion.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     TNA FOR LMS USERS
============================================================ -->
<section class="lp-section lp-section--warm" id="lms-users">
  <div class="lp-container lp-container--narrow">
    <div data-reveal>
      <span class="lp-eyebrow">TNA for LMS Users</span>
      <h2 class="lp-h2">Training Needs Assessment for LMS-Driven Organizations</h2>
      <p class="lp-lead">If your organization runs learning programs through an LMS (Learning Management System), a training needs assessment is the upstream step that determines what content lives in your LMS, who it's assigned to, and how completion is tracked. Without TNA feeding your LMS strategy, you end up with a content library that grows organically — and a learner experience that feels like random assignment rather than purposeful development.</p>
      <p style="font-size:15px;color:var(--lp-text-2);line-height:1.7;margin-bottom:20px;">LMSpedia is a unified LMS + TMS + LXP platform. That means your TNA output doesn't sit in a spreadsheet — it directly informs:</p>
      <ul class="lp-bullet-list">
        <li>Learning path configuration for specific roles, departments, and performance levels</li>
        <li>Automated training assignment rules based on job function, onboarding stage, or compliance deadline</li>
        <li>Content gap identification (what needs to be built vs. sourced vs. retired)</li>
        <li>Manager dashboards showing team training completion against assessed needs</li>
        <li>ROI reporting that connects training activity to the gaps originally identified in the TNA</li>
      </ul>
      <div class="lp-lms-quote">
        LMSpedia's flat-rate pricing model means you pay based on admin users — not per learner. That makes enterprise-wide TNA-informed training programs financially scalable in a way per-seat LMS platforms simply aren't.
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     TNA QUESTIONNAIRE PREVIEW
============================================================ -->
<section class="lp-section lp-section--white" id="questionnaire">
  <div class="lp-container">
    <div style="text-align:center;max-width:660px;margin:0 auto 40px;" data-reveal>
      <span class="lp-eyebrow">TNA Questionnaire Preview</span>
      <h2 class="lp-h2">Training Needs Assessment Questionnaire: What to Expect</h2>
      <p class="lp-lead">A strong training needs assessment questionnaire gathers data at multiple levels — not just 'what do employees want to learn' but 'what does the business need employees to be able to do.'</p>
    </div>
    <div style="max-width:780px;margin:0 auto;">
      <div class="lp-q-level" data-reveal>
        <div class="lp-q-level-header">Organizational Level</div>
        <div class="lp-q-level-body">
          <div class="lp-q-item">What are your organization's primary strategic goals for the next 12–24 months?</div>
          <div class="lp-q-item">Which business outcomes are currently being limited by workforce capability gaps?</div>
          <div class="lp-q-item">Are there any upcoming technology rollouts, regulatory changes, or market expansions that will require new skills?</div>
        </div>
      </div>
      <div class="lp-q-level" data-reveal data-reveal-delay="2">
        <div class="lp-q-level-header">Operational / Job Task Level</div>
        <div class="lp-q-level-body">
          <div class="lp-q-item">What are the core competencies required for each role or job family?</div>
          <div class="lp-q-item">Where do managers most consistently report performance deficiencies in their teams?</div>
          <div class="lp-q-item">Are there processes or workflows that are inefficient due to knowledge or skill gaps?</div>
        </div>
      </div>
      <div class="lp-q-level" data-reveal data-reveal-delay="3">
        <div class="lp-q-level-header">Individual Level</div>
        <div class="lp-q-level-body">
          <div class="lp-q-item">How do employees rate their own proficiency against their role's required competencies?</div>
          <div class="lp-q-item">What do recent performance reviews, 360 feedback, or assessment data indicate about individual learning needs?</div>
          <div class="lp-q-item">Are there high-potential employees who need development tracks to prepare for future roles?</div>
        </div>
      </div>
      <p style="font-size:13px;color:var(--lp-text-3);text-align:center;margin-top:20px;">The full questionnaire is embedded in LMSpedia's TNA tool and takes approximately 8–12 minutes to complete for a standard team or department assessment.</p>
    </div>
  </div>
</section>

<!-- ============================================================
     HOW TO CONDUCT A TNA
============================================================ -->
<section class="lp-section lp-section--dark" id="how-to-conduct">
  <div class="lp-container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;">
      <div data-reveal>
        <span class="lp-eyebrow">How-To Section</span>
        <h2 class="lp-h2">How to Conduct a Training Needs Assessment: A Step-by-Step Framework</h2>
        <p class="lp-lead">Whether you use LMSpedia's tool or run the process manually, here is the standard methodology for how to conduct a training needs assessment effectively.</p>
        <p style="font-size:14px;color:rgba(255,255,255,0.55);line-height:1.6;">LMSpedia's TNA tool automates steps 4 through 8, cutting the average time from assessment to actionable training plan from weeks to minutes.</p>
      </div>
      <div class="lp-howto-grid" data-reveal data-reveal-delay="2">
        <div class="lp-howto-step">
          <div class="lp-howto-num">01</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Define scope and objective</strong>
            <p style="color:rgba(255,255,255,0.6);">Are you assessing the entire organization, a specific department, or a particular job role? Clarify what business outcome the TNA is meant to support.</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">02</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Gather organizational data</strong>
            <p style="color:rgba(255,255,255,0.6);">Pull performance metrics, strategic plans, KPIs, turnover data, customer satisfaction scores, and any existing competency frameworks.</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">03</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Identify stakeholders</strong>
            <p style="color:rgba(255,255,255,0.6);">L&amp;D leaders, department heads, direct managers, and HR business partners should all contribute to a thorough training needs analysis.</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">04</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Deploy the TNA questionnaire</strong>
            <p style="color:rgba(255,255,255,0.6);">Use structured surveys, interviews, observation, and focus groups to collect data across organizational, operational, and individual levels.</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">05</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Analyze skill gaps</strong>
            <p style="color:rgba(255,255,255,0.6);">Compare current proficiency levels against required competency benchmarks for each role. Identify gaps by severity and business impact.</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">06</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Prioritize training interventions</strong>
            <p style="color:rgba(255,255,255,0.6);">Not every gap needs a formal training program. Some may be solved through coaching, job aids, or process redesign. Rank gaps by urgency, impact, and training suitability.</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">07</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Document findings &amp; create the TNA report</strong>
            <p style="color:rgba(255,255,255,0.6);">Summarize findings by department, identify high-priority training programs, and document recommended delivery formats (eLearning, ILT, microlearning, etc.).</p>
          </div>
        </div>
        <div class="lp-howto-step">
          <div class="lp-howto-num">08</div>
          <div class="lp-howto-content">
            <strong style="color:#fff;">Feed findings into your LMS or training calendar</strong>
            <p style="color:rgba(255,255,255,0.6);">Translate TNA outputs into learning paths, course assignments, and a training delivery schedule.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     HOW TO IDENTIFY TRAINING NEEDS
============================================================ -->
<section class="lp-section lp-section--warm" id="identifying-needs">
  <div class="lp-container">
    <div style="text-align:center;max-width:640px;margin:0 auto 16px;" data-reveal>
      <span class="lp-eyebrow">Identifying Training Needs</span>
      <h2 class="lp-h2">How to Identify Training Needs of Employees</h2>
      <p class="lp-lead">Knowing how to identify training needs of employees is a foundational L&amp;D skill. The most common approaches include:</p>
    </div>
    <div class="lp-methods-grid" data-reveal>
      <div class="lp-method-card">
        <div class="lp-method-title">Performance Reviews &amp; 360 Feedback</div>
        <div class="lp-method-body">Structured appraisal data is one of the richest sources for individual training needs identification. Look for recurring themes across review cycles.</div>
      </div>
      <div class="lp-method-card">
        <div class="lp-method-title">Competency Assessments &amp; Skills Tests</div>
        <div class="lp-method-body">Role-based assessments provide objective data on proficiency gaps rather than relying solely on self-reporting or manager perception.</div>
      </div>
      <div class="lp-method-card">
        <div class="lp-method-title">Observation &amp; Task Analysis</div>
        <div class="lp-method-body">Watching employees perform job tasks reveals procedural knowledge gaps that don't surface in surveys — particularly useful in manufacturing, healthcare, and field service roles.</div>
      </div>
      <div class="lp-method-card">
        <div class="lp-method-title">Exit Interview Data</div>
        <div class="lp-method-body">Patterns in why employees leave often reveal structural training and development gaps that drove disengagement.</div>
      </div>
      <div class="lp-method-card">
        <div class="lp-method-title">Customer Complaints &amp; Quality Data</div>
        <div class="lp-method-body">Poor customer outcomes or product defects frequently trace back to training gaps in frontline or production teams.</div>
      </div>
      <div class="lp-method-card">
        <div class="lp-method-title">Manager Nominations</div>
        <div class="lp-method-body">Direct managers are often the most accurate source for identifying which team members need development in specific areas.</div>
      </div>
      <div class="lp-method-card">
        <div class="lp-method-title">Learning Management System Data</div>
        <div class="lp-method-body">If you already have an LMS, course completion rates, assessment scores, and learning path progression can surface skill gaps at scale.</div>
      </div>
    </div>
    <div class="lp-lms-quote" style="max-width:780px;margin:40px auto 0;" data-reveal>
      LMSpedia's TNA tool integrates all of these data sources — pulling LMS data automatically and providing structured input forms for performance and manager data — to give you a composite view of training needs across your organization.
    </div>
  </div>
</section>

<!-- ============================================================
     WHY LMSPEDIA
============================================================ -->
<section class="lp-section lp-section--dark" id="why-lmspedia">
  <div class="lp-container">
    <div style="text-align:center;max-width:640px;margin:0 auto 12px;" data-reveal>
      <span class="lp-eyebrow">Why LMSpedia</span>
      <h2 class="lp-h2">Why Run Your Training Needs Assessment with LMSpedia?</h2>
      <p class="lp-lead">LMSpedia is not just a tool for running a one-time training needs assessment. It's a unified LMS + TMS + LXP platform purpose-built to close the loop between identifying training needs and delivering measurable learning outcomes.</p>
    </div>
    <div class="lp-why-grid" data-reveal>
      <div class="lp-why-card">
        <span class="lp-why-icon">🔗</span>
        <div class="lp-why-title">Assessment to Action in One Platform</div>
        <div class="lp-why-body">TNA results feed directly into course assignments, learning paths, and training schedules — no manual handoff required</div>
      </div>
      <div class="lp-why-card">
        <span class="lp-why-icon">📉</span>
        <div class="lp-why-title">40% Reduction in Admin Time</div>
        <div class="lp-why-body">Automated needs assessment, content assignment, and reporting eliminate the manual spreadsheet work that slows L&amp;D teams down</div>
      </div>
      <div class="lp-why-card">
        <span class="lp-why-icon">💸</span>
        <div class="lp-why-title">Flat-Rate Pricing</div>
        <div class="lp-why-body">Pay per admin user, not per learner — enterprise-wide TNA and training delivery without per-seat cost explosions</div>
      </div>
      <div class="lp-why-card">
        <span class="lp-why-icon">🤖</span>
        <div class="lp-why-title">AI-Powered Authoring</div>
        <div class="lp-why-body">Use LMSpedia's AI authoring tools to build training content that directly addresses gaps surfaced in your TNA</div>
      </div>
      <div class="lp-why-card">
        <span class="lp-why-icon">🏭</span>
        <div class="lp-why-title">Industry-Specific Logic</div>
        <div class="lp-why-body">TNA framework includes pre-configured compliance and competency templates for healthcare, manufacturing, finance, hospitality, and tech</div>
      </div>
      <div class="lp-why-card">
        <span class="lp-why-icon">📊</span>
        <div class="lp-why-title">L&amp;D ROI Reporting</div>
        <div class="lp-why-body">Track whether training programs actually closed the gaps identified in your assessment — and report impact to leadership</div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SOCIAL PROOF
============================================================ -->
<section class="lp-section lp-section--white" id="testimonials">
  <div class="lp-container">
    <div style="text-align:center;max-width:560px;margin:0 auto 8px;" data-reveal>
      <span class="lp-eyebrow">Social Proof</span>
      <h2 class="lp-h2">What L&amp;D Leaders Say About Structured TNA</h2>
    </div>
    <div class="lp-testimonials" data-reveal>
      <div class="lp-testimonial">
        <p class="lp-testimonial-text">"Before we had a structured training needs assessment process, we were essentially guessing at what to build. Half our course library was never touched. After running a proper TNA, we retired 30% of our content and reallocated that budget to programs employees actually needed."</p>
        <div class="lp-testimonial-author">— L&amp;D Manager, Mid-Market Manufacturing Company</div>
      </div>
      <div class="lp-testimonial">
        <p class="lp-testimonial-text">"The most valuable thing about running a TNA before building your training plan is that it forces alignment between HR, L&amp;D, and line managers. Everyone finally agreed on what 'good' looked like for each role."</p>
        <div class="lp-testimonial-author">— Head of People Development, Regional Healthcare Network</div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     THE EMBEDDED TNA TOOL
============================================================ -->
<section class="lp-tool-section" id="tna-tool">
  <div class="lp-container">
    <div class="lp-tool-header" data-reveal>
      <span class="lp-eyebrow">Free Tool</span>
      <h2 class="lp-h2">Run Your Training Needs Assessment Now</h2>
      <p class="lp-lead" style="max-width:560px;margin:0 auto;">Select your industry below to begin. Takes under 10 minutes. Your personalized gap analysis report is free.</p>
    </div>

    <!-- ══════════════════════════════════════════════════════════
         TNA TOOL APP ROOT
    ══════════════════════════════════════════════════════════ -->
    <div id="tna-app-root">

      <!-- HEADER -->
      <div class="hdr">
        <div class="hdr-logo">
          <svg viewBox="0 0 22 22" fill="none"><path d="M11 2l2.5 5.5H19l-4.5 3.5 2 6-5.5-3.5L5.5 17l2-6L3 7.5h5.5L11 2z" fill="white"/></svg>
        </div>
        <div>
          <h2>Training Needs Analyzer</h2>
          <p>Identify skill gaps · Prioritize training · Generate reports</p>
        </div>
      </div>

      <!-- PROGRESS -->
      <div id="prog">
        <div class="ps" id="ps1"><div class="pn">1</div><span>Organization</span></div>
        <div class="pl"></div>
        <div class="ps" id="ps2"><div class="pn">2</div><span>Role</span></div>
        <div class="pl"></div>
        <div class="ps" id="ps3"><div class="pn">3</div><span>Certifications</span></div>
        <div class="pl"></div>
        <div class="ps" id="ps4"><div class="pn">4</div><span>Self-Assessment</span></div>
      </div>

      <!-- S0: WELCOME -->
      <div id="s0" class="scr on">
        <div class="w-hero">
          <div class="w-badge">Free Assessment Tool</div>
          <h2>Know exactly what training<br>your team <span>actually needs</span></h2>
          <p>Answer a few questions and get a personalized skill gap analysis, prioritized training roadmap, and two downloadable reports — in under 5 minutes.</p>
        </div>
        <div class="ind-grid" id="ind-grid"></div>
      </div>

      <!-- S1: ORGANIZATION -->
      <div id="s1" class="scr">
        <div class="sc">
          <div class="s-tag">Step 1 of 4</div>
          <h2>Tell us about your organization</h2>
          <p>We apply the correct compliance standards and benchmarks for your specific context.</p>
          <div class="fr">
            <div class="fl"><label>Organization / Facility Type</label><select id="fac-type"><option value="">Select...</option></select></div>
            <div class="fl"><label>Compliance Region</label><select id="region"><option value="">Select...</option></select></div>
          </div>
          <div class="fl"><label>Department</label><select id="dept"><option value="">Select...</option></select></div>
          <div id="hz-sec" style="display:none">
            <div class="fl">
              <label>Workplace Hazard Types <span style="font-weight:400;text-transform:none;color:var(--text-3)">(select all that apply)</span></label>
              <div class="hz-grid" id="hz-grid"></div>
              <div class="fn">Activates additional required training modules beyond the standard role profile.</div>
            </div>
          </div>
          <div class="fe" id="s1e">Please complete all required fields.</div>
          <div class="nav">
            <button class="btn btn-s" onclick="tnaGo('s0')">← Back</button>
            <button class="btn btn-p" onclick="tnaStep2()">Continue →</button>
          </div>
        </div>
      </div>

      <!-- S2: ROLE -->
      <div id="s2" class="scr">
        <div class="sc">
          <div class="s-tag">Step 2 of 4</div>
          <h2>Select role and experience level</h2>
          <p>The required training profile is calibrated to role complexity and experience.</p>
          <div class="fl"><label>Role / Job Title</label><select id="role-sel"><option value="">Select role...</option></select></div>
          <div class="fl">
            <label>Experience Level</label>
            <div class="ep-grid">
              <button class="ep" data-v="entry" onclick="tnaSelExp(this)">Entry (0–1 yr)</button>
              <button class="ep" data-v="developing" onclick="tnaSelExp(this)">Developing (1–3 yr)</button>
              <button class="ep" data-v="competent" onclick="tnaSelExp(this)">Competent (3–7 yr)</button>
              <button class="ep" data-v="expert" onclick="tnaSelExp(this)">Expert (7+ yr)</button>
            </div>
            <div class="fn">Entry-level staff have proportionally lower targets — progress is measured realistically.</div>
          </div>
          <div class="fe" id="s2e">Please select both a role and experience level.</div>
          <div class="nav">
            <button class="btn btn-s" onclick="tnaGo('s1')">← Back</button>
            <button class="btn btn-p" onclick="tnaStep3()">Continue →</button>
          </div>
        </div>
      </div>

      <!-- S3: CERTS -->
      <div id="s3" class="scr">
        <div class="sc">
          <div class="s-tag">Step 3 of 4</div>
          <h2>Certifications currently held</h2>
          <p>Select all certifications this staff member currently holds. These count toward their capability score.</p>
          <div class="cg" id="cert-grid"></div>
          <div class="inote"><span>💡</span><span>Mandatory certifications that are missing will appear as Critical priority gaps. Holding a cert credits you with the competency levels it validates.</span></div>
          <div class="nav">
            <button class="btn btn-s" onclick="tnaGo('s2')">← Back</button>
            <button class="btn btn-p" onclick="tnaStep4()">Continue →</button>
          </div>
        </div>
      </div>

      <!-- S4: SELF-ASSESS -->
      <div id="s4" class="scr">
        <div class="sc">
          <div class="s-tag">Step 4 of 4 — Final step</div>
          <h2>Rate current proficiency</h2>
          <p>Rate skill level in each competency domain. 1 = no knowledge, 5 = expert. Combined with your certifications to calculate the gap score.</p>
          <div id="dom-sliders"></div>
          <div class="inote" style="margin-top:.5rem"><span>🔒</span><span>Enter your details next to unlock your free personalized report with full gap analysis, training priorities, and downloadable PDFs.</span></div>
          <div class="nav">
            <button class="btn btn-s" onclick="tnaGo('s3')">← Back</button>
            <button class="btn btn-p" onclick="tnaOpenLead()">Get My Free Report →</button>
          </div>
        </div>
      </div>

      <!-- S5: RESULTS -->
      <div id="s5" class="scr">
        <div class="rh">
          <div class="rm">
            <h2 id="r-title"></h2>
            <p id="r-sub"></p>
            <div class="rbgs" id="r-bgs"></div>
          </div>
          <div class="sr-wrap">
            <div class="sr">
              <svg viewBox="0 0 88 88"><circle cx="44" cy="44" r="37" fill="none" stroke="#ECEAE4" stroke-width="6"/><circle id="r-arc" cx="44" cy="44" r="37" fill="none" stroke-width="6" stroke-linecap="round" stroke-dasharray="232.48" stroke-dashoffset="232.48"/></svg>
              <div class="sr-in"><div class="sr-n" id="r-sc">—</div><div class="sr-p">%</div></div>
            </div>
            <div class="sr-lbl">Overall Readiness</div>
          </div>
        </div>
        <div class="rc"><div class="rst">Training Priorities — Ordered by Urgency</div><div id="r-pri"></div></div>
        <div class="rc"><div class="rst">Competency Domain Gap Analysis</div><div id="r-gaps"></div><div style="display:flex;gap:1rem;margin-top:.6rem;font-size:10px;color:var(--text-3)"><span><span style="display:inline-block;width:10px;height:7px;background:#DEDAD3;border-radius:2px;margin-right:3px;vertical-align:middle"></span>Required</span><span><span id="cl-leg" style="display:inline-block;width:10px;height:7px;border-radius:2px;margin-right:3px;vertical-align:middle"></span>Current</span></div></div>
        <div class="rc"><div class="rst">Mandatory Compliance Requirements</div><div id="r-comp"></div></div>
        <div class="rc">
          <div class="rst">Download Your Results</div>
          <div class="dl-grid">
            <button class="dl-btn dl-r" onclick="dlReport(this)">
              <div class="dl-ic">📊</div>
              <div><span class="dl-tm">Full Assessment Report</span><span class="dl-ts">PDF · Gap analysis + training plan</span></div>
              <div class="dl-spin" id="sp-r"></div>
            </button>
            <button class="dl-btn dl-q" onclick="dlQuestionnaire(this)">
              <div class="dl-ic">📋</div>
              <div><span class="dl-tm">TNA Questionnaire</span><span class="dl-ts">PDF · Team self-assessment form</span></div>
              <div class="dl-spin" id="sp-q"></div>
            </button>
          </div>
          <div class="dl-restart" onclick="tnaRestart()">← Start a new assessment</div>
        </div>
      </div>

    </div><!-- #tna-app-root -->

    <!-- LEAD MODAL -->
    <div id="tna-lo">
      <div id="tna-lm">
        <div class="tna-lm-badge">✓ Your report is ready</div>
        <h3>Get your free personalized report</h3>
        <p>Enter your details to unlock your full Training Needs Analysis — skill gap heatmap, prioritized training roadmap, and two downloadable PDFs.</p>
        <div class="tna-lr">
          <input class="tna-li" id="l-n" type="text" placeholder="Full name *">
          <input class="tna-li" id="l-t" type="text" placeholder="Job title *">
        </div>
        <input class="tna-li" id="l-c" type="text" placeholder="Company / Organization *" style="width:100%;margin-bottom:.55rem;display:block;">
        <input class="tna-li" id="l-e" type="email" placeholder="Work email address *" style="width:100%;margin-bottom:.55rem;display:block;">
        <select class="tna-ls" id="l-s" style="margin-bottom:.55rem">
          <option value="">Company size *</option>
          <option value="1-50">1–50 employees</option>
          <option value="51-200">51–200 employees</option>
          <option value="201-1000">201–1,000 employees</option>
          <option value="1001+">1,000+ employees</option>
        </select>
        <div class="tna-l-err" id="l-err">Please complete all required fields.</div>
        <button class="tna-l-sub" onclick="tnaSubmitLead()">Unlock My Free Report →</button>
        <p class="tna-l-priv">🔒 Your data is used to deliver your report and may be used to follow up with relevant LMS solutions. We never spam.</p>
      </div>
    </div>

  </div><!-- .lp-container -->
</section>

<!-- ============================================================
     PRIMARY CTA SECTION
============================================================ -->
<section class="lp-cta-section" id="cta">
  <div class="lp-container" style="position:relative;z-index:1;">
    <div data-reveal>
      <span class="lp-eyebrow" style="background:rgba(29,158,117,0.18);color:var(--lp-green);">Primary CTA</span>
      <h2 class="lp-h2" style="color:#fff;max-width:640px;margin:0 auto 12px;">Start Your Training Needs Assessment — Free</h2>
      <p class="lp-lead" style="max-width:540px;margin:0 auto;">You don't need a consultant, a complex survey platform, or weeks of manual analysis. LMSpedia's TNA tool gives your L&amp;D team a structured, data-driven starting point in under 10 minutes.</p>
      <div class="lp-cta-list">
        <div class="lp-cta-list-item"><span style="color:var(--lp-green);font-size:18px;">✅</span> No credit card or signup required</div>
        <div class="lp-cta-list-item"><span style="color:var(--lp-green);font-size:18px;">✅</span> Covers all three levels of training needs (organizational, operational, individual)</div>
        <div class="lp-cta-list-item"><span style="color:var(--lp-green);font-size:18px;">✅</span> Industry-specific templates for healthcare, manufacturing, finance, hospitality, and tech</div>
        <div class="lp-cta-list-item"><span style="color:var(--lp-green);font-size:18px;">✅</span> Instantly export results into LMSpedia's LMS for immediate action</div>
      </div>
      <a href="#tna-tool" class="lp-btn lp-btn--primary lp-btn--lg lp-scroll-cta">🚀&nbsp; Run My Free Training Needs Assessment</a>
      <p class="lp-cta-note">Already a LMSpedia user? <a href="#">Log in to run your TNA directly from your dashboard.</a></p>
    </div>
  </div>
</section>

<!-- ============================================================
     FAQ SECTION
============================================================ -->
<section class="lp-section lp-section--white" id="faq">
  <div class="lp-container lp-container--narrow">
    <div style="text-align:center;margin-bottom:8px;" data-reveal>
      <span class="lp-eyebrow">FAQ</span>
      <h2 class="lp-h2">Frequently Asked Questions About Training Needs Assessment</h2>
    </div>
    <div class="lp-faq-list" data-reveal>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">What is a training needs assessment?</summary>
        <p class="lp-faq-a">A training needs assessment (TNA) is a structured process used by organizations to identify gaps between employees' current skills and the competencies required for effective job performance. It operates at three levels — organizational, operational, and individual — and results in a prioritized list of training interventions aligned to business goals. A TNA ensures training investment is targeted and measurable rather than generic or assumption-driven.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">How do you conduct a training needs assessment?</summary>
        <p class="lp-faq-a">To conduct a training needs assessment, you follow a structured six-to-eight step process: define the assessment scope, gather organizational performance data, engage key stakeholders (managers, HR, L&amp;D), deploy a structured TNA questionnaire, analyze the gap between current and required competencies, prioritize training interventions by business impact, and document findings in a formal TNA report. LMSpedia's TNA tool automates this process end-to-end.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">What is training needs assessment meaning in HR?</summary>
        <p class="lp-faq-a">In HR and L&amp;D contexts, training needs assessment refers to the diagnostic phase of the learning and development cycle. It is the systematic method of determining what training is needed, by whom, and why — before any content is designed or sourced. HR teams use TNA to align workforce development investments with strategic business priorities and to establish a measurable baseline for L&amp;D ROI reporting.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">How to identify training needs of employees?</summary>
        <p class="lp-faq-a">Training needs can be identified through performance reviews and 360-degree feedback, skills and competency assessments, manager nominations, LMS usage and assessment data, observation and task analysis, customer feedback and quality metrics, and exit interview trends. The most reliable approach combines multiple data sources to build a composite view of training needs at individual, team, and organizational levels.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">How to determine training needs in an organization?</summary>
        <p class="lp-faq-a">Determining training needs at the organizational level involves aligning workforce capability gaps with strategic business goals. This means reviewing KPIs and performance shortfalls, mapping required competencies for future business directions (new market entry, technology adoption, regulatory changes), and identifying systemic skill gaps that cut across multiple departments. Organizational-level TNA is typically led by L&amp;D or HR leadership in partnership with senior management.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">Who needs OSHA training?</summary>
        <p class="lp-faq-a">OSHA (Occupational Safety and Health Administration) training requirements vary based on industry, job role, and specific workplace hazards. Generally, any employee who is exposed to occupational hazards — including construction, manufacturing, chemical handling, electrical work, and healthcare environments — is required to receive relevant OSHA training. Employers are responsible for identifying which employees need OSHA training and ensuring that training is conducted before employees are exposed to hazardous conditions.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">How often does HIPAA training need to be completed?</summary>
        <p class="lp-faq-a">Federal HIPAA regulations do not specify a mandatory frequency for HIPAA training, but the U.S. Department of Health and Human Services (HHS) guidance indicates that covered entities must train all workforce members and provide retraining when policies or procedures change materially. In practice, most healthcare organizations require HIPAA training upon hire and annually thereafter as a compliance best practice. Some state regulations impose stricter requirements.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">What is a training needs assessment template?</summary>
        <p class="lp-faq-a">A training needs assessment template is a pre-structured document or questionnaire framework that guides organizations through the TNA process systematically. A standard TNA template includes sections for organizational goals, competency gap analysis, current vs. required skill matrices, priority scoring, and recommended training interventions. LMSpedia's TNA tool functions as an interactive template — guiding users through each step and generating a completed TNA report automatically.</p>
      </details>

      <details class="lp-faq-item">
        <summary class="lp-faq-q">What is the difference between training needs assessment and training needs analysis?</summary>
        <p class="lp-faq-a">Training needs assessment and training needs analysis are often used interchangeably, but there is a nuance. 'Assessment' typically refers to the broader process of gathering data to understand the overall training landscape, while 'analysis' refers to the deeper examination of that data to diagnose root causes and determine specific interventions. In most L&amp;D practice, TNA (as an acronym) covers both — the full cycle from data collection through root cause analysis to recommended learning solutions.</p>
      </details>

    </div>
  </div>
</section>

</div><!-- .tna-lp -->

<!-- ============================================================
     jsPDF CDN
============================================================ -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
(function(){
'use strict';

/* ================================================================
   MAKE.COM WEBHOOK — Replace the URL below with your Make.com webhook
   The payload includes: name, title, company, email, size, industry,
   role, department, experience, score, and top training gaps.
================================================================ */
const MAKE_WEBHOOK_URL = 'https://hook.eu1.make.com/YOUR_WEBHOOK_ID_HERE';

/* ================================================================
   1. INDUSTRY MODULES
================================================================ */
const IND = {

healthcare:{
  id:'healthcare',available:true,
  name:'Healthcare',subtitle:'Hospitals, Clinics & Care Facilities',icon:'🏥',
  color:'#1D9E75',colorL:'#E1F5EE',colorM:'#0F6E56',colorD:'#04342C',
  rgb:[29,158,117],
  facilityTypes:[
    {id:'hospital',name:'Hospital (Acute Care)'},{id:'clinic',name:'Clinic / Outpatient'},
    {id:'ltc',name:'Long-Term / Post-Acute Care'},{id:'home',name:'Home Health Agency'},
    {id:'lab',name:'Diagnostic / Laboratory'}
  ],
  departments:[
    {id:'icu',name:'ICU / Critical Care'},{id:'er',name:'Emergency Department'},
    {id:'medsurg',name:'Medical-Surgical'},{id:'oncology',name:'Oncology'},
    {id:'clab',name:'Clinical Laboratory'},{id:'pharmacy',name:'Pharmacy'},
    {id:'radiology',name:'Radiology / Imaging'},{id:'admin',name:'Healthcare Administration'},
    {id:'ld',name:'Labor & Delivery / OB'}
  ],
  regions:[
    {id:'us_jc',name:'US — Joint Commission / CMS'},{id:'us_cms',name:'US — CMS Only'},
    {id:'uk_nhs',name:'UK — NHS / CQC'},{id:'india_nabh',name:'India — NABH'},{id:'other',name:'Other / International'}
  ],
  domains:[
    {id:'clinical',name:'Clinical Skills',sw:0.8,cw:0.3},
    {id:'patient_safety',name:'Patient Safety',sw:1.0,cw:0.7},
    {id:'compliance',name:'Regulatory Compliance',sw:0.4,cw:1.0},
    {id:'communication',name:'Communication & Teamwork',sw:0.5,cw:0.2},
    {id:'leadership',name:'Leadership & Management',sw:0.2,cw:0.1},
    {id:'research',name:'Research & Quality Improvement',sw:0.1,cw:0.1}
  ],
  roles:[
    {id:'icu_rn',name:'ICU Nurse (RN)',depts:['icu'],base:{clinical:5,patient_safety:5,compliance:4,communication:4,leadership:2,research:2}},
    {id:'er_rn',name:'Emergency Room Nurse (RN)',depts:['er'],base:{clinical:5,patient_safety:5,compliance:4,communication:5,leadership:3,research:2}},
    {id:'medsurg_rn',name:'Med-Surg Nurse (RN)',depts:['medsurg'],base:{clinical:4,patient_safety:4,compliance:4,communication:4,leadership:2,research:2}},
    {id:'nurse_mgr',name:'Nurse Manager / Supervisor',depts:['icu','er','medsurg','oncology','ld'],base:{clinical:4,patient_safety:4,compliance:5,communication:5,leadership:5,research:3}},
    {id:'lab_tech',name:'Lab Technician / MLT',depts:['clab'],base:{clinical:4,patient_safety:3,compliance:5,communication:3,leadership:1,research:3}},
    {id:'pharmacist',name:'Pharmacist (PharmD)',depts:['pharmacy'],base:{clinical:4,patient_safety:5,compliance:5,communication:4,leadership:2,research:3}},
    {id:'pharm_tech',name:'Pharmacy Technician',depts:['pharmacy'],base:{clinical:3,patient_safety:4,compliance:4,communication:3,leadership:1,research:1}},
    {id:'rad_tech',name:'Radiologic Technologist',depts:['radiology'],base:{clinical:4,patient_safety:4,compliance:4,communication:3,leadership:1,research:2}},
    {id:'health_admin',name:'Healthcare Administrator',depts:['admin'],base:{clinical:1,patient_safety:2,compliance:5,communication:4,leadership:4,research:3}},
    {id:'physician',name:'Physician / MD / DO',depts:['icu','er','medsurg','oncology','ld'],base:{clinical:5,patient_safety:5,compliance:4,communication:4,leadership:4,research:4}}
  ],
  expMod:{entry:0.60,developing:0.75,competent:0.90,expert:1.00},
  certifications:[
    {id:'bls',name:'BLS (Basic Life Support)',cov:{clinical:2,patient_safety:3},mand:true,note:'Mandatory — all clinical roles'},
    {id:'acls',name:'ACLS (Advanced Cardiac Life Support)',cov:{clinical:3,patient_safety:4},mand:false},
    {id:'pals',name:'PALS (Pediatric Advanced Life Support)',cov:{clinical:3,patient_safety:4},mand:false},
    {id:'ccrn',name:'CCRN (Critical Care RN — AACN)',cov:{clinical:5,patient_safety:4,research:3},mand:false},
    {id:'hipaa',name:'HIPAA Privacy & Security Training',cov:{compliance:4,communication:2},mand:true,note:'Mandatory — annual requirement'},
    {id:'osha_bbp',name:'OSHA Bloodborne Pathogens',cov:{patient_safety:3,compliance:3},mand:true,note:'OSHA 1910.1030 — annual'},
    {id:'nih_stroke',name:'NIH Stroke Scale Certification',cov:{clinical:3},mand:false},
    {id:'tncc',name:'TNCC (Trauma Nurse Core Curriculum)',cov:{clinical:4,patient_safety:3},mand:false},
    {id:'nrp',name:'NRP (Neonatal Resuscitation Program)',cov:{clinical:3,patient_safety:3},mand:false},
    {id:'ocn',name:'OCN (Oncology Certified Nurse)',cov:{clinical:4,patient_safety:3,research:3},mand:false}
  ],
  complianceFloor:[
    {id:'hipaa_f',name:'HIPAA Privacy & Security',dom:'compliance',urg:'critical',desc:'Annual requirement. All healthcare staff.'},
    {id:'bls_f',name:'BLS Certification (current)',dom:'patient_safety',urg:'critical',desc:'Must be current. All clinical staff.'},
    {id:'infection',name:'Infection Control & Hand Hygiene',dom:'patient_safety',urg:'critical',desc:'Joint Commission standard. All staff.'},
    {id:'fire',name:'Fire Safety (RACE/PASS) Training',dom:'patient_safety',urg:'high',desc:'Annual facility requirement. All staff.'},
    {id:'bbp_f',name:'Bloodborne Pathogens (OSHA 1910.1030)',dom:'compliance',urg:'critical',desc:'Annual requirement. Clinical staff.'},
    {id:'pt_rights',name:'Patient Rights & Abuse Prevention',dom:'compliance',urg:'high',desc:'CMS requirement. All direct care staff.'}
  ],
  questionnaire:{title:'Healthcare Training Needs Assessment Questionnaire',subtitle:'Structured self-assessment for healthcare teams — based on WHO/AACN competency frameworks',sections:[{domain:'Clinical Skills',qs:['How confident are you performing core clinical procedures required for your role?','How well do you understand pharmacology and medication administration for your unit?','How proficient are you with medical equipment, monitoring devices, and technology in your department?','How effectively can you assess patient acuity and recognize clinical deterioration?','How current is your knowledge of evidence-based clinical protocols for your specialty?']},{domain:'Patient Safety',qs:['How well do you understand and apply the National Patient Safety Goals (NPSG)?','How proficient are you in infection control, hand hygiene, and isolation precautions?','How effectively do you identify, report, and respond to adverse events and near-misses?','How well do you understand medication safety practices and error prevention strategies?','How confident are you in fall prevention, restraint protocols, and patient de-escalation?']},{domain:'Regulatory Compliance',qs:['How well do you understand your HIPAA privacy obligations and PHI safeguards?','How current is your knowledge of Joint Commission / CMS accreditation standards?','How confident are you in clinical documentation and medical records requirements?','How well do you understand OSHA regulations applicable to your work environment?','How aware are you of mandatory reporting requirements (infection, abuse, adverse events)?']},{domain:'Communication & Teamwork',qs:['How effectively do you use structured communication tools (SBAR, I-PASS) during handoffs?','How well do you collaborate with interdisciplinary team members to coordinate patient care?','How proficient are you communicating with patients and families from diverse backgrounds?','How confident are you escalating concerns to physicians or rapid response teams?']},{domain:'Leadership & Management',qs:['How well do you manage clinical workload, prioritize tasks, and delegate appropriately?','How effectively do you mentor or preceptor junior team members?','How confident are you leading emergency situations or coordinating rapid responses?','How well do you understand performance management and constructive feedback principles?']},{domain:'Research & Quality Improvement',qs:['How familiar are you with quality improvement methodologies (PDSA, Lean, Six Sigma)?','How well can you interpret clinical data and apply evidence-based practice?','How actively do you participate in QI initiatives, audits, or root cause analysis?','How confident are you using EHR reporting tools or quality dashboards?']}]}
},

manufacturing:{
  id:'manufacturing',available:true,
  name:'Manufacturing',subtitle:'Production, Assembly & Industrial Operations',icon:'🏭',
  color:'#D97706',colorL:'#FEF3E0',colorM:'#92400E',colorD:'#412402',
  rgb:[217,119,6],
  facilityTypes:[
    {id:'general',name:'General Manufacturing / Assembly'},{id:'auto',name:'Automotive / Vehicle Assembly'},
    {id:'chemical',name:'Chemical / Process Manufacturing'},{id:'food_bev',name:'Food & Beverage Production'},
    {id:'aerospace',name:'Aerospace / Defense'},{id:'pharma_mfg',name:'Pharmaceutical Manufacturing'}
  ],
  departments:[
    {id:'production',name:'Production / Assembly Line'},{id:'quality',name:'Quality Control / Assurance'},
    {id:'maintenance',name:'Maintenance & Engineering'},{id:'warehouse',name:'Warehouse & Logistics'},
    {id:'ehs',name:'EHS / Environmental Safety'},{id:'mgmt',name:'Operations Management'}
  ],
  regions:[
    {id:'us_osha',name:'US — OSHA (Federal, 29 CFR 1910)'},{id:'us_cal',name:'US — California (Cal/OSHA)'},
    {id:'eu_iso',name:'EU / UK — ISO 45001'},{id:'other',name:'Other / International'}
  ],
  domains:[
    {id:'safety',name:'Workplace Safety (OSHA)',sw:1.0,cw:0.9},
    {id:'operations',name:'Technical Operations & Equipment',sw:0.7,cw:0.3},
    {id:'quality',name:'Quality & Process Excellence',sw:0.3,cw:0.5},
    {id:'hazmat',name:'Hazardous Materials & Environmental',sw:0.8,cw:0.8},
    {id:'leadership',name:'Leadership & Workforce Development',sw:0.2,cw:0.1},
    {id:'compliance',name:'Regulatory & Compliance Knowledge',sw:0.4,cw:1.0}
  ],
  hazardTypes:[
    {id:'chemical',name:'Chemical Hazards',dom:'hazmat',bonus:1},
    {id:'electrical',name:'Electrical Hazards',dom:'safety',bonus:1},
    {id:'confined',name:'Confined Space Entry',dom:'safety',bonus:1},
    {id:'fall',name:'Fall Hazards (elevated work)',dom:'safety',bonus:1},
    {id:'heavy',name:'Heavy Machinery',dom:'operations',bonus:1}
  ],
  roles:[
    {id:'prod_wkr',name:'Production / Assembly Worker',depts:['production'],base:{safety:4,operations:4,quality:3,hazmat:3,leadership:1,compliance:3}},
    {id:'cnc_op',name:'CNC Operator / Machinist',depts:['production','maintenance'],base:{safety:4,operations:5,quality:4,hazmat:2,leadership:1,compliance:3}},
    {id:'forklift',name:'Forklift / PIV Operator',depts:['warehouse','production'],base:{safety:5,operations:4,quality:2,hazmat:3,leadership:1,compliance:4}},
    {id:'qc_insp',name:'Quality Control Inspector',depts:['quality'],base:{safety:3,operations:4,quality:5,hazmat:2,leadership:2,compliance:4}},
    {id:'maint_tech',name:'Maintenance Technician',depts:['maintenance'],base:{safety:5,operations:5,quality:3,hazmat:4,leadership:2,compliance:4}},
    {id:'wh_assoc',name:'Warehouse / Logistics Associate',depts:['warehouse'],base:{safety:4,operations:3,quality:2,hazmat:3,leadership:1,compliance:3}},
    {id:'ehs_off',name:'EHS / Safety Officer',depts:['ehs'],base:{safety:5,operations:4,quality:3,hazmat:5,leadership:3,compliance:5}},
    {id:'prod_sup',name:'Production Supervisor / Line Lead',depts:['production','mgmt'],base:{safety:5,operations:4,quality:4,hazmat:3,leadership:4,compliance:4}},
    {id:'mfg_eng',name:'Manufacturing / Process Engineer',depts:['production','quality','maintenance'],base:{safety:4,operations:5,quality:5,hazmat:3,leadership:3,compliance:4}},
    {id:'plant_mgr',name:'Plant Manager',depts:['mgmt'],base:{safety:5,operations:4,quality:4,hazmat:4,leadership:5,compliance:5}}
  ],
  expMod:{entry:0.60,developing:0.75,competent:0.90,expert:1.00},
  certifications:[
    {id:'osha10',name:'OSHA 10-Hour General Industry',cov:{safety:2,compliance:2},mand:false,note:'Recommended — all production workers'},
    {id:'osha30',name:'OSHA 30-Hour General Industry',cov:{safety:4,compliance:3,leadership:2},mand:false,note:'Required for supervisors / EHS'},
    {id:'forklift_c',name:'Forklift Operator Cert (OSHA 1910.178)',cov:{safety:3,operations:3},mand:true,note:'Legally required before operating PIVs'},
    {id:'loto',name:'Lockout/Tagout Authorized Worker',cov:{safety:4,operations:3},mand:true,note:'OSHA 1910.147 — equipment maintenance'},
    {id:'hazcom',name:'HazCom / GHS Awareness (OSHA 1910.1200)',cov:{hazmat:3,compliance:2},mand:true,note:'Mandatory near any chemicals'},
    {id:'first_aid',name:'First Aid / CPR Certified',cov:{safety:2},mand:false},
    {id:'sg_gb',name:'Six Sigma Green Belt (ASQ)',cov:{quality:4,operations:3},mand:false},
    {id:'sg_bb',name:'Six Sigma Black Belt (ASQ)',cov:{quality:5,operations:4,leadership:3},mand:false},
    {id:'csp',name:'Certified Safety Professional (CSP)',cov:{safety:5,compliance:4,leadership:3},mand:false,note:'Required — senior EHS roles'},
    {id:'iso9001',name:'ISO 9001 Internal Auditor',cov:{quality:4,compliance:4},mand:false}
  ],
  complianceFloor:[
    {id:'hazcom_f',name:'Hazard Communication (HazCom/GHS) — OSHA 1910.1200',dom:'hazmat',urg:'critical',desc:'Mandatory on hire + new chemical introduction.'},
    {id:'loto_f',name:'Lockout/Tagout (LOTO) — OSHA 1910.147',dom:'safety',urg:'critical',desc:'Required before energy-control maintenance work.'},
    {id:'eap_f',name:'Emergency Action Plan — OSHA 1910.38',dom:'safety',urg:'critical',desc:'All employees — training on hire + annually.'},
    {id:'ppe_f',name:'PPE Selection & Use — OSHA 1910.132',dom:'safety',urg:'high',desc:'Before use of any PPE. Documented per employee.'},
    {id:'bbp_mfg',name:'Bloodborne Pathogens — OSHA 1910.1030',dom:'compliance',urg:'high',desc:'Where exposure risk exists (first aid teams).'},
    {id:'mach_grd',name:'Machine Guarding Awareness — OSHA 1910.212',dom:'safety',urg:'high',desc:'All production workers near equipment.'}
  ],
  questionnaire:{title:'Manufacturing Safety & Skills Training Needs Assessment',subtitle:'Structured self-assessment for manufacturing teams — based on OSHA & ASQ frameworks',sections:[{domain:'Workplace Safety (OSHA)',qs:['How well do you understand OSHA General Industry standards applicable to your role?','How proficient are you in hazard identification, risk assessment, and unsafe condition reporting?','How confident are you responding to workplace emergencies, alarms, and evacuation procedures?','How well do you understand PPE selection, fitting, use, and maintenance requirements?','How proficient are you with Lockout/Tagout (LOTO) energy control procedures?']},{domain:'Technical Operations & Equipment',qs:['How proficient are you operating machinery and equipment specific to your role?','How well do you understand preventive maintenance procedures and pre-operation inspections?','How confident are you reading work orders, technical drawings, or production specifications?','How well do you understand ergonomic principles to prevent musculoskeletal injuries?','How proficient are you with technology, software, or process control systems used in your area?']},{domain:'Quality & Process Excellence',qs:['How well do you understand quality standards and product specifications for your work area?','How proficient are you identifying non-conformances and initiating corrective actions?','How familiar are you with continuous improvement methodologies (Lean, 5S, Six Sigma, Kaizen)?','How well do you understand statistical process control (SPC) and quality measurement tools?']},{domain:'Hazardous Materials & Environmental',qs:['How well do you understand Hazard Communication (HazCom/GHS) and Safety Data Sheets (SDS)?','How proficient are you in safe handling, storage, and disposal of chemicals and hazardous waste?','How aware are you of environmental regulations applicable to your facility operations?','How well do you understand spill response, containment protocols, and emergency reporting?']},{domain:'Leadership & Workforce Development',qs:['How effectively do you lead safety-first behaviors and communicate expectations to your team?','How well do you coach or train new employees on procedures and safety protocols?','How confident are you conducting toolbox talks, safety briefings, or team meetings?','How well do you manage shift handoffs, task delegation, and workflow coordination?']},{domain:'Regulatory & Compliance Knowledge',qs:["How well do you understand OSHA recordkeeping requirements (300 logs, 301 incident reports)?","How familiar are you with your facility's compliance certifications (ISO, AS9100, GMP)?","How well do you understand worker rights under OSHA and the complaint filing process?","How current is your knowledge of regulatory changes affecting your production environment?"]}]}
},

hospitality:{
  id:'hospitality',available:true,
  name:'Hospitality',subtitle:'Hotels, Restaurants & Event Venues',icon:'🏨',
  color:'#7C3AED',colorL:'#EDE9FE',colorM:'#5B21B6',colorD:'#2E1065',
  rgb:[124,58,237],
  facilityTypes:[
    {id:'hotel',name:'Hotel / Resort'},{id:'restaurant',name:'Restaurant / Bar'},
    {id:'catering',name:'Catering / Banqueting'},{id:'event',name:'Event Venue / Conference Centre'},
    {id:'casino',name:'Casino / Gaming Establishment'},{id:'cruise',name:'Cruise / Travel Operation'}
  ],
  departments:[
    {id:'front',name:'Front Office / Guest Services'},{id:'fb',name:'Food & Beverage Service'},
    {id:'kitchen',name:'Kitchen / Culinary'},{id:'housekeeping',name:'Housekeeping'},
    {id:'events',name:'Events & Banqueting'},{id:'revenue',name:'Revenue & Reservations'},
    {id:'security',name:'Security & Safety'},{id:'spa',name:'Spa & Wellness'}
  ],
  regions:[
    {id:'us_fda',name:'US — FDA FSMA / State ABC'},{id:'uk_food',name:'UK — Food Standards Agency'},
    {id:'eu_food',name:'EU — EFSA / Local Authority'},{id:'other',name:'Other / International'}
  ],
  domains:[
    {id:'guest',name:'Guest Experience & Service',sw:0.5,cw:0.2},
    {id:'food_safety',name:'Food Safety & Hygiene',sw:0.7,cw:0.9},
    {id:'operations',name:'Operations & Technology',sw:0.3,cw:0.2},
    {id:'leadership',name:'Leadership & Team Management',sw:0.2,cw:0.1},
    {id:'health_safety',name:'Health, Safety & Security',sw:0.8,cw:0.7},
    {id:'cultural',name:'Cultural Competence & Communication',sw:0.4,cw:0.1}
  ],
  roles:[
    {id:'fd_agent',name:'Front Desk / Guest Services Agent',depts:['front'],base:{guest:5,food_safety:2,operations:3,leadership:1,health_safety:3,cultural:4}},
    {id:'fb_server',name:'F&B Server / Bartender',depts:['fb'],base:{guest:4,food_safety:5,operations:3,leadership:1,health_safety:3,cultural:3}},
    {id:'head_chef',name:'Head Chef / Sous Chef',depts:['kitchen'],base:{guest:3,food_safety:5,operations:4,leadership:4,health_safety:4,cultural:2}},
    {id:'kitchen_staff',name:'Kitchen / Prep Staff',depts:['kitchen'],base:{guest:2,food_safety:5,operations:3,leadership:1,health_safety:3,cultural:2}},
    {id:'hk_sup',name:'Housekeeping Supervisor',depts:['housekeeping'],base:{guest:3,food_safety:2,operations:3,leadership:3,health_safety:4,cultural:3}},
    {id:'hk_att',name:'Room Attendant / Housekeeper',depts:['housekeeping'],base:{guest:3,food_safety:2,operations:2,leadership:1,health_safety:3,cultural:2}},
    {id:'event_coord',name:'Event Coordinator / Banquet Manager',depts:['events'],base:{guest:4,food_safety:3,operations:4,leadership:4,health_safety:3,cultural:4}},
    {id:'revenue_mgr',name:'Revenue / Reservations Manager',depts:['revenue'],base:{guest:3,food_safety:1,operations:5,leadership:3,health_safety:2,cultural:3}},
    {id:'outlet_mgr',name:'Restaurant / Outlet Manager',depts:['fb','kitchen'],base:{guest:4,food_safety:4,operations:4,leadership:5,health_safety:4,cultural:4}},
    {id:'gm',name:'Hotel General Manager',depts:['front','fb','events','revenue'],base:{guest:4,food_safety:3,operations:4,leadership:5,health_safety:4,cultural:5}}
  ],
  expMod:{entry:0.65,developing:0.78,competent:0.90,expert:1.00},
  certifications:[
    {id:'servsafe_h',name:'ServSafe Food Handler',cov:{food_safety:3,health_safety:2},mand:true,note:'Required in most US states — food handling'},
    {id:'servsafe_m',name:'ServSafe Food Manager',cov:{food_safety:5,health_safety:3},mand:false,note:'Required for kitchen supervisors'},
    {id:'tips',name:'TIPS / RBS — Responsible Beverage Service',cov:{health_safety:3,cultural:2},mand:true,note:'State law — all alcohol-serving staff'},
    {id:'haccp',name:'HACCP Certification',cov:{food_safety:5,operations:3},mand:false,note:'Required for kitchen managers at scale'},
    {id:'cpr_hosp',name:'CPR / First Aid / AED',cov:{health_safety:3},mand:false,note:'Required for security, pool, fitness staff'},
    {id:'cha',name:'CHA (Certified Hotel Administrator — AHLA)',cov:{guest:4,leadership:5,operations:4},mand:false},
    {id:'cht',name:'CHT (Certified Hospitality Trainer — AHLA)',cov:{leadership:4,cultural:3},mand:false},
    {id:'food_allergy',name:'Food Allergy Awareness Certification',cov:{food_safety:4,guest:3},mand:false,note:'Strongly recommended — all F&B staff'}
  ],
  complianceFloor:[
    {id:'food_comp',name:'Food Safety & Allergen Awareness Training',dom:'food_safety',urg:'critical',desc:'FDA FSMA. Mandatory — all food handling staff.'},
    {id:'alc_comp',name:'Responsible Beverage / Alcohol Service',dom:'health_safety',urg:'critical',desc:'State ABC laws. Required before serving alcohol.'},
    {id:'fire_hosp',name:'Fire Safety & Emergency Evacuation',dom:'health_safety',urg:'critical',desc:'Local fire authority + OSHA. Annual — all staff.'},
    {id:'osha_hosp',name:'Workplace Safety (OSHA General Industry)',dom:'health_safety',urg:'high',desc:'Hazard communication, chemical safety (housekeeping).'},
    {id:'trafficking',name:'Human Trafficking Awareness',dom:'health_safety',urg:'high',desc:'State law (TX, FL, CA+). Front desk, housekeeping, security.'},
    {id:'pci',name:'Data Privacy / PCI-DSS (Payment Handling)',dom:'operations',urg:'high',desc:'All roles handling credit card or guest PII data.'}
  ],
  questionnaire:{title:'Hospitality Training Needs Assessment Questionnaire',subtitle:'Structured self-assessment for hospitality teams — based on AHLA & EHL competency frameworks',sections:[{domain:'Guest Experience & Service',qs:['How confidently do you handle guest requests, complaints, and service recovery situations?','How well do you personalize service interactions to create memorable guest experiences?','How proficient are you with guest communication across in-person, phone, and digital channels?','How effectively do you anticipate guest needs before they are expressed?']},{domain:'Food Safety & Hygiene',qs:['How well do you understand time-temperature control, cross-contamination prevention, and safe food handling?','How proficient are you in allergen awareness and communication to guests?','How well do you understand personal hygiene standards and illness reporting procedures?','How familiar are you with HACCP principles and critical control points for your role?','How well do you understand cleaning, sanitizing, and chemical handling protocols?']},{domain:'Operations & Technology',qs:['How proficient are you with property management systems (PMS) or point-of-sale (POS) tools?','How well do you understand revenue management principles, occupancy rates, and pricing?','How effectively do you manage scheduling, inventory, or operational workflows in your department?','How confident are you using digital tools, apps, or booking platforms relevant to your role?']},{domain:'Leadership & Team Management',qs:['How effectively do you motivate, delegate to, and support your team members?','How well do you handle performance issues, conflict, and team communication?','How proficient are you in training and onboarding new team members?','How well do you manage resources, labor costs, and team scheduling?']},{domain:'Health, Safety & Security',qs:['How well do you know emergency procedures (fire, evacuation, medical) for your property?','How proficient are you in identifying and reporting security risks and suspicious behavior?','How well do you understand your OSHA obligations and workplace injury prevention protocols?','How confident are you responding to a medical emergency or first aid situation?']},{domain:'Cultural Competence & Communication',qs:['How effectively do you communicate with guests and colleagues from diverse cultural backgrounds?','How well do you adapt your communication style for different guest types and situations?','How aware are you of cultural norms that affect service expectations in your market?','How confident are you working with multilingual guests when language barriers arise?']}]}
},

training_ld:{
  id:'training_ld',available:true,
  name:'Training & L&D',subtitle:'Corporate Learning & Development',icon:'🎓',
  color:'#0284C7',colorL:'#E0F2FE',colorM:'#075985',colorD:'#0C4A6E',
  rgb:[2,132,199],
  facilityTypes:[
    {id:'corp',name:'Corporate L&D Department'},{id:'vendor',name:'Training Company / Vendor'},
    {id:'edu',name:'Higher Education Institution'},{id:'govt',name:'Government / Military'},
    {id:'nonprofit',name:'Non-profit / Association'}
  ],
  departments:[
    {id:'id_dept',name:'Instructional Design'},{id:'el_dev',name:'eLearning Development'},
    {id:'delivery',name:'Training Delivery / Facilitation'},{id:'lms_admin',name:'LMS Administration'},
    {id:'ld_strat',name:'L&D Strategy & Management'},{id:'talent',name:'Talent & Org Development'}
  ],
  regions:[
    {id:'global',name:'Global / International'},{id:'us',name:'US — ATD / SHRM Standards'},
    {id:'uk',name:'UK — CIPD / LPI Standards'},{id:'other',name:'Other / Internal Standards'}
  ],
  domains:[
    {id:'id_design',name:'Instructional Design & Content Dev',sw:0.2,cw:0.4},
    {id:'delivery',name:'Training Delivery & Facilitation',sw:0.2,cw:0.3},
    {id:'tech_lms',name:'Learning Technology & LMS',sw:0.1,cw:0.3},
    {id:'evaluation',name:'Performance Analysis & Evaluation',sw:0.2,cw:0.3},
    {id:'strategy',name:'L&D Strategy & Business Alignment',sw:0.1,cw:0.2},
    {id:'coaching',name:'Talent Development & Coaching',sw:0.2,cw:0.2}
  ],
  roles:[
    {id:'id_spec',name:'Instructional Designer',depts:['id_dept'],base:{id_design:5,delivery:3,tech_lms:3,evaluation:3,strategy:2,coaching:2}},
    {id:'el_dev',name:'eLearning Developer',depts:['el_dev'],base:{id_design:4,delivery:2,tech_lms:5,evaluation:2,strategy:1,coaching:1}},
    {id:'trainer',name:'Corporate Trainer / Facilitator',depts:['delivery'],base:{id_design:3,delivery:5,tech_lms:2,evaluation:3,strategy:2,coaching:4}},
    {id:'lms_adm',name:'LMS Administrator',depts:['lms_admin'],base:{id_design:2,delivery:2,tech_lms:5,evaluation:3,strategy:2,coaching:1}},
    {id:'coord',name:'Training Coordinator',depts:['delivery','lms_admin'],base:{id_design:2,delivery:3,tech_lms:3,evaluation:2,strategy:2,coaching:2}},
    {id:'ld_mgr',name:'L&D Manager / Director',depts:['ld_strat'],base:{id_design:3,delivery:3,tech_lms:3,evaluation:4,strategy:5,coaching:4}},
    {id:'clo',name:'Chief Learning Officer (CLO)',depts:['ld_strat','talent'],base:{id_design:3,delivery:3,tech_lms:3,evaluation:5,strategy:5,coaching:5}},
    {id:'sales_trainer',name:'Sales / Technical Trainer',depts:['delivery'],base:{id_design:3,delivery:5,tech_lms:2,evaluation:3,strategy:2,coaching:4}},
    {id:'lxd',name:'Learning Experience Designer',depts:['id_dept','el_dev'],base:{id_design:5,delivery:2,tech_lms:4,evaluation:3,strategy:2,coaching:2}}
  ],
  expMod:{entry:0.65,developing:0.78,competent:0.90,expert:1.00},
  certifications:[
    {id:'cptd',name:'ATD CPTD (Certified Professional in Talent Development)',cov:{id_design:5,delivery:4,evaluation:4,strategy:4,coaching:4},mand:false,note:'Requires 3+ years experience'},
    {id:'aptd',name:'ATD APTD (Associate Professional — Talent Development)',cov:{id_design:3,delivery:3,evaluation:3,coaching:3},mand:false,note:'Entry/mid-level ATD credential'},
    {id:'cptm',name:'CPTM (Certified Professional Training Manager)',cov:{strategy:4,evaluation:3,coaching:3},mand:false,note:'2+ years in training management'},
    {id:'articulate',name:'Articulate Storyline / Rise Certification',cov:{tech_lms:3,id_design:3},mand:false,note:'Required for eLearning Developer roles'},
    {id:'scorm',name:'SCORM / xAPI / LRS Technical Credential',cov:{tech_lms:4},mand:false,note:'LMS Admin & eLearning Developer'},
    {id:'kirkpatrick',name:'Kirkpatrick Four Levels Evaluation Cert',cov:{evaluation:4,strategy:3},mand:false},
    {id:'facilitation',name:'Facilitation Skills Certification (IAF/ATD)',cov:{delivery:4,coaching:3},mand:false},
    {id:'accessibility',name:'WCAG / Accessibility Compliance Training',cov:{tech_lms:3,id_design:3},mand:false,note:'ADA / Section 508 — eLearning content'}
  ],
  complianceFloor:[
    {id:'adult_learn',name:'Adult Learning Principles (Andragogy)',dom:'id_design',urg:'critical',desc:'Baseline — every trainer and designer must demonstrate this.'},
    {id:'addie',name:'Instructional Design Model (ADDIE or equivalent)',dom:'id_design',urg:'critical',desc:'Universal ID process. Required for all ID and trainer roles.'},
    {id:'tna_meth',name:'Training Needs Analysis (TNA) Methodology',dom:'evaluation',urg:'high',desc:'Core L&D competency — conducting structured needs analysis.'},
    {id:'data_priv',name:'Data Privacy & Learner Records (FERPA / GDPR)',dom:'tech_lms',urg:'high',desc:'Handling learner data. Annual awareness required.'},
    {id:'copyright',name:'Copyright & IP Awareness for Learning Content',dom:'id_design',urg:'high',desc:'Content creation obligations — usage rights and fair use.'},
    {id:'inclusion',name:'Inclusive Design & DEI in Learning',dom:'delivery',urg:'high',desc:'Growing professional standard. All designers and trainers.'}
  ],
  questionnaire:{title:'Training & L&D Professional Training Needs Assessment',subtitle:'Structured self-assessment for L&D teams — based on ATD Capability Model & CIPD standards',sections:[{domain:'Instructional Design & Content Dev',qs:['How proficient are you in applying structured ID models (ADDIE, SAM, or agile design approaches)?','How well do you conduct a learning needs analysis and translate business problems into learning objectives?','How effectively do you design assessments, activities, and practice that align with learning outcomes?','How proficient are you writing scripts, storyboards, and content outlines for training programs?','How well do you apply accessibility (WCAG) and inclusive design principles in your content?']},{domain:'Training Delivery & Facilitation',qs:['How confidently do you facilitate instructor-led training sessions — both in-person and virtually?','How effectively do you manage group dynamics, engagement, and difficult learner situations?','How well do you adapt your delivery style based on learner needs and real-time feedback?','How proficient are you using virtual delivery tools (Zoom, Teams, WebEx) for interactive learning?']},{domain:'Learning Technology & LMS',qs:['How proficient are you administering or operating your LMS (user management, reporting, content uploads)?','How well do you understand eLearning standards (SCORM, xAPI) and their technical requirements?','How effectively do you use authoring tools (Articulate, Lectora, Rise, Captivate) to build eLearning?','How confident are you troubleshooting LMS issues, integrations, and reporting problems?']},{domain:'Performance Analysis & Evaluation',qs:['How well can you design training evaluation using models like Kirkpatrick or Phillips ROI?','How effectively do you analyze learning data and draw actionable conclusions from reports?','How proficient are you distinguishing training problems from performance/process/motivation issues?','How confidently do you present learning impact data to senior stakeholders?']},{domain:'L&D Strategy & Business Alignment',qs:['How effectively do you consult with business leaders to align learning strategy with organizational goals?','How well can you build and manage an L&D budget, prioritize projects, and manage vendor relationships?','How proficient are you translating business KPIs into measurable training objectives?','How confidently do you develop and communicate a multi-year L&D strategy?']},{domain:'Talent Development & Coaching',qs:['How effectively do you coach managers and employees on performance improvement and development?','How well do you identify high-potential talent and design accelerated development programs?','How proficient are you facilitating career conversations, succession planning, or mentoring programs?','How well do you support organizational change initiatives through targeted learning interventions?']}]}
},

software:{
  id:'software',available:true,
  name:'Software / IT',subtitle:'Tech, Engineering & IT Operations',icon:'💻',
  color:'#0F766E',colorL:'#CCFBF1',colorM:'#134E4A',colorD:'#042F2E',
  rgb:[15,118,110],
  facilityTypes:[
    {id:'saas',name:'Software / SaaS Company'},{id:'enterprise_it',name:'Enterprise IT Department'},
    {id:'consulting',name:'IT Consulting / Services'},{id:'startup',name:'Startup / Scale-up'},
    {id:'govt_it',name:'Government / Public Sector IT'},{id:'msp',name:'Managed Service Provider (MSP)'}
  ],
  departments:[
    {id:'eng',name:'Software Engineering'},{id:'devops',name:'DevOps / Platform / SRE'},
    {id:'security',name:'Cybersecurity / InfoSec'},{id:'data',name:'Data & Analytics'},
    {id:'product',name:'Product Management'},{id:'it_support',name:'IT Support / Operations'},
    {id:'qa',name:'QA / Test Engineering'},{id:'ai_ml',name:'AI / Machine Learning'}
  ],
  regions:[
    {id:'us_nist',name:'US — NIST / SOC 2 / HIPAA IT'},{id:'eu_gdpr',name:'EU — GDPR / ISO 27001'},
    {id:'uk',name:'UK — Cyber Essentials / ICO'},{id:'global',name:'Global / Multiple Regions'}
  ],
  domains:[
    {id:'dev_eng',name:'Development & Engineering',sw:0.3,cw:0.3},
    {id:'security',name:'Security & Compliance',sw:0.6,cw:0.9},
    {id:'cloud',name:'Cloud & Infrastructure',sw:0.3,cw:0.4},
    {id:'data_analytics',name:'Data & Analytics',sw:0.2,cw:0.3},
    {id:'delivery',name:'Delivery & Agile Practices',sw:0.2,cw:0.2},
    {id:'architecture',name:'Architecture & System Design',sw:0.2,cw:0.2}
  ],
  roles:[
    {id:'swe',name:'Software Developer / Engineer',depts:['eng'],base:{dev_eng:5,security:3,cloud:3,data_analytics:2,delivery:4,architecture:3}},
    {id:'devops_eng',name:'DevOps / Platform Engineer',depts:['devops'],base:{dev_eng:4,security:4,cloud:5,data_analytics:2,delivery:4,architecture:4}},
    {id:'cloud_arch',name:'Cloud Architect / Solutions Architect',depts:['devops','eng'],base:{dev_eng:4,security:4,cloud:5,data_analytics:3,delivery:3,architecture:5}},
    {id:'sec_analyst',name:'Security Analyst / SOC Analyst',depts:['security'],base:{dev_eng:2,security:5,cloud:3,data_analytics:3,delivery:2,architecture:2}},
    {id:'data_eng',name:'Data Engineer / Data Scientist',depts:['data'],base:{dev_eng:4,security:3,cloud:4,data_analytics:5,delivery:3,architecture:3}},
    {id:'qa_eng',name:'QA / Test Engineer',depts:['qa'],base:{dev_eng:4,security:2,cloud:2,data_analytics:2,delivery:4,architecture:2}},
    {id:'product_mgr',name:'Product Manager',depts:['product'],base:{dev_eng:2,security:2,cloud:2,data_analytics:3,delivery:5,architecture:3}},
    {id:'it_support',name:'IT Support / Help Desk Technician',depts:['it_support'],base:{dev_eng:2,security:3,cloud:2,data_analytics:1,delivery:2,architecture:1}},
    {id:'net_admin',name:'Network / Systems Administrator',depts:['it_support','devops'],base:{dev_eng:2,security:4,cloud:3,data_analytics:2,delivery:2,architecture:3}},
    {id:'ai_eng',name:'AI / ML Engineer',depts:['ai_ml','data'],base:{dev_eng:4,security:3,cloud:4,data_analytics:5,delivery:3,architecture:4}}
  ],
  expMod:{entry:0.60,developing:0.75,competent:0.90,expert:1.00},
  certifications:[
    {id:'aws_saa',name:'AWS Solutions Architect Associate (SAA-C03)',cov:{cloud:4,architecture:3},mand:false,note:'Core for cloud/DevOps roles'},
    {id:'az104',name:'Microsoft Azure Administrator (AZ-104)',cov:{cloud:4,security:2},mand:false},
    {id:'gcp_ace',name:'Google Cloud Associate Cloud Engineer',cov:{cloud:4,architecture:3},mand:false},
    {id:'comptia_sec',name:'CompTIA Security+',cov:{security:3,dev_eng:2},mand:false,note:'DoD 8570 — widely required for security roles'},
    {id:'cissp',name:'CISSP / CISM (Advanced Security)',cov:{security:5,architecture:3},mand:false,note:'Required for senior security roles'},
    {id:'cka',name:'CKA — Certified Kubernetes Administrator',cov:{cloud:4,dev_eng:3},mand:false,note:'DevOps/Platform roles'},
    {id:'istqb',name:'ISTQB Foundation / Advanced (QA)',cov:{dev_eng:3,delivery:3},mand:false,note:'QA / Test Engineer roles'},
    {id:'itil4',name:'ITIL 4 Foundation',cov:{delivery:3,architecture:2},mand:false,note:'IT Support / ITSM roles'},
    {id:'ceh',name:'CEH (Certified Ethical Hacker)',cov:{security:4,dev_eng:2},mand:false},
    {id:'cspo',name:'Certified Scrum Product Owner (CSPO)',cov:{delivery:4,architecture:2},mand:false,note:'Product Management roles'}
  ],
  complianceFloor:[
    {id:'sec_aware',name:'Security Awareness Training (Annual)',dom:'security',urg:'critical',desc:'Mandatory — all staff. Covers phishing, social engineering, data handling.'},
    {id:'data_priv_it',name:'Data Privacy Training (GDPR / CCPA)',dom:'security',urg:'critical',desc:'All staff handling user data. Annual requirement.'},
    {id:'soc2',name:'SOC 2 / ISO 27001 Security Controls',dom:'security',urg:'critical',desc:'All engineering/ops staff at SOC 2 compliant organizations.'},
    {id:'secure_dev',name:'Secure Development / OWASP Top 10',dom:'dev_eng',urg:'high',desc:'All engineers. PCI-DSS mandates for payment systems.'},
    {id:'incident',name:'Incident Response Procedure Training',dom:'security',urg:'high',desc:'Engineering, DevOps, and security staff. Required for SOC 2.'},
    {id:'access_ctrl',name:'Access Control & Least Privilege',dom:'security',urg:'high',desc:'All technical staff. Identity management obligations.'}
  ],
  questionnaire:{title:'Software & IT Training Needs Assessment Questionnaire',subtitle:'Structured self-assessment for technology teams — based on SFIA v9 & NIST frameworks',sections:[{domain:'Development & Engineering',qs:['How proficient are you in the primary programming language(s) required for your role?','How well do you apply software engineering best practices (code review, testing, clean code)?','How effectively do you use version control systems (Git) and code collaboration workflows?','How well do you understand API design, integration patterns, and system interfaces?','How confident are you debugging, troubleshooting, and optimizing code or system performance?']},{domain:'Security & Compliance',qs:['How well do you recognize and respond to common security threats (phishing, social engineering)?','How proficient are you in applying secure coding practices and OWASP Top 10 principles?','How well do you understand data privacy regulations (GDPR, CCPA, HIPAA) relevant to your work?','How effectively do you implement and maintain access controls and identity management?','How confident are you participating in security audits, penetration testing, or incident response?']},{domain:'Cloud & Infrastructure',qs:['How proficient are you with your primary cloud platform (AWS / Azure / GCP)?','How well do you understand containerization, orchestration (Docker/Kubernetes), and microservices?','How confident are you implementing Infrastructure as Code (Terraform, Ansible, CloudFormation)?','How well do you understand cloud cost optimization, scaling, and reliability engineering?']},{domain:'Data & Analytics',qs:['How proficient are you in SQL, data querying, and working with structured/unstructured datasets?','How well do you design, build, or maintain data pipelines and ETL processes?','How effectively do you visualize and communicate data insights to technical and non-technical stakeholders?','How familiar are you with machine learning concepts, model evaluation, and AI tooling?']},{domain:'Delivery & Agile Practices',qs:['How well do you understand and apply Agile / Scrum methodologies in your daily work?','How effectively do you estimate effort, manage backlog, and deliver within sprint commitments?','How proficient are you with CI/CD pipelines, automated testing, and deployment practices?','How well do you collaborate across teams and communicate technical constraints to stakeholders?']},{domain:'Architecture & System Design',qs:['How confidently do you design scalable, resilient, and maintainable system architectures?','How well do you evaluate trade-offs between technical approaches and make reasoned design decisions?','How proficient are you documenting architecture decisions, system diagrams, and technical specs?','How effectively do you conduct or participate in architecture and design reviews?']}]}
},

financial:{
  id:'financial',available:true,
  name:'Financial Services',subtitle:'Banking, Compliance & Finance',icon:'🏦',
  color:'#D85A30',colorL:'#FAECE7',colorM:'#993C1D',colorD:'#4A1B0C',
  rgb:[216,90,48],
  facilityTypes:[
    {id:'retail_bank',name:'Retail / Commercial Bank'},{id:'invest_bank',name:'Investment Bank / Securities Firm'},
    {id:'insurance',name:'Insurance Company'},{id:'fintech',name:'FinTech / Digital Bank'},
    {id:'wealth',name:'Wealth Management / Asset Management'},{id:'payments',name:'Payment Services / Processing'}
  ],
  departments:[
    {id:'retail_ops',name:'Retail Banking / Branch Operations'},{id:'aml_dept',name:'AML / KYC / Compliance'},
    {id:'wealth_dept',name:'Investment & Wealth Management'},{id:'risk_dept',name:'Risk Management & Credit'},
    {id:'digital',name:'Digital Banking / FinTech'},{id:'lending',name:'Credit & Lending'},
    {id:'treasury',name:'Treasury & Capital Markets'}
  ],
  regions:[
    {id:'us_finra',name:'US — FINRA / FinCEN / OCC'},{id:'uk_fca',name:'UK — FCA / PRA'},
    {id:'eu_ema',name:'EU — EBA / ECB / ESMA'},{id:'sg_mas',name:'Singapore — MAS'},
    {id:'other',name:'Other / International'}
  ],
  domains:[
    {id:'aml_compliance',name:'Regulatory & AML/BSA Compliance',sw:0.5,cw:1.0},
    {id:'product_know',name:'Product & Financial Services Knowledge',sw:0.2,cw:0.4},
    {id:'risk',name:'Risk Management & Controls',sw:0.5,cw:0.6},
    {id:'client_ethics',name:'Client Relationship & Ethics',sw:0.3,cw:0.5},
    {id:'digital_fin',name:'Digital & Financial Technology',sw:0.2,cw:0.2},
    {id:'leadership_fin',name:'Leadership & Strategic Management',sw:0.1,cw:0.2}
  ],
  roles:[
    {id:'teller',name:'Bank Teller / Customer Service Rep',depts:['retail_ops'],base:{aml_compliance:4,product_know:4,risk:2,client_ethics:4,digital_fin:2,leadership_fin:1}},
    {id:'loan_off',name:'Loan Officer / Mortgage Specialist',depts:['lending'],base:{aml_compliance:4,product_know:5,risk:4,client_ethics:4,digital_fin:3,leadership_fin:2}},
    {id:'aml_analyst',name:'AML / KYC Analyst',depts:['aml_dept'],base:{aml_compliance:5,product_know:3,risk:4,client_ethics:3,digital_fin:3,leadership_fin:1}},
    {id:'compliance_off',name:'Compliance Officer / BSA Officer',depts:['aml_dept'],base:{aml_compliance:5,product_know:4,risk:5,client_ethics:4,digital_fin:3,leadership_fin:4}},
    {id:'fin_advisor',name:'Financial Advisor / Wealth Manager',depts:['wealth_dept'],base:{aml_compliance:4,product_know:5,risk:4,client_ethics:5,digital_fin:3,leadership_fin:3}},
    {id:'broker',name:'Securities Broker / Registered Rep',depts:['wealth_dept','treasury'],base:{aml_compliance:4,product_know:5,risk:4,client_ethics:5,digital_fin:3,leadership_fin:2}},
    {id:'risk_mgr',name:'Risk Manager / Credit Analyst',depts:['risk_dept'],base:{aml_compliance:4,product_know:4,risk:5,client_ethics:3,digital_fin:3,leadership_fin:3}},
    {id:'branch_mgr',name:'Branch Manager',depts:['retail_ops'],base:{aml_compliance:5,product_know:4,risk:4,client_ethics:5,digital_fin:3,leadership_fin:5}},
    {id:'fintech_analyst',name:'FinTech / Digital Banking Analyst',depts:['digital'],base:{aml_compliance:4,product_know:4,risk:3,client_ethics:3,digital_fin:5,leadership_fin:2}}
  ],
  expMod:{entry:0.60,developing:0.75,competent:0.90,expert:1.00},
  certifications:[
    {id:'cams',name:'CAMS (Certified Anti-Money Laundering Specialist)',cov:{aml_compliance:5,risk:3},mand:false,note:'Global AML gold standard — AML/compliance roles'},
    {id:'ckyca',name:'CKYCA (Certified Know Your Customer Associate)',cov:{aml_compliance:3,client_ethics:2},mand:false,note:'Entry-level AML/KYC roles'},
    {id:'finra_7',name:'FINRA Series 7 (General Securities Rep)',cov:{product_know:4,aml_compliance:3,client_ethics:3},mand:true,note:'Legally required — securities selling roles'},
    {id:'finra_65',name:'FINRA Series 65 / 66 (Investment Adviser)',cov:{product_know:4,client_ethics:4},mand:false,note:'Required — investment advisory roles'},
    {id:'cfp',name:'CFP (Certified Financial Planner)',cov:{product_know:5,client_ethics:4,risk:3},mand:false,note:'Premier — financial planners and wealth managers'},
    {id:'frm',name:'FRM (Financial Risk Manager — GARP)',cov:{risk:5,aml_compliance:3},mand:false,note:'Risk manager and credit analyst roles'},
    {id:'nmls',name:'NMLS License (Mortgage Loan Originator)',cov:{product_know:3,aml_compliance:3},mand:true,note:'Legally required — mortgage lending roles'},
    {id:'cfa',name:'CFA (Chartered Financial Analyst — CFA Institute)',cov:{product_know:5,risk:4},mand:false,note:'Advanced — investment and portfolio roles'}
  ],
  complianceFloor:[
    {id:'aml_annual',name:'AML / BSA Annual Awareness Training',dom:'aml_compliance',urg:'critical',desc:'FinCEN / BSA. Every employee of a financial institution. Annual.'},
    {id:'finra_ce',name:'FINRA Regulatory Element CE (licensed staff)',dom:'aml_compliance',urg:'critical',desc:'Annual. Non-completion suspends license.'},
    {id:'kyc_cdd',name:'KYC / Customer Due Diligence',dom:'aml_compliance',urg:'critical',desc:'FinCEN CDD Rule. All client-onboarding roles.'},
    {id:'glba',name:'Data Security & Privacy (GLBA / GDPR)',dom:'aml_compliance',urg:'high',desc:'Gramm-Leach-Bliley Act. All staff — annual.'},
    {id:'ofac',name:'Sanctions Screening Awareness (OFAC)',dom:'aml_compliance',urg:'high',desc:'All transaction/customer relationship roles.'},
    {id:'fair_lending',name:'Fair Lending / Equal Credit Opportunity',dom:'client_ethics',urg:'high',desc:'All lending and credit roles. ECOA, Fair Housing Act.'}
  ],
  questionnaire:{title:'Financial Services Training Needs Assessment Questionnaire',subtitle:'Structured self-assessment for financial services teams — based on ACAMS, FINRA & GARP frameworks',sections:[{domain:'Regulatory & AML/BSA Compliance',qs:['How well do you understand Anti-Money Laundering (AML) principles, red flags, and reporting obligations?','How proficient are you with Customer Due Diligence (CDD), Enhanced Due Diligence (EDD), and KYC processes?','How well do you understand your FINRA or regulatory CE requirements and maintain compliance?','How effectively do you identify and escalate Suspicious Activity Reports (SARs)?','How familiar are you with OFAC sanctions lists and your obligations for sanctions screening?']},{domain:'Product & Financial Services Knowledge',qs:['How well do you understand the products and services you are responsible for advising on or selling?','How proficient are you in explaining financial products clearly to clients with different levels of financial literacy?','How current is your knowledge of market conditions, regulatory changes, and new product offerings?','How well do you understand suitability requirements for recommending products to specific client profiles?']},{domain:'Risk Management & Controls',qs:['How proficient are you identifying, assessing, and escalating operational and compliance risks?','How well do you understand credit risk assessment principles and underwriting standards?','How effectively do you apply internal controls, dual controls, and segregation of duties?','How well do you understand fraud detection techniques and red flags in transactions or customer behavior?']},{domain:'Client Relationship & Ethics',qs:['How effectively do you build and maintain trusted long-term relationships with clients or customers?','How well do you understand your fiduciary duty, ethical obligations, and conflict-of-interest rules?','How proficiently do you handle client complaints, escalations, and service recovery?','How well do you communicate financial advice, risks, and fees transparently and in plain language?']},{domain:'Digital & Financial Technology',qs:['How proficient are you using digital banking platforms, CRM systems, or FinTech tools relevant to your role?','How well do you understand open banking, API-based services, and digital payment infrastructure?','How effectively do you use data analytics or reporting tools to support business decisions?','How confident are you identifying and responding to cybersecurity and fraud risks in digital channels?']},{domain:'Leadership & Strategic Management',qs:['How effectively do you manage, motivate, and develop your team toward performance targets?','How well do you set goals, track KPIs, and hold team members accountable for compliance and service standards?','How proficiently do you manage regulatory examination preparation and respond to examiner queries?','How confidently do you contribute to strategy, budget planning, and organizational change initiatives?']}]}
}

}; // end IND

/* ================================================================
   2. APPLICATION STATE
================================================================ */
var S = {
  ind:null,facType:'',dept:'',region:'',hazards:[],
  role:'',exp:'',certs:[],selfAssess:{},lead:{},results:null
};

/* ================================================================
   3. CALCULATION ENGINE
================================================================ */
function runAnalysis(){
  const m=IND[S.ind], role=m.roles.find(r=>r.id===S.role), em=m.expMod[S.exp];
  const req={};
  m.domains.forEach(d=>{
    var r=(role.base[d.id]||1)*em;
    if(S.hazards.length&&m.hazardTypes){
      S.hazards.forEach(hid=>{
        const ht=m.hazardTypes.find(h=>h.id===hid);
        if(ht&&ht.dom===d.id) r=Math.min(5,r+ht.bonus*em);
      });
    }
    req[d.id]=Math.round(r*10)/10;
  });
  const certMax={};
  m.domains.forEach(d=>{certMax[d.id]=0;});
  S.certs.forEach(cid=>{
    const c=m.certifications.find(x=>x.id===cid);
    if(c&&c.cov) Object.entries(c.cov).forEach(([dom,lvl])=>{ if(certMax[dom]!==undefined) certMax[dom]=Math.max(certMax[dom],lvl); });
  });
  const cur={};
  m.domains.forEach(d=>{ cur[d.id]=Math.max(certMax[d.id]||0,S.selfAssess[d.id]||1); });
  const dr=m.domains.map(domain=>{
    const r=req[domain.id],c=Math.min(cur[domain.id],r),gap=Math.max(0,r-c);
    const gRatio=r>0?gap/r:0;
    const P=(gRatio*0.40)+(gRatio*(domain.cw||0)*0.35)+(gRatio*(domain.sw||0)*0.25);
    const tier=P>0.55?'critical':P>0.28?'high':P>0.10?'medium':'low';
    return {domain,required:r,current:c,gap,gapRatio:gRatio,P,tier};
  });
  const comp=m.complianceFloor.map(item=>{
    const cc=(certMax[item.dom]||0)>=3,sc=(S.selfAssess[item.dom]||1)>=3;
    return {...item,covered:cc||sc};
  });
  const recs=[];
  comp.filter(c=>!c.covered&&c.urg==='critical').forEach(c=>{
    recs.push({name:c.name,domain:m.domains.find(d=>d.id===c.dom)?.name||c.dom,tier:'critical',timeline:'Immediate — compliance required',isComp:true,desc:c.desc});
  });
  dr.filter(r=>r.gap>=0.4).sort((a,b)=>b.P-a.P).forEach(r=>{
    if(!recs.find(x=>x.domain===r.domain.name&&x.isComp)){
      const tl={critical:'Immediate (within 2 weeks)',high:'Within 30 days',medium:'Within 60 days',low:'Within 90 days'};
      recs.push({name:r.domain.name+' Training',domain:r.domain.name,tier:r.tier,timeline:tl[r.tier],isComp:false,gap:r.gap,required:r.required,current:r.current});
    }
  });
  comp.filter(c=>!c.covered&&c.urg!=='critical').forEach(c=>{
    if(!recs.find(x=>x.name===c.name)) recs.push({name:c.name,domain:m.domains.find(d=>d.id===c.dom)?.name||c.dom,tier:'high',timeline:'Within 30 days',isComp:true,desc:c.desc});
  });
  let tw=0,tc=0;
  dr.forEach(r=>{const w=1+(r.domain.sw||0)+(r.domain.cw||0);tw+=w;tc+=(r.required>0?r.current/r.required:1)*w;});
  const score=Math.round((tc/tw)*100);
  S.results={score,dr,comp,recs,roleName:role.name,indName:m.name,indId:S.ind};
  return S.results;
}

/* ================================================================
   4. PDF UTILITIES
================================================================ */
function hexRgb(hex){const h=hex.replace('#','');return[parseInt(h.slice(0,2),16),parseInt(h.slice(2,4),16),parseInt(h.slice(4,6),16)];}
function pdfFill(doc,hex){const[r,g,b]=hexRgb(hex);doc.setFillColor(r,g,b);}
function pdfText(doc,hex){const[r,g,b]=hexRgb(hex);doc.setTextColor(r,g,b);}
function pdfDraw(doc,hex){const[r,g,b]=hexRgb(hex);doc.setDrawColor(r,g,b);}
function pdfRect(doc,x,y,w,h,hex){pdfFill(doc,hex);doc.rect(x,y,w,h,'F');}
function pdfT(doc,str,x,y,sz,bold,hex){doc.setFontSize(sz);doc.setFont('helvetica',bold?'bold':'normal');pdfText(doc,hex||'#1A1A18');doc.text(String(str),x,y);}
function pdfWrap(doc,str,x,y,maxW,sz,bold,hex){doc.setFontSize(sz);doc.setFont('helvetica',bold?'bold':'normal');pdfText(doc,hex||'#1A1A18');const lines=doc.splitTextToSize(String(str),maxW);lines.forEach((l,i)=>doc.text(l,x,y+i*(sz*1.38)));return lines.length*(sz*1.38);}

/* ================================================================
   5. PDF REPORT
================================================================ */
function dlReport(btn){
  if(!window.jspdf){alert('PDF library not loaded. Please check your internet connection and try again.');return;}
  const spin=btn.querySelector('.dl-spin');spin.style.display='block';btn.disabled=true;
  setTimeout(()=>{try{genReport();}catch(e){console.error(e);alert('PDF generation failed: '+e.message);}finally{spin.style.display='none';btn.disabled=false;}},100);
}
function genReport(){
  const{jsPDF}=window.jspdf;
  const doc=new jsPDF({unit:'pt',format:'letter'});
  const m=IND[S.ind],res=S.results,mc=m.color,PW=612,PH=792,L=40,W=532;
  let y=0;
  const today=new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'});
  function newPage(){doc.addPage();y=50;}
  function chk(need){if(y+need>PH-45)newPage();}
  function footerAll(){const tp=doc.getNumberOfPages();for(let p=1;p<=tp;p++){doc.setPage(p);pdfRect(doc,0,PH-28,PW,28,'#F5F4F0');pdfT(doc,'Training Needs Analysis Report  ·  Confidential  ·  '+today,L,PH-12,7,false,'#9A9893');pdfT(doc,'Page '+p+' of '+tp,W+L-30,PH-12,7,false,'#9A9893');}}
  pdfRect(doc,0,0,PW,160,mc);
  pdfT(doc,'TRAINING NEEDS ANALYSIS REPORT',L,42,8,true,'#ffffff');
  pdfT(doc,m.name.toUpperCase()+' INDUSTRY',L,56,7,false,'#ffffff');
  doc.setFontSize(22);doc.setFont('helvetica','bold');pdfText(doc,'#ffffff');doc.text(res.roleName,L,92);
  pdfT(doc,'Generated: '+today,L,112,8,false,'#ffffff');
  y=178;pdfRect(doc,L,y,W,78,'#F5F4F0');
  pdfT(doc,'PREPARED FOR',L+14,y+16,7,true,'#9A9893');pdfT(doc,S.lead.name||'',L+14,y+32,13,true,'#1A1A18');
  pdfT(doc,(S.lead.title||'')+(S.lead.title&&S.lead.company?' · ':' ')+(S.lead.company||''),L+14,y+46,9,false,'#56544F');
  pdfT(doc,S.lead.email||'',L+14,y+60,9,false,'#56544F');y+=94;
  pdfT(doc,'ASSESSMENT CONTEXT',L,y,7,true,'#9A9893');y+=16;
  const ctx=[['Industry',m.name],['Facility Type',(m.facilityTypes||[]).find(f=>f.id===S.facType)?.name||S.facType],['Department',(m.departments||[]).find(d=>d.id===S.dept)?.name||S.dept],['Role',res.roleName],['Experience',(S.exp||'').charAt(0).toUpperCase()+(S.exp||'').slice(1)+' level'],['Region',(m.regions||[]).find(r=>r.id===S.region)?.name||S.region]];
  ctx.forEach(([lbl,val])=>{pdfT(doc,lbl+':',L,y,9,false,'#9A9893');pdfT(doc,val||'—',L+110,y,9,false,'#1A1A18');y+=15;});y+=18;
  chk(100);pdfT(doc,'OVERALL READINESS SCORE',L,y,7,true,'#9A9893');y+=18;
  const sColor=res.score>=75?'#1D9E75':res.score>=50?'#D97706':'#DC3545';
  doc.setFontSize(46);doc.setFont('helvetica','bold');pdfText(doc,sColor);doc.text(res.score+'%',L,y+38);
  const desc=res.score>=75?'Strong foundation — targeted upskilling recommended':res.score>=50?'Moderate readiness — structured training plan needed':'Critical gaps identified — immediate action required';
  pdfWrap(doc,desc,L+90,y+22,W-100,10,false,'#56544F');y+=56;
  const cnt={};res.recs.forEach(r=>{cnt[r.tier]=(cnt[r.tier]||0)+1;});
  const bcol={critical:['#FFF0F1','#DC3545'],high:['#FEF3E0','#D97706'],medium:['#EDF3FF','#2D6BE4'],low:['#F3F4F6','#6B7280']};
  let bx=L;['critical','high','medium','low'].forEach(t=>{if(cnt[t]){const[bg,fg]=bcol[t];pdfRect(doc,bx,y,88,22,bg);pdfT(doc,cnt[t]+' '+t.toUpperCase(),bx+7,y+15,8,true,fg);bx+=94;}});y+=36;
  newPage();pdfRect(doc,0,0,PW,7,mc);pdfT(doc,'COMPETENCY DOMAIN GAP ANALYSIS',L,30,13,true,'#1A1A18');y=48;pdfT(doc,'Required vs. current proficiency levels across all competency domains',L,y,9,false,'#56544F');y+=22;
  res.dr.forEach(dr=>{chk(55);pdfT(doc,dr.domain.name.toUpperCase(),L,y,8,true,'#9A9893');y+=14;const bW=W-130;const rW=Math.round((dr.required/5)*bW),cW=Math.round((dr.current/5)*bW);pdfRect(doc,L,y,bW,9,'#ECEAE4');pdfRect(doc,L,y,rW,9,'#DEDAD3');const barCol=dr.gap>1.5?'#DC3545':dr.gap>0.4?'#D97706':mc;pdfRect(doc,L,y,cW,9,barCol);pdfT(doc,'Required: '+dr.required.toFixed(1),L+bW+8,y+8,8,false,'#9A9893');y+=13;const gapStr=dr.gap>0.1?'Gap: '+dr.gap.toFixed(1)+' pts  |  Priority: '+dr.tier.toUpperCase():'✓ Met';pdfT(doc,'Current: '+dr.current.toFixed(1)+'  |  '+gapStr,L,y,8,false,'#56544F');y+=22;});
  newPage();pdfRect(doc,0,0,PW,7,mc);pdfT(doc,'TRAINING PRIORITIES',L,30,13,true,'#1A1A18');y=48;pdfT(doc,'Ordered by urgency — address Critical items immediately',L,y,9,false,'#56544F');y+=22;
  res.recs.forEach((rec,i)=>{chk(58);const[bg,fg]=bcol[rec.tier];pdfRect(doc,L,y,W,50,i%2===0?'#FAFAF8':'#FFFFFF');pdfRect(doc,L,y,4,50,fg);pdfT(doc,(i+1)+'.',L+10,y+19,9,true,'#9A9893');pdfT(doc,rec.name,L+26,y+18,10,true,'#1A1A18');pdfT(doc,'Domain: '+rec.domain+'  |  '+rec.timeline+(rec.isComp?'  |  COMPLIANCE REQUIRED':''),L+26,y+32,8,false,'#56544F');pdfRect(doc,W-50,y+14,76,18,bg);pdfT(doc,rec.tier.toUpperCase(),W-44,y+26,7,true,fg);y+=54;});
  newPage();pdfRect(doc,0,0,PW,7,mc);pdfT(doc,'MANDATORY COMPLIANCE REQUIREMENTS',L,30,13,true,'#1A1A18');y=48;pdfT(doc,'These items must be addressed regardless of role or experience level',L,y,9,false,'#56544F');y+=22;
  res.comp.forEach(item=>{chk(52);const[bg,sc]=item.covered?['#E1F5EE','#1D9E75']:['#FFF0F1','#DC3545'];pdfRect(doc,L,y,W,44,bg);pdfRect(doc,L,y,4,44,sc);pdfT(doc,item.covered?'COVERED':'GAP — ACTION REQUIRED',L+12,y+16,7,true,sc);pdfT(doc,item.name,L+12,y+30,10,true,'#1A1A18');y+=50;});
  newPage();pdfRect(doc,0,0,PW,7,mc);pdfT(doc,'RECOMMENDED NEXT STEPS',L,30,13,true,'#1A1A18');y=48;pdfT(doc,'Your prioritized action plan based on this assessment',L,y,9,false,'#56544F');y+=24;
  const steps=[['Immediate','Address all Critical compliance gaps first — these carry legal or safety risk.'],['Week 1–2','Enroll in training modules for High-priority domain gaps.'],['Month 1','Complete Medium-priority training. Schedule a team assessment if applicable.'],['Month 2–3','Address Low-priority gaps and plan for certification renewals.'],['Ongoing','Re-run this assessment every 6–12 months or after any role change.']];
  steps.forEach(([label,text],i)=>{chk(44);pdfRect(doc,L,y,W,40,i%2===0?'#FAFAF8':'#ffffff');pdfRect(doc,L,y,4,40,mc);pdfT(doc,label,L+12,y+16,9,true,'#1A1A18');pdfWrap(doc,text,L+12,y+28,W-30,9,false,'#56544F');y+=45;});
  y+=20;chk(70);pdfRect(doc,L,y,W,60,m.colorL||'#E1F5EE');pdfT(doc,'About This Assessment',L+14,y+18,9,true,mc);pdfT(doc,'Generated by the Training Needs Analyzer — an LMS-powered tool for evidence-based gap analysis.',L+14,y+32,9,false,'#56544F');pdfT(doc,'This report reflects self-reported proficiency and certification data. Verify results with a manager or clinical supervisor.',L+14,y+46,8,false,'#9A9893');
  footerAll();
  doc.save('TNA-Report-'+res.roleName.replace(/[^a-zA-Z0-9]/g,'-')+'.pdf');
}

/* ================================================================
   6. PDF QUESTIONNAIRE
================================================================ */
function dlQuestionnaire(btn){
  if(!window.jspdf){alert('PDF library not loaded.');return;}
  const spin=btn.querySelector('.dl-spin');spin.style.display='block';btn.disabled=true;
  setTimeout(()=>{try{genQuestionnaire();}catch(e){console.error(e);alert('PDF generation failed: '+e.message);}finally{spin.style.display='none';btn.disabled=false;}},100);
}
function genQuestionnaire(){
  const{jsPDF}=window.jspdf;
  const doc=new jsPDF({unit:'pt',format:'letter'});
  const m=IND[S.ind],q=m.questionnaire,mc=m.color,PW=612,PH=792,L=40,W=532;
  let y=0;
  const today=new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'});
  function newPage(){doc.addPage();y=52;}
  function chk(need){if(y+need>PH-50)newPage();}
  pdfRect(doc,0,0,PW,180,mc);
  pdfT(doc,q.title.toUpperCase(),L,48,9,true,'#ffffff');pdfT(doc,q.subtitle,L,64,8,false,'#ffffff');
  pdfT(doc,'Industry: '+m.name,L,94,9,false,'#ffffff');pdfT(doc,'Date of Assessment: '+today,L,110,9,false,'#ffffff');
  pdfT(doc,'Employee Name: ________________________________________',L,138,9,false,'#ffffff');pdfT(doc,'Role / Department: ________________________________________',L+270,138,9,false,'#ffffff');
  pdfT(doc,'Manager Name: ________________________________________',L,158,9,false,'#ffffff');pdfT(doc,'Facility / Location: ________________________________________',L+270,158,9,false,'#ffffff');
  y=198;pdfT(doc,'HOW TO USE THIS QUESTIONNAIRE',L,y,8,true,'#9A9893');y+=16;
  const instr=['Rate your current proficiency for each item on the 1–5 scale below.','1 = No knowledge   2 = Basic awareness   3 = Working knowledge   4 = Proficient   5 = Expert','Be honest — this assessment is for your development, not a performance evaluation.','Discuss your results with your manager or L&D team to create a personalized training plan.'];
  instr.forEach(line=>{pdfWrap(doc,line,L,y,W,9,false,'#56544F');y+=14;});y+=8;
  pdfRect(doc,L,y,W,30,m.colorL||'#E1F5EE');pdfT(doc,'PROFICIENCY SCALE:',L+10,y+12,8,true,mc);
  ['1 — No knowledge','2 — Basic awareness','3 — Working knowledge','4 — Proficient','5 — Expert'].forEach((lbl,i)=>{pdfT(doc,lbl,L+120+i*80,y+12,7,false,'#56544F');pdfDraw(doc,'#9A9893');doc.setLineWidth(0.5);doc.rect(L+116+i*80,y+18,12,10);pdfT(doc,String(i+1),L+120+i*80,y+26,7,true,'#9A9893');});y+=44;
  q.sections.forEach((sec,si)=>{
    chk(80);pdfRect(doc,L,y,W,26,mc);pdfT(doc,(si+1)+'. '+sec.domain.toUpperCase(),L+10,y+17,9,true,'#ffffff');y+=34;
    sec.qs.forEach((qText,qi)=>{
      chk(52);const rowH=Math.max(44,30);if(qi%2===0) pdfRect(doc,L,y,W,rowH,'#FAFAF8');
      pdfT(doc,(qi+1)+'.',L+8,y+16,8,true,'#9A9893');const lines=doc.splitTextToSize(qText,W-95);
      doc.setFontSize(9);doc.setFont('helvetica','normal');pdfText(doc,'#1A1A18');lines.forEach((l,li)=>doc.text(l,L+22,y+16+li*11));
      for(let r=1;r<=5;r++){pdfDraw(doc,'#9A9893');doc.setLineWidth(0.5);pdfFill(doc,'#FFFFFF');doc.rect(W-55+(r-1)*13,y+(rowH/2)-6,11,11,'FD');pdfT(doc,String(r),W-52+(r-1)*13,y+(rowH/2)+3,7,true,'#9A9893');}
      pdfDraw(doc,'#DEDAD3');doc.setLineWidth(0.4);doc.line(L+22,y+rowH-8,W+L-5,y+rowH-8);y+=rowH+3;
    });y+=12;
  });
  const tp=doc.getNumberOfPages();
  for(let p=1;p<=tp;p++){doc.setPage(p);pdfRect(doc,0,PH-28,PW,28,'#F5F4F0');pdfT(doc,q.title+'  ·  '+m.name+'  ·  '+today,L,PH-12,7,false,'#9A9893');pdfT(doc,'Page '+p+' of '+tp,W+L-30,PH-12,7,false,'#9A9893');}
  doc.save('TNA-Questionnaire-'+m.name.replace(/[^a-zA-Z0-9]/g,'-')+'.pdf');
}

/* ================================================================
   7. UI — SCREEN MANAGEMENT
================================================================ */
function tnaGo(id){
  document.querySelectorAll('#tna-app-root .scr').forEach(s=>s.classList.remove('on'));
  document.getElementById(id).classList.add('on');
  const prog=document.getElementById('prog');
  prog.classList.toggle('vis',id!=='s0'&&id!=='s5');
  const map={s1:1,s2:2,s3:3,s4:4,s5:4},cur=map[id]||0;
  [1,2,3,4].forEach(n=>{
    const el=document.getElementById('ps'+n);if(!el)return;
    el.classList.remove('act','done');
    if(n===cur)el.classList.add('act');else if(n<cur)el.classList.add('done');
  });
  document.getElementById('tna-app-root').scrollIntoView({behavior:'smooth',block:'start'});
}

function tnaSetInd(id){
  const m=IND[id];if(!m||!m.available)return;
  S={ind:id,facType:'',dept:'',region:'',hazards:[],role:'',exp:'',certs:[],selfAssess:{},lead:{},results:null};
  const root=document.getElementById('tna-app-root');
  root.style.setProperty('--ind',m.color);root.style.setProperty('--ind-l',m.colorL);
  root.style.setProperty('--ind-m',m.colorM);root.style.setProperty('--ind-d',m.colorD);
  tnaPopulateS1(m);tnaGo('s1');
}

/* ================================================================
   8. STEP 1
================================================================ */
function tnaPopulateS1(m){
  const sel=(id,items)=>{const el=document.getElementById(id);el.innerHTML='<option value="">Select...</option>';items.forEach(x=>{el.innerHTML+=`<option value="${x.id}">${x.name}</option>`;});};
  sel('fac-type',m.facilityTypes||[]);sel('region',m.regions||[]);sel('dept',m.departments||[]);
  const hzSec=document.getElementById('hz-sec'),hzGrid=document.getElementById('hz-grid');
  if(m.hazardTypes&&m.hazardTypes.length){
    hzSec.style.display='block';hzGrid.innerHTML='';
    m.hazardTypes.forEach(h=>{
      const b=document.createElement('button');b.className='hz';b.textContent=h.name;b.dataset.id=h.id;
      b.onclick=function(){this.classList.toggle('sel');const i=S.hazards.indexOf(h.id);i>-1?S.hazards.splice(i,1):S.hazards.push(h.id);};
      hzGrid.appendChild(b);
    });
  }else hzSec.style.display='none';
}
function tnaStep2(){
  const ft=document.getElementById('fac-type').value,dept=document.getElementById('dept').value,reg=document.getElementById('region').value;
  const err=document.getElementById('s1e');
  if(!ft||!dept||!reg){err.classList.add('sh');return;}
  err.classList.remove('sh');S.facType=ft;S.dept=dept;S.region=reg;
  const m=IND[S.ind],rs=document.getElementById('role-sel');
  rs.innerHTML='<option value="">Select role...</option>';
  m.roles.filter(r=>r.depts.includes(dept)).forEach(r=>{rs.innerHTML+=`<option value="${r.id}">${r.name}</option>`;});
  tnaGo('s2');
}

/* ================================================================
   9. STEP 2
================================================================ */
function tnaSelExp(btn){document.querySelectorAll('#tna-app-root .ep').forEach(b=>b.classList.remove('sel'));btn.classList.add('sel');S.exp=btn.dataset.v;}
function tnaStep3(){
  const role=document.getElementById('role-sel').value,err=document.getElementById('s2e');
  if(!role||!S.exp){err.classList.add('sh');return;}
  err.classList.remove('sh');S.role=role;tnaPopulateCerts();tnaGo('s3');
}

/* ================================================================
   10. STEP 3 — CERTIFICATIONS
================================================================ */
function tnaPopulateCerts(){
  const m=IND[S.ind],grid=document.getElementById('cert-grid');
  grid.innerHTML='';S.certs=[];
  m.certifications.forEach(cert=>{
    const div=document.createElement('div');div.className='ci';
    div.innerHTML=`<input type="checkbox" id="cb-${cert.id}"><div><span class="ci-n">${cert.name}</span>${cert.mand?'<span class="ci-m">⚠ Mandatory</span>':''}${cert.note&&!cert.mand?`<span class="ci-s">${cert.note}</span>`:''}</div>`;
    const cb=div.querySelector('input');
    cb.addEventListener('change',function(){div.classList.toggle('sel',this.checked);if(this.checked)S.certs.push(cert.id);else S.certs=S.certs.filter(c=>c!==cert.id);});
    grid.appendChild(div);
  });
}

/* ================================================================
   11. STEP 4 — SELF ASSESSMENT
================================================================ */
function tnaStep4(){tnaPopulateSliders();tnaGo('s4');}
function tnaPopulateSliders(){
  const m=IND[S.ind],cont=document.getElementById('dom-sliders');
  cont.innerHTML='';
  m.domains.forEach(d=>{
    const val=S.selfAssess[d.id]||1,pct=((val-1)/4)*100;
    const div=document.createElement('div');div.className='di';
    div.innerHTML=`<div class="di-top"><span class="di-name">${d.name}</span><span class="di-val" id="dv-${d.id}">${tnaLvlLabel(val)}</span></div><div><input type="range" class="ds" id="sl-${d.id}" min="1" max="5" step="1" value="${val}" style="--pct:${pct}%"></div><div class="sl-labels"><span>1 — None</span><span>2 — Aware</span><span>3 — Working</span><span>4 — Proficient</span><span>5 — Expert</span></div>`;
    cont.appendChild(div);
    div.querySelector('input').addEventListener('input',function(){
      const v=parseInt(this.value);S.selfAssess[d.id]=v;
      this.style.setProperty('--pct',((v-1)/4)*100+'%');
      document.getElementById('dv-'+d.id).textContent=tnaLvlLabel(v);
    });
    S.selfAssess[d.id]=val;
  });
}
function tnaLvlLabel(v){return['','1 — None','2 — Awareness','3 — Working','4 — Proficient','5 — Expert'][v]||v;}

/* ================================================================
   12. LEAD GATE + MAKE.COM INTEGRATION
================================================================ */
function tnaOpenLead(){document.getElementById('tna-lo').classList.add('op');}

function tnaSubmitLead(){
  const n=document.getElementById('l-n').value.trim(),t=document.getElementById('l-t').value.trim();
  const c=document.getElementById('l-c').value.trim(),e=document.getElementById('l-e').value.trim();
  const sz=document.getElementById('l-s').value,err=document.getElementById('l-err');
  if(!n||!t||!c||!e||!sz){err.textContent='Please complete all required fields.';err.classList.add('sh');return;}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e)){err.textContent='Please enter a valid email address.';err.classList.add('sh');return;}
  err.classList.remove('sh');
  S.lead={name:n,title:t,company:c,email:e,size:sz};

  /* ── MAKE.COM WEBHOOK ─────────────────────────────────────────
     Replace MAKE_WEBHOOK_URL at the top of this script.
     Payload sent to Make.com:
       - name, title, company, email, size (from lead form)
       - industry, role, department, experience (assessment context)
       - score (readiness %), top_gaps (top 3 training priorities)
  ──────────────────────────────────────────────────────────── */
  runAnalysis();
  const topGaps=(S.results.recs||[]).slice(0,3).map(r=>r.name).join(', ');
  const payload={
    name:n, title:t, company:c, email:e, company_size:sz,
    industry:S.ind, role:S.role, department:S.dept, experience:S.exp,
    region:S.region, readiness_score:S.results.score,
    top_training_gaps:topGaps,
    assessment_date:new Date().toISOString(),
    source:'lmspedia_tna_landing_page'
  };
  fetch(MAKE_WEBHOOK_URL,{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify(payload)
  }).then(()=>{
    console.log('[TNA] Lead submitted to Make.com successfully.',payload);
  }).catch(err2=>{
    console.warn('[TNA] Make.com webhook failed (non-blocking):',err2);
  });

  document.getElementById('tna-lo').classList.remove('op');
  renderResults();
  tnaGo('s5');
}

/* ================================================================
   13. RESULTS RENDERING
================================================================ */
function renderResults(){
  const res=S.results,m=IND[S.ind];
  document.getElementById('r-title').textContent=res.roleName+' — Training Needs Analysis';
  document.getElementById('r-sub').textContent=m.name+' · '+(m.departments.find(d=>d.id===S.dept)?.name||S.dept)+' · '+(S.exp.charAt(0).toUpperCase()+S.exp.slice(1))+' level · '+S.lead.company;
  const sc=res.score,cc=232.48,off=cc-(sc/100)*cc;
  const arc=document.getElementById('r-arc');
  const col=sc>=75?'#1D9E75':sc>=50?'#D97706':'#DC3545';
  arc.setAttribute('stroke-dashoffset',off);arc.setAttribute('stroke',col);
  const sn=document.getElementById('r-sc');sn.textContent=sc;sn.style.color=col;
  document.getElementById('cl-leg').style.background=m.color;
  const cnt={};res.recs.forEach(r=>{cnt[r.tier]=(cnt[r.tier]||0)+1;});
  const bEl=document.getElementById('r-bgs');bEl.innerHTML='';
  const bcls={critical:'rbg rbg-c',high:'rbg rbg-h',medium:'rbg rbg-m',low:'rbg rbg-l'};
  ['critical','high','medium','low'].forEach(t=>{if(cnt[t])bEl.innerHTML+=`<span class="${bcls[t]}">${cnt[t]} ${t.charAt(0).toUpperCase()+t.slice(1)}</span>`;});
  const pEl=document.getElementById('r-pri');pEl.innerHTML='';
  if(!res.recs.length){pEl.innerHTML='<div style="padding:1rem;text-align:center;color:var(--text-3);font-size:12px">✓ No significant gaps identified. Maintain current certifications and continue professional development.</div>';}
  else{
    const tcls={critical:'pk pk-c',high:'pk pk-h',medium:'pk pk-m',low:'pk pk-l'};
    const tst={critical:'background:var(--crit-bg);color:var(--crit)',high:'background:var(--high-bg);color:var(--high)',medium:'background:var(--med-bg);color:var(--med)',low:'background:var(--low-bg);color:var(--low)'};
    res.recs.forEach((r,i)=>{pEl.innerHTML+=`<div class="pi"><div class="${tcls[r.tier]}">${i+1}</div><div class="pb"><div class="pn2">${r.name}</div><div class="pm">${r.domain} · ${r.timeline}${r.isComp?' · <strong style="color:var(--crit)">Compliance required</strong>':r.gap?` · Gap: ${r.gap.toFixed(1)} pts`:''}</div></div><span class="pt" style="${tst[r.tier]}">${r.tier.toUpperCase()}</span></div>`;});
  }
  const gEl=document.getElementById('r-gaps');gEl.innerHTML='';
  res.dr.forEach(dr=>{
    const rp=(dr.required/5)*100,cp=(dr.current/5)*100;
    const cc2=dr.gap>1.5?'#DC3545':dr.gap>0.4?'#D97706':m.color;
    const gStr=dr.gap>0.1?`Gap: <strong style="color:${cc2}">${dr.gap.toFixed(1)}</strong>`:'<span style="color:var(--ok)">✓ Met</span>';
    gEl.innerHTML+=`<div class="gr"><div class="gt"><span class="gd">${dr.domain.name}</span><span class="gv">Current: <strong>${dr.current.toFixed(1)}</strong> / Required: <strong>${dr.required.toFixed(1)}</strong> · ${gStr}</span></div><div class="gtr"><div class="gr-req" style="width:${rp}%"></div><div class="gr-cur" style="width:${cp}%;background:${cc2}"></div></div></div>`;
  });
  const cEl=document.getElementById('r-comp');cEl.innerHTML='';
  res.comp.forEach(item=>{
    const ok=item.covered,cls=ok?'cr2 cr2-ok':'cr2 cr2-fail',ic=ok?'✅':'❌',sc2=ok?'var(--ok)':'var(--crit)',st=ok?'Covered':'GAP — Action required';
    cEl.innerHTML+=`<div class="${cls}"><span class="cr2-ic">${ic}</span><div><span class="cr2-n">${item.name}</span><span class="cr2-s" style="color:${sc2}">${st}${item.desc?' · '+item.desc:''}</span></div></div>`;
  });
}

function tnaRestart(){
  S={ind:null,facType:'',dept:'',region:'',hazards:[],role:'',exp:'',certs:[],selfAssess:{},lead:{},results:null};
  document.querySelectorAll('#tna-app-root .ep').forEach(b=>b.classList.remove('sel'));
  const root=document.getElementById('tna-app-root');
  root.style.setProperty('--ind','#1D9E75');root.style.setProperty('--ind-l','#E1F5EE');
  root.style.setProperty('--ind-m','#0F6E56');root.style.setProperty('--ind-d','#04342C');
  tnaGo('s0');
}

/* ================================================================
   14. INIT — INDUSTRY CARDS
================================================================ */
function tnaInitCards(){
  const grid=document.getElementById('ind-grid');
  Object.values(IND).forEach(m=>{
    const div=document.createElement('div');
    div.className='ic'+(m.available?'':' lk');
    div.innerHTML=`<span class="ic-em">${m.icon}</span><div class="ic-name">${m.name}</div><div class="ic-sub">${m.subtitle||''}</div><span class="ic-badge ${m.available?'ic-avail':'ic-soon'}">${m.available?'Available':'Coming Soon'}</span>`;
    if(m.available) div.onclick=()=>tnaSetInd(m.id);
    grid.appendChild(div);
  });
}
tnaInitCards();

/* ================================================================
   15. SCROLL REVEAL ANIMATIONS
================================================================ */
(function(){
  const els=document.querySelectorAll('.tna-lp [data-reveal]');
  if(!els.length)return;
  const io=new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){e.target.classList.add('is-visible');io.unobserve(e.target);}
    });
  },{threshold:0.12,rootMargin:'0px 0px -40px 0px'});
  els.forEach(el=>io.observe(el));
})();

/* ================================================================
   16. SMOOTH SCROLL CTA BUTTONS → #tna-tool
================================================================ */
document.querySelectorAll('.lp-scroll-cta').forEach(btn=>{
  btn.addEventListener('click',function(e){
    e.preventDefault();
    const target=document.getElementById('tna-tool');
    if(target){
      target.scrollIntoView({behavior:'smooth',block:'start'});
    }
  });
});

/* ================================================================
   17. STAT COUNTER ANIMATIONS
================================================================ */
(function(){
  const nums=document.querySelectorAll('.lp-stat-num[data-count]');
  if(!nums.length)return;
  const io2=new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        const el=e.target,target=parseInt(el.dataset.count),suffix=el.textContent.replace(/[0-9]/g,'').trim();
        let start=0;const dur=1200,step=Math.ceil(dur/target);
        const timer=setInterval(()=>{start+=1;el.textContent=start+'%';if(start>=target){el.textContent=target+'%';clearInterval(timer);}},step);
        io2.unobserve(el);
      }
    });
  },{threshold:0.5});
  nums.forEach(n=>io2.observe(n));
})();

})(); // end IIFE
</script>

<?php get_footer(); ?>

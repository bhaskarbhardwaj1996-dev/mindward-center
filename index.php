<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mindward Centre for Psychological Wellbeing &amp; Research</title>
<meta name="description" content="Mindward Centre — trauma-informed psychotherapy, assessments, workshops and training in New Delhi. Find the right support for anxiety, trauma, ADHD, relationships and more.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- ============ HEADER / NAV ============ -->
<header class="site-header" id="top">
  <div class="wrap header-inner">
    <a href="#top" class="logo">Mindward</a>

    <nav class="main-nav" id="main-nav" aria-label="Primary">
      <a href="#services">Services</a>
      <a href="#therapists">Team</a>
      <a href="#workshops">Workshops</a>
      <a href="#resources">Resources</a>
      <a href="#contact">Contact</a>
    </nav>

    <div class="header-actions">
      <a href="tel:+919560759305" class="phone-link">+91-9560759305</a>
      <a href="#contact" class="btn btn-primary btn-small">Book a consult</a>
      <button class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<main>

  <!-- ============ HERO ============ -->
  <section class="hero">
    <div class="wrap hero-inner">
      <div class="hero-copy">
        <p class="eyebrow">Psychological wellbeing &amp; research, since 2017</p>
        <h1>Conversations about mental health, held with the same ease as any other kind of care.</h1>
        <p class="hero-sub">Mindward is a Delhi-based practice offering individual and group therapy, assessments, and training — built around evidence-based, trauma-informed, and culturally sensitive care.</p>
        <div class="hero-ctas">
          <a href="#contact" class="btn btn-primary">Book a free 15-min consult</a>
          <a href="#concern-finder" class="btn btn-ghost">Not sure where to start?</a>
        </div>
      </div>
      <div class="hero-visual" aria-hidden="true">
        <svg viewBox="0 0 400 400" class="ripple-art">
          <circle cx="200" cy="200" r="60" class="ripple-c ripple-1"/>
          <circle cx="200" cy="200" r="110" class="ripple-c ripple-2"/>
          <circle cx="200" cy="200" r="160" class="ripple-c ripple-3"/>
        </svg>
      </div>
    </div>
    <div class="wave-divider" aria-hidden="true">
      <svg viewBox="0 0 1440 90" preserveAspectRatio="none"><path d="M0,32 C 240,90 480,0 720,28 C 960,56 1200,10 1440,40 L1440,90 L0,90 Z"></path></svg>
    </div>
  </section>

  <!-- ============ CONCERN / TOPIC FINDER ============ -->
  <section class="concern-finder" id="concern-finder">
    <div class="wrap">
      <p class="eyebrow eyebrow-center">Start here</p>
      <h2 class="section-title center">What brings you here today?</h2>
      <p class="section-lede center">Choose what feels closest, and we'll surface the therapist, resource and workshop most relevant to it.</p>

      <div class="chip-row" role="group" aria-label="Choose a concern">
        <button class="chip is-active" data-concern="anxiety">Anxiety</button>
        <button class="chip" data-concern="trauma">Trauma</button>
        <button class="chip" data-concern="adhd">ADHD</button>
        <button class="chip" data-concern="relationships">Relationships</button>
        <button class="chip" data-concern="burnout">Burnout</button>
        <button class="chip" data-concern="parenting">Parenting</button>
      </div>

      <div class="finder-result" id="finder-result" aria-live="polite">
        <!-- populated by script.js -->
      </div>
    </div>
  </section>

  <!-- ============ SERVICES OVERVIEW ============ -->
  <section class="services" id="services">
    <div class="wrap">
      <p class="eyebrow">What we offer</p>
      <h2 class="section-title">Support that meets you where you are</h2>

      <div class="card-grid card-grid-4">
        <article class="service-card">
          <span class="service-mark" aria-hidden="true"></span>
          <h3>Psychotherapy</h3>
          <p>Individual and group sessions drawing on cognitive, behavioural and trauma-informed approaches, always within a humanistic, client-centred frame.</p>
        </article>
        <article class="service-card">
          <span class="service-mark" aria-hidden="true"></span>
          <h3>Assessments</h3>
          <p>Structured psychological assessments to help clarify what's going on and what kind of support will actually help.</p>
        </article>
        <article class="service-card">
          <span class="service-mark" aria-hidden="true"></span>
          <h3>Workshops &amp; Training</h3>
          <p>Skill-building sessions for individuals, and trauma-informed training and supervision for mental health professionals.</p>
        </article>
        <article class="service-card">
          <span class="service-mark" aria-hidden="true"></span>
          <h3>Suicide Prevention</h3>
          <p>Dedicated support and awareness work, including collaboration with institutions and NGOs on prevention efforts.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ THERAPIST HIGHLIGHTS ============ -->
  <section class="therapists" id="therapists">
    <div class="wrap">
      <p class="eyebrow">Meet the team</p>
      <h2 class="section-title">Shared values, individual working styles</h2>
      <p class="section-lede">Because there's no one approach that fits everyone.</p>

      <div class="card-grid card-grid-4 therapist-grid">
        <article class="therapist-card">
          <div class="therapist-photo" aria-hidden="true">MS</div>
          <h3>Mahika Sharma</h3>
          <p class="role">Clinical Psychologist &middot; Founder</p>
          <p class="tags">Trauma &middot; Self-regulation</p>
        </article>
        <article class="therapist-card">
          <div class="therapist-photo" aria-hidden="true">RM</div>
          <h3>Roohi Mittal</h3>
          <p class="role">Clinical Psychologist</p>
          <p class="tags">Anxiety &middot; Relationships</p>
        </article>
        <article class="therapist-card">
          <div class="therapist-photo" aria-hidden="true">SM</div>
          <h3>Sudipta Majumdar</h3>
          <p class="role">Clinical Psychologist</p>
          <p class="tags">Trauma-informed care</p>
        </article>
        <article class="therapist-card">
          <div class="therapist-photo" aria-hidden="true">VA</div>
          <h3>Vrinda Agarwal</h3>
          <p class="role">Counselling Psychologist</p>
          <p class="tags">ADHD &middot; Parenting</p>
        </article>
      </div>
      <a href="#" class="link-more">Meet the full team &rarr;</a>
    </div>
  </section>

  <!-- ============ ABOUT / TRUST ============ -->
  <section class="trust" id="about">
    <div class="wrap trust-inner">
      <div class="trust-copy">
        <p class="eyebrow">Why Mindward</p>
        <h2 class="section-title">What makes this a safe space</h2>
        <p>The room is designed to be calm and non-stimulating on purpose — plants, soft seating, natural light. It's the same intention behind how we work: no single technique applied to everyone, no rush to diagnose, no judgment about what brought you in.</p>
      </div>
      <ul class="trust-list">
        <li><strong>Registered &amp; evidence-based.</strong> Our clinical psychologists are registered with the Rehabilitation Council of India and trained across multiple modalities.</li>
        <li><strong>Culturally sensitive.</strong> A space built to be accepting of all cultures, backgrounds and identities.</li>
        <li><strong>Beyond the therapy room.</strong> Guest faculty teaching, NGO collaborations, and community mental health work.</li>
      </ul>
    </div>
  </section>

  <!-- ============ WORKSHOPS / ACTIVITIES ============ -->
  <section class="workshops" id="workshops">
    <div class="wrap">
      <p class="eyebrow">Upcoming</p>
      <h2 class="section-title">Workshops &amp; training</h2>

      <div class="card-grid card-grid-3">
        <article class="workshop-card">
          <p class="workshop-tag">For everyone</p>
          <h3>Understanding Anxiety</h3>
          <p>A practical, psychoeducation-led session on recognising and working with anxiety day-to-day.</p>
        </article>
        <article class="workshop-card">
          <p class="workshop-tag">For professionals</p>
          <h3>Trauma-Informed Practice</h3>
          <p>Supervision-linked training for clinicians building trauma-informed skills into their own practice.</p>
        </article>
        <article class="workshop-card">
          <p class="workshop-tag">For families</p>
          <h3>Parenting Through the Hard Days</h3>
          <p>Tools for parents navigating their child's emotional and behavioural challenges with less overwhelm.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ RESOURCES ============ -->
  <section class="resources" id="resources">
    <div class="wrap">
      <p class="eyebrow">Read &amp; learn</p>
      <h2 class="section-title">From the resource library</h2>

      <div class="card-grid card-grid-3">
        <article class="resource-card">
          <p class="resource-tag">Burnout</p>
          <h3>Best Strategies to Prevent Burnout</h3>
        </article>
        <article class="resource-card">
          <p class="resource-tag">Reflection</p>
          <h3>Wait &mdash; Live a Little Longer</h3>
        </article>
        <article class="resource-card">
          <p class="resource-tag">Identity</p>
          <h3>Be.</h3>
        </article>
      </div>
      <a href="#" class="link-more">Browse all articles &rarr;</a>
    </div>
  </section>

  <!-- ============ TESTIMONIAL ============ -->
  <section class="testimonial">
    <div class="wrap">
      <blockquote id="testimonial-quote">
        <p>&ldquo;The space at Mindward is soothing, and sessions have stayed focused on building real, practical self-regulation skills.&rdquo;</p>
        <cite>— A Mindward client</cite>
      </blockquote>
    </div>
  </section>

  <!-- ============ CONTACT / CTA ============ -->
  <section class="contact" id="contact">
    <div class="wrap contact-inner">
      <div class="contact-copy">
        <p class="eyebrow">Get started</p>
        <h2 class="section-title">Start with a free 15-minute consult</h2>
        <p>Tell us a little about what's going on, and we'll help you find the right fit — or point you elsewhere if we're not it.</p>
        <ul class="contact-details">
          <li>S192, Lower Ground Floor, Greater Kailash I, New Delhi 110048</li>
          <li><a href="tel:+919560759305">+91-9560759305</a></li>
          <li><a href="mailto:query@mindward.in">query@mindward.in</a></li>
        </ul>
      </div>
      <form class="contact-form" id="contact-form">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" required>

        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" required>

        <label for="message">What's on your mind?</label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <button type="submit" class="btn btn-primary btn-full">Send message</button>
        <p class="form-note">Everything you share here stays confidential.</p>
      </form>
    </div>
  </section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="wrap footer-inner">
    <div>
      <p class="logo logo-footer">Mindward</p>
      <p class="footer-tag">Psychological Wellbeing &amp; Research</p>
    </div>
    <nav class="footer-nav" aria-label="Footer">
      <a href="#services">Services</a>
      <a href="#therapists">Team</a>
      <a href="#workshops">Workshops</a>
      <a href="#resources">Resources</a>
      <a href="#contact">Contact</a>
    </nav>
    <p class="footer-copy">&copy; 2026 Mindward Centre. All rights reserved.</p>
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
<style>

 /* ==========================================================================
   Mindward Centre — Design tokens
   Direction: Calm Editorial Trust
   Display: Fraunces (warm, optical-size serif) — used sparingly, for weight
   Body/UI: Jost (clean geometric sans) — carries all working text
   Signature: concentric "ripple" motif + one soft organic wave divider,
   used once at the hero threshold, not repeated as decoration.
   ========================================================================== */

:root {
  /* Color */
  --color-bg: #FFFFFF;
  --color-bg-sand: #F6F2EA;      /* warm off-white, alternate section bg */
  --color-teal-deep: #163832;     /* primary — deep teal, near-black warmth */
  --color-teal: #2F6E64;          /* secondary teal, CTAs */
  --color-teal-soft: #AFC9C2;     /* soft accent, borders, chips */
  --color-teal-mist: #E7EFEC;     /* faint teal wash for cards */
  --color-clay: #C98B6B;          /* single warm pastel, used only in Resources */
  --color-ink: #262420;           /* charcoal, softer than pure black */
  --color-ink-soft: #5B584F;      /* secondary text */
  --color-line: #E3DFD3;          /* hairline borders */

  /* Type */
  --font-display: 'Fraunces', Georgia, serif;
  --font-body: 'Jost', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

  /* Layout */
  --wrap: 1180px;
  --radius: 6px;
  --gap: 1.5rem;

  /* Motion */
  --ease: cubic-bezier(.22,.68,0,1);
}

@media (prefers-reduced-motion: reduce) {
  * { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; scroll-behavior: auto !important; }
}

/* ============ Reset / base ============ */
* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  margin: 0;
  font-family: var(--font-body);
  color: var(--color-ink);
  background: var(--color-bg);
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
}
img { max-width: 100%; display: block; }
a { color: inherit; text-decoration: none; }
ul { list-style: none; margin: 0; padding: 0; }
h1, h2, h3 { font-family: var(--font-display); font-weight: 500; line-height: 1.15; margin: 0 0 0.6em; color: var(--color-teal-deep); }
p { margin: 0 0 1em; color: var(--color-ink-soft); }

a:focus-visible,
button:focus-visible,
input:focus-visible,
textarea:focus-visible {
  outline: 2px solid var(--color-teal);
  outline-offset: 3px;
}

.wrap {
  max-width: var(--wrap);
  margin: 0 auto;
  padding: 0 1.5rem;
}

.eyebrow {
  font-family: var(--font-body);
  font-size: 0.8rem;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--color-teal);
  font-weight: 500;
  margin: 0 0 0.9em;
}
.eyebrow-center { text-align: center; }

.section-title {
  font-size: clamp(1.7rem, 1.3rem + 1.6vw, 2.5rem);
}
.section-title.center { text-align: center; }

.section-lede {
  max-width: 46ch;
  font-size: 1.05rem;
}
.section-lede.center { margin: 0 auto 2.5rem; text-align: center; }

/* ============ Buttons ============ */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5em;
  font-family: var(--font-body);
  font-weight: 500;
  font-size: 0.95rem;
  padding: 0.85em 1.6em;
  border-radius: 999px;
  border: 1px solid transparent;
  cursor: pointer;
  transition: transform 0.25s var(--ease), background 0.25s var(--ease), color 0.25s var(--ease), border-color 0.25s var(--ease);
}
.btn-primary {
  background: var(--color-teal-deep);
  color: #FFFDF9;
}
.btn-primary:hover { background: var(--color-teal); transform: translateY(-1px); }
.btn-ghost {
  background: transparent;
  color: var(--color-teal-deep);
  border-color: var(--color-teal-soft);
}
.btn-ghost:hover { border-color: var(--color-teal-deep); background: var(--color-teal-mist); }
.btn-small { padding: 0.6em 1.3em; font-size: 0.85rem; }
.btn-full { width: 100%; justify-content: center; }

/* ============ Header ============ */
.site-header {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(255, 255, 255, 0.92);
  backdrop-filter: saturate(140%) blur(8px);
  border-bottom: 1px solid var(--color-line);
}
.header-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 76px;
}
.logo {
  font-family: var(--font-display);
  font-size: 1.4rem;
  font-weight: 600;
  color: var(--color-teal-deep);
}
.main-nav {
  display: flex;
  gap: 2rem;
}
.main-nav a {
  font-size: 0.92rem;
  color: var(--color-ink);
  position: relative;
  padding: 0.3em 0;
}
.main-nav a::after {
  content: '';
  position: absolute;
  left: 0; right: 0; bottom: -2px;
  height: 1px;
  background: var(--color-teal);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.25s var(--ease);
}
.main-nav a:hover::after { transform: scaleX(1); }

.header-actions {
  display: flex;
  align-items: center;
  gap: 1.25rem;
}
.phone-link {
  font-size: 0.88rem;
  color: var(--color-ink-soft);
  display: none;
}
.nav-toggle {
  display: none;
  flex-direction: column;
  gap: 4px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0.4rem;
}
.nav-toggle span {
  width: 22px;
  height: 2px;
  background: var(--color-teal-deep);
  display: block;
  transition: transform 0.25s var(--ease), opacity 0.25s var(--ease);
}

@media (min-width: 900px) {
  .phone-link { display: inline-block; }
}

@media (max-width: 899px) {
  .main-nav {
    position: absolute;
    top: 76px;
    left: 0; right: 0;
    background: var(--color-bg);
    flex-direction: column;
    gap: 0;
    border-bottom: 1px solid var(--color-line);
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s var(--ease);
  }
  .main-nav.is-open { max-height: 320px; }
  .main-nav a { padding: 0.9rem 1.5rem; border-top: 1px solid var(--color-line); }
  .nav-toggle { display: flex; }
  .nav-toggle[aria-expanded="true"] span:nth-child(1) { transform: translateY(6px) rotate(45deg); }
  .nav-toggle[aria-expanded="true"] span:nth-child(2) { opacity: 0; }
  .nav-toggle[aria-expanded="true"] span:nth-child(3) { transform: translateY(-6px) rotate(-45deg); }
}

/* ============ Hero ============ */
.hero {
  position: relative;
  background: linear-gradient(180deg, #FBF9F4 0%, #FFFFFF 100%);
  padding-top: clamp(3rem, 6vw, 5rem);
  overflow: hidden;
}
.hero-inner {
  display: grid;
  grid-template-columns: 1.1fr 0.9fr;
  align-items: center;
  gap: 2rem;
  padding-bottom: 4rem;
}
.hero-copy h1 {
  font-size: clamp(2.1rem, 1.5rem + 2.4vw, 3.4rem);
  max-width: 15ch;
}
.hero-sub {
  font-size: 1.08rem;
  max-width: 44ch;
}
.hero-ctas {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin-top: 1.75rem;
}

.hero-visual { display: flex; justify-content: center; }
.ripple-art { width: 100%; max-width: 340px; }
.ripple-c {
  fill: none;
  stroke: var(--color-teal);
  stroke-width: 1;
}
.ripple-1 { stroke: var(--color-teal-deep); opacity: 0.55; }
.ripple-2 { opacity: 0.35; }
.ripple-3 { stroke: var(--color-clay); opacity: 0.25; }

@media (prefers-reduced-motion: no-preference) {
  .ripple-c { animation: ripple-breathe 7s ease-in-out infinite; transform-origin: center; }
  .ripple-2 { animation-delay: 0.6s; }
  .ripple-3 { animation-delay: 1.2s; }
}
@keyframes ripple-breathe {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.035); }
}

.wave-divider {
  line-height: 0;
  margin-top: -2px;
}
.wave-divider svg { width: 100%; height: 60px; display: block; }
.wave-divider path { fill: var(--color-bg-sand); }

@media (max-width: 860px) {
  .hero-inner { grid-template-columns: 1fr; text-align: left; }
  .hero-visual { order: -1; max-width: 220px; margin: 0 auto 1rem; }
}

/* ============ Concern finder ============ */
.concern-finder {
  background: var(--color-bg-sand);
  padding: 4.5rem 0;
}
.chip-row {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 0.7rem;
  margin-bottom: 2.25rem;
}
.chip {
  font-family: var(--font-body);
  font-size: 0.9rem;
  padding: 0.6em 1.3em;
  border-radius: 999px;
  border: 1px solid var(--color-teal-soft);
  background: var(--color-bg);
  color: var(--color-teal-deep);
  cursor: pointer;
  transition: background 0.2s var(--ease), color 0.2s var(--ease), border-color 0.2s var(--ease);
}
.chip:hover { border-color: var(--color-teal-deep); }
.chip.is-active {
  background: var(--color-teal-deep);
  border-color: var(--color-teal-deep);
  color: #FFFDF9;
}

.finder-result {
  max-width: 760px;
  margin: 0 auto;
  background: var(--color-bg);
  border: 1px solid var(--color-line);
  border-radius: var(--radius);
  padding: 2rem;
  display: grid;
  gap: 1.5rem;
}
.finder-result .fr-row {
  display: grid;
  grid-template-columns: 100px 1fr;
  gap: 1rem;
  align-items: start;
}
.finder-result .fr-label {
  font-size: 0.78rem;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--color-teal);
  font-weight: 500;
  padding-top: 0.2rem;
}
.finder-result .fr-title {
  font-family: var(--font-display);
  color: var(--color-teal-deep);
  font-size: 1.05rem;
  margin: 0 0 0.2rem;
}
.finder-result .fr-sub {
  margin: 0;
  font-size: 0.92rem;
  color: var(--color-ink-soft);
}
.finder-result .fr-row + .fr-row {
  border-top: 1px solid var(--color-line);
  padding-top: 1.5rem;
}

@media (max-width: 560px) {
  .finder-result .fr-row { grid-template-columns: 1fr; gap: 0.35rem; }
}

/* ============ Card grids (shared) ============ */
.card-grid {
  display: grid;
  gap: var(--gap);
  margin-top: 2.5rem;
}
.card-grid-4 { grid-template-columns: repeat(4, 1fr); }
.card-grid-3 { grid-template-columns: repeat(3, 1fr); }

@media (max-width: 980px) {
  .card-grid-4 { grid-template-columns: repeat(2, 1fr); }
  .card-grid-3 { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 620px) {
  .card-grid-4, .card-grid-3 { grid-template-columns: 1fr; }
}

/* ============ Services ============ */
.services { padding: 5rem 0; }
.service-card {
  background: var(--color-teal-mist);
  border-radius: var(--radius);
  padding: 2rem 1.6rem;
  transition: transform 0.25s var(--ease), box-shadow 0.25s var(--ease);
}
.service-card:hover { transform: translateY(-3px); box-shadow: 0 12px 24px -16px rgba(22, 56, 50, 0.35); }
.service-mark {
  display: block;
  width: 34px; height: 34px;
  border-radius: 50%;
  border: 1.5px solid var(--color-teal);
  margin-bottom: 1.2rem;
}
.service-card h3 { font-size: 1.15rem; margin-bottom: 0.5rem; }
.service-card p { font-size: 0.93rem; margin: 0; }

/* ============ Therapists ============ */
.therapists { padding: 5rem 0; background: var(--color-bg-sand); }
.therapist-card {
  background: var(--color-bg);
  border: 1px solid var(--color-line);
  border-radius: var(--radius);
  padding: 1.8rem;
  text-align: left;
  transition: transform 0.25s var(--ease), box-shadow 0.25s var(--ease);
}
.therapist-card:hover { transform: translateY(-3px); box-shadow: 0 14px 28px -18px rgba(22, 56, 50, 0.3); }
.therapist-photo {
  width: 56px; height: 56px;
  border-radius: 50%;
  background: var(--color-teal-deep);
  color: #FFFDF9;
  font-family: var(--font-display);
  font-size: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.1rem;
}
.therapist-card h3 { font-size: 1.05rem; margin-bottom: 0.15rem; }
.therapist-card .role { font-size: 0.85rem; margin-bottom: 0.4rem; color: var(--color-ink-soft); }
.therapist-card .tags { font-size: 0.8rem; color: var(--color-teal); margin: 0; }

.link-more {
  display: inline-block;
  margin-top: 2.25rem;
  font-size: 0.92rem;
  font-weight: 500;
  color: var(--color-teal-deep);
  border-bottom: 1px solid var(--color-teal-soft);
  padding-bottom: 2px;
  transition: border-color 0.2s var(--ease);
}
.link-more:hover { border-color: var(--color-teal-deep); }

/* ============ Trust / About ============ */
.trust { padding: 5.5rem 0; }
.trust-inner {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 3rem;
  align-items: start;
}
.trust-list li {
  padding: 1.1rem 0;
  border-top: 1px solid var(--color-line);
  font-size: 0.95rem;
  color: var(--color-ink-soft);
}
.trust-list li:last-child { padding-bottom: 0; }
.trust-list strong { color: var(--color-teal-deep); font-weight: 600; }

@media (max-width: 860px) {
  .trust-inner { grid-template-columns: 1fr; }
}

/* ============ Workshops ============ */
.workshops { padding: 5rem 0; background: var(--color-bg-sand); }
.workshop-card {
  background: var(--color-bg);
  border-radius: var(--radius);
  padding: 1.8rem;
  border-top: 3px solid var(--color-teal);
}
.workshop-tag {
  font-size: 0.75rem;
  letter-spacing: 0.09em;
  text-transform: uppercase;
  color: var(--color-teal);
  margin-bottom: 0.7rem;
  font-weight: 500;
}
.workshop-card h3 { font-size: 1.1rem; margin-bottom: 0.5rem; }
.workshop-card p { font-size: 0.92rem; margin: 0; }

/* ============ Resources — the one place the pastel accent appears ============ */
.resources { padding: 5rem 0; }
.resource-card {
  background: #FBF3EE;
  border-radius: var(--radius);
  padding: 1.8rem;
  border-left: 3px solid var(--color-clay);
}
.resource-tag {
  font-size: 0.75rem;
  letter-spacing: 0.09em;
  text-transform: uppercase;
  color: var(--color-clay);
  font-weight: 500;
  margin-bottom: 0.6rem;
}
.resource-card h3 { font-size: 1.05rem; margin: 0; }

/* ============ Testimonial ============ */
.testimonial {
  padding: 5rem 0;
  background: var(--color-teal-deep);
}
.testimonial blockquote {
  max-width: 720px;
  margin: 0 auto;
  text-align: center;
}
.testimonial p {
  font-family: var(--font-display);
  font-size: clamp(1.3rem, 1.05rem + 1vw, 1.7rem);
  color: #FFFDF9;
  font-weight: 400;
  margin-bottom: 1rem;
}
.testimonial cite {
  font-style: normal;
  font-size: 0.85rem;
  color: var(--color-teal-soft);
}

/* ============ Contact ============ */
.contact { padding: 5.5rem 0; background: var(--color-bg-sand); }
.contact-inner {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 3rem;
}
.contact-details { margin-top: 1.5rem; }
.contact-details li {
  font-size: 0.94rem;
  color: var(--color-ink-soft);
  padding: 0.5rem 0;
}
.contact-details a:hover { color: var(--color-teal-deep); }

.contact-form {
  background: var(--color-bg);
  border: 1px solid var(--color-line);
  border-radius: var(--radius);
  padding: 2rem;
  display: flex;
  flex-direction: column;
}
.contact-form label {
  font-size: 0.85rem;
  font-weight: 500;
  color: var(--color-teal-deep);
  margin-bottom: 0.4rem;
  margin-top: 1.1rem;
}
.contact-form label:first-child { margin-top: 0; }
.contact-form input,
.contact-form textarea {
  font-family: var(--font-body);
  font-size: 0.95rem;
  padding: 0.75em 0.9em;
  border: 1px solid var(--color-line);
  border-radius: 4px;
  background: var(--color-bg-sand);
  color: var(--color-ink);
  resize: vertical;
}
.contact-form input:focus,
.contact-form textarea:focus { border-color: var(--color-teal); }
.contact-form .btn { margin-top: 1.5rem; }
.form-note {
  font-size: 0.8rem;
  text-align: center;
  margin: 0.9rem 0 0;
  color: var(--color-ink-soft);
}

@media (max-width: 860px) {
  .contact-inner { grid-template-columns: 1fr; }
}

/* ============ Footer ============ */
.site-footer {
  background: var(--color-teal-deep);
  padding: 3rem 0;
}
.footer-inner {
  display: flex;
  flex-wrap: wrap;
  gap: 1.5rem;
  align-items: center;
  justify-content: space-between;
}
.logo-footer { font-size: 1.2rem; color: #FFFDF9; margin: 0; }
.footer-tag { font-size: 0.82rem; color: var(--color-teal-soft); margin: 0.2rem 0 0; }
.footer-nav { display: flex; flex-wrap: wrap; gap: 1.4rem; }
.footer-nav a { font-size: 0.85rem; color: var(--color-teal-soft); }
.footer-nav a:hover { color: #FFFDF9; }
.footer-copy { width: 100%; font-size: 0.78rem; color: rgba(255,253,249,0.55); margin: 1rem 0 0; text-align: center; }

/* ============ Section rhythm ============ */
section { scroll-margin-top: 80px; }

</style>

<script>
(function () {
  'use strict';

  /* ============ Mobile nav toggle ============ */
  var navToggle = document.getElementById('nav-toggle');
  var mainNav = document.getElementById('main-nav');

  if (navToggle && mainNav) {
    navToggle.addEventListener('click', function () {
      var isOpen = mainNav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    mainNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mainNav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ============ Concern finder ============ */
  // Demonstrates the "search by concern" content model described in the
  // proposal: each concern surfaces a linked therapist, workshop and
  // resource. In production this data comes from the Concern taxonomy
  // shared across the Therapist, Workshop and Resource custom post types,
  // rather than a hand-written lookup like this mockup uses.
  var concernData = {
    anxiety: {
      therapist: { name: 'Roohi Mittal', role: 'Clinical Psychologist · Anxiety, Relationships' },
      workshop: { title: 'Understanding Anxiety', note: 'A practical, psychoeducation-led session for everyday anxiety.' },
      resource: { title: 'Naming What You\u2019re Feeling, Without Judging It', tag: 'Anxiety' }
    },
    trauma: {
      therapist: { name: 'Sudipta Majumdar', role: 'Clinical Psychologist · Trauma-informed care' },
      workshop: { title: 'Trauma-Informed Practice', note: 'Supervision-linked training for clinicians building trauma-informed skills.' },
      resource: { title: 'What "Trauma-Informed" Actually Means', tag: 'Trauma' }
    },
    adhd: {
      therapist: { name: 'Vrinda Agarwal', role: 'Counselling Psychologist · ADHD, Parenting' },
      workshop: { title: 'New: ADHD-focused sessions', note: 'A dedicated ADHD workshop is in the works — book a consult in the meantime.' },
      resource: { title: 'Living Well with an ADHD Brain', tag: 'ADHD' }
    },
    relationships: {
      therapist: { name: 'Roohi Mittal', role: 'Clinical Psychologist · Anxiety, Relationships' },
      workshop: { title: 'Communication Under Pressure', note: 'Coming soon — join the waitlist via the consult form.' },
      resource: { title: 'Wait \u2014 Live a Little Longer', tag: 'Reflection' }
    },
    burnout: {
      therapist: { name: 'Mahika Sharma', role: 'Clinical Psychologist · Founder · Trauma, Self-regulation' },
      workshop: { title: 'Understanding Anxiety', note: 'Our anxiety workshop covers much of the same nervous-system ground as burnout recovery.' },
      resource: { title: 'Best Strategies to Prevent Burnout', tag: 'Burnout' }
    },
    parenting: {
      therapist: { name: 'Vrinda Agarwal', role: 'Counselling Psychologist · ADHD, Parenting' },
      workshop: { title: 'Parenting Through the Hard Days', note: 'Tools for parents navigating emotional and behavioural challenges.' },
      resource: { title: 'Be.', tag: 'Identity' }
    }
  };

  var chipRow = document.querySelector('.chip-row');
  var resultEl = document.getElementById('finder-result');

  function renderConcern(key) {
    var data = concernData[key];
    if (!data || !resultEl) return;

    resultEl.innerHTML =
      '<div class="fr-row">' +
        '<span class="fr-label">Therapist</span>' +
        '<div><p class="fr-title">' + data.therapist.name + '</p>' +
          '<p class="fr-sub">' + data.therapist.role + '</p></div>' +
      '</div>' +
      '<div class="fr-row">' +
        '<span class="fr-label">Workshop</span>' +
        '<div><p class="fr-title">' + data.workshop.title + '</p>' +
          '<p class="fr-sub">' + data.workshop.note + '</p></div>' +
      '</div>' +
      '<div class="fr-row">' +
        '<span class="fr-label">Resource</span>' +
        '<div><p class="fr-title">' + data.resource.title + '</p>' +
          '<p class="fr-sub">Tagged ' + data.resource.tag + '</p></div>' +
      '</div>';
  }

  if (chipRow && resultEl) {
    chipRow.addEventListener('click', function (event) {
      var chip = event.target.closest('.chip');
      if (!chip) return;

      chipRow.querySelectorAll('.chip').forEach(function (c) {
        c.classList.remove('is-active');
      });
      chip.classList.add('is-active');
      renderConcern(chip.getAttribute('data-concern'));
    });

    // Initial state matches the chip marked is-active in the markup.
    var activeChip = chipRow.querySelector('.chip.is-active') || chipRow.querySelector('.chip');
    if (activeChip) renderConcern(activeChip.getAttribute('data-concern'));
  }

  /* ============ Contact form (static-site placeholder) ============ */
  // No backend is wired up in this mockup. On Netlify, add the
  // `data-netlify="true"` attribute (and a hidden form-name input) to
  // #contact-form to have Netlify Forms capture submissions instead.
  var contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var button = contactForm.querySelector('button[type="submit"]');
      if (button) {
        var original = button.textContent;
        button.textContent = 'Thank you \u2014 we\u2019ll be in touch';
        button.disabled = true;
        setTimeout(function () {
          button.textContent = original;
          button.disabled = false;
          contactForm.reset();
        }, 2600);
      }
    });
  }
})();

</script>
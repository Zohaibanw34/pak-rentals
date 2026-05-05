<x-app-layout>

{{-- ============================================================
     CUSTOM STYLES — inject into <head> via @push('styles')
     ============================================================ --}}
@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ── ROOT TOKENS ─────────────────────────────────────────── */
:root {
    --c1: #00f0ff;
    --c2: #7c3aed;
    --c3: #ff2d78;
    --c4: #00ffc8;
    --bg: #020814;
    --bg2: #060d1f;
    --bg3: #0a1428;
    --glass: rgba(255,255,255,0.03);
    --glass-b: rgba(255,255,255,0.07);
    font-family: 'Space Grotesk', sans-serif;
}

/* ── PARTICLE CANVAS ─────────────────────────────────────── */
#pr-bg-canvas {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
}

/* ── ANIMATIONS ──────────────────────────────────────────── */
@keyframes pr-shimmer {
    0%   { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
}
@keyframes pr-fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes pr-pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(0,240,255,.6); }
    50%      { box-shadow: 0 0 0 8px rgba(0,240,255,0); }
}
@keyframes pr-float {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-12px); }
}
@keyframes pr-ticker {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}

/* ── HERO ─────────────────────────────────────────────────── */
@keyframes pr-hero-grid-move {
    from { background-position: 0 0; }
    to   { background-position: 60px 60px; }
}
@keyframes pr-card-float   { 0%,100%{transform:translateY(0) rotate(-2deg)} 50%{transform:translateY(-18px) rotate(-2deg)} }
@keyframes pr-card-float-2 { 0%,100%{transform:translateY(0) rotate(3deg)}  50%{transform:translateY(-12px) rotate(3deg)} }
@keyframes pr-card-float-3 { 0%,100%{transform:translateY(0) rotate(-1deg)} 50%{transform:translateY(-22px) rotate(-1deg)} }
@keyframes pr-orbit { from{transform:rotate(0deg) translateX(120px) rotate(0deg)} to{transform:rotate(360deg) translateX(120px) rotate(-360deg)} }
@keyframes pr-scan  { 0%{top:0;opacity:1} 90%{top:100%;opacity:1} 100%{top:100%;opacity:0} }
@keyframes pr-badge-glow {
    0%,100%{box-shadow:0 0 0 0 rgba(0,240,255,.4),inset 0 0 20px rgba(0,240,255,.05)}
    50%    {box-shadow:0 0 30px 4px rgba(0,240,255,.15),inset 0 0 20px rgba(0,240,255,.1)}
}

.pr-hero {
    position: relative; min-height: 100vh;
    display: flex; align-items: center;
    z-index: 1; overflow: visible; padding: 5rem 2rem 3rem;
}
.pr-hero-grid {
    position: absolute; inset: 0; pointer-events: none;
    background-image: linear-gradient(rgba(0,240,255,.04) 1px,transparent 1px),
                      linear-gradient(90deg,rgba(0,240,255,.04) 1px,transparent 1px);
    background-size: 60px 60px;
    animation: pr-hero-grid-move 8s linear infinite;
    mask-image: radial-gradient(ellipse 80% 80% at 50% 50%,black 30%,transparent 100%);
}
.pr-hero-orb-1 {
    position: absolute; width: 800px; height: 800px; border-radius: 50%;
    background: radial-gradient(circle,rgba(0,240,255,.1) 0%,transparent 65%);
    top: -300px; left: -300px; pointer-events: none;
    animation: pr-float 8s ease-in-out infinite;
}
.pr-hero-orb-2 {
    position: absolute; width: 700px; height: 700px; border-radius: 50%;
    background: radial-gradient(circle,rgba(124,58,237,.14) 0%,transparent 65%);
    bottom: -250px; right: -200px; pointer-events: none;
    animation: pr-float 10s ease-in-out infinite reverse;
}
.pr-hero-orb-3 {
    position: absolute; width: 500px; height: 500px; border-radius: 50%;
    background: radial-gradient(circle,rgba(255,45,120,.08) 0%,transparent 65%);
    top: 40%; left: 55%; pointer-events: none;
    animation: pr-float 12s ease-in-out infinite 2s;
}
.pr-hero-layout {
    max-width: 1200px; margin: 0 auto; width: 100%;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 4rem; align-items: center; position: relative; z-index: 2;
}
.pr-hero-left {
    display: flex; flex-direction: column;
    position: relative; z-index: 10; /* above the floating right-side cards */
}

/* Badge row */
.pr-hero-badges-row {
    display: flex; align-items: center; gap: .75rem;
    margin-bottom: 2rem;
}
.pr-hero-badge-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .4rem 1rem;
    border: 1px solid rgba(0,240,255,.3);
    background: rgba(0,240,255,.07);
    border-radius: 100px; backdrop-filter: blur(12px);
    animation: pr-badge-glow 3s ease-in-out infinite;
}
.pr-hero-badge-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--c1); animation: pr-pulse 2s infinite;
}
.pr-hero-badge-text {
    font-size: .68rem; font-weight: 800;
    letter-spacing: .18em; text-transform: uppercase; color: var(--c1);
}
.pr-hero-badge-sep { width: 1px; height: 16px; background: rgba(255,255,255,.1); }
.pr-hero-badge-secondary {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .4rem 1rem;
    border: 1px solid rgba(255,255,255,.1);
    background: rgba(255,255,255,.04);
    border-radius: 100px;
    font-size: .68rem; font-weight: 700;
    letter-spacing: .1em; text-transform: uppercase;
    color: rgba(255,255,255,.45);
}

/* Headline */
.pr-hero-title {
    font-family: 'Syne', sans-serif;
    font-size: clamp(2.8rem, 5.5vw, 5.2rem);
    font-weight: 800; line-height: 1.02; letter-spacing: -.04em;
    margin-bottom: 1.8rem; animation: pr-fadeUp .7s .1s ease both;
}
.pr-hero-title .line-static { display: block; color: #fff; }
.pr-hero-title .line-cycling {
    display: block; height: 1.1em; overflow: hidden; perspective: 600px;
}
.pr-hero-title .line-cycling-inner {
    display: block;
    background: linear-gradient(90deg,var(--c1) 0%,var(--c2) 40%,var(--c3) 70%,var(--c4) 100%);
    background-size: 200% 100%;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    animation: pr-shimmer 3s linear infinite;
    transform-origin: center top;
}
.pr-hero-title .line-sub {
    display: block; font-size: .55em; font-weight: 400; font-style: italic;
    color: rgba(255,255,255,.3); letter-spacing: -.01em; margin-top: .3rem;
}

/* Sub text */
.pr-hero-sub {
    font-size: 1.05rem; color: rgba(255,255,255,.5);
    max-width: 500px; line-height: 1.75; font-weight: 400;
    margin-bottom: 2.5rem; animation: pr-fadeUp .7s .2s ease both;
}
.pr-hero-sub strong { color: rgba(255,255,255,.85); font-weight: 600; }
.pr-hero-sub .pr-accent { color: var(--c1); font-weight: 600; }

/* Search widget */
.pr-search-widget {
    background: rgba(4,10,24,.85);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 20px; backdrop-filter: blur(24px);
    /* overflow: clip preserves visual clipping for border-radius
       but does NOT create a new stacking context or cut hit-test areas */
    overflow: clip;
    box-shadow: 0 0 80px rgba(0,240,255,.07),0 30px 60px rgba(0,0,0,.5),inset 0 1px 0 rgba(255,255,255,.06);
    position: relative; z-index: 10;
}
.pr-search-tabs {
    display: flex; border-bottom: 1px solid rgba(255,255,255,.07);
    padding: .5rem .5rem 0; gap: .25rem;
    overflow-x: auto; overflow-y: visible;
    scrollbar-width: none; /* hide scrollbar on Firefox */
}
.pr-search-tabs::-webkit-scrollbar { display: none; }
.pr-search-tab {
    padding: .55rem 1.1rem; border-radius: 10px 10px 0 0;
    font-size: .72rem; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; cursor: pointer; border: none;
    background: transparent; color: rgba(255,255,255,.3);
    transition: all .25s; display: flex; align-items: center; gap: .4rem;
    font-family: 'Space Grotesk', sans-serif;
    flex-shrink: 0; /* prevent tabs from shrinking and losing click area */
    position: relative; z-index: 1; /* ensure above any pseudo-elements */
    -webkit-tap-highlight-color: transparent;
}
.pr-search-tab.active { background: rgba(0,240,255,.1); color: var(--c1); border-bottom: 2px solid var(--c1); }
.pr-search-tab:hover:not(.active) { color: rgba(255,255,255,.6); background: rgba(255,255,255,.04); }
.pr-search-row { display: flex; align-items: center; gap: .5rem; padding: .6rem; }
.pr-search-input-wrap {
    flex: 1; display: flex; align-items: center; gap: .75rem;
    padding: .5rem 1rem;
    background: rgba(255,255,255,.04); border-radius: 12px;
    border: 1px solid rgba(255,255,255,.07); transition: border-color .3s;
}
.pr-search-input-wrap:focus-within {
    border-color: rgba(0,240,255,.35);
    box-shadow: 0 0 0 3px rgba(0,240,255,.06);
}
.pr-search-input {
    flex: 1; background: transparent; border: none; outline: none;
    color: #fff; font-size: .92rem;
    font-family: 'Space Grotesk', sans-serif; font-weight: 500;
}
.pr-search-input::placeholder { color: rgba(255,255,255,.22); font-weight: 400; }
.pr-search-divider { width: 1px; height: 36px; background: rgba(255,255,255,.07); flex-shrink: 0; }
.pr-search-select-wrap {
    display: flex; align-items: center; gap: .5rem; padding: .5rem 1rem;
    background: rgba(255,255,255,.04); border-radius: 12px;
    border: 1px solid rgba(255,255,255,.07); min-width: 140px;
}
.pr-search-select {
    background: transparent; border: none; outline: none;
    color: rgba(255,255,255,.6); font-size: .82rem;
    font-family: 'Space Grotesk', sans-serif; font-weight: 600;
    appearance: none; cursor: pointer; width: 100%;
}
.pr-search-select option { background: #0a1428; }
.pr-search-btn {
    background: linear-gradient(135deg,var(--c1) 0%,#0066ff 100%);
    border: none; color: #000; font-weight: 900;
    font-size: .78rem; letter-spacing: .12em; text-transform: uppercase;
    padding: .9rem 1.6rem; border-radius: 12px; cursor: pointer;
    transition: all .3s; white-space: nowrap;
    font-family: 'Space Grotesk', sans-serif; flex-shrink: 0;
    box-shadow: 0 0 30px rgba(0,240,255,.35);
    display: flex; align-items: center; gap: .5rem;
}
.pr-search-btn:hover { transform: translateY(-2px) scale(1.02); box-shadow: 0 10px 40px rgba(0,240,255,.55); }
.pr-search-chips {
    display: flex; align-items: center; gap: .5rem;
    padding: .6rem 1rem .8rem; flex-wrap: wrap;
    border-top: 1px solid rgba(255,255,255,.05);
}
.pr-search-chips-label {
    font-size: .65rem; font-weight: 700; letter-spacing: .12em;
    text-transform: uppercase; color: rgba(255,255,255,.2); white-space: nowrap;
}
.pr-city-chip {
    padding: .3rem .85rem; border-radius: 100px;
    background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.09);
    font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.45);
    text-decoration: none; transition: all .25s;
}
.pr-city-chip:hover { background: rgba(0,240,255,.1); border-color: rgba(0,240,255,.35); color: var(--c1); transform: translateY(-1px); }

/* Trust strip */
.pr-trust-strip {
    display: flex; align-items: center; gap: 1.5rem;
    margin-top: 1.8rem;
}
.pr-trust-item { display: flex; align-items: center; gap: .5rem; font-size: .75rem; font-weight: 600; color: rgba(255,255,255,.35); }
.pr-trust-icon {
    width: 28px; height: 28px; border-radius: 8px;
    background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08);
    display: flex; align-items: center; justify-content: center; font-size: .85rem;
}

/* Right side — floating card stack */
.pr-hero-right {
    position: relative; height: 520px;
    animation: pr-fadeUp .7s .2s ease both;
    pointer-events: none; /* decorative only — never intercept clicks */
}
/* Re-enable pointer events only on the "View →" button inside the main card */
.pr-hero-right .pr-card-btn { pointer-events: auto; }
.pr-hero-card-main {
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%,-50%) rotate(-2deg); width: 300px;
    background: rgba(6,14,32,.95);
    border: 1px solid rgba(0,240,255,.2); border-radius: 24px; overflow: hidden;
    box-shadow: 0 40px 80px rgba(0,0,0,.7),0 0 60px rgba(0,240,255,.08),inset 0 1px 0 rgba(255,255,255,.08);
    animation: pr-card-float 6s ease-in-out infinite; z-index: 3;
}
.pr-hero-card-main::after {
    content: ''; position: absolute; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg,transparent,var(--c1),transparent);
    animation: pr-scan 3s ease-in-out infinite; pointer-events: none; z-index: 10;
}
.pr-card-img {
    height: 160px;
    background: linear-gradient(135deg,#0d1f3c 0%,#1a3060 50%,#0d2040 100%);
    position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: center; font-size: 4rem;
}
.pr-card-img-overlay { position: absolute; inset: 0; background: linear-gradient(to top,rgba(6,14,32,.9) 0%,transparent 60%); }
.pr-card-badge {
    position: absolute; top: 10px; left: 10px;
    background: linear-gradient(135deg,var(--c1),#0066ff);
    color: #000; font-size: .6rem; font-weight: 900;
    text-transform: uppercase; letter-spacing: .1em;
    padding: .25rem .65rem; border-radius: 100px;
}
.pr-card-body { padding: 1.1rem; }
.pr-card-title { font-size: .88rem; font-weight: 700; color: #fff; margin-bottom: .5rem; line-height: 1.3; }
.pr-card-meta { display: flex; align-items: center; justify-content: space-between; margin-bottom: .8rem; }
.pr-card-location { font-size: .7rem; color: rgba(255,255,255,.4); display: flex; align-items: center; gap: .3rem; }
.pr-card-stars { color: #f59e0b; font-size: .72rem; font-weight: 700; }
.pr-card-footer { display: flex; align-items: center; justify-content: space-between; padding-top: .8rem; border-top: 1px solid rgba(255,255,255,.07); }
.pr-card-price { font-family: 'Syne',sans-serif; font-size: 1.2rem; font-weight: 800; color: #fff; }
.pr-card-price small { font-family: 'Space Grotesk',sans-serif; font-size: .65rem; color: rgba(255,255,255,.3); font-weight: 400; }
.pr-card-btn {
    font-size: .68rem; font-weight: 800; color: var(--c1);
    background: rgba(0,240,255,.1); border: 1px solid rgba(0,240,255,.25);
    padding: .35rem .85rem; border-radius: 8px; text-decoration: none; transition: all .3s;
}
.pr-card-btn:hover { background: var(--c1); color: #000; }
.pr-hero-card-2 {
    position: absolute; top: 8%; right: -5%; width: 200px;
    background: rgba(6,14,32,.9); border: 1px solid rgba(124,58,237,.25); border-radius: 18px; padding: 1rem;
    box-shadow: 0 20px 50px rgba(0,0,0,.6),0 0 30px rgba(124,58,237,.08);
    animation: pr-card-float-2 7s ease-in-out infinite 1s; z-index: 2;
}
.pr-hero-card-3 {
    position: absolute; bottom: 8%; left: -8%; width: 190px;
    background: rgba(6,14,32,.9); border: 1px solid rgba(255,45,120,.2); border-radius: 18px; padding: 1rem;
    box-shadow: 0 20px 50px rgba(0,0,0,.6),0 0 30px rgba(255,45,120,.06);
    animation: pr-card-float-3 9s ease-in-out infinite 2s; z-index: 2;
}
.pr-mini-card-label { font-size: .6rem; font-weight: 800; letter-spacing: .15em; text-transform: uppercase; margin-bottom: .6rem; }
.pr-mini-card-label.cyan  { color: rgba(0,240,255,.5); }
.pr-mini-card-label.pink  { color: rgba(255,45,120,.5); }
.pr-mini-card-value { font-family: 'Syne',sans-serif; font-size: 1.5rem; font-weight: 800; color: #fff; letter-spacing: -.04em; margin-bottom: .3rem; }
.pr-mini-card-sub { font-size: .68rem; color: rgba(255,255,255,.3); }
.pr-mini-bar { height: 4px; border-radius: 2px; margin-top: .8rem; background: rgba(255,255,255,.07); overflow: hidden; }
.pr-mini-bar-fill { height: 100%; border-radius: 2px; background: linear-gradient(90deg,var(--c1),var(--c2)); width: 72%; }
.pr-hero-notif {
    position: absolute; top: 22%; right: 0%;
    background: rgba(6,14,32,.95); border: 1px solid rgba(16,185,129,.3); border-radius: 14px;
    padding: .75rem 1rem; display: flex; align-items: center; gap: .75rem;
    box-shadow: 0 10px 40px rgba(0,0,0,.5),0 0 20px rgba(16,185,129,.08);
    animation: pr-card-float-2 5s ease-in-out infinite .5s; z-index: 4; white-space: nowrap;
}
.pr-notif-icon { width: 32px; height: 32px; border-radius: 10px; background: rgba(16,185,129,.15); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.pr-notif-title { font-size: .75rem; font-weight: 700; color: #fff; }
.pr-notif-sub   { font-size: .65rem; color: rgba(255,255,255,.4); }
.pr-orbit-wrap  { position: absolute; top: 50%; left: 50%; width: 0; height: 0; pointer-events: none; z-index: 1; }
.pr-orbit-dot   { width: 8px; height: 8px; border-radius: 50%; background: var(--c1); box-shadow: 0 0 12px var(--c1); animation: pr-orbit 8s linear infinite; }
.pr-orbit-ring  { position: absolute; top: 50%; left: 50%; width: 260px; height: 260px; border: 1px dashed rgba(0,240,255,.08); border-radius: 50%; transform: translate(-50%,-50%); pointer-events: none; }

@media (max-width: 900px) {
    .pr-hero-layout { grid-template-columns: 1fr; }
    .pr-hero-right  { display: none; }
    .pr-hero-title  { font-size: clamp(2.4rem,8vw,3.8rem); }
}
@media (max-width: 480px) {
    .pr-search-tabs { overflow-x: auto; }
    .pr-trust-strip { flex-wrap: wrap; gap: 1rem; }
}

/* ── TICKER ───────────────────────────────────────────────── */
.pr-ticker-wrap {
    border-top: 1px solid rgba(255,255,255,.04);
    border-bottom: 1px solid rgba(255,255,255,.04);
    background: rgba(255,255,255,.015);
    padding: .8rem 0; overflow: hidden; position: relative; z-index: 1;
}
.pr-ticker-inner {
    display: flex; gap: 2rem;
    width: max-content;
    animation: pr-ticker 20s linear infinite;
    white-space: nowrap;
}
.pr-ticker-item {
    font-size: .7rem; font-weight: 700;
    letter-spacing: .2em; text-transform: uppercase;
    color: rgba(255,255,255,.15);
}
.pr-ticker-dot { color: rgba(255,255,255,.08); margin: 0 .5rem; }

/* ── STATS ────────────────────────────────────────────────── */
.pr-stats-section {
    max-width: 1100px; margin: 0 auto;
    padding: 5rem 2rem; position: relative; z-index: 1;
}
.pr-stats-grid {
    display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem;
}
.pr-stat-card {
    background: rgba(6,13,31,.9);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 20px; padding: 2rem; text-align: center;
    position: relative; overflow: hidden;
    transition: all .4s cubic-bezier(.23,1,.32,1); cursor: default;
}
.pr-stat-card::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(0,240,255,.05), transparent);
    opacity: 0; transition: opacity .4s;
}
.pr-stat-card::after {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, var(--c1), transparent);
    transform: scaleX(0); transition: transform .6s ease;
}
.pr-stat-card:hover {
    transform: translateY(-8px);
    border-color: rgba(0,240,255,.2);
    box-shadow: 0 20px 60px rgba(0,0,0,.5), 0 0 40px rgba(0,240,255,.06);
}
.pr-stat-card:hover::before { opacity: 1; }
.pr-stat-card:hover::after  { transform: scaleX(1); }
.pr-stat-number {
    font-family: 'Syne', sans-serif; font-size: 2.8rem; font-weight: 800;
    letter-spacing: -.04em;
    background: linear-gradient(135deg, #fff, rgba(255,255,255,.7));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    margin-bottom: .4rem;
}
.pr-stat-label  { font-size: .85rem; font-weight: 600; color: rgba(255,255,255,.7); margin-bottom: .3rem; }
.pr-stat-sub    { font-size: .72rem; color: rgba(255,255,255,.25); letter-spacing: .05em; }
.pr-stat-icon   { position: absolute; top: 1.2rem; right: 1.2rem; font-size: 1.4rem; opacity: .2; }

/* ── SECTION LABELS ───────────────────────────────────────── */
.pr-section-label {
    font-size: .7rem; font-weight: 700; letter-spacing: .2em;
    text-transform: uppercase; color: var(--c1);
    margin-bottom: .75rem;
    display: flex; align-items: center; gap: .75rem;
}
.pr-section-label::before { content: ''; width: 24px; height: 1px; background: var(--c1); }
.pr-section-label-center { justify-content: center; }
.pr-section-title {
    font-family: 'Syne', sans-serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800; letter-spacing: -.04em; line-height: 1.1;
}
.pr-section-title .pr-grad {
    background: linear-gradient(90deg, var(--c1), var(--c2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.pr-see-all {
    color: var(--c1); text-decoration: none;
    font-size: .85rem; font-weight: 600;
    display: flex; align-items: center; gap: .5rem;
    transition: gap .3s;
}
.pr-see-all:hover { gap: .8rem; }
.pr-section-header {
    display: flex; align-items: flex-end;
    justify-content: space-between; margin-bottom: 3rem;
}

/* ── CATEGORIES ───────────────────────────────────────────── */
.pr-cats-section {
    max-width: 1100px; margin: 0 auto;
    padding: 0 2rem 5rem; position: relative; z-index: 1;
}
.pr-cats-grid {
    display: grid; grid-template-columns: repeat(5,1fr); gap: 1.2rem;
}
.pr-cat-card {
    background: rgba(6,13,31,.9);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 20px; padding: 2rem 1.2rem; text-align: center;
    text-decoration: none; color: #fff;
    position: relative; overflow: hidden;
    transition: all .4s cubic-bezier(.23,1,.32,1);
}
.pr-cat-card-bg { position: absolute; inset: 0; opacity: 0; transition: opacity .4s; }
.pr-cat-card:hover .pr-cat-card-bg { opacity: 1; }
.pr-cat-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 30px 60px rgba(0,0,0,.6); }
.pr-cat-icon {
    font-size: 2.8rem; display: block; margin-bottom: 1rem;
    transition: transform .4s cubic-bezier(.23,1,.32,1);
}
.pr-cat-card:hover .pr-cat-icon { transform: scale(1.2) rotate(5deg); }
.pr-cat-name  { font-size: .9rem; font-weight: 700; margin-bottom: .3rem; }
.pr-cat-count { font-size: .72rem; color: rgba(255,255,255,.3); }

/* per-category colour accents */
.pr-cat-1 .pr-cat-card-bg { background: linear-gradient(135deg, rgba(16,185,129,.12), transparent); }
.pr-cat-1:hover { border-color: rgba(16,185,129,.4); }
.pr-cat-2 .pr-cat-card-bg { background: linear-gradient(135deg, rgba(59,130,246,.12), transparent); }
.pr-cat-2:hover { border-color: rgba(59,130,246,.4); }
.pr-cat-3 .pr-cat-card-bg { background: linear-gradient(135deg, rgba(236,72,153,.12), transparent); }
.pr-cat-3:hover { border-color: rgba(236,72,153,.4); }
.pr-cat-4 .pr-cat-card-bg { background: linear-gradient(135deg, rgba(0,240,255,.12), transparent); }
.pr-cat-4:hover { border-color: rgba(0,240,255,.4); }
.pr-cat-5 .pr-cat-card-bg { background: linear-gradient(135deg, rgba(245,158,11,.12), transparent); }
.pr-cat-5:hover { border-color: rgba(245,158,11,.4); }

/* ── FEATURED LISTINGS ────────────────────────────────────── */
.pr-listings-section {
    max-width: 1100px; margin: 0 auto;
    padding: 0 2rem 6rem; position: relative; z-index: 1;
}
.pr-listings-grid {
    display: grid; grid-template-columns: repeat(3,1fr); gap: 2rem;
}
.pr-listing-card {
    background: rgba(6,13,31,.98);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 22px; overflow: hidden;
    transition: all .4s cubic-bezier(.23,1,.32,1);
    display: flex; flex-direction: column; height: 100%;
}
.pr-listing-card:hover {
    transform: translateY(-10px);
    border-color: rgba(0,240,255,.25);
    box-shadow: 0 30px 80px rgba(0,0,0,.7), 0 0 50px rgba(0,240,255,.06);
}
.pr-listing-img {
    height: 210px; position: relative; overflow: hidden;
    background: linear-gradient(135deg,#0f1f3d,#1a2d50);
}
.pr-listing-img img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .5s ease;
}
.pr-listing-card:hover .pr-listing-img img { transform: scale(1.05); }
.pr-listing-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(6,13,31,.85) 0%, transparent 60%);
}
.pr-listing-img-fallback {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center; font-size: 4rem;
}
.pr-listing-featured-badge {
    position: absolute; top: 12px; left: 12px;
    background: linear-gradient(135deg, var(--c1), #0077ff);
    color: #000; font-size: .65rem; font-weight: 900;
    text-transform: uppercase; letter-spacing: .1em;
    padding: .3rem .75rem; border-radius: 100px;
}
.pr-listing-city {
    position: absolute; bottom: 12px; left: 12px;
    display: flex; align-items: center; gap: .4rem;
    font-size: .75rem; color: rgba(255,255,255,.7); font-weight: 500;
}
.pr-listing-city-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--c1); }
.pr-listing-wishlist { position: absolute; top: 12px; right: 12px; z-index: 10; }
.pr-listing-body {
    padding: 1.4rem; flex: 1; display: flex; flex-direction: column;
}
.pr-listing-title {
    font-size: .95rem; font-weight: 700; margin-bottom: .75rem;
    line-height: 1.4; color: #fff;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
    transition: color .3s; text-decoration: none;
}
.pr-listing-card:hover .pr-listing-title { color: var(--c1); }
.pr-listing-meta {
    display: flex; align-items: center; gap: .5rem;
    font-size: .72rem; color: rgba(255,255,255,.35); margin-bottom: 1rem;
}
.pr-listing-stars { color: #f59e0b; font-weight: 700; }
.pr-listing-tag {
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(255,255,255,.08);
    padding: .2rem .6rem; border-radius: 6px;
}
.pr-listing-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding-top: 1rem; border-top: 1px solid rgba(255,255,255,.06);
    margin-top: auto;
}
.pr-listing-price {
    font-family: 'Syne', sans-serif; font-size: 1.3rem; font-weight: 800; color: #fff;
}
.pr-listing-price small {
    font-family: 'Space Grotesk', sans-serif;
    font-size: .72rem; font-weight: 400;
    color: rgba(255,255,255,.3); margin-left: .3rem;
}
.pr-listing-view {
    font-size: .75rem; font-weight: 700; color: var(--c1);
    background: rgba(0,240,255,.08);
    border: 1px solid rgba(0,240,255,.2);
    padding: .4rem 1rem; border-radius: 8px;
    transition: all .3s; text-decoration: none;
}
.pr-listing-card:hover .pr-listing-view {
    background: var(--c1); color: #000;
    box-shadow: 0 0 20px rgba(0,240,255,.4);
}

/* ── HOW IT WORKS ─────────────────────────────────────────── */
.pr-how-section {
    max-width: 1100px; margin: 0 auto;
    padding: 0 2rem 6rem; position: relative; z-index: 1;
}
.pr-steps-grid {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1.5rem; position: relative;
}
.pr-steps-connector {
    position: absolute; top: 3.5rem;
    left: calc(12.5% + 1rem); right: calc(12.5% + 1rem);
    height: 1px;
    background: linear-gradient(90deg, var(--c1), var(--c2), var(--c3), var(--c4));
    opacity: .25; pointer-events: none;
}
.pr-step-card {
    background: rgba(6,13,31,.9);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 20px; padding: 2rem 1.5rem;
    position: relative; overflow: hidden;
    transition: all .4s cubic-bezier(.23,1,.32,1);
}
.pr-step-card::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(0,240,255,.04), transparent);
    opacity: 0; transition: opacity .4s;
}
.pr-step-card:hover { transform: translateY(-8px); border-color: rgba(0,240,255,.2); }
.pr-step-card:hover::before { opacity: 1; }
.pr-step-num { font-family: 'Syne', sans-serif; font-size: .7rem; font-weight: 800; letter-spacing: .2em; color: rgba(0,240,255,.3); margin-bottom: 1.2rem; }
.pr-step-icon { font-size: 2.2rem; margin-bottom: 1.2rem; display: block; transition: transform .4s; }
.pr-step-card:hover .pr-step-icon { transform: scale(1.15); }
.pr-step-title { font-size: .9rem; font-weight: 700; margin-bottom: .6rem; color: #fff; }
.pr-step-desc  { font-size: .78rem; color: rgba(255,255,255,.4); line-height: 1.7; }

/* ── REVIEWS ──────────────────────────────────────────────── */
.pr-reviews-section {
    padding: 0 0 7rem;
    position: relative; z-index: 1;
    overflow: hidden;
}
.pr-reviews-header {
    max-width: 1100px; margin: 0 auto; padding: 0 2rem 3.5rem;
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 2rem;
}
/* Aggregate rating bar */
.pr-reviews-aggregate {
    display: flex; align-items: center; gap: 1.5rem;
    padding: 1.2rem 1.8rem;
    background: rgba(255,255,255,.03);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 18px; backdrop-filter: blur(12px);
    flex-shrink: 0;
}
.pr-reviews-big-score {
    font-family: 'Syne', sans-serif;
    font-size: 3rem; font-weight: 800; line-height: 1;
    background: linear-gradient(135deg, #fff, rgba(255,255,255,.7));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.pr-reviews-stars-row {
    display: flex; gap: 3px; margin-bottom: .3rem;
}
.pr-reviews-stars-row span { font-size: 1rem; color: #f59e0b; }
.pr-reviews-count { font-size: .72rem; color: rgba(255,255,255,.3); font-weight: 600; }

/* Marquee track */
.pr-reviews-marquee-wrap {
    position: relative;
}
.pr-reviews-marquee-wrap::before,
.pr-reviews-marquee-wrap::after {
    content: '';
    position: absolute; top: 0; bottom: 0; width: 120px; z-index: 2;
    pointer-events: none;
}
.pr-reviews-marquee-wrap::before {
    left: 0;
    background: linear-gradient(to right, var(--bg, #020814), transparent);
}
.pr-reviews-marquee-wrap::after {
    right: 0;
    background: linear-gradient(to left, var(--bg, #020814), transparent);
}

@keyframes pr-marquee-fwd { from { transform: translateX(0); } to { transform: translateX(-50%); } }
@keyframes pr-marquee-rev { from { transform: translateX(-50%); } to { transform: translateX(0); } }

.pr-reviews-track {
    display: flex; gap: 1.5rem;
    width: max-content;
    animation: pr-marquee-fwd 40s linear infinite;
}
.pr-reviews-track:hover { animation-play-state: paused; }
.pr-reviews-track-rev {
    animation-name: pr-marquee-rev;
    animation-duration: 45s;
}

/* Individual card */
.pr-review-card {
    width: 320px; flex-shrink: 0;
    background: rgba(6,13,31,.95);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 22px; padding: 1.6rem;
    position: relative; overflow: hidden;
    transition: border-color .3s, transform .3s;
    cursor: default;
}
.pr-review-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0,240,255,.3), transparent);
    opacity: 0; transition: opacity .3s;
}
.pr-review-card:hover {
    border-color: rgba(0,240,255,.2);
    transform: translateY(-4px);
}
.pr-review-card:hover::before { opacity: 1; }

/* Quote mark */
.pr-review-quote {
    position: absolute; top: 1rem; right: 1.2rem;
    font-size: 3.5rem; line-height: 1;
    color: rgba(0,240,255,.06);
    font-family: Georgia, serif; font-weight: 900;
    pointer-events: none; user-select: none;
}
/* Stars */
.pr-review-stars {
    display: flex; gap: 2px; margin-bottom: 1rem;
}
.pr-review-stars span { font-size: .85rem; }
.pr-review-stars .on  { color: #f59e0b; }
.pr-review-stars .off { color: rgba(255,255,255,.12); }
/* Text */
.pr-review-text {
    font-size: .85rem; color: rgba(255,255,255,.65);
    line-height: 1.7; margin-bottom: 1.2rem;
    display: -webkit-box; -webkit-line-clamp: 4;
    -webkit-box-orient: vertical; overflow: hidden;
}
/* Footer */
.pr-review-footer {
    display: flex; align-items: center; gap: .85rem;
    padding-top: 1rem; border-top: 1px solid rgba(255,255,255,.06);
}
.pr-review-avatar {
    width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--c1), var(--c2));
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 800; color: #000;
    box-shadow: 0 0 10px rgba(0,240,255,.2);
}
.pr-review-name {
    font-size: .82rem; font-weight: 700; color: #fff;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.pr-review-listing {
    font-size: .7rem; color: rgba(0,240,255,.5);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    text-decoration: none; transition: color .2s;
    display: block;
}
.pr-review-listing:hover { color: var(--c1); }
.pr-review-date {
    font-size: .68rem; color: rgba(255,255,255,.2);
    margin-left: auto; flex-shrink: 0;
}

/* ── CTA ──────────────────────────────────────────────────── */
.pr-cta-section {
    max-width: 1100px; margin: 0 auto;
    padding: 0 2rem 6rem; position: relative; z-index: 1;
}
.pr-cta-box {
    border-radius: 28px; padding: 5rem;
    position: relative; overflow: hidden;
    border: 1px solid rgba(0,240,255,.15);
}
.pr-cta-box-bg {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(0,240,255,.06), rgba(124,58,237,.08));
    z-index: 0;
}
.pr-cta-grid {
    position: absolute; inset: 0; opacity: .02;
    background-image: linear-gradient(rgba(255,255,255,1) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(255,255,255,1) 1px, transparent 1px);
    background-size: 40px 40px;
}
.pr-cta-inner {
    position: relative; z-index: 1;
    display: flex; align-items: center;
    justify-content: space-between; gap: 4rem;
}
.pr-cta-content { max-width: 540px; }
.pr-cta-label {
    font-size: .7rem; font-weight: 700; letter-spacing: .2em;
    text-transform: uppercase; color: var(--c1); margin-bottom: 1rem;
    display: flex; align-items: center; gap: .75rem;
}
.pr-cta-label::before { content: ''; width: 24px; height: 1px; background: var(--c1); }
.pr-cta-title {
    font-family: 'Syne', sans-serif;
    font-size: clamp(2rem, 3.5vw, 2.8rem);
    font-weight: 800; letter-spacing: -.04em; line-height: 1.1; margin-bottom: 1.2rem; color: #fff;
}
.pr-cta-title .pr-grad {
    background: linear-gradient(90deg, var(--c1), var(--c4));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.pr-cta-desc { font-size: .9rem; color: rgba(255,255,255,.4); line-height: 1.8; margin-bottom: 2rem; }
.pr-cta-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
.pr-btn-primary {
    background: linear-gradient(135deg, var(--c1), #0077ff);
    color: #000; font-weight: 800; font-size: .85rem; letter-spacing: .05em;
    padding: .9rem 2rem; border-radius: 12px; border: none; cursor: pointer;
    text-decoration: none; transition: all .3s;
    display: inline-flex; align-items: center; gap: .5rem;
    box-shadow: 0 0 40px rgba(0,240,255,.3);
    font-family: 'Space Grotesk', sans-serif;
}
.pr-btn-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 50px rgba(0,240,255,.5); }
.pr-btn-secondary {
    background: rgba(255,255,255,.04); color: #fff;
    font-weight: 600; font-size: .85rem;
    padding: .9rem 2rem; border-radius: 12px;
    border: 1px solid rgba(255,255,255,.1); cursor: pointer;
    text-decoration: none; transition: all .3s;
    font-family: 'Space Grotesk', sans-serif;
}
.pr-btn-secondary:hover { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.2); }
.pr-cta-emoji { font-size: 7rem; animation: pr-float 4s ease-in-out infinite; opacity: .9; flex-shrink: 0; }

/* ── FOOTER ───────────────────────────────────────────────── */
.pr-footer { position: relative; z-index: 1; border-top: 1px solid rgba(255,255,255,.04); background: rgba(2,8,20,.98); }
.pr-footer-top {
    max-width: 1100px; margin: 0 auto; padding: 4rem 2rem;
    display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 4rem;
}
.pr-footer-logo {
    display: flex; align-items: center; gap: .75rem;
    text-decoration: none; margin-bottom: 1.2rem;
}
.pr-footer-logo-icon {
    width: 38px; height: 38px; border-radius: 10px;
    background: linear-gradient(135deg, var(--c1), var(--c2));
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; box-shadow: 0 0 20px rgba(0,240,255,.3);
}
.pr-footer-logo-text {
    font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.1rem;
    background: linear-gradient(90deg, var(--c1), #fff);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.pr-footer-desc { font-size: .83rem; color: rgba(255,255,255,.25); line-height: 1.8; margin-bottom: 1.5rem; }
.pr-social-row { display: flex; gap: .75rem; }
.pr-social-btn {
    width: 36px; height: 36px; border-radius: 10px;
    border: 1px solid rgba(255,255,255,.1);
    background: rgba(255,255,255,.03);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; font-weight: 800;
    color: rgba(255,255,255,.4); cursor: pointer; transition: all .3s; text-decoration: none;
}
.pr-social-btn:hover {
    background: rgba(0,240,255,.1);
    border-color: rgba(0,240,255,.3); color: var(--c1);
    transform: translateY(-2px);
}
.pr-footer-col h4 {
    font-size: .65rem; font-weight: 800; letter-spacing: .2em;
    text-transform: uppercase; color: rgba(0,240,255,.4);
    margin-bottom: 1.4rem; font-family: 'Space Grotesk', sans-serif;
}
.pr-footer-col ul { list-style: none; display: flex; flex-direction: column; gap: .75rem; }
.pr-footer-col a { color: rgba(255,255,255,.28); font-size: .83rem; text-decoration: none; transition: color .3s; }
.pr-footer-col a:hover { color: rgba(255,255,255,.8); }
.pr-footer-bottom {
    max-width: 1100px; margin: 0 auto; padding: 1.5rem 2rem;
    display: flex; align-items: center; justify-content: space-between;
    border-top: 1px solid rgba(255,255,255,.04);
}
.pr-footer-copy   { font-size: .75rem; color: rgba(255,255,255,.18); }
.pr-footer-live   { display: flex; align-items: center; gap: .5rem; font-size: .75rem; color: rgba(255,255,255,.18); }
.pr-live-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--c4); box-shadow: 0 0 8px var(--c4);
    animation: pr-pulse 2s infinite;
}

/* ── RESPONSIVE ───────────────────────────────────────────── */
@media (max-width: 768px) {
    .pr-stats-grid,
    .pr-cats-grid,
    .pr-listings-grid,
    .pr-steps-grid { grid-template-columns: 1fr 1fr; }
    .pr-footer-top { grid-template-columns: 1fr 1fr; }
    .pr-cta-inner  { flex-direction: column; }
    .pr-cta-emoji  { display: none; }
    .pr-hero-title { font-size: 2.8rem; }
}
@media (max-width: 480px) {
    .pr-stats-grid,
    .pr-listings-grid,
    .pr-steps-grid { grid-template-columns: 1fr; }
    .pr-cats-grid  { grid-template-columns: repeat(2,1fr); }
    .pr-footer-top { grid-template-columns: 1fr; gap: 2rem; }
}
</style>
@endpush

{{-- ── PARTICLE CANVAS ───────────────────────────────────────── --}}
{{-- NOTE: #custom-cursor, #custom-cursor-ring, and #particle-canvas are
     already rendered by the app layout. The home-page particle canvas
     below uses a separate ID so it doesn't conflict. --}}
<canvas id="pr-bg-canvas" style="position:fixed;inset:0;z-index:0;pointer-events:none;"></canvas>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- HERO                                                        --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<section class="pr-hero">
    <div class="pr-hero-grid"></div>
    <div class="pr-hero-orb-1" style="pointer-events:none"></div>
    <div class="pr-hero-orb-2" style="pointer-events:none"></div>
    <div class="pr-hero-orb-3" style="pointer-events:none"></div>

    <div class="pr-hero-layout">

        {{-- ── LEFT: Content ── --}}
        <div class="pr-hero-left">

            <div class="pr-hero-badges-row">
                <div class="pr-hero-badge-pill">
                    <span class="pr-hero-badge-dot"></span>
                    <span class="pr-hero-badge-text">Pakistan's #1 Rental Platform</span>
                </div>
                <div class="pr-hero-badge-sep"></div>
                <div class="pr-hero-badge-secondary">🔒 Verified Listings</div>
            </div>

            <h1 class="pr-hero-title">
                <span class="line-static">Rent anything,</span>
                <span class="line-cycling">
                    <span class="line-cycling-inner" id="pr-cycling-word">anywhere</span>
                </span>
                <span class="line-sub">across every city in Pakistan</span>
            </h1>

            <p class="pr-hero-sub">
                From <strong>homes &amp; vehicles</strong> to shadi wear &amp; electronics —
                browse <span class="pr-accent">{{ number_format($stats['listings']) }}+ verified listings</span>
                with secure bookings, real reviews, and zero hassle.
            </p>

            <div class="pr-search-widget">
                <div class="pr-search-tabs">
                    <button class="pr-search-tab active" onclick="setSearchTab(this,'properties')">🏠 Homes</button>
                    <button class="pr-search-tab" onclick="setSearchTab(this,'vehicles')">🚗 Vehicles</button>
                    <button class="pr-search-tab" onclick="setSearchTab(this,'electronics')">💻 Electronics</button>
                    <button class="pr-search-tab" onclick="setSearchTab(this,'')">🔍 All</button>
                </div>
                <form action="{{ route('browse') }}" method="GET" id="pr-search-form">
                    <input type="hidden" name="category" id="pr-search-cat" value="properties">
                    <div class="pr-search-row">
                        <div class="pr-search-input-wrap">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="rgba(0,240,255,.5)" stroke-width="2.5" style="flex-shrink:0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <input type="text" name="q" class="pr-search-input" placeholder="City, area or listing name…" autocomplete="off">
                        </div>
                        <div class="pr-search-divider"></div>
                        <div class="pr-search-select-wrap">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="rgba(255,255,255,.3)" stroke-width="2" style="flex-shrink:0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                            </svg>
                            <select name="sort" class="pr-search-select">
                                <option value="newest">Newest first</option>
                                <option value="price_low">Price: Low → High</option>
                                <option value="price_high">Price: High → Low</option>
                            </select>
                        </div>
                        <button type="submit" class="pr-search-btn">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Search
                        </button>
                    </div>
                </form>
                <div class="pr-search-chips">
                    <span class="pr-search-chips-label">Popular:</span>
                    @foreach(['Lahore','Karachi','Islamabad','Rawalpindi','Faisalabad','Multan'] as $city)
                    <a href="{{ route('browse', ['q' => $city]) }}" class="pr-city-chip">{{ $city }}</a>
                    @endforeach
                </div>
            </div>

            <div class="pr-trust-strip">
                <div class="pr-trust-item"><div class="pr-trust-icon">✅</div><span>Verified hosts</span></div>
                <div class="pr-trust-item"><div class="pr-trust-icon">🔐</div><span>Secure payments</span></div>
                <div class="pr-trust-item"><div class="pr-trust-icon">⭐</div><span>{{ number_format($stats['reviews']) }}+ reviews</span></div>
                <div class="pr-trust-item"><div class="pr-trust-icon">🗺️</div><span>{{ $stats['cities'] }} cities</span></div>
            </div>
        </div>

        {{-- ── RIGHT: Floating card stack ── --}}
        <div class="pr-hero-right">
            <div class="pr-orbit-ring"></div>
            <div class="pr-orbit-wrap"><div class="pr-orbit-dot"></div></div>

            <div class="pr-hero-card-main">
                <div class="pr-card-img">
                    🏠
                    <div class="pr-card-img-overlay"></div>
                    <div class="pr-card-badge">Featured</div>
                </div>
                <div class="pr-card-body">
                    <div class="pr-card-title">Luxury Apartment — DHA Phase 6</div>
                    <div class="pr-card-meta">
                        <div class="pr-card-location">
                            <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Lahore, Punjab
                        </div>
                        <div class="pr-card-stars">★★★★★ 4.9</div>
                    </div>
                    <div class="pr-card-footer">
                        <div class="pr-card-price">Rs 8,500 <small>/ day</small></div>
                        <a href="{{ route('browse') }}" class="pr-card-btn">View →</a>
                    </div>
                </div>
            </div>

            <div class="pr-hero-card-2">
                <div class="pr-mini-card-label cyan">This Month</div>
                <div class="pr-mini-card-value">{{ number_format($stats['listings']) }}+</div>
                <div class="pr-mini-card-sub">Active listings live</div>
                <div class="pr-mini-bar"><div class="pr-mini-bar-fill"></div></div>
            </div>

            <div class="pr-hero-card-3">
                <div class="pr-mini-card-label pink">Community</div>
                <div class="pr-mini-card-value">{{ number_format($stats['renters']) }}</div>
                <div class="pr-mini-card-sub">Hosts &amp; renters</div>
                <div class="pr-mini-bar"><div class="pr-mini-bar-fill" style="background:linear-gradient(90deg,var(--c3),var(--c2));width:60%"></div></div>
            </div>

            <div class="pr-hero-notif">
                <div class="pr-notif-icon">🎉</div>
                <div>
                    <div class="pr-notif-title">New booking confirmed!</div>
                    <div class="pr-notif-sub">Just now · Karachi</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- CITY TICKER                                                 --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="pr-ticker-wrap">
    <div class="pr-ticker-inner">
        @foreach(['Lahore','Karachi','Islamabad','Rawalpindi','Faisalabad','Peshawar','Multan','Quetta','Sialkot','Hyderabad',
                  'Lahore','Karachi','Islamabad','Rawalpindi','Faisalabad','Peshawar','Multan','Quetta','Sialkot','Hyderabad'] as $city)
        <span class="pr-ticker-item">{{ $city }}</span>
        <span class="pr-ticker-dot">&middot;</span>
        @endforeach
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- STATS                                                       --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<section class="pr-stats-section">
    <div class="pr-stats-grid">
        <div class="pr-stat-card">
            <span class="pr-stat-icon">🏘️</span>
            <div class="pr-stat-number pr-stat-counter" data-target="{{ $stats['listings'] }}">0</div>
            <div class="pr-stat-label">Active Listings</div>
            <div class="pr-stat-sub">Approved &amp; live</div>
        </div>
        <div class="pr-stat-card">
            <span class="pr-stat-icon">👥</span>
            <div class="pr-stat-number pr-stat-counter" data-target="{{ $stats['renters'] }}">0</div>
            <div class="pr-stat-label">Registered Users</div>
            <div class="pr-stat-sub">Hosts &amp; renters</div>
        </div>
        <div class="pr-stat-card">
            <span class="pr-stat-icon">🗺️</span>
            <div class="pr-stat-number pr-stat-counter" data-target="{{ $stats['cities'] }}">0</div>
            <div class="pr-stat-label">Cities Covered</div>
            <div class="pr-stat-sub">Across Pakistan</div>
        </div>
        <div class="pr-stat-card">
            <span class="pr-stat-icon">⭐</span>
            <div class="pr-stat-number pr-stat-counter" data-target="{{ $stats['reviews'] }}">0</div>
            <div class="pr-stat-label">Reviews Submitted</div>
            <div class="pr-stat-sub">By real renters</div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- CATEGORIES                                                  --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@php
$catMeta = [
    'properties'  => ['icon' => '🏠', 'label' => 'Houses',      'cls' => 'pr-cat-1'],
    'vehicles'    => ['icon' => '🚗', 'label' => 'Vehicles',     'cls' => 'pr-cat-2'],
    'shadi-wear'  => ['icon' => '👗', 'label' => 'Shadi Wear',   'cls' => 'pr-cat-3'],
    'electronics' => ['icon' => '💻', 'label' => 'Electronics',  'cls' => 'pr-cat-4'],
    'tools'       => ['icon' => '🔧', 'label' => 'Tools',        'cls' => 'pr-cat-5'],
];
@endphp

<section class="pr-cats-section">
    <div class="pr-section-header">
        <div>
            <div class="pr-section-label">Explore by type</div>
            <h2 class="pr-section-title">Browse <span class="pr-grad">categories</span></h2>
        </div>
        <a href="{{ route('browse') }}" class="pr-see-all">View all &rarr;</a>
    </div>

    <div class="pr-cats-grid">
        @foreach($categories->take(5) as $category)
        @php
            $m     = $catMeta[$category->slug] ?? ['icon' => '📦', 'label' => $category->name, 'cls' => ''];
            $count = \App\Models\Listing::where('category_id', $category->id)->where('status','approved')->count();
        @endphp
        <a href="{{ route('browse', ['category' => $category->slug]) }}"
           class="pr-cat-card {{ $m['cls'] }}">
            <div class="pr-cat-card-bg"></div>
            <span class="pr-cat-icon">{{ $m['icon'] }}</span>
            <div class="pr-cat-name">{{ $m['label'] }}</div>
            <div class="pr-cat-count">{{ $count }} listing{{ $count !== 1 ? 's' : '' }}</div>
        </a>
        @endforeach
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- FEATURED LISTINGS                                           --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@php
$catIcons = [
    'properties'  => '🏠',
    'vehicles'    => '🚗',
    'shadi-wear'  => '👗',
    'electronics' => '💻',
    'tools'       => '🔧',
];
@endphp

<section class="pr-listings-section">
    <div class="pr-section-header">
        <div>
            <div class="pr-section-label">Hand-picked for you</div>
            <h2 class="pr-section-title">Featured <span class="pr-grad">listings</span></h2>
        </div>
        <a href="{{ route('browse') }}" class="pr-see-all">Browse all &rarr;</a>
    </div>

    <div class="pr-listings-grid">
        @foreach($featuredListings->take(6) as $listing)
        <div class="pr-listing-card">

            {{-- Image --}}
            <a href="{{ route('listings.show', $listing) }}" style="text-decoration:none;">
                <div class="pr-listing-img">
                    @if(isset($listing->images) && count($listing->images) > 0)
                        <img src="{{ Storage::disk('public')->url($listing->images[0]) }}"
                             alt="{{ $listing->title }}">
                        <div class="pr-listing-img-overlay"></div>
                    @else
                        <div class="pr-listing-img-fallback">
                            {{ $catIcons[$listing->category->slug] ?? '📦' }}
                        </div>
                    @endif

                    @if($listing->is_featured)
                    <div class="pr-listing-featured-badge">Featured</div>
                    @endif

                    <div class="pr-listing-wishlist">
                        <livewire:listings.toggle-wishlist
                            :listing="$listing"
                            :key="'wish-home-'.$listing->id" />
                    </div>

                    <div class="pr-listing-city">
                        <div class="pr-listing-city-dot"></div>
                        {{ $listing->location_city }}
                    </div>
                </div>
            </a>

            {{-- Body --}}
            <div class="pr-listing-body">
                <a href="{{ route('listings.show', $listing) }}" class="pr-listing-title">
                    {{ $listing->title }}
                </a>

                <div class="pr-listing-meta">
                    @php $avgRating = $listing->reviews()->avg('rating'); @endphp
                    @if($avgRating)
                        <span class="pr-listing-stars">&#9733; {{ number_format($avgRating, 1) }}</span>
                        <span>&middot;</span>
                        <span>({{ $listing->reviews()->count() }})</span>
                        <span>&middot;</span>
                    @endif
                    <span class="pr-listing-tag">{{ $listing->category->name }}</span>
                </div>

                <div class="pr-listing-footer">
                    <div class="pr-listing-price">
                        Rs {{ number_format($listing->price_per_day) }}
                        <small>/ day</small>
                    </div>
                    <a href="{{ route('listings.show', $listing) }}" class="pr-listing-view">
                        View &rarr;
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div style="text-align:center;margin-top:4rem;">
        <a href="{{ route('browse') }}" class="pr-btn-primary">
            Browse all listings &rarr;
        </a>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- HOW IT WORKS                                                --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<section class="pr-how-section">
    <div style="text-align:center;margin-bottom:3.5rem;">
        <div class="pr-section-label pr-section-label-center">Simple process</div>
        <h2 class="pr-section-title">How <span class="pr-grad">PAK RENTALS</span> works</h2>
    </div>

    <div class="pr-steps-grid">
        <div class="pr-steps-connector"></div>
        @foreach([
            ['01','🔍','Search & discover','Browse thousands of verified listings. Filter by city, type, and budget.'],
            ['02','📋','Book with confidence','Check availability, message the owner, and book securely in minutes.'],
            ['03','💳','Pay safely','Payment held in escrow until handover confirmed. Full protection.'],
            ['04','⭐','Move in & review','Enjoy your rental and leave a review to help the community.'],
        ] as $step)
        <div class="pr-step-card">
            <div class="pr-step-num">{{ $step[0] }}</div>
            <span class="pr-step-icon">{{ $step[1] }}</span>
            <h3 class="pr-step-title">{{ $step[2] }}</h3>
            <p class="pr-step-desc">{{ $step[3] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- REVIEWS (Livewire)                                          --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@php
    $reviewCount  = $stats['reviews'];
    $avgScore     = \App\Models\Review::avg('rating') ?? 4.8;
    $avgFormatted = number_format($avgScore, 1);
@endphp
<section class="pr-reviews-section">
    <div class="pr-reviews-header">
        <div>
            <div class="pr-section-label">What renters say</div>
            <h2 class="pr-section-title">Real <span class="pr-grad">reviews</span></h2>
            <p style="font-size:.85rem;color:rgba(255,255,255,.3);margin-top:.6rem;max-width:380px;line-height:1.6;">
                From verified renters across Pakistan — updated in real time.
            </p>
        </div>

        {{-- Aggregate score block --}}
        <div class="pr-reviews-aggregate">
            <div class="pr-reviews-big-score">{{ $avgFormatted }}</div>
            <div>
                <div class="pr-reviews-stars-row">
                    @for($i = 1; $i <= 5; $i++)
                        <span>{{ $i <= round($avgScore) ? '★' : '☆' }}</span>
                    @endfor
                </div>
                <div class="pr-reviews-count">{{ number_format($reviewCount) }} verified reviews</div>
            </div>
        </div>
    </div>

    <livewire:reviews.latest-reviews />
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- CTA                                                         --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<section class="pr-cta-section">
    <div class="pr-cta-box">
        <div class="pr-cta-box-bg"></div>
        <div class="pr-cta-grid"></div>
        <div class="pr-cta-inner">
            <div class="pr-cta-content">
                <div class="pr-cta-label">For property owners</div>
                <h2 class="pr-cta-title">
                    Start earning from<br>
                    <span class="pr-grad">your space today</span>
                </h2>
                <p class="pr-cta-desc">
                    List your property in under 5 minutes. Set your own price,
                    manage bookings, and get paid securely with full escrow protection.
                </p>
                <div class="pr-cta-btns">
                    @auth
                    <a href="{{ route('listings.create') }}" class="pr-btn-primary">
                        List your space &rarr;
                    </a>
                    @else
                    <a href="{{ route('register') }}" class="pr-btn-primary">
                        List your space &rarr;
                    </a>
                    @endauth
                    <a href="{{ route('browse') }}" class="pr-btn-secondary">Learn more</a>
                </div>
            </div>
            <div class="pr-cta-emoji">🏡</div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- FOOTER                                                      --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<footer class="pr-footer">
    <div class="pr-footer-top">
        {{-- Brand --}}
        <div>
            <a href="{{ route('home') }}" class="pr-footer-logo">
                <div class="pr-footer-logo-icon">🏠</div>
                <span class="pr-footer-logo-text">PAK RENTALS</span>
            </a>
            <p class="pr-footer-desc">
                Pakistan's most trusted rental marketplace &mdash; connecting owners and
                renters with complete transparency, security, and zero hassle.
            </p>
            <div class="pr-social-row">
                <a href="#" class="pr-social-btn">f</a>
                <a href="#" class="pr-social-btn">in</a>
                <a href="#" class="pr-social-btn">tw</a>
            </div>
        </div>

        {{-- Explore --}}
        <div class="pr-footer-col">
            <h4>Explore</h4>
            <ul>
                <li><a href="{{ route('browse') }}">Browse listings</a></li>
                <li><a href="{{ route('browse', ['category' => 'properties']) }}">Houses &amp; Apartments</a></li>
                <li><a href="{{ route('browse', ['category' => 'vehicles']) }}">Vehicles</a></li>
                <li><a href="{{ route('browse', ['category' => 'shadi-wear']) }}">Shadi Wear</a></li>
                <li><a href="{{ route('browse', ['category' => 'electronics']) }}">Electronics</a></li>
            </ul>
        </div>

        {{-- Account --}}
        <div class="pr-footer-col">
            <h4>Account</h4>
            <ul>
                <li><a href="{{ route('login') }}">Sign in</a></li>
                <li><a href="{{ route('register') }}">Create account</a></li>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('listings.create') }}">List your item</a></li>
                <li><a href="{{ route('inbox.index') }}">Messages</a></li>
            </ul>
        </div>

        {{-- Company --}}
        <div class="pr-footer-col">
            <h4>Company</h4>
            <ul>
                <li><a href="{{ route('policy.show') }}">Privacy policy</a></li>
                <li><a href="{{ route('terms.show') }}">Terms of service</a></li>
                <li><a href="#">About us</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="pr-footer-bottom">
        <p class="pr-footer-copy">
            &copy; {{ date('Y') }} PAK RENTALS &mdash; Crafted for modern renting
        </p>
        <div class="pr-footer-live">
            <div class="pr-live-dot"></div>
            Made in Pakistan &bull; Built with care for every host and renter
        </div>
    </div>
</footer>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- SCRIPTS                                                     --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@push('scripts')
<script>
(function () {

    /* ── PARTICLE CANVAS (home-page secondary layer) ──────── */
    const canvas = document.getElementById('pr-bg-canvas');
    if (canvas) {
    const ctx    = canvas.getContext('2d');
    let W, H, particles = [];

    function resize() {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    class Particle {
        constructor() { this.reset(); }
        reset() {
            this.x      = Math.random() * W;
            this.y      = Math.random() * H;
            this.size   = Math.random() * 1.5 + 0.3;
            this.speedX = (Math.random() - .5) * .3;
            this.speedY = (Math.random() - .5) * .3;
            this.life   = Math.random();
            this.maxLife = Math.random() * 200 + 100;
            this.color  = Math.random() > .5 ? '0,240,255' : '124,58,237';
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            this.life++;
            if (this.life > this.maxLife || this.x < 0 || this.x > W || this.y < 0 || this.y > H) {
                this.reset();
            }
        }
        draw() {
            const a = Math.sin(this.life / this.maxLife * Math.PI) * 0.4;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${this.color},${a})`;
            ctx.fill();
        }
    }

    for (let i = 0; i < 150; i++) particles.push(new Particle());

    function animateCanvas() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => { p.update(); p.draw(); });

        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx   = particles[i].x - particles[j].x;
                const dy   = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 80) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = `rgba(0,240,255,${(1 - dist / 80) * 0.06})`;
                    ctx.lineWidth   = .5;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(animateCanvas);
    }
    animateCanvas();
    } // end if (canvas)

    /* ── STAT COUNTERS ─────────────────────────────────────── */
    function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);

            const el     = entry.target;
            const target = parseInt(el.dataset.target, 10) || 0;
            const dur    = 2000;
            const start  = performance.now();

            (function tick(now) {
                const p  = Math.min((now - start) / dur, 1);
                el.textContent = Math.round(easeOut(p) * target).toLocaleString();
                if (p < 1) requestAnimationFrame(tick);
            })(start);
        });
    }, { threshold: 0.4 });

    document.querySelectorAll('.pr-stat-counter').forEach(el => observer.observe(el));

    /* ── MAGNETIC BUTTONS ──────────────────────────────────── */
    document.querySelectorAll('.pr-btn-primary, .pr-search-btn').forEach(btn => {
        btn.addEventListener('mousemove', e => {
            const r = btn.getBoundingClientRect();
            const x = (e.clientX - r.left - r.width  / 2) * .25;
            const y = (e.clientY - r.top  - r.height / 2) * .25;
            btn.style.transform = `translate(${x}px,${y}px)`;
        });
        btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
    });

})();
</script>
@endpush

</x-app-layout>

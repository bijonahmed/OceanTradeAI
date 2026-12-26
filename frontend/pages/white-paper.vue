<template>
    <div class="wp-page">
        <title>White Paper</title>
        <Header />

        <!-- Hero -->
        <section class="wp-hero">
            <span class="wp-hero__orb wp-hero__orb--a"></span>
            <span class="wp-hero__orb wp-hero__orb--b"></span>

            <div class="container">
                <div class="wp-hero__inner">
                    <span class="wp-hero__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 3.5h7l4 4v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-16a1 1 0 0 1 1-1Z" />
                            <path d="M14 3.5v4h4M9 12h6M9 15.5h6M9 8.5h2" />
                        </svg>
                    </span>
                    <p class="wp-hero__eyebrow">Ocean Coin (OCN)</p>
                    <h1>White Paper</h1>
                    <p class="wp-hero__sub">A secure, efficient digital currency for the gaming ecosystem.</p>
                </div>
            </div>
        </section>

        <!-- Content -->
        <section class="wp-body">
            <div class="container">
                <div v-if="loading" class="wp-state">
                    <span class="wp-state__spinner"></span>
                    <p>Loading content&hellip;</p>
                </div>
                <div v-else-if="error" class="wp-state wp-state--error">
                    <p>{{ error }}</p>
                    <button type="button" class="wp-state__btn" @click="load">Try again</button>
                </div>
                <div v-else v-html="content"></div>
            </div>
        </section>

        <Footer />
    </div>
</template>

<script setup>
import Header from "~/layouts/Header.vue";
import Footer from "~/layouts/Footer.vue";
import { usePageContent } from "~/composables/usePageContent";

// Body content is served by GET /api/public/pages/{slug} (posts + post_category).
const { content, loading, error, load } = usePageContent("white-paper");
</script>

<style>
/* ============================================================================
   Dynamic content states — the body is loaded from
   GET /api/public/pages/white-paper (posts + post_category)
   ========================================================================== */
.wp-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 220px;
    padding: 40px 20px;
    border: 1px solid var(--wp-line);
    border-radius: 20px;
    background: var(--wp-surface);
    color: var(--wp-muted);
    text-align: center;
}

.wp-state p {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
}

.wp-state__spinner {
    width: 34px;
    height: 34px;
    border: 3px solid rgba(123, 31, 212, 0.18);
    border-top-color: var(--wp-2);
    border-radius: 50%;
    animation: wp-state-spin 0.8s linear infinite;
}

@keyframes wp-state-spin {
    to {
        transform: rotate(360deg);
    }
}

.wp-state--error {
    border-color: rgba(245, 64, 151, 0.35);
}

.wp-state__btn {
    margin-top: 4px;
    padding: 9px 20px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--wp-pink), var(--wp-1));
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.9);
}

.wp-state__btn:hover {
    filter: brightness(1.06);
}
/* ============================================================================
   White Paper — colorful magenta / violet theme
   ========================================================================== */
.wp-page {
    --wp-1: #c004de;
    --wp-2: #7b1fd4;
    --wp-3: #3f26d9;
    --wp-pink: #f54097;
    --wp-gold: #e0aa48;
    --wp-teal: #14d2c8;
    --wp-ink: #2b1636;
    --wp-muted: #6b5b82;
    --wp-line: rgba(123, 31, 212, 0.14);
    --wp-surface: #ffffff;
    background: linear-gradient(180deg, #faf6ff 0%, #f3eefc 100%);
    color: var(--wp-ink);
}

/* ---------- Hero ---------- */
.wp-hero {
    position: relative;
    overflow: hidden;
    padding: 92px 0 64px;
    background:
        radial-gradient(110% 150% at 90% 0%, rgba(20, 210, 200, 0.42), transparent 55%),
        radial-gradient(110% 150% at 0% 100%, rgba(245, 64, 151, 0.7), transparent 60%),
        linear-gradient(135deg, #c004de 0%, #7b1fd4 48%, #3f26d9 100%);
    color: #ffffff;
    text-align: center;
}

.wp-hero__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    pointer-events: none;
}

.wp-hero__orb--a {
    top: -80px;
    left: 12%;
    width: 260px;
    height: 260px;
    background: rgba(255, 209, 102, 0.5);
}

.wp-hero__orb--b {
    bottom: -120px;
    right: 10%;
    width: 300px;
    height: 300px;
    background: rgba(20, 210, 200, 0.45);
}

.wp-hero__inner {
    position: relative;
    z-index: 1;
    max-width: 720px;
    margin: 0 auto;
}

.wp-hero__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 62px;
    height: 62px;
    margin-bottom: 14px;
    border: 1px solid rgba(255, 255, 255, 0.32);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.18);
    color: #ffd166;
}

.wp-hero__ico svg {
    width: 30px;
    height: 30px;
}

.wp-hero__eyebrow {
    margin: 0 0 6px;
    color: #ffe9b0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.wp-hero h1 {
    margin: 0;
    color: #ffffff;
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 800;
    letter-spacing: -0.01em;
    text-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

.wp-hero__sub {
    margin: 12px auto 0;
    max-width: 540px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 15px;
    line-height: 1.6;
}

/* ---------- Body ---------- */
.wp-body {
    padding: 46px 0 72px;
}

.wp-layout {
    display: grid;
    grid-template-columns: 290px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
}

.wp-card {
    position: relative;
    padding: 24px 26px;
    border: 1px solid var(--wp-line);
    border-radius: 20px;
    background: var(--wp-surface);
    box-shadow: 0 24px 48px -34px rgba(63, 38, 217, 0.55);
}

.wp-article {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* ---------- Table of contents ---------- */
.wp-toc {
    position: sticky;
    top: 90px;
    padding: 20px;
}

.wp-card__title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 14px;
    color: var(--wp-ink);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.wp-bar {
    display: inline-block;
    width: 4px;
    height: 16px;
    border-radius: 4px;
    background: linear-gradient(180deg, var(--wp-pink), var(--wp-2));
}

.wp-toc ol {
    margin: 0;
    padding: 0;
    list-style: none;
    counter-reset: toc;
}

.wp-toc > ol > li {
    margin-bottom: 4px;
    counter-increment: toc;
}

.wp-toc a {
    display: block;
    padding: 6px 10px;
    border-radius: 10px;
    color: var(--wp-muted);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.45;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.wp-toc > ol > li > a::before {
    content: counter(toc) ". ";
    color: var(--wp-1);
    font-weight: 700;
}

.wp-toc a:hover {
    background: linear-gradient(90deg, rgba(245, 64, 151, 0.1), rgba(63, 38, 217, 0.08));
    color: var(--wp-ink);
}

.wp-toc ul {
    margin: 0 0 4px 10px;
    padding: 0 0 0 8px;
    border-left: 2px dashed rgba(192, 4, 222, 0.22);
    list-style: none;
}

.wp-toc ul a {
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 500;
}

/* ---------- Headings ---------- */
.wp-sec-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 30px 0 12px;
}

.wp-card > .wp-sec-head:first-child {
    margin-top: 0;
}

.wp-num {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--wp-pink) 0%, var(--wp-1) 55%, var(--wp-2) 100%);
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.95);
}

.wp-sec-head h2 {
    margin: 0;
    color: var(--wp-ink);
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.wp-article h3 {
    margin: 20px 0 8px;
    padding-left: 12px;
    border-left: 4px solid var(--wp-teal);
    color: var(--wp-2);
    font-size: 15.5px;
    font-weight: 800;
}

.wp-article p {
    margin: 0 0 12px;
    color: var(--wp-muted);
    font-size: 14px;
    line-height: 1.75;
}

.wp-article p:last-child {
    margin-bottom: 0;
}

.wp-article strong {
    color: var(--wp-ink);
    font-weight: 700;
}

/* ---------- Key features ---------- */
.wp-features {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 10px;
}

.wp-feature {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 14px;
    border: 1px solid var(--wp-line);
    border-radius: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.wp-feature:hover {
    transform: translateY(-2px);
    border-color: rgba(192, 4, 222, 0.45);
    box-shadow: 0 16px 28px -22px rgba(192, 4, 222, 0.9);
}

.wp-feature__ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(20, 210, 200, 0.22), rgba(63, 38, 217, 0.18));
    color: var(--wp-3);
}

.wp-feature__ico svg {
    width: 20px;
    height: 20px;
}

.wp-feature h4 {
    margin: 0 0 4px;
    color: var(--wp-ink);
    font-size: 13.5px;
    font-weight: 700;
}

.wp-feature p {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.6;
}

/* ---------- Tokenomics ---------- */
.wp-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin: 10px 0 14px;
    padding: 14px 16px;
    border-radius: 16px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(255, 255, 255, 0.3), transparent 55%),
        linear-gradient(135deg, var(--wp-pink) 0%, var(--wp-1) 50%, var(--wp-3) 100%);
    color: #ffffff;
    box-shadow: 0 18px 32px -20px rgba(192, 4, 222, 0.95);
}

.wp-total span {
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    opacity: 0.9;
}

.wp-total strong {
    color: #ffffff;
    font-size: 18px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.wp-dist {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin: 0 0 6px;
    padding: 0;
    list-style: none;
}

.wp-dist li {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 10px 14px;
    border: 1px solid var(--wp-line);
    border-radius: 12px;
    background: #fbf8ff;
}

.wp-dist__dot {
    flex: 0 0 auto;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.wp-dist__dot--1 { background: var(--wp-pink); }
.wp-dist__dot--2 { background: var(--wp-1); }
.wp-dist__dot--3 { background: var(--wp-2); }
.wp-dist__dot--4 { background: var(--wp-3); }
.wp-dist__dot--5 { background: var(--wp-gold); }

.wp-dist__name {
    flex: 1 1 170px;
    color: var(--wp-ink);
    font-size: 13px;
    font-weight: 600;
}

.wp-dist__pct {
    padding: 2px 10px;
    border-radius: 999px;
    background: rgba(192, 4, 222, 0.1);
    color: var(--wp-1);
    font-size: 12px;
    font-weight: 800;
}

.wp-dist__amt {
    flex: 1 0 100%;
    color: var(--wp-muted);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
}

/* ---------- Roadmap ---------- */
.wp-road {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 12px;
}

.wp-road__item {
    position: relative;
    padding: 16px 18px 16px 22px;
    border: 1px solid var(--wp-line);
    border-radius: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
}

.wp-road__item::before {
    content: "";
    position: absolute;
    left: 0;
    top: 14px;
    bottom: 14px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: linear-gradient(180deg, var(--wp-pink), var(--wp-3));
}

.wp-road__tag {
    display: inline-flex;
    align-items: center;
    margin-bottom: 10px;
    padding: 4px 12px;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--wp-1), var(--wp-3));
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.06em;
}

.wp-road__item ul {
    margin: 0;
    padding: 0;
    list-style: none;
}

.wp-road__item li {
    position: relative;
    padding-left: 18px;
    margin-bottom: 6px;
    color: var(--wp-muted);
    font-size: 13px;
    line-height: 1.6;
}

.wp-road__item li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 8px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--wp-teal);
}

.wp-road__price {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    padding: 5px 12px;
    border: 1px solid rgba(224, 170, 72, 0.45);
    border-radius: 999px;
    background: linear-gradient(180deg, rgba(224, 170, 72, 0.16), rgba(224, 170, 72, 0.06));
    color: #8a5f14;
    font-size: 12px;
    font-weight: 700;
}

.wp-road__price svg {
    width: 15px;
    height: 15px;
    color: #b7822c;
}

/* ---------- Contact ---------- */
.wp-contact {
    border: 1px solid rgba(224, 170, 72, 0.4);
    background: linear-gradient(180deg, rgba(224, 170, 72, 0.1), rgba(224, 170, 72, 0.04));
    box-shadow: none;
}

.wp-contact ul {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin: 12px 0 16px;
    padding: 0;
    list-style: none;
}

.wp-contact li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: var(--wp-muted);
    font-size: 13px;
    line-height: 1.6;
}

.wp-contact__ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(224, 170, 72, 0.2);
    color: #a8721d;
}

.wp-contact__ico svg {
    width: 18px;
    height: 18px;
}

.wp-contact a {
    color: var(--wp-1);
    font-weight: 700;
    text-decoration: none;
}

.wp-contact a:hover {
    text-decoration: underline;
}

.wp-contact__tag {
    margin: 0 !important;
    padding: 12px 14px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(245, 64, 151, 0.12), rgba(63, 38, 217, 0.1));
    color: var(--wp-2) !important;
    font-size: 13px !important;
    font-weight: 700;
    text-align: center;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .wp-layout {
        grid-template-columns: 1fr;
    }

    .wp-toc {
        position: static;
    }
}

@media (max-width: 575.98px) {
    .wp-hero {
        padding: 72px 0 46px;
    }

    .wp-body {
        padding: 28px 0 48px;
    }

    .wp-card {
        padding: 18px 16px;
        border-radius: 16px;
    }

    .wp-features {
        grid-template-columns: 1fr;
    }

    .wp-sec-head h2 {
        font-size: 18px;
    }
}
</style>

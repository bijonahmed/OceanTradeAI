<template>
    <div class="tc-page">
        <title>Terms and conditions</title>
        <Header />

        <!-- Hero -->
        <section class="tc-hero">
            <span class="tc-hero__orb tc-hero__orb--a"></span>
            <span class="tc-hero__orb tc-hero__orb--b"></span>

            <div class="container">
                <div class="tc-hero__inner">
                    <span class="tc-hero__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 3.5h7l4 4v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-16a1 1 0 0 1 1-1Z" />
                            <path d="M14 3.5v4h4M9 12h6M9 15.5h6" />
                        </svg>
                    </span>
                    <p class="tc-hero__eyebrow">Legal</p>
                    <h1>Terms and Conditions</h1>
                    <p class="tc-hero__sub">Please read these terms carefully before using Ocean Trade.</p>
                </div>
            </div>
        </section>

        <!-- Body -->
        <section class="tc-body">
            <div class="container">
                <div v-if="loading" class="tc-state">
                    <span class="tc-state__spinner"></span>
                    <p>Loading content&hellip;</p>
                </div>
                <div v-else-if="error" class="tc-state tc-state--error">
                    <p>{{ error }}</p>
                    <button type="button" class="tc-state__btn" @click="load">Try again</button>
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
const { content, loading, error, load } = usePageContent("terms-conditions");
</script>

<style>
/* ============================================================================
   Dynamic content states — the body is loaded from
   GET /api/public/pages/terms-conditions (posts + post_category)
   ========================================================================== */
.tc-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 220px;
    padding: 40px 20px;
    border: 1px solid var(--tc-line);
    border-radius: 20px;
    background: var(--tc-surface);
    color: var(--tc-muted);
    text-align: center;
}

.tc-state p {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
}

.tc-state__spinner {
    width: 34px;
    height: 34px;
    border: 3px solid rgba(123, 31, 212, 0.18);
    border-top-color: var(--tc-2);
    border-radius: 50%;
    animation: tc-state-spin 0.8s linear infinite;
}

@keyframes tc-state-spin {
    to {
        transform: rotate(360deg);
    }
}

.tc-state--error {
    border-color: rgba(245, 64, 151, 0.35);
}

.tc-state__btn {
    margin-top: 4px;
    padding: 9px 20px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--tc-pink), var(--tc-1));
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.9);
}

.tc-state__btn:hover {
    filter: brightness(1.06);
}
/* ============================================================================
   Terms and Conditions — colorful magenta / violet theme
   ========================================================================== */
.tc-page {
    --tc-1: #c004de;
    --tc-2: #7b1fd4;
    --tc-3: #3f26d9;
    --tc-pink: #f54097;
    --tc-gold: #e0aa48;
    --tc-teal: #14d2c8;
    --tc-ink: #2b1636;
    --tc-muted: #6b5b82;
    --tc-line: rgba(123, 31, 212, 0.14);
    --tc-surface: #ffffff;
    background: linear-gradient(180deg, #faf6ff 0%, #f3eefc 100%);
    color: var(--tc-ink);
}

/* ---------- Hero ---------- */
.tc-hero {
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

.tc-hero__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    pointer-events: none;
}

.tc-hero__orb--a {
    top: -80px;
    left: 12%;
    width: 260px;
    height: 260px;
    background: rgba(255, 209, 102, 0.5);
}

.tc-hero__orb--b {
    bottom: -120px;
    right: 10%;
    width: 300px;
    height: 300px;
    background: rgba(20, 210, 200, 0.45);
}

.tc-hero__inner {
    position: relative;
    z-index: 1;
    max-width: 720px;
    margin: 0 auto;
}

.tc-hero__ico {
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

.tc-hero__ico svg {
    width: 30px;
    height: 30px;
}

.tc-hero__eyebrow {
    margin: 0 0 6px;
    color: #ffe9b0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.tc-hero h1 {
    margin: 0;
    color: #ffffff;
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 800;
    letter-spacing: -0.01em;
    text-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

.tc-hero__sub {
    margin: 12px auto 0;
    max-width: 540px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 15px;
    line-height: 1.6;
}

/* ---------- Body ---------- */
.tc-body {
    padding: 46px 0 72px;
}

.tc-layout {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
}

.tc-card {
    position: relative;
    padding: 24px 26px;
    border: 1px solid var(--tc-line);
    border-radius: 20px;
    background: var(--tc-surface);
    box-shadow: 0 24px 48px -34px rgba(63, 38, 217, 0.55);
}

.tc-article {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* ---------- Table of contents ---------- */
.tc-toc {
    position: sticky;
    top: 90px;
    padding: 20px;
}

.tc-card__title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 14px;
    color: var(--tc-ink);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.tc-bar {
    display: inline-block;
    width: 4px;
    height: 16px;
    border-radius: 4px;
    background: linear-gradient(180deg, var(--tc-pink), var(--tc-2));
}

.tc-toc ol {
    margin: 0;
    padding: 0;
    list-style: none;
    counter-reset: toc;
}

.tc-toc li {
    margin-bottom: 4px;
    counter-increment: toc;
}

.tc-toc a {
    display: block;
    padding: 6px 10px;
    border-radius: 10px;
    color: var(--tc-muted);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.45;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.tc-toc a::before {
    content: counter(toc) ". ";
    color: var(--tc-1);
    font-weight: 700;
}

.tc-toc a:hover {
    background: linear-gradient(90deg, rgba(245, 64, 151, 0.1), rgba(63, 38, 217, 0.08));
    color: var(--tc-ink);
}

/* ---------- Headings ---------- */
.tc-sec-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 30px 0 12px;
}

.tc-card > .tc-sec-head:first-child {
    margin-top: 0;
}

.tc-num {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--tc-pink) 0%, var(--tc-1) 55%, var(--tc-2) 100%);
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.95);
}

.tc-sec-head h2 {
    margin: 0;
    color: var(--tc-ink);
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.tc-article p {
    margin: 0 0 12px;
    color: var(--tc-muted);
    font-size: 14px;
    line-height: 1.75;
}

.tc-article p:last-child {
    margin-bottom: 0;
}

.tc-article strong {
    color: var(--tc-2);
    font-weight: 800;
}

/* ---------- Prohibited list ---------- */
.tc-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin: 4px 0 0;
    padding: 0;
    list-style: none;
}

.tc-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border: 1px solid var(--tc-line);
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
    color: var(--tc-muted);
    font-size: 13px;
    line-height: 1.6;
}

.tc-dot {
    flex: 0 0 auto;
    width: 9px;
    height: 9px;
    margin-top: 6px;
    border-radius: 50%;
}

.tc-dot--pink { background: var(--tc-pink); }
.tc-dot--gold { background: var(--tc-gold); }
.tc-dot--teal { background: var(--tc-teal); }
.tc-dot--violet { background: var(--tc-2); }

/* ---------- Payments ---------- */
.tc-pay {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 4px;
}

.tc-pay__item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    border: 1px solid var(--tc-line);
    border-radius: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.tc-pay__item:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 28px -22px rgba(192, 4, 222, 0.9);
}

.tc-pay__item--teal:hover { border-color: rgba(20, 210, 200, 0.55); }
.tc-pay__item--gold:hover { border-color: rgba(224, 170, 72, 0.6); }
.tc-pay__item--pink:hover { border-color: rgba(245, 64, 151, 0.5); }

.tc-pay__ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    color: #ffffff;
}

.tc-pay__ico svg {
    width: 20px;
    height: 20px;
}

.tc-pay__item--teal .tc-pay__ico {
    background: linear-gradient(135deg, #14d2c8 0%, #3f8ef0 55%, var(--tc-3) 100%);
    box-shadow: 0 12px 22px -14px rgba(63, 38, 217, 0.9);
}

.tc-pay__item--gold .tc-pay__ico {
    background: linear-gradient(135deg, #ffd166 0%, var(--tc-gold) 70%, #c98a26 100%);
    box-shadow: 0 12px 22px -14px rgba(224, 170, 72, 0.95);
}

.tc-pay__item--pink .tc-pay__ico {
    background: linear-gradient(135deg, var(--tc-pink) 0%, var(--tc-1) 60%, var(--tc-2) 100%);
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.9);
}

.tc-pay__item strong {
    display: block;
    margin-bottom: 3px;
    color: var(--tc-ink);
    font-size: 14px;
    font-weight: 800;
}

.tc-pay__item p {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.65;
}

/* ---------- Contact ---------- */
.tc-contact {
    border: 1px solid rgba(224, 170, 72, 0.4);
    background: linear-gradient(180deg, rgba(224, 170, 72, 0.1), rgba(224, 170, 72, 0.04));
    box-shadow: none;
}

.tc-contact__tag {
    margin: 14px 0 0 !important;
    padding: 12px 14px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(245, 64, 151, 0.12), rgba(63, 38, 217, 0.1));
    color: var(--tc-2) !important;
    font-size: 13px !important;
    font-weight: 700;
    text-align: center;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .tc-layout {
        grid-template-columns: 1fr;
    }

    .tc-toc {
        position: static;
    }
}

@media (max-width: 575.98px) {
    .tc-hero {
        padding: 72px 0 46px;
    }

    .tc-body {
        padding: 28px 0 48px;
    }

    .tc-card {
        padding: 18px 16px;
        border-radius: 16px;
    }

    .tc-list {
        grid-template-columns: 1fr;
    }

    .tc-sec-head h2 {
        font-size: 18px;
    }
}
</style>

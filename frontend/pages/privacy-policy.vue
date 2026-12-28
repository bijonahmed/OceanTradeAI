<template>
    <div class="pp-page">
        <title>Privacy & Policy</title>
        <Header />

        <!-- Hero -->
        <section class="pp-hero">
            <span class="pp-hero__orb pp-hero__orb--a"></span>
            <span class="pp-hero__orb pp-hero__orb--b"></span>

            <div class="container">
                <div class="pp-hero__inner">
                    <span class="pp-hero__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3.2 19 6.8v5.7c0 4.2-2.9 7.4-7 8.9-4.1-1.5-7-4.7-7-8.9V6.8L12 3.2Z" />
                            <path d="m9 12 2.2 2.2L15.2 10" />
                        </svg>
                    </span>
                    <p class="pp-hero__eyebrow">Legal</p>
                    <h1>Privacy &amp; Policy</h1>
                    <p class="pp-hero__sub">How Ocean Trade collects, uses, and protects your information.</p>
                    <!-- <span class="pp-hero__date">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3.5" y="5" width="17" height="15" rx="2.6" />
                            <path d="M3.5 9.5h17M8 3.5v3M16 3.5v3" />
                        </svg>
                        Last Updated: {{ lastUpdated }}
                    </span> -->
                </div>
            </div>
        </section>

        <!-- Body -->
        <section class="pp-body">
            <div class="container">
                <div v-if="loading" class="pp-state">
                    <span class="pp-state__spinner"></span>
                    <p>Loading content&hellip;</p>
                </div>
                <div v-else-if="error" class="pp-state pp-state--error">
                    <p>{{ error }}</p>
                    <button type="button" class="pp-state__btn" @click="load">Try again</button>
                </div>
                <div v-else v-html="content"></div>
            </div>
        </section>

        <Footer />
    </div>
</template>

<script setup>
import { computed } from "vue";
import Header from "~/layouts/Header.vue";
import Footer from "~/layouts/Footer.vue";
import { usePageContent } from "~/composables/usePageContent";

// Body content is served by GET /api/public/pages/{slug} (posts + post_category).
const { content, updatedAt, loading, error, load } = usePageContent("privacy-policy");

// Falls back to the date of the original static page until content loads.
const lastUpdated = computed(() => updatedAt.value || "07/07/2024");
</script>

<style>
/* ============================================================================
   Dynamic content states — the body is loaded from
   GET /api/public/pages/privacy-policy (posts + post_category)
   ========================================================================== */
.pp-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 220px;
    padding: 40px 20px;
    border: 1px solid var(--pp-line);
    border-radius: 20px;
    background: var(--pp-surface);
    color: var(--pp-muted);
    text-align: center;
}

.pp-state p {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
}

.pp-state__spinner {
    width: 34px;
    height: 34px;
    border: 3px solid rgba(123, 31, 212, 0.18);
    border-top-color: var(--pp-2);
    border-radius: 50%;
    animation: pp-state-spin 0.8s linear infinite;
}

@keyframes pp-state-spin {
    to {
        transform: rotate(360deg);
    }
}

.pp-state--error {
    border-color: rgba(245, 64, 151, 0.35);
}

.pp-state__btn {
    margin-top: 4px;
    padding: 9px 20px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--pp-pink), var(--pp-1));
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.9);
}

.pp-state__btn:hover {
    filter: brightness(1.06);
}
/* ============================================================================
   Privacy Policy — colorful magenta / violet theme
   ========================================================================== */
.pp-page {
    --pp-1: #c004de;
    --pp-2: #7b1fd4;
    --pp-3: #3f26d9;
    --pp-pink: #f54097;
    --pp-gold: #e0aa48;
    --pp-teal: #14d2c8;
    --pp-ink: #2b1636;
    --pp-muted: #6b5b82;
    --pp-line: rgba(123, 31, 212, 0.14);
    --pp-surface: #ffffff;
    background: linear-gradient(180deg, #faf6ff 0%, #f3eefc 100%);
    color: var(--pp-ink);
}

/* ---------- Hero ---------- */
.pp-hero {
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

.pp-hero__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    pointer-events: none;
}

.pp-hero__orb--a {
    top: -80px;
    left: 12%;
    width: 260px;
    height: 260px;
    background: rgba(255, 209, 102, 0.5);
}

.pp-hero__orb--b {
    bottom: -120px;
    right: 10%;
    width: 300px;
    height: 300px;
    background: rgba(20, 210, 200, 0.45);
}

.pp-hero__inner {
    position: relative;
    z-index: 1;
    max-width: 720px;
    margin: 0 auto;
}

.pp-hero__ico {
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

.pp-hero__ico svg {
    width: 30px;
    height: 30px;
}

.pp-hero__eyebrow {
    margin: 0 0 6px;
    color: #ffe9b0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.pp-hero h1 {
    margin: 0;
    color: #ffffff;
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 800;
    letter-spacing: -0.01em;
    text-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

.pp-hero__sub {
    margin: 12px auto 0;
    max-width: 540px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 15px;
    line-height: 1.6;
}

.pp-hero__date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 18px;
    padding: 8px 16px;
    border: 1px solid rgba(255, 233, 176, 0.45);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    color: #ffe9b0;
    font-size: 12.5px;
    font-weight: 700;
}

.pp-hero__date svg {
    width: 16px;
    height: 16px;
}

/* ---------- Body ---------- */
.pp-body {
    padding: 46px 0 72px;
}

.pp-layout {
    display: grid;
    grid-template-columns: 290px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
}

.pp-card {
    position: relative;
    padding: 24px 26px;
    border: 1px solid var(--pp-line);
    border-radius: 20px;
    background: var(--pp-surface);
    box-shadow: 0 24px 48px -34px rgba(63, 38, 217, 0.55);
}

.pp-article {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* ---------- Table of contents ---------- */
.pp-toc {
    position: sticky;
    top: 90px;
    padding: 20px;
}

.pp-card__title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 14px;
    color: var(--pp-ink);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.pp-bar {
    display: inline-block;
    width: 4px;
    height: 16px;
    border-radius: 4px;
    background: linear-gradient(180deg, var(--pp-pink), var(--pp-2));
}

.pp-toc ol {
    margin: 0;
    padding: 0;
    list-style: none;
    counter-reset: toc;
}

.pp-toc li {
    margin-bottom: 4px;
    counter-increment: toc;
}

.pp-toc a {
    display: block;
    padding: 6px 10px;
    border-radius: 10px;
    color: var(--pp-muted);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.45;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.pp-toc a::before {
    content: counter(toc) ". ";
    color: var(--pp-1);
    font-weight: 700;
}

.pp-toc a:hover {
    background: linear-gradient(90deg, rgba(245, 64, 151, 0.1), rgba(63, 38, 217, 0.08));
    color: var(--pp-ink);
}

/* ---------- Headings ---------- */
.pp-intro__title {
    margin: 0 0 10px;
    color: var(--pp-ink);
    font-size: 22px;
    font-weight: 800;
    line-height: 1.3;
}

.pp-sec-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 30px 0 12px;
}

.pp-num {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--pp-pink) 0%, var(--pp-1) 55%, var(--pp-2) 100%);
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.95);
}

.pp-sec-head h2 {
    margin: 0;
    color: var(--pp-ink);
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.pp-article p {
    margin: 0 0 12px;
    color: var(--pp-muted);
    font-size: 14px;
    line-height: 1.75;
}

.pp-article > .pp-card > p:last-child {
    margin-bottom: 0;
}

.pp-article strong {
    color: var(--pp-ink);
    font-weight: 700;
}

/* ---------- Sub-cards (bold labels in the original text) ---------- */
.pp-subs {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 6px;
}

.pp-sub {
    padding: 14px 16px;
    border: 1px solid var(--pp-line);
    border-top-width: 4px;
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.pp-sub:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 28px -22px rgba(192, 4, 222, 0.8);
}

.pp-sub--pink { border-top-color: var(--pp-pink); }
.pp-sub--gold { border-top-color: var(--pp-gold); }
.pp-sub--teal { border-top-color: var(--pp-teal); }
.pp-sub--violet { border-top-color: var(--pp-2); }
.pp-sub--blue { border-top-color: var(--pp-3); }

.pp-sub h3 {
    margin: 0 0 6px;
    color: var(--pp-2);
    font-size: 14px;
    font-weight: 800;
}

.pp-list {
    margin: 0;
    padding: 0;
    list-style: none;
}

.pp-list li {
    position: relative;
    padding-left: 16px;
    margin-bottom: 6px;
    color: var(--pp-muted);
    font-size: 13px;
    line-height: 1.65;
}

.pp-list li:last-child {
    margin-bottom: 0;
}

.pp-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 8px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--pp-teal);
}

/* ---------- Check list (Section 2) ---------- */
.pp-check {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin: 4px 0 0;
    padding: 0;
    list-style: none;
}

.pp-check li {
    position: relative;
    padding: 12px 14px 12px 34px;
    border: 1px solid var(--pp-line);
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
    color: var(--pp-muted);
    font-size: 13px;
    line-height: 1.6;
}

.pp-check li::before {
    content: "✓";
    position: absolute;
    left: 12px;
    top: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--pp-teal), var(--pp-3));
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    line-height: 1;
}

/* ---------- Contact card ---------- */
.pp-contact {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 4px;
    padding: 14px 16px;
    border: 1px solid rgba(224, 170, 72, 0.45);
    border-radius: 16px;
    background: linear-gradient(180deg, rgba(224, 170, 72, 0.16), rgba(224, 170, 72, 0.06));
    color: var(--pp-ink);
    font-size: 14px;
    line-height: 1.6;
}

.pp-contact__ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ffd166 0%, var(--pp-gold) 70%, #c98a26 100%);
    color: #ffffff;
    box-shadow: 0 12px 22px -14px rgba(224, 170, 72, 0.95);
}

.pp-contact__ico svg {
    width: 20px;
    height: 20px;
}

.pp-contact a {
    color: var(--pp-1);
    font-weight: 800;
    text-decoration: none;
}

.pp-contact a:hover {
    text-decoration: underline;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .pp-layout {
        grid-template-columns: 1fr;
    }

    .pp-toc {
        position: static;
    }
}

@media (max-width: 767.98px) {
    .pp-subs,
    .pp-check {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 575.98px) {
    .pp-hero {
        padding: 72px 0 46px;
    }

    .pp-body {
        padding: 28px 0 48px;
    }

    .pp-card {
        padding: 18px 16px;
        border-radius: 16px;
    }

    .pp-sec-head h2 {
        font-size: 18px;
    }

    .pp-intro__title {
        font-size: 19px;
    }

    .pp-contact {
        align-items: flex-start;
        font-size: 13px;
    }
}
</style>

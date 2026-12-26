<template>
    <div class="ab-page">
        <title>About Us</title>
        <Header />

        <!-- Hero -->
        <section class="ab-hero">
            <span class="ab-hero__orb ab-hero__orb--a"></span>
            <span class="ab-hero__orb ab-hero__orb--b"></span>

            <div class="container">
                <div class="ab-hero__inner">
                    <span class="ab-hero__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.6" />
                            <path d="M3.6 12h16.8M12 3.4c2.2 2.4 3.4 5.3 3.4 8.6s-1.2 6.2-3.4 8.6c-2.2-2.4-3.4-5.3-3.4-8.6S9.8 5.8 12 3.4Z" />
                        </svg>
                    </span>
                    <p class="ab-hero__eyebrow">About Ocean Trade</p>
                    <h1>Ocean Trade</h1>
                    <p class="ab-hero__sub">Navigating global markets with precision.</p>
                </div>
            </div>
        </section>

        <!-- Body -->
        <section class="ab-body">
            <div class="container">
                <div v-if="loading" class="ab-state">
                    <span class="ab-state__spinner"></span>
                    <p>Loading content&hellip;</p>
                </div>
                <div v-else-if="error" class="ab-state ab-state--error">
                    <p>{{ error }}</p>
                    <button type="button" class="ab-state__btn" @click="load">Try again</button>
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
const { content, loading, error, load } = usePageContent("about-us");
</script>

<style>
/* ============================================================================
   Dynamic content states — the body is loaded from
   GET /api/public/pages/about-us (posts + post_category)
   ========================================================================== */
.ab-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 220px;
    padding: 40px 20px;
    border: 1px solid var(--ab-line);
    border-radius: 20px;
    background: var(--ab-surface);
    color: var(--ab-muted);
    text-align: center;
}

.ab-state p {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
}

.ab-state__spinner {
    width: 34px;
    height: 34px;
    border: 3px solid rgba(123, 31, 212, 0.18);
    border-top-color: var(--ab-2);
    border-radius: 50%;
    animation: ab-state-spin 0.8s linear infinite;
}

@keyframes ab-state-spin {
    to {
        transform: rotate(360deg);
    }
}

.ab-state--error {
    border-color: rgba(245, 64, 151, 0.35);
}

.ab-state__btn {
    margin-top: 4px;
    padding: 9px 20px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--ab-pink), var(--ab-1));
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.9);
}

.ab-state__btn:hover {
    filter: brightness(1.06);
}
/* ============================================================================
   About Us — colorful magenta / violet theme
   ========================================================================== */
.ab-page {
    --ab-1: #c004de;
    --ab-2: #7b1fd4;
    --ab-3: #3f26d9;
    --ab-pink: #f54097;
    --ab-gold: #e0aa48;
    --ab-teal: #14d2c8;
    --ab-ink: #2b1636;
    --ab-muted: #6b5b82;
    --ab-line: rgba(123, 31, 212, 0.14);
    --ab-surface: #ffffff;
    background: linear-gradient(180deg, #faf6ff 0%, #f3eefc 100%);
    color: var(--ab-ink);
}

/* ---------- Hero ---------- */
.ab-hero {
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

.ab-hero__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    pointer-events: none;
}

.ab-hero__orb--a {
    top: -80px;
    left: 12%;
    width: 260px;
    height: 260px;
    background: rgba(255, 209, 102, 0.5);
}

.ab-hero__orb--b {
    bottom: -120px;
    right: 10%;
    width: 300px;
    height: 300px;
    background: rgba(20, 210, 200, 0.45);
}

.ab-hero__inner {
    position: relative;
    z-index: 1;
    max-width: 720px;
    margin: 0 auto;
}

.ab-hero__ico {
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

.ab-hero__ico svg {
    width: 30px;
    height: 30px;
}

.ab-hero__eyebrow {
    margin: 0 0 6px;
    color: #ffe9b0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.ab-hero h1 {
    margin: 0;
    color: #ffffff;
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 800;
    letter-spacing: -0.01em;
    text-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

.ab-hero__sub {
    margin: 12px auto 0;
    max-width: 540px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 15px;
    line-height: 1.6;
}

/* ---------- Body ---------- */
.ab-body {
    padding: 46px 0 72px;
}

.ab-card {
    position: relative;
    padding: 24px 26px;
    border: 1px solid var(--ab-line);
    border-radius: 20px;
    background: var(--ab-surface);
    box-shadow: 0 24px 48px -34px rgba(63, 38, 217, 0.55);
}

.ab-intro h2 {
    margin: 0 0 10px;
    color: var(--ab-ink);
    font-size: 22px;
    font-weight: 800;
    line-height: 1.3;
}

.ab-intro p {
    margin: 0;
    color: var(--ab-muted);
    font-size: 14px;
    line-height: 1.78;
}

.ab-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 34px 0 16px;
    color: var(--ab-ink);
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.ab-bar {
    display: inline-block;
    width: 4px;
    height: 22px;
    border-radius: 4px;
    background: linear-gradient(180deg, var(--ab-pink), var(--ab-2));
}

/* ---------- Offerings ---------- */
.ab-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.ab-offer {
    overflow: hidden;
}

.ab-offer::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 4px;
}

.ab-offer--crypto::before {
    background: linear-gradient(90deg, var(--ab-gold), var(--ab-pink), var(--ab-1));
}

.ab-offer--trad::before {
    background: linear-gradient(90deg, var(--ab-teal), var(--ab-3), var(--ab-2));
}

.ab-offer__head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.ab-offer__ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 14px;
    color: #ffffff;
    box-shadow: 0 14px 24px -16px rgba(192, 4, 222, 0.9);
}

.ab-offer--crypto .ab-offer__ico {
    background: linear-gradient(135deg, var(--ab-pink) 0%, var(--ab-1) 55%, var(--ab-2) 100%);
}

.ab-offer--trad .ab-offer__ico {
    background: linear-gradient(135deg, var(--ab-teal) 0%, #3f8ef0 50%, var(--ab-3) 100%);
}

.ab-offer__ico svg {
    width: 24px;
    height: 24px;
}

.ab-offer__head h3 {
    margin: 0;
    color: var(--ab-ink);
    font-size: 18px;
    font-weight: 800;
}

.ab-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.ab-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border: 1px solid var(--ab-line);
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #faf6ff 100%);
}

.ab-list__dot {
    flex: 0 0 auto;
    width: 9px;
    height: 9px;
    margin-top: 5px;
    border-radius: 50%;
}

.ab-list__dot--gold { background: var(--ab-gold); }
.ab-list__dot--teal { background: var(--ab-teal); }
.ab-list__dot--pink { background: var(--ab-pink); }
.ab-list__dot--violet { background: var(--ab-2); }

.ab-list strong {
    display: block;
    margin-bottom: 3px;
    color: var(--ab-2);
    font-size: 13.5px;
    font-weight: 800;
}

.ab-list p {
    margin: 0;
    color: var(--ab-muted);
    font-size: 13px;
    line-height: 1.65;
}

/* ---------- Why choose ---------- */
.ab-why {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.ab-why__item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 20px;
    border: 1px solid var(--ab-line);
    border-radius: 18px;
    background: var(--ab-surface);
    box-shadow: 0 20px 40px -34px rgba(63, 38, 217, 0.55);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.ab-why__item:hover {
    transform: translateY(-3px);
    border-color: rgba(192, 4, 222, 0.45);
    box-shadow: 0 24px 40px -28px rgba(192, 4, 222, 0.7);
}

.ab-why__ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 14px;
    color: #ffffff;
}

.ab-why__ico svg {
    width: 24px;
    height: 24px;
}

.ab-why__ico--a {
    background: linear-gradient(135deg, #f54097 0%, #c004de 60%, #7b1fd4 100%);
    box-shadow: 0 14px 24px -16px rgba(192, 4, 222, 0.9);
}

.ab-why__ico--b {
    background: linear-gradient(135deg, #ffd166 0%, #e0aa48 70%, #c98a26 100%);
    box-shadow: 0 14px 24px -16px rgba(224, 170, 72, 0.95);
}

.ab-why__ico--c {
    background: linear-gradient(135deg, #14d2c8 0%, #3f8ef0 55%, #3f26d9 100%);
    box-shadow: 0 14px 24px -16px rgba(63, 38, 217, 0.9);
}

.ab-why__ico--d {
    background: linear-gradient(135deg, #b58bff 0%, #7b1fd4 60%, #3f26d9 100%);
    box-shadow: 0 14px 24px -16px rgba(123, 31, 212, 0.9);
}

.ab-why__item h4 {
    margin: 2px 0 6px;
    color: var(--ab-ink);
    font-size: 15px;
    font-weight: 800;
}

.ab-why__item p {
    margin: 0;
    color: var(--ab-muted);
    font-size: 13px;
    line-height: 1.65;
}

/* ---------- CTA ---------- */
.ab-cta {
    position: relative;
    overflow: hidden;
    margin-top: 28px;
    padding: 30px 28px;
    border-radius: 22px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(20, 210, 200, 0.42), transparent 55%),
        radial-gradient(110% 150% at 0% 100%, rgba(245, 64, 151, 0.65), transparent 60%),
        linear-gradient(135deg, #c004de 0%, #7b1fd4 48%, #3f26d9 100%);
    color: #ffffff;
    text-align: center;
    box-shadow: 0 26px 50px -30px rgba(192, 4, 222, 0.9);
}

.ab-cta__orb {
    position: absolute;
    top: -70px;
    right: 12%;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 209, 102, 0.45);
    filter: blur(40px);
    pointer-events: none;
}

.ab-cta h2 {
    position: relative;
    z-index: 1;
    margin: 0 0 10px;
    color: #ffffff;
    font-size: 24px;
    font-weight: 800;
}

.ab-cta p {
    position: relative;
    z-index: 1;
    margin: 0 auto;
    max-width: 720px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 14px;
    line-height: 1.72;
}

.ab-cta__tag {
    display: inline-block;
    margin-top: 16px !important;
    padding: 10px 18px;
    border: 1px solid rgba(255, 233, 176, 0.45);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    color: #ffe9b0 !important;
    font-size: 13px !important;
    font-weight: 700;
    letter-spacing: 0.02em;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .ab-grid,
    .ab-why {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 575.98px) {
    .ab-hero {
        padding: 72px 0 46px;
    }

    .ab-body {
        padding: 28px 0 48px;
    }

    .ab-card {
        padding: 18px 16px;
        border-radius: 16px;
    }

    .ab-title {
        margin: 26px 0 12px;
        font-size: 18px;
    }

    .ab-cta {
        padding: 24px 18px;
        border-radius: 18px;
    }

    .ab-cta h2 {
        font-size: 20px;
    }

    .ab-why__item {
        padding: 16px;
    }
}
</style>

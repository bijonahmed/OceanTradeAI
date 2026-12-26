<template>
    <div class="fq-page">
        <title>FAQ</title>
        <Header />

        <!-- Hero -->
        <section class="fq-hero">
            <span class="fq-hero__orb fq-hero__orb--a"></span>
            <span class="fq-hero__orb fq-hero__orb--b"></span>

            <div class="container">
                <div class="fq-hero__inner">
                    <span class="fq-hero__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.6" />
                            <path d="M9.6 9.4a2.5 2.5 0 1 1 3.4 2.3c-.7.3-1 .9-1 1.6v.4" />
                            <circle cx="12" cy="16.6" r="0.6" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    <p class="fq-hero__eyebrow">Support Center</p>
                    <h1>FAQ</h1>
                    <p class="fq-hero__sub">Find answers to the most common questions about Ocean Trade.</p>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="fq-body">
            <div class="container">
                <div class="fq-layout">
                    <!-- Left: questions -->
                    <div class="fq-content">
                        <div class="fq-intro">
                            <h2>Frequently Asked Questions</h2>
                            <p>Browse the questions below to learn more about using Ocean Trade.</p>
                        </div>

                        <div class="fq-list">
                            <div v-for="(item, index) in faqItems" :key="index" class="fq-item"
                                :class="{ 'is-open': openIndex === index }">
                                <h6 class="fq-q" :class="{ active: openIndex === index }" role="button" tabindex="0"
                                    :aria-expanded="openIndex === index" @click="toggleFaq(index)"
                                    @keydown.enter.prevent="toggleFaq(index)"
                                    @keydown.space.prevent="toggleFaq(index)">
                                    <span class="fq-q__num">{{ index + 1 }}</span>
                                    <span class="fq-q__text">{{ item.question }}</span>
                                    <span class="fq-q__plus" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2" stroke-linecap="round">
                                            <path d="M12 6v12M6 12h12" />
                                        </svg>
                                    </span>
                                </h6>
                                <p class="fq-a" v-show="openIndex === index">{{ item.answer }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: image -->
                    <div class="fq-media">
                        <span class="fq-media__orb fq-media__orb--a"></span>
                        <span class="fq-media__orb fq-media__orb--b"></span>
                        <img src="/assets/images/layout/imgfaq.png" :alt="'FAQ illustration'">
                    </div>
                </div>
            </div>
        </section>

        <Footer />
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import Header from "~/layouts/Header.vue";
import Footer from "~/layouts/Footer.vue";
import { usePageContent } from "~/composables/usePageContent";

// FAQ entries live in `posts` under the "FAQ" category (one post per
// question/answer) and are served by GET /api/public/pages/faq.
const { posts } = usePageContent("faq");

// Fallback shown while the request is in flight and whenever the API is
// unreachable, so the page is never empty.
const DEFAULT_FAQ = [
    { question: 'How do I create an account?', answer: 'Please visit the relevant page in your dashboard or contact our support team for help.' },
    { question: 'How do I deposit funds?', answer: 'Please visit the relevant page in your dashboard or contact our support team for help.' },
    { question: 'How do I start trading?', answer: 'Please visit the relevant page in your dashboard or contact our support team for help.' },
    { question: 'How do I withdraw my funds?', answer: 'Please visit the relevant page in your dashboard or contact our support team for help.' },
];

const faqItems = computed(() => {
    if (!posts.value.length) return DEFAULT_FAQ;

    return posts.value
        .map((post) => ({
            question: post.question || post.name || '',
            answer: post.answer || '',
        }))
        .filter((item) => item.question);
});

// Index of the open item. Use null to close all items.
const openIndex = ref(1);

const toggleFaq = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};
</script>

<style scoped>
/* ============================================================================
   FAQ — colorful magenta / violet theme
   ========================================================================== */
.fq-page {
    --fq-1: #c004de;
    --fq-2: #7b1fd4;
    --fq-3: #3f26d9;
    --fq-pink: #f54097;
    --fq-gold: #e0aa48;
    --fq-teal: #14d2c8;
    --fq-ink: #2b1636;
    --fq-muted: #6b5b82;
    --fq-line: rgba(123, 31, 212, 0.14);
    --fq-surface: #ffffff;
    background: linear-gradient(180deg, #faf6ff 0%, #f3eefc 100%);
    color: var(--fq-ink);
}

/* ---------- Hero ---------- */
.fq-hero {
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

.fq-hero__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    pointer-events: none;
}

.fq-hero__orb--a {
    top: -80px;
    left: 12%;
    width: 260px;
    height: 260px;
    background: rgba(255, 209, 102, 0.5);
}

.fq-hero__orb--b {
    bottom: -120px;
    right: 10%;
    width: 300px;
    height: 300px;
    background: rgba(20, 210, 200, 0.45);
}

.fq-hero__inner {
    position: relative;
    z-index: 1;
    max-width: 720px;
    margin: 0 auto;
}

.fq-hero__ico {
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

.fq-hero__ico svg {
    width: 30px;
    height: 30px;
}

.fq-hero__eyebrow {
    margin: 0 0 6px;
    color: #ffe9b0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.fq-hero h1 {
    margin: 0;
    color: #ffffff;
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 800;
    letter-spacing: -0.01em;
    text-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

.fq-hero__sub {
    margin: 12px auto 0;
    max-width: 540px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 15px;
    line-height: 1.6;
}

/* ---------- Body ---------- */
.fq-body {
    padding: 46px 0 72px;
}

.fq-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    gap: 26px;
    align-items: start;
}

/* ---------- Left: questions ---------- */
.fq-intro {
    margin-bottom: 16px;
}

.fq-intro h2 {
    margin: 0 0 8px;
    color: var(--fq-ink);
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.fq-intro p {
    margin: 0;
    color: var(--fq-muted);
    font-size: 14px;
    line-height: 1.7;
}

.fq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.fq-item {
    overflow: hidden;
    border: 1px solid var(--fq-line);
    border-radius: 16px;
    background: var(--fq-surface);
    box-shadow: 0 20px 40px -34px rgba(63, 38, 217, 0.55);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.fq-item.is-open {
    border-color: rgba(192, 4, 222, 0.45);
    box-shadow: 0 24px 40px -28px rgba(192, 4, 222, 0.65);
}

.fq-q {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    padding: 15px 16px;
    color: var(--fq-ink);
    font-size: 14.5px;
    font-weight: 700;
    line-height: 1.45;
    cursor: pointer;
    user-select: none;
}

.fq-q:focus-visible {
    outline: 2px solid var(--fq-1);
    outline-offset: -2px;
    border-radius: 14px;
}

.fq-q__num {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 10px;
    background: linear-gradient(135deg, rgba(245, 64, 151, 0.16), rgba(63, 38, 217, 0.14));
    color: var(--fq-2);
    font-size: 12.5px;
    font-weight: 800;
    transition: background 0.2s ease, color 0.2s ease;
}

.fq-item.is-open .fq-q__num {
    background: linear-gradient(135deg, var(--fq-pink) 0%, var(--fq-1) 55%, var(--fq-2) 100%);
    color: #ffffff;
    box-shadow: 0 10px 18px -12px rgba(192, 4, 222, 0.95);
}

.fq-q__text {
    flex: 1 1 auto;
    min-width: 0;
}

.fq-q__plus {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border: 1px solid var(--fq-line);
    border-radius: 50%;
    background: #fbf8ff;
    color: var(--fq-2);
    transition: transform 0.25s ease, background 0.2s ease, color 0.2s ease;
}

.fq-q__plus svg {
    width: 15px;
    height: 15px;
}

.fq-item.is-open .fq-q__plus {
    transform: rotate(45deg);
    border-color: transparent;
    background: linear-gradient(135deg, var(--fq-teal) 0%, var(--fq-3) 100%);
    color: #ffffff;
}

.fq-a {
    margin: 0;
    padding: 0 16px 15px 58px;
    color: var(--fq-muted);
    font-size: 13.5px;
    line-height: 1.7;
    animation: fqFade 0.25s ease-out;
}

@keyframes fqFade {
    from {
        opacity: 0;
        transform: translateY(-4px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ---------- Right: image ---------- */
.fq-media {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100%;
    padding: 30px 24px;
    border: 1px solid var(--fq-line);
    border-radius: 22px;
    background:
        radial-gradient(120% 140% at 100% 0%, rgba(20, 210, 200, 0.28), transparent 55%),
        radial-gradient(110% 140% at 0% 100%, rgba(245, 64, 151, 0.32), transparent 58%),
        linear-gradient(160deg, #ffffff 0%, #f6efff 100%);
    box-shadow: 0 26px 50px -34px rgba(192, 4, 222, 0.7);
}

.fq-media__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    pointer-events: none;
}

.fq-media__orb--a {
    top: -60px;
    right: -40px;
    width: 180px;
    height: 180px;
    background: rgba(255, 209, 102, 0.5);
}

.fq-media__orb--b {
    bottom: -70px;
    left: -40px;
    width: 200px;
    height: 200px;
    background: rgba(20, 210, 200, 0.42);
}

.fq-media img {
    position: relative;
    z-index: 1;
    display: block;
    max-width: 100%;
    height: auto;
    border-radius: 14px;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .fq-layout {
        grid-template-columns: 1fr;
    }

    .fq-media {
        min-height: 0;
    }
}

@media (max-width: 575.98px) {
    .fq-hero {
        padding: 72px 0 46px;
    }

    .fq-body {
        padding: 28px 0 48px;
    }

    .fq-intro h2 {
        font-size: 20px;
    }

    .fq-q {
        padding: 13px 14px;
        font-size: 13.5px;
    }

    .fq-a {
        padding: 0 14px 13px 14px;
    }

    .fq-media {
        padding: 20px 16px;
        border-radius: 18px;
    }
}
</style>

<template>
    <div class="dashboard show trade-market-page">
        <title>Trade</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />

                <div class="loading-indicator" v-if="loading" style="text-align: center">
                    <Loader />
                </div>

                <div class="dashboard__main">

                    <!-- ============================ hero  -->
                    <div class="market_hero">
                        <div class="market_hero__bg" aria-hidden="true">
                            <span class="market_hero__orb market_hero__orb--1"></span>
                            <span class="market_hero__orb market_hero__orb--2"></span>
                            <svg class="market_hero__grid" viewBox="0 0 1200 220" preserveAspectRatio="none"
                                aria-hidden="true">
                                <defs>
                                    <pattern id="mktGrid" width="60" height="60" patternUnits="userSpaceOnUse">
                                        <path d="M60 0H0V60" fill="none" stroke="rgba(255,255,255,0.10)" stroke-width="1" />
                                    </pattern>
                                </defs>
                                <rect width="1200" height="220" fill="url(#mktGrid)" />
                            </svg>
                        </div>

                        <div class="market_hero__content">

                            
                            <div class="market_hero__top">
                                <a href="#" class="market_back" onclick="history.back(); return false;"
                                    aria-label="Go back">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 5 12 12 19" />
                                    </svg>
                                </a>

                                <span class="market_hero__eyebrow">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="1 18 8.5 10.5 13.5 15.5 23 6" />
                                        <polyline points="17 6 23 6 23 12" />
                                    </svg>
                                    Markets
                                </span>
                            </div>


                            <h1>{{ categoryName || 'Crypto' }} <span class="market_hero__accent">Trade</span></h1>
                            <p>Pick a pair below and open a position with your preferred duration.</p>
                        </div>

                        <!-- <span class="market_hero__count" v-if="responeData.length">
                            {{ responeData.length }} {{ responeData.length === 1 ? 'pair' : 'pairs' }}
                        </span> -->
                    </div>

                    <!-- ============================ market list  -->
                    <div class="market_section">
                        <div class="market_card__head">
                            <div class="market_card__title">
                                <span class="affi_icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </span>
                                <div>
                                    <h4>Available Pairs</h4>
                                    <p>Select a pair to start trading</p>
                                </div>
                            </div>
                            <span class="affi_count" v-if="responeData.length">{{ responeData.length }}</span>
                        </div>

                        <div class="table-responsive" v-if="responeData.length">
                            <table class="table table-hover table-striped table_crypto market_table">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col" class="market_spark_col">Chart</th>
                                        <th scope="col" class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in responeData" :key="item.id">
                                        <td>
                                            <div class="market_pair">
                                                <span class="market_pair__logo">
                                                    <img :src="item.thumnail_img" alt="" class="img-fluid">
                                                </span>
                                                <span class="market_pair__name">
                                                    {{ item.name }}
                                                    <small>USDT</small>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="market_spark" :class="item.sparkUp ? 'is-up' : 'is-down'"
                                                :title="`${categoryName || 'Crypto'} ${item.name}: ${item.sparkLow} - ${item.sparkHigh}`">
                                                <svg viewBox="0 0 120 36" preserveAspectRatio="none" aria-hidden="true">
                                                    <polyline :points="item.sparkPoints" fill="none" stroke="currentColor"
                                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                        vector-effect="non-scaling-stroke" />
                                                </svg>
                                                <span class="market_spark__value">{{ item.sparkLast }}</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <nuxt-link :to="`/dashboard/trade/start/${item.slug}`"
                                                class="trade_go">
                                                Trade
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <line x1="5" y1="12" x2="19" y2="12" />
                                                    <polyline points="12 5 19 12 12 19" />
                                                </svg>
                                            </nuxt-link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else-if="!loading" class="market_empty">
                            <span class="market_empty__icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="1 18 8.5 10.5 13.5 15.5 23 6" />
                                    <polyline points="17 6 23 6 23 12" />
                                </svg>
                            </span>
                            <p>No pairs found</p>
                            <span>Trading pairs for this category will appear here.</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script setup>

import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from "sweetalert2";
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

const router = useRouter();
definePageMeta({
    middleware: 'is-logged-out',
})

const loading = ref(false);
const categorybannerImages = ref('');
const categoryName = ref('');
const responeData = ref([]);
const errors = ref({});

/* ---------------- per-row mini chart (values between 94 and 130) ---------------- */
const SPARK_MIN = 94;
const SPARK_MAX = 130;
const SPARK_POINTS = 24;

const buildSparkValues = () => {
    const values = [];
    let value = SPARK_MIN + Math.random() * (SPARK_MAX - SPARK_MIN);

    for (let i = 0; i < SPARK_POINTS; i++) {
        value += (Math.random() - 0.5) * 8;
        if (value < SPARK_MIN) value = SPARK_MIN + Math.random() * 6;
        if (value > SPARK_MAX) value = SPARK_MAX - Math.random() * 6;
        values.push(value);
    }

    return values;
};

const buildSparkPoints = (values, width = 120, height = 36, pad = 2) => {
    const min = Math.min(...values);
    const max = Math.max(...values);
    const span = max - min || 1;

    return values.map((value, i) => {
        const x = pad + (i * (width - pad * 2)) / (values.length - 1);
        const y = height - pad - ((value - min) / span) * (height - pad * 2);
        return `${x.toFixed(1)},${y.toFixed(1)}`;
    }).join(' ');
};

const withSparkline = (rows) => (rows || []).map((item) => {
    const values = buildSparkValues();
    const last = values[values.length - 1];

    return {
        ...item,
        sparkPoints: buildSparkPoints(values),
        sparkLow: Math.min(...values).toFixed(2),
        sparkHigh: Math.max(...values).toFixed(2),
        sparkLast: last.toFixed(2),
        sparkUp: last >= values[0],
    };
});

const getParmaSlug = async () => {

    const urlString = window.location.href;
    const slug = urlString.substring(urlString.lastIndexOf('/') + 1);

    try {
        loading.value = true;
        const response = await axios.get('/trading/getsubCategorySlugrow', {
            params: {
                slug: slug,
            }
        });
        categorybannerImages.value = response.data.categorybannerImages;
        categoryName.value = response.data.categoryName;
        responeData.value = withSparkline(response.data.data);
    } catch (error) {
        console.error('An error occurred:', error);
    } finally {
        loading.value = false;
    }

}

onMounted(() => {
    getParmaSlug();
});
</script>

<style scoped>
/* ==========================================================================
   Trade market list — OceanTradeAI theme
   Brand magenta (#c004de) → indigo (#3f26d9), full-bleed light surfaces
   ========================================================================== */

/* --------------------------------------------------------- full-width shell */

/* full page height: the content column always fills the viewport */
.dashboard.trade-market-page {
    min-height: 100vh;
}

.dashboard.trade-market-page .dashboard_main_content {
    min-height: 100vh;
}

.dashboard.trade-market-page .dashboard__content {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    padding: 66px 10px 40px;
    max-width: 100%;
    overflow: visible;
}

.dashboard.trade-market-page .dashboard__main {
    width: 100%;
    max-width: none;
    margin-top: 0;
    margin-bottom: 0;
    flex: 1 0 auto;
    display: flex;
    flex-direction: column;
}

.dashboard.trade-market-page .market_hero,
.dashboard.trade-market-page .market_section {
    flex: 0 0 auto;
}

@media (max-width: 1200px) {
    .dashboard.trade-market-page .dashboard__content {
        padding: 64px 10px 24px;
    }
}

@media (max-width: 575.98px) {
    .dashboard.trade-market-page .dashboard__content {
        padding: 62px 10px 20px;
    }
}

/* --------------------------------------------------------- hero */

.market_hero {
    position: relative;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    overflow: hidden;
    margin: 0 0 14px;
    padding: 26px 28px;
    isolation: isolate;
    background:
        radial-gradient(120% 140% at 8% -20%, rgba(255, 255, 255, 0.24), transparent 55%),
        radial-gradient(90% 130% at 92% 130%, rgba(255, 77, 158, 0.55), transparent 62%),
        linear-gradient(115deg, #c004de 0%, #7b1fd4 42%, #3f26d9 100%);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 20px;
    box-shadow:
        0 34px 64px -38px rgba(192, 4, 222, 0.9),
        0 18px 50px -30px rgba(63, 38, 217, 0.7),
        inset 0 1px 0 rgba(255, 255, 255, 0.38);
    color: #ffffff;
    animation: mktFadeUp 0.5s ease both;
}

/* moving glossy sheen */
.market_hero::after {
    content: "";
    position: absolute;
    top: -20%;
    bottom: -20%;
    left: -45%;
    width: 38%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.30), transparent);
    transform: skewX(-18deg);
    pointer-events: none;
    animation: mktSheen 7s ease-in-out infinite;
}

@keyframes mktSheen {
    0%, 55% {
        left: -45%;
    }

    100% {
        left: 135%;
    }
}

@keyframes mktFadeUp {
    from {
        opacity: 0;
        transform: translateY(14px);
    }

    to {
        opacity: 1;
        transform: none;
    }
}

.market_hero__bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.market_hero__grid {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0.55;
    mask-image: linear-gradient(90deg, transparent 0%, #000 45%, #000 100%);
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 45%, #000 100%);
}

.market_hero__orb {
    position: absolute;
    border-radius: 50%;
}

.market_hero__orb--1 {
    width: 240px;
    height: 240px;
    top: -110px;
    right: 8%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.40), transparent 65%);
    animation: mktFloat 9s ease-in-out infinite;
}

.market_hero__orb--2 {
    width: 200px;
    height: 200px;
    bottom: -120px;
    right: 28%;
    background: radial-gradient(circle, rgba(63, 38, 217, 0.8), transparent 65%);
    animation: mktFloat 12s ease-in-out infinite reverse;
}

@keyframes mktFloat {
    50% {
        transform: translate3d(-16px, 14px, 0) scale(1.08);
    }
}

.market_hero__content {
    position: relative;
    z-index: 1;
    flex: 1 1 auto;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    min-width: 0;
}

.market_hero__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
}

.market_back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.32);
    border-radius: 11px;
    color: #ffffff;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 10px 22px -16px rgba(0, 0, 0, 0.9);
    transition: background var(--ds-transition), transform var(--ds-transition), box-shadow var(--ds-transition);
}

.market_back:hover {
    background: rgba(255, 255, 255, 0.30);
    transform: translateX(-3px);
    box-shadow: 0 14px 26px -16px rgba(0, 0, 0, 0.9);
}

.market_back svg {
    width: 16px;
    height: 16px;
}

.market_hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 13px;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.32);
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #ffffff;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35);
}

.market_hero__eyebrow svg {
    width: 12px;
    height: 12px;
}

.market_hero h1 {
    margin: 4px 0 0;
    color: #ffffff;
    font-size: clamp(24px, 3vw, 36px);
    font-weight: 800;
    letter-spacing: -0.015em;
    text-shadow: 0 10px 30px rgba(0, 0, 0, 0.28);
}

.market_hero__accent {
    background: linear-gradient(90deg, #ffe14d 0%, #ffd23f 25%, #fff6b0 50%, #ffd23f 75%, #ffe14d 100%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    animation: mktAccent 4.5s linear infinite;
}

@keyframes mktAccent {
    to {
        background-position: 200% center;
    }
}

.market_hero p {
    margin: 0;
    max-width: 560px;
    color: rgba(255, 255, 255, 0.88);
    font-size: 13px;
    line-height: 1.6;
}

.market_hero__count {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex: 0 0 auto;
    padding: 8px 16px;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.34);
    border-radius: 999px;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.04em;
    white-space: nowrap;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 12px 26px -20px rgba(0, 0, 0, 0.9);
}

.market_hero__count::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #4ade80;
    animation: mktPulse 1.9s ease-out infinite;
}

@keyframes mktPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.75);
    }

    70% {
        box-shadow: 0 0 0 9px rgba(74, 222, 128, 0);
    }

    100% {
        box-shadow: 0 0 0 0 rgba(74, 222, 128, 0);
    }
}

/* --------------------------------------------------------- market card */

.dashboard.trade-market-page .market_section {
    position: relative;
    padding: 0;
    overflow: hidden;
    animation: mktFadeUp 0.55s 0.08s ease both;
}

/* brand accent bar on top of the card */
.dashboard.trade-market-page .market_section::before {
    content: "";
    display: block;
    height: 3px;
    background: linear-gradient(90deg, #c004de 0%, #7b1fd4 45%, #3f26d9 100%);
}

.market_card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 20px;
    background:
        radial-gradient(120% 200% at 0% 0%, rgba(192, 4, 222, 0.16), transparent 62%),
        linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
    border-bottom: 1px solid var(--ds-border);
}

.market_card__title {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.affi_icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex: 0 0 auto;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    border-radius: 11px;
    color: #ffffff;
    box-shadow: 0 10px 20px -12px rgba(192, 4, 222, 0.95);
}

.affi_icon svg {
    width: 18px;
    height: 18px;
}

.market_card__head h4 {
    margin: 0;
    color: var(--ds-text);
    font-size: 15px;
    font-weight: 600;
    text-align: left;
}

.market_card__head p {
    margin: 2px 0 0;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
}

.affi_count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 26px;
    height: 22px;
    padding: 0 9px;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    border-radius: 999px;
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
}

/* --------------------------------------------------------- table */

.dashboard.trade-market-page .market_table {
    margin: 0;
    font-size: 13.5px;
}

.dashboard.trade-market-page .market_table thead th {
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.14) 0%, rgba(63, 38, 217, 0.07) 100%) !important;
    color: var(--ds-text-secondary);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    white-space: nowrap;
    padding-top: 13px;
    padding-bottom: 13px;
    border-bottom: 1px solid rgba(192, 4, 222, 0.28) !important;
}

.dashboard.trade-market-page .market_table tbody td {
    padding-top: 13px;
    padding-bottom: 13px;
    vertical-align: middle;
    transition: background var(--ds-transition), box-shadow var(--ds-transition);
}

.dashboard.trade-market-page .market_table tbody tr:last-child > * {
    border-bottom: 0;
}

.dashboard.trade-market-page .market_table tbody tr {
    transition: filter var(--ds-transition);
}

.dashboard.trade-market-page .market_table tbody tr:hover > * {
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.12) 0%, rgba(63, 38, 217, 0.05) 100%) !important;
}

.dashboard.trade-market-page .market_table tbody tr:hover td:first-child {
    box-shadow: inset 3px 0 0 0 #c004de;
}

.dashboard.trade-market-page .market_table tbody tr:hover .market_pair__logo {
    transform: translateY(-2px) scale(1.06);
    box-shadow: 0 14px 24px -16px rgba(192, 4, 222, 0.95);
}

.market_pair {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 180px;
}

.market_pair__logo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex: 0 0 auto;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(192, 4, 222, 0.14) 0%, rgba(63, 38, 217, 0.14) 100%);
    border: 1px solid rgba(192, 4, 222, 0.30);
    border-radius: 50%;
    box-shadow: 0 8px 18px -14px rgba(192, 4, 222, 0.95);
    transition: transform var(--ds-transition), box-shadow var(--ds-transition);
}

.market_pair__logo img {
    width: 24px;
    height: 24px;
    object-fit: contain;
    border-radius: 0;
}

.market_pair__name {
    display: flex;
    flex-direction: column;
    color: var(--ds-text);
    font-weight: 600;
    line-height: 1.25;
}

.market_pair__name small {
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.04em;
}

.trade_go {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 34px;
    padding: 7px 16px !important;
    /* background-image: none !important; was wiping the gradient -> invisible button */
    background-color: #7b1fd4 !important;
    background-image: linear-gradient(135deg, #c004de 0%, #3f26d9 100%) !important;
    background-repeat: no-repeat !important;
    background-size: 100% 100% !important;
    background-position: 0 0 !important;
    border: 1px solid rgba(255, 255, 255, 0.22) !important;
    border-radius: 999px !important;
    box-shadow: 0 12px 22px -14px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.30);
    color: #ffffff !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    text-decoration: none;
    white-space: nowrap;
    overflow: hidden;
    isolation: isolate;
    transition: transform var(--ds-transition), box-shadow var(--ds-transition),
        background-image var(--ds-transition);
}

.trade_go::before,
.trade_go::after {
    display: none !important;
}

.trade_go:hover {
    background-color: #4c35e6 !important;
    background-image: linear-gradient(135deg, #d43ff0 0%, #4c35e6 100%) !important;
    color: #ffffff !important;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 18px 28px -16px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.35);
}

.trade_go svg {
    width: 13px;
    height: 13px;
    transition: transform var(--ds-transition);
}

.trade_go:hover svg {
    transform: translateX(3px);
}

/* --------------------------------------------------------- empty state */

.market_empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 46px 18px;
    text-align: center;
}

.market_empty__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    margin-bottom: 6px;
    background: var(--ds-surface-3);
    border: 1px solid var(--ds-border);
    border-radius: 16px;
    color: var(--ds-text-muted);
}

.market_empty__icon svg {
    width: 24px;
    height: 24px;
}

.market_empty p {
    margin: 0;
    color: var(--ds-text);
    font-size: 13.5px;
    font-weight: 600;
}

.market_empty span {
    color: var(--ds-text-muted);
    font-size: 12px;
}

/* --------------------------------------------------------- row mini chart */

.market_spark {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 150px;
    color: #16a34a;
}

.market_spark.is-down {
    color: #e11d48;
}

.market_spark svg {
    width: 110px;
    height: 32px;
    flex: 0 0 auto;
    overflow: visible;
}

.market_spark__value {
    color: var(--ds-text);
    font-size: 12.5px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.dashboard.trade-market-page .market_table .market_spark_col {
    min-width: 170px;
}

/* --------------------------------------------------------- responsive */

@media (max-width: 767.98px) {
    .market_hero {
        flex-direction: column;
        align-items: flex-start;
        padding: 18px 16px;
    }

    .market_hero__count {
        order: -1;
    }

    .market_hero p {
        display: none;
    }

    .market_card__head {
        padding: 12px 14px;
    }

    .market_card__head p {
        display: none;
    }

    .affi_icon {
        width: 34px;
        height: 34px;
    }

    .market_pair__logo {
        width: 32px;
        height: 32px;
    }

    .market_pair__logo img {
        width: 20px;
        height: 20px;
    }

    .trade_go {
        padding: 6px 12px !important;
    }

    .market_spark {
        gap: 7px;
        min-width: 110px;
    }

    .market_spark svg {
        width: 74px;
        height: 26px;
    }

    .market_spark__value {
        font-size: 11.5px;
    }
}
</style>

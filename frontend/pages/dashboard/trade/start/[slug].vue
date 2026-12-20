<template>
    <div class="dashboard show trade-start-page">
        <title>Start Crypto Trade</title>
        <DashboardSidebar />

        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />

                <div class="loading-indicator" v-if="loading" style="text-align: center">
                    <Loader />
                </div>

                <div class="dashboard__main">

                    <!-- ============================ hero  -->
                    <div class="start_hero">
                        <div class="start_hero__bg" aria-hidden="true">
                            <span class="start_hero__orb start_hero__orb--1"></span>
                            <span class="start_hero__orb start_hero__orb--2"></span>
                            <svg class="start_hero__grid" viewBox="0 0 1200 200" preserveAspectRatio="none"
                                aria-hidden="true">
                                <defs>
                                    <pattern id="startGrid" width="60" height="60" patternUnits="userSpaceOnUse">
                                        <path d="M60 0H0V60" fill="none" stroke="rgba(255,255,255,0.10)"
                                            stroke-width="1" />
                                    </pattern>
                                </defs>
                                <rect width="1200" height="200" fill="url(#startGrid)" />
                            </svg>
                        </div>

                        <div class="start_hero__content">
                            <div class="start_hero__top">
                                <a href="#" class="market_back" onclick="history.back(); return false;"
                                    aria-label="Go back">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="19" y1="12" x2="5" y2="12" />
                                        <polyline points="12 19 5 12 12 5" />
                                    </svg>
                                </a>

                                <span class="start_hero__eyebrow">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                                        <polyline points="17 6 23 6 23 12" />
                                    </svg>
                                    Live Trading
                                </span>
                            </div>
                            <h1>{{ responseData.name || 'Start Trade' }} <span
                                    class="start_hero__accent">USDT</span></h1>
                            <p>Choose a duration, enter your amount and activate AI trading.</p>
                        </div>

                        <span class="start_hero__badge" v-if="responseData.min_trade">
                            Min {{ responseData.min_trade }} USDT
                        </span>
                    </div>

                    <!-- ============================ chart  -->
                    <div class="chart_card">
                        <!-- For Crypto  -->
                        <span v-if="[1].includes(responseData.id)">
                            <Btc />
                        </span>
                        <span v-if="[2].includes(responseData.id)">
                            <Eth />
                        </span>
                        <span v-if="[4].includes(responseData.id)">
                            <Sol />
                        </span>
                        <span v-if="[5].includes(responseData.id)">
                            <Xrp />
                        </span>
                        <!-- For Currency  -->
                        <span v-if="[6].includes(responseData.id)">
                            <AUDUSD />
                        </span>
                        <span v-if="[7].includes(responseData.id)">
                            <USDCAD />
                        </span>
                        <span v-if="[9].includes(responseData.id)">
                            <GBPUSD />
                        </span>
                        <span v-if="[10].includes(responseData.id)">
                            <USDJPY />
                        </span>
                        <span v-if="[23].includes(responseData.id)">
                            <EURUSD />
                        </span>
                        <!-- For Stock  -->
                        <span v-if="[11].includes(responseData.id)">
                            <NFLX />
                        </span>

                        <span v-if="[12].includes(responseData.id)">
                            <AMZN />
                        </span>
                        <span v-if="[14].includes(responseData.id)">
                            <TASLA />
                        </span>

                        <span v-if="[15].includes(responseData.id)">
                            <GOOGL />
                        </span>

                        <span v-if="[24].includes(responseData.id)">
                            <APPL />
                        </span>
                        <!-- For Commodities Trade  -->
                        <span v-if="[16].includes(responseData.id)">
                            <GOLD />
                        </span>
                        <span v-if="[17].includes(responseData.id)">
                            <Silver />
                        </span>

                        <span v-if="[19].includes(responseData.id)">
                            <USOIL />
                        </span>

                        <span v-if="[20].includes(responseData.id)">
                            <USOIL />
                        </span>
                    </div>

                    <!-- ============================ durations + form  -->
                    <div class="trade_grid">

                        <!-- durations -->
                        <section class="trade_card">
                            <div class="trade_card__head">
                                <span class="affi_icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <polyline points="12 7 12 12 15.5 14" />
                                    </svg>
                                </span>
                                <div>
                                    <h4>Select Duration</h4>
                                    <p>Pick how long the trade should run</p>
                                </div>
                            </div>

                            <div class="day_filter">
                                <div class="duration_item"
                                    v-for="item in responseDuration" :key="item.id"
                                    :class="{ 'duration_item--active': isActive(item) }">
                                    <input type="hidden" v-model="item.percentage" />
                                    <button type="button" :class="['btn_day_filter', { active: isActive(item) }]"
                                        @click="setActive(item)">{{ item.name }}</button>
                                    <div class="percen_btn">
                                        <div class="percen_track">
                                            <button type="button" :style="{ width: barWidth(item) }"></button>
                                        </div>
                                        <div>
                                            <p>{{ item.percentage }}%</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="duration_hint">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <line x1="12" y1="11" x2="12" y2="16" />
                                    <circle cx="12" cy="8" r="0.5" fill="currentColor" />
                                </svg>
                                <span>The estimated profit is calculated from the selected duration percentage.</span>
                            </div>
                        </section>

                        <!-- order form -->
                        <section class="trade_card">
                            <div class="trade_card__head">
                                <span class="affi_icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 20V10M12 20V4M6 20v-6" />
                                    </svg>
                                </span>
                                <div>
                                    <h4>Place Trade</h4>
                                    <p>Enter your amount to activate</p>
                                </div>
                            </div>

                            <div class="trade_card__body">
                                <div id="error-message" style="display: none; color: red;"></div>

                                <form class="withdraw_form trade_form" @submit.prevent="submitFrm()" id="formrest">
                                    <input type="hidden" placeholder="Duration Day" v-model="durationDay">
                                    <input type="hidden" placeholder="Percentage" v-model="percentage">
                                    <input type="hidden" placeholder="durationId" v-model="durationId">
                                    <input type="hidden" placeholder="estProfit" v-model="estProfit">

                                    <div class="form_field">
                                        <label for="tradeAmount">Amount</label>
                                        <div class="amount_wrap">
                                            <input type="text" id="tradeAmount" placeholder="00.00"
                                                v-model="tradingAmount" class="form-control"
                                                @keypress="handleKeypress($event)" @keyup="checkPercentageAmount()">
                                            <span class="amount_unit">USDT</span>
                                        </div>
                                        <span class="trade_error" v-if="errors.durationDay">{{
                                            errors.durationDay[0] }}</span>
                                        <span class="trade_error" v-if="errors.percentage">{{
                                            errors.percentage[0] }}</span>
                                        <span class="trade_error" v-if="errors.durationId">{{
                                            errors.durationId[0] }}</span>
                                        <span class="trade_error" v-if="errors.estProfit">{{
                                            errors.estProfit[0] }}</span>
                                        <span class="trade_error" v-if="errors.tradingAmount">{{
                                            errors.tradingAmount[0] }}</span>
                                        <span class="trade_error" v-if="amountError">{{ amountError }}</span>
                                    </div>

                                    <div class="info_grid">
                                        <div class="info_cell">
                                            <span>Min Trade</span>
                                            <strong>{{ responseData.min_trade }} USDT</strong>
                                        </div>
                                        <div class="info_cell">
                                            <span>Available balance</span>
                                            <strong>{{ usdtAmount }} USDT</strong>
                                        </div>
                                        <div class="info_cell">
                                            <span>Trading Fee</span>
                                            <strong>{{ tradingPercetageVal || tradingFee }} USDT</strong>
                                        </div>
                                        <div class="info_cell">
                                            <span>Estd. Profit</span>
                                            <strong class="info_cell--profit">{{ estProfit || 0 }} USDT</strong>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-action style-1 trade_confirm"
                                        :disabled="isSubmitting" id="tradeConfirmButton"
                                        aria-controls="trade_confirm">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                                        </svg>
                                        Activate your tradding AI
                                    </button>
                                </form>
                            </div>
                        </section>
                    </div>

                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Swiper from 'swiper';
import { useRouter } from 'vue-router';
const router = useRouter();
import axios from 'axios';
import 'swiper/swiper-bundle.css';
import DashboardSidebar from '~/layouts/DashboardSidebar.vue';
import DashboardHeader from '~/layouts/DashboardHeader.vue';
import AUDUSD from '~/components/AUDUSD.vue';
import NFLX from '~/components/NFLX.vue';
import Silver from '~/components/Silver.vue';
// global iOS style alert library (also auto-imported by Nuxt)
import { iosAlert, iosConfirm, iosToast } from '~/composables/useIosAlert';

const loading = ref(false);
const responseData = ref('');
const responseDuration = ref([]);
const errors = ref({});
const errorsusdt = ref('');
const usdtAmount = ref(0);
const tradingAmount = ref('');
const activeItem = ref(null);
const estProfit = ref(0);
const tradingFee = ref(0);
const tradingPercetageVal = ref('');
//Duration Info
const durationId = ref(null);
const durationDay = ref(null);
const percentage = ref(null);
const durationSeconds = ref(null);
const isSubmitting = ref(false)
const amountError = ref('')


//Start duble button stop

//END 

const setActive = (item) => {
    getEstProfit();
    activeItem.value = item;
    percentage.value = item.percentage;
    durationDay.value = item.name;
    durationId.value = item.id;
    durationSeconds.value = item.hours;
    amountError.value = '';
};

const isActive = (item) => {
    return activeItem.value && activeItem.value.id === item.id;
};

// Width of the percentage bar (0–100%) inside each duration tile
const barWidth = (item) => {
    const pct = parseFloat(item.percentage) || 0;
    return Math.max(10, Math.min(100, pct * 4)) + '%';
};

function handleKeypress(event) {
    isNumber(event);
    //checkPercentageAmount(event);
}

const isNumber = ($event) => {
    let keyCode = $event.keyCode ? $event.keyCode : $event.which;
    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) {
        // 46 is dot
        $event.preventDefault();
    }
};

// iOS style alert — global library (~/composables/useIosAlert.js + ~/assets/css/ios-alert.css)
// Available in every page/component, no import strictly required:
//   iosAlert({  type: 'error' | 'success' | 'warning' | 'info' | 'primary', title, text })
//   iosConfirm({ type, title, text, confirmText, cancelText })  -> Promise<boolean>
//   iosToast({  type, title, text, timer })

// Client side validation — duration, amount and the category minimum amount
const validateTrade = () => {
    amountError.value = '';

    if (!activeItem.value) {
        iosAlert({
            type: 'error',
            title: 'Select duration',
            text: 'Please choose a trade duration before continuing.',
        });
        return false;
    }

    const raw = String(tradingAmount.value ?? '').trim();
    const amount = parseFloat(raw);

    if (!raw || isNaN(amount) || amount <= 0) {
        amountError.value = 'Please enter a valid trade amount.';
        iosAlert({
            type: 'error',
            title: 'Invalid amount',
            text: 'Please enter a valid trade amount.',
        });
        return false;
    }

    const minTrade = parseFloat(responseData.value && responseData.value.min_trade);
    if (!isNaN(minTrade) && minTrade > 0 && amount < minTrade) {
        amountError.value = `Minimum trade amount is ${minTrade} USDT.`;
        iosAlert({
            type: 'error',
            title: 'Minimum amount required',
            text: `The minimum trade amount is ${minTrade} USDT. Please enter at least ${minTrade} USDT.`,
        });
        return false;
    }

    return true;
};

//Insert Trade 
const submitFrm = async () => {
    if (isSubmitting.value) return
    if (!validateTrade()) return

    // lock the button while the confirmation dialog is open (double-submit guard)
    isSubmitting.value = true

    // iOS style confirm from the global library — ask before the trade is placed
    const confirmed = await iosConfirm({
        type: 'primary',
        title: 'Activate Trading AI?',
        text:
            `${tradingAmount.value} USDT for ${durationDay.value || 'the selected duration'}` +
            ` at ${percentage.value}% — estimated profit ${estProfit.value} USDT.` +
            ' Do you want to continue?',
        confirmText: 'Yes, activate',
        cancelText: 'Cancel',
        iconHtml:
            '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" ' +
            'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>',
    })

    if (!confirmed) {
        isSubmitting.value = false
        return
    }

    const formData = new FormData()
    formData.append("durationId", durationId.value)
    formData.append("durationDay", durationDay.value)
    formData.append("durationSeconds", durationSeconds.value)
    formData.append("percentage", percentage.value)
    formData.append("estProfit", estProfit.value)
    formData.append("tradingAmount", tradingAmount.value)
    formData.append("trading_fee", tradingPercetageVal.value)
    formData.append("category_id", responseData.value.category_id)
    formData.append("subcategory_id", responseData.value.id)
    formData.append("min_trade", responseData.value.min_trade)

    const headers = {
        "Content-Type": "multipart/form-data",
    }

    try {
        const res = await axios.post("/trading/insertTrading", formData, { headers })
        document.getElementById("formrest").reset()
        success_noti()
        router.push("/dashboard/trading")
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = (error.response.data && error.response.data.errors) || {}

            const errorsData = error.response.data || {}
            if (errorsData.invalid_amount) {
                amountError.value = errorsData.invalid_amount
                iosAlert({ type: 'error', title: 'Invalid amount', text: errorsData.invalid_amount })
            }

            if (errorsData.invalid_min_amount) {
                amountError.value = errorsData.invalid_min_amount
                iosAlert({ type: 'error', title: 'Minimum amount required', text: errorsData.invalid_min_amount })
            }
        } else {
            console.error("An error occurred:", error)
            iosAlert({ type: 'error', title: 'Something went wrong', text: 'Your trade could not be placed. Please try again.' })
        }
    } finally {
        isSubmitting.value = false
    }
}


// Colorful success toast from the global library (~/composables/useIosAlert.js)
const success_noti = () => {
    iosToast({
        type: 'success',
        title: 'Trade placed',
        text: 'Your trade request has been sent successfully.',
        timer: 2400,
    });
};

const checkPercentageAmount = () => {
    amountError.value = '';
    validateSelection();
    getEstProfit();

}
const getEstProfit = () => {

    const tAmount = parseFloat(tradingAmount.value);
    const percevalue = parseFloat(percentage.value);
    const percentageAmount = (tAmount * percevalue) / 100;
    estProfit.value = percentageAmount;
    const traddingFee = tradingFee.value;

    const trade_percetage = (percentageAmount * traddingFee) / 100;
    tradingPercetageVal.value = trade_percetage;


}

const validateSelection = () => {
    if (!activeItem.value) {
        tradingAmount.value = "";
        // inline hint instead of firing an alert on every keystroke —
        // the iOS alert is shown on submit (validateTrade)
        amountError.value = "Please select a duration first.";
    }
}

const getParmaSlug = async () => {
    const urlString = window.location.href;
    const slug = urlString.substring(urlString.lastIndexOf('/') + 1);
    try {
        loading.value = true;
        const response = await axios.get('/trading/checksubcategoryRow', {
            params: {
                slug: slug,
            }
        });
        responseData.value = response.data;
    } catch (error) {
        console.error('An error occurred:', error);
        responseData.value = { message: 'An error occurred', error: error.message };
    } finally {
        loading.value = false;
    }
}

const getDurationList = async () => {

    try {
        loading.value = true;
        const response = await axios.get('/trading/getDurationList');
        responseDuration.value = response.data.data;
        usdtAmount.value = response.data.usdtAmount;
    } catch (error) {
        console.error('An error occurred:', error);
        responseDuration.value = { message: 'An error occurred', error: error.message };
    } finally {
        loading.value = false;
    }
}

const error_msg = (errorMessages) => {
    // kept for compatibility — new validation messages use iosAlert()
    iosAlert({ type: 'error', title: 'Error!', text: errorMessages })
}


const presetting = async () => {

    try {
        const response = await axios.get("/trading/getSetting");
        tradingFee.value = response.data.transfer_fee_fixed_amount;
    } catch (error) {
        console.error("Error fetching data:", error);
    }

}
onMounted(() => {
    presetting();
    getParmaSlug();
    getDurationList();
});
</script>
<style scoped>
/* ==========================================================================
   Trade start — OceanTradeAI theme
   Brand magenta (#c004de) → indigo (#3f26d9), full-bleed light surfaces
   ========================================================================== */

/* --------------------------------------------------------- full-width shell */

.dashboard.trade-start-page .dashboard__content {
    padding: 66px 8px 12px;
    max-width: 100%;
}

.dashboard.trade-start-page .dashboard__main {
    width: 100%;
    max-width: none;
    margin-top: 0;
    margin-bottom: 0;
}

@media (max-width: 1200px) {
    .dashboard.trade-start-page .dashboard__content {
        padding: 64px 8px 12px;
    }
}

@media (max-width: 575.98px) {
    .dashboard.trade-start-page .dashboard__content {
        padding: 62px 6px 10px;
    }
}

/* --------------------------------------------------------- hero */

.start_hero {
    position: relative;
    display: block;
    overflow: hidden;
    margin: 0 0 14px;
    padding: 20px 26px 20px;
    background:
        radial-gradient(120% 140% at 8% -20%, rgba(255, 255, 255, 0.22), transparent 55%),
        linear-gradient(115deg, #c004de 0%, #7b1fd4 42%, #3f26d9 100%);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 18px;
    box-shadow: 0 30px 60px -35px rgba(192, 4, 222, 0.85), 0 18px 50px -30px rgba(63, 38, 217, 0.7);
    color: #ffffff;
}

.start_hero__bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
}

.start_hero__grid {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0.55;
    mask-image: linear-gradient(90deg, transparent 0%, #000 45%, #000 100%);
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 45%, #000 100%);
}

.start_hero__orb {
    position: absolute;
    border-radius: 50%;
}

.start_hero__orb--1 {
    width: 200px;
    height: 200px;
    top: -90px;
    right: 12%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.35), transparent 65%);
}

.start_hero__orb--2 {
    width: 170px;
    height: 170px;
    bottom: -100px;
    right: 32%;
    background: radial-gradient(circle, rgba(63, 38, 217, 0.75), transparent 65%);
}

.start_hero__content {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 7px;
    width: 100%;
    min-width: 0;
}

.start_hero__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
}

.market_back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 10px;
    color: #ffffff;
    transition: background var(--ds-transition), transform var(--ds-transition);
}

.market_back:hover {
    background: rgba(255, 255, 255, 0.28);
    transform: translateX(-3px);
}

.market_back svg {
    width: 16px;
    height: 16px;
}

.start_hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 4px 12px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #ffffff;
}

.start_hero__eyebrow svg {
    width: 12px;
    height: 12px;
}

.start_hero h1 {
    margin: 2px 0 0;
    color: #ffffff;
    font-size: clamp(20px, 2.4vw, 28px);
    font-weight: 700;
    letter-spacing: -0.01em;
    text-transform: uppercase;
}

.start_hero__accent {
    background: linear-gradient(90deg, #ffe14d 0%, #ffd23f 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.start_hero p {
    margin: 0;
    max-width: 560px;
    color: rgba(255, 255, 255, 0.85);
    font-size: 13px;
    line-height: 1.6;
}

.start_hero__badge {
    position: absolute;
    right: 26px;
    bottom: 20px;
    z-index: 1;
    flex: 0 0 auto;
    padding: 6px 14px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 999px;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.04em;
    white-space: nowrap;
}

/* --------------------------------------------------------- chart card */

.chart_card {
    overflow: hidden;
    margin: 0 0 14px;
    background: var(--ds-surface) !important;
    background-image: none !important;
    border: 1px solid var(--ds-border) !important;
    border-radius: 16px !important;
    box-shadow: var(--ds-shadow-sm) !important;
}

/* chart child components (Btc / Eth / ...) render their own shell */
.chart_card :deep(.dashboard__main) {
    margin: 0;
    padding: 0;
}

.chart_card :deep(.top_navbar) {
    margin: 0;
    padding: 9px 14px;
    background:
        radial-gradient(120% 120% at 0% 0%, rgba(192, 4, 222, 0.35), transparent 60%),
        linear-gradient(180deg, #1b0a24 0%, #120914 100%);
    border-bottom: 1px solid rgba(192, 4, 222, 0.28);
}

.chart_card :deep(.top_left) {
    gap: 10px;
}

.chart_card :deep(.top_left h1) {
    margin: 0;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

/* the chart components use relative image paths that 404 on this route —
   replace them with CSS icons */
.chart_card :deep(.top_left a img) {
    display: none;
}

.chart_card :deep(.top_left a) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    background: rgba(255, 255, 255, 0.12);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cline x1='19' y1='12' x2='5' y2='12'/%3E%3Cpolyline points='12 19 5 12 12 5'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 14px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 8px;
    transition: background-color var(--ds-transition);
}

.chart_card :deep(.top_left a:hover) {
    background: rgba(255, 255, 255, 0.24);
}

.chart_card :deep(.candle_icon a img) {
    display: none;
}

.chart_card :deep(.candle_icon a) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 8px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 3v18M6 7h4a2 2 0 0 0 0-4H6M6 15h4a2 2 0 0 1 0 4H6M18 21V3M18 9h-4a2 2 0 0 1 0-4h4M18 17h-4a2 2 0 0 0 0 4h4'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 14px;
}

.chart_card :deep(.top_right a i) {
    color: rgba(255, 255, 255, 0.75);
}

.chart_card :deep(.tradingview-widget-container) {
    background: #0a0f18;
}

.chart_card :deep(.tradingview-widget-container iframe) {
    min-height: 46vh;
}

/* --------------------------------------------------------- grid */

.trade_grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 14px;
    align-items: start;
}

/* --------------------------------------------------------- cards */

.trade_card {
    overflow: hidden;
    background: var(--ds-surface) !important;
    background-image: none !important;
    border: 1px solid var(--ds-border) !important;
    border-radius: 16px !important;
    box-shadow: var(--ds-shadow-sm) !important;
}

.trade_card__head {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
    border-bottom: 1px solid var(--ds-border);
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

.trade_card__head h4 {
    margin: 0;
    color: var(--ds-text);
    font-size: 15px;
    font-weight: 600;
    text-align: left;
}

.trade_card__head p {
    margin: 2px 0 0;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
}

.trade_card__body {
    padding: 16px 18px 18px;
}

/* --------------------------------------------------------- duration tiles */

.dashboard.trade-start-page .day_filter {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 10px;
    margin: 0;
    padding: 16px 18px 4px;
}

.duration_item {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 10px;
    background: var(--ds-surface-2);
    border: 1px solid var(--ds-border);
    border-radius: 12px;
    transition: border-color var(--ds-transition), box-shadow var(--ds-transition), background var(--ds-transition);
}

.duration_item:hover {
    background: #ffffff;
    border-color: rgba(192, 4, 222, 0.35);
}

.duration_item--active {
    background: linear-gradient(160deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.07) 100%);
    border-color: rgba(192, 4, 222, 0.55);
    box-shadow: 0 12px 24px -18px rgba(192, 4, 222, 0.95);
}

.dashboard.trade-start-page .btn_day_filter {
    width: 100%;
    min-height: 34px;
    padding: 7px 8px !important;
    background: #ffffff !important;
    background-image: none !important;
    border: 1px solid var(--ds-border) !important;
    border-radius: 8px !important;
    box-shadow: none;
    color: var(--ds-text) !important;
    font-size: 12.5px !important;
    font-weight: 600 !important;
}

.dashboard.trade-start-page .btn_day_filter:hover {
    background: var(--ds-surface-2) !important;
    color: var(--ds-text) !important;
    box-shadow: none;
}

.dashboard.trade-start-page .btn_day_filter.active {
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%) !important;
    border-color: transparent !important;
    color: #ffffff !important;
    box-shadow: 0 10px 18px -14px rgba(192, 4, 222, 0.95);
}

.percen_btn {
    display: flex;
    flex-direction: column;
    gap: 5px;
    width: 100%;
    text-align: left;
}

.percen_track {
    width: 100%;
    height: 4px;
    overflow: hidden;
    background: var(--ds-border);
    border-radius: 999px;
}

.dashboard.trade-start-page .percen_btn .percen_track button {
    display: block;
    height: 4px;
    padding: 0;
    margin: 0;
    background-color: #c004de !important;
    background-image: linear-gradient(90deg, #c004de 0%, #3f26d9 100%) !important;
    background-repeat: no-repeat !important;
    border: none !important;
    border-radius: 999px !important;
    transition: width var(--ds-transition);
}

.dashboard.trade-start-page .percen_btn p {
    margin: 0;
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 600;
    text-align: left;
}

.duration_hint {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 12px 18px 16px;
    padding: 9px 12px;
    background: var(--ds-accent-soft);
    border: 1px solid rgba(37, 99, 235, 0.20);
    border-radius: 10px;
    color: var(--ds-accent);
}

.duration_hint svg {
    width: 15px;
    height: 15px;
    flex: 0 0 auto;
}

.duration_hint span {
    color: var(--ds-text-secondary);
    font-size: 12px;
    line-height: 1.45;
}

/* --------------------------------------------------------- form */

.form_field {
    margin-bottom: 14px;
}

.form_field label {
    display: block;
    margin-bottom: 6px;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
    font-weight: 600;
}

.amount_wrap {
    position: relative;
}

.dashboard.trade-start-page .trade_form .amount_wrap input:not([type="hidden"]) {
    width: 100%;
    height: 46px;
    padding: 8px 66px 8px 14px !important;
    font-size: 16px !important;
    font-weight: 600;
}

.amount_unit {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    padding: 3px 9px;
    background: var(--ds-surface-3);
    border: 1px solid var(--ds-border);
    border-radius: 999px;
    color: var(--ds-text-secondary);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    pointer-events: none;
}

.trade_error {
    display: block;
    margin-top: 5px;
    color: var(--ds-danger) !important;
    font-size: 12px;
}

.info_grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 16px;
}

.info_cell {
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding: 10px 12px;
    background: var(--ds-surface-2);
    border: 1px solid var(--ds-border);
    border-radius: 10px;
}

.info_cell span {
    color: var(--ds-text-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.info_cell strong {
    color: var(--ds-text);
    font-size: 13.5px;
    font-weight: 700;
    white-space: nowrap;
}

.info_cell--profit {
    color: var(--ds-success) !important;
}

.dashboard.trade-start-page .trade_form .trade_confirm {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100% !important;
    max-width: 100%;
    min-height: 46px;
    padding: 11px 20px !important;
    margin: 0 !important;
    /* background-image: none !important was wiping the gradient -> invisible button */
    background-color: #7b1fd4 !important;
    background-image: linear-gradient(135deg, #c004de 0%, #3f26d9 100%) !important;
    background-repeat: no-repeat !important;
    background-size: 100% 100% !important;
    background-position: 0 0 !important;
    border: 1px solid rgba(255, 255, 255, 0.22) !important;
    border-radius: 12px !important;
    box-shadow: 0 18px 32px -22px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.30);
    color: #ffffff !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    text-transform: none !important;
    letter-spacing: 0.01em;
    transition: transform var(--ds-transition), box-shadow var(--ds-transition),
        background-color var(--ds-transition);
}

.dashboard.trade-start-page .trade_form .trade_confirm::before,
.dashboard.trade-start-page .trade_form .trade_confirm::after {
    display: none !important;
}

.dashboard.trade-start-page .trade_form .trade_confirm:hover:not(:disabled) {
    background-color: #4c35e6 !important;
    background-image: linear-gradient(135deg, #d43ff0 0%, #4c35e6 100%) !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 22px 36px -22px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.35);
}

.dashboard.trade-start-page .trade_form .trade_confirm:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.trade_confirm svg {
    width: 16px;
    height: 16px;
}

/* --------------------------------------------------------- responsive */

@media (max-width: 991.98px) {
    .trade_grid {
        grid-template-columns: 1fr;
    }

    .chart_card :deep(.tradingview-widget-container iframe) {
        min-height: 40vh;
    }
}

@media (max-width: 767.98px) {
    .start_hero {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px;
    }

    .start_hero__badge {
        position: static;
        margin-bottom: 10px;
    }

    .start_hero p {
        display: none;
    }

    .trade_card__head {
        padding: 12px 14px;
    }

    .trade_card__head p {
        display: none;
    }

    .affi_icon {
        width: 34px;
        height: 34px;
    }

    .dashboard.trade-start-page .day_filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 14px 14px 4px;
    }

    .trade_card__body {
        padding: 14px;
    }

    .duration_hint {
        margin: 10px 14px 14px;
    }

    .info_grid {
        grid-template-columns: 1fr;
    }
}
</style>


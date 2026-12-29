<template>
    <div class="dashboard show mining-page ios-page">
        <title>Mining</title>
        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />
                <!-- Colourful loader, shown before the page data is ready -->
                <div class="mining-loading" v-if="loading">
                    <div class="mining-loader">
                        <span class="mining-loader-ring"></span>
                        <span class="mining-loader-core">OCN</span>
                    </div>
                    <p class="mining-loading-text">Loading mining data...</p>
                    <div class="mining-progress">
                        <div class="mining-progress-bar"></div>
                    </div>
                </div>
                <div class="">
                    <div class="banner">
                        <div class="container-fluid">
                            <div class="row">



                                
                                <!-- Full-width responsive cryptocurrency hero slider -->
                                <div class="col-xl-12 col-md-12">
                                    <div class="hero-slider" @mouseenter="pauseHero" @mouseleave="playHero"
                                        @touchstart="onHeroTouchStart" @touchend="onHeroTouchEnd">
                                        <div class="hero-slider__viewport">
                                            <div class="hero-slider__track"
                                                :style="{ transform: `translateX(-${heroIndex * 100}%)` }">
                                                <div class="hero-slider__slide" v-for="(slide, index) in heroSlides"
                                                    :key="'hero-' + index"
                                                    :class="{ 'is-active': index === heroIndex }">
                                                    <img class="hero-slider__img" :src="slide.image" :alt="slide.title"
                                                        :loading="index === 0 ? 'eager' : 'lazy'"
                                                        @error="$event.target.style.display = 'none'">
                                                    <div class="hero-slider__overlay"></div>
                                                    <div class="hero-slider__content">
                                                        <span class="hero-slider__badge">{{ slide.badge }}</span>
                                                        <h2 class="hero-slider__title">{{ slide.title }}</h2>
                                                        <p class="hero-slider__text">{{ slide.text }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Prev / Next arrows -->
                                        <button type="button" class="hero-slider__nav hero-slider__nav--prev"
                                            aria-label="Previous slide" @click="prevHero">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m15 5-7 7 7 7" />
                                            </svg>
                                        </button>
                                        <button type="button" class="hero-slider__nav hero-slider__nav--next"
                                            aria-label="Next slide" @click="nextHero">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m9 5 7 7-7 7" />
                                            </svg>
                                        </button>

                                        <!-- Dots -->
                                        <div class="hero-slider__dots">
                                            <button type="button" class="hero-slider__dot"
                                                v-for="(slide, index) in heroSlides"
                                                :key="'dot-' + index" :class="{ 'is-active': index === heroIndex }"
                                                :aria-label="`Go to slide ${index + 1}`" @click="goToHero(index)">
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile-only wallet info shown directly under the hero slider -->
                                <div class="col-12 mobile-wallet-bar">
                                    <div class="mobile-wallet">
                                        <div class="mobile-wallet__card">
                                            <img src="/assets/images/usdt.png" alt="USDT">
                                            <div class="mobile-wallet__info">
                                                <span class="mobile-wallet__label">USDT Balance</span>
                                                <strong class="text-truncate">{{ usdtAmount }}</strong>
                                                <span class="mobile-wallet__sub">{{ `Loan: ${loanBalance} USDT` }}</span>
                                            </div>
                                        </div>
                                        <div class="mobile-wallet__card">
                                            <img src="/assets/images/gold_coin.png" alt="OCN">
                                            <div class="mobile-wallet__info">
                                                <span class="mobile-wallet__label">OCN Token</span>
                                                <strong class="text-truncate">{{ showocntoken }}</strong>
                                                <span class="mobile-wallet__sub">{{ `C.P: ${currentprice || 0} USDT` }}</span>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                                <div class="col-xl-12 col-md-12 section-stats">
                                    <ul class="content-list">
                                        <li>
                                            <h5>{{ setting.maximum_supply_level }}</h5>
                                            <p>Max Supply</p>
                                        </li>
                                        <li>
                                            <h5>+{{ setting.total_supply_level }}</h5>
                                            <p>Total Supply</p>
                                        </li>
                                        <li>
                                            <h5>+{{ cirSupply }}</h5>
                                            <p>Circulating Supply</p>
                                        </li>
                                        <li>
                                            <h5>+{{ marketcapt || '0.00' }}</h5>
                                            <p>Market Cap</p>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-12">
                                    <section class="slider_section">
                                        <div class="slider">
                                            <div class="slide-track">
                                                <div class="slide" v-for="user in users" :key="user.username">
                                                    <h6> {{ user.username }} - {{ user.amount }} OCN </h6>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>

                                <div class="col-xl-12 col-md-12">
                                    <div class="banner-top__sale">
                                        <div class="mechine_container">

                                            <div class="mechine" v-for="v in categoryData" :key="v.id">
                                                <h4>{{ v.name }}</h4>

                                                <div class="mechine__mining">
                                                    <CountdownTimerCat :id="v.id" :image="machineImage(v)" />
                                                </div>
                                            </div>

                                        </div>

                                        <div class="sale-content">
                                            <h5>Sale Ends In</h5>
                                            <CountdownTimer :timer="17712000" />
                                        </div>

                                        <div class="group-button justify-content-center">
                                            <!-- while the timer runs, show a status line and no buy button -->

                                            <a href="#" type="button" class="btn-action-outline style-5"
                                                data-bs-toggle="offcanvas" data-bs-target="#buyToken"
                                                aria-controls="buyToken"><span>Buy Token</span></a>
                                            <nuxt-link to="/white-paper" class="btn-action-outline style-5"><span>White Paper</span></nuxt-link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================== Boost modal ================  -->
        <div class="modal fade" id="boostModal" tabindex="-1" aria-labelledby="boostModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content boost-modal">
                    <div class="boost-modal__head">
                        <span class="boost-modal__orb boost-modal__orb--a"></span>
                        <span class="boost-modal__orb boost-modal__orb--b"></span>

                        <div class="boost-modal__title">
                            <span class="boost-modal__ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2Z" />
                                </svg>
                            </span>
                            <div>
                                <h5 class="modal-title" id="boostModalLabel">Boost</h5>
                                <p>Boost your mining power</p>
                            </div>
                        </div>

                        <button type="button" class="boost-modal__close" data-bs-dismiss="modal"
                            aria-label="Close">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 6l12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>

                    <div class="modal-body boost-modal__body">
                        <div class="boost_form">
                            <div class="top_balance top">
                                <p>Shared Balance</p>
                                <h4 class="text-center"><img src="/assets/images/gold_coin.png" alt=""
                                        class="img-fluid img_g_coin"> 2500</h4>
                            </div>
                            <div class="top_balance">
                                <p>USDT Balance</p>
                                <h4 class="text-center"><img src="/assets/images/usdt.png" alt=""
                                        class="img-fluid img_g_coin"> 2500</h4>
                            </div>
                            <form action="">
                                <h5 class="boost-modal__label">Select Machine</h5>
                                <div class="select_mechine">
                                    <div class="input_group d-flex">
                                        <input type="radio" id="d_digger" name="machine" checked>
                                        <label for="d_digger">
                                            <img src="/assets/images/m1.png" alt="" class="img-fluid">
                                            <p>Dolphin Digger</p>
                                        </label>
                                    </div>
                                    <div class="input_group">
                                        <input type="radio" id="Shark" name="machine">
                                        <label for="Shark">
                                            <img src="/assets/images/m2.png" alt="" class="img-fluid">
                                            <p>Shark Driller</p>
                                        </label>
                                    </div>
                                    <div class="input_group">
                                        <input type="radio" id="Orca" name="machine">
                                        <label for="Orca">
                                            <img src="/assets/images/m3.png" alt="" class="img-fluid">
                                            <p>Orca Drillmaster</p>
                                        </label>
                                    </div>
                                    <div class="input_group">
                                        <input type="radio" id="Whale" name="machine">
                                        <label for="Whale">
                                            <img src="/assets/images/m4.png" alt="" class="img-fluid">
                                            <p>Whale Excavator</p>
                                        </label>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="boost_options">
                            <h5 class="boost-modal__label">Boosted</h5>
                            <button class="btn_boost_option" data-bs-toggle="offcanvas"
                                data-bs-target="#mininge_confirm" aria-controls="mininge_confirm">
                                <div class="m_btn_left">
                                    <img src="/assets/images/mining.png" alt="" class="img-fluid">
                                    <div>
                                        <h6>Mining</h6>
                                        <p><img src="/assets/images/usdt.png" alt="" class="img-fluid">200 ||
                                            {{ `Level ${1}` }}</p>
                                    </div>
                                </div>
                                <svg class="boost-modal__chev" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 5 7 7-7 7" />
                                </svg>
                            </button>
                            <button class="btn_boost_option" data-bs-toggle="offcanvas" data-bs-target="#bot_confirm"
                                aria-controls="bot_confirm">
                                <div class="m_btn_left">
                                    <img src="/assets/images/bot.png" alt="" class="img-fluid">
                                    <div>
                                        <h6>Bot</h6>
                                        <p><img src="/assets/images/usdt.png" alt="" class="img-fluid">200 || {{ `Level ${1}` }}
                                        </p>
                                    </div>
                                </div>
                                <svg class="boost-modal__chev" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 5 7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- mining offcanvas  -->
        <div class="offcanvas offcanvas-bottom " tabindex="-1" id="mininge_confirm"
            aria-labelledby="mininge_confirmLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mininge_confirmLabel"></h5>
                <button type="button" class="btn_close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"><i
                        class="fas fa-times"></i></button>
            </div>
            <div class="offcanvas-body small">
                <div class="confirmation_box">
                    <div class="row">
                        <div class="col-md-8 m-auto">
                            <div class="confirm_details">
                                <img src="/assets/images/mining.png" alt="" class="img-fluid message_icon">
                                <h4>Mining</h4>
                                <p>Tap to confirm your mining boost.</p>
                                <p>Tap per level reward</p>
                                <h6><img src="/assets/images/usdt.png" alt="" class="img-fluid">200</h6>
                                <button class="btn-action style-1">Got It</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bot offcanvas  -->
        <div class="offcanvas offcanvas-bottom " tabindex="-1" id="bot_confirm" aria-labelledby="bot_confirmLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mininge_confirmLabel"></h5>
                <button type="button" class="btn_close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"><i
                        class="fas fa-times"></i></button>
            </div>
            <div class="offcanvas-body small">
                <div class="confirmation_box">
                    <div class="row">
                        <div class="col-md-8 m-auto">
                            <div class="confirm_details">
                                <img src="/assets/images/bot.png" alt="" class="img-fluid message_icon">
                                <h4>Bot</h4>
                                <p>Tap to confirm your mining boost.</p>
                                <p>Tap per level reward</p>
                                <h6><img src="/assets/images/usdt.png" alt="" class="img-fluid">200</h6>
                                <button class="btn-action style-1">Got It</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- buy token offcanvas  -->
        <div class="offcanvas offcanvas-bottom buy_popup buy-sheet" tabindex="-1" id="buyToken"
            aria-labelledby="buyTokenLabel">
            <div class="offcanvas-header buy-sheet__head">
                <span class="buy-sheet__orb buy-sheet__orb--a"></span>
                <span class="buy-sheet__orb buy-sheet__orb--b"></span>

                <div class="buy-sheet__title">
                    <span class="buy-sheet__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.6" />
                            <path d="M12 7.4v9.2M9 9.4h6M9 12.4h6" />
                        </svg>
                    </span>
                    <div>
                        <h5 class="offcanvas-title" id="buyTokenLabel">Buy Token</h5>
                        <p>Purchase OCN with your USDT balance</p>
                    </div>
                </div>

                <button type="button" class="buy-sheet__close" data-bs-dismiss="offcanvas" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
            <div class="offcanvas-body small buy-sheet__body">
                <div class="confirmation_box">
                    <div class="row">
                        <div class="col-md-6 m-auto">
                            <div class="confirm_details">
                                <div class="top_balance top buy-sheet__balance">
                                    <p>USDT Balance</p>
                                    <h4 class="text-center"><img src="/assets/images/usdt.png" alt=""
                                            class="img-fluid img_g_coin"> {{ usdtAmount }}
                                    </h4>
                                    <center class="text-danger"> {{ errorinput }}</center>
                                </div>
                                <form @submit.prevent="sendrequest()" id="formrest" class="but_token_form">
                                    <div class="buy-sheet__field">
                                        <label for="buy-usdt">USDT <span>min purchase amount: 20 USDT</span> </label>
                                        <div class="input_group">
                                            <input type="text" id="buy-usdt" class="form-control" placeholder="00.00"
                                                v-model="usdtAmt" @keypress="isNumber($event)"
                                                @keyup="calcuatedtoken">
                                            <img src="/assets/images/usdt.png" alt="" class="img-fluid img_g_coin">
                                        </div>
                                        <span class="text-danger" v-if="errors.usdt_amount">{{ errors.usdt_amount[0]
                                            }}</span>
                                    </div>
                                    <div class="buy-sheet__field">
                                        <h6>You will get </h6>
                                        <div class="input_group">
                                            <input type="text" class="form-control" disabled placeholder="00.00"
                                                v-model="get_token">
                                            <img src="/assets/images/gold_coin.png" alt="" class="img-fluid">
                                        </div>
                                        <span class="text-danger" v-if="errors.get_token">{{ errors.get_token[0]
                                            }}</span>
                                    </div>
                                    <button class="btn-action style-1 buy-sheet__submit" id="submit-button">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12.5 4.5 4.5L19 7" />
                                        </svg>
                                        Confirm
                                    </button>
                                    <p class="buy-sheet__note text-center my-2">The estimated value of your purchased
                                        Ocean (OCN) coin after the launch is estimated to be <strong>125 USDT</strong>.
                                    </p>
                                </form>
                                <div class="refer_members latest_buy text-start buy-sheet__latest">
                                    <h6>Latest purchase</h6>
                                    <ul>
                                        <li v-for="user in users.slice(0, 12)" :key="user.username">
                                            <strong>@{{ user.username }} buy {{ user.amount }} OCN</strong>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Welcome Bonus popup (shown once per user) -->
        <div class="wb-modal-backdrop" v-if="bonusModalOpen" @click="closeWelcomeBonus">
            <div class="wb-modal" @click.stop>
                <button type="button" class="wb-modal__close" aria-label="Close" @click="closeWelcomeBonus">&times;</button>
                <div class="wb-card" :class="{ 'wb-card--claimed': bonus && bonus.claimed }">
                    <div class="wb-card__body">
                        <span class="wb-card__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 12v9H4v-9" />
                                <path d="M2 7h20v5H2z" />
                                <path d="M12 22V7" />
                                <path d="M12 7S9.5 2.5 7 4.5 9.5 7 12 7Z" />
                                <path d="M12 7s2.5-4.5 5-2.5S14.5 7 12 7Z" />
                            </svg>
                        </span>

                        <div class="wb-card__copy">
                            <template v-if="!bonus.claimed">
                                <span class="wb-card__eyebrow">Welcome Bonus</span>
                                <h5 class="wb-card__title">Congratulations!</h5>
                                <p class="wb-card__text">Claim your FREE Mining Machine worth
                                    <strong>10 USDT</strong> for <strong>30 Days</strong>.</p>
                            </template>
                            <template v-else>
                                <span class="wb-card__eyebrow wb-card__eyebrow--ok">Welcome Bonus
                                    Activated</span>
                                <h5 class="wb-card__title">{{ bonusMachineName }} is live</h5>
                                <p class="wb-card__text" v-if="bonusRentalActive">
                                    Active until <strong>{{ bonusExpiry }}</strong> — every mined
                                    reward is yours to claim.
                                </p>
                                <p class="wb-card__text" v-else>
                                    This free rental ended on <strong>{{ bonusExpiry }}</strong>.
                                </p>
                            </template>
                        </div>

                        <div class="wb-card__action">
                            <button v-if="!bonus.claimed" type="button"
                                class="btn-action style-1 wb-card__btn" :disabled="bonusActivating"
                                @click="activateWelcomeBonus">
                                {{ bonusActivating ? 'Activating...' : 'Activate Now' }}
                            </button>
                            <nuxt-link v-else to="/dashboard/my-mining"
                                class="btn-action-outline style-5 wb-card__btn" @click="closeWelcomeBonus">
                                <span>View Mining</span>
                            </nuxt-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import { useRandomUsers } from '@/compositions/useRandomUsers';
const { users } = useRandomUsers();
import { useRouter } from 'vue-router';
import Swal from "sweetalert2";
const router = useRouter();
const apiOrigin = (() => {
    const base = axios.defaults.baseURL || '';
    return base.replace(/\/api\/?$/, '');
})();
const loading = ref(false);
// true after the token sale countdown reaches zero
const saleEnded = ref(false);

definePageMeta({
    middleware: 'is-logged-out',
})
const categoryData = ref([]);
const configs = reactive({});

const machineImage = (v) => {
    const image = v && v.image;
    if (image) {
        if (/^https?:\/\//i.test(image)) return image;
        return apiOrigin + (image.startsWith('/') ? image : '/' + image);
    }
    const id = Number(v && v.id);
    if (id >= 1 && id <= 4) return `/assets/images/${id}.png`;
    return '/assets/images/mining.png';
};

// Full-width hero slider slides — loaded dynamically from the API,
// falling back to these defaults if the request fails or returns nothing.
const defaultHeroSlides = [
    {
        badge: 'Bitcoin Network',
        title: 'Mine Bitcoin, Earn Every Day',
        text: 'Power up your rig and start earning OCN rewards with the world’s most trusted cryptocurrency.',
        image: 'https://images.unsplash.com/photo-1621761191319-c6fb62004040?w=1600&q=80',
    },
    {
        badge: 'Crypto Trading',
        title: 'Trade Smart With Live Markets',
        text: 'Follow real-time crypto prices and grow your portfolio with OceanTradeAI.',
        image: 'https://images.unsplash.com/photo-1640340434855-6084b1f4901c?w=1600&q=80',
    },
    {
        badge: 'Ethereum & Altcoins',
        title: 'Earn Rewards Across Chains',
        text: 'Boost your mining power and unlock rewards across Ethereum and leading altcoins.',
        image: 'https://images.unsplash.com/photo-1605792657660-596af9009e82?w=1600&q=80',
    },
    {
        badge: 'Blockchain Future',
        title: 'The Future Of Digital Assets',
        text: 'Join thousands of miners building wealth on a secure, transparent blockchain.',
        image: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=1600&q=80',
    },
];
const heroSlides = ref([...defaultHeroSlides]);

const loadHeroSlides = async () => {
    try {
        const response = await axios.get('/mining/hero-slides');
        const slides = Array.isArray(response.data?.data) ? response.data.data : [];
        if (slides.length) {
            heroSlides.value = slides.map((slide) => ({
                ...slide,
                image: slide.image
                    ? (/^https?:\/\//i.test(slide.image)
                        ? slide.image
                        : apiOrigin + (slide.image.startsWith('/') ? slide.image : '/' + slide.image))
                    : '',
            }));
            heroIndex.value = 0;
        }
    } catch (error) {
        console.error('Error fetching hero slides:', error);
    }
};

const heroIndex = ref(0);
let heroTimer = null;

const nextHero = () => {
    heroIndex.value = (heroIndex.value + 1) % heroSlides.value.length;
};

const prevHero = () => {
    heroIndex.value =
        (heroIndex.value - 1 + heroSlides.value.length) % heroSlides.value.length;
};

const goToHero = (index) => {
    heroIndex.value = index;
};

const startHero = () => {
    stopHero();
    heroTimer = setInterval(nextHero, 5000);
};

const stopHero = () => {
    if (heroTimer) {
        clearInterval(heroTimer);
        heroTimer = null;
    }
};

const pauseHero = () => stopHero();
const playHero = () => startHero();

// Swipe support on touch devices
let heroTouchX = null;
const onHeroTouchStart = (e) => {
    heroTouchX = e.changedTouches[0].clientX;
};
const onHeroTouchEnd = (e) => {
    if (heroTouchX === null) return;
    const diff = e.changedTouches[0].clientX - heroTouchX;
    if (Math.abs(diff) > 45) {
        diff < 0 ? nextHero() : prevHero();
    }
    heroTouchX = null;
};

const notifyMsg = ref("");
const usdtAmount = ref(0);
const showocntoken = ref(0);
const loanBalance = ref(0);
const usdtAmt = ref(null);
const get_token = ref(null);
const currentprice = ref(null);
const errorinput = ref(null);
const setting = ref({ maximum_supply_level: '', total_supply_level: '' });
const cirSupply = ref('0');
const marketcapt = ref('0.00');
const errors = ref([]);


const sendrequest = () => {

    const amount = parseFloat(usdtAmt.value);
    if (!Number.isFinite(amount) || amount < 20) {
        errorinput.value = "Minimum purchase amount is 20 USDT.";
        return;
    }

    const submitButton = document.getElementById("submit-button");
    submitButton.disabled = true; // Disable the button to prevent double-click

    const formData = new FormData();
    formData.append("usdt_amount", usdtAmt.value);
    formData.append("current_price", currentprice.value);
    formData.append("get_token", get_token.value);
    const headers = {
        "Content-Type": "multipart/form-data",
    };
    axios
        .post("/trading/buyocnToken", formData, { headers })
        .then((res) => {
            document.getElementById("formrest").reset();
            success_noti();
            router.push("/dashboard/wallet");
        })
        .catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;
                console.log("errors " + error.response.data.errors.usdt_amount);
                errorinput.value = error.response.data.errors.usdt_amount?.[0] || 'Please check the amount.';
            } else {
                // Handle other types of errors here errorinput
                console.error("An error occurred:", error);
            }
        })
        .finally(() => {
            submitButton.disabled = false; // Re-enable the button
        });
};


const calcuatedtoken = () => {

    const inputUsdtAmount = parseFloat(usdtAmt.value);
    const cprices = parseFloat(currentprice.value);

    // Price not loaded yet (or zero): do not divide by it
    if (!Number.isFinite(cprices) || cprices <= 0) {
        errorinput.value = "Price is not ready yet. Please wait a moment.";
        get_token.value = '';
        return;
    }

    if (Number.isFinite(inputUsdtAmount) && inputUsdtAmount > 0) {
        const gettokens = (inputUsdtAmount / cprices).toFixed(2);
        get_token.value = gettokens;
        errorinput.value = "";

        console.log("current prices: ", cprices);
        console.log("gettokens: ", gettokens);
    } else {
        errorinput.value = "USDT amount must be greater than zero.";
        //error_noti("USDT amount must be greater than zero.");
        get_token.value = ''; // Clear the token value
        console.log("Invalid USDT amount: ", inputUsdtAmount);
    }

}

const getCurrentPrices = async () => {
    try {
        localStorage.removeItem('miningMarketcaptCache');
        const cached = localStorage.getItem('miningMarketcaptCacheV2');
        if (cached && Number.isFinite(parseFloat(cached))) {
            marketcapt.value = cached;
        } else {
            localStorage.removeItem('miningMarketcaptCacheV2');
        }
        const response = await axios.get("/trading/getCurrentPrice");
        currentprice.value = response.data.current_price;

        const cp = parseFloat(response.data.current_price) || 0;
        const cs = parseFloat(cirSupply.value) || 0;
        const result = cp * cs;
        marketcapt.value = Number.isFinite(result) ? result.toFixed(2) : '0.00';
        try { localStorage.setItem('miningMarketcaptCacheV2', marketcapt.value); } catch (e) {}

        console.log("=================CP:" + cp);
        console.log("=================CS:" + cs);


    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

const isNumber = ($event) => {
    let keyCode = $event.keyCode ? $event.keyCode : $event.which;
    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) {
        // 46 is dot
        $event.preventDefault();
    }
};

const machineConfig = (v) => (v && v.id) ? (configs[v.id] || null) : null;

const loadConfigs = async (list) => {
    const items = Array.isArray(list) ? list : [];
    const ids = [...new Set(items.map((v) => v && v.id).filter(Boolean))];
    await Promise.all(
        ids.filter((id) => !(id in configs)).map(async (id) => {
            try {
                const res = await axios.get(`/category/minningCategoryrow/${id}`);
                configs[id] = res.data?.data || null;
            } catch (e) {
                configs[id] = null;
            }
        })
    );
};

const packagesFor = (v) => {
    const cfg = machineConfig(v);
    const list = Array.isArray(cfg?.rental_packages) ? cfg.rental_packages : (Array.isArray(cfg?.packages) ? cfg.packages : []);
    return list.filter((p) => p && (p.status === undefined || Number(p.status) !== 0));
};

const formatAmount = (value) => {
    const n = Number(value);
    if (!Number.isFinite(n)) return '0';
    return String(parseFloat(n.toFixed(8)));
};

const fetchData = async () => {
    loading.value = true;
    try {
        try {
            const response = await axios.get('/category/allMiningCategoryes', {
                params: { page: 1, pageSize: 100, selectedFilter: 1 },
            });
            categoryData.value = Array.isArray(response.data?.data) ? response.data.data : [];
        } catch (machinesError) {
            console.error('Error fetching mining machines:', machinesError);
            try {
                const response = await axios.get('/category/getMiningMainCategorys');
                categoryData.value = Array.isArray(response.data?.data) ? response.data.data : [];
            } catch (e) {
                console.error('Error fetching legacy mining categories:', e);
            }
        }
        // Load machine configs in the background so the page renders sooner.
        loadConfigs(categoryData.value).catch(() => {});
    } catch (error) {
        console.error('Error fetching mining machines:', error);
    } finally {
        loading.value = false;
    }
};

const getcsupply = async () => {
    try {
        localStorage.removeItem('miningCirSupplyCache');
        const cached = localStorage.getItem('miningCirSupplyCacheV2');
        if (cached) cirSupply.value = cached;
        const response = await axios.get("/trading/cerculatingSupply");
        if (response.data && response.data.csupply !== undefined && response.data.csupply !== null) {
            cirSupply.value = response.data.csupply;
            try { localStorage.setItem('miningCirSupplyCacheV2', cirSupply.value); } catch (e) {}
            if (currentprice.value) {
                const cs = parseFloat(cirSupply.value) || 0;
                const result = parseFloat(currentprice.value) * cs;
                marketcapt.value = Number.isFinite(result) ? result.toFixed(2) : '0.00';
            }
        }
    } catch (error) {
        console.error("Error fetching data:", error);
    }
}

const presetting = async () => {
    try {
        localStorage.removeItem('miningSettingCache');
        const cached = localStorage.getItem('miningSettingCacheV2');
        if (cached) {
            try { setting.value = JSON.parse(cached); } catch (e) {}
        }
        const response = await axios.get("/trading/getSetting");
        if (response.data && response.data.data && response.data.data.maximum_supply_level !== undefined && response.data.data.maximum_supply_level !== null) {
            setting.value = response.data.data;
            try { localStorage.setItem('miningSettingCacheV2', JSON.stringify(response.data.data)); } catch (e) {}
        }
    } catch (error) {
        console.error("Error fetching data:", error);
    }
}

const getWalletUsdtAmount = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/deposit/getDepositfetchdata");
        usdtAmount.value = response.data.depositAmount;

    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const getOcnToken = async () => {
    try {
        const response = await axios.get("/trading/getToken");
        showocntoken.value = response.data.ocntoken;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

const getLoanBalance = async () => {
    try {
        const response = await axios.get("/loan/getAdminSendingLoan");
        loanBalance.value = response.data.loanBalance;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

/* ---------------------------------------------------------------------------
   Welcome bonus — free 10 USDT machine for 30 days, claimable once per user.
   GET  /mining/welcome-bonus  -> { claimed, package, rental }
   POST /mining/welcome-bonus  -> activates it (409 when already claimed)
--------------------------------------------------------------------------- */
const bonus = ref(null);
const bonusLoaded = ref(false);
const bonusActivating = ref(false);
const bonusModalOpen = ref(false);

const localWelcomeBonusShown = () => {
    try { return localStorage.getItem('miningWelcomeBonusShownV2') === '1'; } catch (e) { return false; }
};

// Capture the local flag once when the page loads. Removing the flag later
// (after 10 seconds) must not make the card/alert appear on this visit.
const initialLocalShown = ref(localWelcomeBonusShown());

const bonusVisible = computed(() => {
    if (!bonusLoaded.value || !bonus.value) return false;
    // Permanently hidden once it has been shown/claimed for this user.
    if (bonus.value.shown === true || localWelcomeBonusShown()) return false;
    // Show the card on the first visit whenever bonus data is available.
    return true;
});

const shownMarkRequested = ref(false);

// Persist the one-time display so the card never appears again for this user,
// even on another device or browser. The flag is stored in the database.
const markWelcomeBonusShown = () => {
    bonusModalOpen.value = false;
    if (shownMarkRequested.value) return;
    if (!bonus.value || bonus.value.shown === true) return;
    shownMarkRequested.value = true;
    initialLocalShown.value = true;
    try { localStorage.setItem('miningWelcomeBonusShownV2', '1'); } catch (e) {}
    axios.post('/mining/welcome-bonus/shown').catch(() => {
        shownMarkRequested.value = false;
    });
};

const closeWelcomeBonus = () => {
    bonusModalOpen.value = false;
    markWelcomeBonusShown();
};

const bonusMachineName = computed(() => {
    const bonusRental = bonus.value && bonus.value.rental;
    if (bonusRental && bonusRental.machine && bonusRental.machine.name) return bonusRental.machine.name;
    const pkg = bonus.value && bonus.value.package;
    if (pkg && pkg.machine && pkg.machine.name) return pkg.machine.name;
    return 'Mining Machine';
});

const bonusExpiry = computed(() => {
    const bonusRental = bonus.value && bonus.value.rental;
    const raw = bonusRental ? bonusRental.expires_at : null;
    if (!raw) return '';
    const date = new Date(raw);
    if (Number.isNaN(date.getTime())) return '';
    return date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
});

const bonusRentalActive = computed(() => {
    const bonusRental = bonus.value && bonus.value.rental;
    return !!(bonusRental && bonusRental.is_active);
});

const loadWelcomeBonus = async () => {
    try {
        const response = await axios.get('/mining/welcome-bonus');
        bonus.value = response.data;
    } catch (error) {
        // The bonus card is optional — never let it break the mining page.
        console.error('Error fetching welcome bonus status:', error);
        bonus.value = null;
    } finally {
        bonusLoaded.value = true;
        const shouldShow = !!(bonus.value && bonus.value.shown !== true);
        if (shouldShow) {
            bonusModalOpen.value = true;
        }
    }
};

const activateWelcomeBonus = async () => {
    if (bonusActivating.value) return;
    bonusActivating.value = true;
    try {
        await axios.post('/mining/welcome-bonus');
        await loadWelcomeBonus();
        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: 'top-end',
        //     showConfirmButton: false,
        //     timer: 3500,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     },
        // });
        // Toast.fire({
        //     icon: 'success',
        //     title: 'Welcome bonus activated! Your free mining machine is active for 30 days.',
        // });
    } catch (error) {
        if (error.response && error.response.status === 409) {
            // Someone already claimed it — refresh to show the active state.
            await loadWelcomeBonus();
        } else {
            error_noti(error.response?.data?.message ||
                'Could not activate the welcome bonus. Please try again.');
        }
    } finally {
        bonusActivating.value = false;
    }
};

const error_noti = (msgtitle) => {
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: msgtitle,
        // footer: '<a href="#">Why do I have this issue?</a>'
    });
};


const success_noti = () => {
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        },
    });
    Toast.fire({
        icon: "success",
        title: "Successfully send your request.",
    });
};


onMounted(() => {
    getcsupply();
    getCurrentPrices();
    getWalletUsdtAmount();
    getOcnToken();
    getLoanBalance();
    presetting();
    fetchData();
    loadWelcomeBonus();
    loadHeroSlides();
    startHero();
});

onUnmounted(() => {
    stopHero();
});

</script>
<style scoped>
.mining-loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 40px 0;
  width: 100%;
}

.mining-loading-text {
  margin: 0;
  font-size: 14px;
  font-weight: 600;
  background: linear-gradient(90deg, #f54097, #c004de, #3f26d9, #14d2c8, #ffd166, #f54097);
  background-size: 300% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: mining-text-shine 3s linear infinite;
}

@keyframes mining-text-shine {
  to { background-position: -300% 0; }
}

/* Colourful rings, turning around the OCN text */
.mining-loader {
  position: relative;
  width: 84px;
  height: 84px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.mining-loader-ring {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: conic-gradient(from 0deg, #f54097, #c004de, #3f26d9, #14d2c8, #ffd166, #f54097);
  -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 7px), #000 calc(100% - 7px));
  mask: radial-gradient(farthest-side, transparent calc(100% - 7px), #000 calc(100% - 7px));
  animation: mining-spin 1.1s linear infinite;
  filter: drop-shadow(0 0 10px rgba(192, 4, 222, 0.55));
}

.mining-loader-core {
  width: 54px;
  height: 54px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.5px;
  color: #fff;
  background: radial-gradient(circle at 30% 20%, rgba(245, 64, 151, 0.9), rgba(63, 38, 217, 0.9));
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 0 22px rgba(192, 4, 222, 0.55);
  animation: mining-pulse 1.6s ease-in-out infinite;
}

@keyframes mining-spin {
  to { transform: rotate(360deg); }
}

@keyframes mining-pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.08); }
}

.sale-status {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  min-height: 44px;
  padding: 0 18px;
  color: #c004de;
  font-size: 14px;
  font-weight: 500;
}

/* Buttons row: centered on every device */
.mining-page .group-button {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center !important;
  gap: 12px;
  width: 100%;
  margin: 0 auto !important;
  padding-bottom: 50px;
  text-align: center;
}

.mining-page .group-button>a,
.mining-page .group-button>span {
  margin: 0;
}

/* White paper button and sale status: sit 50px lower */
.mining-page .group-button .btn-action-outline.style-5,
.mining-page .group-button .sale-status {
  position: relative;
  top: 50px;
}

@media (max-width: 767.98px) {
  .mining-page .group-button {
    padding-bottom: 0;
  }

  .mining-page .group-button .btn-action-outline.style-5,
  .mining-page .group-button .sale-status {
    top: 0;
  }

  /* Phone: one button per line, each one centered */
  .mining-page .group-button>a,
  .mining-page .group-button>span {
    width: 100%;
    justify-content: center;
  }
}

.mining-progress {
  width: 220px;
  height: 7px;
  background: rgba(255, 255, 255, 0.12);
  border-radius: 99px;
  overflow: hidden;
}

.mining-progress-bar {
  width: 40%;
  height: 100%;
  border-radius: 99px;
  background: linear-gradient(90deg, #f54097, #c004de, #3f26d9, #14d2c8, #ffd166, #f54097);
  background-size: 300% 100%;
  animation: mining-progress 1.2s ease-in-out infinite, mining-bar-shine 2s linear infinite;
}

@keyframes mining-progress {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(350%); }
}

@keyframes mining-bar-shine {
  to { background-position: -300% 0; }
}

/* Full-width design */
.dashboard.mining-page .dashboard__main {
  max-width: none;
  margin: 0;
}

/* ---------- Supply / market cap stats ---------- */
.mining-page .banner .content-list {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
  margin: 0 0 16px;
  padding: 0;
  list-style: none;
}

.mining-page .banner .content-list li {
  position: relative;
  overflow: hidden;
  margin: 0;
  padding: 18px 18px 16px;
  border: 1px solid rgba(11, 26, 51, 0.08);
  border-radius: 14px;
  background: #ffffff;
  box-shadow: 0 12px 26px -24px rgba(11, 26, 51, 0.9);
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.mining-page .banner .content-list li::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 3px;
  background: linear-gradient(90deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
}

.mining-page .banner .content-list li::after {
  display: none;
}

.mining-page .banner .content-list li:hover {
  transform: translateY(-3px);
  border-color: rgba(192, 4, 222, 0.32);
  box-shadow: 0 18px 34px -22px rgba(192, 4, 222, 0.55);
}

.mining-page .banner .content-list li h5 {
  margin: 0 0 6px;
  color: #101a2b;
  font-size: 20px;
  font-weight: 700;
  line-height: 1.2;
  letter-spacing: -0.02em;
  word-break: break-word;
}

.mining-page .banner .content-list li p {
  margin: 0;
  color: #67738a;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.08em;
  line-height: 1.3;
  text-transform: uppercase;
}

@media (max-width: 991.98px) {
  .mining-page .banner .content-list {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 575.98px) {
  .mining-page .banner .content-list {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
  }

  .mining-page .banner .content-list li {
    padding: 14px 12px;
    border-radius: 12px;
  }

  .mining-page .banner .content-list li h5 {
    font-size: 15px;
  }

  .mining-page .banner .content-list li p {
    font-size: 10px;
  }
}

/* ---------- Full-width responsive cryptocurrency hero slider ---------- */
.hero-slider {
  position: relative;
  width: 100%;
  margin: 0 0 18px;
  overflow: hidden;
  border: 1px solid rgba(192, 4, 222, 0.4);
  border-radius: 22px;
  background: #0d0616;
  box-shadow:
    0 34px 70px -34px rgba(192, 4, 222, 0.95),
    0 0 0 4px rgba(192, 4, 222, 0.08),
    inset 0 1px 0 rgba(255, 255, 255, 0.22);
  isolation: isolate;
}

/* colorful top accent line */
.hero-slider::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  z-index: 4;
  width: 100%;
  height: 4px;
  background: linear-gradient(90deg, #f54097, #c004de 30%, #3f26d9 60%, #14d2c8 85%, #ffd166);
  pointer-events: none;
}

.hero-slider__viewport {
  width: 100%;
  overflow: hidden;
}

.hero-slider__track {
  display: flex;
  width: 100%;
  transition: transform 0.7s cubic-bezier(0.65, 0.05, 0.36, 1);
  will-change: transform;
}

.hero-slider__slide {
  position: relative;
  flex: 0 0 100%;
  width: 100%;
  height: 430px;
  overflow: hidden;
}

.hero-slider__img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  transform: scale(1.04);
  transition: transform 7s ease-out;
}

.hero-slider__slide.is-active .hero-slider__img {
  transform: scale(1);
}

.hero-slider__overlay {
  /* Clear, vivid images — only a soft glow behind the text for readability */
  position: absolute;
  inset: 0;
  background:
    radial-gradient(75% 90% at 12% 85%, rgba(10, 4, 20, 0.78) 0%, rgba(10, 4, 20, 0.32) 45%, transparent 72%),
    linear-gradient(0deg, rgba(10, 4, 20, 0.45) 0%, transparent 38%);
  z-index: 1;
  pointer-events: none;
}

.hero-slider__content {
  position: absolute;
  left: 0;
  bottom: 0;
  z-index: 2;
  max-width: 620px;
  padding: 0 48px 56px;
}

.hero-slider__badge {
  display: inline-block;
  margin-bottom: 14px;
  padding: 7px 18px;
  border: 1px solid rgba(255, 255, 255, 0.55);
  border-radius: 999px;
  background: linear-gradient(90deg, #f54097, #c004de 55%, #3f26d9);
  box-shadow: 0 10px 26px -12px rgba(192, 4, 222, 0.95);
  color: #ffffff;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.hero-slider__title {
  margin: 0 0 10px;
  color: #ffffff;
  font-size: 42px;
  font-weight: 800;
  line-height: 1.14;
  letter-spacing: -0.02em;
  text-shadow:
    0 2px 0 rgba(0, 0, 0, 0.35),
    0 14px 40px rgba(192, 4, 222, 0.55),
    0 4px 22px rgba(0, 0, 0, 0.6);
}

.hero-slider__text {
  margin: 0 0 22px;
  color: rgba(255, 255, 255, 0.92);
  font-size: 15px;
  font-weight: 500;
  line-height: 1.6;
  max-width: 520px;
  text-shadow: 0 2px 14px rgba(0, 0, 0, 0.75);
}

.hero-slider__cta {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 32px;
  border: 1px solid rgba(255, 255, 255, 0.5);
  border-radius: 999px;
  background: linear-gradient(90deg, #f54097, #c004de 55%, #3f26d9);
  background-size: 160% 100%;
  color: #ffffff !important;
  font-size: 15px;
  font-weight: 700;
  letter-spacing: 0.02em;
  box-shadow:
    0 18px 40px -16px rgba(192, 4, 222, 0.95),
    inset 0 1px 0 rgba(255, 255, 255, 0.4);
  transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
    background-position 0.45s ease, box-shadow 0.35s ease;
}

.hero-slider__cta span {
  color: #ffffff;
}

.hero-slider__cta:hover {
  transform: translateY(-3px) scale(1.03);
  background-position: 100% 0;
  box-shadow:
    0 24px 50px -16px rgba(192, 4, 222, 1),
    inset 0 1px 0 rgba(255, 255, 255, 0.55);
  color: #ffffff !important;
}

.hero-slider__cta:active {
  transform: scale(0.97);
}

/* Prev / Next arrows */
.hero-slider__nav {
  position: absolute;
  top: 50%;
  z-index: 3;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  padding: 0;
  border: 1.5px solid rgba(255, 255, 255, 0.75);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.16);
  -webkit-backdrop-filter: blur(14px) saturate(150%);
  backdrop-filter: blur(14px) saturate(150%);
  color: #ffffff;
  cursor: pointer;
  transform: translateY(-50%);
  box-shadow: 0 12px 30px -14px rgba(0, 0, 0, 0.85);
  transition: background 0.3s ease, transform 0.3s ease, border-color 0.3s ease,
    box-shadow 0.3s ease;
}

.hero-slider__nav:hover {
  background: linear-gradient(90deg, #f54097, #c004de 60%, #3f26d9);
  border-color: rgba(255, 255, 255, 0.95);
  transform: translateY(-50%) scale(1.08);
  box-shadow: 0 16px 34px -12px rgba(192, 4, 222, 1);
}

.hero-slider__nav:active {
  transform: translateY(-50%) scale(0.94);
}

.hero-slider__nav svg {
  width: 22px;
  height: 22px;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.45));
}

.hero-slider__nav--prev {
  left: 18px;
}

.hero-slider__nav--next {
  right: 18px;
}

/* Dots */
.hero-slider__dots {
  position: absolute;
  left: 50%;
  bottom: 18px;
  z-index: 3;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 14px;
  border: 1px solid rgba(255, 255, 255, 0.35);
  border-radius: 999px;
  background: rgba(13, 6, 22, 0.4);
  -webkit-backdrop-filter: blur(12px);
  backdrop-filter: blur(12px);
  transform: translateX(-50%);
}

.hero-slider__dot {
  width: 9px;
  height: 9px;
  padding: 0;
  border: none;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.55);
  cursor: pointer;
  transition: width 0.35s ease, background 0.35s ease, box-shadow 0.35s ease;
}

.hero-slider__dot.is-active {
  width: 32px;
  background: linear-gradient(90deg, #f54097, #c004de, #3f26d9);
  box-shadow: 0 0 14px rgba(192, 4, 222, 0.95);
}

/* ---- Tablet ---- */
@media (max-width: 991.98px) {
  .hero-slider {
    border-radius: 18px;
    margin-bottom: 16px;
  }

  .hero-slider__slide {
    height: 340px;
  }

  .hero-slider__content {
    max-width: 78%;
    padding: 0 40px 48px;
  }

  .hero-slider__title {
    font-size: 30px;
  }

  .hero-slider__text {
    font-size: 14px;
    margin-bottom: 16px;
  }

  .hero-slider__nav {
    width: 40px;
    height: 40px;
  }

  .hero-slider__nav--prev {
    left: 10px;
  }

  .hero-slider__nav--next {
    right: 10px;
  }
}

/* ---- Phone ---- */
@media (max-width: 767.98px) {
  .hero-slider {
    margin-bottom: 10px;
  }

  .hero-slider__slide {
    height: 230px;
  }
}

@media (max-width: 575.98px) {
  .hero-slider {
    border-radius: 14px;
    margin-bottom: 10px;
  }

  .hero-slider__slide {
    height: 190px;
  }

  .hero-slider__overlay {
    background:
      radial-gradient(90% 85% at 30% 90%, rgba(10, 4, 20, 0.8) 0%, rgba(10, 4, 20, 0.35) 50%, transparent 78%),
      linear-gradient(0deg, rgba(10, 4, 20, 0.5) 0%, transparent 45%);
  }

  .hero-slider__content {
    max-width: 100%;
    padding: 0 16px 34px;
  }

  .hero-slider__badge {
    margin-bottom: 8px;
    padding: 4px 12px;
    font-size: 9px;
    letter-spacing: 0.1em;
  }

  .hero-slider__title {
    font-size: 21px;
    margin-bottom: 6px;
  }

  .hero-slider__text {
    font-size: 12px;
    line-height: 1.5;
    margin-bottom: 12px;
    /* keep the copy short on small screens */
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .hero-slider__cta {
    padding: 11px 22px;
    font-size: 13px;
  }

  /* Arrows become smaller, dots stay tappable */
  .hero-slider__nav {
    width: 32px;
    height: 32px;
  }

  .hero-slider__nav svg {
    width: 16px;
    height: 16px;
  }

  .hero-slider__nav--prev {
    left: 6px;
  }

  .hero-slider__nav--next {
    right: 6px;
  }

  .hero-slider__dots {
    bottom: 8px;
    gap: 6px;
  }

  .hero-slider__dot {
    width: 8px;
    height: 8px;
  }

  .hero-slider__dot.is-active {
    width: 22px;
  }
}

/* ---- Extra small phones ---- */
@media (max-width: 380px) {
  .hero-slider__slide {
    height: 165px;
  }

  .hero-slider__title {
    font-size: 18px;
  }

  .hero-slider__text {
    display: none;
  }
}

/* Respect users who prefer reduced motion */
@media (prefers-reduced-motion: reduce) {
  .hero-slider__track,
  .hero-slider__img,
  .hero-slider__dot,
  .hero-slider__nav {
    transition: none;
  }

  .hero-slider__img {
    transform: none;
  }
}
</style>

<style scoped>
/* Mobile: machines stack in a single column */
@media (max-width: 767.98px) {
  .dashboard.mining-page .mechine_container {
    grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
    gap: 12px !important;
  }
}

</style>

<style scoped>
.dashboard .dashboard__content .dashboard__main .banner .banner-top__sale {
  padding-top: 4px;
}
/* ============================================================
   iOS-style visual refresh
   Frosted glass, large radii, soft shadows, spring motion.
   Scoped to .ios-page (page root) so no other page is affected.
   ============================================================ */
.ios-page {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* ---------- Buttons: iOS pills with spring interaction ---------- */
.ios-page .btn-action,
.ios-page .btn-action.style-2 {
    padding: 15px 30px;
    border-radius: 999px;
    transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.35s ease, filter 0.35s ease;
}

.ios-page .btn-action:hover,
.ios-page .btn-action.style-2:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 16px 36px -14px rgba(192, 4, 222, 0.9);
    filter: brightness(1.06);
}

.ios-page .btn-action:active,
.ios-page .btn-action.style-2:active {
    transform: scale(0.97);
    box-shadow: 0 8px 20px -12px rgba(192, 4, 222, 0.8);
}

/* ---------- Hero ---------- */
.ios-page .banner-top.style-2 .banner-top__sale>img {
    filter: drop-shadow(0 34px 55px rgba(192, 4, 222, 0.3));
}

.ios-page .banner-top.style-2 .banner-top__sale .sale-content {
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 26px;
    background:
        radial-gradient(120% 120% at 0% 0%, rgba(192, 4, 222, 0.18), transparent 62%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.025));
    -webkit-backdrop-filter: blur(24px) saturate(160%);
    backdrop-filter: blur(24px) saturate(160%);
    box-shadow:
        0 30px 60px -34px rgba(192, 4, 222, 0.8),
        inset 0 1px 0 rgba(255, 255, 255, 0.16);
}

/* Stats become frosted iOS tiles */
.ios-page .banner-top.style-2 .banner-top__content .content-list {
    gap: 12px;
}

.ios-page .banner-top.style-2 .banner-top__content .content-list li {
    flex: 1 1 0;
    padding: 18px 16px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 20px;
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
    -webkit-backdrop-filter: blur(18px) saturate(150%);
    backdrop-filter: blur(18px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 18px 36px -28px rgba(0, 0, 0, 0.85);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.3s ease;
}

.ios-page .banner-top.style-2 .banner-top__content .content-list li:hover {
    transform: translateY(-4px);
    border-color: rgba(192, 4, 222, 0.35);
}

.ios-page .banner-top.style-2 .banner-top__content .content-list li::after {
    display: none;
}

/* ---------- Feature boxes: frosted glass cards ---------- */
.ios-page .about.style-2 .about__content .tf-box .box-icon {
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 22px;
    background:
        radial-gradient(120% 120% at 12% 8%, rgba(192, 4, 222, 0.22), transparent 60%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(20px) saturate(150%);
    backdrop-filter: blur(20px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 24px 46px -32px rgba(0, 0, 0, 0.9);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
        border-color 0.3s ease, box-shadow 0.3s ease;
}

.ios-page .about.style-2 .about__content .tf-box .box-icon:hover {
    transform: translateY(-6px) scale(1.02);
    border-color: rgba(192, 4, 222, 0.4);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.16),
        0 30px 55px -30px rgba(192, 4, 222, 0.6);
}

/* ---------- Mining rig cards: rounded glass (no notched corners) ---------- */
.ios-page .creation .rig-card {
    clip-path: none;
    border-radius: 28px;
    -webkit-backdrop-filter: blur(20px) saturate(140%);
    backdrop-filter: blur(20px) saturate(140%);
    background:
        radial-gradient(85% 55% at 50% 0%, rgba(192, 4, 222, 0.22), transparent 62%) padding-box,
        linear-gradient(168deg, rgba(32, 10, 44, 0.94), rgba(12, 3, 18, 0.97)) padding-box,
        linear-gradient(150deg, rgba(218, 72, 255, 0.9), rgba(94, 9, 120, 0.25) 45%, rgba(218, 72, 255, 0.75)) border-box;
    box-shadow:
        0 28px 60px -32px rgba(192, 4, 222, 0.7),
        inset 0 1px 0 rgba(255, 255, 255, 0.08),
        inset 0 0 45px rgba(192, 4, 222, 0.1);
    transition: transform 0.55s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.45s ease;
}

.ios-page .creation .rig-card:hover {
    transform: translateY(-10px) scale(1.015);
    box-shadow:
        0 40px 80px -36px rgba(192, 4, 222, 1),
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        inset 0 0 60px rgba(192, 4, 222, 0.22);
}

.ios-page .creation .rig-card .rig-card__media {
    border-radius: 20px;
}

.ios-page .rig-card__tier {
    border-radius: 999px;
}

/* ---------- Document cards: glass tiles ---------- */
.ios-page .document.style-1 .document__content {
    margin: 0 -10px;
    margin-top: 28px;
}

.ios-page .document.style-1 .box-document {
    width: calc(25% - 20px);
    margin: 0 10px 20px;
    padding: 10px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 24px;
    background:
        radial-gradient(120% 120% at 0% 0%, rgba(192, 4, 222, 0.14), transparent 62%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(18px) saturate(150%);
    backdrop-filter: blur(18px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.1),
        0 22px 40px -30px rgba(0, 0, 0, 0.9);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
        border-color 0.3s ease, box-shadow 0.3s ease;
}

.ios-page .document.style-1 .box-document:hover {
    margin-top: 0;
    transform: translateY(-6px);
    border-color: rgba(192, 4, 222, 0.35);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.14),
        0 28px 55px -32px rgba(192, 4, 222, 0.7);
}

.ios-page .document.style-1 .box-document .content {
    clip-path: none;
    border-radius: 18px;
    background: rgba(192, 4, 222, 0.08);
    height: 150px;
}

@media (max-width: 1024px) {
    .ios-page .document.style-1 .box-document {
        width: calc(50% - 20px);
    }
}

@media (max-width: 767px) {
    .ios-page .document.style-1 .document__content {
        margin: 0 -8px;
        margin-top: 20px;
    }

    .ios-page .document.style-1 .box-document {
        width: calc(50% - 16px);
        margin: 0 8px 14px;
        padding: 8px;
    }

    .ios-page .document.style-1 .box-document .content {
        height: 118px;
    }
}

/* ---------- FAQ: iOS grouped list ---------- */
.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle {
    padding: 20px 22px;
    margin-bottom: 14px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 20px;
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(18px) saturate(150%);
    backdrop-filter: blur(18px) saturate(150%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
    transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1),
        border-color 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle::before {
    display: none;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle:hover {
    border-color: rgba(192, 4, 222, 0.35);
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active {
    padding: 20px 22px;
    border-color: rgba(192, 4, 222, 0.55);
    background: linear-gradient(160deg, rgba(192, 4, 222, 0.22), rgba(192, 4, 222, 0.05));
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.14),
        0 20px 44px -30px rgba(192, 4, 222, 0.85);
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-title {
    padding-right: 34px;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-title::after {
    color: rgba(255, 255, 255, 0.55);
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active .toggle-title {
    color: #f0c9ff;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active .toggle-title::after {
    color: #e37bff;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-content {
    font-size: 15px;
    line-height: 1.6;
    color: rgba(246, 246, 246, 0.65);
    padding-right: 34px;
}

.ios-page .section-faq.style-2 .faq__images img {
    animation: ios-float 6s ease-in-out infinite alternate;
    filter: drop-shadow(0 30px 45px rgba(192, 4, 222, 0.35));
}

@keyframes ios-float {
    from {
        transform: translateY(-8px) rotate(-1.2deg);
    }

    to {
        transform: translateY(8px) rotate(1.2deg);
    }
}

/* ---------- Join community: large glass panel ---------- */
.ios-page .join-now__main {
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 32px;
    background:
        radial-gradient(90% 120% at 50% 0%, rgba(192, 4, 222, 0.28), transparent 65%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(22px) saturate(150%);
    backdrop-filter: blur(22px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 40px 80px -50px rgba(192, 4, 222, 0.9);
}

.ios-page .join-now__main p {
    color: rgba(246, 246, 246, 0.65);
    font-size: 17px;
    line-height: 1.6;
}

/* ---------- Mobile polish ---------- */
@media (max-width: 767px) {
    .ios-page .banner-top.style-2 .banner-top__content .content-list li {
        padding: 14px 8px;
        border-radius: 18px;
    }

    .ios-page .creation .rig-card {
        border-radius: 22px;
    }

    .ios-page .creation .rig-card .rig-card__media {
        border-radius: 16px;
    }

    .ios-page .document.style-1 .box-document .content {
        height: auto;
        min-height: 118px;
        padding: 12px 6px 8px;
        gap: 8px;
    }

    /* Touch devices: show the download link without needing hover */
    .ios-page .document.style-1 .box-document .content .icon {
        opacity: 1;
        visibility: visible;
        margin-bottom: 0;
    }

    .ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle,
    .ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active {
        padding: 16px 18px;
        border-radius: 18px;
    }

    .ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-title {
        padding-right: 30px;
    }

    .ios-page .join-now__main {
        border-radius: 26px;
    }
}
</style>

<style scoped>
.slider .slide {
  flex: 0 0 auto;
}

.slider .slide h6 {
  white-space: nowrap;
}
</style>

<style scoped>
/* ============================================================================
   Boost modal — colorful magenta / violet theme redesign
   ========================================================================== */
#boostModal .boost-modal {
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(192, 4, 222, 0.25) !important;
  border-radius: 26px !important;
  background: linear-gradient(180deg, #ffffff 0%, #fbf6ff 100%) !important;
  box-shadow: 0 34px 70px -30px rgba(192, 4, 222, 0.65) !important;
  color: #2b1636;
}

/* ---------- Head ---------- */
#boostModal .boost-modal__head {
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 20px 22px;
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(20, 210, 200, 0.5), transparent 55%),
    radial-gradient(110% 150% at 0% 100%, rgba(245, 64, 151, 0.75), transparent 60%),
    linear-gradient(135deg, #c004de 0%, #7b1fd4 48%, #3f26d9 100%);
  color: #ffffff;
}

#boostModal .boost-modal__orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(30px);
  pointer-events: none;
}

#boostModal .boost-modal__orb--a {
  top: -60px;
  right: 12%;
  width: 160px;
  height: 160px;
  background: rgba(255, 209, 102, 0.55);
}

#boostModal .boost-modal__orb--b {
  bottom: -70px;
  left: 20%;
  width: 170px;
  height: 170px;
  background: rgba(20, 210, 200, 0.45);
}

#boostModal .boost-modal__title {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}

#boostModal .boost-modal__ico {
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.32);
  color: #ffd166;
}

#boostModal .boost-modal__ico svg {
  width: 24px;
  height: 24px;
}

#boostModal .boost-modal__title h5.modal-title {
  margin: 0 !important;
  color: #ffffff !important;
  font-size: 19px !important;
  font-weight: 700 !important;
  letter-spacing: 0.01em;
}

#boostModal .boost-modal__title p {
  margin: 2px 0 0;
  color: rgba(255, 255, 255, 0.85);
  font-size: 12px;
  font-weight: 500;
}

#boostModal .boost-modal__close {
  position: relative;
  z-index: 1;
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  padding: 0;
  border: 1px solid rgba(255, 255, 255, 0.35);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
  cursor: pointer;
  transition: background 0.25s ease, transform 0.25s ease;
}

#boostModal .boost-modal__close svg {
  width: 16px;
  height: 16px;
}

#boostModal .boost-modal__close:hover {
  background: rgba(255, 255, 255, 0.32);
  transform: rotate(90deg);
}

/* ---------- Body ---------- */
#boostModal .boost-modal__body {
  padding: 18px 22px 24px !important;
}

#boostModal .boost-modal .boost_form {
  padding: 0 !important;
  border: none !important;
  border-radius: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
}

/* balance cards */
#boostModal .boost-modal .top_balance {
  position: relative;
  margin: 0 0 12px;
  padding: 14px 16px;
  border: none;
  border-radius: 18px;
  text-align: center;
  color: #ffffff;
  overflow: hidden;
}

#boostModal .boost-modal .top_balance.top {
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(255, 255, 255, 0.35), transparent 55%),
    linear-gradient(135deg, #ffb347 0%, #f0870c 55%, #d8640a 100%);
  box-shadow: 0 16px 30px -18px rgba(224, 132, 10, 0.95);
}

#boostModal .boost-modal .top_balance:not(.top) {
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(255, 255, 255, 0.35), transparent 55%),
    linear-gradient(135deg, #14d2c8 0%, #3f8ef0 50%, #3f26d9 100%);
  box-shadow: 0 16px 30px -18px rgba(63, 38, 217, 0.9);
}

#boostModal .boost-modal .top_balance p {
  margin: 0 0 4px !important;
  color: rgba(255, 255, 255, 0.9) !important;
  font-size: 11px !important;
  font-weight: 600 !important;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

#boostModal .boost-modal .top_balance h4 {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  margin: 0;
  color: #ffffff !important;
  font-size: 24px !important;
  font-weight: 700 !important;
  line-height: 1.2;
  font-variant-numeric: tabular-nums;
}

#boostModal .boost-modal .top_balance h4 img.img_g_coin {
  height: 26px !important;
  width: auto;
  margin: 0 !important;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.25));
}

/* section titles */
#boostModal .boost-modal .boost-modal__label {
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 4px 0 12px;
  color: #2b1636;
  font-size: 12.5px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

#boostModal .boost-modal .boost-modal__label::before {
  content: "";
  width: 4px;
  height: 15px;
  border-radius: 4px;
  background: linear-gradient(180deg, #f54097, #7b1fd4);
}

/* machine cards */
#boostModal .boost-modal .select_mechine {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
}

#boostModal .boost-modal .select_mechine .input_group {
  display: block !important;
}

#boostModal .boost-modal .select_mechine label {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 6px;
  width: 100%;
  padding: 12px 8px !important;
  border: 1.5px solid rgba(192, 4, 222, 0.18) !important;
  border-radius: 16px !important;
  background: #ffffff !important;
  text-align: center;
  cursor: pointer;
  transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

#boostModal .boost-modal .select_mechine label:hover {
  transform: translateY(-2px);
  border-color: rgba(192, 4, 222, 0.5) !important;
  box-shadow: 0 14px 26px -20px rgba(192, 4, 222, 0.9);
}

#boostModal .boost-modal .select_mechine label img {
  height: 40px !important;
  width: 40px;
  object-fit: contain;
  margin: 0 !important;
  padding: 6px;
  border-radius: 12px;
  background: linear-gradient(135deg, rgba(245, 64, 151, 0.14), rgba(63, 38, 217, 0.14));
  filter: none !important;
}

#boostModal .boost-modal .select_mechine label p {
  margin: 0 !important;
  color: #2b1636 !important;
  font-size: 12px !important;
  font-weight: 600;
  line-height: 1.3;
}

#boostModal .boost-modal .select_mechine input[type="radio"]:checked+label {
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #7b1fd4 100%) !important;
  border-color: transparent !important;
  box-shadow: 0 16px 26px -16px rgba(192, 4, 222, 0.95);
}

#boostModal .boost-modal .select_mechine input[type="radio"]:checked+label img {
  background: rgba(255, 255, 255, 0.22);
}

#boostModal .boost-modal .select_mechine input[type="radio"]:checked+label p {
  color: #ffffff !important;
}

/* boost option rows */
#boostModal .boost-modal .boost_options {
  margin: 18px 0 0;
}

#boostModal .boost-modal .btn_boost_option {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  width: 100%;
  margin-bottom: 10px;
  padding: 12px 14px;
  border: 1.5px solid rgba(63, 38, 217, 0.14) !important;
  border-radius: 18px !important;
  background: #ffffff !important;
  box-shadow: 0 14px 28px -24px rgba(63, 38, 217, 0.9);
  text-align: left;
  cursor: pointer;
  transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

#boostModal .boost-modal .btn_boost_option:hover {
  transform: translateY(-2px);
  border-color: rgba(192, 4, 222, 0.55) !important;
  background: #ffffff !important;
  box-shadow: 0 18px 30px -20px rgba(192, 4, 222, 0.8);
}

#boostModal .boost-modal .m_btn_left {
  display: flex;
  align-items: center;
  gap: 10px;
  width: auto;
  text-align: left;
}

#boostModal .boost-modal .m_btn_left > img {
  flex: 0 0 auto;
  height: 40px !important;
  width: 40px;
  margin: 0 !important;
  padding: 7px;
  object-fit: contain;
  border-radius: 13px;
  background: linear-gradient(135deg, rgba(245, 64, 151, 0.18), rgba(63, 38, 217, 0.18));
}

#boostModal .boost-modal .m_btn_left h6 {
  margin: 0;
  color: #2b1636 !important;
  font-size: 13.5px !important;
  font-weight: 700 !important;
}

#boostModal .boost-modal .m_btn_left p {
  display: flex;
  align-items: center;
  gap: 4px;
  margin: 2px 0 0;
  color: #7a6a91 !important;
  font-size: 11.5px !important;
  font-weight: 500;
}

#boostModal .boost-modal .m_btn_left p img {
  height: 15px !
important;
  width: 15px;
  margin: 0 !important;
  padding: 0;
  border-radius: 0;
  background: transparent;
}

#boostModal .boost-modal .boost-modal__chev {
  flex: 0 0 auto;
  width: 18px;
  height: 18px;
  color: #c004de;
  transition: transform 0.2s ease;
}

#boostModal .boost-modal .btn_boost_option:hover .boost-modal__chev {
  transform: translateX(3px);
}

@media (max-width: 575.98px) {
  #boostModal .boost-modal__head {
    padding: 16px;
  }

  #boostModal .boost-modal__body {
    padding: 14px 16px 18px !important;
  }

  #boostModal .boost-modal .top_balance h4 {
    font-size: 21px !important;
  }
}
</style>
<style scoped>
/* ============================================================================
   Buy Token offcanvas (#buyToken) — colorful magenta / violet theme redesign
   ========================================================================== */
#buyToken.buy-sheet {
  overflow: hidden;
  min-height: auto !important;
  max-height: 92vh;
  border-top: none !important;
  border-radius: 26px 26px 0 0 !important;
  background: linear-gradient(180deg, #ffffff 0%, #fbf6ff 100%) !important;
  box-shadow: 0 -24px 60px -24px rgba(192, 4, 222, 0.55) !important;
  color: #2b1636;
}

#buyToken .buy-sheet__head {
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 18px 22px;
  border: none;
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(20, 210, 200, 0.5), transparent 55%),
    radial-gradient(110% 150% at 0% 100%, rgba(245, 64, 151, 0.75), transparent 60%),
    linear-gradient(135deg, #c004de 0%, #7b1fd4 48%, #3f26d9 100%);
  color: #ffffff;
}

#buyToken .buy-sheet__orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(28px);
  pointer-events: none;
}

#buyToken .buy-sheet__orb--a {
  top: -60px;
  right: 12%;
  width: 150px;
  height: 150px;
  background: rgba(255, 209, 102, 0.55);
}

#buyToken .buy-sheet__orb--b {
  bottom: -70px;
  left: 20%;
  width: 160px;
  height: 160px;
  background: rgba(20, 210, 200, 0.45);
}

#buyToken .buy-sheet__title {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}

#buyToken .buy-sheet__ico {
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 42px;
  height: 42px;
  border: 1px solid rgba(255, 255, 255, 0.32);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.2);
  color: #ffd166;
}

#buyToken .buy-sheet__ico svg {
  width: 22px;
  height: 22px;
}

#buyToken .buy-sheet__title h5.offcanvas-title {
  margin: 0;
  color: #ffffff !important;
  font-size: 18px !important;
  font-weight: 700 !important;
}

#buyToken .buy-sheet__title p {
  margin: 2px 0 0;
  color: rgba(255, 255, 255, 0.85);
  font-size: 12px;
  font-weight: 500;
}

#buyToken .buy-sheet__close {
  position: relative;
  z-index: 1;
  flex: 0 0 auto;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  padding: 0;
  border: 1px solid rgba(255, 255, 255, 0.35);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
  cursor: pointer;
  transition: background 0.25s ease, transform 0.25s ease;
}

#buyToken .buy-sheet__close svg {
  width: 16px;
  height: 16px;
}

#buyToken .buy-sheet__close:hover {
  background: rgba(255, 255, 255, 0.32);
  transform: rotate(90deg);
}
/* ---------- Body ---------- */
#buyToken .buy-sheet__body {
  padding: 18px 22px 26px !important;
  background: linear-gradient(180deg, #ffffff 0%, #fbf6ff 100%);
}

#buyToken .confirmation_box {
  border: none !important;
  border-radius: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
  padding: 0 !important;
}

#buyToken .confirm_details {
  text-align: center;
}

/* balance card */
#buyToken .buy-sheet__balance.top_balance {
  position: relative;
  overflow: hidden;
  margin: 0 0 16px;
  padding: 14px 16px;
  border: none !important;
  border-radius: 18px !important;
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(255, 255, 255, 0.35), transparent 55%),
    linear-gradient(135deg, #14d2c8 0%, #3f8ef0 50%, #3f26d9 100%) !important;
  box-shadow: 0 16px 30px -18px rgba(63, 38, 217, 0.9) !important;
  color: #ffffff;
}

#buyToken .buy-sheet__balance p {
  margin: 0 0 4px !important;
  color: rgba(255, 255, 255, 0.9) !important;
  font-size: 11px !important;
  font-weight: 600 !important;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

#buyToken .buy-sheet__balance h4 {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  margin: 0;
  color: #ffffff !important;
  font-size: 24px !important;
  font-weight: 700 !important;
  line-height: 1.2;
  font-variant-numeric: tabular-nums;
}

#buyToken .buy-sheet__balance h4 img.img_g_coin {
  height: 26px !important;
  width: auto;
  margin: 0 !important;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.25));
}

#buyToken .buy-sheet__balance .text-danger {
  display: block;
  margin-top: 6px;
  padding: 6px 10px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.18);
  color: #fff3c4 !important;
  font-size: 12px;
}

/* fields */
#buyToken .but_token_form {
  text-align: left;
}

#buyToken .buy-sheet__field {
  margin-bottom: 14px;
}

#buyToken .but_token_form label,
#buyToken .but_token_form h6 {
  display: flex;
  align-items: center;
  gap: 6px;
  margin: 0 0 7px;
  color: #2b1636;
  font-size: 13px !important;
  font-weight: 700 !important;
  letter-spacing: 0.02em;
}

#buyToken .but_token_form label span {
  color: #8a7aa0;
  font-size: 11.5px;
  font-weight: 600;
}

#buyToken .but_token_form .input_group {
  position: relative;
  margin-bottom: 0;
}

#buyToken .but_token_form .input_group input {
  width: 100%;
  margin: 0 !important;
  padding: 12px 50px 12px 14px !important;
  border: 1px solid rgba(192, 4, 222, 0.2) !important;
  border-radius: 14px !important;
  background: #ffffff !important;
  color: #2b1636 !important;
  font-size: 14px !important;
  font-weight: 600;
  box-shadow: 0 8px 20px -20px rgba(63, 38, 217, 0.9) !important;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

#buyToken .but_token_form .input_group input:focus {
  outline: none !important;
  border-color: rgba(192, 4, 222, 0.65) !important;
  box-shadow: 0 0 0 4px rgba(192, 4, 222, 0.14) !important;
}

#buyToken .but_token_form .input_group input:disabled {
  opacity: 1;
  background: #f6f1ff !important;
  color: #5b2b8a !important;
  -webkit-text-fill-color: #5b2b8a;
  cursor: default;
}

#buyToken .but_token_form .input_group img {
  position: absolute;
  top: 50%;
  right: 12px;
  transform: translateY(-50%);
  height: 24px !important;
  width: 24px !important;
}

#buyToken .but_token_form .text-danger {
  display: block;
  margin-top: 5px;
  color: #d6246e !important;
  font-size: 12px;
  line-height: 1.4;
}

/* submit */
#buyToken .buy-sheet__submit.btn-action.style-1 {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100% !important;
  max-width: 100% !important;
  margin-top: 4px !important;
  padding: 14px 18px !important;
  border: none !important;
  border-radius: 999px !important;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #7b1fd4 100%) !important;
  color: #ffffff !important;
  font-size: 15px !important;
  font-weight: 700 !important;
  letter-spacing: 0.02em;
  box-shadow: 0 16px 30px -16px rgba(192, 4, 222, 0.9) !important;
  transition: transform 0.25s ease, filter 0.25s ease, box-shadow 0.25s ease;
}

#buyToken .buy-sheet__submit svg {
  width: 18px;
  height: 18px;
}

#buyToken .buy-sheet__submit.btn-action.style-1:hover {
  transform: translateY(-2px);
  filter: brightness(1.06);
  box-shadow: 0 20px 34px -16px rgba(192, 4, 222, 1) !important;
}

/* note */
#buyToken .buy-sheet__note {
  margin: 12px 0 4px !important;
  padding: 10px 12px;
  border: 1px solid rgba(224, 170, 72, 0.4);
  border-radius: 12px;
  background: linear-gradient(180deg, rgba(224, 170, 72, 0.12), rgba(224, 170, 72, 0.05));
  color: #6b5524;
  font-size: 12px;
  line-height: 1.55;
}

#buyToken .buy-sheet__note strong {
  color: #b7822c;
  font-weight: 700;
}

/* latest purchase list */
#buyToken .buy-sheet__latest.latest_buy {
  max-height: 260px;
  margin-top: 16px;
  padding: 0;
  border: none;
  background: transparent;
}

#buyToken .buy-sheet__latest h6 {
  position: static;
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 0 0 10px;
  padding: 0;
  border: none;
  background: transparent;
  color: #2b1636;
  font-size: 12.5px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

#buyToken .buy-sheet__latest h6::before {
  content: "";
  width: 4px;
  height: 15px;
  border-radius: 4px;
  background: linear-gradient(180deg, #f54097, #7b1fd4);
}

#buyToken .buy-sheet__latest ul {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin: 0;
  padding: 0;
  list-style: none;
}

#buyToken .buy-sheet__latest ul li {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 12px;
  border: 1px solid rgba(63, 38, 217, 0.14);
  border-radius: 12px;
  background: linear-gradient(90deg, rgba(245, 64, 151, 0.08), rgba(63, 38, 217, 0.07));
}

#buyToken .buy-sheet__latest ul li::before {
  content: "";
  flex: 0 0 auto;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: linear-gradient(135deg, #f54097, #7b1fd4);
}

#buyToken .buy-sheet__latest ul li strong {
  color: #2b1636 !important;
  font-size: 12px !important;
  font-weight: 600 !important;
}

@media (max-width: 575.98px) {
  #buyToken .buy-sheet__head {
    padding: 14px 16px;
  }

  #buyToken .buy-sheet__body {
    padding: 14px 16px 20px !important;
  }

  #buyToken .buy-sheet__balance h4 {
    font-size: 21px !important;
  }
}
</style>


<style scoped>
/* ============================================================
   Mobile: supply-stats section — padding removed
   ============================================================ */
@media (max-width: 767.98px) {

  .mining-page .banner .section-stats .content-list {
    margin: 0;
  }
}
</style>

<style scoped>
/* ============================================================================
   Mobile-only wallet info bar — sits directly below the hero slider
   ========================================================================== */
.mobile-wallet-bar {
  display: none;
}

.mobile-wallet {
  display: flex;
  flex-wrap: wrap;
  align-items: stretch;
  gap: 10px;
  margin: 0 0 16px;
  padding: 12px;
  border: 1px solid rgba(192, 4, 222, 0.3);
  border-radius: 18px;
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(63, 38, 217, 0.35), transparent 55%),
    radial-gradient(110% 150% at 0% 100%, rgba(192, 4, 222, 0.28), transparent 60%),
    linear-gradient(180deg, #1b0a24 0%, #120914 100%);
  box-shadow:
    0 22px 44px -30px rgba(192, 4, 222, 0.9),
    inset 0 1px 0 rgba(255, 255, 255, 0.14);
}

.mobile-wallet__card {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1 1 45%;
  min-width: 0;
  padding: 10px 12px;
  border: 1px solid rgba(192, 4, 222, 0.28);
  border-radius: 14px;
  background: rgba(192, 4, 222, 0.10);
  box-shadow: 0 8px 24px -18px rgba(192, 4, 222, 0.6);
}

.mobile-wallet__card > img {
  width: 32px;
  height: 32px;
  flex: 0 0 32px;
  object-fit: contain;
}

.mobile-wallet__info {
  display: flex;
  flex-direction: column;
  min-width: 0;
  line-height: 1.25;
}

.mobile-wallet__label,
.mobile-wallet__sub {
  display: block;
  font-size: 11px;
  color: #b49cc6;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.mobile-wallet__info strong {
  display: block;
  font-size: 15px;
  color: #ffffff;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.mobile-wallet__actions {
  display: flex;
  gap: 10px;
  flex: 1 1 100%;
}

.mobile-wallet__actions a {
  flex: 1 1 0;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 11px 14px;
  font-size: 14px;
}

.mobile-wallet__actions .icon-wallet {
  margin-right: 6px;
}

/* Show only on mobile / small tablets */
@media (max-width: 767.98px) {
  .mobile-wallet-bar {
    display: block;
  }
}

@media (max-width: 380px) {
  .mobile-wallet__card {
    flex: 1 1 100%;
  }
}

/* ---------- Welcome bonus card ---------- */
.mining-page .wb-card {
  position: relative;
  overflow: hidden;
  margin: 0 0 16px;
  padding: 18px 20px;
  border: 1px solid rgba(192, 4, 222, 0.28);
  border-radius: 16px;
  background:
    linear-gradient(120deg, rgba(192, 4, 222, 0.09), rgba(63, 38, 217, 0.07) 55%, rgba(245, 64, 151, 0.08)),
    #ffffff;
  box-shadow: 0 18px 36px -28px rgba(192, 4, 222, 0.85);
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.mining-page .wb-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 3px;
  background: linear-gradient(90deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
}

.mining-page .wb-card:hover {
  transform: translateY(-3px);
  border-color: rgba(192, 4, 222, 0.5);
  box-shadow: 0 24px 44px -26px rgba(192, 4, 222, 0.85);
}

.mining-page .wb-card--claimed {
  border-color: rgba(20, 190, 148, 0.4);
  background:
    linear-gradient(120deg, rgba(20, 210, 168, 0.1), rgba(63, 38, 217, 0.05)),
    #ffffff;
}

.mining-page .wb-card--claimed::before {
  background: linear-gradient(90deg, #14d2c8 0%, #14b981 55%, #3f26d9 100%);
}

.mining-page .wb-card__body {
  position: relative;
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
}

.mining-page .wb-card__ico {
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 54px;
  height: 54px;
  border-radius: 15px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  color: #ffffff;
  box-shadow: 0 14px 26px -14px rgba(192, 4, 222, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35);
}

.mining-page .wb-card--claimed .wb-card__ico {
  background: linear-gradient(135deg, #14d2c8 0%, #14b981 60%, #3f26d9 100%);
  box-shadow: 0 14px 26px -14px rgba(20, 185, 148, 0.9), inset 0 1px 0 rgba(255, 255, 255, 0.35);
}

.mining-page .wb-card__ico svg {
  width: 27px;
  height: 27px;
}

.mining-page .wb-card__copy {
  flex: 1 1 260px;
  min-width: 0;
}

.mining-page .wb-card__eyebrow {
  display: inline-block;
  margin-bottom: 5px;
  color: #c004de;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}

.mining-page .wb-card__eyebrow--ok {
  color: #0eaa72;
}

.mining-page .wb-card__title {
  margin: 0 0 5px;
  color: #101a2b;
  font-size: 19px;
  font-weight: 800;
  line-height: 1.25;
  letter-spacing: -0.01em;
}

.mining-page .wb-card__text {
  margin: 0;
  color: #67738a;
  font-size: 13.5px;
  line-height: 1.6;
}

.mining-page .wb-card__text strong {
  color: #c004de;
  font-weight: 700;
}

.mining-page .wb-card--claimed .wb-card__text strong {
  color: #0eaa72;
}

.mining-page .wb-card__action {
  flex: 0 0 auto;
}

.mining-page .wb-card__btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 150px;
  padding: 12px 26px;
  white-space: nowrap;
}

@media (max-width: 575.98px) {
  .mining-page .wb-card {
    padding: 16px 14px;
  }

  .mining-page .wb-card__body {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }

  .mining-page .wb-card__action,
  .mining-page .wb-card__btn {
    width: 100%;
  }
}

/* Welcome bonus popup */
.wb-modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.55);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1050;
  padding: 16px;
}
.wb-modal {
  position: relative;
  width: 100%;
  max-width: 460px;
}
.wb-modal__close {
  position: absolute;
  top: -12px;
  right: -12px;
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 50%;
  background: #fff;
  color: #333;
  font-size: 20px;
  line-height: 1;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
</style>


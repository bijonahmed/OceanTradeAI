<template>

    <div class="dashboard__header">
        <div class="ds-page-title">
            <p class="ds-eyebrow">OceanTradeAI</p>
            <h1>{{ pageTitle }}</h1>
        </div>

        <button type="button" class="ds-mobile-toggle d-md-none" @click="mobileMenuOpen = !mobileMenuOpen" :aria-label="'Toggle menu'">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
        </button>
        <div v-if="mobileMenuOpen" class="ds-mobile-backdrop d-md-none" @click="mobileMenuOpen = false"></div>

        <!-- Mobile top bar: Wallet / Language / Notification icons, left of the profile icon -->
        <div class="ds-mobile-actions d-md-none">
            <nuxt-link to="/dashboard/wallet" class="ds-mobile-actions__btn" aria-label="Wallet">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path>
                    <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path>
                    <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path>
                </svg>
            </nuxt-link>

            <div class="ds-dropdown ds-dropdown--topbar" ref="langWrapM">
                <button type="button" class="ds-mobile-actions__btn" :aria-expanded="langOpen" aria-label="Language"
                    @click.stop="toggleLang">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                </button>
                <div class="ds-dropdown__panel" v-if="langOpen">
                    <p class="ds-dropdown__title">Language</p>
                    <button type="button" class="ds-dropdown__item"
                        v-for="lang in languages" :key="'m-' + lang.code"
                        :class="{ 'is-active': selectedLang === lang.code }"
                        @click="selectLang(lang)">
                        <span class="ds-dropdown__item-label">
                            <svg v-if="selectedLang === lang.code" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12.5 4.5 4.5L19 7" />
                            </svg>
                            <span v-else class="ds-dropdown__bullet"></span>
                            {{ lang.label }}
                        </span>
                        <span class="ds-dropdown__native">{{ lang.native }}</span>
                    </button>
                </div>
            </div>

            <nuxt-link to="/dashboard/notification" class="ds-mobile-actions__btn" aria-label="Notification">
                <span class="ds-bell">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="ds-bell__dot" v-if="notifCount > 0"></span>
                </span>
            </nuxt-link>
        </div>

        <div class="ds-header-right flex-wrap justify-content-end" :class="{ 'ds-header-right--open': mobileMenuOpen }">
            <div class="ds-balance flex-shrink-1 min-w-0">
                <img src="/assets/images/usdt.png" alt="USDT">
                <div class="ds-balance-info">
                    <span class="ds-balance-label">USDT Balance</span>
                    <strong v-if="!loading" class="text-truncate">{{ usdtAmount }}</strong>
                    <span v-else class="ds-skeleton ds-skeleton--value"></span>
                    <span v-if="!loading" class="ds-balance-sub">Loan: {{ loanDisplay }} USDT</span>
                    <span v-else class="ds-skeleton ds-skeleton--value"></span>
                </div>
            </div>
            <div class="ds-balance flex-shrink-1 min-w-0">
                <img src="/assets/images/gold_coin.png" alt="OCN">
                <div class="ds-balance-info">
                    <span class="ds-balance-label">OCN Token</span>
                    <strong v-if="!loading" class="text-truncate">{{ showocntoken }}</strong>
                    <span v-else class="ds-skeleton ds-skeleton--value"></span>
                    <span v-if="!loading" class="ds-balance-sub">{{ `C.P: ${curentPrice} USDT` }}</span>
                    <span v-else class="ds-skeleton ds-skeleton--value"></span>
                </div>
            </div>

            <div class="ds-profile-group">
                <!-- <span v-if="userEmail" class="ds-user-email" :title="userEmail"></span> -->
                <nuxt-link to="/dashboard/profile" class="btn-action-outline style-5 flex-shrink-0">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span class="d-md-inline-block d-none">{{ userName }}</span>
                    
                </nuxt-link>
            </div>

            <nuxt-link to="/dashboard/wallet" class="btn-action-outline style-5 flex-shrink-0"><span class="icon-wallet"></span><span
                    class="d-md-inline-block d-none">Wallet</span></nuxt-link>

            <!-- Language dropdown -->
            <div class="ds-dropdown flex-shrink-0" ref="langWrap">
                <button type="button" class="btn-action-outline style-5" :aria-expanded="langOpen"
                    aria-haspopup="true" @click.stop="toggleLang">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg><span class="d-md-inline-block d-none">Language</span>
                </button>
                <div class="ds-dropdown__panel" v-if="langOpen">
                    <p class="ds-dropdown__title">Language</p>
                    <button type="button" class="ds-dropdown__item"
                        v-for="lang in languages" :key="lang.code"
                        :class="{ 'is-active': selectedLang === lang.code }"
                        @click="selectLang(lang)">
                        <span class="ds-dropdown__item-label">
                            <svg v-if="selectedLang === lang.code" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12.5 4.5 4.5L19 7" />
                            </svg>
                            <span v-else class="ds-dropdown__bullet"></span>
                            {{ lang.label }}
                        </span>
                        <span class="ds-dropdown__native">{{ lang.native }}</span>
                    </button>
                </div>
            </div>

            <!-- Notification → opens the notification page -->
            <nuxt-link to="/dashboard/notification" class="btn-action-outline style-5 flex-shrink-0"
                aria-label="Notification">
                <span class="ds-bell">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="ds-bell__dot" v-if="notifCount > 0"></span>
                </span>
                <span class="d-md-inline-block d-none">Notification</span>
            </nuxt-link>
        </div>
    </div>

</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useUserStore } from '~~/stores/user'
import { useDashboardHeaderStore } from '~~/stores/dashboardHeader'

const route = useRoute();
const mobileMenuOpen = ref(false);
const userStore = useUserStore();
const headerStore = useDashboardHeaderStore();
const { full_name: storedUserName } = storeToRefs(userStore);
const { usdtAmount, showocntoken, curentPrice, loanDisplay, notifCount, loading } = storeToRefs(headerStore);

// Some users have an email address stored in users.name. Show only the name part.
const userName = computed(() => {
    const raw = (storedUserName.value || '').trim();
    const at = raw.indexOf('@');
    return at > 0 ? raw.slice(0, at) : raw;
});

// ---- Language dropdown ----
const langOpen = ref(false);
const langWrap = ref(null);
// Mobile top-bar copy of the language dropdown
const langWrapM = ref(null);

const languages = [
    { code: 'en', label: 'English', native: 'EN' },
    { code: 'bn', label: 'Bangla', native: 'বাংলা' },
    { code: 'zh', label: 'Chinese', native: '中文' },
    { code: 'hi', label: 'Hindi', native: 'हिन्दी' },
    { code: 'ur', label: 'Urdu', native: 'اردو' },
];

const selectedLang = ref('en');
try {
    const savedLang = localStorage.getItem('oceanLang');
    if (savedLang && languages.some((l) => l.code === savedLang)) {
        selectedLang.value = savedLang;
    }
} catch (e) {}

const selectLang = (lang) => {
    selectedLang.value = lang.code;
    try { localStorage.setItem('oceanLang', lang.code); } catch (e) {}
    langOpen.value = false;
    // Let the app hook into this event to translate UI text if an i18n layer is added
    window.dispatchEvent(new CustomEvent('ocean-language-change', { detail: { code: lang.code, label: lang.label } }));
};

// ---- Notification badge (opens /dashboard/notification) ----
const toggleLang = () => {
    langOpen.value = !langOpen.value;
};

// Close the language dropdown when clicking anywhere outside (desktop + mobile copies)
const insideAny = (e, ...wraps) => wraps.some((w) => w.value && w.value.contains(e.target));
const onDocClick = (e) => {
    if (langOpen.value && !insideAny(e, langWrap, langWrapM)) langOpen.value = false;
};

const TITLES = {
    mining: 'Mining',
    pricing: 'Pricing',
    affiliate: 'Affiliate',
    trading: 'Trading',
    trade: 'Trade',
    wallet: 'Wallet',
    payment: 'Payment',
    rewardcenter: 'Reward Center',
    loancenter: 'Loan Center',
    'loan-request-send': 'Loan Request',
    'loan-return-list': 'Loan Return List',
    profile: 'Profile',
    security: 'Security',
    kyc: 'KYC',
    withdraw: 'Withdraw',
    deposit: 'Deposit',
    boost: 'Boost',
    notification: 'Notification',
    'mining-category': 'Mining Category',
};

const pageTitle = computed(() => {
    const segments = (route.path || '').split('/').filter(Boolean);
    const slug = segments[segments.length - 1] || 'dashboard';
    if (TITLES[slug]) return TITLES[slug];
    return slug
        .replace(/[-_]/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase());
});

onMounted(() => {
    headerStore.load();
    if (userStore.id && !userStore.full_name) {
        userStore.getUser().catch(() => {});
    }
    document.addEventListener('click', onDocClick);
});

onUnmounted(() => {
    document.removeEventListener('click', onDocClick);
});

</script>
<style scoped>
/* ============================================================
   Header — OceanTradeAI magenta theme (matches DashboardSidebar)
   ============================================================ */
.dashboard__header {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding: 10px 18px;
    background:
        radial-gradient(120% 80% at 0% 0%, rgba(192, 4, 222, 0.18), transparent 62%),
        radial-gradient(90% 60% at 100% 0%, rgba(63, 38, 217, 0.16), transparent 60%),
        linear-gradient(180deg, #1b0a24 0%, #120914 52%, #0a050e 100%);
    border-bottom: 1px solid rgba(192, 4, 222, 0.18);
    box-shadow:
        0 1px 0 rgba(192, 4, 222, 0.12),
        0 8px 32px -16px rgba(192, 4, 222, 0.35);
}

.ds-page-title {
    min-width: 0;
}
.ds-eyebrow {
    margin: 0;
    color: #e9bbff;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    opacity: 0.85;
}
.ds-page-title h1 {
    margin: 0;
    color: #ffffff;
    white-space: nowrap;
}

.ds-header-right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    min-width: 0;
}

/* Balance cards */
.ds-balance {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 14px;
    min-width: 170px;
    max-width: 240px;
    border-radius: 14px;
    background: rgba(192, 4, 222, 0.10);
    border: 1px solid rgba(192, 4, 222, 0.28);
    box-shadow: 0 8px 24px -18px rgba(192, 4, 222, 0.6);
}

.ds-balance > img {
    width: 32px;
    height: 32px;
    flex: 0 0 32px;
    object-fit: contain;
}

.ds-balance-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
    line-height: 1.25;
}

.ds-balance-label,
.ds-balance-sub {
    display: block;
    font-size: 11px;
    color: #b49cc6;
    white-space: nowrap;
}

.ds-balance-info strong {
    display: block;
    font-size: 15px;
    color: #ffffff;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ds-skeleton {
    display: block;
    height: 18px;
    width: 90px;
    border-radius: 6px;
    background: linear-gradient(90deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.22) 50%, rgba(255,255,255,0.08) 100%);
    background-size: 200% 100%;
    animation: ds-skeleton-shimmer 1.4s ease-in-out infinite;
}

@keyframes ds-skeleton-shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Avatar */
.user {
    display: block;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 1px solid rgba(192, 4, 222, 0.45);
    background: rgba(192, 4, 222, 0.14);
    overflow: hidden;
}
.user img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

/* Wallet button themed */
a.btn-action-outline.style-5 {
    background: rgba(192, 4, 222, 0.14) !important;
    border: 1px solid rgba(192, 4, 222, 0.45) !important;
    color: #e9bbff !important;
}
a.btn-action-outline.style-5:hover {
    background: #c004de !important;
    color: #ffffff !important;
    box-shadow: 0 0 20px rgba(192, 4, 222, 0.75);
}

/* Logged-in email beside the Profile button */
.ds-profile-group {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.ds-user-email {
    color: #e9bbff;
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 180px;
}

@media (max-width: 767px) {
    .ds-user-email {
        display: none;
    }
}

/* Tablet */
@media (max-width: 991px) {
    .dashboard__header {
        flex-direction: column;
        align-items: flex-start;
    }
    .ds-header-right {
        width: 100%;
        justify-content: flex-start;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .dashboard__header {
        gap: 8px;
        padding: 6px 12px;
    }
}

@media (max-width: 575px) {
    .ds-header-right {
        gap: 10px;
    }
    .ds-balance {
        flex: 1 1 100%;
        max-width: none;
    }
    .ds-page-title h1 {
        font-size: 20px;
    }
    .ds-eyebrow {
        font-size: 9.5px;
    }
}
</style>
<style scoped>
.ds-mobile-toggle {
    display: none;
    background: rgba(192, 4, 222, 0.14);
    border: 1px solid rgba(192, 4, 222, 0.45);
    color: #e9bbff;
    border-radius: 9px;
    padding: 6px 9px;
    font-size: 16px;
    cursor: pointer;
}

.ds-mobile-toggle svg {
    width: 16px;
    height: 16px;
}

@media (max-width: 767px) {
    .ds-mobile-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: fixed;
        top: 6px;
        right: 16px;
        z-index: 1060;
    }

    .ds-header-right {
        display: none;
        position: fixed;
        top: 50px;
        left: 0;
        right: 0;
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        padding: 14px;
        border-radius: 0 0 18px 18px;
        background: #0a050e;
        border-bottom: 2px solid #c004de;
        box-shadow: 0 20px 40px -12px rgba(192, 4, 222, 0.85);
        z-index: 1055;
    }

    .ds-header-right.ds-header-right--open {
        display: flex;
    }

    .ds-balance {
        max-width: none;
        flex: 1 1 100%;
    }
    .user {
        width: 100%;
        height: auto;
        border-radius: 12px;
        overflow: visible;
        padding: 8px 12px;
        justify-content: center;
        background: rgba(192, 4, 222, 0.14);
        border: 1px solid rgba(192, 4, 222, 0.45);
        color: #e9bbff;
    }
    .user span {
        color: #e9bbff;
        font-size: 14px;
    }
}
</style>

<style scoped>
.ds-mobile-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 1040;
}
</style>

<style scoped>
/* ============================================================
   Header dropdowns — Language & Notification
   ============================================================ */

/* Mobile top bar: Wallet / Language / Notification icons left of the profile icon */
.ds-mobile-actions {
    display: none;
}

.ds-mobile-actions__btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    border: 1px solid rgba(192, 4, 222, 0.45);
    border-radius: 9px;
    background: rgba(192, 4, 222, 0.14);
    color: #e9bbff;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease,
        transform 0.2s ease;
}

.ds-mobile-actions__btn svg {
    width: 16px;
    height: 16px;
}

.ds-mobile-actions__btn:hover,
.ds-mobile-actions__btn:focus-visible {
    background: #c004de;
    color: #ffffff;
    box-shadow: 0 0 18px rgba(192, 4, 222, 0.75);
}

.ds-mobile-actions__btn:active {
    transform: scale(0.94);
}

.ds-mobile-actions .ds-bell {
    width: 15px;
    height: 15px;
}

.ds-mobile-actions .ds-bell svg {
    width: 15px;
    height: 15px;
}

.ds-dropdown {
    position: relative;
    display: inline-block;
}

.ds-dropdown > .btn-action-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.ds-bell {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 16px;
    height: 16px;
}

.ds-bell__dot {
    position: absolute;
    top: -3px;
    right: -4px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f54097, #ffd166);
    box-shadow: 0 0 0 2px #120914, 0 0 10px rgba(245, 64, 151, 0.95);
    animation: ds-bell-pulse 1.6s ease-in-out infinite;
}

@keyframes ds-bell-pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.25); opacity: 0.7; }
}

/* Panel */
.ds-dropdown__panel {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    z-index: 1070;
    min-width: 220px;
    padding: 10px;
    border: 1px solid rgba(192, 4, 222, 0.35);
    border-radius: 16px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(63, 38, 217, 0.4), transparent 55%),
        linear-gradient(180deg, #1b0a24 0%, #120914 100%);
    box-shadow:
        0 28px 60px -28px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.14);
    animation: ds-dropdown-in 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes ds-dropdown-in {
    from { opacity: 0; transform: translateY(-8px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.ds-dropdown__title {
    margin: 2px 6px 8px;
    color: #e9bbff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
}

.ds-dropdown__item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
    padding: 9px 10px;
    border: none;
    border-radius: 10px;
    background: transparent;
    color: rgba(255, 255, 255, 0.82);
    font-size: 14px;
    text-align: left;
    cursor: pointer;
    transition: background 0.2s ease, color 0.2s ease;
}

.ds-dropdown__item:hover {
    background: rgba(192, 4, 222, 0.22);
    color: #ffffff;
}

.ds-dropdown__item.is-active {
    background: linear-gradient(90deg, rgba(245, 64, 151, 0.35), rgba(63, 38, 217, 0.35));
    color: #ffffff;
    font-weight: 600;
}

.ds-dropdown__item-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}

.ds-dropdown__bullet {
    width: 14px;
    height: 14px;
    flex: 0 0 14px;
    border-radius: 50%;
    border: 1.5px solid rgba(233, 187, 255, 0.45);
}

.ds-dropdown__native {
    color: #b49cc6;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

/* Left-align the panel when the header stacks (tablet & below) */
@media (max-width: 991px) {
    .ds-dropdown__panel {
        left: 0;
        right: auto;
    }
}

/* Mobile menu: panel stretches to full width of the sheet */
@media (max-width: 767px) {
    .ds-dropdown__panel {
        position: static;
        min-width: 0;
        max-width: none;
        width: 100%;
        margin-top: 8px;
        box-shadow: none;
        animation: none;
    }

    /* Fixed icon bar sits to the left of the profile toggle */
    .ds-mobile-actions {
        position: fixed;
        top: 6px;
        right: 58px;
        z-index: 1060;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Top-bar dropdown stays anchored under the icon bar */
    .ds-dropdown--topbar .ds-dropdown__panel {
        position: fixed;
        top: 44px;
        left: auto;
        right: 16px;
        width: auto;
        min-width: 220px;
        max-width: calc(100vw - 32px);
        margin-top: 0;
        box-shadow:
            0 28px 60px -28px rgba(192, 4, 222, 0.95),
            inset 0 1px 0 rgba(255, 255, 255, 0.14);
        animation: ds-dropdown-in 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
}
</style>

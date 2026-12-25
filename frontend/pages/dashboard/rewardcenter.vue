<template>
    <div class="dashboard show reward-page">
        <title>Reward Center</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="rw-head">
                    <span class="rw-head__glow rw-head__glow--a"></span>
                    <span class="rw-head__glow rw-head__glow--b"></span>

                    <div class="rw-head__text">
                        <p class="rw-eyebrow">Rewards</p>
                        <h1 class="rw-title">Reward Center</h1>
                        <p class="rw-sub">Claim your rewards and send them to your main wallet.</p>
                    </div>

                    <div class="rw-chip">
                        <span class="rw-chip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 10h16v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-9Z" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round" />
                                <path d="M3 7h18v3H3z" stroke="currentColor" stroke-width="1.8"
                                    stroke-linejoin="round" />
                                <path d="M12 7v14" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                        </span>
                        <span class="rw-chip__text">
                            <strong>{{ lists.length }}</strong>
                            {{ lists.length === 1 ? 'reward' : 'rewards' }}
                        </span>
                    </div>
                </header>

                <!-- Loading -->
                <div class="rw-loading" v-if="loading">
                    <Loader />
                </div>

                <template v-else>
                    <!-- Empty state -->
                    <section class="rw-empty" v-if="!lists.length">
                        <span class="rw-empty__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 10h16v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-9Z" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round" />
                                <path d="M3 7h18v3H3z" stroke="currentColor" stroke-width="1.8"
                                    stroke-linejoin="round" />
                                <path d="M12 7v14M12 7c-1.6-3-6-3-6-.5 0 1.6 2.4 2 6 .5Zm0 0c1.6-3 6-3 6-.5 0 1.6-2.4 2-6 .5Z"
                                    stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <h2 class="rw-empty__title">No rewards yet</h2>
                        <p class="rw-empty__text">New rewards appear here when you earn them.</p>
                    </section>

                    <!-- Reward cards -->
                    <section class="rw-grid" v-else>
                        <article class="rw-card" v-for="(item, index) in lists" :key="item.id"
                            :class="'rw-tone-' + (index % 5)">
                            <div class="rw-card__media">
                                <span class="rw-badge" :class="statusClass(item.status)">
                                    <span class="rw-badge__dot"></span>
                                    {{ statusLabel(item.status) }}
                                </span>
                                <img :src="item.thumnail_img" class="rw-card__img" :alt="'Reward'"
                                    @error="(e) => (e.target.style.display = 'none')">
                            </div>

                            <div class="rw-card__body">
                                <!-- <h3 class="rw-card__name">{{ item.name }}</h3> -->

                                <p class="rw-card__note" v-if="item.status == 0">
                                    Claimed. Verification is in progress.
                                </p>
                                <p class="rw-card__note" v-if="item.status == 1">
                                    Redeemed. Funds are in your main wallet.
                                </p>
                                <p class="rw-card__note" v-if="item.status == 2">
                                    Canceled. Your request was rejected.
                                </p>
                                <p class="rw-card__note" v-if="item.status == 3">
                                    Ready to claim. Tap the button to send your request.
                                </p>

                                <button v-if="item.status == 0"
                                    class="rw-btn rw-btn--done disabled" disabled>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                     {{ item.name }} 
                                </button>

                                <button v-if="item.status == 1"
                                    class="rw-btn rw-btn--done disabled" disabled>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Approved
                                </button>

                                <button v-if="item.status == 2"
                                    class="rw-btn rw-btn--done disabled" disabled>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Rejected
                                </button>

                                <button v-if="item.status == 3" class="rw-btn rw-btn--claim"
                                    @click="sendRequest(item.id)">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 10h16v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-9Z" stroke="currentColor"
                                            stroke-width="1.8" stroke-linejoin="round" />
                                        <path d="M3 7h18v3H3z" stroke="currentColor" stroke-width="1.8"
                                            stroke-linejoin="round" />
                                        <path d="M12 7v14" stroke="currentColor" stroke-width="1.8" />
                                    </svg>
                                    {{ item.name }}
                                </button>
                            </div>
                        </article>
                    </section>
                </template>
            </div>
        </div>

        <!-- ======== iOS style alert ========== -->
        <div class="ios-alert" v-if="alert.show" @click.self="onCancel">
            <div class="ios-alert__box" role="alertdialog" aria-modal="true">
                <div class="ios-alert__content">
                    <h3 class="ios-alert__title">{{ alert.title }}</h3>
                    <p class="ios-alert__text" v-if="alert.message">{{ alert.message }}</p>
                </div>
                <div class="ios-alert__actions">
                    <button type="button" class="ios-alert__btn ios-alert__btn--plain"
                        v-if="alert.kind === 'confirm'" @click="onCancel">
                        {{ alert.cancelText }}
                    </button>
                    <button type="button" class="ios-alert__btn ios-alert__btn--strong" @click="onConfirm">
                        {{ alert.confirmText }}
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

const lists = ref([]);
const errors = ref([]);
const loading = ref(false);

/* ---------- iOS style alert ---------- */
const alert = ref({
    show: false,
    kind: 'alert',
    title: '',
    message: '',
    confirmText: 'OK',
    cancelText: 'Cancel',
});
let alertResolve = null;

const showAlert = (title, message, confirmText = 'OK') => {
    return new Promise((resolve) => {
        alert.value = { show: true, kind: 'alert', title, message, confirmText, cancelText: 'Cancel' };
        alertResolve = resolve;
    });
};

const showConfirm = (title, message, confirmText = 'Confirm', cancelText = 'Cancel') => {
    return new Promise((resolve) => {
        alert.value = { show: true, kind: 'confirm', title, message, confirmText, cancelText };
        alertResolve = resolve;
    });
};

const closeAlert = (result) => {
    alert.value.show = false;
    if (alertResolve) {
        alertResolve(result);
        alertResolve = null;
    }
};

const onConfirm = () => closeAlert(true);
const onCancel = () => closeAlert(false);

const statusLabel = (status) => {
    if (status == 0) return 'Verification in progress';
    if (status == 1) return 'Credited';
    if (status == 2) return 'Canceled';
    if (status == 3) return 'Ready to claim';
    return 'Reward';
};

const statusClass = (status) => {
    if (status == 0) return 'rw-badge--amber';
    if (status == 1) return 'rw-badge--mint';
    if (status == 2) return 'rw-badge--red';
    if (status == 3) return 'rw-badge--gold';
    return 'rw-badge--blue';
};

const sendRequest = async (id) => {
    const confirmed = await showConfirm(
        'Claim reward?',
        'Your reward will be sent to your main wallet.',
        'Confirm'
    );

    if (confirmed) {
        try {
            const params = {
                id: id,  // Replace with actual parameter value
            };

            const response = await axios.get("/reward/sendrequest", { params });
            console.log("Response:", response);
            rcenterlists();

            await showAlert('Success', 'Your request was sent.');
        } catch (error) {
            if (error.response && error.response.status === 409) {
                // Handle duplicate entry error
                await showAlert('Error', 'You already sent this claim.');
                console.error("Duplicate entry:", error.response.data.message);
            } else if (error.response && error.response.status === 422) {
                // Handle validation errors
                await showAlert('Error', 'Please check your input and try again.');
                console.error("Validation error:", error.response.data.errors);
            } else {
                // Handle other errors
                await showAlert('Error', 'Something went wrong. Please try again.');
                console.error("Error:", error);
            }
        }
    }
};

const rcenterlists = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/reward/allrewardCenterlists");
        lists.value = response.data.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }

}
onMounted(() => {
    rcenterlists();
});

</script>

<style scoped>
/* ============================================================================
   Reward Center — colorful redesign that matches Wallet, Payment and Boost.
   Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .reward-page so other pages do not change.
   ========================================================================== */
.reward-page {
    --r-navy: #0b1a33;
    --r-navy-2: #16386f;
    --r-gold: #e0aa48;
    --r-gold-2: #ffdc92;
    --r-blue: #4f9dff;
    --r-mint: #3ee0b0;
    --r-violet: #8b6bff;
    --r-pink: #ff7bc0;
    --r-line: #e6eaf2;
    --r-ink: #101a2b;
    --r-muted: #67738a;
    --r-surface: #ffffff;
    --r-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(224, 170, 72, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(139, 107, 255, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--r-ink);
}

/* ---------- Full width / full height layout ---------- */
.reward-page > .dashboard_main_content {
    min-width: 0;
}

.reward-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 16px 24px;
}

.reward-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

/* ---------- Page head ---------- */
.reward-page .rw-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
    padding: 14px 18px;
    border-radius: 18px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(224, 170, 72, 0.34), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(139, 107, 255, 0.4), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #2b1f63 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.reward-page .rw-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.reward-page .rw-head__glow--a {
    top: -60px;
    right: 8%;
    width: 190px;
    height: 190px;
    background: rgba(79, 157, 255, 0.5);
}

.reward-page .rw-head__glow--b {
    bottom: -80px;
    left: 26%;
    width: 210px;
    height: 210px;
    background: rgba(62, 224, 176, 0.32);
}

.reward-page .rw-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.reward-page .rw-eyebrow {
    margin: 0 0 3px;
    color: var(--r-gold-2);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.reward-page .rw-title {
    margin: 0;
    color: #ffffff;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.reward-page .rw-sub {
    margin: 4px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 12px;
}

.reward-page .rw-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 7px 14px 7px 8px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    box-shadow: 0 12px 26px -20px rgba(0, 0, 0, 0.9);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
}

.reward-page .rw-chip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: linear-gradient(140deg, #ffd07a, var(--r-gold));
    box-shadow: 0 8px 18px -10px rgba(224, 170, 72, 0.95);
    color: #4a2f05;
}

.reward-page .rw-chip__ico svg {
    width: 16px;
    height: 16px;
}

.reward-page .rw-chip__text {
    display: inline-flex;
    align-items: baseline;
    gap: 5px;
    color: rgba(255, 255, 255, 0.9);
}

.reward-page .rw-chip__text strong {
    color: var(--r-gold-2);
    font-size: 16px;
    font-weight: 800;
}

/* ---------- Loading ---------- */
.reward-page .rw-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 45vh;
}

/* ---------- Empty state ---------- */
.reward-page .rw-empty {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1 1 auto;
    padding: 54px 24px;
    border: 1px solid var(--r-line);
    border-radius: var(--r-radius);
    background:
        radial-gradient(80% 120% at 0% 0%, rgba(224, 170, 72, 0.16), transparent 60%),
        radial-gradient(80% 120% at 100% 0%, rgba(139, 107, 255, 0.16), transparent 60%),
        radial-gradient(90% 120% at 50% 120%, rgba(62, 224, 176, 0.16), transparent 60%),
        #ffffff;
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.55);
    text-align: center;
}

.reward-page .rw-empty::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--r-gold), var(--r-pink), var(--r-violet), var(--r-blue), var(--r-mint));
}

.reward-page .rw-empty__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 72px;
    height: 72px;
    margin-bottom: 10px;
    border-radius: 20px;
    background: linear-gradient(145deg, var(--r-navy-2), var(--r-navy));
    box-shadow: 0 18px 34px -20px rgba(11, 26, 51, 0.9);
    color: var(--r-gold-2);
}

.reward-page .rw-empty__ico svg {
    width: 34px;
    height: 34px;
}

.reward-page .rw-empty__title {
    margin: 0;
    color: var(--r-navy);
    font-size: 20px;
    font-weight: 700;
}

.reward-page .rw-empty__text {
    margin: 4px 0 0;
    color: var(--r-muted);
    font-size: 13.5px;
}

/* ---------- Grid ---------- */
.reward-page .rw-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 12px;
    width: 100%;
}

/* ---------- Card ---------- */
.reward-page .rw-card {
    --tone: #e0aa48;
    --tone-2: #ffdc92;
    --tone-soft: rgba(224, 170, 72, 0.26);
    --tint: #fdf6e7;

    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border: 1px solid var(--r-line);
    border-radius: var(--r-radius);
    background: var(--r-surface);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.reward-page .rw-card.rw-tone-1 {
    --tone: #4f9dff;
    --tone-2: #a8d4ff;
    --tone-soft: rgba(79, 157, 255, 0.24);
    --tint: #eaf3ff;
}

.reward-page .rw-card.rw-tone-2 {
    --tone: #22c79a;
    --tone-2: #a6ffe4;
    --tone-soft: rgba(34, 199, 154, 0.24);
    --tint: #e8fbf5;
}

.reward-page .rw-card.rw-tone-3 {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.24);
    --tint: #f0edff;
}

.reward-page .rw-card.rw-tone-4 {
    --tone: #ff7bc0;
    --tone-2: #ffc2e2;
    --tone-soft: rgba(255, 123, 192, 0.24);
    --tint: #ffeef7;
}

.reward-page .rw-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 30px 58px -30px rgba(11, 26, 51, 0.7), 0 0 0 1px var(--tone-soft);
}

.reward-page .rw-card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    z-index: 2;
    height: 5px;
    background: linear-gradient(90deg, var(--tone), var(--tone-2));
}

.reward-page .rw-card__media {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 146px;
    padding: 10px;
    background:
        radial-gradient(120% 130% at 12% 0%, var(--tone-soft), transparent 62%),
        radial-gradient(120% 130% at 100% 100%, rgba(255, 255, 255, 0.9), transparent 60%),
        linear-gradient(160deg, var(--tint) 0%, #f6f8fe 100%);
}

.reward-page .rw-card__img {
    display: block;
    width: 100%;
    height: 110px;
    border-radius: 12px;
    object-fit: contain;
    filter: drop-shadow(0 14px 22px rgba(11, 26, 51, 0.22));
}

.reward-page .rw-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 3;
    pointer-events: none;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.02em;
    backdrop-filter: blur(6px);
}

.reward-page .rw-badge__dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.reward-page .rw-badge--gold {
    border-color: rgba(224, 170, 72, 0.4);
    background: rgba(255, 220, 146, 0.85);
    color: #7a4c05;
}

.reward-page .rw-badge--amber {
    border-color: rgba(255, 149, 0, 0.35);
    background: rgba(255, 229, 189, 0.9);
    color: #8a4b00;
}

.reward-page .rw-badge--mint {
    border-color: rgba(30, 182, 148, 0.35);
    background: rgba(196, 255, 238, 0.9);
    color: #0b6a55;
}

.reward-page .rw-badge--red {
    border-color: rgba(229, 72, 77, 0.35);
    background: rgba(255, 214, 215, 0.9);
    color: #a1262b;
}

.reward-page .rw-badge--blue {
    border-color: rgba(58, 124, 240, 0.3);
    background: rgba(213, 234, 255, 0.9);
    color: #14508f;
}

.reward-page .rw-card__body {
    position: relative;
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    gap: 6px;
    padding: 12px 14px 14px;
    border-top: 1px solid rgba(255, 255, 255, 0.7);
    background: linear-gradient(180deg, #ffffff 0%, var(--tint) 100%);
}

.reward-page .rw-card__name {
    position: relative;
    margin: 0;
    padding-left: 12px;
    color: var(--r-navy);
    font-size: 15px;
    font-weight: 700;
    line-height: 1.35;
}

.reward-page .rw-card__name::before {
    content: "";
    position: absolute;
    top: 4px;
    bottom: 3px;
    left: 0;
    width: 4px;
    border-radius: 999px;
    background: linear-gradient(180deg, var(--tone), var(--tone-2));
}

.reward-page .rw-card__note {
    margin: 0 0 10px;
    color: #5b6880;
    font-size: 12.5px;
    line-height: 1.5;
}

/* ---------- Buttons ---------- */
.reward-page .rw-btn {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    margin-top: auto;
    padding: 12px 16px;
    border: 1px solid transparent;
    border-radius: 13px;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
}

.reward-page .rw-btn svg {
    width: 17px;
    height: 17px;
    flex: 0 0 auto;
}

.reward-page .rw-btn--claim {
    background: linear-gradient(135deg, #ffd07a 0%, var(--r-gold) 45%, #c98a2b 100%);
    box-shadow: 0 16px 30px -18px rgba(224, 170, 72, 0.95);
    color: #3a2405;
}

.reward-page .rw-btn--claim::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    left: -60%;
    width: 40%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.5), transparent);
    transform: skewX(-18deg);
    transition: left 0.55s ease;
}

.reward-page .rw-btn--claim:hover::after {
    left: 130%;
}

.reward-page .rw-btn--claim:hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
}

.reward-page .rw-btn--claim:active {
    transform: translateY(0) scale(0.99);
}

.reward-page .rw-btn--claim:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px rgba(224, 170, 72, 0.35);
}

.reward-page .rw-btn--done {
    border-color: var(--tone-soft);
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.9), transparent),
        var(--tint);
    color: #6b7691;
    cursor: not-allowed;
    opacity: 1;
}

.reward-page .rw-btn--done svg {
    color: var(--tone);
}

/* ---------- iOS style alert ---------- */
.ios-alert {
    position: fixed;
    inset: 0;
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(6, 12, 24, 0.42);
    backdrop-filter: blur(6px);
    animation: iosFade 0.18s ease-out;
}

.ios-alert__box {
    overflow: hidden;
    width: 100%;
    max-width: 280px;
    border-radius: 16px;
    background: rgba(252, 252, 253, 0.98);
    box-shadow: 0 24px 60px -18px rgba(6, 12, 24, 0.55);
    text-align: center;
    animation: iosPop 0.2s cubic-bezier(0.2, 1.2, 0.4, 1);
}

.ios-alert__content {
    padding: 20px 18px 17px;
}

.ios-alert__title {
    margin: 0;
    color: #111318;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.3;
    letter-spacing: -0.01em;
}

.ios-alert__text {
    margin: 5px 0 0;
    color: #3c3f46;
    font-size: 13px;
    line-height: 1.45;
}

.ios-alert__actions {
    display: flex;
    border-top: 1px solid rgba(60, 60, 67, 0.18);
}

.ios-alert__btn {
    flex: 1 1 0;
    min-height: 44px;
    padding: 10px 12px;
    border: 0;
    background: transparent;
    color: #007aff;
    font-size: 17px;
    font-weight: 400;
    line-height: 1.2;
    cursor: pointer;
    transition: background 0.15s ease;
}

.ios-alert__btn:active {
    background: rgba(0, 0, 0, 0.06);
}

.ios-alert__btn--strong {
    font-weight: 600;
    border-left: 1px solid rgba(60, 60, 67, 0.18);
}

.ios-alert__btn--plain + .ios-alert__btn--strong {
    border-left: 1px solid rgba(60, 60, 67, 0.18);
}

.ios-alert__btn--plain {
    font-weight: 400;
}

@keyframes iosFade {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

@keyframes iosPop {
    from {
        opacity: 0;
        transform: scale(1.08);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 1599.98px) {
    .reward-page .rw-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (max-width: 1199.98px) {
    .reward-page .dashboard__content {
        padding: 80px 18px 20px;
    }

    .reward-page .rw-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 991px) {
    .reward-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .reward-page .rw-title {
        font-size: 19px;
    }
}

@media (max-width: 767px) {
    .reward-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .reward-page .rw-head {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        margin-bottom: 12px;
        padding: 14px 16px;
        border-radius: 16px;
    }

    .reward-page .rw-chip {
        width: 100%;
        justify-content: flex-start;
    }

    .reward-page .rw-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
}

@media (max-width: 575px) {
    .reward-page .rw-title {
        font-size: 18px;
    }

    .reward-page .rw-card__media {
        height: 140px;
    }

    .reward-page .rw-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>

<template>
    <div class="dashboard show loan-page">
        <title>Loan Center</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="ln-head">
                    <span class="ln-head__glow ln-head__glow--a"></span>
                    <span class="ln-head__glow ln-head__glow--b"></span>

                    <div class="ln-head__text">
                        <p class="ln-eyebrow">Loans</p>
                        <h1 class="ln-title">Loan Center</h1>
                        <p class="ln-sub">Choose a loan plan and send your request.</p>
                    </div>

                    <div class="ln-chip">
                        <span class="ln-chip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 9.5 12 4l9 5.5" stroke="currentColor" stroke-width="1.8"
                                    stroke-linejoin="round" />
                                <path d="M5 10v8M10 10v8M14 10v8M19 10v8" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" />
                                <path d="M3 20h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="ln-chip__text">
                            <strong>{{ lists.length }}</strong>
                            {{ lists.length === 1 ? 'plan' : 'plans' }}
                        </span>
                    </div>
                </header>

                <!-- Loading -->
                <div class="ln-loading" v-if="loading">
                    <Loader />
                </div>

                <template v-else>
                    <!-- Empty state -->
                    <section class="ln-empty" v-if="!lists.length">
                        <span class="ln-empty__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 9.5 12 4l9 5.5" stroke="currentColor" stroke-width="1.8"
                                    stroke-linejoin="round" />
                                <path d="M5 10v8M10 10v8M14 10v8M19 10v8" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" />
                                <path d="M3 20h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </span>
                        <h2 class="ln-empty__title">No loan plans yet</h2>
                        <p class="ln-empty__text">Loan plans appear here when they are available.</p>
                    </section>

                    <!-- Loan cards -->
                    <section class="ln-grid" v-else>
                        <article class="ln-card" v-for="(item, index) in lists" :key="item.id"
                            :class="'ln-tone-' + (index % 5)">
                            <div class="ln-card__media">
                                <span class="ln-badge" :class="badgeClass(item)">
                                    <span class="ln-badge__dot"></span>
                                    {{ badgeText(item) }}
                                </span>

                                <img :src="item.thumnail_img" class="ln-card__img" :alt="'Loan plan'"
                                    @error="(e) => (e.target.style.display = 'none')">
                            </div>

                            <div class="ln-card__body">
                                <h3 class="ln-card__name">{{ item.name }}</h3>

                                <p class="ln-card__note" v-if="!canApply(item)">
                                    {{ requestStatus(item) === 0
                                        ? 'Request sent. Verification is in progress.'
                                        : 'Your request has been approved and disbursed.' }}
                                </p>
                                <p class="ln-card__note" v-else-if="isRequested(item) && requestStatus(item) === 2">
                                    Your previous request was rejected. You can apply again.
                                </p>
                                <p class="ln-card__note" v-else>
                                    Ready to request. Tap the button to send your loan request.
                                </p>

                                <!-- Requested plans are read only, no further interaction -->
                                <button v-if="!canApply(item)" type="button" class="ln-btn ln-btn--done" disabled
                                    aria-disabled="true">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    {{ buttonText(item) }}
                                </button>

                                <button v-else type="button" class="ln-btn ln-btn--apply"
                                    :disabled="sendingId !== null"
                                    v-on:click="sendRequest(item)">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>
                                    {{ sendingId === item.id ? 'Sending…' : buttonText(item) }}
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
const sendingId = ref(null); // id of the plan currently being requested

/* ---------- Duplicate request helpers ---------- */
// The loan_request history (returned by the API as has_request) decides whether
// a plan is read only. The legacy id/loan_id match is only a fallback for
// older API payloads that do not carry the has_request flag.
const isRequested = (item) => {
    if (!item) return false;

    if (item.has_request === true || item.has_request === 1) return true;
    if (item.has_request === false || item.has_request === 0) return false;

    return item.loan_id !== '' && item.loan_id !== null && item.loan_id !== undefined
        && Number(item.loan_id) === Number(item.id);
};

// 0 = Review, 1 = Approved/Disbursed, 2 = Rejected
const requestStatus = (item) => (isRequested(item) ? Number(item.loan_status) : null);

// Rejected (2) and plans with no request stay available for a new request.
const canApply = (item) => !isRequested(item) || requestStatus(item) === 2;

// Badge: status 0 -> Pending, status 1 -> Disbursed, otherwise Available.
const badgeClass = (item) => {
    if (!canApply(item)) return 'ln-badge--sent';
    if (requestStatus(item) === 2) return 'ln-badge--amber';
    return 'ln-badge--gold';
};

const badgeText = (item) => {
    if (!canApply(item)) {
        return requestStatus(item) === 0 ? 'Pending' : 'Disbursed';
    }
    return 'Available';
};

// Button label: In Review (0) / Approved (1) / Apply (2 or no request).
const buttonText = (item) => {
    if (canApply(item)) return 'Apply';
    return requestStatus(item) === 0 ? 'In Review' : 'Approved';
};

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

const showConfirm = (title, message, confirmText = 'Yes', cancelText = 'Cancel') => {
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

const sendRequest = async (item) => {
    // Guard: never allow a second request while one is already in review or
    // approved. Rejected plans are allowed to apply again.
    if (sendingId.value !== null || !canApply(item)) {
        return;
    }

    const confirmed = await showConfirm(
        "Are you sure?",
        "Your loan request will be sent for checking.",
        "Yes"
    );

    if (!confirmed) {
        return;
    }

    try {
        sendingId.value = item.id;

        const params = {
            id: item.id,  // Replace with actual parameter value
        };

        const response = await axios.get("/loan/sendrequest", { params });
        console.log("Response:", response);

        // Refresh so this plan immediately becomes read only ("Already Sent").
        await rcenterlists();

        await showAlert("Success", "Your request was sent.");
    } catch (error) {
        const status = error.response && error.response.status;
        const serverMessage = error.response && error.response.data && error.response.data.message;

        if (status === 409) {
            // Duplicate request rejected by the backend.
            await showAlert("Error", serverMessage || "You have already submitted a request for this loan plan.");
            console.error("Duplicate entry:", serverMessage);
            // Re-sync so the card switches to "Already Sent".
            await rcenterlists();
        } else if (status === 404) {
            await showAlert("Error", serverMessage || "Loan plan not found.");
        } else if (status === 422) {
            // Handle validation errors
            await showAlert("Error", "Please check your input and try again.");
            console.error("Validation error:", error.response.data.errors);
        } else {
            // Handle other errors
            await showAlert("Error", "Something went wrong. Please try again.");
            console.error("Error:", error);
        }
    } finally {
        sendingId.value = null;
    }
};

const rcenterlists = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/loan/allloanCenterlists");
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
   Loan Center — colorful redesign that matches Reward, Wallet and Payment.
   Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .loan-page so other pages do not change.
   ========================================================================== */
.loan-page {
    --l-navy: #0b1a33;
    --l-navy-2: #16386f;
    --l-gold: #e0aa48;
    --l-gold-2: #ffdc92;
    --l-blue: #4f9dff;
    --l-mint: #3ee0b0;
    --l-violet: #8b6bff;
    --l-pink: #ff7bc0;
    --l-line: #e6eaf2;
    --l-ink: #101a2b;
    --l-muted: #67738a;
    --l-surface: #ffffff;
    --l-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(224, 170, 72, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(139, 107, 255, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--l-ink);
}

/* ---------- Full width / full height layout ---------- */
.loan-page > .dashboard_main_content {
    min-width: 0;
}

.loan-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.loan-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

/* ---------- Page head ---------- */
.loan-page .ln-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    padding: 22px 24px;
    border-radius: 22px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(224, 170, 72, 0.34), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(79, 157, 255, 0.42), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #24306b 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.loan-page .ln-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.loan-page .ln-head__glow--a {
    top: -60px;
    right: 8%;
    width: 190px;
    height: 190px;
    background: rgba(139, 107, 255, 0.5);
}

.loan-page .ln-head__glow--b {
    bottom: -80px;
    left: 26%;
    width: 210px;
    height: 210px;
    background: rgba(62, 224, 176, 0.32);
}

.loan-page .ln-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.loan-page .ln-eyebrow {
    margin: 0 0 6px;
    color: var(--l-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.loan-page .ln-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.loan-page .ln-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

.loan-page .ln-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 16px 9px 10px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    box-shadow: 0 12px 26px -20px rgba(0, 0, 0, 0.9);
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
}

.loan-page .ln-chip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(140deg, #ffd07a, var(--l-gold));
    box-shadow: 0 8px 18px -10px rgba(224, 170, 72, 0.95);
    color: #4a2f05;
}

.loan-page .ln-chip__ico svg {
    width: 16px;
    height: 16px;
}

.loan-page .ln-chip__text {
    display: inline-flex;
    align-items: baseline;
    gap: 5px;
    color: rgba(255, 255, 255, 0.9);
}

.loan-page .ln-chip__text strong {
    color: var(--l-gold-2);
    font-size: 16px;
    font-weight: 800;
}

/* ---------- Loading ---------- */
.loan-page .ln-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 45vh;
}

/* ---------- Empty state ---------- */
.loan-page .ln-empty {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1 1 auto;
    padding: 54px 24px;
    border: 1px solid var(--l-line);
    border-radius: var(--l-radius);
    background:
        radial-gradient(80% 120% at 0% 0%, rgba(224, 170, 72, 0.16), transparent 60%),
        radial-gradient(80% 120% at 100% 0%, rgba(79, 157, 255, 0.16), transparent 60%),
        radial-gradient(90% 120% at 50% 120%, rgba(62, 224, 176, 0.16), transparent 60%),
        #ffffff;
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.55);
    text-align: center;
}

.loan-page .ln-empty::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--l-gold), var(--l-pink), var(--l-violet), var(--l-blue), var(--l-mint));
}

.loan-page .ln-empty__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 72px;
    height: 72px;
    margin-bottom: 10px;
    border-radius: 20px;
    background: linear-gradient(145deg, var(--l-navy-2), var(--l-navy));
    box-shadow: 0 18px 34px -20px rgba(11, 26, 51, 0.9);
    color: var(--l-gold-2);
}

.loan-page .ln-empty__ico svg {
    width: 34px;
    height: 34px;
}

.loan-page .ln-empty__title {
    margin: 0;
    color: var(--l-navy);
    font-size: 20px;
    font-weight: 700;
}

.loan-page .ln-empty__text {
    margin: 4px 0 0;
    color: var(--l-muted);
    font-size: 13.5px;
}

/* ---------- Grid ---------- */
.loan-page .ln-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 18px;
    width: 100%;
}

/* ---------- Card ---------- */
.loan-page .ln-card {
    --tone: #e0aa48;
    --tone-2: #ffdc92;
    --tone-soft: rgba(224, 170, 72, 0.26);
    --tint: #fdf6e7;

    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border: 1px solid var(--l-line);
    border-radius: var(--l-radius);
    background: var(--l-surface);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.loan-page .ln-card.ln-tone-1 {
    --tone: #4f9dff;
    --tone-2: #a8d4ff;
    --tone-soft: rgba(79, 157, 255, 0.24);
    --tint: #eaf3ff;
}

.loan-page .ln-card.ln-tone-2 {
    --tone: #22c79a;
    --tone-2: #a6ffe4;
    --tone-soft: rgba(34, 199, 154, 0.24);
    --tint: #e8fbf5;
}

.loan-page .ln-card.ln-tone-3 {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.24);
    --tint: #f0edff;
}

.loan-page .ln-card.ln-tone-4 {
    --tone: #ff7bc0;
    --tone-2: #ffc2e2;
    --tone-soft: rgba(255, 123, 192, 0.24);
    --tint: #ffeef7;
}

.loan-page .ln-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 30px 58px -30px rgba(11, 26, 51, 0.7), 0 0 0 1px var(--tone-soft);
}

.loan-page .ln-card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    z-index: 2;
    height: 5px;
    background: linear-gradient(90deg, var(--tone), var(--tone-2));
}

.loan-page .ln-card__media {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 168px;
    padding: 16px;
    background:
        radial-gradient(120% 130% at 12% 0%, var(--tone-soft), transparent 62%),
        radial-gradient(120% 130% at 100% 100%, rgba(255, 255, 255, 0.9), transparent 60%),
        linear-gradient(160deg, var(--tint) 0%, #f6f8fe 100%);
}

.loan-page .ln-card__img {
    display: block;
    max-width: 100%;
    max-height: 150px;
    border-radius: 12px;
    object-fit: contain;
    filter: drop-shadow(0 14px 22px rgba(11, 26, 51, 0.22));
}

.loan-page .ln-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 1;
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

.loan-page .ln-badge__dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.loan-page .ln-badge--gold {
    border-color: rgba(224, 170, 72, 0.4);
    background: rgba(255, 220, 146, 0.85);
    color: #7a4c05;
}

.loan-page .ln-badge--amber {
    border-color: rgba(255, 149, 0, 0.35);
    background: rgba(255, 229, 189, 0.9);
    color: #8a4b00;
}

/* Already requested: read-only "Already Sent" badge */
.loan-page .ln-badge--sent {
    border-color: rgba(62, 224, 176, 0.45);
    background: rgba(198, 255, 238, 0.92);
    color: #0b6b52;
}

.loan-page .ln-card__body {
    position: relative;
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    gap: 6px;
    padding: 16px 18px 18px;
    border-top: 1px solid rgba(255, 255, 255, 0.7);
    background: linear-gradient(180deg, #ffffff 0%, var(--tint) 100%);
}

.loan-page .ln-card__name {
    position: relative;
    margin: 0;
    padding-left: 12px;
    color: var(--l-navy);
    font-size: 15px;
    font-weight: 700;
    line-height: 1.35;
}

.loan-page .ln-card__name::before {
    content: "";
    position: absolute;
    top: 4px;
    bottom: 3px;
    left: 0;
    width: 4px;
    border-radius: 999px;
    background: linear-gradient(180deg, var(--tone), var(--tone-2));
}

.loan-page .ln-card__note {
    margin: 0 0 10px;
    color: #5b6880;
    font-size: 12.5px;
    line-height: 1.5;
}

/* ---------- Buttons ---------- */
.loan-page .ln-btn {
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

.loan-page .ln-btn svg {
    width: 17px;
    height: 17px;
    flex: 0 0 auto;
}

.loan-page .ln-btn--apply {
    background: linear-gradient(135deg, #ffd07a 0%, var(--l-gold) 45%, #c98a2b 100%);
    box-shadow: 0 16px 30px -18px rgba(224, 170, 72, 0.95);
    color: #3a2405;
}

.loan-page .ln-btn--apply::after {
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

.loan-page .ln-btn--apply:hover::after {
    left: 130%;
}

.loan-page .ln-btn--apply:hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
}

.loan-page .ln-btn--apply:active {
    transform: translateY(0) scale(0.99);
}

.loan-page .ln-btn--apply:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px rgba(224, 170, 72, 0.35);
}

.loan-page .ln-btn--done {
    border-color: var(--tone-soft);
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.9), transparent),
        var(--tint);
    color: #6b7691;
    cursor: not-allowed;
    opacity: 1;
}

.loan-page .ln-btn--done svg {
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
@media (max-width: 1199.98px) {
    .loan-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991px) {
    .loan-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .loan-page .ln-title {
        font-size: 22px;
    }
}

@media (max-width: 767px) {
    .loan-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .loan-page .ln-head {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 14px;
        padding: 18px 18px 20px;
        border-radius: 18px;
    }

    .loan-page .ln-chip {
        width: 100%;
        justify-content: flex-start;
    }

    .loan-page .ln-grid {
        grid-template-columns: repeat(auto-fill, minmax(100%, 1fr));
        gap: 14px;
    }
}

@media (max-width: 575px) {
    .loan-page .ln-title {
        font-size: 20px;
    }

    .loan-page .ln-card__media {
        min-height: 140px;
    }
}
</style>

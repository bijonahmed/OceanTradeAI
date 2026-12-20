<template>
    <div class="dashboard show wd-page">
        <title>Withdraw</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <div class="wd-wrap">
                    <div class="wd-loading" v-if="loading">
                        <Loader />
                    </div>

                    <a href="#" class="wd-back" @click.prevent="goBack" aria-label="Go back">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M19 12H5M5 12l6-6M5 12l6 6" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>

                    <!-- Page head -->
                    <header class="wd-head">
                        <span class="wd-head__glow wd-head__glow--a"></span>
                        <span class="wd-head__glow wd-head__glow--b"></span>

                        <div class="wd-head__text">
                            <p class="wd-eyebrow">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 16V5.6M12 5.6 8.4 9.2M12 5.6l3.6 3.6" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M4.5 15.5v2.9A2.1 2.1 0 0 0 6.6 20.5h10.8a2.1 2.1 0 0 0 2.1-2.1v-2.9"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                                Wallet · Withdraw
                            </p>
                            <h1 class="wd-title">Withdraw USDT</h1>
                            <p class="wd-sub">Enter the amount and your withdrawal pin. The funds go to your saved
                                address.</p>
                        </div>

                        <div class="wd-chip">
                            <span class="wd-chip__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3.5 8.5 12 4l8.5 4.5v7L12 20l-8.5-4.5v-7Z" stroke="currentColor"
                                        stroke-width="1.7" stroke-linejoin="round" />
                                    <path d="M12 4v16" stroke="currentColor" stroke-width="1.5" opacity=".6" />
                                </svg>
                            </span>
                            <div>
                                <span class="wd-chip__label">Available balance</span>
                                <strong>{{ depositAmount }} USDT</strong>
                            </div>
                        </div>
                    </header>

                    <!-- Loan warning -->
                    <div class="wd-loan" v-if="Number(loanBalance) > 0">
                        <span class="wd-loan__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 4.2 21 19H3L12 4.2Z" stroke="currentColor" stroke-width="1.8"
                                    stroke-linejoin="round" />
                                <path d="M12 10v4.2M12 16.6v.2" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                        <p>
                            You still have a loan of <strong>{{ loanBalance }} USDT</strong>. Please pay the loan
                            through this link.
                            <nuxt-link to="/dashboard/loan-request-send" class="wd-loan__link">Pay loan</nuxt-link>
                        </p>
                    </div>

                    <form @submit.prevent="submit" class="wd-form" id="formrest">
                        <!-- Amount -->
                        <section class="wd-card">
                            <div class="wd-tip">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.6" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M12 10.6v5.2M12 7.8v.4" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                                <span>Minimum withdraw is {{ minimum_withdrawal }} USDT. Maximum is
                                    {{ maximum_withdrawal }} USDT.</span>
                            </div>

                            <div class="wd-field">
                                <label class="wd-label" for="wd-amount">Withdrawal Amount</label>
                                <div class="wd-input">
                                    <span class="wd-input__pre">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" fill="#26a17b" />
                                            <path d="M12 6v12" stroke="#fff" stroke-width="2.2" stroke-linecap="round" />
                                            <path d="M8 8.2h8M8 11.2h8" stroke="#fff" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <input type="text" id="wd-amount" class="form-control"
                                        inputmode="decimal" v-model="withdrawal_amount"
                                        @keypress="isNumber($event)">
                                    <span class="wd-input__suf">USDT</span>
                                </div>
                                <span class="text-danger" v-if="errors.withdrawal_amount">{{
                                    errors.withdrawal_amount[0] }}</span>
                                <span class="text-danger" v-if="errors.error_usdt">{{ errors.error_usdt[0] }}</span>
                                <span class="text-danger" v-if="errors.error_minim_usdt">{{
                                    errors.error_minim_usdt[0] }}</span>
                                <p class="wd-hint">Current balance: <strong>{{ depositAmount }} USDT</strong></p>
                            </div>
                        </section>

                        <!-- Address + pin -->
                        <section class="wd-card">
                            <div class="wd-sec-head">
                                <span class="wd-sec-ico">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 3.6 19.5 7v6c0 4.3-3.1 7.7-7.5 9.2C7.6 20.7 4.5 17.3 4.5 13V7L12 3.6Z"
                                            stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                        <path d="m8.8 12 2.2 2.2 4.2-4.4" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div>
                                    <h2>Confirm withdrawal</h2>
                                    <p>Check your saved address and enter your pin.</p>
                                </div>
                            </div>

                            <div class="wd-field">
                                <label class="wd-label">Withdrawal Address</label>
                                <div class="wd-input">
                                    <span class="wd-input__pre">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 8.2A2.2 2.2 0 0 1 6.2 6h3l1.6 2H17.8A2.2 2.2 0 0 1 20 10.2v6.6a2.2 2.2 0 0 1-2.2 2.2H6.2A2.2 2.2 0 0 1 4 16.8V8.2Z"
                                                stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                            <path d="M15.5 14.5h1.5" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <input type="text" :value="wallet_address" disabled class="form-control">
                                </div>
                                <span class="text-danger" v-if="errors.wallet_address">{{
                                    errors.wallet_address[0] }}</span>
                            </div>

                            <div class="wd-field">
                                <label class="wd-label" for="wd-pin">Withdrawal Pin</label>
                                <div class="wd-input">
                                    <span class="wd-input__pre">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <rect x="4.5" y="10.5" width="15" height="10" rx="2.6"
                                                stroke="currentColor" stroke-width="1.8" />
                                            <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" />
                                            <path d="M12 14.4v2.4" stroke="currentColor" stroke-width="1.9"
                                                stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <input type="password" id="wd-pin" class="form-control"
                                        v-model="withdrawal_pin">
                                </div>
                                <span class="text-danger" v-if="errors.withdrawal_pin">{{
                                    errors.withdrawal_pin[0] }}</span>
                            </div>

                            <button type="submit" class="btn-action style-1 wd-submit" :disabled="submitting || Number(loanBalance) > 0">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>{{ submitting ? 'Sending…' : 'Confirm Withdraw' }}</span>
                            </button>
                        </section>
                    </form>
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

import swal from "sweetalert2";
import { useUserStore } from "~~/stores/user";
const userStore = useUserStore();
const router = useRouter()

definePageMeta({
    middleware: "is-logged-out",
});

const withdrawal_pin = ref("");
const errors = ref({});
const withdrawal_amount = ref("");
const loanBalance = ref(0);
const loading = ref(false);
const submitting = ref(false);

const depositAmount = ref(0);
const maximum_withdrawal = ref(0);
const minimum_withdrawal = ref(0);
const wallet_address = ref("");

const goBack = () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        router.push('/dashboard/wallet');
    }
};

const submit = () => {
    if (submitting.value) return;
    submitting.value = true;
    errors.value = {};

    const formData = new FormData();
    formData.append("withdrawal_amount", withdrawal_amount.value);
    formData.append("wallet_address", wallet_address.value);
    formData.append("withdrawal_pin", withdrawal_pin.value);
    const headers = {
        "Content-Type": "multipart/form-data",
    };

    axios
        .post("/deposit/withdrawRequest", formData, { headers })
        .then(() => {
            withdrawal_amount.value = "";
            withdrawal_pin.value = "";
            success_noti();
            router.push("/dashboard/wallet");
        })
        .catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors || {};
            } else {
                console.error("An error occurred:", error);
                error_noti();
            }
        })
        .finally(() => {
            submitting.value = false;
        });
};

const isNumber = ($event) => {
    let keyCode = $event.keyCode ? $event.keyCode : $event.which;
    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) {
        $event.preventDefault();
    }
};

const success_noti = () => {
    swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = swal.stopTimer;
            toast.onmouseleave = swal.resumeTimer;
        },
    }).fire({
        icon: "success",
        title: "Successfully send your withdrawal request",
    });
};

const error_noti = () => {
    swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = swal.stopTimer;
            toast.onmouseleave = swal.resumeTimer;
        },
    }).fire({
        icon: "error",
        title: "Something went wrong. Please try again.",
    });
};

const fetchDepositData = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/deposit/getDepositfetchdata", {});
        depositAmount.value = response.data.depositAmount;
        maximum_withdrawal.value = response.data.withdrawData.maximum_withdrawal;
        minimum_withdrawal.value = response.data.withdrawData.minimum_withdrawal;
        wallet_address.value = response.data.walletAddress.wallet_address;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const checkLoanDueYesNo = async () => {
    try {
        const response = await axios.get("/loan/userWiseLoanCheck", {});
        loanBalance.value = response.data.loanBalance;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

onMounted(() => {
    checkLoanDueYesNo();
    fetchDepositData();
})
</script>

<style scoped>
/* ============================================================================
   Withdraw — colorful redesign that matches Deposit confirm, Profile, Security,
   KYC and Pricing. Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .wd-page so other pages do not change.
   ========================================================================== */
.wd-page {
    --wd-navy: #0b1a33;
    --wd-navy-2: #16386f;
    --wd-gold: #e0aa48;
    --wd-gold-2: #ffdc92;
    --wd-blue: #4f9dff;
    --wd-mint: #3ee0b0;
    --wd-line: #e6eaf2;
    --wd-ink: #101a2b;
    --wd-muted: #67738a;
    --wd-surface: #ffffff;
    --wd-danger: #e0344f;
    --wd-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(62, 224, 176, 0.14), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(79, 157, 255, 0.16), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--wd-ink);
}

/* ---------- Layout ---------- */
.wd-page > .dashboard_main_content {
    min-width: 0;
}

.wd-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.wd-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

.wd-page .wd-wrap {
    width: 100%;
    max-width: 720px;
    margin: 0 auto;
}

.wd-page .wd-loading {
    display: flex;
    justify-content: center;
    padding: 8px 0;
}

/* ---------- Back link ---------- */
.wd-page .wd-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    margin-bottom: 14px;
    border: 1px solid var(--wd-line);
    border-radius: 12px;
    background: var(--wd-surface);
    color: var(--wd-navy-2);
    box-shadow: 0 10px 22px -18px rgba(11, 26, 51, 0.7);
    transition: transform 0.25s ease, box-shadow 0.25s ease, color 0.25s ease, border-color 0.25s ease;
}

.wd-page .wd-back svg {
    width: 18px;
    height: 18px;
}

.wd-page .wd-back:hover {
    transform: translateX(-3px);
    border-color: rgba(79, 157, 255, 0.55);
    color: var(--wd-blue);
    box-shadow: 0 14px 26px -16px rgba(79, 157, 255, 0.7);
}

/* ---------- Page head ---------- */
.wd-page .wd-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    padding: 22px 24px;
    border-radius: 22px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(62, 224, 176, 0.3), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(79, 157, 255, 0.4), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #2b1f63 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.wd-page .wd-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.wd-page .wd-head__glow--a {
    top: -60px;
    right: 8%;
    width: 180px;
    height: 180px;
    background: rgba(62, 224, 176, 0.45);
}

.wd-page .wd-head__glow--b {
    bottom: -80px;
    left: 24%;
    width: 200px;
    height: 200px;
    background: rgba(224, 170, 72, 0.34);
}

.wd-page .wd-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.wd-page .wd-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 0 0 6px;
    color: var(--wd-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.wd-page .wd-eyebrow svg {
    width: 14px;
    height: 14px;
}

.wd-page .wd-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.wd-page .wd-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

/* balance chip */
.wd-page .wd-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 15px 9px 11px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.09);
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
}

.wd-page .wd-chip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(62, 224, 176, 0.22);
    color: var(--wd-mint);
}

.wd-page .wd-chip__ico svg {
    width: 18px;
    height: 18px;
}

.wd-page .wd-chip__label {
    display: block;
    color: rgba(233, 240, 255, 0.78);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
}

.wd-page .wd-chip strong {
    display: block;
    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

/* ---------- Loan warning ---------- */
.wd-page .wd-loan {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 16px;
    padding: 14px 16px;
    border: 1px solid rgba(224, 52, 79, 0.3);
    border-radius: 14px;
    background: linear-gradient(180deg, rgba(224, 52, 79, 0.1), rgba(224, 52, 79, 0.04));
}

.wd-page .wd-loan__ico {
    flex: 0 0 auto;
    display: inline-flex;
    color: var(--wd-danger);
}

.wd-page .wd-loan__ico svg {
    width: 20px;
    height: 20px;
}

.wd-page .wd-loan p {
    margin: 0;
    color: #7c1d2c;
    font-size: 12.5px;
    line-height: 1.6;
}

.wd-page .wd-loan__link {
    display: inline-block;
    margin-left: 4px;
    color: var(--wd-danger);
    font-weight: 700;
    text-decoration: underline;
}

/* ---------- Cards ---------- */
.wd-page .wd-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.wd-page .wd-card {
    position: relative;
    padding: 22px 24px;
    border: 1px solid var(--wd-line);
    border-radius: var(--wd-radius);
    background: var(--wd-surface);
    box-shadow: 0 24px 48px -34px rgba(11, 26, 51, 0.55);
}

/* instruction tip (design-system forces info colors) */
.wd-page .wd-tip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 14px;
    margin-bottom: 18px;
    border: 1px solid rgba(79, 157, 255, 0.35);
    border-radius: 12px;
    background: linear-gradient(180deg, rgba(79, 157, 255, 0.12), rgba(79, 157, 255, 0.05));
    color: var(--wd-navy-2);
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.55;
    text-align: center;
}

.wd-page .wd-tip svg {
    flex: 0 0 auto;
    width: 17px;
    height: 17px;
    color: var(--wd-blue);
}

/* ---------- Section head ---------- */
.wd-page .wd-sec-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
}

.wd-page .wd-sec-ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: linear-gradient(135deg, rgba(62, 224, 176, 0.22), rgba(79, 157, 255, 0.2));
    color: var(--wd-navy-2);
}

.wd-page .wd-sec-ico svg {
    width: 22px;
    height: 22px;
}

.wd-page .wd-sec-head h2 {
    margin: 0;
    color: var(--wd-ink);
    font-size: 16px;
    font-weight: 700;
}

.wd-page .wd-sec-head p {
    margin: 2px 0 0;
    color: var(--wd-muted);
    font-size: 12.5px;
}

/* ---------- Fields ---------- */
.wd-page .wd-field {
    margin-bottom: 2px;
}

.wd-page .wd-label {
    display: block;
    margin: 14px 0 7px;
    color: var(--wd-ink);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.wd-page .wd-input {
    position: relative;
}

.wd-page .wd-input__pre {
    position: absolute;
    left: 9px;
    top: 50%;
    transform: translateY(-50%);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: rgba(22, 56, 111, 0.12);
    color: #0b1a33;
    pointer-events: none;
}

.wd-page .wd-input__pre svg {
    width: 22px;
    height: 22px;
    flex: 0 0 auto;
}

.wd-page .wd-input__pre svg :not(circle) {
    stroke-width: 2.2;
}

.wd-page .wd-input__suf {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--wd-muted);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.04em;
    pointer-events: none;
}

/* design-system forces white inputs here, so !important is required */
.wd-page .wd-input input,
.wd-page .wd-input select {
    width: 100%;
    height: auto !important;
    margin-bottom: 0 !important;
    padding: 12px 56px 12px 52px !important;
    border: 1px solid var(--wd-line) !important;
    border-radius: 12px !important;
    background: #f8faff !important;
    color: var(--wd-ink) !important;
    font-size: 13.5px !important;
    line-height: 1.4;
    box-shadow: none !important;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.wd-page .wd-input input:focus {
    outline: none !important;
    border-color: rgba(79, 157, 255, 0.8) !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 4px rgba(79, 157, 255, 0.16) !important;
}

/* keep disabled values readable (browser greys them out) */
.wd-page .wd-input input:disabled,
.wd-page .wd-input select:disabled {
    opacity: 1;
    color: var(--wd-ink) !important;
    -webkit-text-fill-color: var(--wd-ink);
    background: #f8faff !important;
    cursor: default;
}

.wd-page .wd-hint {
    margin: 8px 0 0;
    color: var(--wd-muted);
    font-size: 12px;
}

.wd-page .wd-hint strong {
    color: var(--wd-navy-2);
    font-weight: 700;
}

.wd-page .text-danger {
    display: block;
    margin-top: 5px;
    color: var(--wd-danger) !important;
    font-size: 12px;
    line-height: 1.4;
}

/* ---------- Submit ---------- */
.wd-page .wd-submit.btn-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100% !important;
    max-width: 100% !important;
    min-height: 0 !important;
    margin: 20px 0 0 !important;
    padding: 15px 18px !important;
    border: none !important;
    border-radius: 999px !important;
    background: linear-gradient(135deg, #ffdc92 0%, #e0aa48 48%, #b7822c 100%) !important;
    color: #3a2705 !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    letter-spacing: 0.02em;
    box-shadow:
        0 16px 34px -18px rgba(224, 170, 72, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.3s ease, filter 0.3s ease;
}

.wd-page .wd-submit.btn-action svg {
    width: 20px;
    height: 20px;
}

/* kill the global pink/blue hover overlay of .btn-action */
.wd-page .wd-submit.btn-action::after {
    display: none !important;
}

.wd-page .wd-submit.btn-action:hover {
    background: linear-gradient(135deg, #ffe6b0 0%, #edbc63 48%, #c48d33 100%) !important;
    transform: translateY(-2px);
    filter: brightness(1.03);
    box-shadow:
        0 22px 42px -20px rgba(224, 170, 72, 1),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
}

.wd-page .wd-submit.btn-action:active {
    transform: scale(0.98);
}

.wd-page .wd-submit.btn-action:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
    filter: none;
}

.wd-page .wd-submit.btn-action span {
    position: relative;
    z-index: 2;
}

/* ---------- Responsive ---------- */
@media (max-width: 767px) {
    .wd-page .dashboard__content {
        padding: 76px 14px 18px;
    }

    .wd-page .wd-head {
        padding: 18px;
        border-radius: 18px;
    }

    .wd-page .wd-title {
        font-size: 21px;
    }

    .wd-page .wd-card {
        padding: 18px 16px;
        border-radius: 16px;
    }
}
</style>

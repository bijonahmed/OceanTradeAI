<template>
    <div class="dashboard show lr-page">
        <title>Loan Return Payment Confirm</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <div class="lr-wrap">
                    <div class="lr-loading" v-if="loading">
                        <Loader />
                    </div>

                    <a href="#" class="lr-back" @click.prevent="goBack" aria-label="Go back">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M19 12H5M5 12l6-6M5 12l6 6" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>

                    <!-- Page head -->
                    <header class="lr-head">
                        <span class="lr-head__glow lr-head__glow--a"></span>
                        <span class="lr-head__glow lr-head__glow--b"></span>

                        <div class="lr-head__text">
                            <p class="lr-eyebrow">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 4v16M8 8.2h8M8 11.4h8" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" />
                                </svg>
                                Loan · Return payment
                            </p>
                            <h1 class="lr-title">Confirm loan payment</h1>
                            <p class="lr-sub">Send the amount to the address below. Then fill the form and click "I
                                PAID".</p>
                        </div>

                        <div class="lr-timer">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                                <path d="M12 7.6V12l3 1.8" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="lr-timer__label">Expires in</span>
                            <strong>{{ formattedTime }}</strong>
                        </div>
                    </header>

                    <form class="lr-form" @submit.prevent="loanSubmit" id="formrest">

                        <!-- Step 1: send payment -->
                        <section class="lr-card">
                            <div class="badge_">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.6" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M12 10.6v5.2M12 7.8v.4" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                                <span>Send the loan amount to the address below. Then fill the form and click "I
                                    PAID".</span>
                            </div>

                            <div class="lr-pay">
                                <!-- QR code -->
                                <div class="lr-qr">
                                    <QRCode :model-value="crypto_wallet_address" />
                                    <span class="lr-qr__tag">Scan to pay</span>
                                </div>

                                <div class="lr-fields">
                                    <div class="lr-field">
                                        <label class="lr-label">To Address</label>
                                        <div class="lr-input">
                                            <input type="text" :value="crypto_wallet_address" disabled
                                                class="form-control" />
                                            <button class="btn_copy" type="button"
                                                @click="copyText(crypto_wallet_address)"
                                                aria-label="Copy address">
                                                <svg class="ico-copy" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <rect x="8.5" y="8.5" width="11" height="11" rx="2.4"
                                                        stroke="currentColor" stroke-width="1.8" />
                                                    <path d="M15.5 6.2A2.4 2.4 0 0 0 13.1 4H6.4A2.4 2.4 0 0 0 4 6.4v6.7a2.4 2.4 0 0 0 2.2 2.4"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" />
                                                </svg>
                                                <svg class="ico-check" viewBox="0 0 24 24" fill="none"
                                                    aria-hidden="true">
                                                    <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor"
                                                        stroke-width="2.2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </button>
                                        </div>
                                        <span class="text-danger" v-if="errors.crypto_wallet_address">{{
                                            errors.crypto_wallet_address[0] }}</span>
                                    </div>

                                    <div class="lr-field">
                                        <label class="lr-label">Network</label>
                                        <div class="lr-input">
                                            <input type="text" :value="network" disabled class="form-control" />
                                            <button class="btn_copy" type="button" @click="copyText(network)"
                                                aria-label="Copy network">
                                                <svg class="ico-copy" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <rect x="8.5" y="8.5" width="11" height="11" rx="2.4"
                                                        stroke="currentColor" stroke-width="1.8" />
                                                    <path d="M15.5 6.2A2.4 2.4 0 0 0 13.1 4H6.4A2.4 2.4 0 0 0 4 6.4v6.7a2.4 2.4 0 0 0 2.2 2.4"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" />
                                                </svg>
                                                <svg class="ico-check" viewBox="0 0 24 24" fill="none"
                                                    aria-hidden="true">
                                                    <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor"
                                                        stroke-width="2.2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </button>
                                        </div>
                                        <span class="text-danger" v-if="errors.network">{{ errors.network[0] }}</span>
                                    </div>

                                    <div class="lr-field">
                                        <label class="lr-label">Amount</label>
                                        <div class="lr-input">
                                            <input type="text" v-model="deposit_amount" inputmode="decimal"
                                                class="form-control" />
                                            <button class="btn_copy" type="button"
                                                @click="copyText(deposit_amount)" aria-label="Copy amount">
                                                <svg class="ico-copy" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <rect x="8.5" y="8.5" width="11" height="11" rx="2.4"
                                                        stroke="currentColor" stroke-width="1.8" />
                                                    <path d="M15.5 6.2A2.4 2.4 0 0 0 13.1 4H6.4A2.4 2.4 0 0 0 4 6.4v6.7a2.4 2.4 0 0 0 2.2 2.4"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" />
                                                </svg>
                                                <svg class="ico-check" viewBox="0 0 24 24" fill="none"
                                                    aria-hidden="true">
                                                    <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor"
                                                        stroke-width="2.2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </button>
                                        </div>
                                        <span class="text-danger" v-if="errors.deposit_amount">{{
                                            errors.deposit_amount[0] }}</span>
                                        <span class="text-danger" v-if="errors.errors_amount">{{
                                            errors.errors_amount[0] }}</span>
                                        <p class="lr-hint">Loan balance: <strong>{{ loanBalance }} USDT</strong></p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Step 2: confirm transfer -->
                        <section class="lr-card">
                            <div class="lr-sec-head">
                                <span class="lr-sec-ico">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 3.6 19.5 7v6c0 4.3-3.1 7.7-7.5 9.2C7.6 20.7 4.5 17.3 4.5 13V7L12 3.6Z"
                                            stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                        <path d="m8.8 12 2.2 2.2 4.2-4.4" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div>
                                    <h2>Confirm your transfer</h2>
                                    <p>Enter the address you sent from and your transaction hash.</p>
                                </div>
                            </div>

                            <div class="lr-fields">
                                <div class="lr-field">
                                    <label class="lr-label">From USDT (TRC20) Address</label>
                                    <div class="lr-input">
                                        <input type="text" class="form-control" v-model="frm_wallet_address" />
                                        <button type="button" class="btn_copy" @click="pasteInto('from')"
                                            aria-label="Paste address">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <rect x="5" y="4.5" width="14" height="16" rx="2.6"
                                                    stroke="currentColor" stroke-width="1.8" />
                                                <path d="M9 4.5V4a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4v.5"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                                <path d="M8.6 12.5h6.8M8.6 16h4.4" stroke="currentColor"
                                                    stroke-width="1.6" stroke-linecap="round" />
                                            </svg>
                                        </button>
                                    </div>
                                    <span class="text-danger" v-if="errors.frm_wallet_address">{{
                                        errors.frm_wallet_address[0] }}</span>
                                </div>

                                <div class="lr-field">
                                    <label class="lr-label">Transaction Hash (Txn Hash)</label>
                                    <div class="lr-input">
                                        <input type="text" class="form-control" v-model="trxId" />
                                        <button type="button" class="btn_copy" @click="pasteInto('txn')"
                                            aria-label="Paste transaction hash">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <rect x="5" y="4.5" width="14" height="16" rx="2.6"
                                                    stroke="currentColor" stroke-width="1.8" />
                                                <path d="M9 4.5V4a1.5 1.5 0 0 1 1.5-1.5h3A1.5 1.5 0 0 1 15 4v.5"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                                <path d="M8.6 12.5h6.8M8.6 16h4.4" stroke="currentColor"
                                                    stroke-width="1.6" stroke-linecap="round" />
                                            </svg>
                                        </button>
                                    </div>
                                    <span class="text-danger" v-if="errors.trxId">{{ errors.trxId[0] }}</span>
                                </div>
                            </div>

                            <button type="submit" class="btn-action style-1 lr-submit" id="submit-button"
                                :disabled="submitting">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>{{ submitting ? 'Sending…' : 'I PAID' }}</span>
                            </button>
                        </section>

                        <!-- Notes -->
                        <section class="lr-card lr-notes">
                            <div class="lr-notes__head">
                                <span class="lr-notes__ico">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 4.2 21 19H3L12 4.2Z" stroke="currentColor" stroke-width="1.8"
                                            stroke-linejoin="round" />
                                        <path d="M12 10v4.2M12 16.6v.2" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>
                                </span>
                                <h2>Attentions</h2>
                            </div>
                            <ul>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>Check the latest address before every transfer. It cannot be recovered if
                                        you send to the wrong address.</span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>Confirm the currency and the network before transfer. Transactions are
                                        irreversible once sent.</span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>Funds sent to the wrong address or currency are not the platform's
                                        responsibility.</span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>Enter the sending address and the transaction hash after you complete the
                                        transfer.</span>
                                </li>
                            </ul>
                        </section>
                    </form>
                </div>

            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import QRCode from '@/components/QRCode.vue';

import { useRouter } from 'vue-router';
import Swal from "sweetalert2";

const router = useRouter();
const loading = ref(false);
const submitting = ref(false);

definePageMeta({
    middleware: 'is-logged-out',
})

const network = ref('TRX(TRC20)');
const deposit_amount = ref('');
const crypto_wallet_address = ref('');
const frm_wallet_address = ref('');
const trxId = ref('');
const errors = ref({});
const loanBalance = ref(0);

const initialTime = 30 * 60; // 30 minutes in seconds
const timeLeft = ref(initialTime);
let timer = null;

function formatTime(timeInSeconds) {
    const minutes = Math.floor(timeInSeconds / 60);
    const seconds = timeInSeconds % 60;
    return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
}

const formattedTime = ref(formatTime(timeLeft.value));

const startCountdown = () => {
    timer = setInterval(() => {
        if (timeLeft.value > 0) {
            timeLeft.value--;
            formattedTime.value = formatTime(timeLeft.value);
        } else {
            clearInterval(timer);
            timer = null;
            router.push('/dashboard/wallet');
        }
    }, 1000);
};

const goBack = () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        router.push('/dashboard/wallet');
    }
};

const toast = () => Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 1600,
    timerProgressBar: true,
    didOpen: (el) => {
        el.onmouseenter = Swal.stopTimer;
        el.onmouseleave = Swal.resumeTimer;
    },
});

const copyText = async (value) => {
    const text = String(value ?? '');
    if (!text) return;
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
        } else {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'absolute';
            textarea.style.left = '-9999px';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
        }
        toast().fire({ icon: "success", title: "Successfully copy" });
    } catch (error) {
        console.error('Copy failed:', error);
        toast().fire({ icon: "error", title: "Copy failed" });
    }
};

const readClipboard = async () => {
    try {
        return await navigator.clipboard.readText();
    } catch (error) {
        console.error('Clipboard read failed:', error);
        return '';
    }
};

const pasteInto = async (target) => {
    const pasted = await readClipboard();
    if (!pasted) return;
    if (target === 'from') {
        frm_wallet_address.value = pasted;
    } else {
        trxId.value = pasted;
    }
};

const fetchLoanData = async () => {
    try {
        const response = await axios.get("/loan/getAdminSendingLoan");
        loanBalance.value = response.data.loanBalance;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

const loanSubmit = () => {
    if (submitting.value) return;
    submitting.value = true;
    errors.value = {};

    const formData = new FormData();
    formData.append("crypto_wallet_address", crypto_wallet_address.value);
    formData.append("network", network.value);
    formData.append("deposit_amount", deposit_amount.value);
    formData.append("frm_wallet_address", frm_wallet_address.value);
    formData.append("trxId", trxId.value);
    const headers = {
        "Content-Type": "multipart/form-data",
    };

    axios
        .post("/loan/loanSendRequest", formData, { headers })
        .then(() => {
            success_noti();
            router.push("/dashboard/wallet");
        })
        .catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors || {};
            } else {
                console.error("An error occurred:", error);
                toast().fire({ icon: "error", title: "Something went wrong. Please try again." });
            }
        })
        .finally(() => {
            submitting.value = false;
        });
};

const success_noti = () => {
    Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (el) => {
            el.onmouseenter = Swal.stopTimer;
            el.onmouseleave = Swal.resumeTimer;
        },
    }).fire({
        icon: "success",
        title: "Successfully send your request.",
    });
};

const preSetting = async () => {
    try {
        const response = await axios.get("/setting/settingrow");
        crypto_wallet_address.value = response.data.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

onMounted(() => {
    preSetting();
    startCountdown();
    fetchLoanData();
});

onBeforeUnmount(() => {
    if (timer) clearInterval(timer);
});
</script>

<style scoped>
/* ============================================================================
   Loan return payment — same redesign as Deposit confirm. Theme: deep navy,
   gold, blue, mint and violet accents. All rules start with .lr-page.
   ========================================================================== */
.lr-page {
    --lr-navy: #0b1a33;
    --lr-navy-2: #16386f;
    --lr-gold: #e0aa48;
    --lr-gold-2: #ffdc92;
    --lr-blue: #4f9dff;
    --lr-mint: #3ee0b0;
    --lr-line: #e6eaf2;
    --lr-ink: #101a2b;
    --lr-muted: #67738a;
    --lr-surface: #ffffff;
    --lr-danger: #e0344f;
    --lr-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(62, 224, 176, 0.14), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(79, 157, 255, 0.16), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--lr-ink);
}

/* ---------- Layout ---------- */
.lr-page > .dashboard_main_content {
    min-width: 0;
}

.lr-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.lr-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

.lr-page .lr-wrap {
    width: 100%;
    max-width: 720px;
    margin: 0 auto;
}

.lr-page .lr-loading {
    display: flex;
    justify-content: center;
    padding: 8px 0;
}

/* ---------- Back link ---------- */
.lr-page .lr-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    margin-bottom: 14px;
    border: 1px solid var(--lr-line);
    border-radius: 12px;
    background: var(--lr-surface);
    color: var(--lr-navy-2);
    box-shadow: 0 10px 22px -18px rgba(11, 26, 51, 0.7);
    transition: transform 0.25s ease, box-shadow 0.25s ease, color 0.25s ease, border-color 0.25s ease;
}

.lr-page .lr-back svg {
    width: 18px;
    height: 18px;
}

.lr-page .lr-back:hover {
    transform: translateX(-3px);
    border-color: rgba(79, 157, 255, 0.55);
    color: var(--lr-blue);
    box-shadow: 0 14px 26px -16px rgba(79, 157, 255, 0.7);
}

/* ---------- Page head ---------- */
.lr-page .lr-head {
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

.lr-page .lr-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.lr-page .lr-head__glow--a {
    top: -60px;
    right: 8%;
    width: 180px;
    height: 180px;
    background: rgba(62, 224, 176, 0.45);
}

.lr-page .lr-head__glow--b {
    bottom: -80px;
    left: 24%;
    width: 200px;
    height: 200px;
    background: rgba(224, 170, 72, 0.34);
}

.lr-page .lr-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.lr-page .lr-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 0 0 6px;
    color: var(--lr-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.lr-page .lr-eyebrow svg {
    width: 14px;
    height: 14px;
}

.lr-page .lr-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.lr-page .lr-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

/* countdown chip */
.lr-page .lr-timer {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.09);
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
    color: rgba(233, 240, 255, 0.85);
    font-size: 12px;
    font-weight: 600;
}

.lr-page .lr-timer svg {
    width: 16px;
    height: 16px;
    color: var(--lr-mint);
    animation: lr-pulse 1.6s ease-in-out infinite;
}

@keyframes lr-pulse {

    0%,
    100% {
        opacity: 1;
        transform: scale(1);
    }

    50% {
        opacity: 0.55;
        transform: scale(0.9);
    }
}

.lr-page .lr-timer strong {
    color: #ffffff;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.06em;
    font-variant-numeric: tabular-nums;
}

/* ---------- Cards ---------- */
.lr-page .lr-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.lr-page .lr-card {
    position: relative;
    padding: 22px 24px;
    border: 1px solid var(--lr-line);
    border-radius: var(--lr-radius);
    background: var(--lr-surface);
    box-shadow: 0 24px 48px -34px rgba(11, 26, 51, 0.55);
}

/* instruction badge (design-system forces info colors) */
.lr-page .badge_ {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 14px;
    margin-bottom: 18px !important;
    border: 1px solid rgba(79, 157, 255, 0.35);
    border-radius: 12px;
    background: linear-gradient(180deg, rgba(79, 157, 255, 0.12), rgba(79, 157, 255, 0.05)) !important;
    color: var(--lr-navy-2) !important;
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.55;
    text-align: center;
}

.lr-page .badge_ svg {
    flex: 0 0 auto;
    width: 17px;
    height: 17px;
    color: var(--lr-blue);
}

/* ---------- Pay grid (QR + fields) ---------- */
.lr-page .lr-pay {
    display: grid;
    grid-template-columns: 220px minmax(0, 1fr);
    gap: 20px;
    align-items: start;
}

/* ---------- QR ---------- */
.lr-page .lr-qr {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px;
    border: 1px dashed rgba(22, 56, 111, 0.32);
    border-radius: 16px;
    background: linear-gradient(180deg, #f8faff 0%, #f2f5fc 100%);
}

.lr-page .lr-qr :deep(canvas) {
    display: block;
    max-width: 100%;
    height: auto;
    padding: 6px;
    border-radius: 10px;
    background: #ffffff;
    box-shadow: 0 10px 26px -18px rgba(11, 26, 51, 0.7);
}

.lr-page .lr-qr__tag {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(11, 26, 51, 0.08);
    color: var(--lr-navy-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

/* ---------- Fields ---------- */
.lr-page .lr-fields {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.lr-page .lr-field {
    margin-bottom: 2px;
}

.lr-page .lr-label {
    display: block;
    margin: 12px 0 7px;
    color: var(--lr-ink);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.lr-page .lr-pay .lr-field:first-child .lr-label {
    margin-top: 0;
}

.lr-page .lr-input {
    position: relative;
}

/* design-system forces white inputs here, so !important is required */
.lr-page .lr-input input {
    width: 100%;
    height: auto !important;
    margin-bottom: 0 !important;
    padding: 12px 48px 12px 14px !important;
    border: 1px solid var(--lr-line) !important;
    border-radius: 12px !important;
    background: #f8faff !important;
    color: var(--lr-ink) !important;
    font-size: 13.5px !important;
    line-height: 1.4;
    box-shadow: none !important;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.lr-page .lr-input input:focus {
    outline: none !important;
    border-color: rgba(79, 157, 255, 0.8) !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 4px rgba(79, 157, 255, 0.16) !important;
}

/* keep disabled values readable (browser greys them out) */
.lr-page .lr-input input:disabled {
    opacity: 1;
    color: var(--lr-ink) !important;
    -webkit-text-fill-color: var(--lr-ink);
    background: #f8faff !important;
    cursor: default;
}

.lr-page .lr-input .btn_copy {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px !important;
    height: 34px !important;
    padding: 0 !important;
    border: 1px solid var(--lr-line) !important;
    border-radius: 9px !important;
    background: #ffffff !important;
    color: var(--lr-navy-2) !important;
    line-height: 1;
    box-shadow: none !important;
    transition: transform 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
}

.lr-page .lr-input .btn_copy svg {
    width: 17px;
    height: 17px;
}

.lr-page .lr-input .btn_copy .ico-check {
    display: none;
    color: #1c8a63;
}

.lr-page .lr-input .btn_copy:hover {
    transform: translateY(-50%) translateY(-1px);
    border-color: rgba(79, 157, 255, 0.6) !important;
    color: var(--lr-blue) !important;
    box-shadow: 0 8px 16px -12px rgba(79, 157, 255, 0.9);
}

.lr-page .lr-input .btn_copy:active {
    transform: translateY(-50%) scale(0.96);
}

.lr-page .text-danger {
    display: block;
    margin-top: 5px;
    color: var(--lr-danger) !important;
    font-size: 12px;
    line-height: 1.4;
}

.lr-page .lr-hint {
    margin: 8px 0 0;
    color: var(--lr-muted);
    font-size: 12px;
}

.lr-page .lr-hint strong {
    color: var(--lr-navy-2);
    font-weight: 700;
}

/* ---------- Section head (card 2) ---------- */
.lr-page .lr-sec-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
}

.lr-page .lr-sec-ico {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: linear-gradient(135deg, rgba(62, 224, 176, 0.22), rgba(79, 157, 255, 0.2));
    color: var(--lr-navy-2);
}

.lr-page .lr-sec-ico svg {
    width: 22px;
    height: 22px;
}

.lr-page .lr-sec-head h2 {
    margin: 0;
    color: var(--lr-ink);
    font-size: 16px;
    font-weight: 700;
}

.lr-page .lr-sec-head p {
    margin: 2px 0 0;
    color: var(--lr-muted);
    font-size: 12.5px;
}

/* ---------- Submit ---------- */
.lr-page .lr-submit.btn-action {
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

.lr-page .lr-submit.btn-action svg {
    width: 20px;
    height: 20px;
}

/* kill the global pink/blue hover overlay of .btn-action */
.lr-page .lr-submit.btn-action::after {
    display: none !important;
}

.lr-page .lr-submit.btn-action:hover {
    background: linear-gradient(135deg, #ffe6b0 0%, #edbc63 48%, #c48d33 100%) !important;
    transform: translateY(-2px);
    filter: brightness(1.03);
    box-shadow:
        0 22px 42px -20px rgba(224, 170, 72, 1),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
}

.lr-page .lr-submit.btn-action:active {
    transform: scale(0.98);
}

.lr-page .lr-submit.btn-action:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
    filter: none;
}

.lr-page .lr-submit.btn-action span {
    position: relative;
    z-index: 2;
}

/* ---------- Notes ---------- */
.lr-page .lr-notes {
    border: 1px solid rgba(224, 170, 72, 0.4);
    background: linear-gradient(180deg, rgba(224, 170, 72, 0.1), rgba(224, 170, 72, 0.04));
    box-shadow: none;
}

.lr-page .lr-notes__head {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}

.lr-page .lr-notes__ico {
    display: inline-flex;
    color: #a8721d;
}

.lr-page .lr-notes__ico svg {
    width: 19px;
    height: 19px;
}

.lr-page .lr-notes__head h2 {
    margin: 0;
    color: var(--lr-navy-2);
    font-size: 14px;
    font-weight: 700;
}

.lr-page .lr-notes ul {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.lr-page .lr-notes li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    color: var(--lr-muted);
    font-size: 12.5px;
    line-height: 1.6;
}

.lr-page .lr-notes li svg {
    flex: 0 0 auto;
    width: 16px;
    height: 16px;
    margin-top: 2px;
    color: #a8721d;
}

/* ---------- Responsive ---------- */
@media (max-width: 767px) {
    .lr-page .dashboard__content {
        padding: 76px 14px 18px;
    }

    .lr-page .lr-head {
        padding: 18px;
        border-radius: 18px;
    }

    .lr-page .lr-title {
        font-size: 21px;
    }

    .lr-page .lr-card {
        padding: 18px 16px;
        border-radius: 16px;
    }

    .lr-page .lr-pay {
        grid-template-columns: 1fr;
    }

    .lr-page .lr-qr {
        max-width: 240px;
        margin: 0 auto;
        padding: 12px;
    }
}
</style>

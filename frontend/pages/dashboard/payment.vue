<template>
    <div class="dashboard show payment-page">
        <title>Payment</title>
        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />

                <!-- Page head -->
                <header class="pay-head">
                    <div class="pay-head__text">
                        <p class="pay-eyebrow">Payment</p>
                        <h1 class="pay-title">Payment method</h1>
                        <p class="pay-sub">Add your USDT wallet to receive payouts.</p>
                    </div>
                    <div class="pay-chip">
                        <span class="pay-chip__dot"></span>
                        USDT · TRC-20
                    </div>
                </header>

                <!-- Loading -->
                <div class="pay-loading" v-if="loading">
                    <Loader />
                </div>

                <div class="row" v-else>
                    <!-- Empty state -->
                    <div class="col-12" v-if="!walletaddress">
                        <section class="pay-empty">
                            <span class="pay-empty__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="6" width="18" height="12" rx="2.5" stroke="currentColor"
                                        stroke-width="1.8" />
                                    <path d="M3 10h18" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M7 15h4" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" />
                                </svg>
                            </span>
                            <h2 class="pay-empty__title">No payment method yet</h2>
                            <p class="pay-empty__text">Add a USDT wallet address. We use it to send your payouts.</p>
                            <a data-bs-toggle="modal" data-bs-target="#paymentModal" class="pay-btn pay-btn--add">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                                Add Payment Method
                            </a>
                        </section>
                    </div>

                    <!-- Payment card -->
                    <div class="col-12" v-else>
                        <section class="pay-grid">
                            <article class="pay-card">
                                <div class="pay-card__glow"></div>

                                <div class="pay-card__top">
                                    <span class="pay-card__label">USDT Wallet</span>
                                    <svg class="pay-card__coin" viewBox="0 0 32 32" fill="none" role="img"
                                        aria-label="USDT coin">
                                        <defs>
                                            <linearGradient id="payUsdtGrad" x1="5" y1="3" x2="27" y2="29"
                                                gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#7ff5d4" />
                                                <stop offset="0.55" stop-color="#45c8ff" />
                                                <stop offset="1" stop-color="#4f7dff" />
                                            </linearGradient>
                                        </defs>
                                        <circle cx="16" cy="16" r="15" fill="url(#payUsdtGrad)" />
                                        <path d="M8.5 10.5h15M16 10.5V23M11.5 15.5h9" stroke="#08142b"
                                            stroke-width="2.4" stroke-linecap="round" />
                                    </svg>
                                </div>

                                <p class="pay-card__address">{{ walletaddress }}</p>

                                <div class="pay-card__bottom">
                                    <span class="pay-status">
                                        <span class="pay-status__dot"></span>
                                        Active
                                    </span>
                                    <a data-bs-toggle="modal" data-bs-target="#paymentModal"
                                        class="pay-btn pay-btn--update">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 20h4l10-10a2.5 2.5 0 0 0-3.5-3.5L4.5 16.5V20Z"
                                                stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                            <path d="M13.5 7.5 16.5 10.5" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" />
                                        </svg>
                                        Update
                                    </a>
                                </div>
                            </article>

                            <article class="pay-info">
                                <h3 class="pay-info__title">How it works</h3>
                                <ul class="pay-info__list">
                                    <li>
                                        <span class="pay-info__ico pay-info__ico--blue">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 4v11m0 0 4-4m-4 4-4-4" stroke="currentColor"
                                                    stroke-width="1.9" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M5 20h14" stroke="currentColor" stroke-width="1.9"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="pay-info__label">Receive payouts</p>
                                            <p class="pay-info__text">Payouts go to this USDT address.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="pay-info__ico pay-info__ico--mint">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="pay-info__label">TRC-20 network</p>
                                            <p class="pay-info__text">Use a TRON (TRC-20) wallet address.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="pay-info__ico pay-info__ico--gold">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 3 5 6.5v5c0 4.4 3 7.9 7 9.5 4-1.6 7-5.1 7-9.5v-5L12 3Z"
                                                    stroke="currentColor" stroke-width="1.8"
                                                    stroke-linejoin="round" />
                                                <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="pay-info__label">Keep it correct</p>
                                            <p class="pay-info__text">A wrong address sends funds away for good.</p>
                                        </div>
                                    </li>
                                </ul>
                            </article>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======== add payment method modal ========== -->
        <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="boostModalLabel" aria-modal="true"
            role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content pay-sheet">
                    <div class="modal-header pay-sheet__head">
                        <div class="pay-sheet__titlewrap">
                            <span class="pay-sheet__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="6" width="18" height="12" rx="2.5" stroke="currentColor"
                                        stroke-width="1.8" />
                                    <path d="M3 10h18" stroke="currentColor" stroke-width="1.8" />
                                </svg>
                            </span>
                            <h5 class="modal-title pay-sheet__title" id="boostModalLabel">Payment method</h5>
                        </div>
                        <button type="button" class="pay-sheet__close" data-bs-dismiss="modal"
                            aria-label="Close">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>
                        </button>
                    </div>
                    <div class="modal-body pay-sheet__body">
                        <form @submit.prevent="submit()" id="formrest" class="withdraw_form">
                            <div class="pay-field">
                                <p class="pay-field__label">Currency type<span class="text-danger">*</span></p>
                                <input type="text" disabled readonly placeholder="Address"
                                    class="form-control pay-input" v-model="name">
                                <span class="text-danger" v-if="errors.name">{{ errors.name[0] }}</span>
                            </div>

                            <div class="pay-field">
                                <p class="pay-field__label">Wallet Address<span class="text-danger">*</span></p>
                                <input type="text" placeholder="Paste your USDT TRC-20 address"
                                    class="form-control pay-input" v-model="wallet_address">
                                <span class="text-danger" v-if="errors.wallet_address">{{ errors.wallet_address[0] }}</span>
                            </div>

                            <button type="submit" class="pay-btn pay-btn--save">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M5 12.5 10 17l9-10" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Save Wallet
                            </button>
                        </form>
                    </div>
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


import { useRouter } from 'vue-router';
import Swal from "sweetalert2";
const router = useRouter();
const loading = ref(false);

definePageMeta({
    middleware: 'is-logged-out',
})

const name = ref('USDT-TRC20-TRX');
const wallet_address = ref('');
const walletaddress = ref('');
const walletstatus = ref('');
const errors = ref([]);




const submit = () => {
    const formData = new FormData();
    formData.append("name", name.value);
    formData.append("wallet_address", wallet_address.value);
    const headers = {
        "Content-Type": "multipart/form-data",
    };
    axios
        .post("/user/addUserPaymentWallet", formData, { headers })
        .then((res) => {
            checkingPayment();
            document.getElementById("formrest").reset();
            $('#paymentModal').modal('hide');
            success_noti();
            router.push("/dashboard/payment");
        })
        .catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;


            } else {
                // Handle other types of errors here
                console.error("An error occurred:", error);
            }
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
        title: "Successfully add your wallet address.",
    });
};




const checkingPayment = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/user/checkPayment");
        console.log("Response data:", response.data.wallet_address);
        walletaddress.value = response.data.wallet_address;
        walletstatus.value = response.data.status;

    } catch (error) {
        console.error("Error fetching data:", error);
    } finally{
        loading.value = false;

    }
};

onMounted(async () => {
    checkingPayment();

});







</script>

<style scoped>
/* ============================================================================
   Payment page — colorful redesign that matches Wallet, Mining and Boost.
   Theme: deep navy panels, gold, blue, mint and violet accents.
   All rules start with .payment-page so other pages do not change.
   ========================================================================== */
.payment-page {
    --p-navy: #0b1a33;
    --p-navy-2: #16386f;
    --p-gold: #e0aa48;
    --p-gold-2: #ffdc92;
    --p-blue: #4f9dff;
    --p-mint: #3ee0b0;
    --p-violet: #8b6bff;
    --p-pink: #ff7bc0;
    --p-line: #e6eaf2;
    --p-ink: #101a2b;
    --p-muted: #67738a;
    --p-surface: #ffffff;
    --p-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(139, 107, 255, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(62, 224, 176, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--p-ink);
}

/* ---------- Full width / full height layout ---------- */
.payment-page > .dashboard_main_content {
    min-width: 0;
}

.payment-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.payment-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

.payment-page .dashboard__content > .row {
    flex: 1 1 auto;
    width: 100%;
    margin: 0;
}

.payment-page .dashboard__content > .row > [class*="col"] {
    width: 100%;
    padding: 0;
}

/* ---------- Page head ---------- */
.payment-page .pay-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.payment-page .pay-eyebrow {
    margin: 0 0 4px;
    color: var(--p-muted);
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.payment-page .pay-title {
    margin: 0;
    color: var(--p-navy);
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.payment-page .pay-sub {
    margin: 4px 0 0;
    color: var(--p-muted);
    font-size: 13px;
}

.payment-page .pay-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border: 1px solid var(--p-line);
    border-radius: 999px;
    background: var(--p-surface);
    box-shadow: 0 10px 24px -20px rgba(11, 26, 51, 0.8);
    color: var(--p-navy);
    font-size: 13px;
    font-weight: 600;
}

.payment-page .pay-chip__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--p-mint);
    box-shadow: 0 0 0 4px rgba(62, 224, 176, 0.2);
}

/* ---------- Loading ---------- */
.payment-page .pay-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 45vh;
}

/* ---------- Buttons ---------- */
.payment-page .pay-btn {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 22px;
    border: 1px solid transparent;
    border-radius: 14px;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    line-height: 1;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
}

.payment-page .pay-btn svg {
    width: 18px;
    height: 18px;
    flex: 0 0 auto;
}

.payment-page .pay-btn::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    left: -60%;
    width: 40%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.45), transparent);
    transform: skewX(-18deg);
    transition: left 0.55s ease;
}

.payment-page .pay-btn:hover::after {
    left: 130%;
}

.payment-page .pay-btn:hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
}

.payment-page .pay-btn:active {
    transform: translateY(0) scale(0.99);
}

.payment-page .pay-btn:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px rgba(79, 157, 255, 0.35);
}

.payment-page .pay-btn--add,
.payment-page .pay-btn--save {
    background: linear-gradient(135deg, #ffd07a 0%, var(--p-gold) 45%, #c98a2b 100%);
    box-shadow: 0 16px 30px -18px rgba(224, 170, 72, 0.95);
    color: #3a2405;
}

.payment-page .pay-btn--update {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.22), rgba(255, 255, 255, 0.08));
    border-color: rgba(255, 255, 255, 0.35);
    color: #ffffff;
    backdrop-filter: blur(6px);
}

/* ---------- Empty state ---------- */
.payment-page .pay-empty {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 54px 24px;
    border: 1px solid var(--p-line);
    border-radius: var(--p-radius);
    background: var(--p-surface);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.55);
    text-align: center;
}

.payment-page .pay-empty::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--p-gold), var(--p-pink), var(--p-violet), var(--p-blue), var(--p-mint));
}

.payment-page .pay-empty__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 72px;
    height: 72px;
    margin-bottom: 10px;
    border-radius: 20px;
    background: linear-gradient(145deg, var(--p-navy-2), var(--p-navy));
    box-shadow: 0 18px 34px -20px rgba(11, 26, 51, 0.9);
    color: var(--p-gold-2);
}

.payment-page .pay-empty__ico svg {
    width: 34px;
    height: 34px;
}

.payment-page .pay-empty__title {
    margin: 0;
    color: var(--p-navy);
    font-size: 20px;
    font-weight: 700;
}

.payment-page .pay-empty__text {
    max-width: 380px;
    margin: 0 0 18px;
    color: var(--p-muted);
    font-size: 13.5px;
}

/* ---------- Grid ---------- */
.payment-page .pay-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 18px;
    align-items: stretch;
}

/* ---------- Payment card ---------- */
.payment-page .pay-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 230px;
    padding: 24px 26px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 20px;
    background:
        radial-gradient(120% 130% at 100% 0%, rgba(139, 107, 255, 0.5), transparent 58%),
        radial-gradient(90% 120% at 0% 100%, rgba(62, 224, 176, 0.28), transparent 60%),
        linear-gradient(150deg, #1b2f66 0%, var(--p-navy) 74%);
    box-shadow: 0 26px 54px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.payment-page .pay-card::after {
    content: "";
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--p-gold), var(--p-pink), var(--p-violet), var(--p-blue));
}

.payment-page .pay-card__glow {
    position: absolute;
    top: -80px;
    right: -60px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(224, 170, 72, 0.35), transparent 68%);
    pointer-events: none;
}

.payment-page .pay-card__top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.payment-page .pay-card__label {
    color: rgba(255, 255, 255, 0.72);
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.payment-page .pay-card__coin {
    width: 34px;
    height: 34px;
    filter: drop-shadow(0 8px 14px rgba(79, 157, 255, 0.45));
}

.payment-page .pay-card__address {
    position: relative;
    margin: 22px 0;
    color: var(--p-gold-2);
    font-size: 17px;
    font-weight: 600;
    line-height: 1.55;
    letter-spacing: 0.02em;
    overflow-wrap: anywhere;
}

.payment-page .pay-card__bottom {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.payment-page .pay-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border: 1px solid rgba(62, 224, 176, 0.35);
    border-radius: 999px;
    background: rgba(62, 224, 176, 0.14);
    color: #b6ffe9;
    font-size: 12.5px;
    font-weight: 600;
}

.payment-page .pay-status__dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--p-mint);
    box-shadow: 0 0 0 3px rgba(62, 224, 176, 0.25);
}

/* ---------- Info panel ---------- */
.payment-page .pay-info {
    padding: 22px 24px;
    border: 1px solid var(--p-line);
    border-radius: 20px;
    background: var(--p-surface);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.55);
}

.payment-page .pay-info__title {
    margin: 0 0 16px;
    color: var(--p-navy);
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.payment-page .pay-info__list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.payment-page .pay-info__list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.payment-page .pay-info__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    color: #ffffff;
}

.payment-page .pay-info__ico svg {
    width: 19px;
    height: 19px;
}

.payment-page .pay-info__ico--blue {
    background: linear-gradient(145deg, #63b6ff, #3a7cf0);
    box-shadow: 0 12px 22px -14px rgba(58, 124, 240, 0.9);
}

.payment-page .pay-info__ico--mint {
    background: linear-gradient(145deg, #5df0c6, #1eb694);
    box-shadow: 0 12px 22px -14px rgba(30, 182, 148, 0.9);
}

.payment-page .pay-info__ico--gold {
    background: linear-gradient(145deg, #ffd07a, #d0942f);
    box-shadow: 0 12px 22px -14px rgba(208, 148, 47, 0.9);
}

.payment-page .pay-info__label {
    margin: 0;
    color: var(--p-navy);
    font-size: 13.5px;
    font-weight: 700;
}

.payment-page .pay-info__text {
    margin: 2px 0 0;
    color: var(--p-muted);
    font-size: 12.5px;
    line-height: 1.5;
}

/* ---------- Modal sheet ---------- */
.payment-page .pay-sheet {
    overflow: hidden;
    border: 1px solid var(--p-line);
    border-radius: 20px;
    background: var(--p-surface);
    box-shadow: 0 30px 70px -30px rgba(11, 26, 51, 0.55);
}

.payment-page .pay-sheet__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    border-bottom: 1px solid var(--p-line);
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(139, 107, 255, 0.28), transparent 60%),
        linear-gradient(135deg, #1b2f66, var(--p-navy));
}

.payment-page .pay-sheet__titlewrap {
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-page .pay-sheet__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 11px;
    background: rgba(255, 255, 255, 0.14);
    color: var(--p-gold-2);
}

.payment-page .pay-sheet__ico svg {
    width: 19px;
    height: 19px;
}

.payment-page .pay-sheet__title {
    margin: 0;
    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
}

.payment-page .pay-sheet__close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 10px;
    background: transparent;
    color: #ffffff;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease;
}

.payment-page .pay-sheet__close svg {
    width: 16px;
    height: 16px;
}

.payment-page .pay-sheet__close:hover {
    background: rgba(255, 255, 255, 0.16);
    transform: rotate(90deg);
}

.payment-page .pay-sheet__body {
    padding: 20px 18px 22px;
}

.payment-page .pay-field {
    margin-bottom: 14px;
}

.payment-page .pay-field__label {
    margin: 0 0 6px;
    color: var(--p-navy);
    font-size: 12.5px;
    font-weight: 600;
}

.payment-page .pay-field .text-danger {
    display: block;
    margin-top: 4px;
    font-size: 12px;
}

.payment-page .pay-input {
    min-height: 46px;
    border: 1px solid var(--p-line);
    border-radius: 12px;
    background: #f7f9fd;
    color: var(--p-ink);
    font-size: 13.5px;
    box-shadow: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.payment-page .pay-input:focus {
    border-color: var(--p-blue);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(79, 157, 255, 0.18);
}

.payment-page .pay-input:disabled,
.payment-page .pay-input[readonly] {
    background: #eef1f9;
    color: var(--p-muted);
}

.payment-page .pay-btn--save {
    width: 100%;
    margin-top: 4px;
}

/* ---------- Responsive ---------- */
@media (max-width: 1199.98px) {
    .payment-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991px) {
    .payment-page .pay-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .payment-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }
}

@media (max-width: 767px) {
    .payment-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .payment-page .pay-head {
        margin-bottom: 14px;
    }

    .payment-page .pay-title {
        font-size: 22px;
    }

    .payment-page .pay-chip {
        width: 100%;
        justify-content: center;
    }

    .payment-page .pay-card {
        min-height: 200px;
        padding: 20px;
    }

    .payment-page .pay-card__address {
        font-size: 14.5px;
    }

    .payment-page .pay-empty {
        padding: 40px 18px;
    }

    .payment-page .pay-btn {
        width: 100%;
    }
}

@media (max-width: 575px) {
    .payment-page .pay-title {
        font-size: 20px;
    }

    .payment-page .pay-card__bottom {
        flex-direction: column;
        align-items: stretch;
    }

    .payment-page .pay-status {
        justify-content: center;
    }
}
</style>

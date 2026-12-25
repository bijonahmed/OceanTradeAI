<template>
    <div class="dashboard show wallet-page">
        <title>My Wallet</title>
        <DashboardSidebar />

        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                    <header class="wallet-head">
                        <div class="wallet-head__text">
                            <p class="wallet-eyebrow">My Wallet</p>
                            <h1 class="wallet-title">Wallet overview</h1>
                            <p class="wallet-sub">All your balances and history in one place.</p>
                        </div>
                        <div class="wallet-chip">
                            <span class="wallet-chip__dot"></span>
                            Total ≈ {{ convert_usdt }} USDT
                        </div>
                    </header>

                    <!-- Balance cards -->
                    <section class="wallet-cards">
                        <article class="wallet-card wallet-card--ocn">
                            <div class="wallet-card__top">
                                <span class="wallet-card__label">OCN Balance</span>
                                <svg class="wallet-card__icon" viewBox="0 0 32 32" fill="none" role="img"
                                    aria-label="OCN coin">
                                    <defs>
                                        <linearGradient id="ocnCoinGrad" x1="4" y1="2" x2="28" y2="30"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#ffdc92" />
                                            <stop offset="1" stop-color="#e0aa48" />
                                        </linearGradient>
                                    </defs>
                                    <circle cx="16" cy="16" r="15" fill="url(#ocnCoinGrad)" />
                                    <circle cx="16" cy="16" r="8.5" stroke="#0b1a33" stroke-width="2.4"
                                        opacity="0.85" />
                                    <path d="M16 4v3M16 25v3" stroke="#0b1a33" stroke-width="2" stroke-linecap="round"
                                        opacity="0.55" />
                                </svg>
                            </div>
                            <h2 class="wallet-card__value">{{ balanceOcn }}</h2>
                            <p class="wallet-card__sub">≈ {{ convert_usdt }} USDT</p>
                        </article>

                        <article class="wallet-card wallet-card--usdt">
                            <div class="wallet-card__top">
                                <span class="wallet-card__label">USDT Balance</span>
                                <svg class="wallet-card__icon" viewBox="0 0 32 32" fill="none" role="img"
                                    aria-label="USDT coin">
                                    <defs>
                                        <linearGradient id="usdtCoinGrad" x1="4" y1="2" x2="28" y2="30"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#9fd2ff" />
                                            <stop offset="1" stop-color="#4f9dff" />
                                        </linearGradient>
                                    </defs>
                                    <circle cx="16" cy="16" r="15" fill="url(#usdtCoinGrad)" />
                                    <path d="M8.5 10.5h15M16 10.5V23M11.5 15.5h9" stroke="#0b1a33"
                                        stroke-width="2.4" stroke-linecap="round" />
                                </svg>
                            </div>
                            <h2 class="wallet-card__value">{{ usdtAmount }}</h2>
                            <p class="wallet-card__sub">{{ `Loan ${loanBalance} USDT` }}</p>
                        </article>
                    </section>

                    <!-- Actions -->
                    <section class="wallet-actions">
                        <a class="wallet-btn wallet-btn--deposit" data-bs-toggle="offcanvas" data-bs-target="#deposit_"
                            aria-controls="deposit_">
                            <span class="wallet-btn__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 4v11m0 0 4.5-4.5M12 15l-4.5-4.5" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M5 20h14" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="wallet-btn__label">Deposit</span>
                        </a>
                        <nuxt-link to="/dashboard/withdraw" class="wallet-btn wallet-btn--withdraw">
                            <span class="wallet-btn__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 20V9m0 0 4.5 4.5M12 9l-4.5 4.5" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M5 4h14" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="wallet-btn__label">Withdraw</span>
                        </nuxt-link>
                        <nuxt-link to="/dashboard/loan-request-send" class="wallet-btn wallet-btn--pay">
                            <span class="wallet-btn__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="6" width="18" height="12" rx="2.5" stroke="currentColor"
                                        stroke-width="2" />
                                    <path d="M3 10h18" stroke="currentColor" stroke-width="2" />
                                    <path d="M7 15h3" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="wallet-btn__label">Pay</span>
                        </nuxt-link>
                    </section>

                    <!-- History panel -->
                    <section class="wallet-panel">
                        <div class="flat-tabs">
                            <ul class="menu-tab wallet-tabs">
                                <li class="active" @click="fetchDepositData">
                                    <h5>Deposit</h5>
                                </li>
                                <li class="" @click="fetchWithdrawalData">
                                    <h5>Withdraw</h5>
                                </li>
                                <li class="" @click="fetchLoanData">
                                    <h5>Pay</h5>
                                </li>
                                <!-- <li class="" @click="fetchRewardData">
                                    <h5>Reward</h5>
                                </li> -->
                            </ul>

                            <div class="loading-indicator" v-if="loading">
                                <Loader />
                            </div>

                            <div class="content-tab">
                                <!-- Deposit history -->
                                <div class="content-inner">
                                    <div class="wallet-filters">
                                        <div class="wallet-field">
                                            <input type="text" :placeholder="'Search TRX id'" class="form-control"
                                                v-model="depsoit_trxId" @keyup="fetchDepositData">
                                        </div>
                                        <div class="wallet-field wallet-field--date">
                                            <input type="date" class="form-control" v-model="depsoit_frmDate">
                                        </div>
                                        <span class="wallet-filter-sep">to</span>
                                        <div class="wallet-field wallet-field--date">
                                            <input type="date" class="form-control" v-model="depsoit_toDate"
                                                @change="fetchDepositData">
                                        </div>
                                    </div>

                                    <div class="table-responsive wallet-table">
                                        <table class="table table_crypto">
                                            <thead>
                                                <tr>
                                                    <th scope="col">TRX id</th>
                                                    <th scope="col" class="text-center">Date</th>
                                                    <th scope="col" class="text-center">Amount</th>
                                                    <th scope="col" class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="v in depositData" :key="v.id">
                                                    <td class="wallet-mono">{{ v.trxId }}</td>
                                                    <td class="text-center">{{ formatDateTime(v.created_at) }}</td>
                                                    <td class="text-center wallet-strong">{{ v.receivable_amount }}</td>
                                                    <td class="text-center">
                                                        <span v-if="v.status == 0"
                                                            class="ds-status ds-status-pending">Pending</span>
                                                        <span v-if="v.status == 1"
                                                            class="ds-status ds-status-approved">Approved</span>
                                                        <span v-if="v.status == 2"
                                                            class="ds-status ds-status-rejected">Rejected</span>
                                                    </td>
                                                </tr>
                                                <tr v-if="!depositData.length && !loading">
                                                    <td colspan="4" class="wallet-empty">No deposit found yet.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Withdraw history -->
                                <div class="content-inner">
                                    <div class="wallet-filters">
                                        <div class="wallet-field">
                                            <input type="text" :placeholder="'Search Withdrawal Id'" class="form-control"
                                                v-model="withdrawal_Id" @keyup="fetchWithdrawalData">
                                        </div>
                                        <div class="wallet-field wallet-field--date">
                                            <input type="date" class="form-control" v-model="withdrawal_frmDate">
                                        </div>
                                        <span class="wallet-filter-sep">to</span>
                                        <div class="wallet-field wallet-field--date">
                                            <input type="date" class="form-control" v-model="withdrawal_toDate"
                                                @change="fetchWithdrawalData">
                                        </div>
                                    </div>

                                    <div class="table-responsive wallet-table">
                                        <table class="table table_crypto">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Withdraw ID</th>
                                                    <th scope="col" class="text-center">Date</th>
                                                    <th scope="col" class="text-center">Amount</th>
                                                    <th scope="col" class="text-center">Status</th>
                                                    <th scope="col">Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="v in withdrwalData" :key="v.id">
                                                    <td class="wallet-mono">{{ v.withdrawID }}</td>
                                                    <td class="text-center">{{ formatDateTime(v.created_at) }}</td>
                                                    <td class="text-center wallet-strong">{{ v.withdrawal_amount }}</td>
                                                    <td class="text-center">
                                                        <span v-if="v.status == 0"
                                                            class="ds-status ds-status-pending">Pending</span>
                                                        <span v-if="v.status == 1"
                                                            class="ds-status ds-status-approved">Approved</span>
                                                        <span v-if="v.status == 2"
                                                            class="ds-status ds-status-rejected">Rejected</span>
                                                    </td>
                                                    <td>{{ v.remarks }}</td>
                                                </tr>
                                                <tr v-if="!withdrwalData.length && !loading">
                                                    <td colspan="5" class="wallet-empty">No withdrawal found yet.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Loan / Pay history -->
                                <div class="content-inner">
                                    <div class="wallet-table-head">
                                        <span class="wallet-table-head__ico wallet-table-head__ico--pay">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="6" width="18" height="12" rx="2.5" />
                                                <path d="M3 10h18" />
                                                <path d="M7 15h3" />
                                            </svg>
                                        </span>
                                        <div class="wallet-table-head__text">
                                            <h6>Loan / Pay history</h6>
                                            <p>All loan payments sent to you</p>
                                        </div>
                                        <span class="wallet-table-head__count">{{ loanData.length }} record{{ loanData.length === 1 ? '' : 's' }}</span>
                                    </div>

                                    <div class="table-responsive wallet-table wallet-table--pay">
                                        <table class="table table_crypto">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="pay-th-no">#</th>
                                                    <th scope="col" class="pay-th-date">Date</th>
                                                    <th scope="col" class="pay-th-amt text-end">Amount</th>
                                                    <th scope="col" class="pay-th-status">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(v, i) in loanData" :key="v.id">
                                                    <td class="pay-no">{{ String(i + 1).padStart(2, '0') }}</td>
                                                    <td class="pay-date">
                                                        <span class="pay-date__main">{{ formatDateTime(v.created_at).slice(0, 10) }}</span>
                                                        <span class="pay-date__time">{{ formatDateTime(v.created_at).slice(11) }}</span>
                                                    </td>
                                                    <td class="text-end">
                                                        <span class="pay-amount">
                                                            <b>{{ formatNumber(v.amount) }}</b>
                                                            <i>USDT</i>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span v-if="v.status == 0" class="pay-status pay-status--pending">
                                                            <span class="pay-status__dot"></span>Pending</span>
                                                        <span v-if="v.status == 1" class="pay-status pay-status--approved">
                                                            <span class="pay-status__dot"></span>Approved</span>
                                                        <span v-if="v.status == 2" class="pay-status pay-status--rejected">
                                                            <span class="pay-status__dot"></span>Rejected</span>
                                                    </td>
                                                </tr>
                                                <tr v-if="!loanData.length && !loading">
                                                    <td colspan="4" class="wallet-empty">
                                                        <span class="wallet-empty__ico">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="1.8" stroke-linecap="round"
                                                                stroke-linejoin="round" aria-hidden="true">
                                                                <rect x="3" y="6" width="18" height="12" rx="2.5" />
                                                                <path d="M3 10h18" />
                                                            </svg>
                                                        </span>
                                                        No loan record found yet.
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Reward history -->
                                <div class="content-inner">
                                    <div class="table-responsive wallet-table">
                                        <table class="table table_crypto">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Datetime</th>
                                                    <th scope="col">Remark</th>
                                                    <th scope="col" class="text-center">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="v in rewardsData" :key="v.id">
                                                    <td>{{ formatDateTime(v.created_at) }}</td>
                                                    <td>{{ v.detailed_remarks }}</td>
                                                    <td class="text-center wallet-strong">{{ v.adjustment_amount }} USDT
                                                    </td>
                                                </tr>
                                                <tr v-if="!rewardsData.length && !loading">
                                                    <td colspan="3" class="wallet-empty">No reward found yet.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
            </div>
        </div>

        <!-- deposit offcanvas  -->
        <div class="offcanvas offcanvas-bottom wallet-sheet dep-sheet" tabindex="-1" id="deposit_"
            aria-labelledby="deposit_Label">
            <div class="offcanvas-header dep-sheet__head">
                <span class="dep-sheet__orb dep-sheet__orb--a"></span>
                <span class="dep-sheet__orb dep-sheet__orb--b"></span>

                <div class="dep-sheet__title">
                    <span class="dep-sheet__ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 4v11m0 0 4.5-4.5M12 15l-4.5-4.5" />
                            <path d="M5 20h14" />
                        </svg>
                    </span>
                    <div>
                        <h5 class="offcanvas-title" id="deposit_Label">Deposit USDT</h5>
                        <p>Add funds to your wallet to buy tokens</p>
                    </div>
                </div>

                <button type="button" class="dep-sheet__close" data-bs-dismiss="offcanvas" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
            <div class="offcanvas-body small dep-sheet__body">
                <div class="confirmation_box">
                    <div class="row">
                        <div class="col-md-6 m-auto">
                            <div class="confirm_details">
                                <div class="dep-sheet__note">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="8.6" />
                                        <path d="M12 10.6v5.2M12 7.8v.4" />
                                    </svg>
                                    <span>Minimum deposit amount is <strong>20 USDT</strong>. After you confirm, you
                                        go to the payment page.</span>
                                </div>

                                <form @submit.prevent="depositSubmit()" id="formrest"
                                    class="withdraw_form but_token_form dep-sheet__form">
                                    <div class="dep-sheet__field">
                                        <label for="deposit-amount">Deposit Amount <span>min 20 USDT</span></label>
                                        <div class="input_group">
                                            <input type="text" id="deposit-amount" class="form-control"
                                                placeholder="00.00" v-model="deposit_amount"
                                                @keypress="isNumber($event)">
                                            <svg class="coin-ico" viewBox="0 0 32 32" fill="none" role="img"
                                                aria-label="USDT">
                                                <defs>
                                                    <linearGradient id="usdtCoinInput" x1="4" y1="2" x2="28"
                                                        y2="30" gradientUnits="userSpaceOnUse">
                                                        <stop stop-color="#9fd2ff" />
                                                        <stop offset="1" stop-color="#4f9dff" />
                                                    </linearGradient>
                                                </defs>
                                                <circle cx="16" cy="16" r="15" fill="url(#usdtCoinInput)" />
                                                <path d="M8.5 10.5h15M16 10.5V23M11.5 15.5h9" stroke="#0b1a33"
                                                    stroke-width="2.4" stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <center class="dep-sheet__msg" v-if="show_messages">{{ show_messages }}
                                        </center>
                                        <span class="text-danger" v-if="errors.deposit_amount">{{
                                            errors.deposit_amount[0] }}</span>
                                    </div>
                                    <button type="submit"
                                        class="btn-action style-5 btn_confirm btn_deposit_confirm dep-sheet__submit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m5 12.5 4.5 4.5L19 7" />
                                        </svg>
                                        Confirm
                                    </button>
                                </form>

                                <div class="refer_members latest_buy text-start dep-sheet__latest">
                                    <h6>Latest Deposit</h6>
                                    <ul>
                                        <li v-for="user in users.slice(0, 12)" :key="user.username">
                                            <strong>@{{ user.username }} deposit {{ user.amount }} USDT</strong>
                                        </li>
                                    </ul>
                                </div>
                            </div>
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
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import swal from "sweetalert2";
import { useUserStore } from "~~/stores/user";

import { useRandomUsers } from '@/compositions/useRandomUsers';
const { users } = useRandomUsers();


const userStore = useUserStore();
const router = useRouter()
const isLoggedIn = computed(() => userStore.isLoggedIn);
definePageMeta({
    middleware: "is-logged-out",
});

const deposit_amount = ref("");
const errors = ref({});
const minimum_amt = 20;
const show_messages = ref("");
const loanBalance = ref('');

const loading = ref(false);

const formatDateTime = (dateTimeString) => {
    const date = new Date(dateTimeString);
    const formattedDateTime = date.toISOString().slice(0, 19).replace('T', ' ');
    return formattedDateTime;
};

const depositSubmit = () => {
    const dpAmount = deposit_amount.value;

    if (dpAmount == "") {
        error_noti();
        return false;
    } else {

        if (dpAmount >= minimum_amt) {
            show_messages.value = "";
            localStorage.setItem('depositAmount', dpAmount)
            console.log(`Deposit amount ${dpAmount} has been saved to local storage.`)
            router.push('/dashboard/deposit/deposit-confirm')
        } else {
            show_messages.value = `Deposit minimum amount is ${minimum_amt}`;
            deposit_amount.value = "";

        }
    }
}

const isNumber = ($event) => {
    let keyCode = $event.keyCode ? $event.keyCode : $event.which;
    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) {
        // 46 is dot
        $event.preventDefault();
    }
};

const error_noti = () => {
    const Toast = swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = swal.stopTimer;
            toast.onmouseleave = swal.resumeTimer;
        },
    });
    Toast.fire({
        icon: "error",
        title: "Please input amount.",
    });
};

const depsoit_trxId = ref('');
const depsoit_frmDate = ref('');
const depsoit_toDate = ref('');
const depositData = ref([]);

const withdrawal_Id = ref('');
const withdrawal_frmDate = ref('');
const withdrawal_toDate = ref('');

const withdrwalData = ref([]);
const loanData = ref([]);
const rewardsData = ref([]);
const usdtAmount = ref(0);
const currentprice = ref(0);

const convert_usdt = ref(0);
const balanceOcn = ref(0);

const formatNumber = (value) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
};

const fetchDepositData = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/deposit/getDepositfetchdata", {
            params: {
                trxId: depsoit_trxId.value,
                frmDate: depsoit_frmDate.value,
                toDate: depsoit_toDate.value
            }
        });
        //console.log("Response data:", response.data.levels);
        depositData.value = response.data.depositData;
        usdtAmount.value = response.data.depositAmount;

    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const fetchWithdrawalData = async () => {
    try {
        loading.value = true;
        const response = await axios.get("/deposit/getWithdrwalfetchdata", {
            params: {
                withdrawal_Id: withdrawal_Id.value,
                frmDate: withdrawal_frmDate.value,
                toDate: withdrawal_toDate.value
            }
        });
        //console.log("Response data:", response.data.levels);
        withdrwalData.value = response.data.withdrwalData;

    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};


const fetchLoanData = async () => {

    try {
        loading.value = true;
        const response = await axios.get("/loan/getAdminSendingLoan");
        console.log("Response data:", response.data.loanBalance);
        loanData.value = response.data.data;
        loanBalance.value = response.data.loanBalance;

    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }

}


const fetchRewardData = async () => {

    try {
        loading.value = true;
        const response = await axios.get("/reward/getAdminSendingRewards");
        //console.log("Response data:", response.data.levels);
        rewardsData.value = response.data.data;

    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }

}



const getCurrentPrices = async () => {
    try {
        const response = await axios.get("/trading/getCurrentPrice");
        currentprice.value = response.data.current_price;
        const res = await axios.get("/trading/getToken");
        const token = res.data.ocntoken;
        const cp = response.data.current_price;
        convert_usdt.value = Number((cp * token).toFixed(2));

    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

const getocntokenBalance = async () => {
    try {
        const response = await axios.get("/trading/getToken");
        balanceOcn.value = response.data.ocntoken;

    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

onMounted(() => {
    fetchLoanData();
    getCurrentPrices();
    getocntokenBalance();
    fetchDepositData();
    fetchWithdrawalData();
    const flattabs = () => {
        $('.flat-tabs').each(function () {
            $(this).find('.content-tab').children().hide()
            $(this).find('.content-tab').children().first().show()
            $(this).find('.menu-tab').children('li').on('click', function () {
                const liActive = $(this).index()
                const contentActive = $(this).siblings().removeClass('active').parents('.flat-tabs').find('.content-tab').children().eq(liActive)
                contentActive.addClass('active').fadeIn('slow')
                contentActive.siblings().removeClass('active')
                $(this).addClass('active').parents('.flat-tabs').find('.content-tab').children().eq(liActive).siblings().hide()
            })
        })
    }

    flattabs()
})

</script>

<style scoped>
/* ============================================================================
   Wallet page — complete redesign
   Theme: deep navy panels, gold accents, white cards.
   All rules start with .wallet-page so other pages do not change.
   ========================================================================== */
.wallet-page {
    --w-navy: #0b1a33;
    --w-navy-2: #16386f;
    --w-gold: #e0aa48;
    --w-gold-2: #ffdc92;
    --w-gold-soft: rgba(224, 170, 72, 0.16);
    --w-line: #e6eaf2;
    --w-ink: #101a2b;
    --w-muted: #67738a;
    --w-surface: #ffffff;
    --w-radius: 18px;

    background:
        radial-gradient(900px 400px at 100% -10%, rgba(224, 170, 72, 0.16), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--w-ink);
}


/* ---------- Page head ---------- */
.wallet-page .wallet-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.wallet-page .wallet-eyebrow {
    margin: 0 0 4px;
    color: var(--w-muted);
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.wallet-page .wallet-title {
    margin: 0;
    color: var(--w-navy);
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.wallet-page .wallet-sub {
    margin: 4px 0 0;
    color: var(--w-muted);
    font-size: 13px;
}

.wallet-page .wallet-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border: 1px solid var(--w-line);
    border-radius: 999px;
    background: var(--w-surface);
    box-shadow: 0 10px 24px -20px rgba(11, 26, 51, 0.8);
    color: var(--w-navy);
    font-size: 13px;
    font-weight: 600;
}

.wallet-page .wallet-chip__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--w-gold);
    box-shadow: 0 0 0 4px var(--w-gold-soft);
}

/* ---------- Balance cards ---------- */
.wallet-page .wallet-cards {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}

.wallet-page .wallet-card {
    position: relative;
    overflow: hidden;
    padding: 22px 24px;
    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: var(--w-radius);
    background:
        radial-gradient(120% 130% at 100% 0%, rgba(224, 170, 72, 0.24), transparent 58%),
        linear-gradient(150deg, var(--w-navy-2) 0%, var(--w-navy) 72%);
    box-shadow: 0 20px 44px -26px rgba(11, 26, 51, 0.85);
    color: #ffffff;
}

.wallet-page .wallet-card--usdt {
    background:
        radial-gradient(120% 130% at 100% 0%, rgba(96, 176, 255, 0.24), transparent 58%),
        linear-gradient(150deg, #12325f 0%, var(--w-navy) 72%);
}

.wallet-page .wallet-card::after {
    content: "";
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--w-gold), var(--w-gold-2), var(--w-gold));
}

.wallet-page .wallet-card--usdt::after {
    background: linear-gradient(90deg, #4f9dff, #9fd2ff, #4f9dff);
}

.wallet-page .wallet-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}

.wallet-page .wallet-card__label {
    color: rgba(255, 255, 255, 0.7);
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.wallet-page .wallet-card__icon {
    display: block;
    flex: 0 0 auto;
    width: 30px;
    height: 30px;
    filter: drop-shadow(0 6px 10px rgba(224, 170, 72, 0.35));
}

.wallet-page .wallet-card--usdt .wallet-card__icon {
    filter: drop-shadow(0 6px 10px rgba(96, 176, 255, 0.4));
}

.wallet-page .wallet-card__value {
    margin: 0;
    color: var(--w-gold-2);
    font-size: 30px;
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -0.02em;
    word-break: break-all;
}

.wallet-page .wallet-card--usdt .wallet-card__value {
    color: #bfe0ff;
}

.wallet-page .wallet-card__sub {
    margin: 6px 0 0;
    color: rgba(255, 255, 255, 0.72);
    font-size: 12.5px;
    font-weight: 500;
}

/* ---------- Actions ---------- */
.wallet-page .wallet-actions {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
    margin-bottom: 22px;
}

.wallet-page .wallet-btn {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    min-height: 96px;
    padding: 16px 12px;
    border: 1px solid transparent;
    border-radius: 16px;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: 0.02em;
    text-align: center;
    text-decoration: none;
    box-shadow: 0 16px 30px -20px rgba(11, 26, 51, 0.9);
    transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
}

.wallet-page .wallet-btn::after {
    content: "";
    position: absolute;
    top: 0;
    left: -70%;
    width: 45%;
    height: 100%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.42), transparent);
    transform: skewX(-18deg);
    transition: left 0.5s ease;
    pointer-events: none;
}

.wallet-page .wallet-btn:hover::after {
    left: 125%;
}

.wallet-page .wallet-btn__ico {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.24);
    transition: transform 0.2s ease, background 0.2s ease;
}

.wallet-page .wallet-btn__ico svg {
    display: block;
    width: 19px;
    height: 19px;
}

.wallet-page .wallet-btn__label {
    position: relative;
    z-index: 1;
}

.wallet-page .wallet-btn:hover {
    transform: translateY(-3px);
    color: #ffffff;
    box-shadow: 0 22px 36px -18px rgba(11, 26, 51, 0.55);
    filter: saturate(1.1);
}

.wallet-page .wallet-btn:hover .wallet-btn__ico {
    transform: scale(1.1);
    background: rgba(255, 255, 255, 0.34);
}

.wallet-page .wallet-btn:active {
    transform: translateY(0) scale(0.985);
}

.wallet-page .wallet-btn:focus-visible {
    outline: 3px solid rgba(224, 170, 72, 0.55);
    outline-offset: 3px;
}

/* Deposit — gold */
.wallet-page .wallet-btn--deposit {
    background-image: linear-gradient(135deg, #ffe6b3 0%, #e0aa48 78%);
    color: #0b1a33;
    box-shadow: 0 16px 30px -18px rgba(224, 170, 72, 1);
}

.wallet-page .wallet-btn--deposit .wallet-btn__ico {
    background: rgba(11, 26, 51, 0.14);
}

.wallet-page .wallet-btn--deposit:hover {
    color: #0b1a33;
}

.wallet-page .wallet-btn--deposit:hover .wallet-btn__ico {
    background: rgba(11, 26, 51, 0.22);
}

/* Withdraw — blue */
.wallet-page .wallet-btn--withdraw {
    background-image: linear-gradient(135deg, #69b6ff 0%, #2f74e6 78%);
    box-shadow: 0 16px 30px -18px rgba(47, 116, 230, 1);
}

/* Pay — violet */
.wallet-page .wallet-btn--pay {
    background-image: linear-gradient(135deg, #c68bff 0%, #7a4ff0 78%);
    box-shadow: 0 16px 30px -18px rgba(122, 79, 240, 1);
}

/* ---------- History panel ---------- */
.wallet-page .wallet-panel {
    padding: 20px;
    border: 1px solid var(--w-line);
    border-radius: var(--w-radius);
    background: var(--w-surface);
    box-shadow: 0 24px 50px -40px rgba(11, 26, 51, 0.7);
}

.wallet-page .wallet-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin: 0 0 16px;
    padding: 0 0 14px;
    border-bottom: 1px solid var(--w-line);
    list-style: none;
}

.wallet-page .wallet-tabs li {
    margin: 0;
    padding: 0;
    line-height: 1;
}

.wallet-page .wallet-tabs li h5 {
    display: block;
    margin: 0;
    padding: 9px 16px;
    border-radius: 10px;
    color: var(--w-muted) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    white-space: nowrap;
    cursor: pointer;
    transition: background 0.18s ease, color 0.18s ease;
}

.wallet-page .wallet-tabs li h5:hover {
    background: rgba(11, 26, 51, 0.05);
    color: var(--w-navy) !important;
}

.wallet-page .wallet-tabs li.active h5 {
    background: var(--w-navy) !important;
    color: var(--w-gold-2) !important;
    box-shadow: 0 10px 20px -14px rgba(11, 26, 51, 0.95);
}

.wallet-page .loading-indicator {
    padding: 6px 0 18px;
    text-align: center;
}

.wallet-page .content-tab {
    width: 100%;
    padding-left: 0;
}

/* ---------- Filters ---------- */
.wallet-page .wallet-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}

.wallet-page .wallet-field {
    flex: 1 1 220px;
    min-width: 0;
}

.wallet-page .wallet-field--date {
    flex: 0 1 160px;
}

.wallet-page .wallet-filters input {
    width: 100%;
    height: 42px;
    padding: 8px 14px !important;
    border: 1px solid var(--w-line) !important;
    border-radius: 10px !important;
    background: #fbfcfe !important;
    color: var(--w-ink) !important;
    font-size: 13px !important;
    box-shadow: none !important;
}

.wallet-page .wallet-filters input::placeholder {
    color: #9aa4b6;
}

.wallet-page .wallet-filters input:focus {
    border-color: var(--w-gold) !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px var(--w-gold-soft) !important;
    outline: none;
}

.wallet-page .wallet-filter-sep {
    color: var(--w-muted);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

/* ---------- Tables ---------- */
.wallet-page .wallet-table {
    border: 1px solid var(--w-line);
    border-radius: 14px;
    overflow: hidden;
}

.wallet-page .wallet-table .table {
    margin: 0;
    --bs-table-bg: transparent;
    --bs-table-color: var(--w-ink);
    --bs-table-striped-bg: transparent;
    --bs-table-hover-bg: #faf7f0;
    color: var(--w-ink);
    font-size: 13px;
}

.wallet-page .wallet-table .table thead th {
    padding: 12px 16px;
    background: #f2f5fb !important;
    border-bottom: 1px solid var(--w-line) !important;
    color: var(--w-navy) !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    white-space: nowrap;
}

.wallet-page .wallet-table .table tbody td {
    padding: 13px 16px;
    border-bottom: 1px solid #f0f3f8;
    color: var(--w-ink);
    vertical-align: middle;
}

.wallet-page .wallet-table .table tbody tr:last-child td {
    border-bottom: none;
}

.wallet-page .wallet-table .table tbody tr:hover > * {
    background-color: #faf7f0 !important;
}

.wallet-page .wallet-mono {
    color: var(--w-navy) !important;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 12.5px;
}

.wallet-page .wallet-strong {
    color: var(--w-navy) !important;
    font-weight: 700;
}

.wallet-page .wallet-empty {
    padding: 26px 16px !important;
    color: var(--w-muted) !important;
    font-size: 13px;
    text-align: center;
}

/* Status pills still use the shared ds-status base */
.wallet-page .ds-status {
    padding: 4px 10px;
    font-size: 11.5px;
    font-weight: 600;
}

.wallet-page .ds-status-pending {
    background: var(--w-gold-soft);
    color: #8a5f0c;
}

.wallet-page .ds-status-approved {
    background: #e6f6ec;
    color: #147a3c;
}

.wallet-page .ds-status-rejected {
    background: #fdeaea;
    color: #b42318;
}

.wallet-page .ds-status-info {
    background: #e8f1fd;
    color: #1a5bb8;
}

/* ---------- Pay / Loan table (redesigned) ---------- */
.wallet-page .wallet-table-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    padding: 12px 16px;
    border: 1px solid var(--w-line);
    border-radius: 12px;
    background: linear-gradient(90deg, #fbfcff 0%, #f4f7fd 100%);
}

.wallet-page .wallet-table-head__ico {
    display: grid;
    place-items: center;
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: linear-gradient(135deg, #c68bff 0%, #7a4ff0 100%);
    color: #ffffff;
    box-shadow: 0 10px 18px -12px rgba(122, 79, 240, 0.9);
}

.wallet-page .wallet-table-head__ico svg {
    width: 20px;
    height: 20px;
}

.wallet-page .wallet-table-head__text {
    flex: 1 1 auto;
    min-width: 0;
}

.wallet-page .wallet-table-head__text h6 {
    margin: 0;
    color: var(--w-navy);
    font-size: 14px;
    font-weight: 700;
    letter-spacing: -0.01em;
}

.wallet-page .wallet-table-head__text p {
    margin: 2px 0 0;
    color: var(--w-muted);
    font-size: 12px;
}

.wallet-page .wallet-table-head__count {
    flex: 0 0 auto;
    padding: 5px 12px;
    border: 1px solid rgba(122, 79, 240, 0.25);
    border-radius: 999px;
    background: rgba(122, 79, 240, 0.08);
    color: #5b3ec8;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}

/* Navy gradient header row */
.wallet-page .wallet-table--pay .table thead tr {
    background: linear-gradient(90deg, var(--w-navy) 0%, var(--w-navy-2) 100%);
}

.wallet-page .wallet-table--pay .table thead th {
    background: transparent !important;
    border-bottom: none !important;
    color: #ffffff !important;
    font-size: 10.5px !important;
    letter-spacing: 0.1em;
}

.wallet-page .wallet-table--pay .table tbody tr:nth-child(even) > * {
    background: #f8fafd;
}

.wallet-page .wallet-table--pay .table tbody tr:hover > * {
    background: #f3edff !important;
}

/* Row number */
.wallet-page .pay-th-no,
.wallet-page .pay-no {
    width: 52px;
    text-align: center;
}

.wallet-page .pay-no {
    color: var(--w-muted) !important;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 12px;
    font-weight: 600;
}

/* Date split into date + time lines */
.wallet-page .pay-date {
    white-space: nowrap;
}

.wallet-page .pay-date__main {
    display: block;
    color: var(--w-navy);
    font-size: 13px;
    font-weight: 600;
}

.wallet-page .pay-date__time {
    display: block;
    margin-top: 2px;
    color: var(--w-muted);
    font-size: 11px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
}

/* Amount chip */
.wallet-page .pay-amount {
    display: inline-flex;
    align-items: baseline;
    gap: 5px;
    padding: 6px 12px;
    border: 1px solid rgba(224, 170, 72, 0.35);
    border-radius: 999px;
    background: var(--w-gold-soft);
    line-height: 1;
}

.wallet-page .pay-amount b {
    color: var(--w-navy);
    font-size: 13.5px;
    font-weight: 800;
    letter-spacing: -0.01em;
}

.wallet-page .pay-amount i {
    color: #8a5f0c;
    font-size: 10.5px;
    font-style: normal;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

/* Status pill with dot */
.wallet-page .pay-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
}

.wallet-page .pay-status__dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.55);
}

.wallet-page .pay-status--pending {
    background: var(--w-gold-soft);
    color: #8a5f0c;
}

.wallet-page .pay-status--approved {
    background: #e6f6ec;
    color: #147a3c;
}

.wallet-page .pay-status--rejected {
    background: #fdeaea;
    color: #b42318;
}

/* Empty state with icon */
.wallet-page .wallet-table--pay .wallet-empty {
    padding: 34px 16px !important;
}

.wallet-page .wallet-empty__ico {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    margin: 0 auto 10px;
    border: 1px dashed #c9d2e2;
    border-radius: 50%;
    background: #f7f9fd;
    color: #9aa4b6;
}

.wallet-page .wallet-empty__ico svg {
    width: 22px;
    height: 22px;
}

/* ---------- Deposit sheet ---------- */
.wallet-page .wallet-sheet {
    border-radius: 22px 22px 0 0;
    background: var(--w-surface);
}

.wallet-page .wallet-sheet .input_group .coin-ico {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
}

.wallet-page .wallet-sheet .btn-action.style-5,
.wallet-page .wallet-sheet .btn_confirm {
    width: 100%;
    min-height: 44px;
    border: none !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, var(--w-gold-2) 0%, var(--w-gold) 100%) !important;
    color: var(--w-navy) !important;
    font-weight: 700 !important;
    box-shadow: 0 14px 26px -18px rgba(224, 170, 72, 1) !important;
}

.wallet-page .refer_members ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.wallet-page .refer_members li {
    padding: 8px 0;
    border-bottom: 1px dashed var(--w-line);
    color: var(--w-muted);
    font-size: 12.5px;
}

/* ---------- Full width / full height layout ---------- */
.wallet-page > .dashboard_main_content {
    min-width: 0;
}

.wallet-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.wallet-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

.wallet-page .wallet-head {
    flex: 0 0 auto;
    margin-top: 16px;
}

.wallet-page .wallet-panel {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-width: 0;
    width: 100%;
}

.wallet-page .wallet-panel .flat-tabs,
.wallet-page .wallet-panel .content-tab {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.wallet-page .wallet-panel .content-tab {
    flex: 1 1 auto;
    min-height: 0;
}

.wallet-page .wallet-panel .content-inner {
    min-width: 0;
}

.wallet-page .wallet-table {
    width: 100%;
    min-width: 0;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

.wallet-page .wallet-table table {
    width: 100%;
    min-width: 640px;
}

/* ---------- Small screens ---------- */
@media (max-width: 1199.98px) {
    .wallet-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991.98px) {
    .wallet-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .wallet-page .wallet-title {
        font-size: 22px;
    }

    .wallet-page .wallet-card__value {
        font-size: 24px;
    }
}

@media (max-width: 767.98px) {
    .wallet-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    /* Page head text: desktop only. Chip stays, full width. */
    .wallet-page .wallet-head {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        margin-bottom: 14px;
    }

    .wallet-page .wallet-head__text {
        display: none;
    }

    .wallet-page .wallet-chip {
        display: flex;
        width: 100%;
        justify-content: center;
        text-align: center;
    }

    .wallet-page .wallet-cards {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .wallet-page .wallet-card {
        padding: 18px 18px;
    }

    .wallet-page .wallet-panel {
        padding: 14px;
        border-radius: 16px;
    }

    .wallet-page .wallet-actions {
        gap: 10px;
    }

    .wallet-page .wallet-btn {
        min-height: 82px;
        padding: 12px 8px;
        border-radius: 14px;
        font-size: 12.5px;
    }

    .wallet-page .wallet-btn__ico {
        width: 30px;
        height: 30px;
    }

    .wallet-page .wallet-btn__ico svg {
        width: 17px;
        height: 17px;
    }

    .wallet-page .wallet-field--date {
        flex: 1 1 45%;
    }

    .wallet-page .wallet-filter-sep {
        display: none;
    }

    .wallet-page .wallet-table table {
        min-width: 540px;
    }

    .wallet-page .wallet-table th {
        font-size: 11px;
    }

    .wallet-page .wallet-table td {
        font-size: 12px;
    }
}

@media (max-width: 575.98px) {
    .wallet-page .dashboard__content {
        padding: 72px 10px 14px;
    }

    .wallet-page .wallet-title {
        font-size: 20px;
    }

    .wallet-page .wallet-card__value {
        font-size: 21px;
    }

    .wallet-page .wallet-actions {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .wallet-page .wallet-btn {
        flex-direction: row;
        min-height: 54px;
        padding: 0 18px;
        gap: 12px;
        font-size: 14px;
    }

    .wallet-page .wallet-btn__ico {
        width: 28px;
        height: 28px;
    }

    .wallet-page .wallet-tabs h5 {
        font-size: 12px;
        padding: 7px 12px;
    }
}
</style>
<style scoped>
/* ============================================================================
   Wallet deposit offcanvas (#deposit_) — colorful magenta / violet theme
   ========================================================================== */
#deposit_.dep-sheet {
  overflow: hidden;
  min-height: auto !important;
  max-height: 92vh;
  border-top: none !important;
  border-radius: 26px 26px 0 0 !important;
  background: linear-gradient(180deg, #ffffff 0%, #fbf6ff 100%) !important;
  box-shadow: 0 -24px 60px -24px rgba(192, 4, 222, 0.55) !important;
  color: #2b1636;
}

#deposit_ .dep-sheet__head {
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

#deposit_ .dep-sheet__orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(28px);
  pointer-events: none;
}

#deposit_ .dep-sheet__orb--a {
  top: -60px;
  right: 12%;
  width: 150px;
  height: 150px;
  background: rgba(255, 209, 102, 0.55);
}

#deposit_ .dep-sheet__orb--b {
  bottom: -70px;
  left: 20%;
  width: 160px;
  height: 160px;
  background: rgba(20, 210, 200, 0.45);
}

#deposit_ .dep-sheet__title {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}

#deposit_ .dep-sheet__ico {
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

#deposit_ .dep-sheet__ico svg {
  width: 22px;
  height: 22px;
}

#deposit_ .dep-sheet__title h5.offcanvas-title {
  margin: 0;
  color: #ffffff !important;
  font-size: 18px !important;
  font-weight: 700 !important;
}

#deposit_ .dep-sheet__title p {
  margin: 2px 0 0;
  color: rgba(255, 255, 255, 0.85);
  font-size: 12px;
  font-weight: 500;
}

#deposit_ .dep-sheet__close {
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

#deposit_ .dep-sheet__close svg {
  width: 16px;
  height: 16px;
}

#deposit_ .dep-sheet__close:hover {
  background: rgba(255, 255, 255, 0.32);
  transform: rotate(90deg);
}

/* ---------- Body ---------- */
#deposit_ .dep-sheet__body {
  padding: 18px 22px 26px !important;
  background: linear-gradient(180deg, #ffffff 0%, #fbf6ff 100%);
}

#deposit_ .confirmation_box {
  border: none !important;
  border-radius: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
  padding: 0 !important;
}

#deposit_ .confirm_details {
  text-align: center;
}

/* note box */
#deposit_ .dep-sheet__note {
  display: flex;
  align-items: flex-start;
  gap: 9px;
  margin: 0 0 16px;
  padding: 11px 13px;
  border: 1px solid rgba(224, 170, 72, 0.42);
  border-radius: 14px;
  background: linear-gradient(180deg, rgba(224, 170, 72, 0.14), rgba(224, 170, 72, 0.05));
  color: #6b5524;
  font-size: 12px;
  line-height: 1.55;
  text-align: left;
}

#deposit_ .dep-sheet__note svg {
  flex: 0 0 auto;
  width: 17px;
  height: 17px;
  margin-top: 1px;
  color: #b7822c;
}

#deposit_ .dep-sheet__note strong {
  color: #b7822c;
  font-weight: 700;
}

/* fields */
#deposit_ .but_token_form {
  text-align: left;
}

#deposit_ .dep-sheet__field {
  margin-bottom: 14px;
}

#deposit_ .but_token_form label,
#deposit_ .but_token_form h6 {
  display: flex;
  align-items: center;
  gap: 6px;
  margin: 0 0 7px;
  color: #2b1636;
  font-size: 13px !important;
  font-weight: 700 !important;
  letter-spacing: 0.02em;
}

#deposit_ .but_token_form label span {
  color: #8a7aa0;
  font-size: 11.5px;
  font-weight: 600;
}

#deposit_ .but_token_form .input_group {
  position: relative;
  margin-bottom: 0;
}

#deposit_ .but_token_form .input_group input {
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

#deposit_ .but_token_form .input_group input:focus {
  outline: none !important;
  border-color: rgba(192, 4, 222, 0.65) !important;
  box-shadow: 0 0 0 4px rgba(192, 4, 222, 0.14) !important;
}

#deposit_ .but_token_form .input_group .coin-ico {
  position: absolute;
  top: 50%;
  right: 12px;
  transform: translateY(-50%);
  width: 24px;
  height: 24px;
}

#deposit_ .but_token_form .text-danger,
#deposit_ .dep-sheet__msg {
  display: block;
  margin: 6px 0 0;
  color: #d6246e !important;
  font-size: 12px;
  font-weight: 500;
  line-height: 1.4;
  text-align: left;
}

/* submit */
#deposit_ .dep-sheet__submit.btn-action.style-5 {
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

#deposit_ .dep-sheet__submit svg {
  width: 18px;
  height: 18px;
}

#deposit_ .dep-sheet__submit.btn-action.style-5:hover {
  transform: translateY(-2px);
  filter: brightness(1.06);
  box-shadow: 0 20px 34px -16px rgba(192, 4, 222, 1) !important;
}

/* latest deposit list */
#deposit_ .dep-sheet__latest.latest_buy {
  max-height: 260px;
  margin-top: 16px;
  padding: 0;
  border: none;
  background: transparent;
}

#deposit_ .dep-sheet__latest h6 {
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

#deposit_ .dep-sheet__latest h6::before {
  content: "";
  width: 4px;
  height: 15px;
  border-radius: 4px;
  background: linear-gradient(180deg, #f54097, #7b1fd4);
}

#deposit_ .dep-sheet__latest ul {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin: 0;
  padding: 0;
  list-style: none;
}

#deposit_ .dep-sheet__latest ul li {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 12px;
  border: 1px solid rgba(63, 38, 217, 0.14);
  border-radius: 12px;
  background: linear-gradient(90deg, rgba(245, 64, 151, 0.08), rgba(63, 38, 217, 0.07));
}

#deposit_ .dep-sheet__latest ul li::before {
  content: "";
  flex: 0 0 auto;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: linear-gradient(135deg, #f54097, #7b1fd4);
}

#deposit_ .dep-sheet__latest ul li strong {
  color: #2b1636 !important;
  font-size: 12px !important;
  font-weight: 600 !important;
}

@media (max-width: 575.98px) {
  #deposit_ .dep-sheet__head {
    padding: 14px 16px;
  }

  #deposit_ .dep-sheet__body {
    padding: 14px 16px 20px !important;
  }
}
</style>

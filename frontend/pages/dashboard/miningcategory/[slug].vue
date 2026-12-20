<template>
    <div class="dashboard show mining-page">
        <title>Pricing</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />
                <div class="mining-loading" v-if="loading">
                    <p class="mining-loading-text">Initialized your machine, be patient....</p>
                    <div class="mining-progress">
                        <div class="mining-progress-bar"></div>
                    </div>
                </div>

                <div class="dashboard__main">
                    <div class="section-faq style-5 mb-0">
                        <div class="faq__content">
                            <div class="flat-tabs mt-0">
                                <ul class="menu-tab">
                                    <li v-for="v in categoryData" :key="v.id" :class="{ active: v.slug === slugvalue }">
                                        <h5><nuxt-link :to="`/dashboard/miningcategory/${v.slug}`">{{ v.name
                                                }}</nuxt-link></h5>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="pricing_section">
                        <div class="pricing_box" v-for="v in catData" :key="v.id">
                            <img src="assets/images/1.png" alt="" class="img-fluid">
                            <h1>{{ v.mining_cat_name }}</h1>
                            <h4 class="price_">{{ v.duration }} days</h4>
                            <h4>${{ v.prices }}</h4>
                            {{ v.offer_description }}
                            <ul class="options d-none">
                                <li>Save $0.00</li>
                                <li>max mining $13</li>
                                <li>max mining 1 hour</li>
                                <li>Live Support</li>
                            </ul>
                            <button class="btn-action-outline style-5" data-bs-toggle="modal"
                                data-bs-target="#boostModal" @click="setData(v); getusdtBalance()">Purchase</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Modal  -->
    <!-- ================== purchase modal ================  -->
    <div class="modal fade" id="boostModal" tabindex="-1" aria-labelledby="boostModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content purchase-modal">
                <div class="purchase-modal__head">
                    <div class="purchase-modal__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                    <h5 class="modal-title" id="boostModalLabel">Purchase Plan</h5>
                    <p class="purchase-modal__sub">Choose how you want to buy</p>
                    <button type="button" class="purchase-modal__close" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body purchase-modal__body">
                    <div class="purchase-balance">
                        <span class="purchase-balance__label">Your USDT balance</span>
                        <strong class="purchase-balance__value">
                            <img src="assets/images/usdt.png" alt="USDT">{{ usdtBalance }}
                        </strong>
                    </div>
                    <div class="purchase-actions">
                        <button class="purchase-btn purchase-btn--primary" data-bs-dismiss="modal" aria-label="Close"
                            @click="buyForMe">
                            <i class="fas fa-bolt"></i>
                            Buy for me
                        </button>
                        <button class="purchase-btn purchase-btn--ghost" data-bs-toggle="offcanvas"
                            data-bs-target="#bot_confirm" aria-controls="bot_confirm">
                            <i class="fas fa-user-plus"></i>
                            Buy for Friend
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bot offcanvas  -->
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="bot_confirm" aria-labelledby="bot_confirmLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mininge_confirmLabel"></h5>
            <button type="button" class="btn_close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"><i
                    class="fas fa-times"></i></button>
        </div>
        <div class="offcanvas-body small pt-0">
            <div class="row">
                <div class="col-md-6 m-auto">
                    <div class="sticky-top bg_main">
                        <div class="d-flex justify-content-between mb-2 align-items-center">
                            <div>
                                <h4 class="mb-1">Select friend </h4>
                                <small class="text-danger">Only for level 1</small>
                            </div>
                            <button class="btn-action style-5 btn_confirm" data-bs-dismiss="modal" aria-label="Close"
                                @click="buyfriendConfirm">Confirm</button>
                        </div>
                        <div class="input_form mb-2 m-0">
                            <input type="text" placeholder="Search by user email" class="form-control" v-model="email"
                                @keyup="getLevelOne">
                        </div>
                    </div>

                    <div class="select_member">
                        <ul>
                            <li>
                                <div class="list_title">
                                    <strong>Email </strong>
                                    <strong>Reg. Date</strong>
                                </div>
                            </li>
                            <li v-for="v in leveldata" :key="v.id">
                                <input type="radio" name="friend" id="fSelect">
                                <label for="fSelect" @click="buyfriend(v)">
                                    <div class="member_left">
                                        <div class="member_desc">
                                            <div>
                                                <p>{{ v.email }}</p>
                                                <span>ID:{{ v.ocn_id }}</span>
                                                <span>Leve 1</span>
                                            </div>
                                        </div>
                                    </div>
                                    <strong class="text-end"><span> {{ formatDateTime(v.created_at) }} </span></strong>
                                </label>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END Modal  -->
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from "sweetalert2";
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

definePageMeta({
    middleware: 'is-logged-out',
})

const loading = ref(true);
const router = useRoute();

const catData = ref([]);
const categoryData = ref([]);
const leveldata = ref([]);
const slugvalue = ref('');
const usdtBalance = ref('');
const durationId = ref('');
const selectedPrices = ref('');
const email = ref('');
const userid = ref('');

const setData = (v) => {
    durationId.value = v.id;
    selectedPrices.value = v.prices;
}

const formatDateTime = (dateTimeString) => {
    const date = new Date(dateTimeString);
    const formattedDateTime = date.toISOString().slice(0, 19).replace('T', ' ');
    return formattedDateTime;
};


const buyfriend = (user) => {
    email.value = user.email;
    userid.value = user.id;
}

const buyfriendConfirm = async () => {

    const response = await axios.get('/mining/buyForFriend', {
        params: {
            userid: userid.value,
            durationId: durationId.value,
            selectedPrices: selectedPrices.value
        }
    });
    if (response.data.status == 0) {
            console.log('Expire:', response.data.notify);
            error_msg(response.data.notify);
    }

    if (response.data.status == 1) {
        console.log('Success:', response.data.notify);
        success_msg(response.data.notify)
        router.push('/dashboard/success')
    }

   

}


const buyForMe = async () => {

    try {
        const response = await axios.get('/mining/buyForMe', {
            params: {
                durationId: durationId.value,
                selectedPrices: selectedPrices.value,
            }
        });

        if (response.data.status == 0) {
            console.log('Expire:', response.data.notify);
            error_msg(response.data.notify);
        }

        if (response.data.status == 1) {
            console.log('Success:', response.data.notify);
            success_msg(response.data.notify)
        }

    } catch (error) {
        if (error.response && error.response.status === 422) {
            const invalidAmountMessage = error.response.data.invalid_amount;
            error_msg(invalidAmountMessage);
            //console.log("======", error.response.data.invalid_amount);
        } else {
            console.error('An error occurred:', error);
        }
    }
};

const error_msg = (invalidAmountMessage) => {
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: invalidAmountMessage,
        confirmButtonText: "OK",
        buttonsStyling: false,
        customClass: {
            popup: 'ios-alert',
            title: 'ios-alert-title',
            htmlContainer: 'ios-alert-text',
            confirmButton: 'ios-alert-btn',
            icon: 'ios-alert-icon'
        }
    });

}

const success_msg = (successmsg) => {

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    Toast.fire({
        icon: "success",
        title: successmsg
    });
}
const CATEGORY_TABS_KEY = 'miningCategoryTabsCacheV2';

const fetchData = async () => {
    try {
        const cached = localStorage.getItem(CATEGORY_TABS_KEY);
        if (cached) categoryData.value = JSON.parse(cached);
    } catch (e) {}
    try {
        const response = await axios.get("/category/getMiningMainCategorys");
        categoryData.value = response.data.data;
        try { localStorage.setItem(CATEGORY_TABS_KEY, JSON.stringify(response.data.data)); } catch (e) {}
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

const getLevelOne = async () => {
    try {
        const response = await axios.get('/affiliate/getLevelOneDetails', {
            params: {
                email: email.value,
                selectedPrices: selectedPrices.value,
            }
        });

        leveldata.value = response.data.level_data;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

const getusdtBalance = async () => {
    try {
        const response = await axios.get("/deposit/getDepositfetchdata");
        usdtBalance.value = response.data.depositAmount;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};
const getParmaSlug = async () => {
    const slug = router.params.slug
    slugvalue.value = slug;
    const cacheKey = `miningCategoryDataCacheV2_${slug}`;
    try {
        const cached = localStorage.getItem(cacheKey);
        if (cached) {
            catData.value = JSON.parse(cached);
            loading.value = false;
        }
    } catch (e) {}
    try {
        const response = await axios.get('/category/getSlugrow', {
            params: {
                slug: slug,
            }
        });
        catData.value = response.data.data;
        try { localStorage.setItem(cacheKey, JSON.stringify(response.data.data)); } catch (e) {}
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    getLevelOne();
    getParmaSlug();
    fetchData();
    getusdtBalance();
});
</script>

<style scoped>
/* Centered loader */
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
  color: #c004de;
  font-size: 14px;
  font-weight: 500;
}

.mining-progress {
  width: 220px;
  height: 6px;
  background: rgba(192, 4, 222, 0.15);
  border-radius: 99px;
  overflow: hidden;
}

.mining-progress-bar {
  width: 40%;
  height: 100%;
  background: linear-gradient(90deg, #c004de, #f54097);
  border-radius: 99px;
  animation: mining-progress 1.2s ease-in-out infinite;
}

@keyframes mining-progress {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(350%); }
}

/* Full-width, light magenta theme */
.dashboard.mining-page .dashboard__content {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background:
    radial-gradient(90% 60% at 0% 0%, rgba(192, 4, 222, 0.10), transparent 60%),
    radial-gradient(80% 50% at 100% 0%, rgba(63, 38, 217, 0.08), transparent 60%),
    linear-gradient(180deg, #fbf6fd 0%, #f6eefb 100%);
}

.dashboard.mining-page .dashboard__main {
  flex: 1 1 auto;
  max-width: none;
  margin: 0;
  width: 100%;
}

.dashboard.mining-page .flat-tabs .menu-tab {
  display: flex;
  flex-wrap: nowrap;
  gap: 4px;
  margin: 0 0 20px;
  padding: 0;
  border: none;
  border-bottom: 1px solid rgba(192, 4, 222, 0.18);
  background: transparent;
  overflow-x: auto;
}

.dashboard.mining-page .flat-tabs .menu-tab li {
  margin: 0;
  padding: 0;
  border: none !important;
  background: transparent !important;
  box-shadow: none !important;
}

.dashboard.mining-page .flat-tabs .menu-tab li h5 {
  margin: 0;
  padding: 0;
  border: none;
  background: transparent;
  font-size: inherit;
}

.dashboard.mining-page .flat-tabs .menu-tab li a {
  display: block;
  margin: 0;
  padding: 10px 14px;
  border: none;
  border-bottom: 2px solid transparent;
  border-radius: 0;
  background: transparent;
  color: #7a5a8c;
  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
  transition: color 0.2s ease, border-color 0.2s ease;
}

.dashboard.mining-page .flat-tabs .menu-tab li a:hover {
  color: #c004de;
  background: transparent;
  border-bottom-color: rgba(192, 4, 222, 0.4);
}

.dashboard.mining-page .flat-tabs .menu-tab li.active a {
  color: #c004de;
  background: transparent;
  border-bottom-color: #c004de;
  box-shadow: none;
}

.dashboard.mining-page .pricing_section {
  gap: 16px;
  width: 100%;
}

.dashboard.mining-page .pricing_box {
  padding: 20px 16px;
  border: 1px solid rgba(192, 4, 222, 0.22);
  border-radius: 20px;
  background:
    radial-gradient(90% 60% at 50% 0%, rgba(192, 4, 222, 0.10), transparent 62%),
    #ffffff;
  box-shadow: 0 14px 30px -22px rgba(192, 4, 222, 0.5);
  color: #6b577b;
  font-size: 13px;
  line-height: 1.6;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dashboard.mining-page .pricing_box:hover {
  transform: translateY(-5px);
  box-shadow: 0 22px 40px -24px rgba(192, 4, 222, 0.7);
}

.dashboard.mining-page .pricing_box img {
  height: 90px;
  width: 90px;
  border-radius: 16px;
  border: 1px solid rgba(192, 4, 222, 0.22);
  background: rgba(192, 4, 222, 0.06);
  object-fit: contain;
}

.dashboard.mining-page .pricing_box h1 {
  margin: 12px 0 10px;
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(192, 4, 222, 0.15);
  color: #2b1636;
  font-size: 16px;
  font-weight: 700;
}

.dashboard.mining-page .pricing_box h4 {
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(192, 4, 222, 0.12);
  color: #7a5a8c;
  font-size: 14px;
  font-weight: 600;
}

.dashboard.mining-page .pricing_box .price_ {
  color: #c004de !important;
  font-size: 22px;
  font-weight: 800;
}

.dashboard.mining-page .pricing_box .options li,
.dashboard.mining-page .pricing_box .options {
  color: #8a7697;
}

.dashboard.mining-page .pricing_box .btn-action-outline {
  width: 100%;
  margin-top: 14px;
  padding: 12px 18px;
  border: none;
  border-radius: 14px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  box-shadow: 0 10px 22px -12px rgba(192, 4, 222, 0.9);
  transition: transform 0.25s ease, filter 0.25s ease;
}

.dashboard.mining-page .pricing_box .btn-action-outline:hover {
  transform: translateY(-2px);
  filter: brightness(1.06);
}

/* Light modal / offcanvas */
.dashboard.mining-page .modal-content {
  background: #ffffff;
  border: 1px solid rgba(192, 4, 222, 0.25);
  border-radius: 20px;
  color: #2b1636;
}

.dashboard.mining-page .modal-header {
  border-bottom: 1px solid rgba(192, 4, 222, 0.15);
}

.dashboard.mining-page .boost_form .top_balance {
  background: rgba(192, 4, 222, 0.07);
  border: 1px solid rgba(192, 4, 222, 0.2);
  border-radius: 14px;
  padding: 12px;
}

.dashboard.mining-page .boost_form .top_balance p,
.dashboard.mining-page .boost_form .top_balance h4 {
  color: #2b1636;
}

.dashboard.mining-page .buy_btns .btn_boost {
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%) !important;
  border: none;
  border-radius: 999px;
  color: #ffffff !important;
}

.dashboard.mining-page .offcanvas {
  background: #ffffff;
  border-top: 2px solid #c004de;
  color: #2b1636;
}

.dashboard.mining-page .offcanvas .select_member ul li {
  border-color: rgba(192, 4, 222, 0.15);
}

.dashboard.mining-page .offcanvas .select_member ul li:hover {
  background: rgba(192, 4, 222, 0.06);
}

@media (max-width: 767px) {
  .dashboard.mining-page .pricing_box {
    padding: 14px 10px;
    border-radius: 16px;
  }

  .dashboard.mining-page .pricing_box h1 {
    font-size: 14px;
  }

  .dashboard.mining-page .pricing_box .price_ {
    font-size: 18px;
  }

  .dashboard.mining-page .flat-tabs .menu-tab {
    flex-wrap: nowrap;
    padding: 8px;
    border-radius: 14px;
  }
}
</style>

<style scoped>
/* ============================================================
   Purchase modal — full redesign
   ============================================================ */
.purchase-modal {
  overflow: hidden;
  border: 1px solid rgba(192, 4, 222, 0.22);
  border-radius: 24px;
  background: #ffffff;
  box-shadow: 0 34px 70px -30px rgba(192, 4, 222, 0.55);
}

.purchase-modal__head {
  position: relative;
  padding: 26px 22px 22px;
  text-align: center;
  background:
    radial-gradient(120% 140% at 0% 0%, rgba(245, 64, 151, 0.85), transparent 60%),
    linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  color: #ffffff;
}

.purchase-modal__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 52px;
  height: 52px;
  margin-bottom: 12px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.18);
  border: 1px solid rgba(255, 255, 255, 0.25);
}

.purchase-modal__icon svg {
  width: 26px;
  height: 26px;
}

.purchase-modal__head .modal-title {
  margin: 0;
  color: #ffffff;
  font-size: 20px;
  font-weight: 700;
}

.purchase-modal__sub {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.75);
  font-size: 13px;
}

.purchase-modal__close {
  position: absolute;
  top: 12px;
  right: 12px;
  width: 32px;
  height: 32px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
  cursor: pointer;
  transition: background 0.2s ease;
}

.purchase-modal__close:hover {
  background: rgba(255, 255, 255, 0.28);
}

.purchase-modal__body {
  padding: 20px;
}

.purchase-balance {
  padding: 18px;
  text-align: center;
  border: 1px solid rgba(192, 4, 222, 0.18);
  border-radius: 16px;
  background: linear-gradient(160deg, rgba(192, 4, 222, 0.10), rgba(63, 38, 217, 0.04));
}

.purchase-balance__label {
  display: block;
  margin-bottom: 6px;
  color: #7a5a8c;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

.purchase-balance__value {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: #2b1636;
  font-size: 24px;
  font-weight: 800;
}

.purchase-balance__value img {
  width: 26px;
  height: 26px;
  object-fit: contain;
}

.purchase-actions {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-top: 18px;
}

.purchase-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 13px 18px;
  border: none;
  border-radius: 14px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: transform 0.2s ease, filter 0.2s ease, background 0.2s ease;
}

.purchase-btn:active {
  transform: scale(0.98);
}

.purchase-btn--primary {
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  color: #ffffff;
  box-shadow: 0 12px 26px -12px rgba(192, 4, 222, 0.95);
}

.purchase-btn--primary:hover {
  filter: brightness(1.07);
}

.purchase-btn--ghost {
  background: rgba(192, 4, 222, 0.08);
  border: 1px solid rgba(192, 4, 222, 0.28);
  color: #c004de;
}

.purchase-btn--ghost:hover {
  background: rgba(192, 4, 222, 0.14);
}

@media (max-width: 575px) {
  .purchase-modal {
    border-radius: 20px;
  }

  .purchase-modal__head {
    padding: 22px 18px 18px;
  }

  .purchase-modal__body {
    padding: 16px;
  }

  .purchase-balance__value {
    font-size: 20px;
  }
}
</style>

<style scoped>
/* ============================================================
   Buy for Friend offcanvas — magenta theme
   ============================================================ */
#bot_confirm {
  border-top: none;
  border-radius: 24px 24px 0 0;
  background: #ffffff;
  box-shadow: 0 -24px 60px -30px rgba(192, 4, 222, 0.55);
  overflow: hidden;
}

#bot_confirm .offcanvas-header {
  position: relative;
  padding: 20px 20px 16px;
  background:
    radial-gradient(120% 140% at 0% 0%, rgba(245, 64, 151, 0.85), transparent 60%),
    linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  border-bottom: none;
}

#bot_confirm .offcanvas-header::after {
  content: "Buy for Friend";
  display: block;
  color: #ffffff;
  font-size: 18px;
  font-weight: 700;
}

#bot_confirm .btn_close {
  position: absolute;
  top: 14px;
  right: 14px;
  width: 32px;
  height: 32px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
  cursor: pointer;
}

#bot_confirm .btn_close:hover {
  background: rgba(255, 255, 255, 0.28);
}

#bot_confirm .offcanvas-body {
  padding: 18px;
}

#bot_confirm .bg_main {
  background: transparent;
  padding: 0;
}

#bot_confirm .bg_main h4 {
  color: #2b1636;
  font-weight: 700;
}

#bot_confirm .bg_main small {
  color: #c004de !important;
  font-weight: 600;
}

#bot_confirm .btn_confirm {
  padding: 10px 18px;
  border: none;
  border-radius: 12px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  box-shadow: 0 10px 22px -12px rgba(192, 4, 222, 0.9);
}

#bot_confirm .input_form .form-control {
  height: 44px;
  border: 1px solid rgba(192, 4, 222, 0.25);
  border-radius: 12px;
  background: rgba(192, 4, 222, 0.05);
  color: #2b1636;
}

#bot_confirm .input_form .form-control:focus {
  border-color: #c004de;
  box-shadow: 0 0 0 3px rgba(192, 4, 222, 0.15);
}

#bot_confirm .select_member ul {
  margin: 0;
  padding: 0;
  list-style: none;
}

#bot_confirm .select_member ul li {
  border: 1px solid rgba(192, 4, 222, 0.14);
  border-radius: 14px;
  margin-bottom: 8px;
  padding: 10px 12px;
  background: #ffffff;
  transition: background 0.2s ease, border-color 0.2s ease;
}

#bot_confirm .select_member ul li:hover {
  background: rgba(192, 4, 222, 0.06);
  border-color: rgba(192, 4, 222, 0.3);
}

#bot_confirm .select_member .list_title {
  border: none;
  background: transparent;
  color: #7a5a8c;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

#bot_confirm .select_member .member_desc p {
  margin: 0;
  color: #2b1636;
  font-size: 13px;
  font-weight: 600;
  word-break: break-all;
}

#bot_confirm .select_member .member_desc span {
  color: #8a7697;
  font-size: 11px;
}

#bot_confirm .select_member ul li strong {
  color: #c004de;
  font-size: 11px;
}
</style>

<style>
/* iOS-style error alert (SweetAlert2 / global) */
.swal2-popup.ios-alert {
  width: 320px;
  padding: 28px 22px 22px;
  border-radius: 28px;
  border: 1px solid rgba(192, 4, 222, 0.18);
  background:
    radial-gradient(120% 100% at 0% 0%, rgba(192, 4, 222, 0.10), transparent 62%),
    #ffffff;
  box-shadow: 0 30px 70px -24px rgba(192, 4, 222, 0.55);
  font-family: inherit;
}

.swal2-popup.ios-alert .ios-alert-icon {
  margin: 0 auto 10px;
  width: 64px;
  height: 64px;
  border: none;
  border-radius: 20px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  box-shadow: 0 14px 30px -12px rgba(192, 4, 222, 0.85);
}

.swal2-popup.ios-alert .ios-alert-icon .swal2-icon-content {
  color: #ffffff;
  font-size: 34px;
}

.swal2-popup.ios-alert .ios-alert-title {
  margin: 0 0 6px;
  padding: 0;
  color: #2b1636;
  font-size: 20px;
  font-weight: 700;
}

.swal2-popup.ios-alert .ios-alert-text {
  margin: 0 0 20px;
  padding: 0;
  color: #6b577b;
  font-size: 14px;
  line-height: 1.5;
}

.swal2-popup.ios-alert .ios-alert-btn {
  width: 100%;
  margin: 0;
  padding: 13px 18px;
  border: none;
  border-radius: 16px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  color: #ffffff;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 12px 26px -12px rgba(192, 4, 222, 0.95);
  transition: transform 0.2s ease, filter 0.2s ease;
}

.swal2-popup.ios-alert .ios-alert-btn:hover {
  filter: brightness(1.07);
}

.swal2-popup.ios-alert .ios-alert-btn:active {
  transform: scale(0.98);
}

.swal2-container.swal2-backdrop-show {
  background: rgba(8, 3, 12, 0.45);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
}
</style>

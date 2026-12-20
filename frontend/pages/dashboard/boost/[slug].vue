<template>
    <div class="dashboard show boost-page">
        <title>Boost</title>

        <!-- Inline SVG icon set (no image or font files needed) -->
        <svg class="boost-sprite" width="0" height="0" aria-hidden="true" focusable="false">
            <symbol id="boost-sprite-ocn" viewBox="0 0 32 32">
                <defs>
                    <linearGradient id="bOcnGrad" x1="4" y1="2" x2="28" y2="30" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#ffdc92" />
                        <stop offset="1" stop-color="#e0aa48" />
                    </linearGradient>
                </defs>
                <circle cx="16" cy="16" r="15" fill="url(#bOcnGrad)" />
                <circle cx="16" cy="16" r="8.5" stroke="#121a2e" stroke-width="2.4" opacity="0.85" fill="none" />
            </symbol>
            <symbol id="boost-sprite-usdt" viewBox="0 0 32 32">
                <defs>
                    <linearGradient id="bUsdtGrad" x1="4" y1="2" x2="28" y2="30" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#9fd2ff" />
                        <stop offset="1" stop-color="#4f9dff" />
                    </linearGradient>
                </defs>
                <circle cx="16" cy="16" r="15" fill="url(#bUsdtGrad)" />
                <path d="M8.5 10.5h15M16 10.5V23M11.5 15.5h9" stroke="#121a2e" stroke-width="2.4"
                    stroke-linecap="round" fill="none" />
            </symbol>
            <symbol id="boost-sprite-rig" viewBox="0 0 24 24" fill="none">
                <rect x="3.5" y="6" width="17" height="9.5" rx="2.5" stroke="currentColor" stroke-width="1.8" />
                <path d="M7 9.5h4.5M7 12h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <path d="M8.5 15.5V18M15.5 15.5V18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </symbol>
            <symbol id="boost-sprite-bot" viewBox="0 0 24 24" fill="none">
                <rect x="4" y="8" width="16" height="11" rx="3" stroke="currentColor" stroke-width="1.8" />
                <path d="M12 4.5V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <circle cx="12" cy="3.6" r="1.3" fill="currentColor" />
                <circle cx="9.4" cy="13" r="1.4" fill="currentColor" />
                <circle cx="14.6" cy="13" r="1.4" fill="currentColor" />
            </symbol>
            <symbol id="boost-sprite-back" viewBox="0 0 24 24" fill="none">
                <path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </symbol>
            <symbol id="boost-sprite-chevron" viewBox="0 0 24 24" fill="none">
                <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </symbol>
            <symbol id="boost-sprite-close" viewBox="0 0 24 24" fill="none">
                <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
            </symbol>
        </svg>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />
                <div class="loading-indicator" v-if="loading" style="text-align: center">
                    <Loader />
                </div>

                <div class="dashboard__main">
                    <div class="row">
                        <div class="col-12">
                            <a href="#" onclick="history.back(); return false;" aria-label="Go back">
                                <svg class="boost-back-ico" aria-hidden="true">
                                    <use href="#boost-sprite-back" />
                                </svg>
                            </a>
                            <div class="boost_form">
                                <div class="top_balance top">
                                    <p>Your shared balance</p>
                                    <h4 class="text-center">
                                        <svg class="coin-icon" role="img" aria-label="OCN coin">
                                            <use href="#boost-sprite-ocn" />
                                        </svg> 2500
                                    </h4>
                                </div>
                                <div class="top_balance">
                                    <p>Your USDT balance</p>
                                    <h4 class="text-center">
                                        <svg class="coin-icon" role="img" aria-label="USDT coin">
                                            <use href="#boost-sprite-usdt" />
                                        </svg>{{ usdtBalance }}
                                    </h4>
                                </div>
                                <form action="">
                                    <center>{{ errormsg }}</center>
                                    <h5>Select mechine</h5>
                                    <div class="select_mechine">
                                        <!-- :disabled="selectedMachine !== null && selectedMachine !== v.id" -->
                                        <div class="input_group d-flex" v-for="v in categoryData" :key="v.id">
                                            <input type="radio" :id="'machine_' + v.id" name="machine"
                                                @click="handleClick(v)" v-model="selectedMachine" :value="v.id">
                                            <label :for="'machine_' + v.id">
                                                <span class="m-badge">
                                                    <svg aria-hidden="true">
                                                        <use href="#boost-sprite-rig" />
                                                    </svg>
                                                </span>
                                                <p>{{ v.name }}</p>
                                            </label>
                                        </div>

                                    </div>
                                </form>
                            </div>
                            <div class="boost_options" v-if="catStatus == 1">
                                <h5>Boosted</h5>
                                <button class="btn_boost_option" @click="insertBoostMining" data-bs-toggle="offcanvas"
                                    data-bs-target="#mininge_confirm" aria-controls="mininge_confirm">
                                    <div class="m_btn_left">
                                        <span class="m-ico">
                                            <svg aria-hidden="true">
                                                <use href="#boost-sprite-rig" />
                                            </svg>
                                        </span>
                                        <div>
                                            <h6>Mining</h6>
                                            <p>
                                                <svg class="tiny-coin" role="img" aria-label="USDT">
                                                    <use href="#boost-sprite-usdt" />
                                                </svg>
                                            </p>

                                            <p v-if="boostMining.name !== null && boostMining.name !== undefined">
                                                {{ boostMining.level_cost }} || {{ boostMining.name }}
                                            </p>
                                            <p v-else>
                                                MAX
                                            </p>
                                        </div>
                                    </div>
                                    <svg class="chev" aria-hidden="true">
                                        <use href="#boost-sprite-chevron" />
                                    </svg>
                                </button>
                                <button class="btn_boost_option" data-bs-toggle="offcanvas"
                                    data-bs-target="#bot_confirm" aria-controls="bot_confirm" @click="insertBot">
                                    <div class="m_btn_left">
                                        <span class="m-ico">
                                            <svg aria-hidden="true">
                                                <use href="#boost-sprite-bot" />
                                            </svg>
                                        </span>
                                        <div>
                                            <h6>Bot</h6>
                                            <p>
                                                <svg class="tiny-coin" role="img" aria-label="USDT">
                                                    <use href="#boost-sprite-usdt" />
                                                </svg>
                                            </p>
                                            <p v-if="botData.name !== null && botData.name !== undefined">
                                                {{ botData.level_cost }} || {{ botData.name }}
                                            </p>
                                            <p v-else>
                                                MAX
                                            </p>
                                        </div>
                                    </div>
                                    <svg class="chev" aria-hidden="true">
                                        <use href="#boost-sprite-chevron" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Modal  -->
    <!-- mining offcanvas  -->
    <div class="offcanvas offcanvas-bottom boost-sheet" tabindex="-1" id="mininge_confirm"
        aria-labelledby="mininge_confirmLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mininge_confirmLabel"></h5>
            <button type="button" class="btn_close text-reset" data-bs-dismiss="offcanvas" aria-label="Close">
                <svg class="close-ico" aria-hidden="true">
                    <use href="#boost-sprite-close" />
                </svg>
            </button>
        </div>
        <div class="offcanvas-body small">
            <div class="confirmation_box">
                <div class="row">
                    <div class="col-md-8 m-auto">
                        <div class="confirm_details">
                            <span class="sheet-ico">
                                <svg aria-hidden="true">
                                    <use href="#boost-sprite-rig" />
                                </svg>
                            </span>
                            <h4>Mining</h4>
                            <p>Increase aniybt if Tap you can earn per one tap.</p>
                            <p>+1 per tap for each level</p>
                            <h6>
                                <svg class="coin-icon coin-icon--sm" role="img" aria-label="USDT">
                                    <use href="#boost-sprite-usdt" />
                                </svg>
                                <p v-if="boostMining.level_cost !== null && boostMining.level_cost !== undefined">
                                    {{ boostMining.level_cost }}
                                </p>
                            </h6>
                            <button class="btn-action style-1" data-bs-dismiss="offcanvas" aria-label="Close"
                                @click="backtoPages">Got
                                it</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bot offcanvas  -->
    <div class="offcanvas offcanvas-bottom boost-sheet" tabindex="-1" id="bot_confirm"
        aria-labelledby="bot_confirmLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mininge_confirmLabel"></h5>
            <button type="button" class="btn_close text-reset" data-bs-dismiss="offcanvas" aria-label="Close">
                <svg class="close-ico" aria-hidden="true">
                    <use href="#boost-sprite-close" />
                </svg>
            </button>
        </div>
        <div class="offcanvas-body small">
            <div class="confirmation_box">
                <div class="row">
                    <div class="col-md-8 m-auto">
                        <div class="confirm_details">
                            <span class="sheet-ico">
                                <svg aria-hidden="true">
                                    <use href="#boost-sprite-bot" />
                                </svg>
                            </span>
                            <h4>Bot</h4>
                            <p>Increase aniybt if Tap you can earn per one tap.</p>
                            <p>+1 per tap for each level</p>
                            <h6>
                                <svg class="coin-icon coin-icon--sm" role="img" aria-label="USDT">
                                    <use href="#boost-sprite-usdt" />
                                </svg>
                                <p v-if="botData.name !== null && botData.name !== undefined">
                                    {{ botData.level_cost }}
                                </p>
                            </h6>
                            <button class="btn-action style-1" data-bs-dismiss="offcanvas" aria-label="Close"
                                @click="backtoPages">Got it</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- buy token offcanvas  -->

    <!-- END Modal  -->
</template>

<script setup>

import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from "sweetalert2";
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

const router = useRouter();
definePageMeta({
    middleware: 'is-logged-out',
})
const loading = ref(false);

const errormsg = ref();
const categoryData = ref([]);
const selectedMachine = ref();
const slugvalue = ref('');
const usdtBalance = ref('');

const catStatus = ref('');
const boostMining = ref('');
const botData = ref('');

const errors = ref({});



const insertBot = async () => {

    const urlString = window.location.href;
    const slug = urlString.substring(urlString.lastIndexOf('/') + 1);
    axios.get("/mining/insertBotCatWise", {
        params: {
            slug: slug,
            mining_category_id: botData.value.mining_categogy_id,
            name: botData.value.name,
            level_cost: botData.value.level_cost,
            boost_setting_id: botData.value.id,
            hours: botData.value.hours,
        }

    }).then((res) => {
        getusdtBalance();
        getParmaSlug();
        console.log("==" + res.data.countRows);
        if(res.data.countRows == 3){
           // alert("already over");

        }else{
            success_msg('Successfully buy Boot ');
        }

    }).catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;
                console.log("errors " + error.response.data.invalid_amount);
                errorAmountmsg(error.response.data.invalid_amount);

            } else {
                // Handle other types of errors here
                console.error("An error occurred:", error);
            }
        });

}

const insertBoostMining = async () => {
    const urlString = window.location.href;
    const slug = urlString.substring(urlString.lastIndexOf('/') + 1);
    axios.get("/mining/insertBoostMiningCatWise", {
        params: {
            slug: slug,
            mining_category_id: boostMining.value.mining_categogy_id,
            name: boostMining.value.name,
            level_cost: boostMining.value.level_cost,
            boost_mining_id: boostMining.value.id,
            mining_per_seconds: boostMining.value.mining_per_seconds,
        }

    }).then((res) => {
        getusdtBalance();
        getParmaSlug();
        console.log("==" + res.data.countRows);
        if(res.data.countRows == 10){
            //alert("already over");
        }else{
            success_msg('Successfully buy Boosted');
        }

    }).catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;
                errorAmountmsg(error.response.data.invalid_amount);
            } else {
                // Handle other types of errors here
                console.error("An error occurred:", error);
            }
        });

}

const backtoPages = () => {
    console.log("Back to pages");
    // router.push('/dashboard/mining');
}

const fetchData = async () => {

    try {
        loading.value = true;
        const response = await axios.get("/category/getMiningMainCategorys");
        categoryData.value = response.data.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;

    }
};

const getusdtBalance = async () => {
    try {
        const response = await axios.get("/mining/getusdtBalance");
        usdtBalance.value = response.data.usdt_balance;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};
const getParmaSlug = async () => {

    const urlString = window.location.href;
    const slug = urlString.substring(urlString.lastIndexOf('/') + 1);
    console.log("Slug:" + slug);
    const response = await axios.get('/category/getBoostSlugrow', {
        params: {
            slug: slug,
        }
    });
    //BOOST 
    botData.value = response.data.data.bot;
    boostMining.value = response.data.data.boostMinSetting;
    console.log(response.data.data.mstatus);
    const mstatus = response.data.data.mstatus;
    catStatus.value = mstatus;
    console.log('Response:', response);

    if (mstatus == 0) {
        error_msg("Please by this packages.")
        errormsg.value = "Please buy this packages";
    }

    if (mstatus == 1) {
        errormsg.value = "";
    }

}

const matchedMachineId = computed(() => {
    const urlString = window.location.href;
    const slug = urlString.substring(urlString.lastIndexOf('/') + 1);
    const matchedCategory = categoryData.value.find(category => category.slug === slug);
    return matchedCategory ? matchedCategory.id : null;
});

watch(matchedMachineId, (newId) => {
    selectedMachine.value = newId;
}, { immediate: true });

const handleClick = async (category) => {
    //const slug = router.params.slug
    const response = await axios.get('/category/getBoostSlugrow', {
        params: {
            slug: category.slug,
        }
    });
    console.log(response.data.data.mstatus);
    const mstatus = response.data.data.mstatus;
    catStatus.value = mstatus;
    console.log('Response:', response);

    if (mstatus == 0) {
        error_msg();
        errormsg.value = "Please buy this packages";
    }

    if (mstatus == 1) {
        errormsg.value = "";
    }
};

const errorMessage = `
  It looks like you don’t have a machine package yet. To unlock the upgrade option, please purchase a package first.<br>
  Once you have a machine, you can start earning coins and increase your earnings by upgrading!<br>`;

// Remove HTML tags
const cleanMessage = errorMessage.replace(/<[^>]+>/g, '');

// Replace <br> with new line character
const formattedMessage = cleanMessage.replace(/<br>/g, '\n');

const error_msg = () => {
    Swal.fire({
        icon: "error",
        title: "Upgrade Unavailable!",
        text: formattedMessage,
        //footer: '<a href="#">Why do I have this issue?</a>'
    });
}


const errorAmountmsg = (successmsg) => {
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
        icon: "error",
        title: successmsg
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
onMounted(() => {
    getParmaSlug();
    fetchData();
    getusdtBalance();
});
</script>

<style scoped>
/* ============================================================================
   Boost page — new theme
   Deep indigo panels, violet + pink accents, mint and gold balance cards.
   All rules start with .boost-page so other pages do not change.
   ========================================================================== */
.boost-page {
    --b-ink: #121a2e;
    --b-primary: #6d3bff;
    --b-primary-2: #a86bff;
    --b-accent: #ff4d9d;
    --b-mint: #12c2a0;
    --b-gold: #f2b23f;
    --b-line: #e6e4f2;
    --b-muted: #6b7385;
    --b-surface: #ffffff;
    --b-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(109, 59, 255, 0.14), transparent 62%),
        linear-gradient(180deg, #f7f6fd 0%, #eeecfa 100%) !important;
    color: var(--b-ink);
}

/* ---------- Full width and full height ---------- */
.boost-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.boost-page .dashboard__main {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-width: 0;
    margin-top: 16px;
    margin-bottom: 0;
    max-width: none;
}

.boost-page .dashboard__main>.row {
    flex: 1 1 auto;
    margin: 0;
}

.boost-page .dashboard__main>.row>[class*="col-"] {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: 100%;
    flex: 0 0 100%;
    padding: 0;
}

/* ---------- Back button ---------- */
.boost-page a[onclick] {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    margin-bottom: 14px;
    border: 1px solid var(--b-line);
    border-radius: 12px;
    background: var(--b-surface);
    color: var(--b-ink);
    text-decoration: none;
    box-shadow: 0 10px 22px -20px rgba(18, 26, 46, 0.9);
    transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
}

.boost-page a[onclick]:hover {
    background: var(--b-primary);
    border-color: transparent;
    color: #ffffff;
    transform: translateX(-3px);
}

/* ---------- Main panel ---------- */
.boost-page .boost_form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
    padding: 18px;
    border: 1px solid var(--b-line);
    border-radius: var(--b-radius);
    background: var(--b-surface);
    box-shadow: 0 24px 50px -42px rgba(18, 26, 46, 0.7);
}

.boost-page .boost_form>form {
    grid-column: 1 / -1;
    margin: 0;
}

/* Balance cards */
.boost-page .boost_form .top_balance {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 18px 14px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 14px;
    color: #ffffff;
    text-align: center;
    background:
        radial-gradient(120% 140% at 100% 0%, rgba(255, 77, 157, 0.38), transparent 62%),
        linear-gradient(150deg, #2a1e5c 0%, #121a2e 76%);
}

.boost-page .boost_form .top_balance+.top_balance {
    background:
        radial-gradient(120% 140% at 100% 0%, rgba(18, 194, 160, 0.34), transparent 62%),
        linear-gradient(150deg, #123a5c 0%, #121a2e 76%);
}

.boost-page .boost_form .top_balance p {
    margin: 0;
    color: rgba(255, 255, 255, 0.72);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.boost-page .boost_form .top_balance h4 {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    line-height: 1.15;
    word-break: break-all;
}

.boost-page .boost_form .top_balance.top h4 {
    color: #ffe0a3;
    font-size: 28px;
}

/* Form text */
.boost-page .boost_form form>center {
    display: block;
    margin-bottom: 8px;
    color: #e0435f;
    font-size: 12.5px;
    font-weight: 600;
}

.boost-page .boost_form h5,
.boost-page .boost_options>h5 {
    margin: 14px 0 10px;
    color: var(--b-ink);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

/* ---------- Machine cards ---------- */
.boost-page .select_mechine {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.boost-page .select_mechine .input_group {
    display: flex;
    margin: 0;
}

.boost-page .select_mechine label {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    margin: 0;
    padding: 12px;
    border: 1.5px solid var(--b-line);
    border-radius: 14px;
    background: #f7f6fd;
    cursor: pointer;
    transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease;
}

.boost-page .select_mechine label:hover {
    border-color: #c9b8ff;
    background: #f2eeff;
    transform: translateY(-2px);
}

.boost-page .select_mechine label img {
    width: 34px;
    height: 34px;
    margin: 0;
    padding: 4px;
    border-radius: 10px;
    background: #ffffff;
    object-fit: contain;
    filter: none;
    box-shadow: 0 6px 14px -10px rgba(18, 26, 46, 0.8);
}

.boost-page .select_mechine label p {
    margin: 0;
    color: var(--b-ink);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.25;
}

.boost-page .select_mechine input[type="radio"]:checked+label {
    border-color: transparent;
    background:
        linear-gradient(#f5f0ff, #f5f0ff) padding-box,
        linear-gradient(135deg, var(--b-primary), var(--b-accent)) border-box;
    box-shadow: 0 12px 26px -18px rgba(109, 59, 255, 0.9);
}

.boost-page .select_mechine input[type="radio"]:checked+label::after {
    content: "\2713";
    position: absolute;
    top: 6px;
    right: 8px;
    display: grid;
    place-items: center;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--b-primary);
    color: #ffffff;
    font-size: 11px;
    line-height: 1;
}

/* ---------- Boost options ---------- */
.boost-page .boost_options {
    margin: 18px 0 0;
}

.boost-page .boost_options>h5 {
    margin-top: 0;
}

.boost-page .btn_boost_option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
    margin-bottom: 10px;
    padding: 12px 14px;
    border: 1px solid var(--b-line);
    border-radius: 14px;
    background: var(--b-surface);
    color: var(--b-ink);
    text-align: left;
    box-shadow: 0 14px 30px -28px rgba(18, 26, 46, 0.9);
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
}

.boost-page .btn_boost_option:hover {
    border-color: #cfc0ff;
    transform: translateY(-2px);
    box-shadow: 0 20px 36px -24px rgba(109, 59, 255, 0.6);
}

.boost-page .m_btn_left {
    display: flex;
    align-items: center;
    gap: 12px;
    width: auto;
    text-align: left;
}

.boost-page .m_btn_left>img {
    width: 38px;
    height: 38px;
    margin: 0;
    padding: 5px;
    border-radius: 12px;
    background: #f4f1ff;
    object-fit: contain;
}

.boost-page .m_btn_left h6 {
    margin: 0 0 2px;
    color: var(--b-ink);
    font-size: 14px;
    font-weight: 700;
}

.boost-page .m_btn_left p {
    display: flex;
    align-items: center;
    gap: 4px;
    margin: 0;
    color: var(--b-muted);
    font-size: 12.5px;
    font-weight: 600;
}

.boost-page .m_btn_left p img {
    width: 14px;
    height: 14px;
    margin: 0;
}

.boost-page .btn_boost_option>i {
    color: var(--b-primary);
    font-size: 13px;
    transition: transform 0.18s ease;
}

.boost-page .btn_boost_option:hover>i {
    transform: translateX(3px);
}

/* ---------- Bottom sheets ---------- */
.offcanvas-bottom.boost-sheet {
    border-radius: 22px 22px 0 0;
    background: #ffffff;
    box-shadow: 0 -20px 50px -30px rgba(18, 26, 46, 0.55);
}

.boost-sheet .btn_close {
    color: var(--b-muted);
}

.boost-sheet .confirm_details {
    padding: 4px 0 12px;
    text-align: center;
}

.boost-sheet .confirm_details .message_icon {
    display: block;
    width: 64px;
    height: 64px;
    margin: 0 auto 10px;
    object-fit: contain;
}

.boost-sheet .confirm_details h4 {
    margin: 0 0 6px;
    color: var(--b-ink);
    font-size: 18px;
    font-weight: 700;
}

.boost-sheet .confirm_details p {
    margin: 0 0 4px;
    color: var(--b-muted);
    font-size: 13px;
    line-height: 1.5;
}

.boost-sheet .confirm_details h6 {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin: 12px 0;
    color: var(--b-ink);
    font-size: 20px;
    font-weight: 700;
}

.boost-sheet .confirm_details h6 img {
    width: 22px;
    height: 22px;
    margin: 0;
}

.boost-sheet .confirm_details h6 p {
    margin: 0;
    color: var(--b-ink);
    font-size: 20px;
}

.boost-sheet .btn-action.style-1 {
    width: 100%;
    min-height: 44px;
    border: none !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, #8b5cff 0%, var(--b-primary) 100%) !important;
    background-image: linear-gradient(135deg, #8b5cff 0%, var(--b-primary) 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 14px 26px -18px rgba(109, 59, 255, 1) !important;
}

/* ---------- Responsive ---------- */
@media (max-width: 1199.98px) {
    .boost-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991.98px) {
    .boost-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }
}

@media (max-width: 767.98px) {
    .boost-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .boost-page .boost_form {
        grid-template-columns: 1fr;
        gap: 10px;
        padding: 14px;
    }

    .boost-page .boost_form .top_balance h4 {
        font-size: 22px;
    }

    .boost-page .select_mechine {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 575.98px) {
    .boost-page .dashboard__content {
        padding: 72px 10px 14px;
    }

    .boost-page .boost_form .top_balance.top h4 {
        font-size: 24px;
    }

    .boost-page .select_mechine label p {
        font-size: 12.5px;
    }
}

/* ---------- SVG icons ---------- */
.boost-sprite {
    position: absolute;
    width: 0;
    height: 0;
    overflow: hidden;
}

.boost-page .coin-icon {
    display: inline-block;
    flex: 0 0 auto;
    width: 26px;
    height: 26px;
    vertical-align: middle;
}

.boost-page .coin-icon--sm {
    width: 20px;
    height: 20px;
}

.boost-page .boost-back-ico {
    display: block;
    width: 18px;
    height: 18px;
}

.boost-page .m-badge {
    display: grid;
    place-items: center;
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: #ffffff;
    color: var(--b-primary);
    box-shadow: 0 6px 14px -10px rgba(18, 26, 46, 0.8);
}

.boost-page .m-badge svg {
    display: block;
    width: 20px;
    height: 20px;
}

.boost-page .m-ico {
    display: grid;
    place-items: center;
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: #f4f1ff;
    color: var(--b-primary);
}

.boost-page .m-ico svg {
    display: block;
    width: 20px;
    height: 20px;
}

.boost-page .tiny-coin {
    display: block;
    width: 14px;
    height: 14px;
}

.boost-page .chev {
    flex: 0 0 auto;
    width: 16px;
    height: 16px;
    color: var(--b-primary);
    transition: transform 0.18s ease;
}

.boost-page .btn_boost_option:hover .chev {
    transform: translateX(3px);
}

.boost-sheet .close-ico {
    display: block;
    width: 18px;
    height: 18px;
    color: #6b7385;
}

.boost-sheet .sheet-ico {
    display: grid;
    place-items: center;
    width: 64px;
    height: 64px;
    margin: 0 auto 10px;
    border-radius: 20px;
    background: linear-gradient(135deg, #f1ecff 0%, #e9e2ff 100%);
    color: #6d3bff;
}

.boost-sheet .sheet-ico svg {
    display: block;
    width: 32px;
    height: 32px;
}

.boost-sheet .confirm_details h6 .coin-icon--sm {
    display: inline-block;
    width: 20px;
    height: 20px;
}
</style>
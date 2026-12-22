<template>
  <div class="dashboard show trading-page">
    <title>Trading</title>
    <DashboardSidebar />
    <div class="dashboard_main_content">
      <div class="dashboard__content">
        <DashboardHeader />
        <div class="dashboard__main">

          <!-- ============================ hero  -->
          <div class="trade_hero">
            <div class="trade_hero__bg" aria-hidden="true">
              <span class="trade_hero__orb trade_hero__orb--1"></span>
              <span class="trade_hero__orb trade_hero__orb--2"></span>
              <span class="trade_hero__orb trade_hero__orb--3"></span>
              <svg class="trade_hero__grid" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                  <pattern id="tradeGrid" width="60" height="60" patternUnits="userSpaceOnUse">
                    <path d="M60 0H0V60" fill="none" stroke="rgba(255,255,255,0.10)" stroke-width="1" />
                  </pattern>
                </defs>
                <rect width="1200" height="300" fill="url(#tradeGrid)" />
              </svg>
            </div>

            <div class="trade_hero__content">
              <span class="trade_hero__eyebrow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                  <polyline points="17 6 23 6 23 12" />
                </svg>
                Trading AI
              </span>
              <h1>Smart <span class="trade_hero__accent">Trading</span></h1>
              <p>Automate your crypto trades with our AI-powered trading strategies.</p>

              <div class="trade_hero__stats">
                <div class="hero_stat">
                  <span class="hero_stat__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" aria-hidden="true">
                      <path d="M18 20V10M12 20V4M6 20v-6" />
                    </svg>
                  </span>
                  <div class="hero_stat__body">
                    <strong>{{ historyData.length }}</strong>
                    <small>Total Trades</small>
                  </div>
                </div>

                <div class="hero_stat">
                  <span class="hero_stat__icon hero_stat__icon--running">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" aria-hidden="true">
                      <circle cx="12" cy="12" r="9" />
                      <polyline points="12 7 12 12 15.5 14" />
                    </svg>
                  </span>
                  <div class="hero_stat__body">
                    <strong>{{ runningCount }}</strong>
                    <small>Running</small>
                  </div>
                </div>

                <div class="hero_stat">
                  <span class="hero_stat__icon hero_stat__icon--done">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" aria-hidden="true">
                      <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                      <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                  </span>
                  <div class="hero_stat__body">
                    <strong>{{ completedCount }}</strong>
                    <small>Completed</small>
                  </div>
                </div>

                <div class="hero_stat">
                  <span class="hero_stat__icon hero_stat__icon--volume">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" aria-hidden="true">
                      <line x1="12" y1="1" x2="12" y2="23" />
                      <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                  </span>
                  <div class="hero_stat__body">
                    <strong>{{ totalVolume }}</strong>
                    <small>Volume</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- ============================ market categories  -->
          <div class="section_head" v-if="responseData.length">
            <div class="section_head__title">
              <span class="affi_icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="3" width="7" height="7" rx="1.5" />
                  <rect x="14" y="3" width="7" height="7" rx="1.5" />
                  <rect x="3" y="14" width="7" height="7" rx="1.5" />
                  <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>
              </span>
              <div>
                <h2>Markets</h2>
                <p>Choose a market to start trading.</p>
              </div>
            </div>
            <!-- <span class="affi_count">{{ responseData.length }}</span> -->
          </div>

          <div class="tading_container" v-if="responseData.length">
            <nuxt-link v-for="(val, index) in responseData" :key="val.id" :to="`/dashboard/trade/${val.slug}`"
              class="trading_box" :class="`trading_box--accent-${(index % 4) + 1}`">
              <div class="trading_box__media">
                <img :src="val.thumnail_img" :alt="val.name" class="img-fluid">
                <span class="trading_box__glow" aria-hidden="true"></span>
                <span class="trading_box__tag">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <line x1="7" y1="17" x2="17" y2="7" />
                    <polyline points="7 7 17 7 17 17" />
                  </svg>
                  Trade Now
                </span>
              </div>
              <div class="trading_box__foot">
                <h4>{{ val.name }}</h4>
                <span class="trading_pair">Trade Now</span>
              </div>
            </nuxt-link>
          </div>

          <div class="loading-indicator" v-if="loading">
            <div class="loader-container">
              <div class="loader"></div>
              <p class="loader-text">Loading trade history... {{ refreshCountdown }}s</p>
            </div>
          </div>

          <!-- ============================ trade history  -->
          <div class="trade_history">
            <div class="affi_card__head">
              <div class="affi_card__title">
                <span class="affi_icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <polyline points="23 4 23 10 17 10" />
                    <polyline points="1 20 1 14 7 14" />
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                  </svg>
                </span>
                <div>
                  <h1>Trade History</h1>
                  <p>View all your completed and running trades.</p>
                </div>
              </div>
              <div class="affi_card__meta">
                <span class="chip chip--done">{{ `${completedCount} Completed` }}</span>
                <span class="chip chip--running">{{ `${runningCount} Running` }}</span>
                <span class="refresh_countdown">Refresh in {{ refreshCountdown }}s</span>
                <button type="button" class="btn_refresh" @click="refreshNow()" :disabled="loading"
                  title="Refresh" aria-label="Refresh">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <polyline points="23 4 23 10 17 10" />
                    <polyline points="1 20 1 14 7 14" />
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                  </svg>
                </button>
                <span class="affi_count">{{ historyData.length }}</span>
              </div>
            </div>

            <div class="table-responsive table_sec" v-if="historyData.length">
              <table class="table table-hover table-striped">
                <thead>
                  <tr>
                    <th scope="col">Trade ID</th>
                    <th scope="col">Trade Type</th>
                    <th scope="col">Pair</th>
                    <th scope="col">Started</th>
                    <th scope="col">Ending</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Profit</th>
                    <th scope="col">Est. Profit</th>
                    <th scope="col" class="text-center">Status</th>
                    <th scope="col"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in historyData" :key="item.id">
                    <td><span class="trade_id">{{ item.tradeID }}</span></td>
                    <td>{{ item.category_name }}</td>
                    <td><span class="trade_pair">{{ item.subcategory_name }}/USDT</span></td>
                    <td>{{ item.start_datetime }}</td>
                    <td>{{ item.end_datetime }}</td>
                    <td><span class="trade_amount">{{ item.tradeAmount }}</span> USDT</td>
                    <td><span class="trade_profit">{{ item.durationPercentage }}%</span></td>
                    <td><span class="trade_est">{{ item.estProfit }}</span> USDT</td>
                    <td class="text-center">
                      <span v-if="(item.status == 1)" class="ds-status ds-status-approved">Completed</span>
                      <span v-else class="ds-status trade_status--running">Running</span>
                    </td>
                    <td class="trade_actions">
                      <button type="button" class="btn_receipt" data-bs-toggle="offcanvas" data-bs-target="#trade_details"
                        @click="tradeDetails(item)" aria-controls="trade_details" :title="'View Details'"
                        :aria-label="'View Details'">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                          <polyline points="14 2 14 8 20 8" />
                          <line x1="8" y1="13" x2="16" y2="13" />
                          <line x1="8" y1="17" x2="13" y2="17" />
                        </svg>
                      </button>
                    </td>
                  </tr>

                </tbody>
              </table>
            </div>

            <div v-else-if="!loading" class="affi_empty">
              <span class="affi_empty__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <polyline points="23 4 23 10 17 10" />
                  <polyline points="1 20 1 14 7 14" />
                  <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                </svg>
              </span>
              <p>No trades yet</p>
              <span>Your trade history will appear here once you start trading.</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- history offcanvas  -->
    <div class="offcanvas offcanvas-bottom trade_history_table" tabindex="-1" id="trade_details"
      aria-labelledby="trade_detailsLabel">
      <div class="offcanvas-header">
        <div class="offcanvas-head">
          <span class="affi_icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path d="M18 20V10M12 20V4M6 20v-6" />
            </svg>
          </span>
          <div>
            <h5 class="offcanvas-title" id="trade_detailsLabel">Trade Details</h5>
            <p class="offcanvas-sub" v-if="infoData.subcategory_name">{{ infoData.subcategory_name }}/USDT</p>
          </div>
        </div>
        <button type="button" class="btn_close text-reset" data-bs-dismiss="offcanvas" aria-label="Close">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>
      <div class="offcanvas-body">
        <dl class="trade_specs">
          <div class="trade_specs__row">
            <dt>Trade Type</dt>
            <dd>{{ infoData.category_name }}</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Pair</dt>
            <dd>{{ infoData.subcategory_name }}/USDT</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Started</dt>
            <dd>{{ infoData.start_datetime }}</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Ending</dt>
            <dd>{{ infoData.end_datetime }}</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Amount</dt>
            <dd>{{ infoData.tradeAmount }} USDT</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Profit %</dt>
            <dd class="trade_specs__profit">{{ infoData.durationPercentage }}%</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Est. Profit</dt>
            <dd>{{ infoData.estProfit }} USDT</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Trading Fee</dt>
            <dd>{{ infoData.trading_fee }} USDT</dd>
          </div>
          <div class="trade_specs__row">
            <dt>Status</dt>
            <dd>
              <span v-if="(infoData.status == 1)" class="ds-status ds-status-approved">Completed</span>
              <span v-else class="ds-status trade_status--running">Running</span>
            </dd>
          </div>
        </dl>

        <!-- ============ 10-level referral commission breakdown ============ -->
        <div class="commission_block" v-if="commissionLoading">
          <p class="commission_loading">Loading commission breakdown...</p>
        </div>

        <div class="commission_block" v-else-if="commissionLevels.length">
          <div class="commission_head">
            <h6>Referral Commission Breakdown</h6>
            <div class="commission_chips">
              <span class="commission_chip" :class="'commission_chip--' + commissionSummary.calculation_status">
                Calc: {{ commissionSummary.calculation_status }}
              </span>
              <span class="commission_chip" :class="'commission_chip--' + commissionSummary.distribution_status">
                Payout: {{ commissionSummary.distribution_status }}
              </span>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table commission_table">
              <thead>
                <tr>
                  <th>Level</th>
                  <th>Inviter</th>
                  <th>Commission %</th>
                  <th class="text-end">Profit Commission</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="level in commissionLevels" :key="level.level">
                  <td><span class="level_badge">L{{ level.level }}</span></td>
                  <td>
                    <template v-if="level.inviter_id">
                      <span class="inviter_name">{{ level.inviter_name || 'User' }}</span>
                      <small class="inviter_meta">{{ level.inviter_email || ('#' + level.inviter_id) }}</small>
                    </template>
                    <span v-else class="inviter_none">—</span>
                  </td>
                  <td>{{ Number(level.commission_percent).toFixed(2) }}%</td>
                  <td class="text-end commission_amount">{{ Number(level.profit_commission).toFixed(6) }} USDT</td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="3">Total Profit Commission</th>
                  <th class="text-end commission_total">{{ Number(commissionSummary.total).toFixed(6) }} USDT</th>
                </tr>
              </tfoot>
            </table>
          </div>
          <p class="commission_note" v-if="commissionSummary.distribution_status === 'pending'">
            Commission is calculated on trade creation and will be credited to inviters after this trade completes.
          </p>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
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

const responseData = ref([]);
const historyData = ref([]);

/* ---------------- hero stats ---------------- */
const runningCount = computed(() => historyData.value.filter(i => i.status != 1).length);
const completedCount = computed(() => historyData.value.filter(i => i.status == 1).length);
const totalVolume = computed(() => {
  const total = historyData.value.reduce((sum, i) => sum + (parseFloat(i.tradeAmount) || 0), 0);
  return total.toLocaleString(undefined, { maximumFractionDigits: 2 });
});

const infoData = reactive({
  id: '',
  tradeID: '',
  category_name: '',
  subcategory_name: '',
  start_datetime: '',
  end_datetime: '',
  tradeAmount: '',
  durationPercentage: '',
  estProfit: '',
  trading_fee: '',
  status: '',
});

/* ---------------- 10-level commission breakdown ---------------- */
const commissionLevels = ref([]);
const commissionLoading = ref(false);
const commissionSummary = reactive({
  total: 0,
  calculation_status: 'pending',
  distribution_status: 'pending',
});

const loadCommission = async (history) => {
  commissionLevels.value = [];
  commissionSummary.total = Number(history.total_profit_commission) || 0;
  commissionSummary.calculation_status = history.commission_calculation_status || 'pending';
  commissionSummary.distribution_status = history.commission_distribution_status || 'pending';

  if (!history.id) return;
  commissionLoading.value = true;
  try {
    const response = await axios.get('/trading/commissionBreakdown', {
      params: { tradeId: history.id },
    });
    const data = response.data.data;
    commissionLevels.value = data.levels || [];
    commissionSummary.total = Number(data.trade.total_profit_commission) || 0;
    commissionSummary.calculation_status = data.trade.commission_calculation_status || 'pending';
    commissionSummary.distribution_status = data.trade.commission_distribution_status || 'pending';
  } catch (error) {
    // Fall back to the fields already returned by the trade history list.
    console.error('Error fetching commission breakdown:', error);
  } finally {
    commissionLoading.value = false;
  }
};

const tradeDetails = (history) => {

  infoData.id = history.id;
  infoData.tradeID = history.tradeID;
  infoData.category_name = history.category_name;
  infoData.subcategory_name = history.subcategory_name;
  infoData.start_datetime = history.start_datetime;
  infoData.end_datetime = history.end_datetime;
  infoData.tradeAmount = history.tradeAmount;
  infoData.durationPercentage = history.durationPercentage;
  infoData.estProfit = history.estProfit;
  infoData.trading_fee = history.trading_fee;
  infoData.status = history.status;

  loadCommission(history);
}

const fetchData = async () => {
  try {
    const response = await axios.get("/trading/alltracatLists");
    responseData.value = response.data.data;

  } catch (error) {
    console.error("Error fetching data:", error);
  }
};

const tradeHistory = async (showLoader = true) => {
  try {
    if (showLoader) loading.value = true;

    const response = await axios.get("/trading/allTradingHistoryData");
    historyData.value = response.data.data;

  } catch (error) {
    console.error("Error fetching data:", error);
  } finally {
    if (showLoader) loading.value = false;
  }
};

// Refresh market list and trade history every 10 seconds and show a countdown.
const REFRESH_SECONDS = 10;
const refreshCountdown = ref(REFRESH_SECONDS);
let refreshTimer = null;

onMounted(async () => {
  fetchData();
  tradeHistory(true);

  refreshTimer = setInterval(() => {
    if (document.visibilityState === 'hidden') return;

    refreshCountdown.value -= 1;
    if (refreshCountdown.value <= 0) {
      refreshCountdown.value = REFRESH_SECONDS;
      fetchData();
      tradeHistory(false);
    }
  }, 1000);
});

// Manual refresh button: call the APIs now and restart the countdown.
const refreshNow = async () => {
  refreshCountdown.value = REFRESH_SECONDS;
  await Promise.all([fetchData(), tradeHistory(true)]);
};

onUnmounted(() => {
  if (refreshTimer) clearInterval(refreshTimer);
});
</script>
<style scoped>
/* ==========================================================================
   Trading page — OceanTradeAI theme
   Brand magenta (#c004de) → indigo (#3f26d9) on the light enterprise surface
   Full-bleed layout: content spans the whole main area (no max-width)
   ========================================================================== */

/* --------------------------------------------------------- full-width shell */

/* Override the global dark .dashboard background so no black area shows. */
.dashboard.trading-page {
  min-height: 100vh;
  background: #f6f7fb !important;
}

.dashboard.trading-page .dashboard__content {
  padding: 66px 10px 40px;
  max-width: 100%;
}

.dashboard.trading-page .dashboard__main {
  width: 100%;
  max-width: none;
  margin-top: 0;
  margin-bottom: 0;
}

@media (max-width: 1200px) {
  .dashboard.trading-page .dashboard__content {
    padding: 64px 8px 12px;
  }
}

@media (max-width: 575.98px) {
  .dashboard.trading-page .dashboard__content {
    padding: 62px 6px 10px;
  }
}

/* --------------------------------------------------------- hero */

.trade_hero {
  position: relative;
  overflow: hidden;
  margin: 0 0 14px;
  padding: 24px 26px 22px;
  background:
    radial-gradient(120% 140% at 8% -20%, rgba(255, 255, 255, 0.22), transparent 55%),
    linear-gradient(115deg, #c004de 0%, #7b1fd4 42%, #3f26d9 100%);
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 20px;
  box-shadow: 0 30px 60px -35px rgba(192, 4, 222, 0.85), 0 18px 50px -30px rgba(63, 38, 217, 0.7);
  color: #ffffff;
}

.trade_hero__bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.trade_hero__grid {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  opacity: 0.55;
  mask-image: linear-gradient(90deg, transparent 0%, #000 45%, #000 100%);
  -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 45%, #000 100%);
}

.trade_hero__orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(2px);
}

.trade_hero__orb--1 {
  width: 260px;
  height: 260px;
  top: -110px;
  right: 6%;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.35), transparent 65%);
}

.trade_hero__orb--2 {
  width: 200px;
  height: 200px;
  bottom: -120px;
  right: 26%;
  background: radial-gradient(circle, rgba(63, 38, 217, 0.75), transparent 65%);
}

.trade_hero__orb--3 {
  width: 160px;
  height: 160px;
  top: 30%;
  left: -60px;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.22), transparent 65%);
}

.trade_hero__content {
  position: relative;
  z-index: 1;
}

.trade_hero__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 5px 13px;
  background: rgba(255, 255, 255, 0.16);
  border: 1px solid rgba(255, 255, 255, 0.28);
  border-radius: 999px;
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: #ffffff;
}

.trade_hero__eyebrow svg {
  width: 13px;
  height: 13px;
}

.trade_hero h1 {
  margin: 14px 0 8px;
  color: #ffffff;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 700;
  letter-spacing: -0.01em;
}

.trade_hero__accent {
  background: linear-gradient(90deg, #ffe14d 0%, #ffd23f 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.trade_hero p {
  margin: 0;
  max-width: 640px;
  color: rgba(255, 255, 255, 0.85);
  font-size: 13.5px;
  line-height: 1.6;
}

.trade_hero__stats {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
  margin-top: 16px;
}

.hero_stat {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 12px 14px;
  background: rgba(255, 255, 255, 0.14);
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 14px;
  backdrop-filter: blur(6px);
  transition: transform var(--ds-transition), background var(--ds-transition);
}

.hero_stat:hover {
  transform: translateY(-3px);
  background: rgba(255, 255, 255, 0.2);
}

.hero_stat__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  flex: 0 0 auto;
  background: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 11px;
  color: #ffffff;
}

.hero_stat__icon svg {
  width: 17px;
  height: 17px;
}

.hero_stat__icon--running {
  background: rgba(255, 210, 63, 0.28);
  color: #ffe14d;
}

.hero_stat__icon--done {
  background: rgba(52, 211, 153, 0.28);
  color: #6ee7b7;
}

.hero_stat__icon--volume {
  background: rgba(255, 255, 255, 0.28);
}

.hero_stat__body {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.hero_stat__body strong {
  color: #ffffff;
  font-size: 18px;
  font-weight: 700;
  line-height: 1.15;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.hero_stat__body small {
  color: rgba(255, 255, 255, 0.75);
  font-size: 11px;
  font-weight: 500;
  letter-spacing: 0.03em;
}

/* --------------------------------------------------------- section head */

.section_head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin: 0 0 10px;
}

.section_head__title {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}

.section_head h2 {
  margin: 0;
  color: var(--ds-text);
  font-size: 16px;
  font-weight: 700;
}

.section_head p {
  margin: 2px 0 0;
  color: var(--ds-text-secondary);
  font-size: 12.5px;
}

.affi_icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  flex: 0 0 auto;
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  border-radius: 11px;
  color: #ffffff;
  box-shadow: 0 10px 20px -12px rgba(192, 4, 222, 0.95);
}

.affi_icon svg {
  width: 18px;
  height: 18px;
}

.affi_count {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 26px;
  height: 22px;
  padding: 0 9px;
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  border-radius: 999px;
  color: #ffffff;
  font-size: 11px;
  font-weight: 600;
}

/* --------------------------------------------------------- market cards */

.dashboard.trading-page .tading_container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 12px;
  margin: 0 0 14px;
}

/* Desktop: center the "Markets" heading + trading grid instead of full-bleed */
@media (min-width: 992px) {
  .dashboard.trading-page .section_head,
  .dashboard.trading-page .tading_container {
    max-width: 1160px;
    margin-left: auto;
    margin-right: auto;
  }
}

.trading_box {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin: 0;
  padding: 12px;
  text-decoration: none;
  background: var(--ds-surface) !important;
  background-image: none !important;
  border: 1px solid var(--ds-border) !important;
  border-radius: 16px !important;
  box-shadow: var(--ds-shadow-sm) !important;
  color: var(--ds-text);
  overflow: hidden;
  transition: transform var(--ds-transition), box-shadow var(--ds-transition), border-color var(--ds-transition);
}

.trading_box::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #c004de 0%, #3f26d9 100%);
  opacity: 0;
  transition: opacity var(--ds-transition);
}

.trading_box--accent-2::before {
  background: linear-gradient(90deg, #3f26d9 0%, #2563eb 100%);
}

.trading_box--accent-3::before {
  background: linear-gradient(90deg, #c004de 0%, #ff4d9e 100%);
}

.trading_box--accent-4::before {
  background: linear-gradient(90deg, #7b1fd4 0%, #c004de 100%);
}

.trading_box:hover {
  transform: translateY(-4px);
  border-color: rgba(192, 4, 222, 0.35) !important;
  box-shadow: 0 22px 34px -24px rgba(192, 4, 222, 0.9) !important;
}

.trading_box:hover::before {
  opacity: 1;
}

.trading_box__media {
  position: relative;
  overflow: hidden;
  background: var(--ds-surface-2);
  border: 1px solid var(--ds-border);
  border-radius: 11px;
}

.trading_box__media img {
  display: block;
  width: 100%;
  height: 132px;
  min-height: 0;
  object-fit: cover;
  border-radius: 0;
  transition: transform 0.4s ease;
}

.trading_box:hover .trading_box__media img {
  transform: scale(1.07);
}

.trading_box__glow {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 40%, rgba(10, 5, 14, 0.55) 100%);
  opacity: 0;
  transition: opacity var(--ds-transition);
}

.trading_box:hover .trading_box__glow {
  opacity: 1;
}

.trading_box__tag {
  position: absolute;
  left: 8px;
  bottom: 8px;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 999px;
  color: #ffffff;
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  opacity: 0;
  transform: translateY(6px);
  transition: opacity var(--ds-transition), transform var(--ds-transition);
}

.trading_box:hover .trading_box__tag {
  opacity: 1;
  transform: translateY(0);
}

.trading_box__tag svg {
  width: 11px;
  height: 11px;
}

.trading_box__foot {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 0 2px 2px;
}

.trading_box__foot h4 {
  margin: 0;
  color: var(--ds-text);
  font-size: 14.5px;
  font-weight: 600;
  text-align: left;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.trading_pair {
  flex: 0 0 auto;
  padding: 3px 9px;
  background: var(--ds-surface-3);
  border: 1px solid var(--ds-border);
  border-radius: 999px;
  color: var(--ds-text-secondary);
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.05em;
}

/* --------------------------------------------------------- history card */

.dashboard.trading-page .trade_history {
  padding: 0;
  overflow: hidden;
  background: var(--ds-surface) !important;
  background-image: none !important;
  border: 1px solid var(--ds-border) !important;
  border-radius: 16px !important;
  box-shadow: var(--ds-shadow-sm) !important;
}

.affi_card__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 14px 18px;
  background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
  border-bottom: 1px solid var(--ds-border);
}

.affi_card__title {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}

.affi_card__head h1 {
  margin: 0;
  color: var(--ds-text);
  font-size: 15px;
  font-weight: 600;
}

.affi_card__head p {
  margin: 2px 0 0;
  color: var(--ds-text-secondary);
  font-size: 12.5px;
}

.affi_card__meta {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
  justify-content: flex-end;
}

.chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
}

.chip::before {
  content: "";
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: currentColor;
}

.chip--done {
  background: var(--ds-success-bg, #e7f7ee);
  color: var(--ds-success, #15803d);
}

.chip--running {
  background: rgba(192, 4, 222, 0.10);
  color: #a31cc0;
}

/* --------------------------------------------------------- history table */

.dashboard.trading-page .table_sec {
  margin: 0;
  padding: 0;
}

.dashboard.trading-page .table {
  margin: 0;
  font-size: 13px;
}

.dashboard.trading-page .table thead th {
  background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
  color: var(--ds-text-secondary);
  white-space: nowrap;
}

.dashboard.trading-page .table tbody tr:last-child > * {
  border-bottom: 0;
}

.dashboard.trading-page .table tbody tr {
  transition: background var(--ds-transition);
}

.trade_id {
  color: var(--ds-text-muted);
  font-size: 11.5px;
  font-weight: 600;
  letter-spacing: 0.03em;
  white-space: nowrap;
}

.trade_pair {
  color: var(--ds-text);
  font-weight: 600;
}

.trade_amount {
  color: var(--ds-text);
  font-weight: 600;
  white-space: nowrap;
}

.trade_profit {
  color: var(--ds-success);
  font-weight: 600;
}

.trade_est {
  color: var(--ds-primary);
  font-weight: 600;
  white-space: nowrap;
}

.trade_actions {
  text-align: right;
}

.btn_receipt {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 30px;
  padding: 0;
  background: var(--ds-surface-2);
  border: 1px solid var(--ds-border);
  border-radius: 8px;
  color: var(--ds-primary);
  cursor: pointer;
  transition: background var(--ds-transition), border-color var(--ds-transition), color var(--ds-transition), box-shadow var(--ds-transition);
}

.btn_receipt:hover {
  background: #ffffff;
  border-color: rgba(192, 4, 222, 0.45);
  color: #c004de;
  box-shadow: 0 6px 14px -8px rgba(192, 4, 222, 0.9);
}

.btn_receipt svg {
  width: 15px;
  height: 15px;
}

/* status pills */
.trade_status--running {
  background: rgba(192, 4, 222, 0.10);
  color: #a31cc0;
}

.trade_status--running::before {
  animation: tradePulse 1.2s ease-in-out infinite;
}

@keyframes tradePulse {

  0%,
  100% {
    opacity: 1;
    transform: scale(1);
  }

  50% {
    opacity: 0.35;
    transform: scale(0.75);
  }
}

/* empty state */
.affi_empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 46px 18px;
  text-align: center;
}

.affi_empty__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 52px;
  height: 52px;
  margin-bottom: 6px;
  background: var(--ds-surface-3);
  border: 1px solid var(--ds-border);
  border-radius: 16px;
  color: var(--ds-text-muted);
}

.affi_empty__icon svg {
  width: 24px;
  height: 24px;
}

.affi_empty p {
  margin: 0;
  color: var(--ds-text);
  font-size: 13.5px;
  font-weight: 600;
}

.affi_empty span {
  color: var(--ds-text-muted);
  font-size: 12px;
}

/* --------------------------------------------------------- details drawer */

.dashboard.trading-page .offcanvas-header {
  background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
}

.offcanvas-head {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
}

.offcanvas-title {
  margin: 0;
  color: var(--ds-text);
  font-size: 15px;
  font-weight: 600;
}

.offcanvas-sub {
  margin: 2px 0 0;
  color: var(--ds-text-secondary);
  font-size: 12.5px;
}

.btn_close {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  padding: 0;
  background: var(--ds-surface-2);
  border: 1px solid var(--ds-border);
  border-radius: 8px;
}

.btn_close:hover {
  background: #ffffff;
  border-color: rgba(192, 4, 222, 0.45);
}

.btn_close svg {
  width: 14px;
  height: 14px;
}

.trade_specs {
  margin: 0;
}

.trade_specs__row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  padding: 11px 0;
  border-bottom: 1px solid var(--ds-border);
}

.trade_specs__row:last-child {
  border-bottom: 0;
}

.trade_specs dt {
  color: var(--ds-text-muted);
  font-size: 12.5px;
  font-weight: 500;
}

.trade_specs dd {
  margin: 0;
  color: var(--ds-text);
  font-size: 13px;
  font-weight: 600;
  text-align: right;
}

.trade_specs__profit {
  color: var(--ds-success);
}

/* --------------------------------------------------------- commission breakdown */

.commission_block {
  margin-top: 14px;
  padding-top: 12px;
  border-top: 1px dashed var(--ds-border);
}

.commission_loading {
  margin: 0;
  color: var(--ds-text-muted);
  font-size: 12.5px;
}

.commission_head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}

.commission_head h6 {
  margin: 0;
  color: var(--ds-text);
  font-size: 13.5px;
  font-weight: 700;
}

.commission_chips {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.commission_chip {
  padding: 3px 9px;
  background: var(--ds-surface-3);
  border: 1px solid var(--ds-border);
  border-radius: 999px;
  color: var(--ds-text-secondary);
  font-size: 10.5px;
  font-weight: 700;
  text-transform: capitalize;
}

.commission_chip--calculated,
.commission_chip--distributed {
  background: rgba(21, 128, 61, 0.12);
  border-color: rgba(21, 128, 61, 0.30);
  color: #15803d;
}

.commission_chip--failed {
  background: rgba(220, 38, 38, 0.10);
  border-color: rgba(220, 38, 38, 0.30);
  color: #dc2626;
}

.commission_chip--partial {
  background: rgba(217, 119, 6, 0.12);
  border-color: rgba(217, 119, 6, 0.30);
  color: #b45309;
}

.commission_table {
  margin: 0;
  font-size: 12.5px;
}

.commission_table thead th {
  background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
  color: var(--ds-text-secondary);
  font-size: 11.5px;
  white-space: nowrap;
}

.commission_table tbody td {
  color: var(--ds-text);
  vertical-align: middle;
}

.level_badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 30px;
  padding: 2px 7px;
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  border-radius: 999px;
  color: #ffffff;
  font-size: 10.5px;
  font-weight: 700;
}

.inviter_name {
  display: block;
  color: var(--ds-text);
  font-weight: 600;
}

.inviter_meta {
  display: block;
  color: var(--ds-text-muted);
  font-size: 10.5px;
}

.inviter_none {
  color: var(--ds-text-muted);
}

.commission_amount {
  color: var(--ds-text);
  font-weight: 600;
  white-space: nowrap;
}

.commission_table tfoot th {
  background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
  color: var(--ds-text);
  font-size: 12px;
}

.commission_total {
  color: var(--ds-success);
  font-weight: 700;
  white-space: nowrap;
}

.commission_note {
  margin: 8px 0 0;
  color: var(--ds-text-muted);
  font-size: 11.5px;
}

/* --------------------------------------------------------- loader */

/* Full-page loading overlay with the loader centered on the screen */
.loading-indicator {
  position: fixed;
  inset: 0;
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.92);
  z-index: 9999;
}

.loader-container {
  min-height: 0;
  padding: 18px 22px;
  text-align: center;
  background: var(--ds-surface, #ffffff);
  border: 1px solid var(--ds-border, #e5e7eb);
  border-radius: 14px;
  box-shadow: 0 18px 40px -20px rgba(0, 0, 0, 0.35);
}

.btn_refresh {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 26px;
  padding: 0;
  background: var(--ds-surface-2, #f8fafc);
  border: 1px solid var(--ds-border, #e5e7eb);
  border-radius: 8px;
  color: var(--ds-primary, #7b1fd4);
  cursor: pointer;
  transition: background var(--ds-transition), border-color var(--ds-transition), color var(--ds-transition);
}

.btn_refresh:hover:not(:disabled) {
  background: #ffffff;
  border-color: rgba(192, 4, 222, 0.45);
  color: #c004de;
}

.btn_refresh:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn_refresh svg {
  width: 13px;
  height: 13px;
}

.refresh_countdown {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  background: var(--ds-surface-3, #f1f5f9);
  border: 1px solid var(--ds-border, #e5e7eb);
  border-radius: 999px;
  color: var(--ds-text-secondary, #64748b);
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
}

.loader {
  width: 34px;
  height: 34px;
  margin: 0 auto 12px;
  border: 3px solid rgba(192, 4, 222, 0.18);
  border-top-color: #c004de;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

.loader-text {
  margin: 0;
  color: var(--ds-text-secondary);
  font-size: 13px;
  font-weight: 500;
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }

  100% {
    transform: rotate(360deg);
  }
}

/* --------------------------------------------------------- responsive */

@media (max-width: 991.98px) {
  .trade_hero {
    padding: 24px 20px 22px;
  }

  .trade_hero__stats {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .dashboard.trading-page .tading_container {
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px;
  }
}

@media (max-width: 575.98px) {
  .trade_hero {
    padding: 20px 14px 18px;
    border-radius: 16px;
  }

  .trade_hero p {
    font-size: 12.5px;
  }

  .trade_hero__stats {
    gap: 8px;
    margin-top: 16px;
  }

  .hero_stat {
    padding: 10px 11px;
    gap: 8px;
  }

  .hero_stat__icon {
    width: 30px;
    height: 30px;
    border-radius: 9px;
  }

  .hero_stat__icon svg {
    width: 14px;
    height: 14px;
  }

  .hero_stat__body strong {
    font-size: 15px;
  }

  .dashboard.trading-page .tading_container {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
  }

  .trading_box {
    gap: 8px;
    padding: 9px;
  }

  .trading_box__foot h4 {
    font-size: 12.5px;
  }

  .trading_box__media img {
    height: 92px;
  }

  .trading_box__tag {
    left: 6px;
    bottom: 6px;
    font-size: 9px;
    padding: 3px 8px;
    opacity: 1;
    transform: none;
  }

  .section_head p {
    display: none;
  }

  .affi_card__head {
    padding: 12px 14px;
  }

  .affi_card__head p {
    display: none;
  }

  .affi_card__meta .chip {
    display: none;
  }

  .affi_icon {
    width: 34px;
    height: 34px;
  }
}
</style>

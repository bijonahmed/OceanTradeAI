<template>
  <div class="mining_interactive">
    <div class="img_machine active" v-if="showImage">
      <span v-if="state !== 'running'">
        <img :src="imageSrc" alt="ICOLand" />
      </span>
      <span v-else>
        <img :src="imageSrc" alt="ICOLand" />
        <img src="/assets/images/mining.gif" alt="" class="machine_ovelay" />
      </span>
    </div>

    <!-- Loading state -->
    <div class="mining_inline_loading" v-if="state === 'loading'">
      <span class="mining_spinner"></span>
      <span>Loading mining...</span>
    </div>

    <!-- Could not read the state from the server -->
    <div class="mining_inline_loading" v-else-if="loadError">
      <button type="button" class="mining-retry-btn" @click="loadState(true)">Retry</button>
    </div>

    <!-- No active rental (never bought, or the package expired): BUY -->
    <div class="sm_timer_inline" v-else-if="state === 'buy'">
      <nuxt-link :to="buyHref" class="mining-buy-btn">
        <span class="mining-buy-btn__main">BUY</span>
        <span class="mining-buy-btn__sub">Select a package</span>
      </nuxt-link>
    </div>

    <!-- Inline row: action / progress bar on the left, Boost on the right -->
    <div class="sm_timer_inline" v-else>
      <!-- Idle: Start Mining button -->
      <button
        v-if="state === 'idle'"
        type="button"
        class="mining-start-btn"
        :disabled="busy"
        @click="startMining"
      >
        <span class="mining-start-btn__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M8 5.5v13l10.5-6.5L8 5.5Z" />
          </svg>
        </span>
        <span>{{ busy ? 'Starting...' : 'Start Mining' }}</span>
      </button>

      <!-- Running: animated progress bar with centered label -->
      <div
        v-else-if="state === 'running'"
        class="sm_timer_bar"
        role="progressbar"
        aria-label="Mining progress"
        :aria-valuenow="displayPercent"
        aria-valuemin="0"
        aria-valuemax="100"
      >
        <div class="sm_timer_bar_fill" :style="{ width: progressPercent + '%' }"></div>
        <span class="sm_timer_label">
          {{ claiming ? 'Finishing cycle...' : 'Mining is running ' + displayPercent + '%' }}
        </span>
      </div>

      <!-- Small Boost button beside the progress bar -->
      <button
        type="button"
        class="mining-boost-btn"
        :disabled="!rental || !!boosting"
        @click="openBoost"
      >
        <span class="mining-boost-btn__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M13 2 4.5 13.5H11L9.8 22 19 10h-6.4L13 2Z" />
          </svg>
        </span>
        <span>Boost</span>
      </button>

      <slot name="action" />
    </div>

    <!-- ================== Boost modal ================== -->
    <div class="bm-overlay" v-if="boostOpen" @click.self="closeBoost">
      <div class="bm-modal" role="dialog" aria-modal="true" aria-label="Boost">
        <header class="bm-modal__head">
          <div>
            <p class="bm-modal__eyebrow">Upgrade</p>
            <h4 class="bm-modal__title">Boost</h4>
          </div>
          <button
            type="button"
            class="bm-modal__close"
            aria-label="Close"
            :disabled="!!boosting"
            @click="closeBoost"
          >
            &times;
          </button>
        </header>

        <div class="bm-modal__body">
          <div class="bm-balance">
            <span>Available balance</span>
            <strong>{{ formatAmount(availableBalance) }} Tokens</strong>
          </div>

          <p class="bm-loading" v-if="configLoading">
            <span class="mining_spinner"></span>
            Loading boost levels...
          </p>

          <template v-else>
            <div class="bm-boost" v-for="type in ['duration', 'power']" :key="type">
              <div class="bm-boost__top">
                <div class="bm-boost__info">
                  <p class="bm-boost__name">{{ type === 'duration' ? 'Duration Boost' : 'Power Boost' }}</p>
                  <p class="bm-boost__level">
                    Level {{ boostInfo(type).current }}
                    <template v-if="boostInfo(type).max"> / {{ boostInfo(type).max }}</template>
                  </p>
                </div>
                <button
                  type="button"
                  class="bm-boost__btn"
                  :disabled="boostInfo(type).isMax || !!boosting || !rental || (boostInfo(type).nextCost !== null && Number(availableBalance) + 0.00000001 < Number(boostInfo(type).nextCost))"
                  @click="upgrade(type)"
                >
                  {{ upgradeLabel(type) }}
                </button>
              </div>

              <p class="bm-boost__next" v-if="boostInfo(type).isMax">
                Maximum level reached.
              </p>
              <p class="bm-boost__next" v-else-if="boostInfo(type).nextValue !== null">
                Next: {{ type === 'duration'
                  ? formatDuration(boostInfo(type).nextValue)
                  : formatAmount(boostInfo(type).nextValue) + ' / sec' }}
                · Cost {{ formatAmount(boostInfo(type).nextCost) }} Tokens
              </p>
              <p class="bm-boost__next" v-else-if="boostInfo(type).nextCost !== null">
                Cost {{ formatAmount(boostInfo(type).nextCost) }} Tokens
              </p>
              <p class="bm-boost__next" v-else>Upgrade information is not available.</p>
            </div>
          </template>
        </div>

        <footer class="bm-modal__foot">
          <button type="button" class="bm-modal__done" :disabled="!!boosting" @click="closeBoost">
            Close
          </button>
        </footer>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { storeToRefs } from 'pinia';
import axios from 'axios';
import Swal from 'sweetalert2';
import { useDashboardHeaderStore } from '~~/stores/dashboardHeader';

const props = defineProps({
  id: {
    type: Number,
    required: true,
  },
  // image for this machine, used when the category is not 1 to 4
  image: {
    type: String,
    default: '',
  },
  // whether to render the machine image inside this component
  showImage: {
    type: Boolean,
    default: true,
  },
});

const imageSrc = computed(() => {
  if (props.image) return props.image;
  const known = [1, 2, 3, 4].includes(props.id) ? props.id : 1;
  return `/assets/images/${known}.png`;
});

/* ------------------------ State ------------------------ */
// loading | buy | idle | running   (loadError shows the Retry line)
const state = ref('loading');
const loadError = ref(false);
const busy = ref(false); // Start Mining request in flight
const claiming = ref(false); // automatic reward collection in flight
const rental = ref(null); // active rental of this machine
const cycle = ref(null); // running cycle
const now = ref(Date.now());

// Wallets / pricing for the boost modal
const boostUpgradeCost = ref(1000);

// Centralized, machine-based token charge for one boost level-up.
// Both Duration Boost and Power Boost cost the same for a given machine.
const MACHINE_UPGRADE_TOKEN_PRICES = {
  'Dolphin Digger': 1000,
  'Shark Driller': 1500,
  'Orca Drillmaster': 2500,
  'Whale Excavator': 4000,
};

const machineUpgradeCost = (rental) => {
  const name = String(rental?.machine?.name || '').trim().toLowerCase();
  const match = Object.keys(MACHINE_UPGRADE_TOKEN_PRICES).find(
    (key) => key.trim().toLowerCase() === name
  );
  return match ? MACHINE_UPGRADE_TOKEN_PRICES[match] : null;
};
// Shared OCN token balance (single source of truth across components).
const headerStore = useDashboardHeaderStore();
const { showocntoken: availableBalance } = storeToRefs(headerStore);
const machineConfig = ref(null);
const configLoading = ref(false);
const boostOpen = ref(false);
const boosting = ref('');

let tickId = null;
let lastAutoLoadAt = 0;
// How many times we tried to collect each cycle, so a failing endpoint can
// never put the component into an endless claim -> refresh -> claim loop.
const claimAttempts = new Map();
const MAX_CLAIM_ATTEMPTS = 3;
const canAttemptClaim = (cycleId) => (claimAttempts.get(cycleId) || 0) < MAX_CLAIM_ATTEMPTS;
const markClaimAttempt = (cycleId) =>
  claimAttempts.set(cycleId, (claimAttempts.get(cycleId) || 0) + 1);

const buyHref = computed(() => `/dashboard/miningcategory/${Number(props.id)}`);

/* ------------------------ Formatting ------------------------ */
const formatAmount = (value) => {
  const n = Number(value);
  if (!Number.isFinite(n)) return '0';
  return String(parseFloat(n.toFixed(8)));
};

const formatDuration = (totalSeconds) => {
  const s = Math.max(0, Math.round(Number(totalSeconds) || 0));
  const h = Math.floor(s / 3600);
  const m = Math.floor((s % 3600) / 60);
  const r = s % 60;
  if (h) return `${h}h ${m}m ${r}s`;
  if (m) return `${m}m ${r}s`;
  return `${r}s`;
};

const toast = (title) => {
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title,
    showConfirmButton: false,
    timer: 2600,
    timerProgressBar: true,
  });
};

const failAlert = (error, fallback) => {
  Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: error?.response?.data?.message || fallback,
    confirmButtonText: 'OK',
  });
};

const makeRequestId = (prefix) =>
  prefix + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);

/* ------------------------ Progress ------------------------ */
const clampPercent = (value) => Math.min(100, Math.max(0, value));

const startAtMs = computed(() =>
  cycle.value ? new Date(cycle.value.started_at).getTime() : 0
);
const endAtMs = computed(() =>
  cycle.value ? new Date(cycle.value.ends_at).getTime() : 0
);

// The bar length comes straight from the server: planned duration of the
// machine at its current boost level (database driven).
const timePercent = computed(() => {
  if (state.value !== 'running') return 0;
  if (!startAtMs.value || !endAtMs.value) return 0;
  const total = endAtMs.value - startAtMs.value;
  if (total <= 0) return 100;
  return clampPercent(((now.value - startAtMs.value) / total) * 100);
});

const progressPercent = computed(() => {
  if (state.value !== 'running') return 0;
  return Math.min(99.99, timePercent.value);
});

const displayPercent = computed(() => {
  if (state.value !== 'running') return 0;
  return Math.min(99, Math.floor(progressPercent.value));
});

/* ------------------------ Loading state ------------------------ */
const loadState = async (showLoading = true) => {
  if (showLoading) {
    state.value = 'loading';
    loadError.value = false;
  }

  // Ensure the shared header store is loaded before we overwrite its balance.
  await headerStore.load();

  try {
    const res = await axios.get('/mining/rentals');
    const rentals = Array.isArray(res.data?.data) ? res.data.data : [];

    boostUpgradeCost.value = Number(res.data?.boost_upgrade_cost) || 1000;
    availableBalance.value = Number(res.data?.available_balance) || 0;

    const forMachine = rentals.filter(
      (r) => Number(r?.machine?.id) === Number(props.id)
    );
    const active = forMachine.find((r) => r.status === 'active') || null;
    rental.value = active;

    // Package expired (or never bought): the BUY button comes back.
    if (!active) {
      cycle.value = null;
      state.value = 'buy';
      loadError.value = false;
      return;
    }

    // The endpoint finalizes finished cycles server side.
    const cyclesRes = await axios.get('/mining/cycles', {
      params: { rental_id: active.id, page: 1, pageSize: 50 },
    });
    const cycles = Array.isArray(cyclesRes.data?.data) ? cyclesRes.data.data : [];

    const running = cycles.find((c) => c.status === 'running') || null;
    cycle.value = running;

    if (running) {
      state.value = 'running';
    } else {
      state.value = 'idle';

      // A cycle that ended while we were away: collect it, then Start Mining.
      const due = cycles.find((c) => !c.claimed && c.status !== 'running');
      if (due && canAttemptClaim(due.id)) {
        await claimCycle(due);
      }
    }

    loadError.value = false;
  } catch (error) {
    console.error('Error loading mining state:', error);
    if (showLoading) {
      state.value = 'idle';
      loadError.value = true;
    }
  }
};

/* ------------------------ Start / claim ------------------------ */
const startMining = async () => {
  if (busy.value || !rental.value) return;
  busy.value = true;

  try {
    const res = await axios.post('/mining/cycle/start', {
      rental_id: rental.value.id,
    });
    cycle.value = res.data || null;
    now.value = Date.now();
    state.value = 'running';
  } catch (error) {
    console.error('Error starting mining:', error);
    failAlert(error, 'Could not start mining. Please try again.');
    await loadState(false);
  } finally {
    busy.value = false;
  }
};

// Automatic collection: called when the bar reaches 100% or on load when a
// finished cycle was never claimed. Then the row falls back to Start Mining.
const claimCycle = async (target) => {
  if (claiming.value || !target) return;
  claiming.value = true;
  markClaimAttempt(target.id);

  try {
    let res = null;

    for (let attempt = 0; attempt < 3; attempt++) {
      try {
        res = await axios.post('/mining/cycle/complete', { cycle_id: target.id });
        break;
      } catch (error) {
        const status = error?.response?.status;
        const message = error?.response?.data?.message || '';

        // Our clock was slightly ahead: the server has not reached the end yet.
        if (status === 422 && /still running/i.test(message) && attempt < 2) {
          await new Promise((r) => setTimeout(r, 2000));
          continue;
        }
        throw error;
      }
    }

    if (res) {
      const amount = res.data?.reward_credited ?? target.reward_amount;
      toast(`${formatAmount(amount)} OCN added to your balance.`);
    }
  } catch (error) {
    // 409 = already collected in another tab: just refresh the true state.
    if (error?.response?.status !== 409) {
      console.error('Error collecting reward:', error);
      // Only bother the user once the retries are exhausted.
      if (!canAttemptClaim(target.id)) {
        failAlert(error, 'Could not collect the reward. Please try again.');
      }
    }
  } finally {
    claiming.value = false;
    await loadState(false);
  }
};

/* ------------------------ Boost modal ------------------------ */
const loadConfig = async () => {
  if (configLoading.value || machineConfig.value) return;
  configLoading.value = true;
  try {
    const res = await axios.get(`/category/minningCategoryrow/${Number(props.id)}`);
    machineConfig.value = res.data?.data || null;
  } catch (error) {
    console.error('Error loading boost config:', error);
    machineConfig.value = null;
  } finally {
    configLoading.value = false;
  }
};

const openBoost = async () => {
  if (!rental.value) return;
  boostOpen.value = true;
  await loadConfig();
};

const closeBoost = () => {
  if (boosting.value) return;
  boostOpen.value = false;
};

const boostInfo = (type) => {
  const cfg = machineConfig.value?.boost_configs?.[type];
  const current =
    Number(type === 'duration' ? rental.value?.duration_boost_level : rental.value?.power_boost_level) || 1;

  if (!cfg) {
    return {
      current,
      max: null,
      isMax: false,
      nextCost: machineUpgradeCost(rental.value) ?? boostUpgradeCost.value,
      nextValue: null,
    };
  }

  const max = Number(cfg.max_level) || 1;
  const isMax = current >= max;
  const row = (cfg.levels || []).find((l) => Number(l.level) === current + 1);
  const base = Number(cfg.base_value) || 0;
  const nextValue = row ? base * (1 + (current * Number(row.percentage)) / 100) : null;

  return {
    current,
    max,
    isMax,
    // Flat level-up charge, the same for every level and machine.
    nextCost: isMax ? null : (machineUpgradeCost(rental.value) ?? boostUpgradeCost.value),
    nextValue,
  };
};

const upgradeLabel = (type) => {
  if (boosting.value === type) return 'Upgrading...';
  const info = boostInfo(type);
  if (info.isMax) return 'Max level';
  if (info.nextCost === null) return 'Upgrade';
  return `Upgrade · ${formatAmount(info.nextCost)}`;
};

const upgrade = async (type) => {
  if (boosting.value || !rental.value) return;

  const info = boostInfo(type);
  if (info.isMax) return;

  const cost = Number(info.nextCost ?? boostUpgradeCost.value);
  const label = type === 'duration' ? 'Duration' : 'Power';

  if (Number(availableBalance.value) + 0.00000001 < cost) {
    failAlert(null, `You need ${formatAmount(cost)} Tokens to upgrade this ${label} boost.`);
    return;
  }

  boosting.value = type;
  try {
    const res = await axios.post('/mining/upgrade', {
      rental_id: rental.value.id,
      boost_type: type,
      request_id: makeRequestId('bmg'),
    });
    const newBalance = Number(res.data?.balance);
    if (Number.isFinite(newBalance)) availableBalance.value = newBalance;
    toast(
      `${label} boost upgraded to level ${res.data?.level} · -${formatAmount(res.data?.token_cost ?? cost)} Tokens.`
    );
    await loadState(false);
  } catch (error) {
    console.error('Error upgrading boost:', error);
    failAlert(error, 'Could not upgrade this boost.');
  } finally {
    boosting.value = '';
  }
};

/* ------------------------ Ticker ------------------------ */
const tick = () => {
  now.value = Date.now();

  // Rental expired while the page was open: bring the BUY button back.
  if ((state.value === 'idle' || state.value === 'running') && rental.value?.expires_at) {
    const expiresAt = new Date(rental.value.expires_at).getTime();
    if (Number.isFinite(expiresAt) && now.value >= expiresAt) {
      if (Date.now() - lastAutoLoadAt > 5000) {
        lastAutoLoadAt = Date.now();
        loadState(false);
      }
      return;
    }
  }

  // Bar reached 100%: collect the reward, then show Start Mining again.
  if (
    state.value === 'running' &&
    !claiming.value &&
    endAtMs.value &&
    now.value >= endAtMs.value &&
    cycle.value &&
    canAttemptClaim(cycle.value.id)
  ) {
    claimCycle(cycle.value);
  }
};

onMounted(() => {
  loadState(true);
  tickId = setInterval(tick, 1000);
});

onUnmounted(() => {
  if (tickId) clearInterval(tickId);
});
</script>

<style scoped>
/* ---------- BUY button (no active rental) ---------- */
.mining-buy-btn {
  flex: 1 1 auto;
  min-width: 0;
  height: 32px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  padding: 0 16px;
  border: none;
  border-radius: 999px;
  background: linear-gradient(120deg, #ffd166, #f5a623, #e0871a);
  background-size: 220% 100%;
  color: #2b1a02;
  font-size: 12px;
  font-weight: 800;
  line-height: 1;
  letter-spacing: 0.04em;
  text-decoration: none;
  white-space: nowrap;
  cursor: pointer;
  box-shadow: 0 8px 20px -10px rgba(224, 135, 26, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.45);
  transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.25s ease;
}

.mining-buy-btn:hover {
  transform: translateY(-1px) scale(1.015);
  filter: brightness(1.06);
}

.mining-buy-btn:active {
  transform: scale(0.97);
}

.mining-buy-btn__main {
  font-weight: 800;
}

.mining-buy-btn__sub {
  font-size: 10px;
  font-weight: 600;
  opacity: 0.75;
}

/* ---------- Small Boost button ---------- */
.mining-boost-btn {
  flex: 0 0 auto;
  align-self: center;
  height: 32px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  padding: 0 13px;
  border: 1px solid rgba(11, 26, 51, 0.14);
  border-radius: 999px;
  background: linear-gradient(135deg, #ffffff 0%, #f4f7ff 100%);
  color: #3f26d9;
  font-size: 11.5px;
  font-weight: 800;
  line-height: 1;
  white-space: nowrap;
  cursor: pointer;
  box-shadow: 0 6px 16px -12px rgba(63, 38, 217, 0.9);
  transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
}

.mining-boost-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  filter: brightness(1.04);
  box-shadow: 0 10px 20px -12px rgba(63, 38, 217, 1);
}

.mining-boost-btn:active:not(:disabled) {
  transform: scale(0.97);
}

.mining-boost-btn:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.mining-boost-btn__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 13px;
  height: 13px;
}

.mining-boost-btn__icon svg {
  width: 13px;
  height: 13px;
}

/* ---------- Boost modal ---------- */
.bm-overlay {
  position: fixed;
  inset: 0;
  z-index: 1080;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  background: rgba(11, 26, 51, 0.55);
  backdrop-filter: blur(2px);
}

.bm-modal {
  width: 100%;
  max-width: 380px;
  max-height: 90vh;
  overflow: auto;
  border-radius: 18px;
  background: #ffffff;
  box-shadow: 0 30px 60px -30px rgba(11, 26, 51, 0.9);
}

.bm-modal__head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 10px;
  padding: 16px 18px 12px;
  background:
    radial-gradient(120% 160% at 100% 0%, rgba(245, 64, 151, 0.35), transparent 55%),
    linear-gradient(115deg, #16386f 0%, #0b1a33 55%, #3f26d9 100%);
  color: #ffffff;
}

.bm-modal__eyebrow {
  margin: 0 0 4px;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  opacity: 0.8;
}

.bm-modal__title {
  margin: 0;
  font-size: 17px;
  font-weight: 800;
}

.bm-modal__close {
  width: 28px;
  height: 28px;
  border: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
  font-size: 20px;
  line-height: 1;
  cursor: pointer;
}

.bm-modal__close:disabled {
  opacity: 0.5;
  cursor: wait;
}

.bm-modal__body {
  padding: 14px 18px 6px;
}

.bm-balance {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 10px 12px;
  margin-bottom: 12px;
  border: 1px solid #e6eaf2;
  border-radius: 12px;
  background: #f7faff;
}

.bm-balance span {
  color: #67738a;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

.bm-balance strong {
  color: #0b1a33;
  font-size: 13.5px;
  font-weight: 800;
}

.bm-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin: 4px 0 14px;
  color: #67738a;
  font-size: 12px;
  font-weight: 600;
}

.bm-boost {
  padding: 12px;
  margin-bottom: 12px;
  border: 1px solid #e6eaf2;
  border-radius: 14px;
  background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
}

.bm-boost__top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  flex-wrap: wrap;
}

.bm-boost__info {
  min-width: 0;
}

.bm-boost__name {
  margin: 0;
  color: #0b1a33;
  font-size: 13px;
  font-weight: 700;
}

.bm-boost__level {
  margin: 2px 0 0;
  color: #67738a;
  font-size: 11.5px;
}

.bm-boost__btn {
  padding: 8px 14px;
  border: 0;
  border-radius: 999px;
  background: linear-gradient(135deg, #cfc4ff 0%, #8b6bff 45%, #5b45cc 100%);
  color: #170f3d;
  font-size: 11.5px;
  font-weight: 800;
  cursor: pointer;
  transition: transform 0.2s ease, filter 0.2s ease;
}

.bm-boost__btn:hover:not(:disabled) {
  transform: translateY(-1px);
  filter: saturate(1.08);
}

.bm-boost__btn:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}

.bm-boost__next {
  margin: 8px 0 0;
  color: #67738a;
  font-size: 11.5px;
}

.bm-modal__foot {
  padding: 4px 18px 16px;
}

.bm-modal__done {
  width: 100%;
  height: 36px;
  border: 1px solid #e6eaf2;
  border-radius: 999px;
  background: #ffffff;
  color: #0b1a33;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
}

.bm-modal__done:disabled {
  opacity: 0.55;
  cursor: wait;
}
</style>

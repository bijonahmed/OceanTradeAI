<template>
  <div class="mining_interactive">
    <div class="img_machine active">
      <span v-if="state !== 'running'">
        <img :src="imageSrc" alt="ICOLand">
      </span>
      <span v-else>
        <img :src="imageSrc" alt="ICOLand">
        <img src="/assets/images/mining.gif" alt="" class="machine_ovelay">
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

    <!-- Inline row: action / progress bar beside the Boost button -->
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
        <span class="sm_timer_label">Mining is running {{ displayPercent }}%</span>
      </div>

      <!-- Finished: clickable reward -->
      <button
        v-else-if="state === 'claimable'"
        type="button"
        class="mining-reward-btn"
        :disabled="busy"
        @click="collectReward"
      >
        <span class="mining-reward-btn__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7.2v9.6M9.2 9.6h4.3a1.8 1.8 0 0 1 0 3.6H9.6a2 2 0 0 0 0 4h5.2" />
          </svg>
        </span>
        <span class="mining-reward-btn__text">
          Click and collect your tokens. {{ rewardFormatted }} $OCN
        </span>
      </button>

      <!-- Boost button stays on the right while idle or running -->
      <slot name="action" v-if="state !== 'claimable'" />
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import Swal from 'sweetalert2';
import {
  fetchMiningRunState,
  startMiningRun,
  claimMiningReward,
  saveMiningProgress,
  saveMiningProgressOnExit,
} from '~/utils/miningProgress';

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
});

const imageSrc = computed(() => {
  if (props.image) return props.image;
  const known = [1, 2, 3, 4].includes(props.id) ? props.id : 1;
  return `/assets/images/${known}.png`;
});

// loading | idle | running | claimable
const state = ref('loading');
const loadError = ref(false);
const busy = ref(false);
const runId = ref(null);
const rewardAmount = ref(0);
const rewardFormatted = ref('');
const startAtMs = ref(0);
const endAtMs = ref(0);
const clockOffsetMs = ref(0);
const tickNow = ref(Date.now());
const savedProgress = ref(0);
let lastSavedPercent = -1;
let tickId = null;
let endSyncPending = false;

const clampPercent = (value) => Math.min(100, Math.max(0, value));

// Real time progress from the server start / end times.
const timePercent = computed(() => {
  if (state.value === 'claimable') return 100;
  if (state.value !== 'running') return 0;
  if (!startAtMs.value || !endAtMs.value) return 0;

  const total = endAtMs.value - startAtMs.value;
  if (total <= 0) return 100;

  const serverNow = tickNow.value + clockOffsetMs.value;
  return clampPercent(((serverNow - startAtMs.value) / total) * 100);
});

// Never go back: use the later of the saved value and the real time value.
const progressPercent = computed(() => {
  if (state.value === 'claimable') return 100;
  if (state.value !== 'running') return 0;
  return Math.min(99.99, Math.max(savedProgress.value, timePercent.value));
});

const displayPercent = computed(() => {
  if (state.value === 'claimable') return 100;
  return Math.min(99, Math.max(0, Math.floor(progressPercent.value)));
});

const stopTicker = () => {
  if (tickId) {
    clearInterval(tickId);
    tickId = null;
  }
};

// Save only when the whole percent changes, so the bar does not spam the server.
const persistProgress = (onExit = false) => {
  if (state.value !== 'running' || !runId.value) return;

  const percent = Math.round(progressPercent.value);
  if (percent === lastSavedPercent) return;
  lastSavedPercent = percent;

  if (onExit) {
    saveMiningProgressOnExit(runId.value, progressPercent.value);
  } else {
    saveMiningProgress(runId.value, progressPercent.value).catch(() => {});
  }
};

const applyState = (data) => {
  if (!data) return;

  const serverNow = Number(data.server_now_ms);
  clockOffsetMs.value = (Number.isFinite(serverNow) ? serverNow : Date.now()) - Date.now();
  tickNow.value = Date.now();

  runId.value = data.run_id || null;
  rewardAmount.value = Number(data.reward_amount) || 0;
  rewardFormatted.value = data.reward_formatted || '';
  startAtMs.value = Number(data.start_at_ms) || 0;
  endAtMs.value = Number(data.end_at_ms) || 0;
  savedProgress.value = clampPercent(Number(data.progress_percent) || 0);
  lastSavedPercent = Math.round(savedProgress.value);

  state.value = ['idle', 'running', 'claimable'].includes(data.state) ? data.state : 'idle';
  loadError.value = false;
  endSyncPending = false;

  if (state.value === 'running') {
    startTicker();
  } else {
    stopTicker();
  }
};

const loadState = async (showLoading = true) => {
  if (showLoading) {
    state.value = 'loading';
    loadError.value = false;
  }

  try {
    const data = await fetchMiningRunState(props.id);
    applyState(data);
  } catch (error) {
    console.error('Error mining state:', error);
    if (showLoading) {
      state.value = 'idle';
      loadError.value = true;
    }
  }
};

// Ask the server for the final state when the timer reaches the end.
const finishRun = async () => {
  try {
    const data = await fetchMiningRunState(props.id);
    applyState(data);
  } catch (error) {
    console.error('Error finishing mining:', error);
  } finally {
    endSyncPending = false;
  }
};

const tick = () => {
  if (state.value !== 'running') return;

  tickNow.value = Date.now();

  const serverNow = tickNow.value + clockOffsetMs.value;
  if (endAtMs.value && serverNow >= endAtMs.value) {
    if (!endSyncPending) {
      endSyncPending = true;
      finishRun();
    }
    return;
  }

  persistProgress(false);
};

const startTicker = () => {
  stopTicker();
  tickNow.value = Date.now();
  tickId = setInterval(tick, 250);
};

const startMining = async () => {
  if (busy.value) return;
  busy.value = true;

  try {
    const data = await startMiningRun(props.id);
    applyState(data);
  } catch (error) {
    console.error('Error starting mining:', error);
    Swal.fire(
      'Error',
      error?.response?.data?.message || 'Could not start mining. Please try again.',
      'error'
    );
    await loadState(false);
  } finally {
    busy.value = false;
  }
};

const collectReward = async () => {
  if (busy.value || !runId.value) return;
  busy.value = true;
  const claimedRun = runId.value;

  try {
    const data = await claimMiningReward(claimedRun);
    applyState(data);

    const amount = data.claimed_formatted || rewardFormatted.value;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: `${amount} OCN added to your balance.`,
      showConfirmButton: false,
      timer: 2600,
      timerProgressBar: true,
    });
  } catch (error) {
    console.error('Error collecting reward:', error);
    const status = error?.response?.status;

    if (status === 409) {
      // Already claimed in another tab or device: just show the true state.
      await loadState(false);
    } else {
      Swal.fire(
        'Error',
        error?.response?.data?.message || 'Could not collect the reward. Please try again.',
        'error'
      );
      await loadState(false);
    }
  } finally {
    busy.value = false;
  }
};

const handlePageExit = () => persistProgress(true);
const handleVisibility = () => {
  if (document.visibilityState === 'hidden') persistProgress(true);
};

onMounted(() => {
  window.addEventListener('pagehide', handlePageExit);
  document.addEventListener('visibilitychange', handleVisibility);

  loadState(true);
});

onUnmounted(() => {
  persistProgress(true);
  stopTicker();
  window.removeEventListener('pagehide', handlePageExit);
  document.removeEventListener('visibilitychange', handleVisibility);
});
</script>

<style scoped>
.mining_interactive {
  width: 100%;
}

/* Loading / retry line */
.mining_inline_loading {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  min-height: 32px;
  margin: 12px auto 0;
  color: #000000;
  font-size: 12px;
  font-weight: 600;
}

.mining_spinner {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(0, 0, 0, 0.2);
  border-top-color: #000000;
  border-radius: 50%;
  animation: mining-spin 0.8s linear infinite;
}

.mining-retry-btn {
  height: 32px;
  padding: 0 18px;
  border: none;
  border-radius: 999px;
  background: linear-gradient(135deg, #f54097, #7b1fd4);
  color: #ffffff;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
}

/* Inline row: button or bar on the left, Boost on the right */
.sm_timer_inline {
  display: flex;
  flex-direction: row;
  flex-wrap: nowrap;
  align-items: center;
  gap: 8px;
  width: 100%;
  margin: 12px auto 0;
}

.sm_timer_inline > :not(.sm_timer_bar):not(.mining-start-btn):not(.mining-reward-btn) {
  flex: 0 0 auto;
  align-self: center;
}

/* ---------- Start Mining button ---------- */
.mining-start-btn {
  position: relative;
  flex: 1 1 auto;
  min-width: 0;
  height: 32px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  margin: 0;
  padding: 0 14px;
  border: none;
  border-radius: 999px;
  overflow: hidden;
  background: linear-gradient(120deg, #f54097, #c004de, #7b1fd4, #3f26d9, #14d2c8, #f54097);
  background-size: 240% 100%;
  color: #ffffff;
  font-size: 12px;
  font-weight: 700;
  line-height: 1;
  letter-spacing: 0.01em;
  white-space: nowrap;
  cursor: pointer;
  box-shadow: 0 8px 20px -10px rgba(192, 4, 222, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.3);
  animation: mining-gradient-move 4s linear infinite;
  transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, filter 0.25s ease;
}

.mining-start-btn::after {
  content: "";
  position: absolute;
  top: 0;
  left: -60%;
  width: 45%;
  height: 100%;
  background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.45), transparent);
  transform: skewX(-20deg);
  animation: mining-sheen 2.8s ease-in-out infinite;
  pointer-events: none;
}

.mining-start-btn:hover:not(:disabled) {
  transform: translateY(-1px) scale(1.015);
  filter: brightness(1.08);
  box-shadow: 0 12px 26px -10px rgba(192, 4, 222, 1), inset 0 1px 0 rgba(255, 255, 255, 0.35);
}

.mining-start-btn:active:not(:disabled) {
  transform: scale(0.97);
}

.mining-start-btn:disabled,
.mining-reward-btn:disabled {
  cursor: wait;
  opacity: 0.85;
}

.mining-start-btn__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 16px;
  height: 16px;
  flex: 0 0 auto;
}

.mining-start-btn__icon svg {
  width: 13px;
  height: 13px;
  margin-left: 1px;
  filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.35));
}

/* ---------- Progress bar ---------- */
.sm_timer_bar {
  position: relative;
  flex: 1 1 auto;
  min-width: 0;
  height: 32px;
  margin: 0;
  border-radius: 999px;
  background: #dce1ea;
  border: 1px solid rgba(11, 26, 51, 0.12);
  box-shadow: inset 0 1px 3px rgba(11, 26, 51, 0.16);
  overflow: hidden;
}

.sm_timer_bar_fill {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100%;
  min-width: 0;
  margin-right: auto;
  margin-left: 0;
  border-radius: 999px;
  background: linear-gradient(90deg, #f54097, #c004de, #7b1fd4, #3f26d9, #14d2c8);
  background-size: 200% 100%;
  box-shadow: 0 0 12px rgba(192, 4, 222, 0.55);
  overflow: hidden;
  transition: width 0.25s linear;
  animation: mining-bar-flow 3s linear infinite;
}

.sm_timer_bar_fill::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(100deg, transparent 20%, rgba(255, 255, 255, 0.28) 50%, transparent 80%);
  transform: translateX(-100%);
  animation: mining-bar-shine 2.2s linear infinite;
  pointer-events: none;
}

.sm_timer_label {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 8px;
  color: #ffffff;
  font-size: 12px;
  font-weight: 700;
  line-height: 1;
  white-space: nowrap;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.85), 0 0 4px rgba(0, 0, 0, 0.55);
  pointer-events: none;
}

/* ---------- Reward button ---------- */
.mining-reward-btn {
  position: relative;
  flex: 1 1 auto;
  min-width: 0;
  min-height: 40px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  margin: 0;
  padding: 7px 12px;
  border: none;
  border-radius: 14px;
  overflow: hidden;
  background: linear-gradient(120deg, #16a34a, #10b981, #0ea5e9, #8b5cf6, #16a34a);
  background-size: 260% 100%;
  color: #ffffff;
  font-size: 12px;
  font-weight: 700;
  line-height: 1.25;
  text-align: center;
  cursor: pointer;
  box-shadow: 0 10px 24px -12px rgba(14, 165, 233, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.3);
  animation: mining-gradient-move 4s linear infinite, mining-reward-pulse 1.9s ease-in-out infinite;
  transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.25s ease;
}

.mining-reward-btn:hover:not(:disabled) {
  transform: translateY(-1px) scale(1.015);
  filter: brightness(1.08);
}

.mining-reward-btn:active:not(:disabled) {
  transform: scale(0.97);
}

.mining-reward-btn__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  flex: 0 0 auto;
  animation: mining-coin-bounce 1.8s ease-in-out infinite;
}

.mining-reward-btn__icon svg {
  width: 20px;
  height: 20px;
}

.mining-reward-btn__text {
  min-width: 0;
  overflow-wrap: anywhere;
}

/* ---------- Animations ---------- */
@keyframes mining-spin {
  to { transform: rotate(360deg); }
}

@keyframes mining-gradient-move {
  to { background-position: -240% 0; }
}

@keyframes mining-sheen {
  0%, 55% { left: -60%; }
  100% { left: 130%; }
}

@keyframes mining-bar-flow {
  to { background-position: -200% 0; }
}

@keyframes mining-bar-shine {
  to { transform: translateX(220%); }
}

@keyframes mining-reward-pulse {
  0%, 100% { box-shadow: 0 10px 24px -12px rgba(14, 165, 233, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.3); }
  50% { box-shadow: 0 12px 28px -8px rgba(139, 92, 246, 0.95), inset 0 1px 0 rgba(255, 255, 255, 0.35); }
}

@keyframes mining-coin-bounce {
  0%, 100% { transform: translateY(0) rotate(0deg); }
  50% { transform: translateY(-2px) rotate(-8deg); }
}

@media (max-width: 575.98px) {
  .sm_timer_inline {
    gap: 6px;
    margin-top: 10px;
  }

  .mining-start-btn,
  .sm_timer_bar {
    height: 30px;
    padding: 0 8px;
    font-size: 11px;
  }

  .sm_timer_label {
    font-size: 10.5px;
    padding: 0 5px;
  }

  .mining-reward-btn {
    min-height: 42px;
    padding: 6px 8px;
    font-size: 10.5px;
    gap: 5px;
    border-radius: 12px;
  }

  .mining-reward-btn__icon,
  .mining-reward-btn__icon svg {
    width: 16px;
    height: 16px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .mining-start-btn,
  .mining-start-btn::after,
  .sm_timer_bar_fill,
  .sm_timer_bar_fill::after,
  .mining-reward-btn,
  .mining-reward-btn__icon {
    animation: none;
  }
}
</style>

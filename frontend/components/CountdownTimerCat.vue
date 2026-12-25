<template>
  <div class="mining_interactive">
    <div class="img_machine active" v-if="showImage">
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



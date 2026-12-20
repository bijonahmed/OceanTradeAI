<template>
  <div class="countdown-wrapper">
    <div class="countdown-box">
      <div class="time-unit">
        <span class="value">{{ days }}</span>
        <span class="label">Days</span>
      </div>
      <div class="separator">:</div>
      <div class="time-unit">
        <span class="value">{{ hours }}</span>
        <span class="label">Hours</span>
      </div>
      <div class="separator">:</div>
      <div class="time-unit">
        <span class="value">{{ minutes }}</span>
        <span class="label">Minutes</span>
      </div>
      <div class="separator">:</div>
      <div class="time-unit">
        <span class="value">{{ seconds }}</span>
        <span class="label">Seconds</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const props = defineProps({
  timer: {
    type: Number,
    required: true
  }
})

// Tells the page when the countdown reaches zero
const emit = defineEmits(['finished'])

const secondsLeft = ref(props.timer)
let intervalId
let finishedSent = false

const days = computed(() => Math.floor(secondsLeft.value / (24 * 3600)))
const hours = computed(() => Math.floor((secondsLeft.value % (24 * 3600)) / 3600))
const minutes = computed(() => Math.floor((secondsLeft.value % 3600) / 60))
const seconds = computed(() => secondsLeft.value % 60)

onMounted(() => {
  intervalId = setInterval(() => {
    if (secondsLeft.value > 0) {
      secondsLeft.value--
    } else {
      clearInterval(intervalId)
      if (!finishedSent) {
        finishedSent = true
        emit('finished')
      }
    }
  }, 1000)
})

onUnmounted(() => {
  clearInterval(intervalId)
})
</script>

<style scoped>
.countdown-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  max-width: 100%;
  margin-top: 20px;
  /* Minimum 10px breathing room on both sides, even on the narrowest screens */
  padding: 0 10px;
  box-sizing: border-box;
}

.countdown-box {
  display: flex;
  align-items: flex-start;
  justify-content: center;
  flex-wrap: nowrap;
  width: 100%;
  max-width: 460px;
  padding: 14px 10px;
  border-radius: 22px;
  background: linear-gradient(135deg, rgba(192, 4, 222, 0.12), rgba(63, 38, 217, 0.08));
  box-shadow: 0 12px 30px -16px rgba(192, 4, 222, 0.45);
  color: #fff;
  gap: clamp(4px, 1.4vw, 14px);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  box-sizing: border-box;
  backdrop-filter: blur(8px);
}

.time-unit {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1 1 0;
  min-width: 0;
}

.value {
  /* Scales with the viewport so all 4 blocks always fit their container */
  font-size: clamp(1rem, 5vw, 2rem);
  font-weight: 700;
  background: linear-gradient(135deg, #f54097 0%, #c004de 50%, #3f26d9 100%);
  padding: clamp(6px, 1.8vw, 12px) clamp(4px, 1.8vw, 18px);
  border-radius: clamp(10px, 2vw, 16px);
  min-width: clamp(30px, 11vw, 60px);
  width: 100%;
  box-sizing: border-box;
  text-align: center;
  line-height: 1.2;
  box-shadow:
    0 8px 20px -8px rgba(192, 4, 222, 0.9),
    inset 0 1px 0 rgba(255, 255, 255, 0.25);
  color: #ffffff;
}

.label {
  margin-top: 6px;
  font-size: clamp(0.55rem, 2.4vw, 0.9rem);
  color: #b49cc6;
  white-space: nowrap;
}

.separator {
  font-size: clamp(1rem, 4.4vw, 2rem);
  font-weight: 600;
  color: #c004de;
  align-self: flex-start;
  padding-top: clamp(4px, 1.2vw, 12px);
  line-height: 1.2;
  flex: 0 0 auto;
}

@media (max-width: 360px) {

  .countdown-box {
    gap: 2px;
  }

  .separator {
    font-size: 0.9rem;
  }
}
</style>

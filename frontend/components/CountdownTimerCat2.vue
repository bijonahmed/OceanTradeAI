<template>
  <CountdownTimerCat :id="id" image="/assets/images/2.png">
    <template #action>
      <slot name="action" />
    </template>
  </CountdownTimerCat>
</template>

<script setup>
import CountdownTimerCat from '~/components/CountdownTimerCat.vue';

defineProps({
  id: {
    type: Number,
    required: true,
  },
});
</script>

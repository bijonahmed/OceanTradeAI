<template>
    <div class="tradingview-chart">
        <iframe
            :id="'tv_' + symbol"
            :src="src"
            :title="symbol + ' chart'"
            frameborder="0"
            allowtransparency="true"
            scrolling="no"
            allowfullscreen
            class="tradingview-chart__frame"
        ></iframe>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    symbol: { type: String, required: true },
});

const src = computed(() =>
    'https://s.tradingview.com/widgetembed/?frameElementId=tv_' +
    encodeURIComponent(props.symbol) +
    '&symbol=' + encodeURIComponent(props.symbol) +
    '&interval=1&theme=dark&style=1&locale=en'
);
</script>

<style scoped>
.tradingview-chart {
    width: 100%;
    min-height: 46vh;
    background: #0a0f18;
    position: relative;
    overflow: hidden;
}

.tradingview-chart__frame {
    width: 100%;
    height: 500px;
    border: 0;
    display: block;
}
</style>

<template>
    <div>
        <title>Affiliate History L-{{ level }}</title>
        <AffiliateHistory
            :key="level"
            :title="`Level ${level} History`"
            :level-label="`Level ${level}`"
            :endpoint="`/affiliate/getLevelDetailsByLevel?level=${level}`"
        />
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import AffiliateHistory from "~/components/AffiliateHistory.vue";

definePageMeta({
    middleware: 'is-logged-out',
});

const route = useRoute();
const MAX_LEVEL = 10;

// /dashboard/associate/affiliate-level-history-4 ... -10
// (levels 1-3 keep their dedicated -one/-two/-three pages, which always
// win the route match over this dynamic one)
const level = computed(() => {
    const parsed = parseInt(route.params.level, 10);
    if (isNaN(parsed) || parsed < 1) return 1;
    return Math.min(parsed, MAX_LEVEL);
});
</script>

<template>
    <div>
        <title>Affiliate History All</title>
        <AffiliateHistory
            title="All Affiliates History"
            level-label="All"
            endpoint="/affiliate/getLevelthree"
            :show-index="true"
        />
    </div>
</template>

<script setup>
import AffiliateHistory from "~/components/AffiliateHistory.vue";

definePageMeta({
    middleware: 'is-logged-out',
});
</script>

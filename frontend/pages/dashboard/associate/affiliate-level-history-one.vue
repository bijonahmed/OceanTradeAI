<template>
    <div>
        <title>Affiliate History L-1</title>
        <AffiliateHistory
            title="Level 1 History"
            level-label="Level 1"
            endpoint="/affiliate/getLevelOneDetails"
        />
    </div>
</template>

<script setup>
import AffiliateHistory from "~/components/AffiliateHistory.vue";

definePageMeta({
    middleware: 'is-logged-out',
});
</script>

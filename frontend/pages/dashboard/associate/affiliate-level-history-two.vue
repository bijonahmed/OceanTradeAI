<template>
    <div>
        <title>Affiliate History L-2</title>
        <AffiliateHistory
            title="Level 2 History"
            level-label="Level 2"
            endpoint="/affiliate/getLevelTwoDetails"
        />
    </div>
</template>

<script setup>
import AffiliateHistory from "~/components/AffiliateHistory.vue";

definePageMeta({
    middleware: 'is-logged-out',
});
</script>

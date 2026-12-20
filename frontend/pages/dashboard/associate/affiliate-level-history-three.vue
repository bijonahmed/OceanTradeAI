<template>
    <div>
        <title>Affiliate History L-3</title>
        <AffiliateHistory
            title="Level 3 History"
            level-label="Level 3"
            endpoint="/affiliate/getLevelThreeDetails"
        />
    </div>
</template>

<script setup>
import AffiliateHistory from "~/components/AffiliateHistory.vue";

definePageMeta({
    middleware: 'is-logged-out',
});
</script>

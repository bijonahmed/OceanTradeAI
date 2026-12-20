<template>
  <div :class="{ wrapper: isAdminPanel }">
    <VitePwaManifest />
    <template v-if="isAdminPanel">
      <AdminHeader />
      <AdminSidebar />
    </template>
    <NuxtPage />
    <AdminFooter v-if="isAdminPanel" />
  </div>
</template>

<script setup>
import AdminHeader from "~~/layouts/AdminHeader.vue";
import AdminSidebar from "~~/layouts/AdminSidebar.vue";
import AdminFooter from "~~/layouts/AdminFooter.vue";
import { computed } from "vue";
import { useRoute } from "vue-router";

const route = useRoute();
// Admin chrome shows on every page except the login page.
// This does not depend on persisted auth state, so the layout
// never breaks after a refresh or a stale session.
const isAdminPanel = computed(() => route.path !== "/" && route.path !== "/login");

// In development, remove any previously registered service worker and cached
// shells so design changes are never served from a stale cache.
if (process.client && process.env.NODE_ENV !== "production") {
  onMounted(async () => {
    if ("serviceWorker" in navigator) {
      const regs = await navigator.serviceWorker.getRegistrations();
      for (const reg of regs) await reg.unregister();
    }
    if (window.caches) {
      const keys = await caches.keys();
      for (const key of keys) await caches.delete(key);
    }
  });
}

useHead({
  bodyAttrs: {
    class: "hold-transition sidebar-mini layout-fixed",
  },
});
</script>
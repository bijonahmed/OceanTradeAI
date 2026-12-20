<template>
    <div class="dashboard show notif-page">
        <title>Notification</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="nt-head">
                    <span class="nt-head__glow nt-head__glow--a"></span>
                    <span class="nt-head__glow nt-head__glow--b"></span>

                    <div class="nt-head__text">
                        <p class="nt-eyebrow">Activity</p>
                        <h1 class="nt-title">Notifications</h1>
                        <p class="nt-sub">Everything that happened on your account, in one place.</p>
                    </div>

                    <div class="nt-chip">
                        <span class="nt-chip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="nt-chip__text">
                            <strong>{{ count }}</strong>
                            {{ count === 1 ? 'notification' : 'notifications' }}
                        </span>
                    </div>
                </header>

                <!-- Loading -->
                <div class="nt-loading" v-if="loading">
                    <div class="nt-loader">
                        <span class="nt-loader__ring"></span>
                        <span class="nt-loader__core">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                    <p class="nt-loading__text">Loading notifications...</p>
                </div>

                <template v-else>
                    <!-- Empty state -->
                    <section class="nt-empty" v-if="!list.length">
                        <span class="nt-empty__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <h2 class="nt-empty__title">No notifications yet</h2>
                        <p class="nt-empty__text">Alerts about deposits, rewards and mining will show up here.</p>
                        <nuxt-link to="/dashboard/mining" class="nt-btn nt-btn--ghost">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m9 5 7 7-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            Back to Mining
                        </nuxt-link>
                    </section>

                    <!-- Notification list -->
                    <section class="nt-list" v-else>
                        <button type="button" class="nt-refresh" :disabled="refreshing" @click="fetchData">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" :class="{ 'is-spin': refreshing }">
                                <path d="M21 12a9 9 0 1 1-2.64-6.36" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 3v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            {{ refreshing ? 'Refreshing...' : 'Refresh' }}
                        </button>

                        <ul class="nt-ul">
                            <li class="nt-item" v-for="(item, index) in list" :key="item.id ?? index"
                                :class="'nt-tone-' + (index % 5)">
                                <span class="nt-item__ico">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.4"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div class="nt-item__body">
                                    <p class="nt-item__name">{{ item.name }}</p>
                                    <span class="nt-item__time">{{ formatTime(item.created_at) }}</span>
                                </div>
                                <span class="nt-item__arrow">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m9 5 7 7-7 7" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </li>
                        </ul>
                    </section>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

definePageMeta({
    middleware: 'is-logged-out',
})

const loading = ref(true);
const refreshing = ref(false);
const list = ref([]);
const count = ref(0);

const fetchData = async () => {
    refreshing.value = true;
    try {
        const response = await axios.get("/user/allNotification");
        list.value = response.data.notification || [];
        count.value = response.data.count ?? list.value.length;
    } catch (error) {
        console.error("Error fetching notifications:", error);
    } finally {
        loading.value = false;
        refreshing.value = false;
    }
};

const formatTime = (value) => {
    if (!value) return '';
    try {
        const d = new Date(String(value).replace(' ', 'T'));
        if (Number.isNaN(d.getTime())) return value;
        const diff = Math.floor((Date.now() - d.getTime()) / 1000);
        if (diff < 60) return 'Just now';
        if (diff < 3600) return `${Math.floor(diff / 60)} min ago`;
        if (diff < 86400) return `${Math.floor(diff / 3600)} hr ago`;
        if (diff < 604800) return `${Math.floor(diff / 86400)} day ago`;
        return d.toLocaleDateString();
    } catch (e) {
        return value;
    }
};

onMounted(() => {
    fetchData();
});
</script>

<style scoped>
/* ============================================================
   Notifications page — OceanTradeAI magenta glass theme
   ============================================================ */
.notif-page {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* ---------- Page head ---------- */
.nt-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin: 0 0 18px;
    padding: 22px 24px;
    border: 1px solid rgba(192, 4, 222, 0.35);
    border-radius: 24px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(63, 38, 217, 0.45), transparent 55%),
        radial-gradient(110% 150% at 0% 100%, rgba(192, 4, 222, 0.35), transparent 60%),
        linear-gradient(180deg, #1b0a24 0%, #120914 100%);
    box-shadow:
        0 34px 70px -40px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.16);
}

.nt-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(42px);
    pointer-events: none;
}

.nt-head__glow--a {
    top: -70px;
    right: 14%;
    width: 180px;
    height: 180px;
    background: rgba(255, 209, 102, 0.45);
}

.nt-head__glow--b {
    bottom: -80px;
    left: 18%;
    width: 190px;
    height: 190px;
    background: rgba(20, 210, 200, 0.4);
}

.nt-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.nt-eyebrow {
    margin: 0 0 4px;
    color: #e9bbff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    opacity: 0.9;
}

.nt-title {
    margin: 0;
    color: #ffffff;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.15;
}

.nt-sub {
    margin: 6px 0 0;
    color: rgba(255, 255, 255, 0.78);
    font-size: 14px;
    line-height: 1.55;
    max-width: 520px;
}

.nt-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.1);
    -webkit-backdrop-filter: blur(14px);
    backdrop-filter: blur(14px);
    color: #ffffff;
    box-shadow: 0 14px 30px -20px rgba(0, 0, 0, 0.9);
}

.nt-chip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f54097, #c004de);
    color: #ffffff;
}

.nt-chip__ico svg {
    width: 16px;
    height: 16px;
}

.nt-chip__text {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.85);
    white-space: nowrap;
}

.nt-chip__text strong {
    color: #ffffff;
    font-size: 16px;
    font-weight: 800;
    margin-right: 4px;
}

/* ---------- Loading ---------- */
.nt-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 46px 0;
}

.nt-loader {
    position: relative;
    width: 74px;
    height: 74px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.nt-loader__ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: conic-gradient(from 0deg, #f54097, #c004de, #3f26d9, #14d2c8, #ffd166, #f54097);
    -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 6px), #000 calc(100% - 6px));
    mask: radial-gradient(farthest-side, transparent calc(100% - 6px), #000 calc(100% - 6px));
    animation: nt-spin 1.1s linear infinite;
    filter: drop-shadow(0 0 10px rgba(192, 4, 222, 0.55));
}

.nt-loader__core {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    background: radial-gradient(circle at 30% 20%, rgba(245, 64, 151, 0.95), rgba(63, 38, 217, 0.95));
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 0 22px rgba(192, 4, 222, 0.55);
}

.nt-loader__core svg {
    width: 20px;
    height: 20px;
}

@keyframes nt-spin {
    to { transform: rotate(360deg); }
}

.nt-loading__text {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    background: linear-gradient(90deg, #f54097, #c004de, #3f26d9, #14d2c8, #ffd166, #f54097);
    background-size: 300% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: nt-shine 3s linear infinite;
}

@keyframes nt-shine {
    to { background-position: -300% 0; }
}

/* ---------- Empty state ---------- */
.nt-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 8px;
    padding: 54px 22px;
    border: 1px dashed rgba(192, 4, 222, 0.45);
    border-radius: 24px;
    background:
        radial-gradient(120% 140% at 50% 0%, rgba(192, 4, 222, 0.16), transparent 62%),
        linear-gradient(180deg, #ffffff 0%, #fbf6ff 100%);
}

.nt-empty__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(245, 64, 151, 0.16), rgba(63, 38, 217, 0.16));
    color: #c004de;
    margin-bottom: 6px;
}

.nt-empty__ico svg {
    width: 30px;
    height: 30px;
}

.nt-empty__title {
    margin: 0;
    color: #1b0a24;
    font-size: 20px;
    font-weight: 800;
}

.nt-empty__text {
    margin: 0;
    color: #67738a;
    font-size: 14px;
    max-width: 380px;
    line-height: 1.6;
}

/* ---------- List ---------- */
.nt-list {
    position: relative;
}

.nt-refresh {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 12px;
    padding: 9px 16px;
    border: 1px solid rgba(192, 4, 222, 0.4);
    border-radius: 999px;
    background: rgba(192, 4, 222, 0.1);
    color: #c004de;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
}

.nt-refresh:hover {
    background: #c004de;
    color: #ffffff;
    box-shadow: 0 0 20px rgba(192, 4, 222, 0.7);
    transform: translateY(-1px);
}

.nt-refresh:disabled {
    opacity: 0.7;
    cursor: default;
    transform: none;
}

.nt-refresh svg {
    width: 15px;
    height: 15px;
}

.nt-refresh svg.is-spin {
    animation: nt-spin 0.9s linear infinite;
}

.nt-ul {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.nt-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    border: 1px solid rgba(11, 26, 51, 0.08);
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 16px 34px -30px rgba(11, 26, 51, 0.9);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.3s ease, box-shadow 0.3s ease;
}

.nt-item::before {
    content: "";
    flex: 0 0 auto;
    width: 4px;
    height: 34px;
    border-radius: 4px;
    background: linear-gradient(180deg, #f54097, #c004de);
}

.nt-item:hover {
    transform: translateX(4px);
    border-color: rgba(192, 4, 222, 0.35);
    box-shadow: 0 22px 40px -30px rgba(192, 4, 222, 0.85);
}

.nt-tone-1::before { background: linear-gradient(180deg, #c004de, #3f26d9); }
.nt-tone-2::before { background: linear-gradient(180deg, #3f26d9, #14d2c8); }
.nt-tone-3::before { background: linear-gradient(180deg, #14d2c8, #ffd166); }
.nt-tone-4::before { background: linear-gradient(180deg, #ffd166, #f54097); }

.nt-item__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, #14d2c8, #3f26d9);
    color: #ffffff;
    box-shadow: 0 10px 22px -14px rgba(63, 38, 217, 1);
}

.nt-item__ico svg {
    width: 15px;
    height: 15px;
}

.nt-item__body {
    flex: 1 1 auto;
    min-width: 0;
}

.nt-item__name {
    margin: 0 0 3px;
    color: #101a2b;
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.45;
    word-break: break-word;
}

.nt-item__time {
    color: #67738a;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.02em;
}

.nt-item__arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(192, 4, 222, 0.1);
    color: #c004de;
    transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
}

.nt-item__arrow svg {
    width: 14px;
    height: 14px;
}

.nt-item:hover .nt-item__arrow {
    transform: translateX(3px);
    background: #c004de;
    color: #ffffff;
}

/* ---------- Buttons ---------- */
.nt-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
    padding: 12px 26px;
    border: 1px solid rgba(192, 4, 222, 0.5);
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease, background 0.3s ease;
}

.nt-btn--ghost {
    background: rgba(192, 4, 222, 0.08);
    color: #c004de;
}

.nt-btn--ghost:hover {
    background: #c004de;
    color: #ffffff;
    box-shadow: 0 16px 34px -16px rgba(192, 4, 222, 1);
    transform: translateY(-2px);
}

.nt-btn svg {
    width: 15px;
    height: 15px;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .nt-head {
        padding: 20px;
        border-radius: 20px;
    }

    .nt-title {
        font-size: 26px;
    }
}

@media (max-width: 575.98px) {
    .nt-head {
        padding: 16px;
        gap: 12px;
    }

    .nt-title {
        font-size: 22px;
    }

    .nt-sub {
        font-size: 13px;
    }

    .nt-chip {
        padding: 8px 14px;
    }

    .nt-item {
        gap: 10px;
        padding: 12px 12px;
        border-radius: 16px;
    }

    .nt-item__name {
        font-size: 13.5px;
    }

    .nt-item__arrow {
        display: none;
    }

    .nt-empty {
        padding: 40px 16px;
    }
}
</style>

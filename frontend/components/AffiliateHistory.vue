<template>
    <div class="dashboard show affiliate-history-page">
        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <div class="dashboard__main">
                    <div class="afh-section">

                        <!-- Hero -->
                        <header class="afh-hero">
                            <span class="afh-hero__glow afh-hero__glow--a"></span>
                            <span class="afh-hero__glow afh-hero__glow--b"></span>

                            <div class="afh-hero__top">
                                <button type="button" class="afh-back" @click="goBack">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M19 12H5" />
                                        <path d="m12 19-7-7 7-7" />
                                    </svg>
                                    Back
                                </button>
                                <p class="afh-hero__eyebrow">Affiliate network</p>
                            </div>

                            <div class="afh-hero__row">
                                <div class="afh-hero__info">
                                    <h1>{{ title }}</h1>
                                    <p class="afh-hero__sub">Referred members and profit for this level.</p>
                                </div>

                                <div class="afh-hero__glyph" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                            </div>
                        </header>

                        <!-- Stats -->
                        <div class="afh-stats">
                            <div class="afh-stat afh-stat--violet">
                                <span class="afh-stat__icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="afh-stat__label">Team</p>
                                    <h4>{{ teamCount }}</h4>
                                </div>
                            </div>

                            <div class="afh-stat afh-stat--mint">
                                <span class="afh-stat__icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="12" y1="1" x2="12" y2="23" />
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="afh-stat__label">Commission</p>
                                    <h4 v-if="commissionPercent !== null">{{ Number(commissionPercent).toFixed(2) }}
                                        <small>%</small></h4>
                                    <h4 v-else>All levels</h4>
                                </div>
                            </div>

                            <div class="afh-stat afh-stat--gold">
                                <span class="afh-stat__icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M15 9.5c-.6-1-1.7-1.5-3-1.5-1.7 0-3 .8-3 2s1.3 1.7 3 2 3 .8 3 2-1.3 2-3 2c-1.3 0-2.4-.5-3-1.5" />
                                        <path d="M12 6.5v11" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="afh-stat__label">Total profit</p>
                                    <h4>{{ Number(usdt || 0).toFixed(6) }} <small>USDT</small></h4>
                                </div>
                            </div>
                        </div>

                        <!-- Loading -->
                        <div class="afh-loading" v-if="loading">
                            <Loader />
                        </div>

                        <template v-else>
                            <!-- Members card -->
                            <section class="afh-card">
                                <div class="afh-card__head">
                                    <div class="afh-card__title">
                                        <span class="afh-card__icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <line x1="19" y1="5" x2="5" y2="19" />
                                                <circle cx="6.5" cy="6.5" r="2.5" />
                                                <circle cx="17.5" cy="17.5" r="2.5" />
                                            </svg>
                                        </span>
                                        <h4>Referred Members</h4>
                                    </div>
                                    <span class="afh-count">{{ level_data.length }}</span>
                                </div>

                                <!-- Filters -->
                                <div class="afh-filters">
                                    <div class="afh-field afh-field--search">
                                        <label for="afh-email">Search by email</label>
                                        <div class="afh-input">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7" />
                                                <path d="m20 20-3.5-3.5" />
                                            </svg>
                                            <input id="afh-email" type="text" :placeholder="'Search by email'"
                                                v-model="email" @input="fetchData">
                                        </div>
                                    </div>

                                    <div class="afh-field">
                                        <label for="afh-from">From date</label>
                                        <input id="afh-from" type="date" v-model="frmDate">
                                    </div>

                                    <div class="afh-field">
                                        <label for="afh-to">To date</label>
                                        <input id="afh-to" type="date" v-model="toDate" @change="fetchData">
                                    </div>
                                </div>

                                <!-- Empty -->
                                <div class="afh-empty" v-if="!level_data.length">
                                    <span class="afh-empty__icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        </svg>
                                    </span>
                                    <p>No members found</p>
                                    <span>Try another email or date range.</span>
                                </div>

                                <!-- Table -->
                                <div class="table-responsive" v-else>
                                    <table class="afh-table">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th class="text-center">Reg. Date</th>
                                                <th class="text-center">Deposit</th>
                                                <th class="text-center">Profit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(v, index) in level_data" :key="v.id">
                                                <td>
                                                    <div class="afh-member">
                                                        <span class="afh-avatar"
                                                            :class="'afh-avatar--' + (index % 5)">
                                                            {{ (v.email || '?').charAt(0).toUpperCase() }}
                                                        </span>
                                                        <div class="afh-member__meta">
                                                            <p class="afh-member__email">{{ v.email }}</p>
                                                            <div class="afh-member__tags">
                                                                <span class="afh-tag afh-tag--mid">MID {{ v.ocn_id }}</span>
                                                                <span class="afh-tag afh-tag--level">{{ levelLabel }}</span>
                                                                <span v-if="showIndex" class="afh-tag afh-tag--idx">SL.{{ index + 1 }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center afh-date">{{ formatDateTime(v.created_at) }}</td>
                                                <td class="text-center">
                                                    <span class="afh-deposit">{{ Number(v.total_deposit || 0).toFixed(2) }} USDT</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="afh-profit">{{ Number(v.profit || 0).toFixed(6) }} USDT</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot v-if="level_data.length">
                                            <tr>
                                                <td colspan="2" class="text-right"><strong>Total Deposit</strong></td>
                                                <td class="text-center"><strong>{{ totalDeposit.toFixed(2) }} USDT</strong></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </section>
                        </template>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

const props = defineProps({
    title: { type: String, default: 'Affiliate History L-1' },
    levelLabel: { type: String, default: 'Level 1' },
    endpoint: { type: String, required: true },
    showIndex: { type: Boolean, default: false },
});

const router = useRouter();
const loading = ref(false);
const email = ref('');
const frmDate = ref('');
const toDate = ref('');
const teamCount = ref(0);
const usdt = ref(0);
// Commission rate (%) of this level, straight from affiliate_setup (null = All).
const commissionPercent = ref(null);
const level_data = ref([]);

const totalDeposit = computed(() =>
    level_data.value.reduce((sum, v) => sum + Number(v.total_deposit || 0), 0)
);

const formatDateTime = (dateTimeString) => {
    const date = new Date(dateTimeString);
    return date.toISOString().slice(0, 19).replace('T', ' ');
};

const goBack = () => {
    if (window.history.length > 1) {
        router.back();
    } else {
        router.push('/dashboard/affiliate');
    }
};

const fetchData = async () => {
    try {
        loading.value = true;
        const response = await axios.get(props.endpoint, {
            params: {
                email: email.value,
                frmDate: frmDate.value,
                toDate: toDate.value
            }
        });
        teamCount.value = response.data.teamCount;
        usdt.value = response.data.usdt;
        commissionPercent.value = response.data.commission_percent ?? null;
        level_data.value = response.data.level_data || [];
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchData();
});
</script>

<style scoped>
/* ==========================================================================
   Affiliate History pages — OceanTradeAI colorful theme.
   Matches the Affiliate page: magenta (#c004de) to indigo (#3f26d9)
   on the light enterprise surface.
   ========================================================================== */

.dashboard.affiliate-history-page {
    --afh-magenta: #c004de;
    --afh-indigo: #3f26d9;
    --afh-gold: #e0aa48;
    --afh-mint: #14b88a;
    --afh-pink: #ff4d94;
    --afh-blue: #2563eb;
}

.dashboard.affiliate-history-page .afh-section {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* ---------- Hero ---------- */
.dashboard.affiliate-history-page .afh-hero {
    position: relative;
    overflow: hidden;
    padding: 20px 24px 22px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 16px;
    background: linear-gradient(135deg, #c004de 0%, #7b1fd2 48%, #3f26d9 100%);
    box-shadow: 0 22px 40px -24px rgba(192, 4, 222, 0.9);
    color: #ffffff;
}

.dashboard.affiliate-history-page .afh-hero__glow {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.dashboard.affiliate-history-page .afh-hero__glow--a {
    top: -90px;
    right: -50px;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.22), rgba(255, 255, 255, 0) 70%);
}

.dashboard.affiliate-history-page .afh-hero__glow--b {
    bottom: -110px;
    left: 30%;
    width: 230px;
    height: 230px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.13), rgba(255, 255, 255, 0) 70%);
}

.dashboard.affiliate-history-page .afh-hero__top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.dashboard.affiliate-history-page .afh-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px 6px 9px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.30);
    border-radius: 999px;
    color: #ffffff;
    font-size: 12px;
    font-weight: 500;
    line-height: 1;
    cursor: pointer;
    transition: background 0.18s ease;
}

.dashboard.affiliate-history-page .afh-back:hover {
    background: rgba(255, 255, 255, 0.28);
}

.dashboard.affiliate-history-page .afh-back svg {
    width: 14px;
    height: 14px;
}

.dashboard.affiliate-history-page .afh-hero__row {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.dashboard.affiliate-history-page .afh-hero__info {
    min-width: 0;
}

.dashboard.affiliate-history-page .afh-hero__eyebrow {
    margin: 0;
    color: rgba(255, 255, 255, 0.82);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    text-align: right;
}

.dashboard.affiliate-history-page .afh-hero h1 {
    margin: 0;
    color: #ffffff;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.15;
}

.dashboard.affiliate-history-page .afh-hero__sub {
    margin: 8px 0 0;
    color: rgba(255, 255, 255, 0.82);
    font-size: 12.5px;
}

.dashboard.affiliate-history-page .afh-hero__glyph {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 64px;
    height: 64px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 18px;
    color: #ffffff;
}

.dashboard.affiliate-history-page .afh-hero__glyph svg {
    width: 30px;
    height: 30px;
}

/* ---------- Stats ---------- */
.dashboard.affiliate-history-page .afh-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.dashboard.affiliate-history-page .afh-stat {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    background: var(--ds-surface);
    border: 1px solid var(--ds-border);
    border-radius: 14px;
    box-shadow: var(--ds-shadow-sm);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.dashboard.affiliate-history-page .afh-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 28px -20px rgba(192, 4, 222, 0.7);
}

.dashboard.affiliate-history-page .afh-stat__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex: 0 0 auto;
    border-radius: 12px;
    color: #ffffff;
}

.dashboard.affiliate-history-page .afh-stat__icon svg {
    width: 20px;
    height: 20px;
}

.dashboard.affiliate-history-page .afh-stat--violet .afh-stat__icon {
    background: linear-gradient(135deg, #c004de, #7b1fd2);
    box-shadow: 0 10px 20px -12px rgba(192, 4, 222, 0.95);
}

.dashboard.affiliate-history-page .afh-stat--gold .afh-stat__icon {
    background: linear-gradient(135deg, #ffd07a, #e0aa48);
    box-shadow: 0 10px 20px -12px rgba(224, 170, 72, 0.95);
}

.dashboard.affiliate-history-page .afh-stat--mint .afh-stat__icon {
    background: linear-gradient(135deg, #34e0b0, #14b88a);
    box-shadow: 0 10px 20px -12px rgba(20, 184, 138, 0.95);
}

.dashboard.affiliate-history-page .afh-stat__label {
    margin: 0 0 3px;
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.dashboard.affiliate-history-page .afh-stat h4 {
    margin: 0;
    color: var(--ds-text);
    font-size: 24px;
    font-weight: 700;
    line-height: 1.1;
}

.dashboard.affiliate-history-page .afh-stat h4 small {
    margin-left: 3px;
    color: var(--ds-text-muted);
    font-size: 12px;
    font-weight: 600;
}

/* ---------- Loading ---------- */
.dashboard.affiliate-history-page .afh-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 40vh;
}

/* ---------- Card ---------- */
.dashboard.affiliate-history-page .afh-card {
    overflow: hidden;
    background: var(--ds-surface);
    border: 1px solid var(--ds-border);
    border-radius: 14px;
    box-shadow: var(--ds-shadow-sm);
}

.dashboard.affiliate-history-page .afh-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 14px 18px;
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
    border-bottom: 1px solid var(--ds-border);
}

.dashboard.affiliate-history-page .afh-card__title {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.dashboard.affiliate-history-page .afh-card__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex: 0 0 auto;
    border-radius: 10px;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    color: #ffffff;
    box-shadow: 0 10px 20px -12px rgba(192, 4, 222, 0.95);
}

.dashboard.affiliate-history-page .afh-card__icon svg {
    width: 17px;
    height: 17px;
}

.dashboard.affiliate-history-page .afh-card__head h4 {
    margin: 0;
    color: var(--ds-text);
    font-size: 15px;
    font-weight: 600;
}

.dashboard.affiliate-history-page .afh-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 26px;
    height: 22px;
    padding: 0 9px;
    border-radius: 999px;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
}

/* ---------- Filters ---------- */
.dashboard.affiliate-history-page .afh-filters {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr) minmax(0, 1fr);
    gap: 12px;
    padding: 16px 18px;
    border-bottom: 1px solid var(--ds-border);
    background: var(--ds-surface-2);
}

.dashboard.affiliate-history-page .afh-field {
    min-width: 0;
}

.dashboard.affiliate-history-page .afh-field label {
    display: block;
    margin-bottom: 6px;
    color: var(--ds-text-secondary);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.dashboard.affiliate-history-page .afh-field input {
    width: 100%;
    height: 40px;
    padding: 8px 12px;
    background: #ffffff;
    border: 1px solid var(--ds-border-strong);
    border-radius: 9px;
    color: var(--ds-text);
    font-size: 12.5px;
    outline: none;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
}

.dashboard.affiliate-history-page .afh-field input::placeholder {
    color: var(--ds-text-muted);
}

.dashboard.affiliate-history-page .afh-field input:focus {
    border-color: var(--afh-magenta);
    box-shadow: 0 0 0 3px rgba(192, 4, 222, 0.12);
}

.dashboard.affiliate-history-page .afh-input {
    position: relative;
}

.dashboard.affiliate-history-page .afh-input svg {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--ds-text-muted);
    pointer-events: none;
}

.dashboard.affiliate-history-page .afh-input input {
    padding-left: 34px;
}

/* ---------- Table ---------- */
.dashboard.affiliate-history-page .afh-table {
    width: 100%;
    min-width: 560px;
    border-collapse: collapse;
}

.dashboard.affiliate-history-page .afh-table thead th {
    padding: 11px 18px;
    background: var(--ds-surface-2);
    border-bottom: 1px solid var(--ds-border);
    color: var(--ds-text-muted);
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    white-space: nowrap;
}

.dashboard.affiliate-history-page .afh-table tbody td {
    padding: 12px 18px;
    border-bottom: 1px solid var(--ds-border);
    color: var(--ds-text);
    font-size: 12.5px;
    vertical-align: middle;
}

.dashboard.affiliate-history-page .afh-table tbody tr:last-child td {
    border-bottom: 0;
}

.dashboard.affiliate-history-page .afh-table tbody tr {
    transition: background 0.18s ease;
}

.dashboard.affiliate-history-page .afh-table tbody tr:hover {
    background: rgba(192, 4, 222, 0.04);
}

.dashboard.affiliate-history-page .afh-table .text-center {
    text-align: center;
}

.dashboard.affiliate-history-page .afh-member {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.dashboard.affiliate-history-page .afh-avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex: 0 0 auto;
    border-radius: 50%;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    background: linear-gradient(135deg, #c004de, #3f26d9);
}

.dashboard.affiliate-history-page .afh-avatar--0 { background: linear-gradient(135deg, #c004de, #3f26d9); }
.dashboard.affiliate-history-page .afh-avatar--1 { background: linear-gradient(135deg, #ff4d94, #ff8a3d); }
.dashboard.affiliate-history-page .afh-avatar--2 { background: linear-gradient(135deg, #14b88a, #2563eb); }
.dashboard.affiliate-history-page .afh-avatar--3 { background: linear-gradient(135deg, #e0aa48, #f4633a); }
.dashboard.affiliate-history-page .afh-avatar--4 { background: linear-gradient(135deg, #7b1fd2, #2563eb); }

.dashboard.affiliate-history-page .afh-member__meta {
    min-width: 0;
}

.dashboard.affiliate-history-page .afh-member__email {
    margin: 0 0 4px;
    color: var(--ds-text);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.dashboard.affiliate-history-page .afh-member__tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.dashboard.affiliate-history-page .afh-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 600;
    line-height: 1.5;
    white-space: nowrap;
}

.dashboard.affiliate-history-page .afh-tag--mid {
    background: var(--ds-surface-3);
    border: 1px solid var(--ds-border);
    color: var(--ds-text-secondary);
}

.dashboard.affiliate-history-page .afh-tag--level {
    background: rgba(192, 4, 222, 0.09);
    border: 1px solid rgba(192, 4, 222, 0.22);
    color: #a31cc0;
}

.dashboard.affiliate-history-page .afh-tag--idx {
    background: rgba(224, 170, 72, 0.14);
    border: 1px solid rgba(224, 170, 72, 0.34);
    color: #96671a;
}

.dashboard.affiliate-history-page .afh-date {
    color: var(--ds-text-secondary) !important;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.dashboard.affiliate-history-page .afh-deposit {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.10);
    border: 1px solid rgba(37, 99, 235, 0.28);
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.dashboard.affiliate-history-page .afh-profit {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(20, 184, 138, 0.12);
    border: 1px solid rgba(20, 184, 138, 0.28);
    color: #0d8a67;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

/* ---------- Empty ---------- */
.dashboard.affiliate-history-page .afh-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    padding: 44px 18px;
    text-align: center;
}

.dashboard.affiliate-history-page .afh-empty__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 54px;
    height: 54px;
    margin-bottom: 8px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(192, 4, 222, 0.14), rgba(63, 38, 217, 0.14));
    border: 1px solid rgba(192, 4, 222, 0.20);
    color: #b01ad0;
}

.dashboard.affiliate-history-page .afh-empty__icon svg {
    width: 25px;
    height: 25px;
}

.dashboard.affiliate-history-page .afh-empty p {
    margin: 0;
    color: var(--ds-text);
    font-size: 14px;
    font-weight: 600;
}

.dashboard.affiliate-history-page .afh-empty span {
    color: var(--ds-text-muted);
    font-size: 12px;
}

/* ---------- Responsive ---------- */
@media (max-width: 767.98px) {
    .dashboard.affiliate-history-page .afh-filters {
        grid-template-columns: minmax(0, 1fr);
    }

    .dashboard.affiliate-history-page .afh-stats {
        grid-template-columns: minmax(0, 1fr);
    }

    .dashboard.affiliate-history-page .afh-hero__glyph {
        display: none;
    }
}

@media (max-width: 575.98px) {
    .dashboard.affiliate-history-page .afh-hero {
        padding: 16px;
    }

    .dashboard.affiliate-history-page .afh-hero h1 {
        font-size: 22px;
    }

    .dashboard.affiliate-history-page .afh-stat {
        padding: 12px;
        gap: 10px;
    }

    .dashboard.affiliate-history-page .afh-stat h4 {
        font-size: 19px;
    }

    .dashboard.affiliate-history-page .afh-table thead th,
    .dashboard.affiliate-history-page .afh-table tbody td {
        padding: 10px 12px;
    }
}
</style>

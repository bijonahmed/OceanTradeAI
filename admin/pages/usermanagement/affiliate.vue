<template>
    <title>Affiliate Report</title>
    <div class="content-wrapper affi-page">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row align-items-center mb-2">
                    <div class="col-sm-6">
                        <p>Affiliate Report</p>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <LazyNuxtLink to="/admin/dashboard">Dashboard</LazyNuxtLink>
                            </li>
                            <li class="breadcrumb-item active">Affiliate Report</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content affi-content">
            <div class="container-fluid">
                <div class="affi-search">
                    <label for="affiEmail" class="affi-label">User email</label>
                    <div class="input-group affi-search__input">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                        <input id="affiEmail" type="email" class="form-control"
                            placeholder="user@example.com" v-model="searchQuery"
                            @keyup.enter="filterData()" />
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" @click="filterData()">
                                <i class="fas fa-chart-bar mr-1"></i>View history
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============ error ============ -->
                <div class="alert alert-danger no-print" v-if="errorMsg">
                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ errorMsg }}
                </div>

                <!-- ============ loading ============ -->
                <div class="card affi-state-card" v-if="loading">
                    <div class="card-body text-center affi-loading">
                        <Loader />
                        <p class="text-muted mb-0 mt-2">Loading level wise history&hellip;</p>
                    </div>
                </div>

                <!-- ============ idle ============ -->
                <div class="card affi-state-card" v-else-if="!searched && !errorMsg">
                    <div class="card-body affi-empty">
                        <span class="affi-empty-icon"><i class="fas fa-user-friends"></i></span>
                        <h5>Level wise affiliate history</h5>
                        <p class="text-muted mb-0">
                            Enter a user email above and press <b>View history</b>. Every level of their referral
                            tree becomes a card — click one to open that level's member history in the box on
                            the right.
                        </p>
                    </div>
                </div>

                <!-- ============ results ============ -->
                <template v-if="searched && !loading">

                    <!-- identity + KPI -->
                    <div class="row">
                        <div class="col-lg-4 col-md-12 mb-2">
                            <div class="affi-identity">
                                <div class="affi-identity-body">
                                    <div class="affi-avatar">{{ userInitials }}</div>
                                    <div class="affi-meta">
                                        <h5>{{ searchedUser.name || "—" }}</h5>
                                        <p>{{ searchedUser.email }}</p>
                                        <span class="affi-userid">User ID #{{ searchedUser.id }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8 col-md-12 mb-2">
                            <div class="row">
                                <div class="col-6 col-xl-3 mb-3 mb-xl-0" v-for="stat in statTiles" :key="stat.label">
                                    <div class="affi-stat">
                                        <span class="affi-stat-icon" :style="{ background: stat.color }">
                                            <i :class="'fas ' + stat.icon"></i>
                                        </span>
                                        <div class="affi-stat-body">
                                            <span class="affi-stat-label">{{ stat.label }}</span>
                                            <span class="affi-stat-value">{{ stat.value }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== left: level cards / right: native history box ===== -->
                    <div class="row">

                        <!-- ---------- level cards ---------- -->
                        <div class="col-lg-5 col-xl-4 col-md-12 mb-2">
                            <div class="card affi-levels-card">
                                <div class="card-header affi-card-header">
                                    <div class="card-title affi-card-title">
                                        <i class="fas fa-layer-group text-primary"></i>
                                        Levels &mdash; click a card
                                    </div>
                                    <div class="card-tools">
                                        <span class="badge bg-primary">{{ levels.length }} levels</span>
                                    </div>
                                </div>
                                <div class="card-body">

                                    <div class="affi-level-grid">
                                        <button type="button" class="affi-level-card"
                                            v-for="lvl in levels" :key="'card-' + lvl.level"
                                            :class="{
                                                'is-active': selectedLevel === Number(lvl.level),
                                                'is-empty': !Number(lvl.count),
                                            }"
                                            @click="selectLevel(Number(lvl.level))">
                                            <span class="affi-level-card__head">
                                                <span class="affi-level-card__icon"
                                                    :style="iconStyle(lvl.level)">
                                                    <i class="fas fa-users"></i>
                                                </span>
                                                <span class="affi-level-card__value">
                                                    {{ Number(lvl.commission || 0).toFixed(2) }}%
                                                </span>
                                            </span>
                                            <span class="affi-level-card__body">
                                                <span class="affi-level-card__label">{{ lvl.name }}</span>
                                                <span class="affi-level-card__count">{{ lvl.count || 0 }}</span>
                                                <span class="affi-level-card__hint">
                                                    <template v-if="selectedLevel === Number(lvl.level)">
                                                        <i class="fas fa-check"></i>Selected
                                                    </template>
                                                    <template v-else>
                                                        {{ Number(lvl.count) ? "View history" : "No members" }}
                                                        <i class="fas fa-arrow-right"></i>
                                                    </template>
                                                </span>
                                            </span>
                                        </button>
                                    </div>

                                    <div class="affi-share" v-if="total > 0">
                                        <div class="affi-share-bar">
                                            <span v-for="lvl in levelsWithMembers" :key="'bar-' + lvl.level"
                                                :style="{ width: sharePct(lvl.count), background: levelColor(lvl.level) }"
                                                :title="lvl.name + ': ' + lvl.count"></span>
                                        </div>
                                        <div class="affi-share-legend">
                                            <span v-for="lvl in levelsWithMembers" :key="'leg-' + lvl.level">
                                                <i class="dot" :style="{ background: levelColor(lvl.level) }"></i>
                                                {{ lvl.name }} ({{ lvl.count }})
                                            </span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- ---------- native history box (right side) ---------- -->
                        <div class="col-lg-7 col-xl-8 col-md-12 mb-2">
                            <div class="card affi-panel" ref="historyRef">

                                <!-- custom header — not the stock AdminLTE card-header -->
                                <div class="affi-panel__head">
                                    <div class="affi-panel__head-title">
                                        <span class="affi-panel__head-icon"><i class="fas fa-history"></i></span>
                                        <div class="affi-panel__head-text">
                                            <h5 class="mb-0">{{ historyTitle }}</h5>
                                            <span class="affi-panel__head-sub">{{ panelSubtitle }}</span>
                                        </div>
                                    </div>
                                    <div class="affi-panel__head-actions no-print">
                                        <span class="affi-panel__chip" v-if="selectedLevel === null">
                                            <i class="fas fa-layer-group mr-1"></i>{{ levels.length }} levels
                                        </span>
                                        <button v-else type="button" class="affi-panel__btn"
                                            @click="selectLevel(null)">
                                            <i class="fas fa-th mr-1"></i>All levels
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body affi-panel__body">
                                    <!-- normal table — one row per member, level shown in column 1 -->
                                    <div class="table-responsive" v-if="tableRows.length">
                                        <table class="table affi-table m-0">
                                            <thead>
                                                <tr>
                                                    <th class="affi-col-level">Level</th>
                                                    <th class="affi-col-rank">#</th>
                                                    <th>Member</th>
                                                    <th>Registered</th>
                                                     <th>Total Trade</th>
                                                    <th class="text-right">Total Deposit</th>
                                                    <th class="text-right">Total Trade Commission Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="row in tableRows" :key="row.key">
                                                    <td>
                                                        <span class="affi-level-pill"
                                                            :style="{ background: levelColor(row.level) }">L{{ row.level }}</span>
                                                    </td>
                                                    <td class="text-muted">{{ row.index }}</td>
                                                    <td>
                                                        <div class="affi-member">
                                                            <span class="affi-member-avatar"
                                                                :style="{ background: levelColor(row.level) }">
                                                                {{ avatarInitials(row.member.name || row.member.email) }}
                                                            </span>
                                                            <div class="affi-member-meta">
                                                                <p class="affi-member-name">{{ row.member.name }}</p>
                                                                <span class="affi-member-email">{{ row.member.email }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ formatDate(row.member.created_at) }}</td>
                                                    <td>{{ Number(row.member.total_trades || 0) }}</td>
                                                    <td class="text-right">${{ formatMoney(row.member.total_deposit || 0) }}</td>
                                                    <td class="text-right">
                                                        <span class="badge bg-primary">
                                                            ${{ formatMoney(row.member.total_profit_commission || 0) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ============ level wise trade history ============ -->
                    <div class="card affi-trades">
                        <div class="affi-panel__head">
                            <div class="affi-panel__head-title">
                                <span class="affi-panel__head-icon"><i class="fas fa-exchange-alt"></i></span>
                                <div class="affi-panel__head-text">
                                    <h5 class="mb-0">Level wise trade history</h5>
                                    <span class="affi-panel__head-sub">
                                        {{ tradeTotalRecords }} trade{{ tradeTotalRecords === 1 ? "" : "s" }}
                                        &middot; Total profit commission
                                        <span class="affi-trades__total">${{ formatMoney(totalProfitCommission) }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="affi-panel__head-actions no-print">
                                <span class="affi-panel__chip">
                                    <i class="fas fa-filter mr-1"></i>{{ activeTradeFilterLabel }}
                                </span>
                            </div>
                        </div>

                        <!-- ---------- filters: search + level 1-10 + date range ---------- -->
                        <div class="affi-trades__filters no-print">
                            <div class="row align-items-end">
                                <div class="col-xl-3 col-lg-6 col-md-6 col-12 mb-2">
                                    <label class="affi-label" for="affiTradeSearch">Search user or trade</label>
                                    <input id="affiTradeSearch" type="text" class="form-control"
                                        v-model.trim="tradeSearch"
                                        placeholder="Email, username, user ID, trade ID"
                                        @keyup.enter="loadTradeHistory(1)" />
                                </div>

                                <div class="col-xl-2 col-lg-6 col-md-6 col-12 mb-2">
                                    <label class="affi-label" for="affiLevelFilter">Affiliate level</label>
                                    <select id="affiLevelFilter" class="form-control" v-model="tradeLevelFilter"
                                        @change="onTradeLevelChange">
                                        <option value="">All levels</option>
                                        <option v-for="lvl in levelSummary" :key="'lvl-opt-' + lvl.level"
                                            :value="String(lvl.level)">
                                            Level {{ lvl.level }} ({{ lvl.count }})
                                        </option>
                                    </select>
                                </div>

                                <div class="col-xl-2 col-lg-4 col-md-6 col-12 mb-2">
                                    <label class="affi-label" for="affiFromDate">From date</label>
                                    <input id="affiFromDate" type="date" class="form-control"
                                        v-model="tradeStartDate" />
                                </div>

                                <div class="col-xl-2 col-lg-4 col-md-6 col-12 mb-2">
                                    <label class="affi-label" for="affiToDate">To date</label>
                                    <input id="affiToDate" type="date" class="form-control" v-model="tradeEndDate" />
                                </div>

                                <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-2">
                                    <div class="affi-trades__actions">
                                        <button type="button" class="btn btn-primary affi-trades__btn"
                                            @click="loadTradeHistory(1)">
                                            <i class="fas fa-search mr-1"></i>Apply
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary affi-trades__btn"
                                            @click="resetTradeFilters">
                                            <i class="fas fa-undo mr-1"></i>Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ---------- states ---------- -->
                        <div class="card-body affi-trades__body">
                            <div class="affi-loading" v-if="tradeLoading">
                                <Loader />
                                <p class="text-muted mb-0 mt-2">Loading trade history&hellip;</p>
                            </div>

                            <div class="alert alert-danger m-3" v-else-if="tradeError">
                                <i class="fas fa-exclamation-triangle mr-1"></i>{{ tradeError }}
                            </div>

                            <!-- ---------- table ---------- -->
                            <div class="table-responsive" v-else-if="tradeHistory.length">
                                <table class="table affi-table affi-trades__table m-0">
                                    <thead>
                                        <tr>
                                            <th>Trade ID</th>
                                            <th>ID</th>
                                            <th>User</th>
                                            <th>Pair</th>
                                            <th class="text-right">Amount</th>
                                            <th>Duration</th>
                                            <th class="text-right">Profit %</th>
                                            <th class="text-right">Profit</th>
                                            <th class="text-center">Level</th>
                                            <th class="text-right">Commission %</th>
                                            <th class="text-right">Profit Commission</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="row in tradeHistory" :key="'trade-' + row.id">
                                            <td><span class="affi-trade-id">{{ row.trade_id }}</span></td>
                                            <td class="text-muted">{{ row.trader_id }}</td>
                                            <td>{{ row.trader_name || row.trader_email || '—' }}</td>
                                            <td><span class="affi-trade-pair">{{ row.trade_pair }}</span></td>
                                            <td class="text-right">${{ formatMoney(row.trade_amount) }}</td>
                                            <td>{{ row.trade_duration }}</td>
                                            <td class="text-right">{{ formatPercent(row.profit_percent) }}</td>
                                            <td class="text-right">${{ formatMoney(row.profit_amount) }}</td>
                                            <td class="text-center">
                                                <span class="affi-level-pill"
                                                    :style="{ background: levelColor(row.level || 1) }">
                                                    {{ row.level ? "L" + row.level : "—" }}
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <span class="badge bg-primary">
                                                    {{ formatPercent(row.commission_percent) }}
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <span class="affi-money">${{ formatMoney(row.profit_commission) }}</span>
                                            </td>
                                            <td>{{ row.status_label || '—' }}</td>
                                            <td class="text-muted">{{ row.trade_date }}</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="10" class="text-right">Total Profit Commission</th>
                                            <th class="text-right">
                                                <span class="affi-money affi-money--total">
                                                    ${{ formatMoney(totalProfitCommission) }}
                                                </span>
                                            </th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <!-- ---------- empty ---------- -->
                            <div class="affi-empty affi-empty--sm" v-else>
                                <span class="affi-empty-icon"><i class="fas fa-inbox"></i></span>
                                <h5>No matching trades</h5>
                                <p class="text-muted mb-0">
                                    No trade was found in this user's downline (up to 10 affiliate levels)
                                    <template v-if="tradeLevelFilter"> for Level {{ tradeLevelFilter }}</template>
                                    <template v-if="tradeStartDate || tradeEndDate">
                                        between {{ tradeStartDate || "…" }} and {{ tradeEndDate || "…" }}
                                    </template>.
                                </p>
                            </div>
                        </div>

                        <!-- ---------- totals + pagination ---------- -->
                        <div class="card-footer affi-trades__foot no-print"
                            v-if="!tradeLoading && !tradeError && tradeTotalRecords > 0">
                            <span class="affi-trades__count">
                                Showing {{ tradeFrom }}&ndash;{{ tradeTo }} of {{ tradeTotalRecords }} trades
                                &middot; Profit commission
                                <span class="affi-money">${{ formatMoney(totalProfitCommission) }}</span>
                            </span>

                            <nav class="affi-pagination" aria-label="Trade history pages">
                                <button type="button" class="affi-pagination__btn" :disabled="tradePage <= 1"
                                    @click="loadTradeHistory(tradePage - 1)" aria-label="Previous page">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button type="button" class="affi-pagination__btn"
                                    v-for="pageNumber in tradeDisplayedPages" :key="'tpage-' + pageNumber"
                                    :class="{ 'is-active': pageNumber === tradePage }"
                                    @click="loadTradeHistory(pageNumber)">
                                    {{ pageNumber }}
                                </button>
                                <button type="button" class="affi-pagination__btn"
                                    :disabled="tradePage >= tradeTotalPages"
                                    @click="loadTradeHistory(tradePage + 1)" aria-label="Next page">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </nav>
                        </div>
                    </div>

                </template>

            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted } from "vue";
import axios from "axios";

definePageMeta({
    middleware: "is-logged-out",
    title: "Affiliate Report",
});

const router = useRouter();

const loading = ref(false);
const searchQuery = ref("");
const errorMsg = ref("");
const searched = ref(false);

const total = ref(0);
const levels = ref([]);
const searchedUser = ref({ id: "", name: "", email: "" });

// ---- Level wise trade history (trades where this user is an inviter) ----
const TRADE_PAGE_SIZE = 10;
const tradeHistory = ref([]);
const tradeLoading = ref(false);
const tradeError = ref("");
const tradePage = ref(1);
const tradeTotalPages = ref(0);
const tradeTotalRecords = ref(0);
const totalProfitCommission = ref(0);
const levelSummary = ref([]);
const tradeLevelFilter = ref("");
const tradeStartDate = ref("");
const tradeEndDate = ref("");
const tradeSearch = ref("");

// Level card the user clicked — null means "show every level".
const selectedLevel = ref(null);
const historyRef = ref(null);

// Accent colour per level, reused for pills, avatars, icons and the share bar.
const LEVEL_COLORS = [
    "#4f46e5", "#0891b2", "#059669", "#d97706", "#db2777",
    "#7c3aed", "#0ea5e9", "#16a34a", "#ea580c", "#9333ea",
    "#0f766e", "#be123c",
];

const levelColor = (level) => LEVEL_COLORS[(Number(level) - 1) % LEVEL_COLORS.length];

// Tinted icon tile on each level card — background only, no coloured border.
const iconStyle = (level) => {
    const color = levelColor(level);
    return {
        background: color + "1f",
        color: color,
    };
};

const levelsWithMembers = computed(() => levels.value.filter((lvl) => Number(lvl.count) > 0));
const levelsEmpty = computed(() => levels.value.filter((lvl) => !Number(lvl.count)));
const levelOneCount = computed(() => Number(levels.value[0]?.count || 0));
const deepestLevel = computed(() => {
    const list = levelsWithMembers.value;
    return list.length ? list[list.length - 1].level : "—";
});

// Which level histories are rendered in the right side box: a single level
// when one card was clicked, otherwise every level that actually has members.
const visibleLevels = computed(() => {
    if (selectedLevel.value === null) {
        return levelsWithMembers.value;
    }
    return levels.value.filter((lvl) => Number(lvl.level) === Number(selectedLevel.value));
});

// Flat list of members for the right side table — one row per member,
// grouped by level (the # restarts at 1 inside every level).
const tableRows = computed(() => {
    const rows = [];
    visibleLevels.value.forEach((lvl) => {
        const commission = Number(lvl.commission || 0);
        (Array.isArray(lvl.members) ? lvl.members : []).forEach((member, index) => {
            rows.push({
                key: lvl.level + "-" + member.id,
                level: Number(lvl.level),
                levelName: lvl.name,
                commission: commission,
                index: index + 1,
                member: member,
            });
        });
    });
    return rows;
});

const historyTitle = computed(() => {
    if (selectedLevel.value === null) {
        return "Level wise history";
    }
    const lvl = levels.value.find((l) => Number(l.level) === Number(selectedLevel.value));
    return (lvl ? lvl.name : "Level " + selectedLevel.value) + " — history";
});

// Small line under the panel title.
const panelSubtitle = computed(() => {
    if (selectedLevel.value === null) {
        const active = levelsWithMembers.value.length;
        return (
            total.value +
            " total member" + (total.value === 1 ? "" : "s") +
            " · " + active + " active level" + (active === 1 ? "" : "s")
        );
    }
    const lvl = levels.value.find((l) => Number(l.level) === Number(selectedLevel.value));
    if (!lvl) return "";
    const count = Number(lvl.count || 0);
    return (
        count + " member" + (count === 1 ? "" : "s") +
        " · Trade Profit Comm. " + Number(lvl.commission || 0).toFixed(2) + "%"
    );
});

const userInitials = computed(() => avatarInitials(searchedUser.value.name || searchedUser.value.email));

const statTiles = computed(() => [
    {
        label: "Total members",
        value: total.value,
        icon: "fa-users",
        color: "linear-gradient(135deg, #4f46e5 0%, #2563eb 100%)",
    },
    {
        label: "Level 1 members",
        value: levelOneCount.value,
        icon: "fa-user-plus",
        color: "linear-gradient(135deg, #0891b2 0%, #06b6d4 100%)",
    },
    {
        label: "Deepest level",
        value: deepestLevel.value,
        icon: "fa-layer-group",
        color: "linear-gradient(135deg, #059669 0%, #10b981 100%)",
    },
    {
        label: "Active levels",
        value: levelsWithMembers.value.length + "/" + levels.value.length,
        icon: "fa-signal",
        color: "linear-gradient(135deg, #d97706 0%, #f59e0b 100%)",
    },
]);

function avatarInitials(name) {
    if (!name) return "?";
    const parts = String(name).trim().split(/\s+/);
    const first = parts[0]?.charAt(0) || "";
    const last = parts.length > 1 ? parts[parts.length - 1].charAt(0) : "";
    return (first + last).toUpperCase() || "?";
}

const sharePct = (count) => (total.value ? ((Number(count) / total.value) * 100).toFixed(1) + "%" : "0%");

const formatDate = (dateString) => {
    if (!dateString) return "—";
    const date = new Date(dateString);
    if (Number.isNaN(date.getTime())) return "—";
    return date.toLocaleString("en-US", {
        year: "numeric",
        month: "2-digit",
        day: "2-digit",
        hour12: false,
    });
};

/* ==========================================================
   LEVEL WISE TRADE HISTORY
   Trades where the selected user matches one of the ten
   lv1..lv10 inviter columns, with that level's commission.
   ========================================================== */

const tradeFrom = computed(() =>
    tradeTotalRecords.value ? (tradePage.value - 1) * TRADE_PAGE_SIZE + 1 : 0
);

const tradeTo = computed(() =>
    Math.min(tradePage.value * TRADE_PAGE_SIZE, tradeTotalRecords.value)
);

// Page numbers around the current one (same behaviour as the other lists).
const tradeDisplayedPages = computed(() => {
    const maxDisplayedPages = 10;
    const startPage = Math.max(1, tradePage.value - Math.floor(maxDisplayedPages / 2));
    const endPage = Math.min(tradeTotalPages.value, startPage + maxDisplayedPages - 1);
    return Array.from({ length: Math.max(0, endPage - startPage + 1) }, (_, i) => startPage + i);
});

const activeTradeFilterLabel = computed(() => {
    const parts = [];
    if (tradeSearch.value) {
        parts.push("Search: " + tradeSearch.value);
    }
    if (tradeLevelFilter.value) {
        parts.push("Level " + tradeLevelFilter.value);
    }
    if (tradeStartDate.value || tradeEndDate.value) {
        parts.push((tradeStartDate.value || "…") + " → " + (tradeEndDate.value || "…"));
    }
    return parts.length ? parts.join(" · ") : "All levels · all dates";
});

const formatMoney = (value) =>
    Number(value || 0).toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 6,
    });

const formatPercent = (value) => Number(value || 0).toFixed(2) + "%";

// Level wise trade history of the user currently on screen.
const loadTradeHistory = async (page = 1) => {
    if (!searchedUser.value.id) {
        return;
    }

    try {
        tradeLoading.value = true;
        tradeError.value = "";

        const params = {
            user_id: searchedUser.value.id,
            page: page,
            pageSize: TRADE_PAGE_SIZE,
        };
        if (tradeLevelFilter.value) params.level = tradeLevelFilter.value;
        if (tradeStartDate.value) params.start_date = tradeStartDate.value;
        if (tradeEndDate.value) params.end_date = tradeEndDate.value;
        if (tradeSearch.value) params.search = tradeSearch.value;

        const response = await axios.get(`/user/levelTradeHistory`, { params: params });

        tradeHistory.value = Array.isArray(response.data.data) ? response.data.data : [];
        tradePage.value = Number(response.data.current_page || 1);
        tradeTotalPages.value = Number(response.data.total_pages || 0);
        tradeTotalRecords.value = Number(response.data.total_records || 0);
        totalProfitCommission.value = Number(response.data.total_profit_commission || 0);
        levelSummary.value = Array.isArray(response.data.levels) ? response.data.levels : [];
    } catch (error) {
        console.error("Error fetching trade history:", error);
        tradeHistory.value = [];
        tradeTotalPages.value = 0;
        tradeTotalRecords.value = 0;
        totalProfitCommission.value = 0;
        tradeError.value =
            (error.response && error.response.data && error.response.data.message) ||
            "Could not load the level wise trade history. Please try again.";
    } finally {
        tradeLoading.value = false;
    }
};

const resetTradeFilters = () => {
    tradeSearch.value = "";
    tradeLevelFilter.value = "";
    tradeStartDate.value = "";
    tradeEndDate.value = "";
    loadTradeHistory(1);
};

// Keeps the model in sync no matter which change handler runs first.
const onTradeLevelChange = (event) => {
    tradeLevelFilter.value = event.target.value;
    loadTradeHistory(1);
};

const resetTradeHistory = () => {
    tradeHistory.value = [];
    tradeLoading.value = false;
    tradeError.value = "";
    tradePage.value = 1;
    tradeTotalPages.value = 0;
    tradeTotalRecords.value = 0;
    totalProfitCommission.value = 0;
    levelSummary.value = [];
    tradeSearch.value = "";
    tradeLevelFilter.value = "";
    tradeStartDate.value = "";
    tradeEndDate.value = "";
};

// Click a level card: select it (clicking the active one again clears the
// filter) and bring the right side history box into view.
const selectLevel = (level) => {
    if (level === null) {
        selectedLevel.value = null;
        return;
    }

    selectedLevel.value =
        selectedLevel.value === Number(level) ? null : Number(level);

    if (selectedLevel.value !== null) {
        nextTick(() => {
            const target = historyRef.value;
            if (target && target.scrollIntoView) {
                target.scrollIntoView({ behavior: "smooth", block: "nearest" });
            }
        });
    }
};

const filterData = async () => {
    errorMsg.value = "";
    selectedLevel.value = null;

    const email = (searchQuery.value || "").trim();
    if (!email) {
        searched.value = false;
        levels.value = [];
        total.value = 0;
        resetTradeHistory();
        errorMsg.value = "Enter a user email to see the level wise affiliate history.";
        return;
    }

    try {
        loading.value = true;
        const response = await axios.get(`/user/checkLevelHistorys`, {
            params: { email: email },
        });

        levels.value = Array.isArray(response.data.levels) ? response.data.levels : [];
        total.value = Number(response.data.total || 0);
        searchedUser.value = response.data.user || { id: "", name: "", email: email };
        searched.value = true;

        // Level wise trade history of the user that was just loaded.
        resetTradeHistory();
        loadTradeHistory(1);
    } catch (error) {
        console.error("Error fetching data:", error);
        searched.value = false;
        levels.value = [];
        total.value = 0;
        resetTradeHistory();

        if (error.response && error.response.status === 422 && error.response.data.errors) {
            errorMsg.value = Object.values(error.response.data.errors).flat().join(" ");
        } else if (error.response && error.response.status === 404) {
            errorMsg.value = error.response.data.message || "No user found for this email.";
        } else {
            errorMsg.value = "Could not load the affiliate history. Please try again.";
        }
    } finally {
        loading.value = false;
    }
};

const refresh = () => filterData();

const reset = () => {
    searchQuery.value = "";
    errorMsg.value = "";
    searched.value = false;
    levels.value = [];
    total.value = 0;
    selectedLevel.value = null;
    searchedUser.value = { id: "", name: "", email: "" };
    resetTradeHistory();
};

const printPage = () => window.print();

onMounted(() => {
    // Supports links such as /usermanagement/affiliate?email=user@domain.com
    const presetEmail = router.currentRoute.value.query.email;
    if (presetEmail) {
        searchQuery.value = presetEmail;
        filterData();
    }
});
</script>

<style>
/* ==========================================================
   Affiliate Report — whole page is 13px, normal weight.
   ========================================================== */
.affi-page {
    font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    font-size: 13px;
    line-height: 1.45;
    color: var(--ink-soft);
}

.affi-page *,
.affi-page *::before,
.affi-page *::after {
    font-size: 13px !important;
}

.affi-page *:not(i) {
    font-weight: 400 !important;
}

/* Keep Font Awesome icons working: they need their font weight and family. */
.affi-page i.fas,
.affi-page i.fas::before,
.affi-page i.fa,
.affi-page i.fa::before {
    font-family: "Font Awesome 5 Free" !important;
    font-weight: 900 !important;
}

.affi-page i.far,
.affi-page i.far::before {
    font-family: "Font Awesome 5 Free" !important;
    font-weight: 400 !important;
}

.affi-page i.fab,
.affi-page i.fab::before {
    font-family: "Font Awesome 5 Brands" !important;
    font-weight: 400 !important;
}

/* ---------- page shell — no extra top / bottom padding ---------- */
.affi-page .content-header {
    padding: 6px 0.5rem 0;
}

.affi-page .content-header p {
    border-left: 0;
    padding-left: 0;
    margin: 0;
    color: var(--ink);
}

.affi-page .breadcrumb {
    padding: 0;
    margin: 0;
}

.affi-page .affi-content {
    padding: 6px 0.5rem 10px;
}

/* ---------- search bar — direct on page, pulled to top ---------- */
.affi-search {
    margin: 0 0 10px;
}

.affi-label {
    display: block;
    margin: 0 0 4px;
    color: var(--ink);
}

.affi-search__input {
    max-width: 560px;
}

.affi-search__input .input-group-text {
    width: 36px;
    justify-content: center;
}

/* ---------- cards ---------- */
.affi-page .card-body {
    padding: 10px 12px;
}

.affi-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
}

.affi-card-title {
    float: none !important;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--ink);
}

.affi-loading,
.affi-empty {
    text-align: center;
    padding: 20px 12px;
}

.affi-empty--sm {
    padding: 18px 12px;
}

.affi-empty-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--brand-gradient-soft);
    color: var(--color-primary);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.14);
}

.affi-empty h5 {
    color: var(--ink);
    margin-bottom: 4px;
}

.affi-empty p {
    max-width: 560px;
    margin-left: auto;
    margin-right: auto;
}

/* ---------- identity card ---------- */
.affi-identity {
    position: relative;
    overflow: hidden;
    height: 100%;
    display: flex;
    border-radius: var(--radius);
    background: linear-gradient(120deg, #1e293b 0%, #312e81 55%, #4338ca 100%);
    color: #fff;
    box-shadow: 0 14px 30px rgba(49, 46, 129, 0.28);
}

.affi-identity::before,
.affi-identity::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}

.affi-identity::before {
    width: 190px;
    height: 190px;
    right: -50px;
    top: -70px;
}

.affi-identity::after {
    width: 120px;
    height: 120px;
    right: 40px;
    bottom: -70px;
}

.affi-identity-body {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
    padding: 14px 16px;
}

.affi-avatar {
    flex: 0 0 48px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.18);
    border: 2px solid rgba(255, 255, 255, 0.42);
}

.affi-meta {
    min-width: 0;
}

.affi-meta h5 {
    margin: 0;
    color: #fff;
}

.affi-meta p {
    margin: 2px 0 6px;
    color: #c7d2fe;
    word-break: break-all;
}

.affi-userid {
    display: inline-block;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    padding: 2px 10px;
    border-radius: 20px;
}

/* ---------- KPI tiles ---------- */
.affi-stat {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 100%;
    padding: 10px 12px;
    background: var(--card-bg);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.affi-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.1);
}

.affi-stat-icon {
    flex: 0 0 36px;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
}

.affi-stat-body {
    min-width: 0;
}

.affi-stat-label {
    display: block;
    text-transform: uppercase;
    color: var(--muted);
}

.affi-stat-value {
    display: block;
    line-height: 1.25;
    color: var(--ink);
}

/* ==========================================================
   LEVEL CARDS
   ========================================================== */
.affi-levels-card {
    height: 100%;
}

.affi-levels-card .card-body {
    padding: 10px 12px;
}

.affi-level-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.affi-level-card {
    display: block;
    width: 100%;
    height: 100%;
    padding: 10px 12px;
    text-align: left;
    font-family: inherit;
    cursor: pointer;
    background: #fff;
    background-image: none;
    border: 1px solid var(--line);
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.affi-level-card:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 14px 26px -20px rgba(15, 23, 42, 0.55);
}

.affi-level-card:focus-visible {
    outline: 2px solid #94a3b8;
    outline-offset: 2px;
}

.affi-level-card.is-active {
    border-color: #94a3b8;
    background: #f8fafc;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
}

.affi-level-card.is-empty .affi-level-card__count {
    color: #94a3b8;
}

.affi-level-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
}

.affi-level-card__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
}

.affi-level-card__value {
    padding: 2px 7px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    color: #334155;
    white-space: nowrap;
}

.affi-level-card__body {
    display: block;
}

.affi-level-card__label {
    display: block;
    margin: 0 0 2px;
    color: var(--muted);
    text-transform: uppercase;
}

.affi-level-card__count {
    display: block;
    color: var(--ink);
    line-height: 1.2;
}

.affi-level-card__hint {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 4px;
    color: var(--muted);
}

.affi-level-card.is-active .affi-level-card__hint {
    color: var(--ink-soft);
}

/* ---------- share bar ---------- */
.affi-share {
    margin-top: 10px;
}

.affi-share-bar {
    display: flex;
    width: 100%;
    height: 8px;
    border-radius: 10px;
    overflow: hidden;
    background: #eef1f8;
}

.affi-share-bar span {
    display: block;
    height: 100%;
    min-width: 4px;
    box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.55);
}

.affi-share-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 12px;
    margin-top: 7px;
    color: var(--muted);
}

.affi-share-legend .dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-right: 5px;
}

/* ==========================================================
   RIGHT SIDE HISTORY BOX
   ========================================================== */
.affi-panel {
    position: sticky;
    top: 12px;
}

.affi-panel__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 8px 12px;
    background: linear-gradient(180deg, #ffffff 0%, #f7f9ff 100%);
    border-bottom: 1px solid var(--line);
    border-top-left-radius: inherit;
    border-top-right-radius: inherit;
}

.affi-panel__head-title {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.affi-panel__head-icon {
    flex: 0 0 30px;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: var(--brand-gradient);
    box-shadow: 0 6px 14px rgba(79, 70, 229, 0.25);
}

.affi-panel__head-text {
    min-width: 0;
}

.affi-panel__head-text h5 {
    margin: 0;
    color: var(--ink);
    line-height: 1.3;
}

.affi-panel__head-sub {
    display: block;
    color: var(--muted);
    margin-top: 1px;
}

.affi-panel__head-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.affi-panel__chip {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #475569;
    white-space: nowrap;
}

.affi-panel__btn {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.affi-panel__btn:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: #1e293b;
}

/* table sits flush — no padding, no blank strip */
.affi-page .affi-panel__body {
    padding: 0;
    background: #fff;
}

/* ---------- level pill ---------- */
.affi-level-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 20px;
    padding: 0 7px;
    border-radius: 6px;
    color: #fff;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.16);
}

/* ---------- member table — left aligned, last column right ---------- */
.affi-table {
    margin-bottom: 0;
}

.affi-page .affi-table thead tr th {
    padding: 7px 10px;
    text-align: left;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--line) !important;
    white-space: nowrap;
    vertical-align: middle;
}

.affi-page .affi-table tbody tr td {
    padding: 7px 10px;
    text-align: left;
    vertical-align: middle;
}

.affi-page .affi-table thead tr th.text-right,
.affi-page .affi-table tbody tr td.text-right {
    text-align: right;
}

.affi-table tbody tr:hover {
    background: #f4f7ff;
}

.affi-col-level {
    width: 72px;
}

.affi-col-rank {
    width: 40px;
}

.affi-member {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 150px;
}

.affi-member-avatar {
    flex: 0 0 28px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
}

.affi-member-meta {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 1px;
}

.affi-member-name {
    margin: 0;
    color: var(--ink);
    text-align: left;
    line-height: 1.3;
}

.affi-member-email {
    color: var(--muted);
    word-break: break-all;
    line-height: 1.3;
}

/* ==========================================================
   LEVEL WISE TRADE HISTORY
   ========================================================== */
.affi-trades {
    margin-top: 10px;
}

.affi-trades__filters {
    padding: 10px 12px;
    background: #f8f9ff;
    border-bottom: 1px solid var(--line);
}

.affi-trades__filters .affi-label {
    margin-bottom: 3px;
}

.affi-trades__filters .form-control {
    width: 100%;
    min-width: 0;
}

.affi-trades__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.affi-trades__actions .affi-trades__btn {
    flex: 1 1 auto;
    white-space: nowrap;
}

/* table sits flush — no padding, no blank strip */
.affi-page .affi-trades__body {
    padding: 0;
    background: #fff;
}

.affi-page .affi-trades__body .affi-loading,
.affi-page .affi-trades__body .affi-empty {
    padding: 22px 12px;
}

.affi-trades__table {
    min-width: 1080px;
}

.affi-page .affi-trades__table tfoot tr th {
    padding: 8px 10px;
    text-align: left;
    text-transform: uppercase;
    color: var(--muted);
    border-top: 1px solid var(--line) !important;
    white-space: nowrap;
    vertical-align: middle;
}

.affi-page .affi-trades__table tfoot tr th.text-right {
    text-align: right;
}

.affi-trade-id {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 6px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #334155;
    white-space: nowrap;
}

.affi-trade-pair {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 6px;
    background: rgba(8, 145, 178, 0.1);
    color: #0e7490;
    white-space: nowrap;
}

.affi-money {
    color: #059669;
    white-space: nowrap;
}

.affi-money--total,
.affi-trades__total {
    color: #047857;
}

/* ---------- totals + pagination footer ---------- */
.affi-trades__foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 12px;
    background: #fff;
    border-top: 1px solid var(--line);
}

.affi-trades__count {
    color: var(--muted);
}

.affi-pagination {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
    margin: 0;
    padding: 0;
}

.affi-pagination__btn {
    min-width: 30px;
    height: 28px;
    padding: 0 8px;
    border: 1px solid var(--line);
    border-radius: 8px;
    background: #fff;
    color: #334155;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.affi-pagination__btn:hover:not(:disabled) {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: #3730a3;
}

.affi-pagination__btn.is-active {
    background: var(--brand-gradient, #4f46e5);
    border-color: transparent;
    color: #fff;
}

.affi-pagination__btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

/* ---------- responsive ---------- */
@media (max-width: 991.98px) {
    .affi-panel {
        position: static;
    }
}

@media (max-width: 767.98px) {
    .affi-page .affi-content {
        padding-left: 8px;
        padding-right: 8px;
    }

    .affi-search__input {
        max-width: 100%;
    }

    .affi-panel__head-actions {
        width: 100%;
        flex-wrap: wrap;
    }

    .affi-panel__chip {
        white-space: normal;
        max-width: 100%;
    }

    .affi-trades__filters {
        padding: 8px;
    }
}

@media (max-width: 575.98px) {
    .affi-level-grid {
        gap: 8px;
    }

    .affi-level-card {
        padding: 9px 10px;
    }

    .affi-trades__actions .affi-trades__btn {
        flex: 1 1 100%;
    }
}

/* ---------- print ---------- */
@media print {
    .main-header,
    .main-sidebar,
    .main-footer,
    .no-print,
    .content-header .breadcrumb {
        display: none !important;
    }

    body,
    .content-wrapper {
        background: #fff !important;
    }

    .card {
        box-shadow: none !important;
        break-inside: avoid;
    }

    .affi-panel {
        position: static !important;
    }

    .affi-panel__body {
        max-height: none !important;
        overflow: visible !important;
        background: #fff !important;
        padding: 0 !important;
    }

    .affi-table thead th {
        color: #000 !important;
    }

    .affi-identity {
        box-shadow: none !important;
        border: 1px solid var(--line);
    }
}
</style>

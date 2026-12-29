<template>
    <div class="dashboard show affiliate-page">
        <title>Affiliate</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <center>
                    <div class="loading-indicator" v-if="loading" style="text-align: center">
                        <Loader />
                    </div>
                </center>

                <div class="dashboard__main">
                    <div class="affiliate_section">

                        <!-- earnings hero  -->
                        <div class="top_affi_balance affi-hero">
                            <div class="affi-hero__row">
                                <div class="affi-hero__info">
                                    <p class="affi-hero__label">Total Referral Earnings</p>
                                    <h1>
                                        <img src="/assets/images/usdt.png" alt="USDT">0
                                    </h1>
                                    <!-- <span class="affi-hero__trend">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                                            <polyline points="17 6 23 6 23 12" />
                                        </svg>
                                        This month <strong>18.98%</strong>
                                    </span> -->
                                </div>
                                <div class="affi-hero__glyph" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="19" y1="5" x2="5" y2="19" />
                                        <circle cx="6.5" cy="6.5" r="2.5" />
                                        <circle cx="17.5" cy="17.5" r="2.5" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- team members  -->
                        <div class="team_container">
                            <nuxt-link to="/dashboard/associate/affiliateAllhistory">
                                <div class="team_box">
                                    <div class="team_box__head">
                                        <span class="team_box__icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                        </span>
                                        <span class="team_box__value">{{ Number(totalDeposit || 0).toFixed(2) }} USDT</span>
                                    </div>
                                    <div class="team_box__body">
                                        <p class="team_box__label">Total Members</p>
                                        <h4>{{ numberOfperson || 0 }}</h4>
                                    </div>
                                </div>
                            </nuxt-link>

                            <nuxt-link v-for="stat in levelStats" :key="stat.level"
                                :to="levelHistoryLink(stat.level)">
                                <div class="team_box">
                                    <div class="team_box__head">
                                        <span class="team_box__icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                        </span>
                                        <span class="team_box__value">{{ Number(stat.commission || 0).toFixed(2) }}
                                            %</span>
                                    </div>
                                    <div class="team_box__body">
                                        <p class="team_box__label">{{ stat.name || ('Level ' + stat.level) }}</p>
                                        <h4>{{ stat.count || 0 }}</h4>
                                    </div>
                                </div>
                            </nuxt-link>
                        </div>

                        <!-- refer link + members  -->
                        <div class="affi_layout">
                            <div class="affi_col">

                                <!-- refer link section start here  -->
                                <div class="refer_link affi_card">
                                    <div class="link_header">
                                        <div class="link_header__title">
                                            <span class="affi_icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path
                                                        d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                                    <path
                                                        d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                                </svg>
                                            </span>
                                            <div>
                                                <h4>Refer Friends &amp; Earn</h4>
                                                <p>Share your invite link and earn from every level.</p>
                                            </div>
                                        </div>
                                        <div class="refer_bonus d-none">
                                            <h6>20.00 USDT</h6>
                                            <p>Bonus</p>
                                        </div>
                                    </div>
                                    <div class="refer_body">
                                        <label for="affi_refer_link">Refer link</label>
                                        <div class="input_bt_group">
                                            <input id="affi_refer_link" type="text" class="form-control"
                                                :value="intielink" readonly>

                                            <button type="button" class="btn_copy"
                                                :class="{ 'is-copied': copiedKey === 'link' }"
                                                :title="copiedKey === 'link' ? 'Copied' : 'Copy refer link'"
                                                :aria-label="copiedKey === 'link' ? 'Copied' : 'Copy refer link'"
                                                @click="copyLink()">
                                                <svg v-if="copiedKey !== 'link'" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" />
                                                    <path
                                                        d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                                </svg>
                                                <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M20 6L9 17l-5-5" />
                                                </svg>
                                            </button>
                                        </div>

                                        <label for="affi_refer_code">Refer Code</label>
                                        <div class="input_bt_group input_bt_group--last">
                                            <input id="affi_refer_code" type="text" class="form-control"
                                                :value="inviteCode" readonly>

                                            <button type="button" class="btn_copy"
                                                :class="{ 'is-copied': copiedKey === 'code' }"
                                                :title="copiedKey === 'code' ? 'Copied' : 'Copy refer code'"
                                                :aria-label="copiedKey === 'code' ? 'Copied' : 'Copy refer code'"
                                                @click="copyCode()">
                                                <svg v-if="copiedKey !== 'code'" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" />
                                                    <path
                                                        d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                                </svg>
                                                <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M20 6L9 17l-5-5" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- refer link section end here  -->

                                <!-- bonus card  -->
                            

                            </div>

                            <div class="affi_col">

                                <!-- referred members list  -->
                                <div class="refer_members affi_card">
                                    <div class="affi_card__head">
                                        <h4>Referred Members Last 3 Members</h4>
                                        <span class="affi_count">{{ levelOneTotal }}</span>
                                    </div>

                                    <!-- always the 3 newest referrals (newest first) -->
                                    <div v-if="levels.length" class="member_list_header">
                                        <span class="member_list_header__member">Member</span>
                                        <span class="member_list_header__deposit">Deposit</span>
                                        <span class="member_list_header__earn">Profit</span>
                                    </div>
                                    <ul v-if="levels.length">
                                        <li v-for="(level, index) in levels" :key="level.id">
                                            <div class="member_left">
                                                <span class="member_rank">{{ index + 1 }}</span>
                                                <div class="member_desc">
                                                    <img src="/assets/images/avt/team-01.jpg" alt="" class="img-fluid">
                                                    <div class="member_meta">
                                                        <p>{{ level.email }}</p>
                                                        <span>{{ level.ocn_id }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <strong class="member_deposit">{{ Number(level.total_deposit || 0).toFixed(2) }} USDT</strong>
                                            <strong class="member_earn"><span class="text-success">+0.00</span>
                                                USDT</strong>
                                        </li>
                                    </ul>

                                    <div v-if="levels.length" class="member_deposit_total">
                                        Total Deposit: {{ levelDepositTotal.toFixed(2) }} USDT
                                    </div>

                                    <div v-else class="affi_empty">
                                        <span class="affi_empty__icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                        </span>
                                        <p>No referred members yet</p>
                                        <span>Share your refer link above to start building your team.</span>
                                    </div>
                                </div>
                                <!-- referred members list end here  -->

                            </div>
                        </div>

                        <!-- level-wise affiliate trade history  -->
                        <div class="affi_card affi_history">
                            <div class="affi_card__head">
                                <h4>Level-Wise Trade History</h4>
                                <span class="affi_count">{{ historyMeta.total || 0 }}</span>
                            </div>

                            <!-- filters + total -->
                            <div class="affi_history__filters">
                                <div class="affi_filter">
                                    <label for="affi_level_filter">Affiliate Level</label>
                                    <select id="affi_level_filter" class="form-control" v-model="historyFilters.level"
                                        @change="fetchTradeHistory(1)">
                                        <option value="">All Levels</option>
                                        <option v-for="lvl in 10" :key="lvl" :value="String(lvl)">Level {{ lvl }}
                                        </option>
                                    </select>
                                </div>

                                <div class="affi_filter">
                                    <label for="affi_from_date">From Date</label>
                                    <input id="affi_from_date" type="date" class="form-control"
                                        v-model="historyFilters.from" @change="fetchTradeHistory(1)">
                                </div>

                                <div class="affi_filter">
                                    <label for="affi_to_date">To Date</label>
                                    <input id="affi_to_date" type="date" class="form-control"
                                        v-model="historyFilters.to" @change="fetchTradeHistory(1)">
                                </div>

                                <div class="affi_filter affi_filter--total">
                                    <span class="affi_filter__label">Total Profit Commission</span>
                                    <strong class="affi_total">{{ Number(historySummary.total_profit_commission ||
                                        0).toFixed(6) }} USDT</strong>
                                </div>

                                <button type="button" class="affi_btn_reset" @click="resetTradeHistoryFilters"
                                    :disabled="historyLoading">Reset</button>
                            </div>

                            <!-- table -->
                            <div class="affi_history__body">
                                <div class="affi_table_wrap" v-if="historyRows.length">
                                    <table class="affi_table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Trade ID</th>
                                                <th scope="col">User ID</th>
                                                <th scope="col">Username</th>
                                                <th scope="col">Trade Pair</th>
                                                <th scope="col">Trade Amount</th>
                                                <th scope="col">Trade Duration</th>
                                                <th scope="col">Trade Profit Percentage</th>
                                                <th scope="col">Trade Profit Amount</th>
                                                <th scope="col">Affiliate Level</th>
                                                <th scope="col">Commission Percentage</th>
                                                <th scope="col">Profit Commission</th>
                                                <th scope="col">Trade Status</th>
                                                <th scope="col">Trade Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="row in historyRows" :key="row.id">
                                                <td><span class="affi_trade_id">{{ row.tradeID || '#' + row.id }}</span>
                                                </td>
                                                <td>{{ row.trader_ocn_id || ('#' + row.trader_id) }}</td>
                                                <td>{{ row.trader_name || row.trader_email || '—' }}</td>
                                                <td><span class="affi_trade_pair">{{ row.subcategory_name || '—'
                                                        }}/USDT</span></td>
                                                <td>{{ Number(row.tradeAmount || 0).toFixed(2) }} USDT</td>
                                                <td>{{ row.duration || '—' }}</td>
                                                <td>{{ Number(row.durationPercentage || 0) }}%</td>
                                                <td>{{ Number(row.estProfit || 0).toFixed(2) }} USDT</td>
                                                <td>
                                                    <span class="affi_level_chip"
                                                        v-if="row.affiliate_level">Level {{ row.affiliate_level }}</span>
                                                    <span v-else>—</span>
                                                </td>
                                                <td>{{ row.commission_percent === null || row.commission_percent === undefined
                                                    ? '—' : Number(row.commission_percent).toFixed(2) + '%' }}</td>
                                                <td class="affi_profit_cell">{{ Number(row.profit_commission ||
                                                    0).toFixed(6) }} USDT</td>
                                                <td>{{ row.status_label || '—' }}</td>
                                                <td>{{ formatTradeDate(row.created_at) }}</td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="10" class="affi_total_label">Total Profit Commission</td>
                                                <td class="affi_profit_cell">{{ Number(historySummary.total_profit_commission
                                                    || 0).toFixed(6) }} USDT</td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div v-else-if="historyLoading" class="affi_history__loading">
                                    <Loader />
                                </div>

                                <div v-else class="affi_empty">
                                    <span class="affi_empty__icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 3v18h18" />
                                            <path d="m19 9-5 5-4-4-3 3" />
                                        </svg>
                                    </span>
                                    <p>No downline trades yet</p>
                                    <span>Trades from your downline (up to 10 affiliate levels) will show up here.</span>
                                </div>
                            </div>

                            <!-- pagination -->
                            <div class="affi_pagination" v-if="historyMeta.last_page > 1">
                                <button type="button" class="affi_page_btn"
                                    :disabled="historyLoading || historyMeta.current_page <= 1"
                                    @click="fetchTradeHistory(historyMeta.current_page - 1)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                    Prev
                                </button>
                                <span class="affi_page_info">Page {{ historyMeta.current_page }} of {{
                                    historyMeta.last_page }}</span>
                                <button type="button" class="affi_page_btn"
                                    :disabled="historyLoading || historyMeta.current_page >= historyMeta.last_page"
                                    @click="fetchTradeHistory(historyMeta.current_page + 1)">
                                    Next
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

import { useRouter } from 'vue-router';
import Swal from "sweetalert2";
const router = useRouter();
const loading = ref(false);
definePageMeta({
    middleware: 'is-logged-out',
})

const inviteCode = ref('');
const intielink = ref('');
const numberOfperson = ref('');
const totalDeposit = ref(0);
const total_referal_warnings = ref(0);
const levelBonus = ref('');
const levels = ref([]);
// Total number of level-1 referrals — the list itself only holds the 3 newest.
const levelOneTotal = ref(0);
// Sum of the displayed referred members' approved deposits (status == 1).
const levelDepositTotal = computed(() =>
    levels.value.reduce((sum, lvl) => sum + Number(lvl.total_deposit || 0), 0)
);

// Level cards are driven by the affiliate_setup table: one card per active
// row, labelled with its own name and trade profit commission. Seeded with
// zeros so the cards render instantly, rebuilt from /affiliate/getAffiliateSetup
// once it answers, and filled with the member counts of /user/getLevelDetails.
const levelStats = ref(
    Array.from({ length: 10 }, (_, index) => ({
        level: index + 1,
        name: 'Level ' + (index + 1),
        commission: 0,
        count: 0,
        bonus: 0,
    }))
);
// Raw affiliate_setup rows (id, level, name, trade_profit_comission, status).
const affiliateLevels = ref([]);
// level -> { count, bonus } coming back from /user/getLevelDetails.
const levelCounts = ref({});

// Rebuild the cards from the configured levels merged with the member counts.
// Runs whenever either payload arrives, so the order of the two requests
// does not matter. Falls back to the seeded placeholders when the setup has
// not loaded (or the endpoint failed).
const applyLevelStats = () => {
    const rows = affiliateLevels.value;
    if (!rows.length) {
        return;
    }

    levelStats.value = rows.map((row) => {
        const stats = levelCounts.value[row.level] || {};
        return {
            level: Number(row.level),
            name: row.name || ('Level ' + row.level),
            commission: Number(row.trade_profit_comission || 0),
            count: Number(stats.count || 0),
            bonus: Number(stats.bonus || 0),
        };
    });
};

// Levels 1-3 keep their dedicated history pages, every other level uses the
// dynamic page backed by /affiliate/getLevelDetailsByLevel.
const LEVEL_WORDS = { 1: 'one', 2: 'two', 3: 'three' };
const levelHistoryLink = (level) => {
    const slug = LEVEL_WORDS[level];
    return slug
        ? `/dashboard/associate/affiliate-level-history-${slug}`
        : `/dashboard/associate/affiliate-level-history-${level}`;
};

const copiedKey = ref('');
let copiedTimer = null;

const toast = (icon, title) => {
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 1500,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    Toast.fire({ icon, title });
};

// Clipboard API (https / localhost) with an execCommand fallback for plain http.
const legacyCopy = (text) => {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.top = '0';
    textarea.style.left = '0';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.focus();
    textarea.select();

    let copied = false;
    try {
        copied = document.execCommand('copy');
    } catch (error) {
        copied = false;
    }

    document.body.removeChild(textarea);
    return copied;
};

const copyToClipboard = async (text, key) => {
    if (!text) {
        toast('warning', 'Nothing to copy yet');
        return;
    }

    let copied = false;
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            copied = true;
        }
    } catch (error) {
        copied = false;
    }

    if (!copied) {
        copied = legacyCopy(text);
    }

    if (!copied) {
        toast('error', 'Copy failed, please copy manually');
        return;
    }

    copiedKey.value = key;
    toast('success', 'Copied to clipboard');

    if (copiedTimer) clearTimeout(copiedTimer);
    copiedTimer = setTimeout(() => {
        copiedKey.value = '';
    }, 2000);
};

const copyLink = () => copyToClipboard(intielink.value, 'link');
const copyCode = () => copyToClipboard(inviteCode.value, 'code');

const getInviteCode = async () => {

    try {
        const response = await axios.get(`/user/getInviteCode`);
        const code = response?.data?.inviteCode;

        // Never build "/invite-code/?code=null" — an empty code keeps the
        // field blank and the copy button reports "nothing to copy".
        if (!code || code === 'null' || code === 'undefined') {
            inviteCode.value = '';
            intielink.value = '';
            return;
        }

        inviteCode.value = code;
        intielink.value = window.location.origin + '/invite-code/?code=' + encodeURIComponent(code);

    } catch (error) {
        console.error(error);
        inviteCode.value = '';
        intielink.value = '';
    }
};

// Level setup (names, trade profit commissions, status) straight from the
// affiliate_setup table — this is what decides how many cards the page shows.
// Rows with status = 0 are switched off in the admin and stay hidden.
const fetchAffiliateLevels = async () => {
    try {
        const response = await axios.get("/affiliate/getAffiliateSetup");
        const rows = Array.isArray(response.data?.levels) ? response.data.levels : [];
        // Levels 1-10 only (commission is configured for 10 referral levels).
        affiliateLevels.value = rows.filter((row) =>
            Number(row.status) === 1 && Number(row.level) >= 1 && Number(row.level) <= 10
        );
        applyLevelStats();
    } catch (error) {
        console.error("Error fetching affiliate setup:", error);
    }
};

// ---------------------------------------------------------------------
// Level-wise affiliate trade history (lv1..lv10 inviter columns)
// ---------------------------------------------------------------------
const historyRows = ref([]);
const historyLoading = ref(false);
const historyMeta = ref({ current_page: 1, last_page: 1, per_page: 10, total: 0 });
const historySummary = ref({ total_profit_commission: 0, total_trades: 0 });
const historyFilters = ref({ level: '', from: '', to: '' });

const fetchTradeHistory = async (page = 1) => {
    historyLoading.value = true;
    try {
        const params = { page, perPage: historyMeta.value.per_page || 10 };
        if (historyFilters.value.level) params.level = historyFilters.value.level;
        if (historyFilters.value.from) params.frmDate = historyFilters.value.from;
        if (historyFilters.value.to) params.toDate = historyFilters.value.to;

        const response = await axios.get('/affiliate/levelTradeHistory', { params });
        historyRows.value = Array.isArray(response.data?.data) ? response.data.data : [];
        historyMeta.value = response.data?.meta || historyMeta.value;
        historySummary.value = response.data?.summary || { total_profit_commission: 0, total_trades: 0 };
    } catch (error) {
        console.error("Error fetching level trade history:", error);
        historyRows.value = [];
    } finally {
        historyLoading.value = false;
    }
};

const resetTradeHistoryFilters = () => {
    historyFilters.value = { level: '', from: '', to: '' };
    fetchTradeHistory(1);
};

const formatTradeDate = (value) => {
    if (!value) return '—';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return String(value);
    return date.toLocaleString('en-GB', {
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit', hour12: true,
    });
};

const fetchLevelData = async () => {
    try {
        const response = await axios.get("/user/getLevelDetails");
        if (Array.isArray(response.data.level_stats)) {
            const counts = {};
            response.data.level_stats.forEach((stat) => {
                counts[stat.level] = stat;
            });
            levelCounts.value = counts;
            applyLevelStats();
        }
        numberOfperson.value = response.data.numberOfperson;
        totalDeposit.value = response.data.total_deposit ?? 0;
        levels.value = Array.isArray(response.data.levels) ? response.data.levels : [];
        // Badge shows the full level-1 total, not just the 3 rows we received.
        levelOneTotal.value = response.data.level_1_total ?? levels.value.length;
        levelBonus.value = response.data.levelBonus;
        total_referal_warnings.value = response.data.total_referal_warnings;
    } catch (error) {
        console.error("Error fetching data:", error);
    }
};

onMounted(async () => {
    loading.value = true;
    getInviteCode();
    // Run all independent requests in parallel to avoid sequential loading delay.
    try {
        await Promise.all([
            fetchAffiliateLevels(),
            fetchLevelData(),
            fetchTradeHistory(1),
        ]);
    } finally {
        loading.value = false;
    }
});

onBeforeUnmount(() => {
    if (copiedTimer) clearTimeout(copiedTimer);
});

</script>

<style scoped>
/* ==========================================================================
   Affiliate page — OceanTradeAI theme
   Brand magenta (#c004de) → indigo (#3f26d9) on the light enterprise surface
   ========================================================================== */

.dashboard.affiliate-page .affiliate_section {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* --------------------------------------------------------- earnings hero */

.dashboard.affiliate-page .top_affi_balance.affi-hero {
    position: relative;
    overflow: hidden;
    padding: 22px 24px;
    background: linear-gradient(135deg, #c004de 0%, #7b1fd2 48%, #3f26d9 100%) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 16px !important;
    box-shadow: 0 22px 40px -24px rgba(192, 4, 222, 0.9) !important;
    color: #ffffff !important;
}

.dashboard.affiliate-page .affi-hero::before,
.dashboard.affiliate-page .affi-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.dashboard.affiliate-page .affi-hero::before {
    top: -70px;
    right: -40px;
    width: 240px;
    height: 240px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.20), rgba(255, 255, 255, 0) 70%);
}

.dashboard.affiliate-page .affi-hero::after {
    bottom: -95px;
    left: 32%;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0) 70%);
}

.dashboard.affiliate-page .affi-hero__row {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.dashboard.affiliate-page .affi-hero__info {
    min-width: 0;
}

.dashboard.affiliate-page .affi-hero__label {
    margin: 0 0 8px;
    color: rgba(255, 255, 255, 0.78) !important;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.dashboard.affiliate-page .affi-hero h1 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    color: #ffffff !important;
    font-size: 34px;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.15;
}

.dashboard.affiliate-page .affi-hero h1 img {
    height: 30px;
    width: 30px;
    max-width: 30px;
    border-radius: 50%;
}

.dashboard.affiliate-page .affi-hero__trend {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    margin-top: 14px;
    padding: 5px 12px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.30);
    border-radius: 999px;
    color: #ffffff !important;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.4;
}

.dashboard.affiliate-page .affi-hero__trend strong {
    color: #ffffff !important;
    font-weight: 600;
}

.dashboard.affiliate-page .affi-hero__trend svg {
    width: 14px;
    height: 14px;
}

.dashboard.affiliate-page .affi-hero__glyph {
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

.dashboard.affiliate-page .affi-hero__glyph svg {
    width: 30px;
    height: 30px;
}

/* --------------------------------------------------------- team stat cards */

.dashboard.affiliate-page .team_container {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin: 0;
}

.dashboard.affiliate-page .team_box {
    display: block;
    height: 100%;
    padding: 14px 16px;
    text-align: left;
    background: var(--ds-surface) !important;
    background-image: none !important;
    border: 1px solid var(--ds-border) !important;
    border-radius: 14px !important;
    box-shadow: var(--ds-shadow-sm) !important;
    transition: transform var(--ds-transition), box-shadow var(--ds-transition), border-color var(--ds-transition);
}

.dashboard.affiliate-page .team_box:hover {
    transform: translateY(-3px);
    border-color: rgba(192, 4, 222, 0.35) !important;
    box-shadow: 0 16px 28px -20px rgba(192, 4, 222, 0.85) !important;
}

.dashboard.affiliate-page .team_box__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
}

.dashboard.affiliate-page .team_box__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    background: linear-gradient(135deg, rgba(192, 4, 222, 0.14), rgba(63, 38, 217, 0.14));
    border: 1px solid rgba(192, 4, 222, 0.20);
    border-radius: 10px;
    color: #b01ad0;
}

.dashboard.affiliate-page .team_box__icon svg {
    width: 17px;
    height: 17px;
}

.dashboard.affiliate-page .team_box__value {
    padding: 3px 9px;
    background: rgba(192, 4, 222, 0.08);
    border: 1px solid rgba(192, 4, 222, 0.18);
    border-radius: 999px;
    color: #a31cc0;
    font-size: 10.5px;
    font-weight: 600;
    white-space: nowrap;
}

.dashboard.affiliate-page .team_box .team_box__label {
    margin: 0 0 4px;
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.dashboard.affiliate-page .team_box h4 {
    margin: 0;
    color: var(--ds-text);
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.01em;
    line-height: 1.1;
}

/* --------------------------------------------------------- layout columns */

.dashboard.affiliate-page .affi_layout {
    display: grid;
    grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
    gap: 18px;
    align-items: start;
}

.dashboard.affiliate-page .affi_col {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

.dashboard.affiliate-page .affi_card {
    margin-top: 0;
    overflow: hidden;
    background: var(--ds-surface);
    background-image: none;
    border: 1px solid var(--ds-border);
    border-radius: 14px;
    box-shadow: var(--ds-shadow-sm);
}

/* --------------------------------------------------------- refer link card */

.dashboard.affiliate-page .refer_link {
    margin-top: 0;
}

.dashboard.affiliate-page .link_header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px 16px;
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
    border-bottom: 1px solid var(--ds-border);
}

.dashboard.affiliate-page .link_header__title {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.dashboard.affiliate-page .affi_icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex: 0 0 auto;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    border-radius: 11px;
    color: #ffffff;
    box-shadow: 0 10px 20px -12px rgba(192, 4, 222, 0.95);
}

.dashboard.affiliate-page .affi_icon svg {
    width: 18px;
    height: 18px;
}

.dashboard.affiliate-page .link_header h4 {
    margin: 0 0 3px;
    color: var(--ds-text);
    font-size: 15px;
    font-weight: 600;
}

.dashboard.affiliate-page .link_header p {
    margin: 0;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
}

.dashboard.affiliate-page .refer_bonus {
    flex: 0 0 auto;
    text-align: right;
}

.dashboard.affiliate-page .refer_bonus h6 {
    margin: 0;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    -webkit-text-fill-color: transparent;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.2;
}

.dashboard.affiliate-page .refer_bonus p {
    margin: 3px 0 0;
    color: var(--ds-text-muted);
    font-size: 10.5px;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.dashboard.affiliate-page .refer_body {
    padding: 16px;
}

.dashboard.affiliate-page .refer_body label {
    display: block;
    margin-bottom: 6px;
    color: var(--ds-text);
    font-size: 12.5px;
    font-weight: 500;
}

.dashboard.affiliate-page .input_bt_group {
    margin-bottom: 14px;
}

.dashboard.affiliate-page .input_bt_group--last {
    margin-bottom: 0;
}

.dashboard.affiliate-page .input_bt_group input {
    height: 42px;
    padding: 8px 48px 8px 12px !important;
    background: #ffffff !important;
    border: 1px solid var(--ds-border-strong) !important;
    border-radius: 9px !important;
    box-shadow: none !important;
    color: var(--ds-text) !important;
    font-size: 12.5px !important;
}

.dashboard.affiliate-page .input_bt_group input:focus {
    border-color: var(--ds-accent) !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    outline: none !important;
}

/* copy button */
.dashboard.affiliate-page .input_bt_group .btn_copy {
    position: absolute;
    top: 50%;
    right: 6px;
    transform: translateY(-50%);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 30px;
    padding: 0;
    background: var(--ds-surface-2);
    border: 1px solid var(--ds-border);
    border-radius: 7px;
    color: var(--ds-primary);
    font-size: 12px;
    font-weight: 500;
    line-height: 1;
    cursor: pointer;
    z-index: 2;
    transition: background var(--ds-transition), border-color var(--ds-transition), color var(--ds-transition), box-shadow var(--ds-transition);
}

.dashboard.affiliate-page .input_bt_group .btn_copy:hover {
    background: #ffffff;
    border-color: rgba(192, 4, 222, 0.45);
    color: #c004de;
    box-shadow: 0 6px 14px -8px rgba(192, 4, 222, 0.9);
}

.dashboard.affiliate-page .input_bt_group .btn_copy:focus-visible {
    outline: 2px solid var(--ds-accent);
    outline-offset: 1px;
}

.dashboard.affiliate-page .input_bt_group .btn_copy.is-copied {
    background: var(--ds-success-bg);
    border-color: #bfe3cd;
    color: var(--ds-success);
}

.dashboard.affiliate-page .btn_copy svg {
    width: 15px;
    height: 15px;
    display: block;
}

/* --------------------------------------------------------- bonus card */

.dashboard.affiliate-page .affi_bonus_card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: linear-gradient(180deg, rgba(192, 4, 222, 0.07), rgba(63, 38, 217, 0.03)), var(--ds-surface);
    border: 1px solid rgba(192, 4, 222, 0.20);
    border-radius: 14px;
    box-shadow: var(--ds-shadow-sm);
}

.dashboard.affiliate-page .affi_bonus_card__body {
    min-width: 0;
}

.dashboard.affiliate-page .affi_bonus_card h5 {
    margin: 0 0 4px;
    color: var(--ds-text);
    font-size: 15.5px;
    font-weight: 700;
}

.dashboard.affiliate-page .affi_bonus_card p {
    margin: 0;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
    line-height: 1.6;
}

/* --------------------------------------------------------- members list */

.dashboard.affiliate-page .affi_card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 14px 16px;
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.10) 0%, rgba(63, 38, 217, 0.05) 100%);
    border-bottom: 1px solid var(--ds-border);
}

.dashboard.affiliate-page .affi_card__head h4 {
    margin: 0;
    color: var(--ds-text);
    font-size: 15px;
    font-weight: 600;
}

.dashboard.affiliate-page .affi_count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 26px;
    height: 22px;
    padding: 0 9px;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    border-radius: 999px;
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
}

.dashboard.affiliate-page .refer_members ul {
    margin: 0;
    padding: 4px 12px 8px;
    list-style: none;
}

.dashboard.affiliate-page .refer_members li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 6px;
    background: transparent;
    border-bottom: 1px solid var(--ds-border);
    border-radius: 8px;
    transition: background var(--ds-transition);
}

.dashboard.affiliate-page .refer_members li:hover {
    background: var(--ds-surface-2);
}

.dashboard.affiliate-page .refer_members li:last-child {
    border-bottom: 0;
}

.dashboard.affiliate-page .member_left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1 1 auto;
    min-width: 0;
}

.dashboard.affiliate-page .member_rank {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    flex: 0 0 auto;
    background: var(--ds-surface-3);
    border: 1px solid var(--ds-border);
    border-radius: 50%;
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 600;
}

.dashboard.affiliate-page .member_desc {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.dashboard.affiliate-page .member_desc img {
    height: 38px;
    width: 38px;
    min-width: 38px;
    object-fit: cover;
    margin-right: 0;
    border: 2px solid #ffffff;
    border-radius: 50%;
    box-shadow: 0 0 0 1px var(--ds-border);
}

.dashboard.affiliate-page .member_meta {
    min-width: 0;
}

.dashboard.affiliate-page .member_desc p {
    margin: 0;
    color: var(--ds-text);
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dashboard.affiliate-page .member_desc span {
    display: block;
    margin: 0;
    color: var(--ds-text-muted);
    font-size: 11.5px;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dashboard.affiliate-page .member_earn {
    flex: 0 0 90px;
    text-align: right;
    color: var(--ds-text);
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
}

.dashboard.affiliate-page .member_deposit {
    flex: 0 0 110px;
    text-align: center;
    color: var(--ds-text);
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
}

.dashboard.affiliate-page .member_deposit_total {
    padding: 10px 12px 12px;
    text-align: center;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
    font-weight: 600;
    border-top: 1px solid var(--ds-border);
}

.dashboard.affiliate-page .member_list_header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 12px;
    border-bottom: 1px solid var(--ds-border);
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.dashboard.affiliate-page .member_list_header__member {
    flex: 1 1 auto;
}

.dashboard.affiliate-page .member_list_header__deposit {
    flex: 0 0 110px;
    text-align: center;
}

.dashboard.affiliate-page .member_list_header__earn {
    flex: 0 0 90px;
    text-align: right;
}

.dashboard.affiliate-page .member_earn .text-success {
    color: var(--ds-success) !important;
    font-weight: 600;
}

/* empty state */
.dashboard.affiliate-page .affi_empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 36px 18px;
    text-align: center;
}

.dashboard.affiliate-page .affi_empty__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    margin-bottom: 6px;
    background: var(--ds-surface-3);
    border: 1px solid var(--ds-border);
    border-radius: 16px;
    color: var(--ds-text-muted);
}

.dashboard.affiliate-page .affi_empty__icon svg {
    width: 24px;
    height: 24px;
}

.dashboard.affiliate-page .affi_empty p {
    margin: 0;
    color: var(--ds-text);
    font-size: 13.5px;
    font-weight: 600;
}

.dashboard.affiliate-page .affi_empty span {
    color: var(--ds-text-muted);
    font-size: 12px;
}

/* --------------------------------------------------------- trade history */

.dashboard.affiliate-page .affi_history {
    margin-top: 0;
}

.dashboard.affiliate-page .affi_history__filters {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
    gap: 12px;
    align-items: end;
    padding: 14px 16px;
    border-bottom: 1px solid var(--ds-border);
}

.dashboard.affiliate-page .affi_filter {
    min-width: 0;
}

.dashboard.affiliate-page .affi_filter label,
.dashboard.affiliate-page .affi_filter__label {
    display: block;
    margin-bottom: 6px;
    color: var(--ds-text-muted);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.dashboard.affiliate-page .affi_filter .form-control {
    height: 38px;
    padding: 6px 10px;
    background: #ffffff;
    border: 1px solid var(--ds-border-strong);
    border-radius: 9px;
    box-shadow: none;
    color: var(--ds-text);
    font-size: 12.5px;
}

.dashboard.affiliate-page .affi_filter .form-control:focus {
    border-color: var(--ds-accent);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    outline: none;
}

.dashboard.affiliate-page .affi_filter--total {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-end;
    padding: 6px 12px;
    background: linear-gradient(135deg, rgba(192, 4, 222, 0.08), rgba(63, 38, 217, 0.05));
    border: 1px solid rgba(192, 4, 222, 0.20);
    border-radius: 10px;
}

.dashboard.affiliate-page .affi_filter--total .affi_filter__label {
    margin-bottom: 2px;
}

.dashboard.affiliate-page .affi_total {
    color: #a31cc0;
    font-size: 15px;
    font-weight: 700;
    white-space: nowrap;
}

.dashboard.affiliate-page .affi_btn_reset {
    height: 38px;
    padding: 0 16px;
    background: var(--ds-surface-2);
    border: 1px solid var(--ds-border);
    border-radius: 9px;
    color: var(--ds-text-secondary);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background var(--ds-transition), border-color var(--ds-transition), color var(--ds-transition);
}

.dashboard.affiliate-page .affi_btn_reset:hover:not(:disabled) {
    background: #ffffff;
    border-color: rgba(192, 4, 222, 0.45);
    color: #c004de;
}

.dashboard.affiliate-page .affi_btn_reset:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.dashboard.affiliate-page .affi_history__body {
    min-height: 120px;
}

.dashboard.affiliate-page .affi_table_wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.dashboard.affiliate-page .affi_table {
    width: 100%;
    min-width: 1080px;
    margin: 0;
    border-collapse: collapse;
    border-spacing: 0;
}

.dashboard.affiliate-page .affi_table thead th {
    position: sticky;
    top: 0;
    padding: 11px 12px;
    background: var(--ds-surface-2);
    border-bottom: 1px solid var(--ds-border);
    color: var(--ds-text-muted);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.dashboard.affiliate-page .affi_table tbody td {
    padding: 11px 12px;
    border-bottom: 1px solid var(--ds-border);
    color: var(--ds-text);
    font-size: 12.5px;
    white-space: nowrap;
    vertical-align: middle;
}

.dashboard.affiliate-page .affi_table tbody tr:hover td {
    background: var(--ds-surface-2);
}

.dashboard.affiliate-page .affi_table tfoot td {
    padding: 12px;
    background: linear-gradient(90deg, rgba(192, 4, 222, 0.08) 0%, rgba(63, 38, 217, 0.04) 100%);
    border-top: 1px solid var(--ds-border);
    color: var(--ds-text);
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
}

.dashboard.affiliate-page .affi_total_label {
    text-align: right;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-size: 11px !important;
    color: var(--ds-text-muted) !important;
}

.dashboard.affiliate-page .affi_trade_id {
    color: var(--ds-primary);
    font-weight: 600;
}

.dashboard.affiliate-page .affi_trade_pair {
    font-weight: 600;
}

.dashboard.affiliate-page .affi_level_chip {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
    border-radius: 999px;
    color: #ffffff;
    font-size: 10.5px;
    font-weight: 600;
    white-space: nowrap;
}

.dashboard.affiliate-page .affi_profit_cell {
    color: var(--ds-success);
    font-weight: 700;
}

.dashboard.affiliate-page .affi_history__loading {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 34px 16px;
}

/* pagination */
.dashboard.affiliate-page .affi_pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    border-top: 1px solid var(--ds-border);
}

.dashboard.affiliate-page .affi_page_btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 34px;
    padding: 0 14px;
    background: var(--ds-surface-2);
    border: 1px solid var(--ds-border);
    border-radius: 9px;
    color: var(--ds-text);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background var(--ds-transition), border-color var(--ds-transition), color var(--ds-transition);
}

.dashboard.affiliate-page .affi_page_btn svg {
    width: 14px;
    height: 14px;
}

.dashboard.affiliate-page .affi_page_btn:hover:not(:disabled) {
    background: #ffffff;
    border-color: rgba(192, 4, 222, 0.45);
    color: #c004de;
}

.dashboard.affiliate-page .affi_page_btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.dashboard.affiliate-page .affi_page_info {
    color: var(--ds-text-muted);
    font-size: 12.5px;
    font-weight: 500;
}

/* --------------------------------------------------------- responsive */

@media (max-width: 991.98px) {
    .dashboard.affiliate-page .affi_layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .dashboard.affiliate-page .team_container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard.affiliate-page .affi_history__filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard.affiliate-page .affi_btn_reset {
        width: 100%;
    }
}

@media (max-width: 575.98px) {
    .dashboard.affiliate-page .affi-hero {
        padding: 18px 16px;
    }

    .dashboard.affiliate-page .affi-hero h1 {
        font-size: 26px;
    }

    .dashboard.affiliate-page .affi-hero h1 img {
        height: 24px;
        width: 24px;
        max-width: 24px;
    }

    .dashboard.affiliate-page .affi-hero__glyph {
        display: none;
    }

    .dashboard.affiliate-page .team_container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .dashboard.affiliate-page .team_box {
        padding: 12px;
    }

    .dashboard.affiliate-page .team_box h4 {
        font-size: 20px;
    }

    .dashboard.affiliate-page .team_box__value {
        padding: 2px 7px;
        font-size: 10px;
    }

    .dashboard.affiliate-page .link_header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .dashboard.affiliate-page .refer_bonus {
        text-align: left;
    }

    .dashboard.affiliate-page .affi_card__head,
    .dashboard.affiliate-page .link_header {
        padding: 12px 14px;
    }

    .dashboard.affiliate-page .refer_body {
        padding: 14px;
    }

    .dashboard.affiliate-page .refer_members ul {
        padding: 4px 8px 8px;
    }

    .dashboard.affiliate-page .member_desc p {
        font-size: 13px;
    }

    .dashboard.affiliate-page .member_earn {
        font-size: 12px;
    }

    .dashboard.affiliate-page .affi_history__filters {
        grid-template-columns: minmax(0, 1fr);
        padding: 12px 14px;
    }

    .dashboard.affiliate-page .affi_pagination {
        flex-wrap: wrap;
        justify-content: center;
        padding: 12px 14px;
    }
}
</style>

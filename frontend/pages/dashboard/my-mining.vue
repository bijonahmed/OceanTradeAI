<template>
    <div class="dashboard show my-mining-page">
        <title>My Mining</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />

                <header class="mm-head">
                    <div class="mm-head__text">
                        <p class="mm-eyebrow">Mining</p>
                        <h1 class="mm-title">My Mining</h1>
                        <p class="mm-sub">Run cycles, boost your levels and claim mining rewards.</p>
                    </div>
                    <div class="mm-head__balance">
                        <span>OCN Token</span>
                        <strong>{{ formatAmount(ocnToken) }}</strong>
                    </div>
                </header>

                <div class="mm-loading" v-if="loading && !rentals.length">
                    <Loader />
                </div>

                <template v-else>
                    <section class="mm-empty" v-if="!rentals.length">
                        <h2>No mining rentals yet</h2>
                        <p>Pick a machine and rent a package to start mining.</p>
                        <nuxt-link to="/dashboard/pricing" class="mm-btn mm-btn--primary">Browse plans</nuxt-link>
                    </section>

                    <template v-else>
                        <section class="mm-grid">
                            <article class="mm-card" v-for="rental in rentals" :key="rental.id">
                                <header class="mm-card__head">
                                    <div class="mm-card__machine">
                                        <img :src="machineImage(rental)" :alt="rental.machine?.name || 'Mining machine'"
                                            @error="(e) => (e.target.style.display = 'none')" />
                                        <div>
                                            <h3>{{ rental.machine?.name || 'Mining machine' }}</h3>
                                            <p>{{ packageLabel(rental) }}</p>
                                        </div>
                                    </div>
                                    <span class="mm-badge" :class="'mm-badge--' + rental.status">{{ rental.status }}</span>
                                </header>

                                <ul class="mm-stats">
                                    <li>
                                        <strong>{{ formatDuration(rental.effective_duration_seconds) }}</strong>
                                        <span>Cycle duration</span>
                                    </li>
                                    <li>
                                        <strong>{{ formatAmount(rental.effective_power_per_second) }}</strong>
                                        <span>Power / sec</span>
                                    </li>
                                    <li>
                                        <strong>{{ formatAmount(rental.cycle_reward) }}</strong>
                                        <span>Reward / cycle</span>
                                    </li>
                                    <li>
                                        <strong>{{ formatDate(rental.expires_at) }}</strong>
                                        <span>Expires</span>
                                    </li>
                                </ul>

                                <!-- Boost upgrades -->
                                <div class="mm-boosts">
                                    <div class="mm-boost" v-for="type in ['duration', 'power']" :key="type">
                                        <div class="mm-boost__top">
                                            <div>
                                                <p class="mm-boost__label">{{ type === 'duration' ? 'Duration Boost' : 'Power Boost' }}</p>
                                                <p class="mm-boost__level">
                                                    Level {{ boostInfo(rental, type).current }}
                                                    <template v-if="boostInfo(rental, type).max"> / {{ boostInfo(rental, type).max }}</template>
                                                </p>
                                            </div>
                                            <button type="button" class="mm-btn mm-btn--upgrade"
                                                :disabled="rental.status !== 'active' || boostInfo(rental, type).isMax || upgrading === rental.id + ':' + type || boostInfo(rental, type).nextCost === null || (boostInfo(rental, type).nextCost !== null && Number(upgradeBalance) + 0.00000001 < Number(boostInfo(rental, type).nextCost))"
                                                @click="upgrade(rental, type)">
                                                {{ upgradeLabel(rental, type) }}
                                            </button>
                                        </div>
                                        <p class="mm-boost__next" v-if="boostInfo(rental, type).isMax">
                                            Maximum level reached.
                                        </p>
                                        <p class="mm-boost__next" v-else-if="boostInfo(rental, type).nextCost !== null">
                                            <template v-if="boostInfo(rental, type).nextValue !== null">Next level: {{
                                                type === 'duration'
                                                    ? formatDuration(boostInfo(rental, type).nextValue)
                                                    : formatAmount(boostInfo(rental, type).nextValue) + ' / sec'
                                                }} ·
                                            </template>
                                            Cost {{ formatAmount(boostInfo(rental, type).nextCost) }} Tokens
                                        </p>
                                        <p class="mm-boost__next" v-else>Upgrade information is not available.</p>
                                    </div>
                                </div>

                                <!-- Cycle controls -->
                                <div class="mm-cycle">
                                    <template v-if="runningCycle(rental)">
                                        <div class="mm-cycle__row">
                                            <p>Mining cycle running</p>
                                            <strong>{{ formatDuration(remainingSeconds(runningCycle(rental))) }} left</strong>
                                        </div>
                                        <div class="mm-progress">
                                            <div class="mm-progress__bar"
                                                :style="{ width: cycleProgress(runningCycle(rental)) + '%' }"></div>
                                        </div>
                                        <div class="mm-cycle__actions">
                                            <button type="button" class="mm-btn mm-btn--danger"
                                                :disabled="actionBusy === rental.id + ':stop'"
                                                @click="stopCycle(runningCycle(rental))">
                                                {{ actionBusy === rental.id + ':stop' ? 'Stopping...' : 'Stop mining' }}
                                            </button>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <div class="mm-cycle__row">
                                            <p v-if="claimableCycle(rental)">A finished cycle is ready to claim.</p>
                                            <p v-else-if="rental.status === 'active'">No mining cycle is running.</p>
                                            <p v-else>This rental is {{ rental.status }}.</p>
                                        </div>
                                        <div class="mm-cycle__actions">
                                            <button type="button" class="mm-btn mm-btn--gold"
                                                v-if="rental.status === 'active'"
                                                :disabled="actionBusy === rental.id + ':start'"
                                                @click="startCycle(rental)">
                                                {{ actionBusy === rental.id + ':start' ? 'Starting...' : (cyclesFor(rental.id).length ? 'Restart mining' : 'Start mining') }}
                                            </button>
                                            <button type="button" class="mm-btn mm-btn--success"
                                                v-if="claimableCycle(rental)"
                                                :disabled="actionBusy === rental.id + ':claim'"
                                                @click="claimCycle(claimableCycle(rental))">
                                                {{ actionBusy === rental.id + ':claim'
                                                    ? 'Claiming...'
                                                    : 'Claim ' + formatAmount(claimableCycle(rental).reward_amount) + ' Tokens' }}
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </article>
                        </section>

                        <!-- Cycle history -->
                        <section class="mm-history">
                            <h2>Mining History</h2>
                            <div class="mm-history__table">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Machine</th>
                                            <th>Started</th>
                                            <th>Planned</th>
                                            <th>Mined</th>
                                            <th>Power / sec</th>
                                            <th>Reward</th>
                                            <th>Status</th>
                                            <th>Claimed</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="cycle in cycles" :key="cycle.id">
                                            <td>{{ cycle.id }}</td>
                                            <td>{{ cycle.machine_name || '—' }}</td>
                                            <td>{{ formatDate(cycle.started_at) }}</td>
                                            <td>{{ formatDuration(cycle.planned_duration_seconds) }}</td>
                                            <td>{{ formatDuration(cycle.mined_seconds) }}</td>
                                            <td>{{ formatAmount(cycle.power_per_second) }}</td>
                                            <td>{{ formatAmount(cycle.reward_amount) }}</td>
                                            <td>
                                                <span class="mm-badge" :class="'mm-badge--' + cycle.status">{{ cycle.status }}</span>
                                            </td>
                                            <td>{{ cycle.claimed ? 'Yes' : 'No' }}</td>
                                        </tr>
                                        <tr v-if="!cycles.length">
                                            <td colspan="9">No mining cycles yet.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </template>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted, onUnmounted } from 'vue';
import { storeToRefs } from 'pinia';
import axios from 'axios';
import Swal from 'sweetalert2';
import DashboardSidebar from '~/layouts/DashboardSidebar.vue';
import DashboardHeader from '~/layouts/DashboardHeader.vue';
import { useDashboardHeaderStore } from '~~/stores/dashboardHeader';

definePageMeta({
    middleware: 'is-logged-out',
});

const apiOrigin = (() => {
    const base = axios.defaults.baseURL || '';
    return base.replace(/\/api\/?$/, '');
})();

const loading = ref(true);
// OCN token, same store/value the DashboardHeader displays.
const headerStore = useDashboardHeaderStore();
const { showocntoken: ocnToken } = storeToRefs(headerStore);
// Wallet that boost upgrades actually debit (users.available_balance).
const upgradeBalance = ref(0);
const rentals = ref([]);
const cycles = ref([]);
const now = ref(Date.now());
const upgrading = ref('');
const actionBusy = ref('');
// Flat token charge for one boost level-up (duration and power cost the same).
const boostUpgradeCost = ref(1000);
const configs = reactive({});

let tickTimer = null;
let refreshTimer = null;

/* ------------------------ Formatting ------------------------ */
const formatAmount = (value) => {
    const n = Number(value);
    if (!Number.isFinite(n)) return '0';
    return String(parseFloat(n.toFixed(8)));
};

const formatDuration = (totalSeconds) => {
    const s = Math.max(0, Math.round(Number(totalSeconds) || 0));
    const h = Math.floor(s / 3600);
    const m = Math.floor((s % 3600) / 60);
    const r = s % 60;
    if (h) return `${h}h ${m}m ${r}s`;
    if (m) return `${m}m ${r}s`;
    return `${r}s`;
};

const formatDate = (value) => {
    if (!value) return '—';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return String(value);
    return d.toLocaleString();
};

const packageLabel = (rental) => {
    const name = rental.package?.package_name;
    const days = rental.duration_days || rental.package?.duration_days;
    return name ? `${name} · ${days} days` : `${days} days`;
};

const machineImage = (rental) => {
    const image = rental.machine?.image;
    if (!image) return '/assets/images/mining.png';
    if (/^https?:\/\//i.test(image)) return image;
    return apiOrigin + (image.startsWith('/') ? image : '/' + image);
};

/* ------------------------ Helpers ------------------------ */
const makeRequestId = (prefix) => prefix + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);

const notify = (icon, title) => {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
    });
    Toast.fire({ icon, title });
};

const errorAlert = (error, fallback) => {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: error?.response?.data?.message || fallback,
        confirmButtonText: 'OK',
    });
};

const cyclesFor = (rentalId) => cycles.value.filter((c) => Number(c.rental_id) === Number(rentalId));

const runningCycle = (rentalId) => cyclesFor(rentalId).find((c) => c.status === 'running') || null;

const claimableCycle = (rentalId) => cyclesFor(rentalId).find((c) => !c.claimed && c.status !== 'running') || null;

const remainingSeconds = (cycle) => {
    if (!cycle) return 0;
    const end = new Date(cycle.ends_at).getTime();
    if (!Number.isFinite(end)) return 0;
    return Math.max(0, Math.ceil((end - now.value) / 1000));
};

const cycleProgress = (cycle) => {
    if (!cycle) return 0;
    const start = new Date(cycle.started_at).getTime();
    const end = new Date(cycle.ends_at).getTime();
    if (!Number.isFinite(start) || !Number.isFinite(end) || end <= start) return 0;
    const p = ((now.value - start) / (end - start)) * 100;
    return Math.max(0, Math.min(100, p));
};

// Centralized, machine-based token charge for one boost level-up.
// Both Duration Boost and Power Boost cost the same for a given machine.
const MACHINE_UPGRADE_TOKEN_PRICES = {
    'Dolphin Digger': 1000,
    'Shark Driller': 1500,
    'Orca Drillmaster': 2500,
    'Whale Excavator': 4000,
};

const machineUpgradeCost = (rental) => {
    const name = String(rental?.machine?.name || '').trim().toLowerCase();
    const match = Object.keys(MACHINE_UPGRADE_TOKEN_PRICES).find(
        (key) => key.trim().toLowerCase() === name
    );
    return match ? MACHINE_UPGRADE_TOKEN_PRICES[match] : null;
};

const boostInfo = (rental, type) => {
    const cfg = configs[rental.machine?.id]?.boost_configs?.[type];
    const current = Number(type === 'duration' ? rental.duration_boost_level : rental.power_boost_level) || 1;
    const cost = machineUpgradeCost(rental);

    if (!cfg) {
        // Machine config not loaded (or request failed): use the machine-based charge.
        return { current, max: null, isMax: false, nextCost: cost, nextValue: null };
    }

    const max = Number(cfg.max_level) || 1;
    const isMax = current >= max;
    const row = (cfg.levels || []).find((l) => Number(l.level) === current + 1);
    const base = Number(cfg.base_value) || 0;
    const nextValue = row ? base * (1 + (current * Number(row.percentage)) / 100) : null;

    return {
        current,
        max,
        isMax,
        nextCost: isMax ? null : cost,
        nextValue,
    };
};

const upgradeLabel = (rental, type) => {
    if (upgrading.value === rental.id + ':' + type) return 'Upgrading...';
    const info = boostInfo(rental, type);
    if (info.isMax) return 'Max level';
    if (info.nextCost === null) return 'Upgrade';
    return `Upgrade · ${formatAmount(info.nextCost)} Tokens`;
};

/* ------------------------ Data ------------------------ */
const loadConfigs = async (list) => {
    const ids = [...new Set(list.map((r) => r.machine?.id).filter(Boolean))];
    await Promise.all(
        ids.filter((id) => !(id in configs)).map(async (id) => {
            try {
                const res = await axios.get(`/category/minningCategoryrow/${id}`);
                configs[id] = res.data?.data || null;
            } catch (e) {
                configs[id] = null;
            }
        })
    );
};

const refresh = async () => {
    await headerStore.load();
    try {
        const [rentalsRes, cyclesRes] = await Promise.all([
            axios.get('/mining/rentals'),
            axios.get('/mining/cycles', { params: { page: 1, pageSize: 50 } }),
        ]);

        rentals.value = Array.isArray(rentalsRes.data?.data) ? rentalsRes.data.data : [];
        upgradeBalance.value = Number(rentalsRes.data?.available_balance) || 0;
        const ab = Number(rentalsRes.data?.available_balance);
        if (Number.isFinite(ab)) ocnToken.value = ab;
        boostUpgradeCost.value = Number(rentalsRes.data?.boost_upgrade_cost) || 1000;
        cycles.value = Array.isArray(cyclesRes.data?.data) ? cyclesRes.data.data : [];

        await loadConfigs(rentals.value);
    } catch (error) {
        console.error('Error loading mining data:', error);
    } finally {
        loading.value = false;
    }
};

/* ------------------------ Actions ------------------------ */
const upgrade = async (rental, type) => {
    const key = rental.id + ':' + type;
    if (upgrading.value) return;

    const info = boostInfo(rental, type);
    if (info.isMax) return;

    const cost = Number(info.nextCost);
    if (!Number.isFinite(cost) || cost <= 0) {
        errorAlert(null, 'Upgrade price is not available for this machine.');
        return;
    }
    const label = type === 'duration' ? 'Duration' : 'Power';

    if (Number(upgradeBalance.value) + 0.00000001 < cost) {
        Swal.fire({
            icon: 'error',
            title: 'Insufficient balance',
            text: `You need ${formatAmount(cost)} Tokens to upgrade this ${label} boost.`,
            confirmButtonText: 'OK',
        });
        return;
    }

    upgrading.value = key;
    try {
        const confirm = await Swal.fire({
            icon: 'question',
            title: `Upgrade ${label} Boost?`,
            html: `Level <strong>${info.current}</strong> &rarr; <strong>${info.current + 1}</strong><br>` +
                `Cost: <strong>${formatAmount(cost)} Tokens</strong>`,
            showCancelButton: true,
            confirmButtonText: 'Yes, upgrade',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#5b45cc',
        });

        if (!confirm.isConfirmed) return;

        const res = await axios.post('/mining/upgrade', {
            rental_id: rental.id,
            boost_type: type,
            request_id: makeRequestId('upg'),
        });
        const newBalance = Number(res.data?.balance);
        if (Number.isFinite(newBalance)) {
            ocnToken.value = newBalance;
            upgradeBalance.value = newBalance;
        }
        notify('success', `${label} boost upgraded to level ${res.data?.level} · -${formatAmount(res.data?.token_cost ?? cost)} Tokens.`);
        await refresh();
    } catch (error) {
        errorAlert(error, 'Could not upgrade this boost.');
    } finally {
        upgrading.value = '';
    }
};

const startCycle = async (rental) => {
    if (actionBusy.value) return;
    actionBusy.value = rental.id + ':start';
    try {
        const url = cyclesFor(rental.id).length ? '/mining/cycle/restart' : '/mining/cycle/start';
        await axios.post(url, { rental_id: rental.id });
        notify('success', 'Mining cycle started.');
        await refresh();
    } catch (error) {
        errorAlert(error, 'Could not start the mining cycle.');
    } finally {
        actionBusy.value = '';
    }
};

const stopCycle = async (cycle) => {
    if (!cycle || actionBusy.value) return;
    actionBusy.value = cycle.rental_id + ':stop';
    try {
        await axios.post('/mining/cycle/stop', { cycle_id: cycle.id });
        notify('success', 'Mining cycle stopped.');
        await refresh();
    } catch (error) {
        errorAlert(error, 'Could not stop the mining cycle.');
    } finally {
        actionBusy.value = '';
    }
};

const claimCycle = async (cycle) => {
    if (!cycle || actionBusy.value) return;
    actionBusy.value = cycle.rental_id + ':claim';
    try {
        const res = await axios.post('/mining/cycle/complete', { cycle_id: cycle.id });
        notify('success', `Reward claimed: ${formatAmount(res.data?.reward_credited ?? cycle.reward_amount)} Tokens.`);
        await refresh();
    } catch (error) {
        errorAlert(error, 'Could not claim this reward.');
    } finally {
        actionBusy.value = '';
    }
};

onMounted(async () => {
    await headerStore.load();
    await refresh();
    tickTimer = setInterval(() => {
        now.value = Date.now();
    }, 1000);
    // Refresh cycle state so finished cycles become claimable.
    refreshTimer = setInterval(() => {
        if (!actionBusy.value && !upgrading.value) refresh();
    }, 15000);
});

onUnmounted(() => {
    if (tickTimer) clearInterval(tickTimer);
    if (refreshTimer) clearInterval(refreshTimer);
});
</script>

<style scoped>
.my-mining-page {
    --m-navy: #0b1a33;
    --m-gold: #e0aa48;
    --m-gold-2: #ffdc92;
    --m-blue: #4f9dff;
    --m-line: #e6eaf2;
    --m-ink: #101a2b;
    --m-muted: #67738a;
    --m-radius: 18px;
    background:
        radial-gradient(900px 420px at 100% -10%, rgba(79, 157, 255, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(224, 170, 72, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--m-ink);
}

.my-mining-page > .dashboard_main_content {
    min-width: 0;
}

.my-mining-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.my-mining-page .mm-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 18px;
    padding: 22px 24px;
    border-radius: 22px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(224, 170, 72, 0.34), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(79, 157, 255, 0.4), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #2b1f63 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.my-mining-page .mm-eyebrow {
    margin: 0 0 6px;
    color: var(--m-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.my-mining-page .mm-title {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
}

.my-mining-page .mm-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

.my-mining-page .mm-head__balance {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 10px 18px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.12);
}

.my-mining-page .mm-head__balance span {
    color: rgba(233, 240, 255, 0.8);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.my-mining-page .mm-head__balance strong {
    color: #ffffff;
    font-size: 17px;
    font-weight: 800;
}

.my-mining-page .mm-loading,
.my-mining-page .mm-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 46px 24px;
    text-align: center;
    color: var(--m-muted);
}

.my-mining-page .mm-empty h2 {
    margin: 0;
    color: var(--m-navy);
    font-size: 18px;
    font-weight: 700;
}

.my-mining-page .mm-empty p {
    margin: 0;
}

.my-mining-page .mm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
    gap: 18px;
    width: 100%;
    margin-bottom: 22px;
}

.my-mining-page .mm-card {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 18px;
    border: 1px solid var(--m-line);
    border-radius: var(--m-radius);
    background: #ffffff;
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
}

.my-mining-page .mm-card__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.my-mining-page .mm-card__machine {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.my-mining-page .mm-card__machine img {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: 13px;
    border: 1px solid var(--m-line);
    background: #f4f7fc;
}

.my-mining-page .mm-card__machine h3 {
    margin: 0;
    color: var(--m-navy);
    font-size: 16px;
    font-weight: 700;
}

.my-mining-page .mm-card__machine p {
    margin: 2px 0 0;
    color: var(--m-muted);
    font-size: 12px;
}

.my-mining-page .mm-badge {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    text-transform: capitalize;
    white-space: nowrap;
    background: #f1f4f9;
    border: 1px solid var(--m-line);
    color: var(--m-muted);
}

.my-mining-page .mm-badge--active,
.my-mining-page .mm-badge--completed {
    background: #e8f7ef;
    border-color: #cdeeda;
    color: #15803d;
}

.my-mining-page .mm-badge--running {
    background: #e8f2ff;
    border-color: #cfe1fb;
    color: #1d4ed8;
}

.my-mining-page .mm-badge--stopped,
.my-mining-page .mm-badge--expired {
    background: #fff5e6;
    border-color: #f5deb4;
    color: #9a6412;
}

.my-mining-page .mm-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 8px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.my-mining-page .mm-stats li {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    padding: 9px 4px;
    border: 1px solid var(--m-line);
    border-radius: 12px;
    background: #fbfcfe;
    text-align: center;
}

.my-mining-page .mm-stats strong {
    color: var(--m-navy);
    font-size: 12.5px;
    font-weight: 700;
    word-break: break-word;
}

.my-mining-page .mm-stats span {
    color: var(--m-muted);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.my-mining-page .mm-boosts {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.my-mining-page .mm-boost {
    padding: 12px 14px;
    border: 1px solid var(--m-line);
    border-radius: 14px;
    background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
}

.my-mining-page .mm-boost__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.my-mining-page .mm-boost__label {
    margin: 0;
    color: var(--m-navy);
    font-size: 13px;
    font-weight: 700;
}

.my-mining-page .mm-boost__level {
    margin: 2px 0 0;
    color: var(--m-muted);
    font-size: 11.5px;
}

.my-mining-page .mm-boost__next {
    margin: 8px 0 0;
    color: var(--m-muted);
    font-size: 11.5px;
}

.my-mining-page .mm-cycle {
    padding: 12px 14px;
    border: 1px solid var(--m-line);
    border-radius: 14px;
    background: #fbfcfe;
}

.my-mining-page .mm-cycle__row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 12.5px;
    color: var(--m-muted);
}

.my-mining-page .mm-cycle__row p {
    margin: 0;
}

.my-mining-page .mm-cycle__row strong {
    color: var(--m-navy);
}

.my-mining-page .mm-progress {
    height: 8px;
    margin-bottom: 10px;
    border-radius: 999px;
    background: #e9eef7;
    overflow: hidden;
}

.my-mining-page .mm-progress__bar {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #9cc9ff, #4f9dff 45%, #e0aa48);
    transition: width 0.4s linear;
}

.my-mining-page .mm-cycle__actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.my-mining-page .mm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 16px;
    border: 0;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.my-mining-page .mm-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    filter: saturate(1.08);
}

.my-mining-page .mm-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.my-mining-page .mm-btn--primary,
.my-mining-page .mm-btn--upgrade {
    background: linear-gradient(135deg, #cfc4ff 0%, #8b6bff 45%, #5b45cc 100%);
    color: #170f3d;
}

.my-mining-page .mm-btn--gold {
    background: linear-gradient(135deg, #ffdc92 0%, #e0aa48 45%, #b7822c 100%);
    color: #3a2705;
}

.my-mining-page .mm-btn--success {
    background: linear-gradient(135deg, #9bf3d8 0%, #3ee0b0 45%, #1b9e79 100%);
    color: #053a2c;
}

.my-mining-page .mm-btn--danger {
    background: #fde8ec;
    color: #a5152c;
}

.my-mining-page .mm-history {
    width: 100%;
    padding: 18px;
    border: 1px solid var(--m-line);
    border-radius: var(--m-radius);
    background: #ffffff;
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
}

.my-mining-page .mm-history h2 {
    margin: 0 0 12px;
    color: var(--m-navy);
    font-size: 17px;
    font-weight: 700;
}

.my-mining-page .mm-history__table {
    width: 100%;
    overflow-x: auto;
}

.my-mining-page .mm-history__table table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
}

.my-mining-page .mm-history__table th,
.my-mining-page .mm-history__table td {
    padding: 9px 10px;
    border-bottom: 1px solid var(--m-line);
    text-align: left;
    white-space: nowrap;
}

.my-mining-page .mm-history__table th {
    color: var(--m-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

@media (max-width: 991px) {
    .my-mining-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }
}

@media (max-width: 767px) {
    .my-mining-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .my-mining-page .mm-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .my-mining-page .mm-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>

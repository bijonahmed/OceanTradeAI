<template>
    <div class="dashboard show pricing-page">
        <title>Pricing</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="pr-head">
                    <span class="pr-head__glow pr-head__glow--a"></span>
                    <span class="pr-head__glow pr-head__glow--b"></span>

                    <div class="pr-head__text">
                        <p class="pr-eyebrow">Mining</p>
                        <h1 class="pr-title">Pricing Plans</h1>
                        <p class="pr-sub">Pick a machine, start mining OCN and boost the runs already in progress.</p>
                    </div>

                    <div class="pr-chip" v-if="!loading && categoryData.length">
                        <span class="pr-chip__dot"></span>
                        {{ activeCount }} active · {{ categoryData.length }} plans
                    </div>
                </header>

                <!-- Refresh failed but cached plans are on screen -->
                <div class="pr-note" v-if="stale && !loading && categoryData.length">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                        <path d="M12 8v4.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        <circle cx="12" cy="16" r="1" fill="currentColor" />
                    </svg>
                    <p>Couldn't refresh the plans — showing your last saved list.</p>
                    <button type="button" @click="fetchData">Retry</button>
                </div>

                <!-- Loading: a progress bar instead of the old full-page loader -->
                <section class="pr-progress" v-if="loading">
                    <div class="pr-progress__row">
                        <span class="pr-spin"></span>
                        <div class="pr-progress__meta">
                            <p class="pr-progress__label">Loading mining plans…</p>
                            <p class="pr-progress__hint">Fetching the latest prices and boost timers</p>
                        </div>
                        <span class="pr-progress__percent">{{ progress }}%</span>
                    </div>
                    <div class="pr-progress__track">
                        <div class="pr-progress__bar" :style="{ width: progress + '%' }"></div>
                    </div>
                </section>

                <!-- Error (nothing cached to fall back on) -->
                <section class="pr-state pr-state--error" v-else-if="error">
                    <span class="pr-state__ico">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 4.6 20.2 19H3.8L12 4.6Z" stroke="currentColor" stroke-width="1.8"
                                stroke-linejoin="round" />
                            <path d="M12 10v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            <circle cx="12" cy="16.8" r="1" fill="currentColor" />
                        </svg>
                    </span>
                    <h4>Couldn't load the plans</h4>
                    <p>{{ error }}</p>
                    <button type="button" class="pr-btn pr-btn--retry" @click="fetchData">Try again</button>
                </section>

                <!-- Empty -->
                <section class="pr-state" v-else-if="!categoryData.length">
                    <span class="pr-state__ico">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="4" y="5.5" width="16" height="13" rx="2.6" stroke="currentColor"
                                stroke-width="1.8" />
                            <path d="M8 10h8M8 14h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </span>
                    <h4>No plans available yet</h4>
                    <p>New mining machines will show up here as soon as they are published.</p>
                </section>

                <!-- Plans -->
                <section class="pr-grid" v-else>
                    <article class="pr-card" :class="'pr-card--' + tones[index % tones.length]"
                        v-for="(v, index) in categoryData" :key="v.id">

                        <header class="pr-card__head">
                            <span class="pr-card__num">{{ String(v.id).padStart(2, '0') }}</span>
                            <div class="pr-card__id">
                                <h4 class="pr-card__title">{{ v.name }}</h4>
                                <p class="pr-card__rate">{{ formatRate(v.minining_amount_per_secnd) }} OCN / sec</p>
                            </div>
                            <span class="pr-badge" :class="isActive(v) ? 'pr-badge--on' : 'pr-badge--off'">
                                {{ isActive(v) ? 'Boosting' : 'Available' }}
                            </span>
                        </header>

                        <!-- Dark media panel keeps the machine art and the
                             countdown timer's white text readable -->
                        <div class="pr-card__media" :class="{ 'pr-card__media--live': isActive(v) }">
                            <template v-if="isActive(v)">
                                <CountdownTimerCat1 v-if="v.id == 1" :id="v.id" />
                                <CountdownTimerCat2 v-else-if="v.id == 2" :id="v.id" />
                                <CountdownTimerCat3 v-else-if="v.id == 3" :id="v.id" />
                                <CountdownTimerCat4 v-else-if="v.id == 4" :id="v.id" />
                                <div class="img_machine" v-else>
                                    <img :src="machineImage(v)" :alt="v.name" />
                                </div>
                            </template>
                            <div class="img_machine" v-else>
                                <img :src="machineImage(v)" :alt="v.name" />
                            </div>
                        </div>

                        <ul class="pr-stats">
                            <li>
                                <strong>{{ v.duration_in_hour || '—' }}h</strong>
                                <span>Run cycle</span>
                            </li>
                            <li>
                                <strong>{{ formatRate(v.minining_amount_per_secnd) }}</strong>
                                <span>OCN / sec</span>
                            </li>
                            <li>
                                <strong>{{ isActive(v) ? formatDate(v.enddate) : 'Open' }}</strong>
                                <span>{{ isActive(v) ? 'Run ends' : 'Ready to buy' }}</span>
                            </li>
                        </ul>

                        <p class="pr-offer" v-if="v.offer_description">{{ v.offer_description }}</p>

                        <!-- Dynamic pricing from mining_machines / mining_rental_packages /
                             mining_boost_configurations / mining_boost_levels /
                             mining_upgrade_costs -->
                        <div class="pr-pricing" v-if="hasPricing(v)">
                            <div class="pr-pricing__block" v-if="packagesFor(v).length">
                                <p class="pr-pricing__title">Rental packages</p>
                                <ul class="pr-pricing__list">
                                    <li v-for="pkg in packagesFor(v)" :key="pkg.id">
                                        <span>{{ pkg.package_name || (pkg.duration_days + ' Days') }}</span>
                                        <strong>{{ formatAmount(pkg.price) }} USDT</strong>
                                    </li>
                                </ul>
                            </div>

                            <div class="pr-pricing__block" v-if="boostTypes(v).length">
                                <p class="pr-pricing__title">Boost upgrades</p>
                                <div v-for="type in boostTypes(v)" :key="type" class="pr-pricing__boost">
                                    <p class="pr-pricing__boost-name">
                                        {{ type === 'duration' ? 'Duration Boost' : 'Power Boost' }}
                                        <span v-if="boostConfig(v, type)">
                                            (max level {{ boostConfig(v, type).max_level }})
                                        </span>
                                    </p>
                                    <ul class="pr-pricing__list" v-if="upgradeLevels(v, type).length">
                                        <li v-for="level in upgradeLevels(v, type)" :key="level.level">
                                            <span>Level {{ level.level }}</span>
                                            <strong>{{ formatAmount(level.token_cost) }} Tokens</strong>
                                        </li>
                                    </ul>
                                    <p class="pr-pricing__empty" v-else>No paid upgrades configured.</p>
                                </div>
                            </div>
                        </div>

                        <footer class="pr-card__foot">
                            <nuxt-link v-if="!isActive(v)" :to="`/dashboard/miningcategory/${v.slug || v.id}`"
                                class="pr-btn pr-btn--buy">
                                Buy plan
                            </nuxt-link>
                            <nuxt-link v-else :to="`/dashboard/my-mining`" class="pr-btn pr-btn--boost">
                                My Mining
                            </nuxt-link>
                        </footer>
                    </article>
                </section>

            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

definePageMeta({
    middleware: 'is-logged-out',
});

// ---------------------------------------------------------------------------
// State
// ---------------------------------------------------------------------------
const CACHE_KEY = 'pricingMainCategoriesCacheV1';
const tones = ['blue', 'violet', 'mint', 'gold'];

const loading = ref(true);
const error = ref('');
const stale = ref(false);   // refresh failed, cached plans still on screen
const progress = ref(0);
const categoryData = ref([]);
const rentals = ref([]);
const configs = reactive({});

let progressTimer = null;

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------
const isActive = (v) => !!(v && v.enddate && v.enddate !== '');

const activeCount = computed(() => categoryData.value.filter(isActive).length);

const machineImage = (v) => {
    const image = v && v.image;
    if (image) {
        if (/^https?:\/\//i.test(image)) return image;
        return apiOrigin + (image.startsWith('/') ? image : '/' + image);
    }
    const id = Number(v && v.id);
    return id >= 1 && id <= 4 ? `/assets/images/${id}.png` : '/assets/images/mining.png';
};

const formatRate = (value) => {
    const n = parseFloat(value);
    if (!Number.isFinite(n)) return '—';
    return String(Math.round(n * 100) / 100);
};

const formatDate = (value) => {
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return String(value || '—');
    return date.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
};

// ---------------------------------------------------------------------------
// Progress bar - only visible while there is nothing cached to paint yet.
// Climbs towards 92% so it always looks alive but never pretends to finish.
// ---------------------------------------------------------------------------
const startProgress = () => {
    if (progressTimer) return;
    progress.value = 8;
    progressTimer = setInterval(() => {
        const step = Math.max(1, Math.round((92 - progress.value) / 7));
        progress.value = Math.min(92, progress.value + step);
    }, 160);
};

const stopProgress = () => {
    if (progressTimer) {
        clearInterval(progressTimer);
        progressTimer = null;
    }
};

// ---------------------------------------------------------------------------
// Dynamic pricing (machines -> rental packages + boost/upgrade costs)
// ---------------------------------------------------------------------------
const apiOrigin = (() => {
    const base = axios.defaults.baseURL || '';
    return base.replace(/\/api\/?$/, '');
})();

const machineConfig = (v) => (v && v.id) ? (configs[v.id] || null) : null;

const loadConfigs = async (list) => {
    const items = Array.isArray(list) ? list : [];
    const ids = [...new Set(items.map((v) => v && v.id).filter(Boolean))];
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

const packagesFor = (v) => {
    const cfg = machineConfig(v);
    const list = Array.isArray(cfg?.rental_packages) ? cfg.rental_packages : (Array.isArray(cfg?.packages) ? cfg.packages : []);
    return list.filter((p) => p && (p.status === undefined || Number(p.status) !== 0));
};

const boostConfig = (v, type) => {
    const cfg = machineConfig(v);
    return cfg?.boost_configs?.[type] || null;
};

const boostTypes = (v) => ['duration', 'power'].filter((t) => !!boostConfig(v, t));

const upgradeLevels = (v, type) => {
    const cfg = boostConfig(v, type);
    if (!cfg || !Array.isArray(cfg.levels)) return [];
    return cfg.levels.filter((l) => Number(l.level) > 1);
};

const hasPricing = (v) => packagesFor(v).length > 0 || boostTypes(v).length > 0;

// ---------------------------------------------------------------------------
// Data - cache first (instant paint), network second (background refresh)
// ---------------------------------------------------------------------------
const readCache = () => {
    try {
        const rows = JSON.parse(localStorage.getItem(CACHE_KEY) || 'null');
        if (Array.isArray(rows) && rows.length) {
            categoryData.value = rows;
            return true;
        }
    } catch (e) {
        /* corrupted cache - ignore and fetch fresh */
    }
    return false;
};

const writeCache = (rows) => {
    try {
        localStorage.setItem(CACHE_KEY, JSON.stringify(rows));
    } catch (e) {
        /* storage full or blocked - the page still works without it */
    }
};

const fetchData = async () => {
    error.value = '';
    stale.value = false;
    const hasCache = categoryData.value.length > 0;

    if (!hasCache) {
        loading.value = true;
        startProgress();
    }

    try {
        const [machinesRes, rentalsRes] = await Promise.allSettled([
            axios.get('/category/allMiningCategoryes', { params: { page: 1, pageSize: 100, selectedFilter: 1 }, timeout: 15000 }),
            axios.get('/mining/rentals', { timeout: 15000 }),
        ]);

        let rows = [];
        if (machinesRes.status === 'fulfilled') {
            rows = Array.isArray(machinesRes.value.data && machinesRes.value.data.data) ? machinesRes.value.data.data : [];
        } else {
            console.error('Error fetching pricing plans:', machinesRes.reason);
            try {
                const response = await axios.get('/category/getMiningMainCategorys', { timeout: 15000 });
                rows = Array.isArray(response.data && response.data.data) ? response.data.data : [];
            } catch (e) {
                console.error('Error fetching legacy pricing plans:', e);
            }
        }

        if (rentalsRes.status === 'fulfilled') {
            rentals.value = Array.isArray(rentalsRes.value.data && rentalsRes.value.data.data) ? rentalsRes.value.data.data : [];
        }

        const activeByMachine = new Map();
        rentals.value.forEach((r) => {
            const activeStatuses = ['active', 'running', '1', 1, true];
            if (activeStatuses.includes(r.status)) {
                const mid = r && r.machine ? r.machine.id : null;
                if (mid && !activeByMachine.has(mid)) activeByMachine.set(mid, r);
            }
        });
        rows.forEach((r) => {
            const rental = activeByMachine.get(r.id);
            r.enddate = rental ? (rental.expires_at || '') : (r.enddate || '');
        });

        categoryData.value = rows;
        writeCache(rows);
        await loadConfigs(rows);
    } catch (e) {
        console.error('Error fetching pricing plans:', e);
        if (hasCache) {
            stale.value = true; // keep the cached plans on screen
        } else {
            error.value = 'We could not reach the server. Check your connection and try again.';
        }
    } finally {
        loading.value = false;
        stopProgress();
    }
};

// Paint instantly from the previous visit - no loader at all when cached.
if (readCache()) {
    loading.value = false;
}

onMounted(() => {
    fetchData(); // shows the progress bar only when there was no cache
});

onUnmounted(stopProgress);
</script>

<style scoped>
/* ============================================================================
   Pricing — colorful redesign that matches Profile, Security and KYC.
   Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .pricing-page so other pages do not change.
   ========================================================================== */
.pricing-page {
    --p-navy: #0b1a33;
    --p-navy-2: #16386f;
    --p-gold: #e0aa48;
    --p-gold-2: #ffdc92;
    --p-blue: #4f9dff;
    --p-mint: #3ee0b0;
    --p-violet: #8b6bff;
    --p-line: #e6eaf2;
    --p-ink: #101a2b;
    --p-muted: #67738a;
    --p-danger: #e0344f;
    --p-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(79, 157, 255, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(224, 170, 72, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--p-ink);
}

/* ---------- Full width / full height layout ---------- */
.pricing-page > .dashboard_main_content {
    min-width: 0;
}

.pricing-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.pricing-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

/* ---------- Page head ---------- */
.pricing-page .pr-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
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

.pricing-page .pr-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.pricing-page .pr-head__glow--a {
    top: -60px;
    right: 8%;
    width: 190px;
    height: 190px;
    background: rgba(79, 157, 255, 0.5);
}

.pricing-page .pr-head__glow--b {
    bottom: -80px;
    left: 26%;
    width: 210px;
    height: 210px;
    background: rgba(224, 170, 72, 0.34);
}

.pricing-page .pr-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.pricing-page .pr-eyebrow {
    margin: 0 0 6px;
    color: var(--p-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.pricing-page .pr-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.pricing-page .pr-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

.pricing-page .pr-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    box-shadow: 0 12px 26px -20px rgba(0, 0, 0, 0.9);
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.pricing-page .pr-chip__dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #4ade80;
    box-shadow: 0 0 0 4px rgba(74, 222, 128, 0.25);
}

/* ---------- Stale-cache note ---------- */
.pricing-page .pr-note {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    padding: 12px 16px;
    border: 1px solid #f3ddb0;
    border-radius: 14px;
    background: linear-gradient(180deg, #fffaf0 0%, #fdf5e6 100%);
    color: #8a6412;
    font-size: 13px;
}

.pricing-page .pr-note svg {
    flex: 0 0 auto;
    width: 18px;
    height: 18px;
}

.pricing-page .pr-note p {
    flex: 1;
    margin: 0;
}

.pricing-page .pr-note button {
    padding: 6px 14px;
    border: 1px solid #e7c989;
    border-radius: 999px;
    background: #ffffff;
    color: #8a6412;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease;
}

.pricing-page .pr-note button:hover {
    background: #fff6e3;
    transform: translateY(-1px);
}

/* ---------- Loading progress bar ---------- */
.pricing-page .pr-progress {
    margin-bottom: 18px;
    padding: 20px 22px;
    border: 1px solid var(--p-line);
    border-radius: var(--p-radius);
    background:
        radial-gradient(120% 90% at 100% 0%, rgba(79, 157, 255, 0.14), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
}

.pricing-page .pr-progress__row {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 14px;
}

.pricing-page .pr-progress__meta {
    flex: 1;
    min-width: 0;
}

.pricing-page .pr-progress__label {
    margin: 0;
    color: var(--p-navy);
    font-size: 14.5px;
    font-weight: 700;
}

.pricing-page .pr-progress__hint {
    margin: 3px 0 0;
    color: var(--p-muted);
    font-size: 12.5px;
}

.pricing-page .pr-progress__percent {
    color: var(--p-blue);
    font-size: 15px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.pricing-page .pr-progress__track {
    position: relative;
    overflow: hidden;
    height: 9px;
    border-radius: 999px;
    background: #e9eef7;
}

.pricing-page .pr-progress__bar {
    position: relative;
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #9cc9ff, #4f9dff 40%, #e0aa48 85%, #ffdc92);
    background-size: 200% 100%;
    box-shadow: 0 0 14px rgba(79, 157, 255, 0.55);
    transition: width 0.25s ease;
    animation: pr-bar-shine 1.6s linear infinite;
}

@keyframes pr-bar-shine {
    to {
        background-position: -200% 0;
    }
}

/* ---------- Spinner ---------- */
.pricing-page .pr-spin {
    flex: 0 0 auto;
    width: 26px;
    height: 26px;
    border: 3px solid rgba(79, 157, 255, 0.22);
    border-top-color: var(--p-blue);
    border-radius: 50%;
    animation: pr-rotate 0.7s linear infinite;
}

@keyframes pr-rotate {
    to {
        transform: rotate(360deg);
    }
}

/* ---------- States (error / empty) ---------- */
.pricing-page .pr-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    margin-bottom: 18px;
    padding: 46px 24px;
    border: 1px dashed var(--p-line);
    border-radius: var(--p-radius);
    background: rgba(255, 255, 255, 0.78);
    text-align: center;
}

.pricing-page .pr-state__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    margin-bottom: 4px;
    border-radius: 16px;
    background: linear-gradient(140deg, #cfe6ff, var(--p-blue));
    box-shadow: 0 14px 28px -16px var(--p-blue);
    color: #062044;
}

.pricing-page .pr-state--error .pr-state__ico {
    background: linear-gradient(140deg, #ffd2d9, var(--p-danger));
    box-shadow: 0 14px 28px -16px var(--p-danger);
    color: #4a0713;
}

.pricing-page .pr-state__ico svg {
    width: 26px;
    height: 26px;
}

.pricing-page .pr-state h4 {
    margin: 0;
    color: var(--p-navy);
    font-size: 17px;
    font-weight: 700;
}

.pricing-page .pr-state p {
    max-width: 420px;
    margin: 0;
    color: var(--p-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* ---------- Plans grid ---------- */
.pricing-page .pr-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 18px;
    width: 100%;
}

.pricing-page .pr-card {
    --tone: #4f9dff;
    --tone-2: #a8d0ff;
    --tone-soft: rgba(79, 157, 255, 0.22);
    --tint: #f2f7ff;

    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 20px;
    border: 1px solid var(--p-line);
    border-radius: var(--p-radius);
    background:
        radial-gradient(120% 90% at 100% 0%, var(--tone-soft), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, var(--tint) 100%);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.pricing-page .pr-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 30px 56px -34px rgba(11, 26, 51, 0.75);
}

.pricing-page .pr-card--violet {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.22);
    --tint: #f4f1ff;
}

.pricing-page .pr-card--mint {
    --tone: #3ee0b0;
    --tone-2: #9bf3d8;
    --tone-soft: rgba(62, 224, 176, 0.24);
    --tint: #f0fdf9;
}

.pricing-page .pr-card--gold {
    --tone: #e0aa48;
    --tone-2: #ffdc92;
    --tone-soft: rgba(224, 170, 72, 0.24);
    --tint: #fffaf0;
}

.pricing-page .pr-card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--tone), var(--tone-2));
}

/* ---------- Card head ---------- */
.pricing-page .pr-card__head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}

.pricing-page .pr-card__num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: linear-gradient(140deg, var(--tone), var(--tone-2));
    box-shadow: 0 12px 24px -14px var(--tone);
    color: #0b1a33;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.02em;
}

.pricing-page .pr-card__id {
    min-width: 0;
}

.pricing-page .pr-card__title {
    margin: 0;
    color: var(--p-navy);
    font-size: 17px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.pricing-page .pr-card__rate {
    margin: 3px 0 0;
    color: var(--p-muted);
    font-size: 12.5px;
}

.pricing-page .pr-badge {
    margin-left: auto;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
    white-space: nowrap;
}

.pricing-page .pr-badge--on {
    background: #e8f7ef;
    border: 1px solid #cdeeda;
    color: #15803d;
}

.pricing-page .pr-badge--off {
    background: #f1f4f9;
    border: 1px solid var(--p-line);
    color: var(--p-muted);
}

/* ---------- Media panel (machine art / countdown timer) ---------- */
.pricing-page .pr-card__media {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 176px;
    padding: 14px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 15px;
    background:
        radial-gradient(120% 120% at 20% 0%, rgba(79, 157, 255, 0.28), transparent 60%),
        radial-gradient(120% 120% at 100% 100%, rgba(139, 107, 255, 0.3), transparent 60%),
        linear-gradient(160deg, #16386f 0%, #0b1a33 70%);
    text-align: center;
}

/* Flex children (the timer components' root nodes) must be allowed to
   shrink below their intrinsic width, otherwise a 1000px image could
   still force the panel wider than the card. */
.pricing-page .pr-card__media > :deep(div) {
    min-width: 0;
    max-width: 100%;
}

.pricing-page .pr-card__media--live {
    background:
        radial-gradient(120% 120% at 20% 0%, rgba(62, 224, 176, 0.26), transparent 60%),
        radial-gradient(120% 120% at 100% 100%, rgba(79, 157, 255, 0.3), transparent 60%),
        linear-gradient(160deg, #16386f 0%, #0b1a33 70%);
}

/* IMPORTANT: everything the countdown timers render lives inside child
   components (CountdownTimerCat1-4), whose internal nodes do NOT carry this
   page's scope attribute - plain scoped selectors such as `img[data-v-...]`
   never match them. `:deep()` is required, otherwise the 1000x1000 machine
   art renders at natural size and blows the card open. It also replaces the
   old global `.mechine img { width: 100% }` constraint that the previous
   markup relied on. */
.pricing-page .pr-card__media :deep(.img_machine) {
    width: 100%;
}

.pricing-page .pr-card__media :deep(.img_machine img) {
    width: 100%;
    max-height: 150px;
    object-fit: contain;
    border-radius: 10px;
}

/* The countdown components render white text - keep it readable on navy */
.pricing-page .pr-card__media :deep(.countTime),
.pricing-page .pr-card__media :deep(.sm_timer) {
    color: #ffffff;
}

.pricing-page .pr-card__media :deep(.t_box) {
    border-color: rgba(255, 255, 255, 0.55);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
}

.pricing-page .pr-card__media :deep(.sm_timer strong p) {
    color: rgba(233, 240, 255, 0.75);
    font-size: 11px;
}

/* "Mine" button of the timers - replaces the old `.mechine .btn_boost`
   rule (the .mechine wrapper is gone). The design system paints every
   .btn_boost with `background: var(--ds-primary) !important`, so this rule
   MUST also use !important (and it has higher specificity) or it loses.
   `background-image: none !important` in the global rule is overridden by
   the shorthand below for the same reason. */
.pricing-page .pr-card__media :deep(.btn_boost) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: min(240px, 100%);
    margin: 12px auto 0;
    padding: 10px 22px !important;
    background: linear-gradient(135deg, #ffdc92 0%, #e0aa48 48%, #b7822c 100%) !important;
    border: 1px solid transparent !important;
    border-radius: 999px !important;
    color: #3a2705 !important;
    font-weight: 700 !important;
    opacity: 1;
}

.pricing-page .pr-card__media :deep(.btn_boost:hover) {
    background: linear-gradient(135deg, #ffe6b0 0%, #edbc63 48%, #c48d33 100%) !important;
    color: #3a2705 !important;
}

/* ---------- Stats ---------- */
.pricing-page .pr-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
    margin: 14px 0 0;
    padding: 0;
    list-style: none;
}

.pricing-page .pr-stats li {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    padding: 10px 6px;
    border: 1px solid var(--p-line);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.85);
    text-align: center;
}

.pricing-page .pr-stats strong {
    color: var(--p-navy);
    font-size: 14px;
    font-weight: 700;
    line-height: 1.2;
    word-break: break-word;
}

.pricing-page .pr-stats span {
    color: var(--p-muted);
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

/* ---------- Dynamic pricing ---------- */
.pricing-page .pr-pricing {
    margin: 14px 0 0;
    padding: 12px 14px;
    border: 1px solid var(--p-line);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.7);
}

.pricing-page .pr-pricing__block {
    margin-bottom: 10px;
}

.pricing-page .pr-pricing__block:last-child {
    margin-bottom: 0;
}

.pricing-page .pr-pricing__title {
    margin: 0 0 6px;
    color: var(--p-navy);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.pricing-page .pr-pricing__list {
    margin: 0;
    padding: 0;
    list-style: none;
}

.pricing-page .pr-pricing__list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 6px 0;
    border-bottom: 1px dashed var(--p-line);
    color: var(--p-muted);
    font-size: 12.5px;
}

.pricing-page .pr-pricing__list li:last-child {
    border-bottom: none;
}

.pricing-page .pr-pricing__list strong {
    color: var(--p-navy);
    font-weight: 700;
}

.pricing-page .pr-pricing__boost {
    margin-bottom: 8px;
}

.pricing-page .pr-pricing__boost:last-child {
    margin-bottom: 0;
}

.pricing-page .pr-pricing__boost-name {
    margin: 0 0 4px;
    color: var(--p-muted);
    font-size: 12px;
    font-weight: 600;
}

.pricing-page .pr-pricing__empty {
    margin: 0;
    color: var(--p-muted);
    font-size: 12px;
    font-style: italic;
}

/* ---------- Offer note ---------- */
.pricing-page .pr-offer {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 12px 0 0;
    color: var(--p-muted);
    font-size: 12.5px;
    line-height: 1.55;
}

/* ---------- Footer button ---------- */
.pricing-page .pr-card__foot {
    margin-top: auto;
    padding-top: 16px;
}

.pricing-page .pr-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    min-height: 46px;
    padding: 12px 22px;
    border: 0;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
}

.pricing-page .pr-btn--buy {
    background: linear-gradient(135deg, #ffdc92 0%, #e0aa48 45%, #b7822c 100%);
    box-shadow: 0 18px 34px -18px rgba(224, 170, 72, 0.95);
    color: #3a2705;
}

.pricing-page .pr-btn--boost {
    background: linear-gradient(135deg, #cfc4ff 0%, #8b6bff 45%, #5b45cc 100%);
    box-shadow: 0 18px 34px -18px rgba(139, 107, 255, 0.95);
    color: #170f3d;
}

.pricing-page .pr-btn--retry {
    width: auto;
    min-height: 42px;
    margin-top: 8px;
    padding: 11px 26px;
    background: linear-gradient(135deg, #9cc9ff 0%, #4f9dff 45%, #2f6fd0 100%);
    box-shadow: 0 18px 34px -18px rgba(79, 157, 255, 0.95);
    color: #062044;
}

.pricing-page .pr-btn:hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
}

.pricing-page .pr-btn:active {
    transform: translateY(0) scale(0.99);
}

.pricing-page .pr-btn:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px var(--tone-soft, rgba(79, 157, 255, 0.35));
}

/* ---------- Responsive ---------- */
@media (max-width: 1199.98px) {
    .pricing-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991px) {
    .pricing-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .pricing-page .pr-title {
        font-size: 22px;
    }
}

@media (max-width: 767px) {
    .pricing-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .pricing-page .pr-head {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 14px;
        padding: 18px 18px 20px;
        border-radius: 18px;
    }

    .pricing-page .pr-chip {
        width: 100%;
        justify-content: center;
    }

    .pricing-page .pr-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .pricing-page .pr-card {
        padding: 16px;
    }

    .pricing-page .pr-progress {
        padding: 16px;
    }

    .pricing-page .pr-note {
        flex-wrap: wrap;
    }
}

@media (max-width: 575px) {
    .pricing-page .pr-title {
        font-size: 20px;
    }

    .pricing-page .pr-card__head {
        flex-wrap: wrap;
    }

    .pricing-page .pr-badge {
        margin-left: 0;
    }

    .pricing-page .pr-progress__row {
        flex-wrap: wrap;
    }

    .pricing-page .pr-progress__percent {
        margin-left: auto;
    }
}
</style>

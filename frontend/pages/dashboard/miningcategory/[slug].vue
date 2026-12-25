<template>
    <div class="dashboard show mining-page">
        <title>{{ machine?.name || 'Mining' }}</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">
                <DashboardHeader />
                <div class="mining-loading" v-if="loading">
                    <p class="mining-loading-text">Initialized your machine, be patient....</p>
                    <div class="mining-progress">
                        <div class="mining-progress-bar"></div>
                    </div>
                </div>

                <div class="dashboard__main">
                    <div class="section-faq style-5 mb-0">
                        <div class="faq__content">
                            <div class="flat-tabs mt-0">
                                <ul class="menu-tab">
                                    <li v-for="v in categoryData" :key="v.id" :class="{ active: String(v.id) === String(slugvalue) }">
                                        <h5><nuxt-link :to="`/dashboard/miningcategory/${v.id}`">{{ v.name
                                                }}</nuxt-link></h5>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <template v-if="machine">
                        <div class="mm-hero">
                            <div class="mm-hero__media">
                                <img :src="machineImage" :alt="machine.name" />
                            </div>
                            <div class="mm-hero__body">
                                <h1>{{ machine.name }}</h1>
                                <p v-if="machine.offer_description" class="mm-hero__desc">{{ machine.offer_description }}</p>
                                <ul class="mm-stats">
                                    <li>
                                        <strong>{{ machine.duration_in_hour }}h</strong>
                                        <span>Cycle duration</span>
                                    </li>
                                    <li>
                                        <strong>{{ formatAmount(machine.minining_amount_per_secnd) }}</strong>
                                        <span>Power / sec</span>
                                    </li>
                                    <li>
                                        <strong>{{ formatAmount(cycleReward) }}</strong>
                                        <span>Reward / cycle</span>
                                    </li>
                                    <li>
                                        <strong>{{ formatAmount(balance) }}</strong>
                                        <span>Your balance</span>
                                    </li>
                                </ul>
                                <ul class="mm-specs" v-if="machine.specifications && machine.specifications.length">
                                    <li v-for="(spec, i) in machine.specifications" :key="i">
                                        <span>{{ spec.label }}</span>
                                        <strong>{{ spec.value }}</strong>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="mm-note" v-if="activeRental">
                            <p>You already have an active rental for this machine.</p>
                            <nuxt-link to="/dashboard/my-mining">Open My Mining</nuxt-link>
                        </div>

                        <div class="pricing_section">
                            <div class="pricing_box" v-for="pkg in packages" :key="pkg.id">
                                <h1>{{ pkg.package_name || pkg.duration_days + ' Days' }}</h1>
                                <h4 class="price_">{{ formatAmount(pkg.price) }} USDT</h4>
                                <ul class="options">
                                    <li>{{ pkg.duration_days }} days rental</li>
                                    <li>Power {{ formatAmount(machine.minining_amount_per_secnd) }} / sec</li>
                                    <li>Cycle reward {{ formatAmount(cycleReward) }}</li>
                                    <li>Boost upgrades available after rent</li>
                                </ul>
                                <button class="btn-action-outline style-5" :disabled="!!activeRental || renting"
                                    @click="openRent(pkg)">
                                    {{ activeRental ? 'Already rented' : 'Rent' }}
                                </button>
                            </div>
                        </div>

                        <p v-if="!packages.length" class="mm-empty">No rental packages are available for this machine.</p>
                    </template>
                    <p v-else-if="!loading" class="mm-empty">{{ loadError || 'This machine is not available.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rent confirmation modal -->
    <div class="mm-modal" v-if="rentTarget" @click.self="rentTarget = null">
        <div class="mm-modal__card">
            <div class="mm-modal__head">
                <h5>Confirm Rental</h5>
                <button type="button" aria-label="Close" @click="rentTarget = null">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mm-modal__body">
                <p class="mm-modal__machine">{{ machine?.name }}</p>
                <ul class="mm-modal__list">
                    <li><span>Package</span><strong>{{ rentTarget.package_name || rentTarget.duration_days + ' Days' }}</strong></li>
                    <li><span>Duration</span><strong>{{ rentTarget.duration_days }} days</strong></li>
                    <li><span>Price</span><strong>{{ formatAmount(rentTarget.price) }} USDT</strong></li>
                    <li><span>Your balance</span><strong>{{ formatAmount(balance) }} USDT</strong></li>
                </ul>
                <p class="mm-modal__note">The rental price is taken from your USDT balance.</p>
            </div>
            <div class="mm-modal__foot">
                <button type="button" class="mm-btn mm-btn--ghost" @click="rentTarget = null" :disabled="renting">
                    Cancel
                </button>
                <button type="button" class="mm-btn mm-btn--primary" @click="confirmRent" :disabled="renting">
                    {{ renting ? 'Renting...' : 'Confirm Rent' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import Swal from "sweetalert2";
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";

definePageMeta({
    middleware: 'is-logged-out',
})

const route = useRoute();
const router = useRouter();

const loading = ref(true);
const loadError = ref('');
const machine = ref(null);
const balance = ref(0);
const categoryData = ref([]);
const rentals = ref([]);
const slugvalue = ref('');
const renting = ref(false);
const rentTarget = ref(null);

const apiOrigin = computed(() => {
    const base = axios.defaults.baseURL || '';
    return base.replace(/\/api\/?$/, '');
});

const machineImage = computed(() => {
    const image = machine.value?.image;
    if (!image) return '/assets/images/mining.png';
    if (/^https?:\/\//i.test(image)) return image;
    return apiOrigin.value + (image.startsWith('/') ? image : '/' + image);
});

const packages = ref([]);

const cycleReward = computed(() => {
    const power = Number(machine.value?.minining_amount_per_secnd) || 0;
    const seconds = Number(machine.value?.second) || 0;
    return power * seconds;
});

const activeRental = computed(() => {
    const machineId = machine.value?.id;
    if (!machineId) return null;
    return rentals.value.find((r) => Number(r.machine?.id) === Number(machineId) && r.status === 'active') || null;
});

const formatAmount = (value) => {
    const n = Number(value);
    if (!Number.isFinite(n)) return '0';
    return String(parseFloat(n.toFixed(8)));
};

const makeRequestId = () => 'rent_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);

const notify = (icon, title) => {
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
    });
    Toast.fire({ icon, title });
};

const openRent = (pkg) => {
    if (activeRental.value) return;
    rentTarget.value = pkg;
};

const confirmRent = async () => {
    if (!rentTarget.value || renting.value) return;
    renting.value = true;
    try {
        await axios.post('/mining/rent', {
            mining_rental_package_id: rentTarget.value.id,
            request_id: makeRequestId(),
        });
        rentTarget.value = null;
        notify('success', 'Rental started successfully.');
        router.push('/dashboard/my-mining');
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: error.response?.data?.message || 'Could not rent this package.',
            confirmButtonText: 'OK',
        });
    } finally {
        renting.value = false;
    }
};

const fetchCategories = async () => {
    try {
        const response = await axios.get('/category/allMiningCategoryes', { params: { page: 1, pageSize: 100, selectedFilter: 1 } });
        categoryData.value = Array.isArray(response.data?.data) ? response.data.data : [];
    } catch (error) {
        console.error('Error fetching machines:', error);
        try {
            const legacy = await axios.get('/category/getMiningMainCategorys');
            categoryData.value = Array.isArray(legacy.data?.data) ? legacy.data.data : [];
        } catch (e) {
            console.error('Error fetching categories:', e);
        }
    }
};

const fetchRentals = async () => {
    try {
        const response = await axios.get('/mining/rentals');
        rentals.value = Array.isArray(response.data?.data) ? response.data.data : [];
        balance.value = Number(response.data?.balance) || 0;
    } catch (error) {
        console.error('Error fetching rentals:', error);
    }
};

const loadMachine = async () => {
    const slug = route.params.slug;
    slugvalue.value = slug;

    // Numeric route param = new mining machine id: load it directly.
    if (/^\d+$/.test(String(slug))) {
        await fetchCategories();
        await fetchRentals();
        try {
            const machineRes = await axios.get(`/category/minningCategoryrow/${Number(slug)}`);
            machine.value = machineRes.data?.data || null;
            const list = machine.value?.rental_packages || machine.value?.packages || [];
            packages.value = Array.isArray(list) ? list.filter((p) => p && (p.status === undefined || Number(p.status) !== 0)) : [];
            if (!machine.value) loadError.value = 'Mining machine not found.';
        } catch (error) {
            console.error('Error loading machine:', error);
            loadError.value = error.response?.data?.message || 'Could not load this machine.';
            packages.value = [];
        } finally {
            loading.value = false;
        }
        return;
    }

    await fetchCategories();

    const cat = categoryData.value.find((c) => c.slug === slug || String(c.id) === String(slug));
    const machineId = cat?.mining_machine_id || cat?.id;

    if (!machineId) {
        loadError.value = 'This machine is not set up yet.';
        loading.value = false;
        return;
    }

    try {
        const [machineRes] = await Promise.all([
            axios.get(`/category/minningCategoryrow/${machineId}`),
            fetchRentals(),
        ]);
        machine.value = machineRes.data?.data || null;
        const list2 = machine.value?.rental_packages || machine.value?.packages || [];
        packages.value = Array.isArray(list2) ? list2.filter((p) => p && (p.status === undefined || Number(p.status) !== 0)) : [];
        if (!machine.value) loadError.value = 'Mining machine not found.';
    } catch (error) {
        console.error('Error loading machine:', error);
        loadError.value = error.response?.data?.message || 'Could not load this machine.';
        packages.value = [];
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    loadMachine();
});
</script>

<style scoped>
.mm-hero {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    width: 100%;
    margin: 18px 0;
    padding: 20px;
    border: 1px solid rgba(192, 4, 222, 0.22);
    border-radius: 20px;
    background: radial-gradient(90% 60% at 50% 0%, rgba(192, 4, 222, 0.10), transparent 62%), #ffffff;
    box-shadow: 0 14px 30px -22px rgba(192, 4, 222, 0.5);
}

.mm-hero__media {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 200px;
    height: 200px;
    border-radius: 18px;
    border: 1px solid rgba(192, 4, 222, 0.22);
    background: rgba(192, 4, 222, 0.06);
}

.mm-hero__media img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: 14px;
}

.mm-hero__body {
    flex: 1;
    min-width: 220px;
}

.mm-hero__body h1 {
    margin: 0 0 8px;
    color: #2b1636;
    font-size: 22px;
    font-weight: 700;
}

.mm-hero__desc {
    margin: 0 0 14px;
    color: #6b577b;
    font-size: 13px;
    line-height: 1.6;
}

.mm-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
    gap: 10px;
    margin: 0 0 14px;
    padding: 0;
    list-style: none;
}

.mm-stats li {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 10px;
    border: 1px solid rgba(192, 4, 222, 0.14);
    border-radius: 12px;
    background: rgba(192, 4, 222, 0.04);
}

.mm-stats strong {
    color: #c004de;
    font-size: 15px;
    font-weight: 800;
    word-break: break-word;
}

.mm-stats span {
    color: #8a7697;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.mm-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 18px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.mm-specs li {
    display: flex;
    gap: 6px;
    color: #6b577b;
    font-size: 12.5px;
}

.mm-specs strong {
    color: #2b1636;
}

.mm-note {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    width: 100%;
    margin-bottom: 16px;
    padding: 12px 16px;
    border: 1px solid rgba(62, 224, 176, 0.4);
    border-radius: 14px;
    background: rgba(62, 224, 176, 0.1);
    color: #1b6b56;
    font-size: 13px;
}

.mm-note p {
    margin: 0;
}

.mm-note a {
    padding: 8px 16px;
    border-radius: 999px;
    background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
}

.mm-empty {
    width: 100%;
    padding: 30px 16px;
    text-align: center;
    color: #8a7697;
    font-size: 14px;
}

.mm-modal {
    position: fixed;
    inset: 0;
    z-index: 1060;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(20, 8, 30, 0.55);
}

.mm-modal__card {
    width: 100%;
    max-width: 420px;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.5);
    overflow: hidden;
}

.mm-modal__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid rgba(192, 4, 222, 0.14);
}

.mm-modal__head h5 {
    margin: 0;
    color: #2b1636;
    font-size: 16px;
    font-weight: 700;
}

.mm-modal__head button {
    border: 0;
    background: transparent;
    color: #8a7697;
    font-size: 16px;
    cursor: pointer;
}

.mm-modal__body {
    padding: 16px 20px;
}

.mm-modal__machine {
    margin: 0 0 10px;
    color: #c004de;
    font-size: 14px;
    font-weight: 700;
}

.mm-modal__list {
    margin: 0;
    padding: 0;
    list-style: none;
}

.mm-modal__list li {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px dashed rgba(192, 4, 222, 0.15);
    color: #6b577b;
    font-size: 13px;
}

.mm-modal__list strong {
    color: #2b1636;
    text-align: right;
}

.mm-modal__note {
    margin: 12px 0 0;
    color: #8a7697;
    font-size: 12px;
}

.mm-modal__foot {
    display: flex;
    gap: 10px;
    padding: 14px 20px 18px;
}

.mm-btn {
    flex: 1;
    padding: 11px 16px;
    border: 0;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.mm-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.mm-btn--ghost {
    background: #f1eef6;
    color: #6b577b;
}

.mm-btn--primary {
    background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
    color: #ffffff;
}

@media (max-width: 575px) {
    .mm-hero {
        padding: 16px;
    }

    .mm-hero__media {
        width: 100%;
        height: 170px;
    }
}
</style>

<style scoped>
/* Centered loader */
.mining-loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 40px 0;
  width: 100%;
}

.mining-loading-text {
  margin: 0;
  color: #c004de;
  font-size: 14px;
  font-weight: 500;
}

.mining-progress {
  width: 220px;
  height: 6px;
  background: rgba(192, 4, 222, 0.15);
  border-radius: 99px;
  overflow: hidden;
}

.mining-progress-bar {
  width: 40%;
  height: 100%;
  background: linear-gradient(90deg, #c004de, #f54097);
  border-radius: 99px;
  animation: mining-progress 1.2s ease-in-out infinite;
}

@keyframes mining-progress {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(350%); }
}

/* Full-width, light magenta theme */
.dashboard.mining-page .dashboard__content {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background:
    radial-gradient(90% 60% at 0% 0%, rgba(192, 4, 222, 0.10), transparent 60%),
    radial-gradient(80% 50% at 100% 0%, rgba(63, 38, 217, 0.08), transparent 60%),
    linear-gradient(180deg, #fbf6fd 0%, #f6eefb 100%);
}

.dashboard.mining-page .dashboard__main {
  flex: 1 1 auto;
  max-width: none;
  margin: 0;
  width: 100%;
}

.dashboard.mining-page .flat-tabs .menu-tab {
  display: flex;
  flex-wrap: nowrap;
  gap: 4px;
  margin: 0 0 20px;
  padding: 0;
  border: none;
  border-bottom: 1px solid rgba(192, 4, 222, 0.18);
  background: transparent;
  overflow-x: auto;
}

.dashboard.mining-page .flat-tabs .menu-tab li {
  margin: 0;
  padding: 0;
  border: none !important;
  background: transparent !important;
  box-shadow: none !important;
}

.dashboard.mining-page .flat-tabs .menu-tab li h5 {
  margin: 0;
  padding: 0;
  border: none;
  background: transparent;
  font-size: inherit;
}

.dashboard.mining-page .flat-tabs .menu-tab li a {
  display: block;
  margin: 0;
  padding: 10px 14px;
  border: none;
  border-bottom: 2px solid transparent;
  border-radius: 0;
  background: transparent;
  color: #7a5a8c;
  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
  transition: color 0.2s ease, border-color 0.2s ease;
}

.dashboard.mining-page .flat-tabs .menu-tab li a:hover {
  color: #c004de;
  background: transparent;
  border-bottom-color: rgba(192, 4, 222, 0.4);
}

.dashboard.mining-page .flat-tabs .menu-tab li.active a {
  color: #c004de;
  background: transparent;
  border-bottom-color: #c004de;
  box-shadow: none;
}

.dashboard.mining-page .pricing_section {
  gap: 16px;
  width: 100%;
}

.dashboard.mining-page .pricing_box {
  padding: 20px 16px;
  border: 1px solid rgba(192, 4, 222, 0.22);
  border-radius: 20px;
  background:
    radial-gradient(90% 60% at 50% 0%, rgba(192, 4, 222, 0.10), transparent 62%),
    #ffffff;
  box-shadow: 0 14px 30px -22px rgba(192, 4, 222, 0.5);
  color: #6b577b;
  font-size: 13px;
  line-height: 1.6;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dashboard.mining-page .pricing_box:hover {
  transform: translateY(-5px);
  box-shadow: 0 22px 40px -24px rgba(192, 4, 222, 0.7);
}

.dashboard.mining-page .pricing_box img {
  height: 90px;
  width: 90px;
  border-radius: 16px;
  border: 1px solid rgba(192, 4, 222, 0.22);
  background: rgba(192, 4, 222, 0.06);
  object-fit: contain;
}

.dashboard.mining-page .pricing_box h1 {
  margin: 12px 0 10px;
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(192, 4, 222, 0.15);
  color: #2b1636;
  font-size: 16px;
  font-weight: 700;
}

.dashboard.mining-page .pricing_box h4 {
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(192, 4, 222, 0.12);
  color: #7a5a8c;
  font-size: 14px;
  font-weight: 600;
}

.dashboard.mining-page .pricing_box .price_ {
  color: #c004de !important;
  font-size: 22px;
  font-weight: 800;
}

.dashboard.mining-page .pricing_box .options li,
.dashboard.mining-page .pricing_box .options {
  color: #8a7697;
}

.dashboard.mining-page .pricing_box .btn-action-outline {
  width: 100%;
  margin-top: 14px;
  padding: 12px 18px;
  border: none;
  border-radius: 14px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  box-shadow: 0 10px 22px -12px rgba(192, 4, 222, 0.9);
  transition: transform 0.25s ease, filter 0.25s ease;
}

.dashboard.mining-page .pricing_box .btn-action-outline:hover {
  transform: translateY(-2px);
  filter: brightness(1.06);
}

/* Light modal / offcanvas */
.dashboard.mining-page .modal-content {
  background: #ffffff;
  border: 1px solid rgba(192, 4, 222, 0.25);
  border-radius: 20px;
  color: #2b1636;
}

.dashboard.mining-page .modal-header {
  border-bottom: 1px solid rgba(192, 4, 222, 0.15);
}

.dashboard.mining-page .boost_form .top_balance {
  background: rgba(192, 4, 222, 0.07);
  border: 1px solid rgba(192, 4, 222, 0.2);
  border-radius: 14px;
  padding: 12px;
}

.dashboard.mining-page .boost_form .top_balance p,
.dashboard.mining-page .boost_form .top_balance h4 {
  color: #2b1636;
}

.dashboard.mining-page .buy_btns .btn_boost {
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%) !important;
  border: none;
  border-radius: 999px;
  color: #ffffff !important;
}

.dashboard.mining-page .offcanvas {
  background: #ffffff;
  border-top: 2px solid #c004de;
  color: #2b1636;
}

.dashboard.mining-page .offcanvas .select_member ul li {
  border-color: rgba(192, 4, 222, 0.15);
}

.dashboard.mining-page .offcanvas .select_member ul li:hover {
  background: rgba(192, 4, 222, 0.06);
}

@media (max-width: 767px) {
  .dashboard.mining-page .pricing_box {
    padding: 14px 10px;
    border-radius: 16px;
  }

  .dashboard.mining-page .pricing_box h1 {
    font-size: 14px;
  }

  .dashboard.mining-page .pricing_box .price_ {
    font-size: 18px;
  }

  .dashboard.mining-page .flat-tabs .menu-tab {
    flex-wrap: nowrap;
    padding: 8px;
    border-radius: 14px;
  }
}
</style>

<style scoped>
/* ============================================================
   Purchase modal — full redesign
   ============================================================ */
.purchase-modal {
  overflow: hidden;
  border: 1px solid rgba(192, 4, 222, 0.22);
  border-radius: 24px;
  background: #ffffff;
  box-shadow: 0 34px 70px -30px rgba(192, 4, 222, 0.55);
}

.purchase-modal__head {
  position: relative;
  padding: 26px 22px 22px;
  text-align: center;
  background:
    radial-gradient(120% 140% at 0% 0%, rgba(245, 64, 151, 0.85), transparent 60%),
    linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  color: #ffffff;
}

.purchase-modal__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 52px;
  height: 52px;
  margin-bottom: 12px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.18);
  border: 1px solid rgba(255, 255, 255, 0.25);
}

.purchase-modal__icon svg {
  width: 26px;
  height: 26px;
}

.purchase-modal__head .modal-title {
  margin: 0;
  color: #ffffff;
  font-size: 20px;
  font-weight: 700;
}

.purchase-modal__sub {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.75);
  font-size: 13px;
}

.purchase-modal__close {
  position: absolute;
  top: 12px;
  right: 12px;
  width: 32px;
  height: 32px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
  cursor: pointer;
  transition: background 0.2s ease;
}

.purchase-modal__close:hover {
  background: rgba(255, 255, 255, 0.28);
}

.purchase-modal__body {
  padding: 20px;
}

.purchase-balance {
  padding: 18px;
  text-align: center;
  border: 1px solid rgba(192, 4, 222, 0.18);
  border-radius: 16px;
  background: linear-gradient(160deg, rgba(192, 4, 222, 0.10), rgba(63, 38, 217, 0.04));
}

.purchase-balance__label {
  display: block;
  margin-bottom: 6px;
  color: #7a5a8c;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

.purchase-balance__value {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: #2b1636;
  font-size: 24px;
  font-weight: 800;
}

.purchase-balance__value img {
  width: 26px;
  height: 26px;
  object-fit: contain;
}

.purchase-actions {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-top: 18px;
}

.purchase-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 13px 18px;
  border: none;
  border-radius: 14px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: transform 0.2s ease, filter 0.2s ease, background 0.2s ease;
}

.purchase-btn:active {
  transform: scale(0.98);
}

.purchase-btn--primary {
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  color: #ffffff;
  box-shadow: 0 12px 26px -12px rgba(192, 4, 222, 0.95);
}

.purchase-btn--primary:hover {
  filter: brightness(1.07);
}

.purchase-btn--ghost {
  background: rgba(192, 4, 222, 0.08);
  border: 1px solid rgba(192, 4, 222, 0.28);
  color: #c004de;
}

.purchase-btn--ghost:hover {
  background: rgba(192, 4, 222, 0.14);
}

@media (max-width: 575px) {
  .purchase-modal {
    border-radius: 20px;
  }

  .purchase-modal__head {
    padding: 22px 18px 18px;
  }

  .purchase-modal__body {
    padding: 16px;
  }

  .purchase-balance__value {
    font-size: 20px;
  }
}
</style>

<style scoped>
/* ============================================================
   Buy for Friend offcanvas — magenta theme
   ============================================================ */
#bot_confirm {
  border-top: none;
  border-radius: 24px 24px 0 0;
  background: #ffffff;
  box-shadow: 0 -24px 60px -30px rgba(192, 4, 222, 0.55);
  overflow: hidden;
}

#bot_confirm .offcanvas-header {
  position: relative;
  padding: 20px 20px 16px;
  background:
    radial-gradient(120% 140% at 0% 0%, rgba(245, 64, 151, 0.85), transparent 60%),
    linear-gradient(135deg, #c004de 0%, #3f26d9 100%);
  border-bottom: none;
}

#bot_confirm .offcanvas-header::after {
  content: "Buy for Friend";
  display: block;
  color: #ffffff;
  font-size: 18px;
  font-weight: 700;
}

#bot_confirm .btn_close {
  position: absolute;
  top: 14px;
  right: 14px;
  width: 32px;
  height: 32px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
  cursor: pointer;
}

#bot_confirm .btn_close:hover {
  background: rgba(255, 255, 255, 0.28);
}

#bot_confirm .offcanvas-body {
  padding: 18px;
}

#bot_confirm .bg_main {
  background: transparent;
  padding: 0;
}

#bot_confirm .bg_main h4 {
  color: #2b1636;
  font-weight: 700;
}

#bot_confirm .bg_main small {
  color: #c004de !important;
  font-weight: 600;
}

#bot_confirm .btn_confirm {
  padding: 10px 18px;
  border: none;
  border-radius: 12px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%) !important;
  color: #ffffff !important;
  font-weight: 700;
  box-shadow: 0 10px 22px -12px rgba(192, 4, 222, 0.9);
}

#bot_confirm .input_form .form-control {
  height: 44px;
  border: 1px solid rgba(192, 4, 222, 0.25);
  border-radius: 12px;
  background: rgba(192, 4, 222, 0.05);
  color: #2b1636;
}

#bot_confirm .input_form .form-control:focus {
  border-color: #c004de;
  box-shadow: 0 0 0 3px rgba(192, 4, 222, 0.15);
}

#bot_confirm .select_member ul {
  margin: 0;
  padding: 0;
  list-style: none;
}

#bot_confirm .select_member ul li {
  border: 1px solid rgba(192, 4, 222, 0.14);
  border-radius: 14px;
  margin-bottom: 8px;
  padding: 10px 12px;
  background: #ffffff;
  transition: background 0.2s ease, border-color 0.2s ease;
}

#bot_confirm .select_member ul li:hover {
  background: rgba(192, 4, 222, 0.06);
  border-color: rgba(192, 4, 222, 0.3);
}

#bot_confirm .select_member .list_title {
  border: none;
  background: transparent;
  color: #7a5a8c;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

#bot_confirm .select_member .member_desc p {
  margin: 0;
  color: #2b1636;
  font-size: 13px;
  font-weight: 600;
  word-break: break-all;
}

#bot_confirm .select_member .member_desc span {
  color: #8a7697;
  font-size: 11px;
}

#bot_confirm .select_member ul li strong {
  color: #c004de;
  font-size: 11px;
}
</style>

<style>
/* iOS-style error alert (SweetAlert2 / global) */
.swal2-popup.ios-alert {
  width: 320px;
  padding: 28px 22px 22px;
  border-radius: 28px;
  border: 1px solid rgba(192, 4, 222, 0.18);
  background:
    radial-gradient(120% 100% at 0% 0%, rgba(192, 4, 222, 0.10), transparent 62%),
    #ffffff;
  box-shadow: 0 30px 70px -24px rgba(192, 4, 222, 0.55);
  font-family: inherit;
}

.swal2-popup.ios-alert .ios-alert-icon {
  margin: 0 auto 10px;
  width: 64px;
  height: 64px;
  border: none;
  border-radius: 20px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  box-shadow: 0 14px 30px -12px rgba(192, 4, 222, 0.85);
}

.swal2-popup.ios-alert .ios-alert-icon .swal2-icon-content {
  color: #ffffff;
  font-size: 34px;
}

.swal2-popup.ios-alert .ios-alert-title {
  margin: 0 0 6px;
  padding: 0;
  color: #2b1636;
  font-size: 20px;
  font-weight: 700;
}

.swal2-popup.ios-alert .ios-alert-text {
  margin: 0 0 20px;
  padding: 0;
  color: #6b577b;
  font-size: 14px;
  line-height: 1.5;
}

.swal2-popup.ios-alert .ios-alert-btn {
  width: 100%;
  margin: 0;
  padding: 13px 18px;
  border: none;
  border-radius: 16px;
  background: linear-gradient(135deg, #f54097 0%, #c004de 55%, #3f26d9 100%);
  color: #ffffff;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 12px 26px -12px rgba(192, 4, 222, 0.95);
  transition: transform 0.2s ease, filter 0.2s ease;
}

.swal2-popup.ios-alert .ios-alert-btn:hover {
  filter: brightness(1.07);
}

.swal2-popup.ios-alert .ios-alert-btn:active {
  transform: scale(0.98);
}

.swal2-container.swal2-backdrop-show {
  background: rgba(8, 3, 12, 0.45);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
}
</style>

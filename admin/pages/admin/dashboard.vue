<template>
    <title>Admin Dashboard</title>
    <!--start page wrapper -->

    <div class="content-wrapper mt-3">
                    <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div style="text-align: center;">
                        <div class="loading-indicator" v-if="loading" style="text-align: center;">
                            <Loader />
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-user-circle"></i></span>
                            <nuxt-link to="/usermanagement/userlist" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Users</span>
                                    <span class="info-box-number">{{ total_users }}</span>
                                </div>
                            </nuxt-link>

                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fa fa-money"></i></span>
                            <nuxt-link to="/walletmanagement/deposit-management" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Deposit</span>
                                    <span class="info-box-number">{{ total_deposit }}</span>
                                </div>
                            </nuxt-link>

                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fa fa-money-bill"></i></span>
                            <nuxt-link to="/walletmanagement/withdrawal-management" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Withdrawal</span>
                                    <span class="info-box-number">{{ total_withdraw }}</span>
                                </div>
                            </nuxt-link>

                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fa fa-product-hunt"></i></span>
                            <nuxt-link to="/walletmanagement/reward-center-management" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Reward Request</span>
                                    <span class="info-box-number">0</span>
                                </div>
                            </nuxt-link>
                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fa fa-product-hunt"></i></span>
                            <nuxt-link to="/walletmanagement/loan-management" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Loan Request</span>
                                    <span class="info-box-number">0</span>
                                </div>
                            </nuxt-link>

                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-primary"><i class="fa fa-product-hunt"></i></span>
                            <nuxt-link to="/walletmanagement/pay-loan-return-management" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Pay (Loan Return)</span>
                                    <span class="info-box-number">0</span>
                                </div>
                            </nuxt-link>

                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fa fa-product-hunt"></i></span>
                            <nuxt-link to="/walletmanagement/trade-request-management" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Trade Request</span>
                                    <span class="info-box-number">0</span>
                                </div>
                            </nuxt-link>
                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-primary"><i class="fa fa-product-hunt"></i></span>
                            <nuxt-link to="/walletmanagement/manual-adjustment-report" style="text-decoration: none;">
                                <div class="info-box-content">
                                    <span class="info-box-text">Manual Adjustment</span>
                                    <span class="info-box-number">0</span>
                                </div>
                            </nuxt-link>
                        </div>

                    </div>

                    <div class="col-md-3 col-sm-6 col-12 d-none">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fa fa-product-hunt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Products</span>
                                <span class="info-box-number">{{ total_products }}</span>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-header">
                                <h3 class="card-title">User Registration - Last 30 Days</h3>
                            </div>
                            <div class="card-body">
                                <div ref="chartEl" class="hc3d-chart"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
    <!--end page wrapper -->
</template>

<script setup>

import { useUserStore } from '~~/stores/user'
import { storeToRefs } from 'pinia';
import axios from "axios";
import Highcharts from "highcharts";
import "highcharts/highcharts-3d";

const router = useRouter()
const userStore = useUserStore()
const total_deposit = ref("");
const total_withdraw = ref("");
const total_users = ref("");
const total_products = ref("");
const registrations = ref([]);
const chartEl = ref(null);
let chartInstance = null;

const formatDate = (value) =>
    new Date(value + "T00:00:00").toLocaleDateString(undefined, {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
const shortDate = (value) =>
    new Date(value + "T00:00:00").toLocaleDateString(undefined, {
        day: "2-digit",
        month: "short",
    });

// 3D column chart: user registrations per day, last 30 days.
const renderChart = () => {
    if (!chartEl.value || !registrations.value.length) return;
    if (chartInstance) {
        chartInstance.destroy();
        chartInstance = null;
    }

    chartInstance = Highcharts.chart(chartEl.value, {
        chart: {
            type: "column",
            backgroundColor: "transparent",
            animation: { duration: 900 },
            options3d: {
                enabled: true,
                alpha: 10,
                beta: 18,
                depth: 70,
                viewDistance: 28,
                frame: {
                    bottom: { size: 1, color: "#cfd8ea" },
                    back: { color: "transparent" },
                    side: { color: "transparent" },
                },
            },
        },
        title: { text: null },
        credits: { enabled: false },
        legend: { enabled: false },
        xAxis: {
            categories: registrations.value.map((d) => shortDate(d.date)),
            crosshair: true,
            lineColor: "#cfd8ea",
            tickColor: "#cfd8ea",
            labels: {
                rotation: -45,
                style: { fontSize: "11px", color: "#64748b" },
            },
        },
        yAxis: {
            min: 0,
            title: { text: null },
            allowDecimals: false,
            gridLineColor: "#eef2fa",
            labels: { style: { fontSize: "11px", color: "#64748b" } },
        },
        tooltip: {
            backgroundColor: "#1e293b",
            borderWidth: 0,
            style: { color: "#ffffff", fontSize: "12px" },
            headerFormat: "<b>{point.key}</b><br/>",
            pointFormat: "{point.y} new user(s)",
        },
        plotOptions: {
            column: {
                depth: 40,
                borderWidth: 0,
                borderRadius: 2,
                colorByPoint: false,
                animation: { duration: 900 },
                dataLabels: {
                    enabled: true,
                    crop: false,
                    overflow: "allow",
                    style: {
                        fontSize: "10px",
                        fontWeight: "600",
                        color: "#4338ca",
                        textOutline: "none",
                    },
                    formatter() {
                        return this.y > 0 ? this.y : null;
                    },
                },
                states: {
                    hover: { brightness: 0.12 },
                },
            },
        },
        series: [
            {
                name: "New users",
                color: {
                    linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                    stops: [[0, "#818cf8"], [1, "#4338ca"]],
                },
                data: registrations.value.map((d, i, all) => ({
                    y: d.count,
                    name: formatDate(d.date),
                    // Today is the last day in the list: mark it green.
                    color:
                        i === all.length - 1
                            ? {
                                linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                                stops: [[0, "#34d399"], [1, "#059669"]],
                            }
                            : undefined,
                    animation: { duration: 700 + i * 20 },
                })),
            },
        ],
    });
};

const { email } = storeToRefs(userStore)
const loading = ref(true)
definePageMeta({
    middleware: 'is-logged-out',

})

const userRoleIsAdmin = computed(() => userStore.role_id === 1);
const userStatusIsAdmin = computed(() => userStore.status === 1);
const fetchData = async () => {
    try {
        const response = await axios.get(`/product/dashboardCounting`);
        total_deposit.value = response.data.total_deposit;
        total_withdraw.value = response.data.total_withdraw;
        total_users.value = response.data.total_users;
        total_products.value = response.data.total_products;
        registrations.value = response.data.user_registrations || [];
        await nextTick();
        renderChart();
    } catch (error) {
        // Handle error
    } finally {
        //loading.value = false;
    }
};

onMounted(async () => {
    // After 5 seconds, hide the loading indicator
    setTimeout(() => {
        loading.value = false; // Hide the loading indicator after 5 seconds
    }, 500);

    try {
        fetchData();
        await userStore.getUser()
    } catch (error) {
        //  console.log(error)
    }
})

onBeforeUnmount(() => {
    if (chartInstance) {
        chartInstance.destroy();
        chartInstance = null;
    }
});

</script>

<style>
/* ---------- Highcharts 3D column chart: user registrations ---------- */
.hc3d-chart {
    width: 100%;
    height: 340px;
    perspective: 1200px;
    animation: hc3dIn 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
}

/* Entrance: the chart tilts up in 3D while the columns grow */
@keyframes hc3dIn {
    from {
        opacity: 0;
        transform: rotateX(16deg) translateY(18px) scale(0.98);
    }
    to {
        opacity: 1;
        transform: rotateX(0deg) translateY(0) scale(1);
    }
}

.hc3d-chart .highcharts-3d-frame-bottom {
    stroke: #cfd8ea;
}

.hc3d-chart .highcharts-column-series rect,
.hc3d-chart .highcharts-column-series path {
    transition: filter 0.2s ease;
}

.hc3d-chart .highcharts-point-hover {
    filter: brightness(1.12);
}
</style>

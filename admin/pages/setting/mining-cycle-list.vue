<template>
    <title>Mining Cycle History</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Mining Cycle History</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Dashboard</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">
                                    <LazyNuxtLink to="/setting/mining-category-list">Machine Setup</LazyNuxtLink>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-lg-3 col-md-4 col-sm-12 mb-2">
                            <select v-model="statusFilter" class="form-control" @change="filterData()">
                                <option value="">All Status</option>
                                <option value="running">Running</option>
                                <option value="stopped">Stopped</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="card">
                        <div class="loading-indicator" v-if="loading" style="text-align: center;">
                            <Loader />
                        </div>
                        <div class="card-body">
                            <div class="table-wrapper">
                                <table class="table w-100">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>User</th>
                                            <th>Machine</th>
                                            <th>Started</th>
                                            <th>Ends</th>
                                            <th class="text-center">Planned (s)</th>
                                            <th class="text-center">Mined (s)</th>
                                            <th class="text-center">Power / sec</th>
                                            <th class="text-center">Duration Boost</th>
                                            <th class="text-center">Power Boost</th>
                                            <th class="text-center">Reward</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Claimed</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in rows" :key="item.id">
                                            <td>{{ item.id }}</td>
                                            <td>
                                                <div>{{ item.user?.name }}</div>
                                                <small class="text-muted">{{ item.user?.email }}</small>
                                            </td>
                                            <td>{{ item.machine?.name }}</td>
                                            <td>{{ formatDate(item.started_at) }}</td>
                                            <td>{{ formatDate(item.ends_at) }}</td>
                                            <td class="text-center">{{ item.planned_duration_seconds }}</td>
                                            <td class="text-center">{{ item.mined_seconds }}</td>
                                            <td class="text-center">{{ item.power_per_second }}</td>
                                            <td class="text-center">Level {{ item.duration_boost_level }}</td>
                                            <td class="text-center">Level {{ item.power_boost_level }}</td>
                                            <td class="text-center">{{ item.reward_amount }}</td>
                                            <td class="text-center">
                                                <span class="badge" :class="{
                                                    'badge-info': item.status === 'running',
                                                    'badge-warning': item.status === 'stopped',
                                                    'badge-success': item.status === 'completed',
                                                }">{{ item.status }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span v-if="item.claimed" class="badge badge-success">Yes</span>
                                                <span v-else class="badge badge-secondary">No</span>
                                            </td>
                                        </tr>
                                        <tr v-if="!rows.length && !loading">
                                            <td colspan="13" class="text-center text-muted">No mining cycles found.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <center>
                                <div class="pagination">
                                    <button :disabled="currentPage === 1" @click="fetchData(currentPage - 1)">Previous</button>
                                    <span style="margin: 0 8px;">Page {{ currentPage }} / {{ totalPages || 1 }}</span>
                                    <button :disabled="currentPage === totalPages || totalPages === 0"
                                        @click="fetchData(currentPage + 1)">Next</button>
                                </div>
                            </center>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
definePageMeta({
    middleware: "is-logged-out",
});
import { ref, onMounted } from "vue";
import axios from "axios";

const loading = ref(false);
const rows = ref([]);
const currentPage = ref(1);
const totalPages = ref(0);
const statusFilter = ref("");

const fetchData = async (page) => {
    try {
        loading.value = true;
        const response = await axios.get("/mining/admin/cycles", {
            params: {
                page: page,
                pageSize: 10,
                status: statusFilter.value,
            },
        });
        rows.value = response.data.data;
        totalPages.value = response.data.total_pages;
        currentPage.value = response.data.current_page;
    } catch (error) {
        console.error(error);
    } finally {
        loading.value = false;
    }
};

const filterData = () => fetchData(1);

const formatDate = (value) => {
    if (!value) return "-";
    const d = new Date(value);
    return isNaN(d.getTime()) ? value : d.toLocaleString();
};

onMounted(() => fetchData(1));
</script>

<style>
.pagination {
    display: inline-block;
    text-align: center;
    margin-top: 10px;
}

.pagination button {
    margin: 0 5px;
    padding: 5px 10px;
    background-color: #2f2f2f;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.pagination button:hover {
    background-color: #0056b3;
}

.pagination button[disabled] {
    background-color: #6c757d;
    cursor: not-allowed;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.table td,
.table th {
    padding: .4rem;
    vertical-align: middle;
    border-top: 1px solid #dae2ea;
}
</style>

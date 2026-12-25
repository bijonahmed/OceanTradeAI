<template>
    <title>Mining Rental List</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Mining Rentals</p>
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
                        <div class="col-lg-8 col-md-8 col-sm-12 mb-2">
                            <input type="text" v-model="searchQuery" class="form-control"
                                placeholder="Search by user name or email..." @keyup.enter="filterData()" />
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 mb-2">
                            <select v-model="statusFilter" class="form-control" @change="filterData()">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 mb-2">
                            <button @click="filterData()" class="btn btn-primary w-100">Filter</button>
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
                                            <th>Package</th>
                                            <th class="text-center">Price</th>
                                            <th class="text-center">Days</th>
                                            <th>Started</th>
                                            <th>Expires</th>
                                            <th class="text-center">Duration Boost</th>
                                            <th class="text-center">Power Boost</th>
                                            <th class="text-center">Status</th>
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
                                            <td>{{ item.package?.package_name || "-" }}</td>
                                            <td class="text-center">{{ item.rental_price }}</td>
                                            <td class="text-center">{{ item.duration_days }}</td>
                                            <td>{{ formatDate(item.started_at) }}</td>
                                            <td>{{ formatDate(item.expires_at) }}</td>
                                            <td class="text-center">Level {{ item.duration_boost_level }}</td>
                                            <td class="text-center">Level {{ item.power_boost_level }}</td>
                                            <td class="text-center">
                                                <span class="badge"
                                                    :class="item.status === 'active' ? 'badge-success' : 'badge-secondary'">
                                                    {{ item.status }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr v-if="!rows.length && !loading">
                                            <td colspan="11" class="text-center text-muted">No rentals found.</td>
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
const searchQuery = ref("");
const statusFilter = ref("");

const fetchData = async (page) => {
    try {
        loading.value = true;
        const response = await axios.get("/mining/admin/rentals", {
            params: {
                page: page,
                pageSize: 10,
                searchQuery: searchQuery.value,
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

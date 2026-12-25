<template>
    <title>Loan Card Setup List</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p class="page-title">Loan Card Setup List</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Home</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">
                                    <LazyNuxtLink to="/setting/loan/add-loan">New</LazyNuxtLink>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <!-- Filter Card -->
                            <div class="filter-card mb-3">
                                <div class="row align-items-end">
                                    <div class="col-12 col-lg-6 col-md-6 col-sm-12 mb-2">
                                        <label class="filter-label">Search</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            <input type="text" v-model="searchQuery" class="form-control"
                                                placeholder="Search by name" @keyup.enter="filterData()" />
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4 col-md-4 col-sm-6 mb-2">
                                        <label class="filter-label">Status</label>
                                        <select v-model="selectedFilter" class="form-control" @change="filterData">
                                            <option value="0,1">All</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-lg-2 col-md-2 col-sm-6 mb-2">
                                        <button @click="filterData()" class="btn filter-btn w-100">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Results Card -->
                            <div class="card result-card">
                                <div class="loading-indicator" v-if="loading" style="text-align: center;">
                                    <Loader />
                                </div>

                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-list"></i> Loan Cards</span>
                                    <span class="badge badge-light">Total: {{ totalRecords }}</span>
                                </div>

                                <div class="card-body">
                                    <!-- Card Grid -->
                                    <div class="row" v-if="productdata.length > 0">
                                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4"
                                            v-for="item in productdata" :key="item.id">
                                            <div class="loan-card h-100">

                                                <!-- Image : full image 300x196 -->
                                                <div class="loan-card-img">
                                                    <img v-if="item.thumnail_img" :src="item.thumnail_img"
                                                        alt="Image" class="loan-thumb" />
                                                    <div v-else class="loan-thumb-placeholder">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                </div>

                                                <div class="loan-card-body">
                                                    <h5 class="loan-card-title">{{ item.name }}</h5>

                                                    <div class="loan-stats">
                                                        <div class="loan-stat">
                                                            <span class="loan-stat-label">Value</span>
                                                            <span class="loan-stat-value">{{ item.value }}</span>
                                                        </div>
                                                        <div class="loan-stat">
                                                            <span class="loan-stat-label">Deposit</span>
                                                            <span class="loan-stat-value">{{ item.deposit_amount }}</span>
                                                        </div>
                                                        <div class="loan-stat">
                                                            <span class="loan-stat-label">Trade</span>
                                                            <span class="loan-stat-value">{{ item.trade_amount }}</span>
                                                        </div>
                                                        <div class="loan-stat">
                                                            <span class="loan-stat-label">Min Mining</span>
                                                            <span class="loan-stat-value">{{ item.minimum_number_of_mining }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="loan-refs">
                                                        <span class="loan-refs-title">Referral Levels</span>
                                                        <div class="loan-refs-badges">
                                                            <span class="ref-badge" v-for="level in referralLevels"
                                                                :key="'ref-' + level"
                                                                :title="'Min Ref Level ' + level">
                                                                L{{ level }}: {{ item['minimum_referral_level_' + level] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="loan-card-footer">
                                                    <span class="badge loan-status-badge"
                                                        :class="item.status == 1 ? 'badge-success' : 'badge-danger'">
                                                        {{ item.status == 1 ? 'Active' : 'Inactive' }}
                                                    </span>
                                                    <button type="button" class="btn btn-sm loan-edit-btn"
                                                        @click="edit(item.id)">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Empty state -->
                                    <div v-if="!loading && productdata.length === 0" class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p>No records found.</p>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="pagination-wrapper" v-if="totalPages > 1">
                                        <button class="page-btn" :disabled="currentPage === 1"
                                            @click="fetchData(currentPage - 1)">
                                            Previous
                                        </button>
                                        <template v-for="pageNumber in displayedPages" :key="pageNumber">
                                            <button class="page-btn" :class="{ active: pageNumber === currentPage }"
                                                @click="fetchData(pageNumber)">
                                                {{ pageNumber }}
                                            </button>
                                        </template>
                                        <button class="page-btn" :disabled="currentPage === totalPages"
                                            @click="fetchData(currentPage + 1)">
                                            Next
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
<script setup>
import { ref, watch, onMounted } from "vue";
import axios from "axios";
definePageMeta({
    middleware: 'is-logged-out',
    title: 'Profile' // Set your desired page title here

})
const router = useRouter();
const loading = ref(false);
const currentPage = ref(1);
const pageSize = 10;
const totalRecords = ref(0);
const totalPages = ref(0);
const productdata = ref([]);
const searchQuery = ref(""); // Add a ref for the search query
const selectedFilter = ref('0,1'); // Add a ref for the search query
const referralLevels = Array.from({ length: 10 }, (_, i) => i + 1);

const fetchData = async (page) => {
    try {
        loading.value = true;
        const response = await axios.get(`/loan/loanSettingList`, {
            params: {
                page: page,
                pageSize: pageSize,
                searchQuery: searchQuery.value, // Pass the search query parameter
                selectedFilter: selectedFilter.value, // Pass the search query parameter
            },
        });
        productdata.value = response.data.data;
        totalRecords.value = response.data.total_records;
        totalPages.value = response.data.total_pages;
        currentPage.value = response.data.current_page;
    } catch (error) {
        // Handle error
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchData(currentPage.value);
});

// Watch for changes in current page and fetch data accordingly
watch(currentPage, (newPage) => {
    fetchData(newPage);
});

// Define a method to handle editing
const edit = (id) => {

    router.push({
        path: '/setting/loan/edit-loan',
        query: {
            parameter: id
        }
    });
    // Your logic for editing goes here
    console.log('Editing item with id:', id);
};


// Define a method to handle deleting
const deleteProduct = (id) => {
    // Your logic for deleting goes here
    console.log('Deleting item with id:', id);
};

// Define a method for previewing
const preview = (id) => {
    router.push({
        path: '/post/preview',
        query: {
            parameter: id
        }
    });
    console.log('Previewing item with id:', id);
};

// Compute the range of displayed pages
const displayedPages = computed(() => {
    const maxDisplayedPages = 10; // Maximum number of displayed pages
    const startPage = Math.max(
        1,
        currentPage.value - Math.floor(maxDisplayedPages / 2)
    );
    const endPage = Math.min(
        totalPages.value,
        startPage + maxDisplayedPages - 1
    );
    return Array.from(
        { length: endPage - startPage + 1 },
        (_, i) => startPage + i
    );
});

const filterData = () => {
    fetchData(1); // Reset to first page when search query changes
};
</script>

<style scoped>
.page-title {
    font-weight: 600;
    font-size: 18px;
    margin: 0;
}

/* Filter bar */
.filter-card {
    background: #fff;
    border: 1px solid #e4dcff;
    border-radius: 10px;
    padding: 15px;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.12);
}

.filter-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: #fff;
}

.filter-btn:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    color: #fff;
}

.filter-label {
    font-size: 12px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 5px;
    display: block;
}

/* Results card */
.result-card {
    border: 1px solid #e3e8ee;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.result-card .card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
    font-weight: 600;
    color: #fff;
    padding: 12px 18px;
}

.result-card .card-body {
    padding: 18px;
}

/* Loan card */
.loan-card {
    display: flex;
    flex-direction: column;
    background: #fff;
    border: none;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(31, 41, 55, 0.08), 0 1px 3px rgba(31, 41, 55, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.loan-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(31, 41, 55, 0.14), 0 3px 8px rgba(31, 41, 55, 0.08);
}

/* Image : fills the card width, no cropping */
.loan-card-img {
    width: 100%;
    height: 196px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
}

.loan-thumb {
    width: 100%;
    height: 100%;
    max-width: 100%;
    object-fit: contain;   /* shows the whole image, no cropping */
    display: block;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.loan-thumb-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 42px;
    opacity: 0.7;
}

.loan-card-body {
    padding: 14px;
    flex: 1 1 auto;
}

.loan-card-title {
    font-size: 16px;
    font-weight: 700;
    color: #5a3ea1;
    margin: 0 0 10px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.loan-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
    margin-bottom: 12px;
}

.loan-stat {
    background: #f4f1ff;
    border: 1px solid #e4dcff;
    border-radius: 8px;
    padding: 6px 8px;
}

.loan-stat-label {
    display: block;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: #8a97a6;
}

.loan-stat-value {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #f6ad55;
    word-break: break-word;
}

.loan-refs-title {
    display: block;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: #8a97a6;
    margin-bottom: 5px;
}

.loan-refs-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}

.ref-badge {
    font-size: 11px;
    background: linear-gradient(135deg, #e0f2ff 0%, #e8e0ff 100%);
    color: #4c51bf;
    border: 1px solid #c3d4ff;
    border-radius: 10px;
    padding: 2px 7px;
    white-space: nowrap;
}

.loan-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border-top: 1px solid #eef1f5;
    background: linear-gradient(135deg, #f4f1ff 0%, #eef4ff 100%);
}

.loan-status-badge {
    font-size: 12px;
    padding: 5px 12px;
    border-radius: 20px;
}

.loan-edit-btn {
    border-radius: 20px;
    padding: 5px 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: #fff;
}

.loan-edit-btn:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    color: #fff;
}

/* Empty state */
.empty-state {
    text-align: center;
    color: #8a97a6;
    padding: 50px 10px;
}

.empty-state i {
    font-size: 48px;
    display: block;
    margin-bottom: 10px;
    opacity: 0.5;
}

/* Pagination */
.pagination-wrapper {
    text-align: center;
    margin-top: 18px;
}

.page-btn {
    margin: 0 4px;
    padding: 6px 12px;
    background-color: #2f2f2f;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 13px;
}

.page-btn:hover:not(:disabled) {
    background-color: #0056b3;
}

.page-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.page-btn:disabled {
    background-color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
}

/* Loading */
.loading-indicator {
    padding: 20px;
}

@media (max-width: 767.98px) {
    .result-card .card-body {
        padding: 12px;
    }

    .loan-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .page-btn {
        padding: 5px 9px;
        font-size: 12px;
        margin: 2px;
    }
}
</style>

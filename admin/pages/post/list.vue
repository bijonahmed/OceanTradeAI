<template>
    <title>{{ $t('post.title') }}</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>{{ $t('post.title') }}</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Home</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">{{ $t('post.title') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <!-- Card header -->
                        <div
                            class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2">
                            <div>
                                <h3 class="card-title mb-1">
                                    <i class="fas fa-newspaper mr-1 text-primary"></i> {{ $t('post.allPosts') }}
                                </h3>
                                
                            </div>
                            <LazyNuxtLink to="/post/add" class="btn btn-primary btn-sm px-3">
                                <i class="fas fa-plus mr-1"></i> {{ $t('post.newPost') }}
                            </LazyNuxtLink>
                        </div>

                        <div class="card-body">
                            <!-- Toolbar -->
                            <div class="row mb-3 align-items-end">
                                <div class="col-lg-5 col-md-6 col-12 mb-2">
                                    <label class="mb-1" style="font-size: 12.5px;">{{ $t('post.search') }}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                        <input type="text" class="form-control" v-model="searchQuery"
                                            :placeholder="$t('post.searchPlaceholder')" @keyup.enter="filterData" />
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-3 col-6 mb-2">
                                    <label class="mb-1" style="font-size: 12.5px;">{{ $t('post.status') }}</label>
                                    <select v-model="selectedFilter" class="form-control" @change="filterData">
                                        <option value="1">{{ $t('post.active') }}</option>
                                        <option value="0">{{ $t('post.inactive') }}</option>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-3 col-6 mb-2">
                                    <button @click="filterData()" class="btn btn-secondary w-100">
                                        <i class="fas fa-filter mr-1"></i> {{ $t('post.filter') }}
                                    </button>
                                </div>

                                <div class="col-lg-2 col-md-12 col-12 mb-2 text-lg-right">
                                    <span class="post-count-chip">
                                        <i class="fas fa-layer-group mr-1"></i>
                                        {{ totalRecords }} post{{ totalRecords === 1 ? '' : 's' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-responsive">
                                <div class="loading-indicator text-center py-4" v-if="loading">
                                    <Loader />
                                </div>

                                <table class="table w-100" v-else>
                                    <thead>
                                        <tr>
                                            <th style="width: 70px;">{{ $t('post.sl') }}</th>
                                            <th class="text-left">{{ $t('post.titleColumn') }}</th>
                                            <th class="text-left">{{ $t('post.category') }}</th>
                                            <th class="text-left" style="width: 130px;">{{ $t('post.status') }}</th>
                                            <th class="text-left" style="width: 160px;">{{ $t('post.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in productdata" :key="item.id">
                                            <td class="text-muted">#{{ item.id }}</td>
                                            <td class="text-left">
                                                <span class="post-title-cell">
                                                    <i class="fas fa-file-alt mr-2 text-muted"></i>
                                                    {{ item.name || 'Untitled post' }}
                                                </span>
                                            </td>
                                            <td class="text-left">
                                                {{ item.category_name || 'Unknown' }}
                                            </td>
                                            <td class="text-left">
                                                <span v-if="item.status == 1" class="badge bg-success">Active</span>
                                                <span v-else class="badge bg-danger">Inactive</span>
                                            </td>
                                            <td class="text-left">
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-primary"
                                                        :title="$t('post.preview')" @click="preview(item.id)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-primary"
                                                        :title="$t('post.edit')" @click="edit(item.id)">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="productdata.length === 0">
                                            <td colspan="5" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                                    <p class="mb-0">{{ $t('post.noPostsFound') }}</p>
                                                    <small>{{ $t('post.tryDifferentSearch') }}</small>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <nav class="d-flex flex-wrap align-items-center justify-content-between mt-3"
                                v-if="totalPages > 1">
                                <small class="text-muted">
                                    {{ $t('post.page') }} {{ currentPage }} {{ $t('post.of') }} {{ totalPages }}
                                </small>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                        <button class="page-link" :disabled="currentPage === 1"
                                            @click="fetchData(currentPage - 1)">«</button>
                                    </li>
                                    <li v-for="pageNumber in displayedPages" :key="pageNumber" class="page-item"
                                        :class="{ active: pageNumber === currentPage }">
                                        <button class="page-link" @click="fetchData(pageNumber)">
                                            {{ pageNumber }}
                                        </button>
                                    </li>
                                    <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                                        <button class="page-link" :disabled="currentPage === totalPages"
                                            @click="fetchData(currentPage + 1)">»</button>
                                    </li>
                                </ul>
                            </nav>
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
})

const router = useRouter();
const loading = ref(false);
const currentPage = ref(1);
const pageSize = 10;
const totalRecords = ref(0);
const totalPages = ref(0);
const productdata = ref([]);
const searchQuery = ref("");
const selectedFilter = ref(1);

const fetchData = async (page) => {
    try {
        loading.value = true;
        const response = await axios.get(`/post/allPost`, {
            params: {
                page: page,
                pageSize: pageSize,
                searchQuery: searchQuery.value,
                selectedFilter: selectedFilter.value,
            },
        });
        productdata.value = response.data.data;
        totalRecords.value = response.data.total_records;
        totalPages.value = response.data.total_pages;
        currentPage.value = response.data.current_page;
    } catch (error) {
        console.error('Error fetching posts:', error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchData(currentPage.value);
});

watch(currentPage, (newPage) => {
    fetchData(newPage);
});

const edit = (id) => {
    router.push({
        path: '/post/edit',
        query: {
            parameter: id
        }
    });
};

const preview = (id) => {
    router.push({
        path: '/post/preview',
        query: {
            parameter: id
        }
    });
};

const displayedPages = computed(() => {
    const maxDisplayedPages = 10;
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
    fetchData(1);
};
</script>

<style scoped>
.post-count-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12.5px;
    font-weight: 600;
    color: #4338ca;
    background: #eef1ff;
    border: 1px solid #e0e6ff;
    border-radius: 20px;
    padding: 6px 14px;
}

.post-title-cell {
    font-weight: 600;
    color: var(--ink, #1e293b);
}

.empty-state {
    color: var(--muted, #64748b);
}

.empty-state i {
    opacity: 0.5;
}

.pagination .page-link {
    border: 1px solid var(--line, #e6eaf2);
    min-width: 34px;
    text-align: center;
    padding: 5px 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    background-color: #fff;
}

.btn-group-sm .btn {
    padding: 4px 10px;
}
</style>

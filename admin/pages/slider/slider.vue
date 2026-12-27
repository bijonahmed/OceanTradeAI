<template>
    <title>Slider Management</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Slider Management (Mining Hero Slides)</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Home</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">
                                    <LazyNuxtLink to="/slider/slider-add">New</LazyNuxtLink>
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
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-12 mb-2">
                                    <input type="text" v-model="searchQuery" class="form-control"
                                        placeholder="Search badge, title or text" @keyup.enter="filterData" />
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-6 mb-2">
                                    <select v-model="selectedFilter" class="form-control" @change="filterData">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-6 mb-2">
                                    <button @click="filterData()" class="btn btn-primary w-100">Filter</button>
                                </div>
                            </div>

                            <br />

                            <div class="card">
                                <div class="loading-indicator" v-if="loading" style="text-align: center;">
                                    <Loader />
                                </div>
                                <div class="card-body">
                                    <div class="table-wrapper">
                                        <table class="table w-100">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Badge</th>
                                                    <th>Title</th>
                                                    <th class="text-center">Image (1600 × 600)</th>
                                                    <th>Sort</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="slide in filteredSlides" :key="slide.id">
                                                    <td>{{ slide.id }}</td>
                                                    <td>{{ slide.badge }}</td>
                                                    <td>{{ slide.title }}</td>
                                                    <td class="text-center">
                                                        <img v-if="slide.image" :src="imageUrl(slide.image)"
                                                            style="height:40px;width:110px; object-fit:cover; border-radius: 5px;" />
                                                        <span v-else>-</span>
                                                    </td>
                                                    <td>{{ slide.sort_order }}</td>
                                                    <td>
                                                        <span :class="slide.status == 1 ? 'badge badge-success' : 'badge badge-danger'">
                                                            {{ slide.status == 1 ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span @click="edit(slide.id)" style="cursor:pointer;">
                                                            <button type="button"><i class="fas fa-edit btnSize"></i></button>
                                                        </span>
                                                        <span @click="deleteSlide(slide.id)" style="cursor:pointer;">
                                                            <button type="button"><i class="fas fa-trash btnSize text-danger"></i></button>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr v-if="!loading && filteredSlides.length === 0">
                                                    <td colspan="7" class="text-center">No slides found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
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
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import swal from "sweetalert2";

definePageMeta({
    middleware: 'is-logged-out',
})

const router = useRouter();
const loading = ref(false);
const slides = ref([]);
const searchQuery = ref("");
const selectedFilter = ref(1);

const apiOrigin = (() => {
    const base = axios.defaults.baseURL || '';
    return base.replace(/\/api\/?$/, '');
})();

const imageUrl = (path) => {
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    return apiOrigin + (path.startsWith('/') ? path : '/' + path);
};

const filteredSlides = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return slides.value.filter((s) => {
        if (String(s.status) !== String(selectedFilter.value)) return false;
        if (!q) return true;
        return [s.badge, s.title, s.text].some((v) => (v || '').toLowerCase().includes(q));
    });
});

const fetchData = async () => {
    try {
        loading.value = true;
        const response = await axios.get('/mining/hero-slides/all');
        slides.value = Array.isArray(response.data?.data) ? response.data.data : [];
    } catch (error) {
        console.error('Error fetching hero slides:', error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchData();
});

const filterData = () => {
    // client-side filter via computed — nothing extra to fetch
};

const edit = (id) => {
    router.push({
        path: '/slider/slider-edit',
        query: { parameter: id },
    });
};

const deleteSlide = async (id) => {
    const result = await swal.fire({
        title: 'Are you sure?',
        text: 'This slide will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
    });
    if (!result.isConfirmed) return;

    try {
        await axios.delete(`/mining/hero-slides/${id}`);
        swal.fire('Deleted!', 'Slide has been deleted.', 'success');
        fetchData();
    } catch (error) {
        console.error('Error deleting slide:', error);
        swal.fire('Error!', 'Could not delete the slide.', 'error');
    }
};
</script>

<style>
.pagination {
    display: inline-block;
    text-align: center;
}

.card-body {
    -ms-flex: 1 1 auto;
    flex: 1 1 auto;
    min-height: 1px;
    padding: 0.5rem;
}

.btnSize {
    font-size: 12px;
    padding: 3px;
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

table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    padding: 4px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background-color: rgb(221, 221, 221);
}
</style>

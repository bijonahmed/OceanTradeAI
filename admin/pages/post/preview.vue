<template>
    <title>Post Preview</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Post Preview</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Home</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">
                                    <LazyNuxtLink to="/post/list">Back to List</LazyNuxtLink>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- ================= Main column ================= -->
                        <div class="col-lg-8 col-md-12">
                            <div class="card">
                                <div
                                    class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2">
                                    <div class="d-flex align-items-center">
                                        <h3 class="card-title mb-0">
                                            <i class="fas fa-file-alt mr-1 text-primary"></i>
                                            {{ productData.name || 'Untitled post' }}
                                        </h3>
                                        <span v-if="productData.status == 1" class="badge bg-success ml-2">Active</span>
                                        <span v-else class="badge bg-danger ml-2">Inactive</span>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <LazyNuxtLink :to="{ path: '/post/edit', query: { parameter: postId } }"
                                            class="btn btn-primary">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </LazyNuxtLink>
                                        <LazyNuxtLink to="/post/list" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                                        </LazyNuxtLink>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="loading-indicator text-center py-5" v-if="loading">
                                        <Loader />
                                    </div>
                                    <template v-else>
                                        <h6 class="section-label">Description</h6>
                                        <div class="post-content" v-html="productData.description_full"></div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- ================= Sidebar column ================= -->
                        <div class="col-lg-4 col-md-12">
                            <!-- Thumbnail -->
                            <div class="card">
                                <div class="card-header px-3 py-2">
                                    <h3 class="card-title mb-0">
                                        <i class="fas fa-image mr-1 text-primary"></i> Thumbnail
                                    </h3>
                                </div>
                                <div class="card-body text-center">
                                    <img v-if="productImg" :src="productImg" alt="Thumbnail" class="thumb-preview" />
                                    <div v-else class="thumb-empty">
                                        <i class="fas fa-image fa-2x mb-2"></i>
                                        <p class="mb-0">No image</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="card mt-3">
                                <div class="card-header px-3 py-2">
                                    <h3 class="card-title mb-0">
                                        <i class="fas fa-info-circle mr-1 text-primary"></i> Details
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <ul class="publish-meta list-unstyled mb-0">
                                        <li>
                                            <span>Post ID</span>
                                            <span class="text-muted">#{{ productData.id || '—' }}</span>
                                        </li>
                                        <li>
                                            <span>Status</span>
                                            <span v-if="productData.status == 1" class="badge bg-success">Active</span>
                                            <span v-else class="badge bg-danger">Inactive</span>
                                        </li>
                                        <li>
                                            <span>Created</span>
                                            <span class="text-muted">{{ meta.createdAt || '—' }}</span>
                                        </li>
                                        <li>
                                            <span>Entry by</span>
                                            <span class="text-muted">{{ meta.entryBy || '—' }}</span>
                                        </li>
                                    </ul>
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
import { ref, reactive, onMounted } from 'vue';
const router = useRouter();
import axios from 'axios';

definePageMeta({
    middleware: 'is-logged-out',
})

const loading = ref(true);
const postId = ref(router.currentRoute.value.query.parameter);

const productData = ref({
    id: '',
    name: '',
    status: 1,
    description_full: '',
});

const meta = reactive({
    createdAt: '',
    entryBy: '',
});

const productImg = ref('');

const productDetails = () => {
    const product_id = postId.value;
    axios.get(`/post/postrow/${product_id}`).then(response => {
        productData.value.id = response.data.data.id;
        productData.value.name = response.data.data.name;
        productData.value.status = response.data.data.status;
        productData.value.description_full = response.data.data.description_full;
        meta.createdAt = response.data.createdAt;
        meta.entryBy = response.data.entryBy;
        productImg.value = response.data.images;
    }).catch((error) => {
        console.error('Error loading post:', error);
    }).finally(() => {
        loading.value = false;
    });
};

onMounted(() => {
    productDetails();
});
</script>

<style scoped>
.section-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--muted, #64748b);
    border-bottom: 1px solid var(--line, #e6eaf2);
    padding-bottom: 8px;
    margin-bottom: 16px;
}

/* Rendered rich-text content */
.post-content {
    font-size: 15px;
    line-height: 1.75;
    color: var(--ink-soft, #334155);
    word-break: break-word;
}

.post-content :deep(img) {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}

.post-content :deep(figure),
.post-content :deep(p) {
    margin-bottom: 12px;
}

.post-content :deep(h1),
.post-content :deep(h2),
.post-content :deep(h3),
.post-content :deep(h4) {
    color: var(--ink, #1e293b);
    font-weight: 700;
    margin-top: 20px;
}

.post-content :deep(ul),
.post-content :deep(ol) {
    padding-left: 22px;
    margin-bottom: 12px;
}

.post-content :deep(a) {
    color: var(--color-primary-2, #2563eb);
}

.post-content :deep(blockquote) {
    border-left: 4px solid var(--color-primary, #4f46e5);
    background: #f6f8ff;
    padding: 10px 16px;
    border-radius: 0 8px 8px 0;
    margin: 14px 0;
    color: var(--muted, #64748b);
}

.thumb-preview {
    max-width: 100%;
    max-height: 240px;
    border-radius: 8px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.12);
    object-fit: cover;
}

.thumb-empty {
    border: 2px dashed #c9d4ee;
    border-radius: 10px;
    background: #fbfcff;
    padding: 34px 14px;
    color: var(--muted, #64748b);
}

.publish-meta li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13.5px;
    padding: 7px 0;
    border-bottom: 1px dashed var(--line, #e6eaf2);
}

.publish-meta li:last-child {
    border-bottom: 0;
}

.publish-meta li span:first-child {
    font-weight: 600;
    color: var(--ink-soft, #334155);
}
</style>

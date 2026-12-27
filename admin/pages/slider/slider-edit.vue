<template>
    <title>Edit Hero Slide</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Edit Hero Slide</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Home</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">
                                    <LazyNuxtLink to="/slider/slider">Back to List</LazyNuxtLink>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <!-- Start -->
                    <div class="card border-top border-0 border-4 border-info">
                        <div class="card-body">
                            <div class="border p-4 rounded">
                                <form @submit.prevent="saveData()" id="formrest" class="forms-sample"
                                    enctype="multipart/form-data">
                                    <div class="row mb-3">
                                        <label for="badge" class="col-sm-3 col-form-label">Badge</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" v-model="form.badge" id="badge"
                                                placeholder="e.g. Bitcoin Network" />
                                            <span class="text-danger" v-if="errors.badge">{{ errors.badge[0] }}</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="title" class="col-sm-3 col-form-label">Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" v-model="form.title" id="title"
                                                placeholder="e.g. Mine Bitcoin, Earn Every Day" />
                                            <span class="text-danger" v-if="errors.title">{{ errors.title[0] }}</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="text" class="col-sm-3 col-form-label">Text</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" v-model="form.text" id="text" rows="3"
                                                placeholder="Short description shown under the title"></textarea>
                                            <span class="text-danger" v-if="errors.text">{{ errors.text[0] }}</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="image_file" class="col-sm-3 col-form-label">Slide Image</label>
                                        <div class="col-sm-9">
                                            <input type="file" class="form-control" id="image_file"
                                                accept="image/png,image/jpeg,image/webp" @change="onFileSelected" />
                                            <small class="form-text text-muted">
                                                <strong>Recommended image size: 1600 × 600 px</strong> (wide hero
                                                banner), JPG / PNG / WebP, max 2 MB. Leave empty to keep the current
                                                image.
                                            </small>
                                            <span class="text-danger" v-if="errors.image_file">{{ errors.image_file[0]
                                            }}</span>
                                            <div v-if="previewUrl" class="mt-2">
                                                <img :src="previewUrl" alt="Preview"
                                                    style="width:100%; max-width:640px; aspect-ratio:1600 / 600; object-fit:cover; border-radius:6px;" />
                                                <div><small>Preview cropped to the 1600 × 600 (2.67:1) hero banner
                                                        ratio</small></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="sort_order" class="col-sm-3 col-form-label">Sort Order</label>
                                        <div class="col-sm-9">
                                            <input type="number" min="0" class="form-control" v-model="form.sort_order"
                                                id="sort_order" placeholder="Lower numbers appear first" />
                                            <span class="text-danger" v-if="errors.sort_order">{{ errors.sort_order[0]
                                            }}</span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="status" class="col-sm-3 col-form-label">Status</label>
                                        <div class="col-sm-9">
                                            <select name="status" v-model="form.status" class="form-control">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <label class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-9">
                                            <button type="submit" class="btn btn-success px-5 w-100"><i
                                                    class="bx bx-check-circle mr-1"></i> Update</button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- END -->
            </section>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import swal from 'sweetalert2';

definePageMeta({
    middleware: 'is-logged-out',
})

const router = useRouter();
const file = ref(null);
const previewUrl = ref(null);
const errors = ref({});

const form = reactive({
    id: null,
    badge: '',
    title: '',
    text: '',
    image: '',
    sort_order: '',
    status: '1',
});

const apiOrigin = (() => {
    const base = axios.defaults.baseURL || '';
    return base.replace(/\/api\/?$/, '');
})();

const imageUrl = (path) => {
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    return apiOrigin + (path.startsWith('/') ? path : '/' + path);
};

const loadSlide = () => {
    const id = router.currentRoute.value.query.parameter;
    if (!id) {
        router.push('/slider/slider');
        return;
    }
    axios.get(`/mining/hero-slides/${id}`).then((response) => {
        const slide = response.data?.data;
        if (!slide) return;
        form.id = slide.id;
        form.badge = slide.badge || '';
        form.title = slide.title || '';
        form.text = slide.text || '';
        form.image = slide.image || '';
        form.sort_order = slide.sort_order;
        form.status = String(slide.status);
        previewUrl.value = imageUrl(slide.image);
    }).catch((error) => {
        console.error('Error loading slide:', error);
    });
};

const onFileSelected = (event) => {
    const selected = event.target.files[0];
    if (!selected) return;
    file.value = selected;
    previewUrl.value = URL.createObjectURL(selected);
};

const saveData = () => {
    const formData = new FormData();
    formData.append('badge', form.badge || '');
    formData.append('title', form.title || '');
    formData.append('text', form.text || '');
    formData.append('image', form.image || '');
    formData.append('sort_order', form.sort_order === '' ? '' : form.sort_order);
    formData.append('status', form.status);
    if (file.value) {
        formData.append('image_file', file.value);
    }

    axios.post(`/mining/hero-slides/${form.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
    }).then(() => {
        success_noti();
        router.push('/slider/slider');
    }).catch((error) => {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors || {};
        } else {
            console.error('An error occurred:', error);
        }
    });
};

const success_noti = () => {
    const Toast = swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 1000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = swal.stopTimer;
            toast.onmouseleave = swal.resumeTimer;
        }
    });
    Toast.fire({
        icon: "success",
        title: "Slide has been successfully updated."
    });
};

onMounted(() => {
    loadSlide();
});
</script>

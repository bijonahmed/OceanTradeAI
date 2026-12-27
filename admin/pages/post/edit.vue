<template>
    <title>Edit Post</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Edit Post</p>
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
                    <form @submit.prevent="saveData()" id="formrest" class="forms-sample" enctype="multipart/form-data">
                        <div class="row">
                            <!-- ================= Main column ================= -->
                            <div class="col-lg-8 col-md-12">
                                <div class="card">
                                    <div class="card-header px-3 py-2">
                                        <h3 class="card-title mb-0">
                                            <i class="fas fa-pen-fancy mr-1 text-primary"></i> Post Content
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <!-- Title (read-only: set when the post is created) -->
                                        <div class="form-group">
                                            <label for="input-name-1">Title</label>
                                            <input type="text" class="form-control" id="input-name-1"
                                                v-model="insertdata.name" readonly placeholder="Untitled post" />
                                            <input type="hidden" v-model="insertdata.id" class="form-control" />
                                            <small class="text-muted">The title is set when the post is created and
                                                cannot be changed here.</small>
                                            <span class="text-danger" v-if="errors.name">{{ errors.name[0] }}</span>
                                        </div>

                                        <!-- Short description (hidden field kept for form state) -->
                                        <div class="form-group d-none">
                                            <label>Short. Description</label>
                                            <div class="editor-slot" ref="summernoteEditorShort" style="height: 100%;"></div>
                                        </div>

                                        <!-- Full description -->
                                        <div class="form-group mb-2">
                                            <label for="input-description-1">Description <span
                                                    class="text-danger">*</span></label>
                                            <div class="editor-slot" ref="summernoteEditorFull" style="height: 100%;"></div>
                                            <span class="text-danger" v-if="errors.description_full">{{
                errors.description_full[0]
              }}</span>
                                        </div>

                                        <!-- Additional images (hidden field kept for form state) -->
                                        <div class="form-group d-none">
                                            <label>Additional Image</label>
                                            <input type="file" multiple class="form-control" accept="image/png,image/jpeg"
                                                @change="handleImageUpload" id="fileInput" />
                                            <div class="row mt-3">
                                                <div class="col-md-3" v-for="(image, index) in images" :key="index">
                                                    <div class="card">
                                                        <img :src="image.url" class="card-img-top img-fluid"
                                                            alt="Preview" />
                                                        <div class="card-body">
                                                            <button type="button" class="btn btn-danger btn-sm"
                                                                @click="removeImage(index)">
                                                                Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
                                    <div class="card-body">
                                        <label class="upload-zone w-100 text-center" for="thumbInput">
                                            <template v-if="previewUrl">
                                                <img :src="previewUrl" alt="Preview" class="upload-preview" />
                                            </template>
                                            <template v-else>
                                                <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                                <p class="mb-1 font-weight-bold">Click to upload image</p>
                                                <small class="text-muted">JPG or PNG · recommended 800 × 600 px</small>
                                            </template>
                                        </label>
                                        <input type="file" class="d-none" id="thumbInput" accept="image/png,image/jpeg"
                                            ref="files" @change="onFileSelected" />
                                        <div class="text-center mt-2" v-if="previewUrl">
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                @click="clearImage">
                                                <i class="fas fa-times mr-1"></i> Remove
                                            </button>
                                        </div>
                                        <small class="text-muted d-block mt-1" v-if="!file">
                                            Leave empty to keep the current image.
                                        </small>
                                        <span class="text-danger" v-if="errors.files">{{ errors.files[0] }}</span>
                                    </div>
                                </div>

                                <!-- Publish -->
                                <div class="card mt-3">
                                    <div class="card-header px-3 py-2">
                                        <h3 class="card-title mb-0">
                                            <i class="fas fa-paper-plane mr-1 text-primary"></i> Publish
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select id="category" class="form-control" v-model="insertdata.status">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                            <span class="text-danger" v-if="errors.status">{{ errors.status[0] }}</span>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100 mb-2" :disabled="saving">
                                            <i class="bx bx-check-circle mr-1"></i>
                                            {{ saving ? 'Updating…' : 'Update Post' }}
                                        </button>
                                        <LazyNuxtLink to="/post/list" class="btn btn-secondary w-100">
                                            <i class="fas fa-arrow-left mr-1"></i> Cancel
                                        </LazyNuxtLink>
                                    </div>
                                </div>

                                <!-- Meta -->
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
                                                <span class="text-muted">#{{ insertdata.id || '—' }}</span>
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
                    </form>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
import swal from 'sweetalert2';
import { useRouter } from 'vue-router';
const router = useRouter();
import 'summernote/dist/summernote-bs4.js';
import 'summernote/dist/summernote-bs4.css';
if (process.client) {
    window.Swal = swal;
}

definePageMeta({
    middleware: 'is-logged-out',
})

const insertdata = reactive({
    id: '',
    name: '',
    categoryId: '',
    question: '',
    answer: '',
    images: '',
    status: '1',
});
const meta = reactive({
    createdAt: '',
    entryBy: '',
});

// Define a ref to store the HTML content of the editor
const descriptionShort = ref('');
const descriptionFull = ref('');

const previewUrl = ref(null);
const images = ref([]);
const file = ref(null);
const files = ref(null);
const errors = ref({});
const saving = ref(false);
const summernoteEditorShort = ref({});
const summernoteEditorFull = ref({});
const postCat = ref([]);

const allPostCategory = async () => {
    try {
        const response = await axios.get(`/category/postCategorysearch`);
        postCat.value = response.data;
    } catch (error) {
        console.error(error);
    }
};

const checkImageDimensions = (file) => {
    const reader = new FileReader();
    reader.onload = (e) => {
        const img = new Image();
        img.src = e.target.result;
        img.onload = () => {
            if (img.width === 300 && img.height === 300) {
                const url = e.target.result;
                images.value = Array.isArray(images.value) ? images.value : [];
                images.value.push({
                    url,
                    file
                });
            } else {
                alert('Image dimensions must be 300x300 pixels.');
                const fileInput = document.getElementById('fileInput');
                if (fileInput) {
                    fileInput.value = '';
                }
            }
        };
    };
    reader.readAsDataURL(file);
};

const removeImage = (index) => {
    images.value.splice(index, 1);
};

const previewImage = (event) => {
    const file = event.target.files[0];
    previewUrl.value = URL.createObjectURL(file);
    checkImageDimensions(file);
};

const onFileSelected = (event) => {
    previewImage(event)
    file.value = event.target.files[0];
};

const clearImage = () => {
    file.value = null;
    previewUrl.value = null;
    const input = document.getElementById('thumbInput');
    if (input) input.value = '';
};

const handleImageUpload = (event) => {
    const files = event.target.files;
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        checkImageDimensions(file);
    }
};

const saveData = () => {
    saving.value = true;
    const formData = new FormData();

    images.value.forEach((image) => {
        formData.append('images[]', image.file);
    });
    formData.append('id', insertdata.id);
    if (file.value) {
        formData.append('files', file.value);
    }
    formData.append('description_full', descriptionFull.value);
    formData.append('status', insertdata.status);

    axios.post('/post/update', formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    }).then((res) => {
        success_noti();
        const product_id = res.data.product_id;
        router.push({
            path: '/post/preview',
            query: {
                parameter: product_id
            }
        });

    }).catch(error => {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors;
        } else {
            console.error("An error occurred:", error);
        }
    }).finally(() => {
        saving.value = false;
    });
};

const success_noti = () => {
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 1000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });
    Toast.fire({
        icon: "success",
        title: "Your data has been successfully inserted."
    });
};

//Find Post Row
const productrow = () => {
    const product_id = router.currentRoute.value.query.parameter;
    axios.get(`/post/postrow/${product_id}`).then(response => {
        insertdata.id = response.data.data.id;
        insertdata.name = response.data.data.name;
        insertdata.description_full = response.data.data.description_full;
        insertdata.status = String(response.data.data.status);

        meta.createdAt = response.data.createdAt;
        meta.entryBy = response.data.entryBy;

        previewUrl.value = response.data.images;

        if (summernoteEditorShort.value) {
            const editor = window.$(summernoteEditorShort.value);
            editor.summernote({
                callbacks: {
                    onChange: handleEditorChange
                }
            });
            editor.summernote('code', response.data.data.description_short);
        }

        if (summernoteEditorFull.value) {
            const editor = window.$(summernoteEditorFull.value);
            editor.summernote({
                callbacks: {
                    onChange: handleEditorChangeFull
                }
            });
            editor.summernote('code', response.data.data.description_full);
        }

    }).catch((error) => {
        console.error('Error loading post:', error);
    });
};

const handleEditorChange = (content) => {
    descriptionShort.value = content;
};

const handleEditorChangeFull = (content) => {
    descriptionFull.value = content;
};

// Call the loadeditor function when the component is mounted
onMounted(async () => {
    productrow();
    allPostCategory();

    $(summernoteEditorShort.value).summernote({
        callbacks: {
            onChange: (contents) => {
                descriptionShort.value = contents;
            }
        }
    });

    $(summernoteEditorFull.value).summernote({
        callbacks: {
            onChange: (contents) => {
                descriptionFull.value = contents;
            }
        }
    });

});
</script>

<style scoped>
.upload-zone {
    display: block;
    border: 2px dashed #c9d4ee;
    border-radius: 10px;
    background: #fbfcff;
    padding: 26px 14px;
    cursor: pointer;
    color: var(--muted, #64748b);
    transition: border-color 0.15s ease, background 0.15s ease;
}

.upload-zone:hover {
    border-color: #818cf8;
    background: #f6f8ff;
}

.upload-preview {
    max-width: 100%;
    max-height: 220px;
    border-radius: 8px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.12);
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

/* ---------- Summernote editor beautification ---------- */
/* 2px gap between the label and the editor */
.editor-slot {
    margin-top: 2px;
}

.editor-slot :deep(.note-editor) {
    border: 1px solid #dfe5f0 !important;
    border-radius: 8px;
    box-shadow: none !important;
    overflow: hidden;
    margin: 2px 0;
    background: #fff;
}

.editor-slot :deep(.note-editor:focus-within) {
    border-color: #818cf8;
}

.editor-slot :deep(.note-toolbar) {
    background: linear-gradient(180deg, #f9fbff 0%, #f2f6fd 100%);
    border-bottom: 1px solid #e6eaf2;
    border-radius: 8px 8px 0 0;
    padding: 8px 10px;
}

.editor-slot :deep(.note-editing-area) {
    padding: 0;
}

/* Padding on both sides of the editable text area */
.editor-slot :deep(.note-editable) {
    padding: 12px 15px !important;
    min-height: 240px;
    font-size: 14.5px;
    line-height: 1.7;
    color: var(--ink-soft, #334155);
    background: #fff;
}

.editor-slot :deep(.note-placeholder) {
    padding: 12px 15px;
    color: #94a3b8;
}
</style>

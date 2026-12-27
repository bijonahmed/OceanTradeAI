<template>
  <title>Add Post</title>
  <div>
    <div class="content-wrapper">
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <p>New Post</p>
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
                    <!-- Title -->
                    <div class="form-group">
                      <label for="input-name-1">Title <span class="text-danger">*</span></label>
                      <input type="text" name="name" placeholder="Enter post title" v-model="insertdata.name"
                        class="form-control" id="input-name-1" />
                      <input type="hidden" name="id" id="id" class="form-control" />
                      <span class="text-danger" v-if="errors.name">{{ errors.name[0] }}</span>
                    </div>

                    <!-- Short description (hidden field kept for form state) -->
                    <div class="form-group d-none">
                      <label for="input-description-1">Short. Description</label>
                      <div class="editor-slot" ref="summernoteEditorShort" style="height: 100%;"></div>
                    </div>

                    <!-- Category (hidden field kept for form state) -->
                    <div class="form-group d-none">
                      <label>Post Categories</label>
                      <select id="category" class="form-control" v-model="insertdata.categoryId">
                        <option v-for="option in postCat" :value="option.id" :key="option.id">{{ option.name }}
                        </option>
                      </select>
                      <span class="text-danger" v-if="errors.categoryId">{{ errors.categoryId[0] }}</span>
                    </div>

                    <!-- Full description -->
                    <div class="form-group mb-2">
                      <label for="input-description-1">Description <span class="text-danger">*</span></label>
                      <div class="editor-slot" ref="summernoteEditorFull" style="height: 100%;"></div>
                      <span class="text-danger" v-if="errors.description_full">{{ errors.description_full[0]
                      }}</span>
                    </div>

                    <!-- FAQ question / answer (only for category 3) -->
                    <template v-if="insertdata.categoryId === 3">
                      <hr />
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Question</label>
                            <input type="text" placeholder="Enter question" v-model="insertdata.question"
                              class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Answer</label>
                            <input type="text" placeholder="Enter answer" v-model="insertdata.answer"
                              class="form-control" />
                          </div>
                        </div>
                      </div>
                    </template>

                    <!-- Additional images (hidden field kept for form state) -->
                    <div class="form-group d-none">
                      <label>Additional Image</label>
                      <input type="file" multiple class="form-control" accept="image/png,image/jpeg"
                        @change="handleImageUpload" id="fileInput" />
                      <div class="row mt-3">
                        <div class="col-md-3" v-for="(image, index) in images" :key="index">
                          <div class="card">
                            <img :src="image.url" class="card-img-top img-fluid" alt="Preview" />
                            <div class="card-body">
                              <button type="button" class="btn btn-danger btn-sm" @click="removeImage(index)">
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
                    <input type="file" class="d-none" id="thumbInput" accept="image/png,image/jpeg" ref="files"
                      @change="onFileSelected" />
                    <div class="text-center mt-2" v-if="previewUrl">
                      <button type="button" class="btn btn-outline-secondary btn-sm" @click="clearImage">
                        <i class="fas fa-times mr-1"></i> Remove
                      </button>
                    </div>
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
                    <ul class="publish-meta list-unstyled mb-3">
                      <li>
                        <span>Status</span>
                        <span class="badge bg-success">Active</span>
                      </li>
                      <li>
                        <span>Visibility</span>
                        <span class="text-muted">Public</span>
                      </li>
                    </ul>
                    <button type="submit" class="btn btn-success w-100 mb-2" :disabled="saving">
                      <i class="bx bx-check-circle mr-1"></i>
                      {{ saving ? 'Saving…' : 'Create Post' }}
                    </button>
                    <LazyNuxtLink to="/post/list" class="btn btn-secondary w-100">
                      <i class="fas fa-arrow-left mr-1"></i> Cancel
                    </LazyNuxtLink>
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
import 'summernote/dist/summernote-bs4.js';
import 'summernote/dist/summernote-bs4.css';
const router = useRouter()
window.Swal = swal;
const insertdata = reactive({
  name: '',
  categoryId: '',
  question: '',
  answer: '',
  images: '',
  status: 1,
});
// Define a ref to store the HTML content of the editor
const categoryId = ref(null);
const descriptionShort = ref('');
const descriptionFull = ref('');
const previewUrl = ref(null);
const images = ref([]);
const postCat = ref([]);

const file = ref(null);
const files = ref(null);
const errors = ref({});
const saving = ref(false);
const summernoteEditorShort = ref({});
const summernoteEditorFull = ref({});

// Initialize Summernote editor

definePageMeta({
  middleware: 'is-logged-out',
})

onMounted(() => {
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

// Define your methods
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

        // Ensure images.value is initialized as an array
        images.value = Array.isArray(images.value) ? images.value : [];

        images.value.push({
          url,
          file
        });
      } else {
        alert('Image dimensions must be 300x300 pixels.');
        // Reset file input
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

const checkImageDimensionsThunbnail = (file) => {
  const reader = new FileReader();
  reader.onload = (e) => {
    const img = new Image();
    img.src = e.target.result;
    img.onload = () => {
      previewUrl.value = e.target.result;
    };
  };
  reader.readAsDataURL(file);
};


const previewImage = (event) => {
  const file = event.target.files[0];
  previewUrl.value = URL.createObjectURL(file);
  checkImageDimensionsThunbnail(file);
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
  images.value.forEach((image, index) => {
    formData.append('images[]', image.file);
  });

  if (file.value) {
    formData.append('files', file.value);
  }
  formData.append('name', insertdata.name);
  formData.append('categoryId', insertdata.categoryId);
  formData.append('description_short', descriptionShort.value);
  formData.append('description_full', descriptionFull.value);
  formData.append('question', insertdata.question);
  formData.append('answer', insertdata.answer);

  axios.post('/post/save', formData, {
    headers: {
      'Content-Type': 'multipart/form-data'
    }
  }).then((res) => {
    $('#formrest')[0].reset();
    success_noti();
    const product_id = res.data.product_id;
    // Redirect to post preview page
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

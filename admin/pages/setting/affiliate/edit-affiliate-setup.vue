<template>
    <title>Edit Affiliate Level</title>
    <div>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <p>Edit Affiliate Level</p>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item">
                                    <LazyNuxtLink to="/admin/dashboard">Dashboard</LazyNuxtLink>
                                </li>
                                <li class="breadcrumb-item active">
                                    <LazyNuxtLink to="/setting/affiliate/affiliate-setup-list">Back to List</LazyNuxtLink>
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
                        <div class="border p-4 rounded">
                            <form @submit.prevent="saveData()" id="formrest" class="forms-sample">
                                <div class="card card-primary card-outline card-tabs">
                                    <div class="card-header p-0 pt-1 border-bottom-0">
                                        <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="custom-tabs-three-home-tab"
                                                    data-toggle="pill" href="#custom-tabs-three-home" role="tab"
                                                    aria-controls="custom-tabs-three-home"
                                                    aria-selected="true">General</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content" id="custom-tabs-three-tabContent">
                                            <div class="tab-pane fade active show" id="custom-tabs-three-home"
                                                role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">
                                                <!-- General  -->

                                                <div class="row mb-3 required">
                                                    <label class="col-sm-3 col-form-label required-label">Level</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" v-model="insertdata.level"
                                                            class="form-control" @keypress="isNumber($event)" />
                                                        <span class="text-danger" v-if="errors.level">{{ errors.level[0]
                                                            }}</span>
                                                    </div>
                                                </div>

                                                <div class="row mb-3 required">
                                                    <label class="col-sm-3 col-form-label required-label">Name</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" v-model="insertdata.name"
                                                            class="form-control" />
                                                        <span class="text-danger" v-if="errors.name">{{ errors.name[0]
                                                            }}</span>
                                                    </div>
                                                </div>

                                                <div class="row mb-3 required">
                                                    <label class="col-sm-3 col-form-label required-label">Trade Profit
                                                        Comm. (%)</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" v-model="insertdata.trade_profit_comission"
                                                            class="form-control" @keypress="isNumber($event)" />
                                                        <span class="text-danger"
                                                            v-if="errors.trade_profit_comission">{{
                                                                errors.trade_profit_comission[0] }}</span>
                                                    </div>
                                                </div>

                                                <div class="row mb-3 required">
                                                    <label class="col-sm-3 col-form-label required-label">Status</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control" v-model="insertdata.status">
                                                            <option value="1">Active</option>
                                                            <option value="0">Inactive</option>
                                                        </select>
                                                        <span class="text-danger" v-if="errors.status">{{ errors.status[0]
                                                            }}</span>
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-success px-5 w-100">
                                                    <i class="bx bx-check-circle mr-1"></i> Save
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- END -->
            </section>
        </div>
    </div>
</template>

<script setup>
definePageMeta({
    middleware: "is-logged-out",
});
import { ref, reactive, onMounted } from "vue";
import axios from "axios";
import swal from "sweetalert2";
const router = useRouter();
window.Swal = swal;

const errors = ref({});
const insertdata = reactive({
    id: "",
    level: "",
    name: "",
    trade_profit_comission: "0.00",
    status: 1,
});

const isNumber = ($event) => {
    let keyCode = $event.keyCode ? $event.keyCode : $event.which;
    if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) {
        // 46 is dot
        $event.preventDefault();
    }
};

const saveData = () => {
    const formData = new FormData();
    formData.append("id", insertdata.id);
    formData.append("level", insertdata.level);
    formData.append("name", insertdata.name);
    formData.append("trade_profit_comission", insertdata.trade_profit_comission);
    formData.append("status", insertdata.status);

    axios.post("/affiliate/saveAffiliateSetup", formData, {
        headers: {
            "Content-Type": "multipart/form-data",
        },
    })
        .then(() => {
            success_noti();
            router.push({ path: "/setting/affiliate/affiliate-setup-list" });
        })
        .catch((error) => {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;
            } else {
                console.error("An error occurred:", error);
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
        },
    });
    Toast.fire({
        icon: "success",
        title: "Your data has been successfully updated.",
    });
};

const checkRow = () => {
    const id = router.currentRoute.value.query.parameter;
    insertdata.id = id;
    axios.get(`/affiliate/affiliateSetupRow/${id}`).then((response) => {
        insertdata.id = response.data.data.id;
        insertdata.level = response.data.data.level;
        insertdata.name = response.data.data.name;
        insertdata.trade_profit_comission = response.data.data.trade_profit_comission;
        insertdata.status = response.data.data.status;
    }).catch(() => {
        swal.fire("Error", "Could not load level details.", "error");
    });
};

onMounted(() => {
    checkRow();
});
</script>

<style scoped>
.required-label::after {
    content: "\2605";
    color: red;
    margin-right: 4px;
}

.text-danger {
    color: red;
}

.text-center {
    text-align: center;
}

ol,
ul {
    padding-left: 0rem;
}

ul {
    list-style: none;
}
</style>

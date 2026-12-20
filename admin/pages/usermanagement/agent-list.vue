<template>
    <title>Agent List</title>
    <div class="al-page">
        <div class="content-wrapper">
            <section class="content mt-3">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-12 mb-2">
                                    <input type="text" v-model="searchQuery" class="form-control"
                                        placeholder="Search Name" />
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
                                    <div>

                                        <!-- ── Agent table ─────────────────────────────────── -->
                                        <div class="table-responsive table-wrapper al-wrap">
                                            <table class="table w-100 al-table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="al-w-id">ID / Name</th>
                                                        <th>Email / Phone</th>
                                                        <th>Date &amp; Time</th>
                                                        <th>IP</th>
                                                        <th>User Account Info</th>
                                                        <th class="text-center al-w-status">Status</th>
                                                        <th class="text-center al-w-action">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr v-for="item in productdata" :key="item.id">
                                                        <!-- 1 · ID / Name -->
                                                        <td>
                                                            <div class="al-line1 al-mono">{{ padId(item.id) }}</div>
                                                            <div class="al-line2">{{ item.name || "—" }}</div>
                                                        </td>

                                                        <!-- 2 · Email / Phone -->
                                                        <td>
                                                            <div class="al-line1">{{ item.email || "—" }}</div>
                                                            <div class="al-line2">{{ item.phone_number || "—" }}</div>
                                                        </td>

                                                        <!-- 3 · Date & Time -->
                                                        <td>
                                                            <div class="al-line1">
                                                                <span class="al-label">Reg:</span>{{ item.created_at || "—" }}
                                                            </div>
                                                            <div class="al-line2">
                                                                <span class="al-label">Last Login:</span>{{ item.lastlogin_datetime || "—" }}
                                                            </div>
                                                        </td>

                                                        <!-- 4 · IP -->
                                                        <td>
                                                            <div class="al-line1 al-mono">
                                                                <span class="al-label">Reg IP:</span>{{ item.register_ip || "—" }}
                                                            </div>
                                                            <div class="al-line2 al-mono">
                                                                <span class="al-label">Login IP:</span>{{ item.lastlogin_ip || "—" }}
                                                            </div>
                                                        </td>

                                                        <!-- 5 · User Account Info -->
                                                        <td>
                                                            <div class="al-line1">{{ item.remarks || "—" }}</div>
                                                            <!-- <div class="al-line2">{{ item.email || "—" }}</div> -->
                                                        </td>

                                                        <!-- 6 · Status -->
                                                        <td class="text-center">
                                                            <span class="badge al-badge"
                                                                :class="statusClass(item.status)">
                                                                {{ item.status || "—" }}
                                                            </span>
                                                        </td>

                                                        <!-- 7 · Action -->
                                                        <td class="text-center">
                                                            <div class="btn-group al-actions">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-secondary"
                                                                    title="Details" @click="getDetails(item.id)">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-primary" title="Edit"
                                                                    @click="edit(item.id)">
                                                                    <i class="fas fa-pen"></i>
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-info"
                                                                    title="Change password" @click="changePass(item.id)">
                                                                    <i class="fas fa-key"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    <tr v-if="productdata.length === 0">
                                                        <td colspan="7" class="text-center al-empty">
                                                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                                            No agents found for the current search.
                                                        </td>
                                                    </tr>
                                                </tbody>

                                                <tfoot>
                                                    <tr>
                                                        <th>ID / Name</th>
                                                        <th>Email / Phone</th>
                                                        <th>Date &amp; Time</th>
                                                        <th>IP</th>
                                                        <th>User Account Info</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">Action</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                        <center>
                                            <div class="pagination" style="text-align: center">
                                                <button :disabled="currentPage === 1" @click="fetchData(currentPage - 1)">
                                                    Previous
                                                </button>
                                                <template v-for="pageNumber in displayedPages" :key="pageNumber">
                                                    <button @click="fetchData(pageNumber)">
                                                        {{ pageNumber }}
                                                    </button>
                                                </template>
                                                <button :disabled="currentPage === totalPages"
                                                    @click="fetchData(currentPage + 1)">
                                                    Next
                                                </button>
                                            </div>
                                        </center>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- ── Details modal ─────────────────────────────────────────── -->
        <div class="modal fade al-details" id="agentDetails" tabindex="-1" role="dialog"
            aria-labelledby="agentDetailsTitle" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header al-modal__head">
                        <div class="al-modal__ident">
                            <h5 class="modal-title mb-0" id="agentDetailsTitle">
                                {{ details.name || "Agent details" }}
                            </h5>
                            <small class="al-modal__sub">
                                Agent #{{ padId(details.user_id) }}<template v-if="details.rulename">
                                    &middot; {{ details.rulename }}</template>
                            </small>
                        </div>
                        <span class="badge al-badge" :class="statusClass(details.status)">
                            {{ details.status || "—" }}
                        </span>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="text-center py-5" v-if="detailsLoading">
                            <Loader />
                        </div>

                        <template v-else>
                            <h6 class="al-section">
                                <i class="fas fa-id-card"></i> Account
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table al-kv mb-3">
                                        <tbody>
                                            <tr>
                                                <td>Agent ID</td>
                                                <td class="text-right al-mono">{{ padId(details.user_id) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Full name</td>
                                                <td class="text-right">{{ details.name || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>Email</td>
                                                <td class="text-right">{{ details.email || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>Phone</td>
                                                <td class="text-right">{{ details.phone_number || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>Password</td>
                                                <td class="text-right">{{ details.show_password || "—" }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table al-kv mb-3">
                                        <tbody>
                                            <tr>
                                                <td>User account ID</td>
                                                <td class="text-right al-mono">{{ padId(details.user_id) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Username</td>
                                                <td class="text-right">{{ details.email || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>Role</td>
                                                <td class="text-right">{{ details.rulename || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>Email verified</td>
                                                <td class="text-right">{{ details.email_verified || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>KYC</td>
                                                <td class="text-right">{{ details.kyc_status || "—" }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <h6 class="al-section">
                                <i class="fas fa-clock"></i> Date &amp; Time
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table al-kv mb-3">
                                        <tbody>
                                            <tr>
                                                <td>Registered</td>
                                                <td class="text-right">{{ details.created_at || "—" }}</td>
                                            </tr>
                                            <tr>
                                                <td>Last login</td>
                                                <td class="text-right">{{ details.lastlogin_datetime || "—" }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table al-kv mb-3">
                                        <tbody>
                                            <tr>
                                                <td>Register IP</td>
                                                <td class="text-right al-mono">
                                                    {{ details.register_ip || "—" }}
                                                    <div class="al-modal__meta">{{ details.register_country || "—" }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Login IP</td>
                                                <td class="text-right al-mono">
                                                    {{ details.lastlogin_ip || "—" }}
                                                    <div class="al-modal__meta">{{ details.lastlogin_country || "—" }}</div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="modal-footer al-modal__foot">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning" :disabled="!details.user_id"
                            @click="edit(details.user_id)">
                            <i class="fas fa-pen"></i> Edit
                        </button>
                        <button type="button" class="btn btn-info" :disabled="!details.user_id"
                            @click="changePass(details.user_id)">
                            <i class="fas fa-key"></i> Change password
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from "vue";
import axios from "axios";
import swal from "sweetalert2";
definePageMeta({
    middleware: 'is-logged-out',
    title: 'Admin' // Set your desired page title here

})
const router = useRouter();
const loading = ref(false);
const currentPage = ref(1);
const pageSize = 10;
const totalRecords = ref(0);
const totalPages = ref(0);
const productdata = ref([]);
const searchQuery = ref(""); // Add a ref for the search query
const selectedFilter = ref(1); // Add a ref for the search query

const fetchData = async (page) => {
    try {
        loading.value = true;
        const response = await axios.get(`/user/allAgent`, {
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

// ── Presentation helpers ──────────────────────────────────────────
// Zero-padded, fixed-width identifier (e.g. 2 -> "0002").
const padId = (id) => {
    if (id === null || id === undefined || id === "") return "—";
    return String(id).padStart(4, "0");
};

// Maps a status string onto a Bootstrap badge class so Active / Inactive /
// Pending (and anything else) always render as a distinct, professional pill.
const statusClass = (status) => {
    const value = String(status || "").trim().toLowerCase();
    if (value === "active") return "badge-success";
    if (value === "inactive") return "badge-danger";
    if (value === "pending") return "badge-warning";
    if (value === "suspended" || value === "blocked") return "badge-dark";
    return "badge-secondary";
};

// ── Details modal ─────────────────────────────────────────────────
const detailsLoading = ref(false);
const emptyDetails = {
    user_id: "",
    name: "",
    rulename: "",
    status: "",
    email: "",
    phone_number: "",
    show_password: "",
    created_at: "",
    lastlogin_datetime: "",
    register_ip: "",
    lastlogin_ip: "",
    register_country: "",
    lastlogin_country: "",
    email_verified: "",
    kyc_status: "",
};
const details = ref({ ...emptyDetails });

const getDetails = async (id) => {
    $("#agentDetails").modal("show");
    details.value = { ...emptyDetails, user_id: id };
    detailsLoading.value = true;
    try {
        const response = await axios.get(`/user/findUserDetails`, { params: { id } });
        details.value = response.data || { ...emptyDetails };
    } catch (error) {
        console.error("Error loading agent details:", error);
        swal.fire("Error", "Could not load agent details.", "error");
    } finally {
        detailsLoading.value = false;
    }
};

// Define a method to handle editing
const edit = (id) => {

    $("#agentDetails").modal("hide");
    router.push({
        path: '/usermanagement/agentedit',
        query: {
            parameter: id
        }
    });
    // Your logic for editing goes here
    console.log('Editing item with id:', id);
};

// Define a method to handle editing
const changePass = (id) => {

    $("#agentDetails").modal("hide");
    router.push({
        path: '/usermanagement/changePassword',
        query: {
            parameter: id
        }
    });
    // Your logic for editing goes here
    console.log('Change Password id:', id);
};

// Define a method to handle deleting
const deleteProduct = (id) => {
    // Your logic for deleting goes here
    console.log('Deleting item with id:', id);
};

// Define a method to handle previewing
const preview = (id) => {
    router.push({
        path: '/products/preview',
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

<style>
.pagination {
    display: inline-block;
    text-align: center;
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

.card-body {
    -ms-flex: 1 1 auto;
    flex: 1 1 auto;
    min-height: 1px;
    padding: 0.5rem;
}

.btnSize {
    font-size: 14px;
    padding: 3px;
}

/* Table */
.table-wrapper {
    width: 100%;
    /* max-width: 500px; */
    overflow-x: auto;
}

.table td,
.table th {
    padding: .2rem;
    vertical-align: top;
    border-top: 1px solid #dae2ea;
}

table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    padding: 1px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background-color: rgb(221, 221, 221);
}</style>

<style scoped>
/* ══════════════════════════════════════════════════════════════
   AGENT LIST — two-line, information-dense table.
   Every piece of text on this page is 13px; hierarchy is carried
   by weight / colour / casing rather than size. All selectors
   below are more specific than the legacy global table rules
   above, so they win cleanly.
   ══════════════════════════════════════════════════════════════ */
.al-page {
    /* Same family as the AdminLTE sidebar and the rest of the admin. */
    font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    font-size: 14px;
    line-height: 1.45;
    color: #212529;
}

.al-mono {
    font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    font-variant-numeric: tabular-nums;
}

/* ── Wrapper ──────────────────────────────────────────────────── */
.al-wrap {
    border: 1px solid #e4e7eb;
    border-radius: 6px;
    background: #fff;
}

.al-table {
    margin-bottom: 0;
    min-width: 1040px;
    border-collapse: separate;
    border-spacing: 0;
}

/* ── Header band ──────────────────────────────────────────────── */
.al-table thead th {
    background: #1f2937;
    color: #e5e7eb;
    font-size: 14px;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    white-space: nowrap;
    padding: 10px;
    border-top: 0;
    border-bottom: 0;
    border-color: transparent;
    vertical-align: middle;
    text-align: left;
}
.al-table thead th:first-child {
    border-top-left-radius: 5px;
}
.al-table thead th:last-child {
    border-top-right-radius: 5px;
}
.al-table thead th.text-center {
    text-align: center;
}
.al-w-id {
    width: 130px;
}
.al-w-status {
    width: 96px;
}
.al-w-action {
    width: 140px;
}

/* ── Body rows ────────────────────────────────────────────────── */
.al-table tbody td {
    padding: 10px;
    border-top: 1px solid #f1f3f5;
    border-color: #f1f3f5;
    vertical-align: middle;
    color: #212529;
    font-size: 14px;
    text-align: left;
    line-height: 1.4;
}
.al-table tbody td.text-center {
    text-align: center;
}
.al-table tbody tr:last-child td {
    border-bottom: 0;
}
.al-table tbody tr:hover td {
    background-color: #f3f8ff;
}

/* ── Two-line cell typography ─────────────────────────────────── */
.al-line1 {
    font-size: 14px;
    font-weight: 400;
    color: #111827;
    line-height: 1.4;
    word-break: break-word;
}
.al-line2 {
    font-size: 14px;
    font-weight: 400;
    color: #6b7280;
    line-height: 1.4;
    margin-top: 2px;
    word-break: break-word;
}
.al-label {
    font-size: 14px;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #9aa3af;
    margin-right: 4px;
}

/* ── Status badge ─────────────────────────────────────────────── */
.al-badge {
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 0.02em;
    padding: 0.35em 0.75em;
    border-radius: 4px;
    min-width: 74px;
    display: inline-block;
    text-align: center;
    vertical-align: middle;
}

/* ── Row actions ──────────────────────────────────────────────── */
.al-actions .btn {
    padding: 0.25rem 0.55rem;
    border-color: #e4e7eb;
    color: #6b7280;
    font-weight: 400;
    line-height: 1.35;
}
.al-actions .btn:hover {
    transform: translateY(-1px);
}
.al-actions .btn-outline-secondary {
    color: #4b5563;
    border-color: #d7dce3;
}
.al-actions .btn-outline-secondary:hover {
    color: #fff;
    background-color: #4b5563;
    border-color: #4b5563;
}
.al-actions .btn-outline-primary {
    color: #0d6efd;
    border-color: #b6d0ff;
}
.al-actions .btn-outline-primary:hover {
    color: #fff;
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.al-actions .btn-outline-info {
    color: #17a2b8;
    border-color: #a5dce6;
}
.al-actions .btn-outline-info:hover {
    color: #fff;
    background-color: #17a2b8;
    border-color: #17a2b8;
}

/* ── Empty state ──────────────────────────────────────────────── */
.al-empty {
    padding: 2.5rem 1rem;
    color: #9aa3af;
}

/* ── Footer band ──────────────────────────────────────────────── */
.al-table tfoot th {
    background: #f8fafc;
    color: #6b7280;
    font-size: 14px;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    white-space: nowrap;
    padding: 10px;
    border-top: 1px solid #e4e7eb;
    border-bottom: 0;
    border-color: #e4e7eb;
    text-align: left;
    vertical-align: middle;
}
.al-table tfoot th.text-center {
    text-align: center;
}

/* ══════════════════════════════════════════════════════════════
   DETAILS MODAL
   ══════════════════════════════════════════════════════════════ */
.al-details .modal-content {
    border: 0;
    border-radius: 8px;
    overflow: hidden;
}
.al-details .modal-header {
    align-items: center;
    padding: 0.75rem 1rem;
    background: #1f2937;
    border-bottom: 0;
    color: #fff;
}
.al-modal__ident {
    min-width: 0;
    margin-right: 0.75rem;
}
.al-details .modal-title {
    font-size: 14px;
    font-weight: 400;
    color: #fff;
    word-break: break-word;
}
.al-modal__sub {
    color: #9ca3af;
    font-size: 14px;
}
.al-details .modal-header .al-badge {
    min-width: 0;
    margin-right: 0.5rem;
}
.al-details .modal-header .close {
    color: #fff;
    text-shadow: none;
    opacity: 0.7;
    margin-left: auto;
}
.al-details .modal-header .close:hover {
    opacity: 1;
}
.al-details .modal-body {
    padding: 0.9rem 1.15rem;
    background: #fff;
    font-size: 14px;
}
.al-details .modal-footer {
    padding: 0.6rem 1rem;
    background: #f8fafc;
    border-top: 1px solid #eef0f3;
}

.al-section {
    display: flex;
    align-items: center;
    margin: 1rem 0 0.55rem;
    padding: 0 0 0.35rem;
    border-bottom: 2px solid #eef0f3;
    font-size: 14px;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #374151;
}
.al-details .modal-body .al-section:first-child {
    margin-top: 0;
}
.al-section i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    margin-right: 8px;
    border-radius: 5px;
    background: #eef6ff;
    color: #0d6efd;
    font-size: 14px;
}

.al-details .al-kv {
    border-color: #eef0f3;
    margin-bottom: 0;
}
.al-details .al-kv td {
    padding: 0.4rem 0.55rem;
    border-color: #f1f3f5;
    font-size: 14px;
    vertical-align: top;
    text-align: left;
}
.al-details .al-kv td:first-child {
    color: #6b7280;
    white-space: nowrap;
    width: 45%;
}
.al-details .al-kv td:last-child {
    color: #111827;
    font-weight: 400;
    text-align: right;
    word-break: break-word;
}
.al-details .modal-footer .btn {
    font-weight: 400;
}
.al-modal__meta {
    font-size: 14px;
    font-weight: 400;
    color: #9aa3af;
}

/* ── Pagination ───────────────────────────────────────────────── */
.al-page .pagination button {
    padding: 10px;
}
</style>

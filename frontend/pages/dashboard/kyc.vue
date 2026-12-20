<template>
    <div class="dashboard show kyc-page">
        <title>KYC Verification</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="kv-head">
                    <span class="kv-head__glow kv-head__glow--a"></span>
                    <span class="kv-head__glow kv-head__glow--b"></span>

                    <div class="kv-head__text">
                        <p class="kv-eyebrow">Account</p>
                        <h1 class="kv-title">Identity Verification</h1>
                        <p class="kv-sub">Verify your identity to unlock all features of your account.
                        </p>
                    </div>

                    <div class="kv-chip">
                        <span class="kv-chip__dot" :class="'kv-chip__dot--' + statusTone"></span>
                        <span class="kv-chip__text">{{ loading ? 'Loading...' : statusLabel }}</span>
                    </div>
                </header>

                <!-- Verification status -->
                <section class="kv-status" :class="'kv-status--' + statusTone" v-if="!loading">
                    <span class="kv-status__ico">
                        <svg v-if="statusTone === 'approved'" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3.2 19 6v6c0 4.2-3 7.5-7 9-4-1.5-7-4.8-7-9V6l7-2.8Z"
                                stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            <path d="m8.8 12 2.2 2.2 4.2-4.4" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg v-else-if="statusTone === 'review'" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                            <path d="M12 7.6V12l3 1.8" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg v-else viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="4.5" y="10.5" width="15" height="10" rx="2.6" stroke="currentColor"
                                stroke-width="1.8" />
                            <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                    <div class="kv-status__body">
                        <h4>{{ statusTitle }}</h4>
                        <p>{{ statusText }}</p>
                    </div>
                </section>

                <!-- Loading -->
                <div class="kv-loading" v-if="loading">
                    <span class="kv-spin kv-spin--lg"></span>
                    <p>Loading verification status...</p>
                </div>

                <template v-else>
                    <!-- What we need -->
                    <section class="kv-tips">
                        <div class="kv-tip kv-tip--gold">
                            <span class="kv-tip__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3.5" y="5.5" width="17" height="13" rx="2.6"
                                        stroke="currentColor" stroke-width="1.8" />
                                    <path d="M7 10h4M7 13.5h6" stroke="currentColor" stroke-width="1.6"
                                        stroke-linecap="round" />
                                </svg>
                            </span>
                            <div>
                                <h5>Valid Documents</h5>
                                <p>Upload a clear photo of your government-issued ID. Make sure all corners and text are visible.</p>
                            </div>
                        </div>

                        <div class="kv-tip kv-tip--blue">
                            <span class="kv-tip__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3.6 19.5 7v6c0 4.3-3.1 7.7-7.5 9.2C7.6 20.7 4.5 17.3 4.5 13V7L12 3.6Z"
                                        stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <h5>Your Privacy</h5>
                                <p>Your documents are encrypted and used only for identity verification.</p>
                            </div>
                        </div>

                        <div class="kv-tip kv-tip--violet">
                            <span class="kv-tip__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M12 7.6V12l3 1.8" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <h5>Fast Review</h5>
                                <p>Most submissions are reviewed within 24 hours.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Document cards -->
                    <div class="kv-grid">
                        <article class="kv-card" :class="'kv-card--' + doc.tone" v-for="doc in docTypes"
                            :key="doc.key">
                            <header class="kv-card__head">
                                <span class="kv-card__ico">
                                    <svg v-if="doc.key === 'cnic'" viewBox="0 0 24 24" fill="none"
                                        aria-hidden="true">
                                        <rect x="3.5" y="5.5" width="17" height="13" rx="2.6"
                                            stroke="currentColor" stroke-width="1.8" />
                                        <circle cx="9" cy="11" r="2" stroke="currentColor" stroke-width="1.6" />
                                        <path d="M6.2 15.4c.7-1.2 1.7-1.8 2.8-1.8s2.1.6 2.8 1.8" stroke="currentColor"
                                            stroke-width="1.6" stroke-linecap="round" />
                                        <path d="M14.5 10h4M14.5 13.4h4" stroke="currentColor" stroke-width="1.6"
                                            stroke-linecap="round" />
                                    </svg>
                                    <svg v-else-if="doc.key === 'passport'" viewBox="0 0 24 24" fill="none"
                                        aria-hidden="true">
                                        <rect x="5" y="3.5" width="14" height="17" rx="2.6"
                                            stroke="currentColor" stroke-width="1.8" />
                                        <circle cx="12" cy="10" r="2.6" stroke="currentColor" stroke-width="1.6" />
                                        <path d="M8.6 16.4c.9-1.6 2-2.4 3.4-2.4s2.5.8 3.4 2.4" stroke="currentColor"
                                            stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                    <svg v-else viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M6.4 14.2 8 10.1a2.4 2.4 0 0 1 2.3-1.6h3.4a2.4 2.4 0 0 1 2.3 1.6l1.6 4.1"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                        <rect x="3.6" y="14.2" width="16.8" height="4.6" rx="1.8"
                                            stroke="currentColor" stroke-width="1.8" />
                                        <circle cx="7.6" cy="18.8" r="1.1" fill="currentColor" />
                                        <circle cx="16.4" cy="18.8" r="1.1" fill="currentColor" />
                                    </svg>
                                </span>
                                <div class="kv-card__id">
                                    <h4 class="kv-card__title">{{ doc.title }}</h4>
                                    <p class="kv-card__note">{{ doc.note }}</p>
                                </div>
                                <span class="kv-card__badge"
                                    :class="hasDocs(doc) ? 'kv-card__badge--on' : 'kv-card__badge--off'">
                                    {{ hasDocs(doc) ? 'Submitted' : 'Required' }}
                                </span>
                            </header>

                            <div class="kv-fields">
                                <div class="kv-field" v-for="f in doc.fileFields" :key="doc.key + '-' + f.name">
                                    <div class="kv-field__top">
                                        <span class="kv-field__label">{{ f.label }}</span>
                                        <button v-if="previews[doc.key][f.name]" type="button" class="kv-remove"
                                            @click="removeFile(doc.key, f.name)">Remove</button>
                                    </div>

                                    <label class="kv-drop"
                                        :class="{ 'kv-drop--filled': !!previews[doc.key][f.name], 'kv-drop--error': !!fieldErrors[doc.key][f.name] }"
                                        @dragover.prevent @dragleave.prevent
                                        @drop.prevent="onDrop(doc.key, f, $event)">
                                        <input type="file" hidden :accept="acceptTypes"
                                            @change="onPick(doc.key, f, $event)" />

                                        <img v-if="previews[doc.key][f.name]" :src="previews[doc.key][f.name]"
                                            class="kv-drop__img" :alt="f.label" />

                                        <template v-else>
                                            <span class="kv-drop__ico">
                                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <path d="M12 16V5.6M12 5.6 8.4 9.2M12 5.6l3.6 3.6"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M4.6 15.4v2.1A2.5 2.5 0 0 0 7.1 20h9.8a2.5 2.5 0 0 0 2.5-2.5v-2.1"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" />
                                                </svg>
                                            </span>
                                            <span class="kv-drop__title">Click to upload or drag and drop</span>
                                            <span class="kv-drop__hint">JPG, PNG or GIF, max 5 MB</span>
                                        </template>
                                    </label>

                                    <span class="kv-field__error" v-if="fieldErrors[doc.key][f.name]">{{
                                        fieldErrors[doc.key][f.name] }}</span>
                                </div>
                            </div>

                            <p class="kv-card__error" v-if="cardErrors[doc.key]">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M12 8v4.6" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" />
                                    <circle cx="12" cy="16" r="1" fill="currentColor" />
                                </svg>
                                {{ cardErrors[doc.key] }}
                            </p>

                            <div class="kv-card__foot">
                                <span class="kv-card__hint">
                                    <template v-if="submitting[doc.key]">Uploading files...</template>
                                    <template v-else>{{ `${readyCount(doc)} of ${doc.fileFields.length} files ready` }}</template>
                                </span>

                                <button type="button" class="kv-save" :class="'kv-save--' + doc.tone"
                                    :disabled="submitting[doc.key] || !isReady(doc)" @click="submitDoc(doc)">
                                    <span class="kv-spin" v-if="submitting[doc.key]"></span>
                                    <svg v-else viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 13.5 9.5 18 19 7.5" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    {{ submitting[doc.key] ? 'Uploading...' : 'Submit Documents' }}
                                </button>
                            </div>
                        </article>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import axios from "axios";
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import swal from "sweetalert2";

definePageMeta({
    middleware: "is-logged-out",
});

// ---------------------------------------------------------------------------
// Configuration — field names mirror the Laravel endpoints exactly
// (UserController::insertKycCnic / insertKycPassport / insertKycDriving).
// ---------------------------------------------------------------------------
const MAX_SIZE = 5 * 1024 * 1024;
const acceptTypes = "image/jpeg,image/png,image/gif,image/webp,image/svg+xml";


const docTypes = [
    {
        key: "cnic",
        tone: "blue",
        title: "CNIC",
        note: "Upload the front and back of your CNIC.",
        endpoint: "/user/insertKycCnic",
        optionField: "selectedOptionCnic",
        optionValue: "CNIC",
        fileFields: [
            { name: "frontFile", label: "Front Side" },
            { name: "backFile", label: "Back Side" },
        ],
    },
    {
        key: "passport",
        tone: "violet",
        title: "Passport",
        note: "Upload the photo page of your passport.",
        endpoint: "/user/insertKycPassport",
        optionField: "selectedOptionPassport",
        optionValue: "Passport",
        fileFields: [{ name: "passportFile", label: "Photo Page" }],
    },
    {
        key: "driving",
        tone: "mint",
        title: "Driving License",
        note: "Upload the front and back of your driving license.",
        endpoint: "/user/insertKycDriving",
        optionField: "selectedOptionDriving",
        optionValue: "Driving License",
        fileFields: [
            { name: "frontFile", label: "Front Side" },
            { name: "backFile", label: "Back Side" },
        ],
    },
];

// ---------------------------------------------------------------------------
// State
// ---------------------------------------------------------------------------
const loading = ref(true);
const submitting = reactive({});
const cardErrors = reactive({});
const fieldErrors = reactive({});
const files = reactive({});
const previews = reactive({});

docTypes.forEach((doc) => {
    files[doc.key] = {};
    previews[doc.key] = {};
    fieldErrors[doc.key] = {};
    submitting[doc.key] = false;
    cardErrors[doc.key] = "";
    doc.fileFields.forEach((f) => {
        files[doc.key][f.name] = null;
        previews[doc.key][f.name] = "";
        fieldErrors[doc.key][f.name] = "";
    });
});

const status = ref({
    submitted: false,
    status: 0,
    status_label: "Not submitted",
    documents: {},
});

const statusTone = computed(() => {
    if (Number(status.value.status) === 1) return "approved";
    return status.value.submitted ? "review" : "pending";
});

// Localised view of the (server-provided) status label.
const statusLabel = computed(() => {
    const labels = {
        Approved: 'Approved',
        "In review": 'In review',
        "Not submitted": 'Not submitted',
    };
    const raw = status.value.status_label;
    return labels[raw] || raw;
});

const statusTitle = computed(() => ({
    approved: 'Your identity is verified',
    review: 'Your documents are under review',
    pending: 'Verification not submitted',
}[statusTone.value]));

const statusText = computed(() => ({
    approved: 'Your KYC verification is complete. You can now use all features of the platform.',
    review: 'We are reviewing your documents. This usually takes less than 24 hours.',
    pending: 'Please submit a valid identity document to get verified.',
}[statusTone.value]));

// ---------------------------------------------------------------------------
// Status
// ---------------------------------------------------------------------------
const legacyDocuments = (row) => ({
    cnic: {
        ...(row.cnicFrontFile ? { front: row.cnicFrontFile } : {}),
        ...(row.cnicBackFile ? { back: row.cnicBackFile } : {}),
    },
    passport: row.passportFile ? { file: row.passportFile } : {},
    driving: {
        ...(row.drivingFrontFile ? { front: row.drivingFrontFile } : {}),
        ...(row.drivingBackFile ? { back: row.drivingBackFile } : {}),
    },
});

const fetchStatus = async () => {
    try {
        const response = await axios.get("/user/checkycData");
        const data = (response && response.data) || {};

        if (typeof data.submitted === "undefined") {
            // Older payload: the raw kyc row, or null when nothing was sent.
            const row = data && data.id ? data : null;
            status.value = row
                ? {
                      submitted: true,
                      status: Number(row.status || 0),
                      status_label: Number(row.status) === 1 ? "Approved" : "In review",
                      documents: legacyDocuments(row),
                  }
                : { submitted: false, status: 0, status_label: "Not submitted", documents: {} };
            return;
        }

        status.value = {
            submitted: !!data.submitted,
            status: Number(data.status || 0),
            status_label: data.status_label || (data.submitted ? "In review" : "Not submitted"),
            documents: data.documents || {},
        };
    } catch (error) {
        console.error("Error fetching KYC status:", error);
        status.value = { submitted: false, status: 0, status_label: "Not submitted", documents: {} };
    } finally {
        loading.value = false;
    }
};

// ---------------------------------------------------------------------------
// File handling
// ---------------------------------------------------------------------------
const firstMessage = (value) => (Array.isArray(value) ? value[0] : String(value));

const assignFile = (docKey, field, file) => {
    fieldErrors[docKey][field.name] = "";
    cardErrors[docKey] = "";

    if (!file) return;

    if (acceptTypes.split(",").indexOf(file.type) === -1) {
        fieldErrors[docKey][field.name] = 'Unsupported file type.';
        return;
    }
    if (file.size > MAX_SIZE) {
        fieldErrors[docKey][field.name] = 'File is too large. Maximum size is 5 MB.';
        return;
    }

    files[docKey][field.name] = file;

    const reader = new FileReader();
    reader.onload = (e) => {
        previews[docKey][field.name] = e.target.result;
    };
    reader.readAsDataURL(file);
};

const onPick = (docKey, field, event) => {
    const file = event.target.files && event.target.files[0];
    assignFile(docKey, field, file);
    event.target.value = "";
};

const onDrop = (docKey, field, event) => {
    const dataTransfer = event.dataTransfer;
    const file = dataTransfer && dataTransfer.files && dataTransfer.files[0];
    assignFile(docKey, field, file);
};

const removeFile = (docKey, fieldName) => {
    files[docKey][fieldName] = null;
    previews[docKey][fieldName] = "";
    fieldErrors[docKey][fieldName] = "";
};

const readyCount = (doc) => doc.fileFields.filter((f) => files[doc.key][f.name]).length;
const isReady = (doc) => readyCount(doc) === doc.fileFields.length;
const hasDocs = (doc) => {
    const docs = (status.value.documents && status.value.documents[doc.key]) || {};
    return Object.keys(docs).length > 0;
};

// ---------------------------------------------------------------------------
// Upload
// ---------------------------------------------------------------------------
const toast = (icon, title) => {
    const Toast = swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (t) => {
            if (typeof swal.stopTimer === "function") t.onmouseenter = swal.stopTimer;
            if (typeof swal.resumeTimer === "function") t.onmouseleave = swal.resumeTimer;
        },
    });
    Toast.fire({ icon, title });
};

const submitDoc = async (doc) => {
    if (submitting[doc.key]) return;

    const missing = doc.fileFields.filter((f) => !files[doc.key][f.name]);
    if (missing.length) {
        cardErrors[doc.key] = `Please upload: ${missing.map((f) => f.label.toLowerCase()).join(" and ")}`;
        return;
    }

    submitting[doc.key] = true;
    cardErrors[doc.key] = "";
    doc.fileFields.forEach((f) => {
        fieldErrors[doc.key][f.name] = "";
    });

    const formData = new FormData();
    formData.append(doc.optionField, doc.optionValue);
    doc.fileFields.forEach((f) => formData.append(f.name, files[doc.key][f.name]));

    try {
        await axios.post(doc.endpoint, formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });

        doc.fileFields.forEach((f) => removeFile(doc.key, f.name));
        toast("success", 'Documents submitted successfully.');
        await fetchStatus();
    } catch (error) {
        const body = (error && error.response && error.response.data) || {};
        const isValidation = error && error.response && error.response.status === 422 && body.errors;

        if (isValidation) {
            Object.keys(body.errors).forEach((key) => {
                const message = firstMessage(body.errors[key]);
                const field = doc.fileFields.find((f) => f.name === key);
                if (field) fieldErrors[doc.key][field.name] = message;
                else cardErrors[doc.key] = message;
            });
            if (!cardErrors[doc.key]) {
                cardErrors[doc.key] = 'Please check the fields and try again.';
            }
        } else {
            cardErrors[doc.key] =
                body.message || 'Upload failed. Please try again.';
        }
        console.error("KYC upload error:", error);
    } finally {
        submitting[doc.key] = false;
    }
};

onMounted(() => {
    fetchStatus();
});
</script>

<style scoped>
/* ============================================================================
   KYC — colorful redesign that matches Profile, Security and Reward.
   Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .kyc-page so other pages do not change.
   ========================================================================== */
.kyc-page {
    --k-navy: #0b1a33;
    --k-navy-2: #16386f;
    --k-gold: #e0aa48;
    --k-gold-2: #ffdc92;
    --k-blue: #4f9dff;
    --k-mint: #3ee0b0;
    --k-violet: #8b6bff;
    --k-line: #e6eaf2;
    --k-ink: #101a2b;
    --k-muted: #67738a;
    --k-surface: #ffffff;
    --k-danger: #e0344f;
    --k-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(79, 157, 255, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(139, 107, 255, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--k-ink);
}

/* ---------- Full width / full height layout ---------- */
.kyc-page > .dashboard_main_content {
    min-width: 0;
}

.kyc-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.kyc-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

/* ---------- Page head ---------- */
.kyc-page .kv-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 18px;
    padding: 22px 24px;
    border-radius: 22px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(224, 170, 72, 0.34), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(79, 157, 255, 0.4), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #2b1f63 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.kyc-page .kv-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.kyc-page .kv-head__glow--a {
    top: -60px;
    right: 8%;
    width: 190px;
    height: 190px;
    background: rgba(79, 157, 255, 0.5);
}

.kyc-page .kv-head__glow--b {
    bottom: -80px;
    left: 26%;
    width: 210px;
    height: 210px;
    background: rgba(224, 170, 72, 0.34);
}

.kyc-page .kv-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.kyc-page .kv-eyebrow {
    margin: 0 0 6px;
    color: var(--k-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.kyc-page .kv-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.kyc-page .kv-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

.kyc-page .kv-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    box-shadow: 0 12px 26px -20px rgba(0, 0, 0, 0.9);
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
}

.kyc-page .kv-chip__dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #93a4c0;
    box-shadow: 0 0 0 4px rgba(147, 164, 192, 0.25);
}

.kyc-page .kv-chip__dot--approved {
    background: #4ade80;
    box-shadow: 0 0 0 4px rgba(74, 222, 128, 0.25);
}

.kyc-page .kv-chip__dot--review {
    background: #ffcc66;
    box-shadow: 0 0 0 4px rgba(255, 204, 102, 0.25);
}

.kyc-page .kv-chip__dot--pending {
    background: #7dd3fc;
    box-shadow: 0 0 0 4px rgba(125, 211, 252, 0.25);
}

/* ---------- Status banner ---------- */
.kyc-page .kv-status {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 18px;
    padding: 18px 20px;
    border: 1px solid var(--k-line);
    border-radius: 16px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%);
    box-shadow: 0 20px 44px -36px rgba(11, 26, 51, 0.7);
}

.kyc-page .kv-status--review {
    border-color: #f3ddb0;
    background: linear-gradient(180deg, #fffaf0 0%, #fdf5e6 100%);
}

.kyc-page .kv-status--approved {
    border-color: #cdeeda;
    background: linear-gradient(180deg, #f4fdf8 0%, #ecfaf2 100%);
}

.kyc-page .kv-status__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: linear-gradient(140deg, #cfe6ff, var(--k-blue));
    box-shadow: 0 12px 24px -14px var(--k-blue);
    color: #062044;
}

.kyc-page .kv-status--review .kv-status__ico {
    background: linear-gradient(140deg, #ffe6b0, var(--k-gold));
    box-shadow: 0 12px 24px -14px var(--k-gold);
    color: #4a2f05;
}

.kyc-page .kv-status--approved .kv-status__ico {
    background: linear-gradient(140deg, #9bf3d8, var(--k-mint));
    box-shadow: 0 12px 24px -14px var(--k-mint);
    color: #04382a;
}

.kyc-page .kv-status__ico svg {
    width: 22px;
    height: 22px;
}

.kyc-page .kv-status__body h4 {
    margin: 0;
    color: var(--k-navy);
    font-size: 16px;
    font-weight: 700;
}

.kyc-page .kv-status__body p {
    margin: 4px 0 0;
    color: var(--k-muted);
    font-size: 13px;
    line-height: 1.55;
}

/* ---------- Loading ---------- */
.kyc-page .kv-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 48px 16px;
    border: 1px dashed var(--k-line);
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.7);
}

.kyc-page .kv-loading p {
    margin: 0;
    color: var(--k-muted);
    font-size: 13px;
}

/* ---------- Tips ---------- */
.kyc-page .kv-tips {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}

.kyc-page .kv-tip {
    --tone: #e0aa48;
    --tone-2: #ffdc92;
    --tone-soft: rgba(224, 170, 72, 0.2);

    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    border: 1px solid var(--k-line);
    border-radius: 16px;
    background:
        radial-gradient(120% 90% at 100% 0%, var(--tone-soft), transparent 65%),
        linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%);
    box-shadow: 0 18px 40px -34px rgba(11, 26, 51, 0.6);
}

.kyc-page .kv-tip--blue {
    --tone: #4f9dff;
    --tone-2: #a8d0ff;
    --tone-soft: rgba(79, 157, 255, 0.2);
}

.kyc-page .kv-tip--violet {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.2);
}

.kyc-page .kv-tip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 36px;
    height: 36px;
    border-radius: 11px;
    background: linear-gradient(140deg, var(--tone), var(--tone-2));
    box-shadow: 0 10px 20px -14px var(--tone);
    color: #10233f;
}

.kyc-page .kv-tip__ico svg {
    width: 18px;
    height: 18px;
}

.kyc-page .kv-tip h5 {
    margin: 0;
    color: var(--k-navy);
    font-size: 13.5px;
    font-weight: 700;
}

.kyc-page .kv-tip p {
    margin: 3px 0 0;
    color: var(--k-muted);
    font-size: 12.5px;
    line-height: 1.55;
}

/* ---------- Cards ---------- */
.kyc-page .kv-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
    gap: 18px;
    width: 100%;
}

.kyc-page .kv-card {
    --tone: #4f9dff;
    --tone-2: #a8d0ff;
    --tone-soft: rgba(79, 157, 255, 0.22);
    --tint: #f2f7ff;

    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 20px;
    border: 1px solid var(--k-line);
    border-radius: var(--k-radius);
    background:
        radial-gradient(120% 90% at 100% 0%, var(--tone-soft), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, var(--tint) 100%);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
}

.kyc-page .kv-card--violet {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.22);
    --tint: #f4f1ff;
}

.kyc-page .kv-card--mint {
    --tone: #3ee0b0;
    --tone-2: #9bf3d8;
    --tone-soft: rgba(62, 224, 176, 0.24);
    --tint: #f0fdf9;
}

.kyc-page .kv-card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--tone), var(--tone-2));
}

.kyc-page .kv-card__head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.kyc-page .kv-card__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: linear-gradient(140deg, var(--tone), var(--tone-2));
    box-shadow: 0 12px 24px -14px var(--tone);
    color: #0b1a33;
}

.kyc-page .kv-card__ico svg {
    width: 21px;
    height: 21px;
}

.kyc-page .kv-card__id {
    min-width: 0;
}

.kyc-page .kv-card__title {
    margin: 0;
    color: var(--k-navy);
    font-size: 17px;
    font-weight: 700;
}

.kyc-page .kv-card__note {
    margin: 3px 0 0;
    color: var(--k-muted);
    font-size: 12.5px;
}

.kyc-page .kv-card__badge {
    margin-left: auto;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
    white-space: nowrap;
}

.kyc-page .kv-card__badge--on {
    background: #e8f7ef;
    border: 1px solid #cdeeda;
    color: #15803d;
}

.kyc-page .kv-card__badge--off {
    background: #f1f4f9;
    border: 1px solid var(--k-line);
    color: var(--k-muted);
}

/* ---------- Fields / dropzones ---------- */
.kyc-page .kv-fields {
    display: grid;
    gap: 14px;
}

.kyc-page .kv-field__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 6px;
}

.kyc-page .kv-field__label {
    color: #46536b;
    font-size: 12.5px;
    font-weight: 600;
}

.kyc-page .kv-remove {
    padding: 0;
    border: 0;
    background: transparent;
    color: var(--k-danger);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.kyc-page .kv-remove:hover {
    text-decoration: underline;
}

.kyc-page .kv-drop {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 132px;
    padding: 14px;
    border: 1.5px dashed #cdd6e5;
    border-radius: 14px;
    background: #ffffff;
    cursor: pointer;
    text-align: center;
    transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
}

.kyc-page .kv-drop:hover {
    border-color: var(--tone);
    background: #fbfdff;
}

.kyc-page .kv-drop:focus-within {
    border-color: var(--tone);
    box-shadow: 0 0 0 4px var(--tone-soft);
}

.kyc-page .kv-drop--filled {
    min-height: 150px;
    padding: 8px;
    border-style: solid;
    border-color: var(--tone);
    background: #ffffff;
}

.kyc-page .kv-drop--error {
    border-color: var(--k-danger);
    box-shadow: 0 0 0 4px rgba(224, 52, 79, 0.12);
}

.kyc-page .kv-drop__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: linear-gradient(140deg, var(--tone-2), var(--tone-soft));
    color: var(--k-navy);
}

.kyc-page .kv-drop__ico svg {
    width: 20px;
    height: 20px;
}

.kyc-page .kv-drop__title {
    color: var(--k-navy);
    font-size: 13px;
    font-weight: 600;
}

.kyc-page .kv-drop__hint {
    color: var(--k-muted);
    font-size: 11.5px;
}

.kyc-page .kv-drop__img {
    width: 100%;
    max-height: 190px;
    object-fit: contain;
    border-radius: 10px;
    border: 1px solid var(--k-line);
    background: #ffffff;
}

.kyc-page .kv-field__error {
    display: block;
    margin-top: 5px;
    color: var(--k-danger);
    font-size: 12px;
}

.kyc-page .kv-card__error {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    margin: 14px 0 0;
    padding: 10px 12px;
    border: 1px solid #f6cccc;
    border-radius: 11px;
    background: #fdecec;
    color: var(--k-danger);
    font-size: 12.5px;
    line-height: 1.5;
}

.kyc-page .kv-card__error svg {
    flex: 0 0 auto;
    width: 16px;
    height: 16px;
    margin-top: 1px;
}

/* ---------- Card footer / submit ---------- */
.kyc-page .kv-card__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid var(--k-line);
}

.kyc-page .kv-card__hint {
    color: var(--k-muted);
    font-size: 12px;
    font-weight: 500;
}

.kyc-page .kv-save {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 42px;
    padding: 12px 22px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, #9cc9ff 0%, var(--k-blue) 45%, #2f6fd0 100%);
    box-shadow: 0 18px 34px -18px rgba(79, 157, 255, 0.95);
    color: #062044;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
}

.kyc-page .kv-save--violet {
    background: linear-gradient(135deg, #cfc4ff 0%, var(--k-violet) 45%, #5b45cc 100%);
    box-shadow: 0 18px 34px -18px rgba(139, 107, 255, 0.95);
    color: #170f3d;
}

.kyc-page .kv-save--mint {
    background: linear-gradient(135deg, #9bf3d8 0%, var(--k-mint) 45%, #1fb98c 100%);
    box-shadow: 0 18px 34px -18px rgba(62, 224, 176, 0.95);
    color: #04382a;
}

.kyc-page .kv-save svg {
    width: 17px;
    height: 17px;
}

.kyc-page .kv-save:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    box-shadow: none;
}

.kyc-page .kv-save:not(:disabled):hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
}

.kyc-page .kv-save:not(:disabled):active {
    transform: translateY(0) scale(0.99);
}

.kyc-page .kv-save:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px var(--tone-soft, rgba(79, 157, 255, 0.35));
}

/* ---------- Spinner ---------- */
.kyc-page .kv-spin {
    width: 15px;
    height: 15px;
    border: 2px solid rgba(255, 255, 255, 0.45);
    border-top-color: currentColor;
    border-radius: 50%;
    animation: kv-rotate 0.7s linear infinite;
}

.kyc-page .kv-spin--lg {
    width: 26px;
    height: 26px;
    border-width: 3px;
    border-color: rgba(79, 157, 255, 0.25);
    border-top-color: var(--k-blue);
}

.kyc-page .kv-save .kv-spin {
    border-color: rgba(0, 0, 0, 0.2);
    border-top-color: currentColor;
}

@keyframes kv-rotate {
    to {
        transform: rotate(360deg);
    }
}

/* ---------- Responsive ---------- */
@media (max-width: 1199.98px) {
    .kyc-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991px) {
    .kyc-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .kyc-page .kv-title {
        font-size: 22px;
    }
}

@media (max-width: 767px) {
    .kyc-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .kyc-page .kv-head {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 14px;
        padding: 18px 18px 20px;
        border-radius: 18px;
    }

    .kyc-page .kv-chip {
        width: 100%;
        justify-content: center;
    }

    .kyc-page .kv-tips,
    .kyc-page .kv-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .kyc-page .kv-card {
        padding: 16px;
    }

    .kyc-page .kv-card__foot {
        flex-direction: column;
        align-items: stretch;
    }

    .kyc-page .kv-save {
        width: 100%;
    }

    .kyc-page .kv-status {
        padding: 16px;
    }
}

@media (max-width: 575px) {
    .kyc-page .kv-title {
        font-size: 20px;
    }

    .kyc-page .kv-card__head {
        flex-wrap: wrap;
    }

    .kyc-page .kv-card__badge {
        margin-left: 0;
    }
}
</style>

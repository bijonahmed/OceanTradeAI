<template>
    <div class="dashboard show profile-page">
        <title>Profile</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="pf-head">
                    <span class="pf-head__glow pf-head__glow--a"></span>
                    <span class="pf-head__glow pf-head__glow--b"></span>

                    <div class="pf-head__text">
                        <p class="pf-eyebrow">Account</p>
                        <h1 class="pf-title">My Profile</h1>
                        <p class="pf-sub">Manage your personal information and social links.</p>
                    </div>

                    <div class="pf-chip">
                        <span class="pf-chip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.6" stroke="currentColor" stroke-width="1.8" />
                                <path d="M4.5 20c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="pf-chip__text">{{ name || 'Member' }}</span>
                    </div>
                </header>

                <form @submit.prevent="update()" id="formrest">
                    <div class="pf-grid">

                        <!-- Personal details -->
                        <section class="pf-card pf-card--gold">
                            <header class="pf-card__head">
                                <span class="pf-card__ico">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle cx="12" cy="8" r="3.6" stroke="currentColor" stroke-width="1.8" />
                                        <path d="M4.5 20c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <div>
                                    <h4 class="pf-card__title">Personal Details</h4>
                                    <p class="pf-card__note">Update your personal information.</p>
                                </div>
                            </header>

                            <div class="pf-fields">
                                <div class="pf-field">
                                    <label for="pf-name">Username</label>
                                    <input id="pf-name" type="text" placeholder="user123" disabled class="form-control"
                                        v-model="name">
                                    <span class="text-danger" v-if="errors.name">{{ errors.name[0]}}</span>
                                </div>

                                <div class="pf-field">
                                    <label for="pf-realname">Real Name</label>
                                    <input id="pf-realname" type="text" :placeholder="'Real Name'" class="form-control"
                                        v-model="real_name">
                                    <span class="text-danger" v-if="errors.real_name">{{ errors.real_name[0]}}</span>
                                </div>

                                <div class="pf-field">
                                    <label for="pf-email">Email</label>
                                    <input id="pf-email" type="email" placeholder="abc@mail.com" disabled
                                        class="form-control" v-model="email">
                                    <span class="text-danger" v-if="errors.email">{{ errors.email[0]}}</span>
                                </div>

                                <div class="pf-field">
                                    <label for="pf-phone">Phone</label>
                                    <input id="pf-phone" type="tel" :placeholder="'Enter phone number'" class="form-control"
                                        v-model="phone_number">
                                    <span class="text-danger" v-if="errors.phone_number">{{ errors.phone_number[0]}}</span>
                                </div>
                            </div>
                        </section>

                        <!-- Social links -->
                        <section class="pf-card pf-card--violet">
                            <header class="pf-card__head">
                                <span class="pf-card__ico">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle cx="6" cy="12" r="2.6" stroke="currentColor" stroke-width="1.8" />
                                        <circle cx="18" cy="6" r="2.6" stroke="currentColor" stroke-width="1.8" />
                                        <circle cx="18" cy="18" r="2.6" stroke="currentColor" stroke-width="1.8" />
                                        <path d="m8.3 10.8 7.4-3.5M8.3 13.2l7.4 3.5" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <div>
                                    <h4 class="pf-card__title">Social Links</h4>
                                    <p class="pf-card__note">Add your social media profiles.</p>
                                </div>
                            </header>

                            <div class="pf-fields">
                                <div class="pf-field">
                                    <label for="pf-facebook">Facebook</label>
                                    <input id="pf-facebook" type="text" placeholder="Facebook" class="form-control"
                                        v-model="facebook">
                                </div>

                                <div class="pf-field">
                                    <label for="pf-twitter">Twitter</label>
                                    <input id="pf-twitter" type="text" placeholder="Twitter" class="form-control"
                                        v-model="twitter">
                                </div>

                                <div class="pf-field">
                                    <label for="pf-whatsapp">WhatsApp</label>
                                    <input id="pf-whatsapp" type="text" placeholder="WhatsApp" class="form-control"
                                        v-model="whtsapp">
                                </div>

                                <div class="pf-field">
                                    <label for="pf-telegram">Telegram</label>
                                    <input id="pf-telegram" type="text" placeholder="Telegram" class="form-control"
                                        v-model="telegram">
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="pf-actions">
                        <button type="submit" class="pf-save">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 13.5 9.5 18 19 7.5" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</template>

<script setup>
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import { useRouter } from "vue-router";
const router = useRouter();
import axios from "axios";
import swal from "sweetalert2";

import { useUserStore } from "~~/stores/user";
const userStore = useUserStore();
const isLoggedIn = computed(() => userStore.isLoggedIn);
definePageMeta({
  middleware: "is-logged-out",
});


const name = ref("");
const real_name = ref("");
const email = ref("");
const phone_number = ref("");
const whtsapp = ref("");
const facebook = ref("");
const twitter = ref("");
const telegram = ref("");
const errors = ref({});
const id = ref("");



const fetchData = async () => {
  try {
    const response = await axios.get("/auth/showProfileData");
    console.log("Response data:", response.data.name); // Log the response data
    name.value = response.data.name;
    real_name.value = response.data.real_name;
    email.value = response.data.email;
    phone_number.value = response.data.phone_number;
    whtsapp.value = response.data.whtsapp;
    facebook.value = response.data.facebook;
    twitter.value = response.data.twitter;
    telegram.value = response.data.telegram;
    id.value = response.data.id;
  } catch (error) {
    console.error("Error fetching data:", error);
  }
};

const update = () => {
  const formData = new FormData();
  formData.append("real_name", real_name.value);
  formData.append("phone_number", phone_number.value);
  formData.append("whtsapp", whtsapp.value);
  formData.append("facebook", facebook.value);
  formData.append("twitter", twitter.value);
  formData.append("telegram", telegram.value);
  const headers = {
    "Content-Type": "multipart/form-data",
  };
  axios.post("/auth/updateprofile", formData, { headers })
    .then((res) => {
      document.getElementById("formrest").reset();
      success_noti();
      router.push("/dashboard/mining");
    })
    .catch((error) => {
      if (error.response && error.response.status === 422) {
        errors.value = error.response.data.errors;
      } else {
        // Handle other types of errors here
        console.error("An error occurred:", error);
      }
    });
};

onMounted(async () => {
  await fetchData();
});
const success_noti = () => {
  const Toast = swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2200,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.onmouseenter = Swal.stopTimer;
      toast.onmouseleave = Swal.resumeTimer;
    },
  });
  Toast.fire({
    icon: "success",
    title: 'Profile updated successfully.',
  });
};
</script>

<style scoped>
/* ============================================================================
   Profile — colorful redesign that matches Reward, Loan and Wallet.
   Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .profile-page so other pages do not change.
   ========================================================================== */
.profile-page {
    --f-navy: #0b1a33;
    --f-navy-2: #16386f;
    --f-gold: #e0aa48;
    --f-gold-2: #ffdc92;
    --f-blue: #4f9dff;
    --f-mint: #3ee0b0;
    --f-violet: #8b6bff;
    --f-pink: #ff7bc0;
    --f-line: #e6eaf2;
    --f-ink: #101a2b;
    --f-muted: #67738a;
    --f-surface: #ffffff;
    --f-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(224, 170, 72, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(139, 107, 255, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--f-ink);
}

/* ---------- Full width / full height layout ---------- */
.profile-page > .dashboard_main_content {
    min-width: 0;
}

.profile-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.profile-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

/* ---------- Page head ---------- */
.profile-page .pf-head {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
    padding: 22px 24px;
    border-radius: 22px;
    background:
        radial-gradient(120% 160% at 100% 0%, rgba(224, 170, 72, 0.34), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(139, 107, 255, 0.4), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #2b1f63 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.profile-page .pf-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.profile-page .pf-head__glow--a {
    top: -60px;
    right: 8%;
    width: 190px;
    height: 190px;
    background: rgba(79, 157, 255, 0.5);
}

.profile-page .pf-head__glow--b {
    bottom: -80px;
    left: 26%;
    width: 210px;
    height: 210px;
    background: rgba(62, 224, 176, 0.32);
}

.profile-page .pf-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.profile-page .pf-eyebrow {
    margin: 0 0 6px;
    color: var(--f-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.profile-page .pf-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.profile-page .pf-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

.profile-page .pf-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    max-width: 100%;
    padding: 9px 16px 9px 10px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    box-shadow: 0 12px 26px -20px rgba(0, 0, 0, 0.9);
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
}

.profile-page .pf-chip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(140deg, #ffd07a, var(--f-gold));
    box-shadow: 0 8px 18px -10px rgba(224, 170, 72, 0.95);
    color: #4a2f05;
}

.profile-page .pf-chip__ico svg {
    width: 17px;
    height: 17px;
}

.profile-page .pf-chip__text {
    overflow: hidden;
    max-width: 200px;
    color: #ffffff;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ---------- Grid ---------- */
.profile-page .pf-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 18px;
    width: 100%;
}

/* ---------- Card ---------- */
.profile-page .pf-card {
    --tone: #e0aa48;
    --tone-2: #ffdc92;
    --tone-soft: rgba(224, 170, 72, 0.22);
    --tint: #fdf6e7;

    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 20px;
    border: 1px solid var(--f-line);
    border-radius: var(--f-radius);
    background:
        radial-gradient(120% 90% at 100% 0%, var(--tone-soft), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, var(--tint) 100%);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
}

.profile-page .pf-card--violet {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.2);
    --tint: #f2efff;
}

.profile-page .pf-card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--tone), var(--tone-2));
}

.profile-page .pf-card__head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.profile-page .pf-card__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: linear-gradient(140deg, var(--tone), var(--tone-2));
    box-shadow: 0 12px 24px -14px var(--tone);
    color: #201502;
}

.profile-page .pf-card--violet .pf-card__ico {
    color: #1c1040;
}

.profile-page .pf-card__ico svg {
    width: 21px;
    height: 21px;
}

.profile-page .pf-card__title {
    margin: 0;
    color: var(--f-navy);
    font-size: 17px;
    font-weight: 700;
}

.profile-page .pf-card__note {
    margin: 3px 0 0;
    color: var(--f-muted);
    font-size: 12.5px;
}

/* ---------- Fields ---------- */
.profile-page .pf-fields {
    display: grid;
    gap: 14px;
}

.profile-page .pf-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.profile-page .pf-field label {
    color: #46536b;
    font-size: 12.5px;
    font-weight: 600;
}

.profile-page .pf-field input {
    width: 100%;
    height: auto !important;
    margin: 0 !important;
    padding: 12px 15px !important;
    border: 1px solid #dde3ef !important;
    border-radius: 12px !important;
    background: #ffffff !important;
    box-shadow: inset 0 1px 2px rgba(11, 26, 51, 0.04) !important;
    color: var(--f-ink) !important;
    font-size: 14px !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.profile-page .pf-field input::placeholder {
    color: #9aa5b8 !important;
}

.profile-page .pf-field input:focus {
    outline: none !important;
    border-color: var(--tone) !important;
    box-shadow: 0 0 0 4px var(--tone-soft) !important;
}

.profile-page .pf-field input:disabled {
    border-color: #e6eaf2 !important;
    background: #f4f6fb !important;
    color: #7c879c !important;
    cursor: not-allowed;
}

.profile-page .pf-field .text-danger {
    color: #e0344f !important;
    font-size: 12px;
}

/* ---------- Save ---------- */
.profile-page .pf-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 18px;
}

.profile-page .pf-save {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-width: 190px;
    padding: 14px 26px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, #ffd07a 0%, var(--f-gold) 45%, #c98a2b 100%);
    box-shadow: 0 18px 34px -18px rgba(224, 170, 72, 0.95);
    color: #3a2405;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
}

.profile-page .pf-save svg {
    width: 18px;
    height: 18px;
}

.profile-page .pf-save::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    left: -60%;
    width: 40%;
    background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.5), transparent);
    transform: skewX(-18deg);
    transition: left 0.55s ease;
}

.profile-page .pf-save:hover::after {
    left: 130%;
}

.profile-page .pf-save:hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
    box-shadow: 0 24px 42px -20px rgba(224, 170, 72, 1);
}

.profile-page .pf-save:active {
    transform: translateY(0) scale(0.99);
}

.profile-page .pf-save:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px rgba(224, 170, 72, 0.35);
}

/* ---------- Responsive ---------- */
@media (max-width: 1199.98px) {
    .profile-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991px) {
    .profile-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .profile-page .pf-title {
        font-size: 22px;
    }
}

@media (max-width: 767px) {
    .profile-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .profile-page .pf-head {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 14px;
        padding: 18px 18px 20px;
        border-radius: 18px;
    }

    .profile-page .pf-chip {
        width: 100%;
    }

    .profile-page .pf-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .profile-page .pf-card {
        padding: 16px;
    }

    .profile-page .pf-actions {
        justify-content: stretch;
    }

    .profile-page .pf-save {
        width: 100%;
    }
}

@media (max-width: 575px) {
    .profile-page .pf-title {
        font-size: 20px;
    }
}
</style>

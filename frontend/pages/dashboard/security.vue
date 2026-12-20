<template>
    <div class="dashboard show security-page">
        <title>Security</title>

        <DashboardSidebar />
        <div class="dashboard_main_content">
            <div class="dashboard__content">

                <DashboardHeader />

                <!-- Page head -->
                <header class="sec-head">
                    <span class="sec-head__glow sec-head__glow--a"></span>
                    <span class="sec-head__glow sec-head__glow--b"></span>

                    <div class="sec-head__text">
                        <p class="sec-eyebrow">Account</p>
                        <h1 class="sec-title">Security</h1>
                        <p class="sec-sub">Manage your password and account security.</p>
                    </div>

                    <div class="sec-chip">
                        <span class="sec-chip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3.2 19 6v6c0 4.2-3 7.5-7 9-4-1.5-7-4.8-7-9V6l7-2.8Z"
                                    stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                <path d="m8.8 12 2.2 2.2 4.2-4.4" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="sec-chip__text">Account Protected</span>
                    </div>
                </header>

                <div class="sec-grid">

                    <!-- Password -->
                    <section class="sec-card sec-card--blue">
                        <header class="sec-card__head">
                            <span class="sec-card__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4.5" y="10.5" width="15" height="10" rx="2.6"
                                        stroke="currentColor" stroke-width="1.8" />
                                    <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" />
                                    <circle cx="12" cy="15.4" r="1.4" fill="currentColor" />
                                </svg>
                            </span>
                            <div>
                                <h4 class="sec-card__title">Change Password</h4>
                                <p class="sec-card__note">Change your account password.</p>
                            </div>
                        </header>

                        <form @submit.prevent="changesPassword()" id="formrest">
                            <input type="hidden" class="form-control id" v-model="insertdata.id" id="id" />

                            <div class="sec-fields">
                                <div class="sec-field">
                                    <label for="sec-old-password">Old Password</label>
                                    <input id="sec-old-password" type="password" :placeholder="'Old Password'"
                                        class="form-control" v-model="insertdata.old_password"
                                        autocomplete="current-password">
                                    <span class="text-danger" v-if="errors.old_password">{{ errors.old_password[0]
                                    }}</span>
                                </div>

                                <div class="sec-field">
                                    <label for="sec-new-password">New Password</label>
                                    <input id="sec-new-password" type="password" :placeholder="'New Password'"
                                        class="form-control" v-model="insertdata.password"
                                        autocomplete="new-password">
                                    <span class="text-danger" v-if="errors.password">{{ errors.password[0] }}</span>
                                </div>

                                <div class="sec-field">
                                    <label for="sec-confirm-password">Confirm Password</label>
                                    <input id="sec-confirm-password" type="password" :placeholder="'Confirm Password'"
                                        class="form-control password_confirmation"
                                        v-model="insertdata.password_confirmation" autocomplete="new-password">
                                    <span class="text-danger" v-if="errors.password_confirmation">{{
                                        errors.password_confirmation[0] }}</span>
                                </div>
                            </div>

                            <div class="sec-actions">
                                <button type="submit" class="sec-save sec-save--blue">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 13.5 9.5 18 19 7.5" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </section>

                    <!-- Withdrawal PIN -->
                    <section class="sec-card sec-card--mint">
                        <header class="sec-card__head">
                            <span class="sec-card__ico">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="8" cy="12" r="3.6" stroke="currentColor" stroke-width="1.8" />
                                    <path d="M11.6 12H20m-2.6 0v3M15.4 12v2.4" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                            </span>
                            <div>
                                <h4 class="sec-card__title">Change PIN</h4>
                                <p class="sec-card__note">Change your withdrawal PIN.</p>
                            </div>
                        </header>

                        <div class="sec-note" v-if="oldpin == '000000'">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                                <path d="M12 8v4.6" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" />
                                <circle cx="12" cy="16" r="1" fill="currentColor" />
                            </svg>
                            <p>Your default PIN is <strong>{{ pindata.oldpinmsg }}</strong> Please change it for security.</p>
                        </div>

                        <form @submit.prevent="pinUpdate()">
                            <div class="sec-fields">
                                <div class="sec-field">
                                    <label for="sec-old-pin">Old PIN</label>
                                    <input id="sec-old-pin" type="text" :placeholder="'Old PIN'" class="form-control"
                                        v-model="pindata.old_pin" maxlength="6" autocomplete="off">
                                    <span class="text-danger" v-if="errors.old_pin">{{ errors.old_pin[0] }}</span>
                                </div>

                                <div class="sec-field">
                                    <label for="sec-new-pin">New PIN</label>
                                    <input id="sec-new-pin" type="text" :placeholder="'New PIN'" class="form-control"
                                        v-model="pindata.new_pin" maxlength="6" autocomplete="off">
                                    <span class="text-danger" v-if="errors.new_pin">{{ errors.new_pin[0] }}</span>
                                </div>

                                <div class="sec-field">
                                    <label for="sec-confirm-pin">Confirm PIN</label>
                                    <input id="sec-confirm-pin" type="text" :placeholder="'Confirm PIN'"
                                        class="form-control" v-model="pindata.pin_confirmation" maxlength="6"
                                        autocomplete="off">
                                    <span class="text-danger" v-if="errors.pin_confirmation">{{
                                        errors.pin_confirmation[0] }}</span>
                                </div>
                            </div>

                            <div class="sec-actions">
                                <button type="submit" class="sec-save sec-save--mint">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 13.5 9.5 18 19 7.5" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Update PIN
                                </button>
                            </div>
                        </form>
                    </section>
                </div>

                <!-- Security tips -->
                <section class="sec-tips">
                    <div class="sec-tip sec-tip--gold">
                        <span class="sec-tip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3.6 19.5 7v6c0 4.3-3.1 7.7-7.5 9.2C7.6 20.7 4.5 17.3 4.5 13V7L12 3.6Z"
                                    stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <h5>Use a Strong Password</h5>
                            <p>Use at least 8 characters with a mix of letters, numbers, and symbols.</p>
                        </div>
                    </div>

                    <div class="sec-tip sec-tip--violet">
                        <span class="sec-tip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4.5" y="10.5" width="15" height="10" rx="2.6"
                                    stroke="currentColor" stroke-width="1.8" />
                                <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </span>
                        <div>
                            <h5>Never Share Your PIN</h5>
                            <p>Do not share your PIN or password with anyone. Our staff will never ask for them.</p>
                        </div>
                    </div>

                    <div class="sec-tip sec-tip--blue">
                        <span class="sec-tip__ico">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="8.4" stroke="currentColor" stroke-width="1.8" />
                                <path d="M12 7.6V12l3 1.8" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <h5>Update Regularly</h5>
                            <p>Update your password and PIN regularly to keep your account safe.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import swal from "sweetalert2";
const router = useRouter();

import { useUserStore } from "~~/stores/user";
const userStore = useUserStore();
const isLoggedIn = computed(() => userStore.isLoggedIn);
definePageMeta({
  middleware: "is-logged-out",
});

const errors = ref({});
const insertdata = reactive({
  id: "",
  old_password: "",
  password: "",
  password_confirmation: "",
});


const pindata = reactive({
  oldpinmsg: "000000",
  old_pin: "",
  new_pin: "",
  pin_confirmation: "",
});

 const oldpin = ref("");

const changesPassword = () => {
  const formData = new FormData();
  formData.append("password", insertdata.password);
  formData.append("old_password", insertdata.old_password);
  formData.append("password_confirmation", insertdata.password_confirmation);

  const headers = {
    "Content-Type": "multipart/form-data",
  };
  axios
    .post("/user/changePasswordClient", formData, { headers })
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



const pinUpdate = () => {
  const formData = new FormData();
  formData.append("old_pin", pindata.old_pin);
  formData.append("new_pin", pindata.new_pin);
  formData.append("pin_confirmation", pindata.pin_confirmation);

  const headers = {
    "Content-Type": "multipart/form-data",
  };
  axios
    .post("/user/pinUpdateClient", formData, { headers })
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

const success_noti = () => {
  const Toast = swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 1000,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.onmouseenter = Swal.stopTimer;
      toast.onmouseleave = Swal.resumeTimer;
    },
  });
  Toast.fire({
    icon: "success",
    title: 'Security settings updated successfully.',
  });
};


const fetchData = async () => {
  try {
    const response = await axios.get("/auth/showProfileData");
    console.log("Response data:", response.data.old_pin); // Log the response data
    oldpin.value = response.data.old_pin;
    
  } catch (error) {
    console.error("Error fetching data:", error);
  }
};


onMounted(async () => {
  await fetchData();
});

</script>

<style scoped>
/* ============================================================================
   Security — colorful redesign that matches Profile, Reward and Wallet.
   Theme: deep navy, gold, blue, mint and violet accents.
   All rules start with .security-page so other pages do not change.
   ========================================================================== */
.security-page {
    --s-navy: #0b1a33;
    --s-navy-2: #16386f;
    --s-gold: #e0aa48;
    --s-gold-2: #ffdc92;
    --s-blue: #4f9dff;
    --s-mint: #3ee0b0;
    --s-violet: #8b6bff;
    --s-line: #e6eaf2;
    --s-ink: #101a2b;
    --s-muted: #67738a;
    --s-surface: #ffffff;
    --s-radius: 18px;

    background:
        radial-gradient(900px 420px at 100% -10%, rgba(79, 157, 255, 0.16), transparent 60%),
        radial-gradient(800px 380px at -10% 10%, rgba(62, 224, 176, 0.14), transparent 60%),
        linear-gradient(180deg, #f7f8fc 0%, #eef1f9 100%) !important;
    color: var(--s-ink);
}

/* ---------- Full width / full height layout ---------- */
.security-page > .dashboard_main_content {
    min-width: 0;
}

.security-page .dashboard__content {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 84px 24px 24px;
}

.security-page .dashboard__content .dashboard__header {
    flex: 0 0 auto;
}

/* ---------- Page head ---------- */
.security-page .sec-head {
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
        radial-gradient(120% 160% at 100% 0%, rgba(79, 157, 255, 0.36), transparent 55%),
        radial-gradient(120% 160% at 0% 100%, rgba(62, 224, 176, 0.34), transparent 60%),
        linear-gradient(115deg, #16386f 0%, #0b1a33 48%, #123a52 100%);
    box-shadow: 0 26px 50px -30px rgba(11, 26, 51, 0.95);
    color: #ffffff;
}

.security-page .sec-head__glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(34px);
    pointer-events: none;
}

.security-page .sec-head__glow--a {
    top: -60px;
    right: 8%;
    width: 190px;
    height: 190px;
    background: rgba(79, 157, 255, 0.5);
}

.security-page .sec-head__glow--b {
    bottom: -80px;
    left: 26%;
    width: 210px;
    height: 210px;
    background: rgba(62, 224, 176, 0.32);
}

.security-page .sec-head__text {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.security-page .sec-eyebrow {
    margin: 0 0 6px;
    color: var(--s-gold-2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.security-page .sec-title {
    margin: 0;
    color: #ffffff;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.security-page .sec-sub {
    margin: 6px 0 0;
    color: rgba(233, 240, 255, 0.82);
    font-size: 13px;
}

.security-page .sec-chip {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 10px;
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

.security-page .sec-chip__ico {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(140deg, #8ff5d6, var(--s-mint));
    box-shadow: 0 8px 18px -10px rgba(62, 224, 176, 0.95);
    color: #04382a;
}

.security-page .sec-chip__ico svg {
    width: 17px;
    height: 17px;
}

/* ---------- Grid ---------- */
.security-page .sec-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 18px;
    width: 100%;
}

/* ---------- Card ---------- */
.security-page .sec-card {
    --tone: #4f9dff;
    --tone-2: #a8d0ff;
    --tone-soft: rgba(79, 157, 255, 0.22);
    --tint: #f2f7ff;

    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 20px;
    border: 1px solid var(--s-line);
    border-radius: var(--s-radius);
    background:
        radial-gradient(120% 90% at 100% 0%, var(--tone-soft), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, var(--tint) 100%);
    box-shadow: 0 22px 48px -34px rgba(11, 26, 51, 0.6);
}

.security-page .sec-card--mint {
    --tone: #3ee0b0;
    --tone-2: #9bf3d8;
    --tone-soft: rgba(62, 224, 176, 0.24);
    --tint: #f0fdf9;
}

.security-page .sec-card::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--tone), var(--tone-2));
}

.security-page .sec-card__head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.security-page .sec-card__ico {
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

.security-page .sec-card__ico svg {
    width: 21px;
    height: 21px;
}

.security-page .sec-card__title {
    margin: 0;
    color: var(--s-navy);
    font-size: 17px;
    font-weight: 700;
}

.security-page .sec-card__note {
    margin: 3px 0 0;
    color: var(--s-muted);
    font-size: 12.5px;
}

/* ---------- Notice ---------- */
.security-page .sec-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-bottom: 16px;
    padding: 11px 13px;
    border: 1px solid #f3ddb0;
    border-radius: 12px;
    background: linear-gradient(180deg, #fffaf0 0%, #fdf3e3 100%);
    color: #8a5a12;
}

.security-page .sec-note svg {
    flex: 0 0 auto;
    width: 18px;
    height: 18px;
    margin-top: 1px;
    color: var(--s-gold);
}

.security-page .sec-note p {
    margin: 0;
    color: #8a5a12;
    font-size: 12.5px;
    line-height: 1.55;
}

.security-page .sec-note strong {
    color: #6d4409;
    font-weight: 700;
    letter-spacing: 0.06em;
}

/* ---------- Fields ---------- */
.security-page .sec-fields {
    display: grid;
    gap: 14px;
}

.security-page .sec-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.security-page .sec-field label {
    color: #46536b;
    font-size: 12.5px;
    font-weight: 600;
}

.security-page .sec-field input {
    width: 100%;
    height: auto !important;
    margin: 0 !important;
    padding: 12px 15px !important;
    border: 1px solid #dde3ef !important;
    border-radius: 12px !important;
    background: #ffffff !important;
    box-shadow: inset 0 1px 2px rgba(11, 26, 51, 0.04) !important;
    color: var(--s-ink) !important;
    font-size: 14px !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.security-page .sec-field input::placeholder {
    color: #9aa5b8 !important;
}

.security-page .sec-field input:focus {
    outline: none !important;
    border-color: var(--tone, var(--s-blue)) !important;
    box-shadow: 0 0 0 4px var(--tone-soft, rgba(79, 157, 255, 0.22)) !important;
}

.security-page .sec-field .text-danger {
    color: #e0344f !important;
    font-size: 12px;
}

/* ---------- Actions ---------- */
.security-page .sec-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 18px;
}

.security-page .sec-save {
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
    background: linear-gradient(135deg, #9cc9ff 0%, var(--s-blue) 45%, #2f6fd0 100%);
    box-shadow: 0 18px 34px -18px rgba(79, 157, 255, 0.95);
    color: #062044;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
}

.security-page .sec-save--mint {
    background: linear-gradient(135deg, #9bf3d8 0%, var(--s-mint) 45%, #1fb98c 100%);
    box-shadow: 0 18px 34px -18px rgba(62, 224, 176, 0.95);
    color: #04382a;
}

.security-page .sec-save svg {
    width: 18px;
    height: 18px;
}

.security-page .sec-save::after {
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

.security-page .sec-save:hover::after {
    left: 130%;
}

.security-page .sec-save:hover {
    transform: translateY(-2px);
    filter: saturate(1.08);
}

.security-page .sec-save:active {
    transform: translateY(0) scale(0.99);
}

.security-page .sec-save:focus-visible {
    outline: none;
    box-shadow: 0 0 0 4px rgba(79, 157, 255, 0.35);
}

.security-page .sec-save--mint:focus-visible {
    box-shadow: 0 0 0 4px rgba(62, 224, 176, 0.35);
}

/* ---------- Tips ---------- */
.security-page .sec-tips {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 14px;
    margin-top: 18px;
}

.security-page .sec-tip {
    --tone: #e0aa48;
    --tone-2: #ffdc92;
    --tone-soft: rgba(224, 170, 72, 0.2);

    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    border: 1px solid var(--s-line);
    border-radius: 16px;
    background:
        radial-gradient(120% 90% at 100% 0%, var(--tone-soft), transparent 65%),
        linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%);
    box-shadow: 0 18px 40px -34px rgba(11, 26, 51, 0.6);
}

.security-page .sec-tip--violet {
    --tone: #8b6bff;
    --tone-2: #c9b8ff;
    --tone-soft: rgba(139, 107, 255, 0.2);
}

.security-page .sec-tip--blue {
    --tone: #4f9dff;
    --tone-2: #a8d0ff;
    --tone-soft: rgba(79, 157, 255, 0.2);
}

.security-page .sec-tip__ico {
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

.security-page .sec-tip__ico svg {
    width: 18px;
    height: 18px;
}

.security-page .sec-tip h5 {
    margin: 0;
    color: var(--s-navy);
    font-size: 13.5px;
    font-weight: 700;
}

.security-page .sec-tip p {
    margin: 3px 0 0;
    color: var(--s-muted);
    font-size: 12.5px;
    line-height: 1.55;
}

/* ---------- Responsive ---------- */
@media (max-width: 1199.98px) {
    .security-page .dashboard__content {
        padding: 80px 18px 20px;
    }
}

@media (max-width: 991px) {
    .security-page .dashboard__content {
        padding: 78px 16px 18px;
        min-height: 0;
    }

    .security-page .sec-title {
        font-size: 22px;
    }
}

@media (max-width: 767px) {
    .security-page .dashboard__content {
        padding: 76px 12px 16px;
    }

    .security-page .sec-head {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        margin-bottom: 14px;
        padding: 18px 18px 20px;
        border-radius: 18px;
    }

    .security-page .sec-chip {
        width: 100%;
    }

    .security-page .sec-grid,
    .security-page .sec-tips {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .security-page .sec-card {
        padding: 16px;
    }

    .security-page .sec-actions {
        justify-content: stretch;
    }

    .security-page .sec-save {
        width: 100%;
    }
}

@media (max-width: 575px) {
    .security-page .sec-title {
        font-size: 20px;
    }
}
</style>

<template>
    <title>Forget Password</title>

    <div class="auth-page">
        <span class="auth-page__orb auth-page__orb--one" aria-hidden="true"></span>
        <span class="auth-page__orb auth-page__orb--two" aria-hidden="true"></span>

        <section class="sign-in">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="sign-in__main auth-card">
                            <div class="sign-in__top auth-logo center">
                                <nuxt-link to="/">
                                    <img src="/assets/images/logo.png" alt="OceanTradeAI">
                                </nuxt-link>
                            </div>

                            <div class="top center auth-head">
                                <span class="auth-eyebrow">Account Recovery</span>
                                <h3 class="title">Forget Password</h3>
                                <p class="fs-14">Enter your email and we'll send you a reset link</p>
                            </div>

                            <form @submit.prevent="forgetPassword()" id="formrest">
                                <div class="auth-account-error">
                                    <span class="text-danger text-center" v-if="formError">{{ formError }}</span>
                                </div>

                                <div class="form-group">
                                    <label>Email address <span>*</span> </label>
                                    <input type="email" class="form-control" placeholder="example@gmail.com"
                                        v-model="email" autocomplete="email">
                                    <span class="text-danger" v-if="errors.email">{{ errors.email[0] }}</span>
                                </div>

                                <button type="submit" class="btn-action style-1 auth-submit" :disabled="loading">
                                    <span>{{ loading ? 'Sending...' : 'Send' }}</span>
                                </button>
                            </form>

                            <p class="bottom">Remembered your password?
                                <nuxt-link to="/sign-in">Sign in</nuxt-link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

</template>

<script setup>
import axios from "axios";
import swal from "sweetalert2";

const loading = ref(false);
const email = ref("");
const errors = ref({});
const formError = ref("");

const forgetPassword = async () => {
    if (loading.value) return; // Prevent multiple submissions
    loading.value = true;
    errors.value = {};
    formError.value = "";

    const formData = new FormData();
    formData.append("email", email.value);

    try {
        await axios.post("/auth/password/email", formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
        });
        // Clear the field through the model. The old code called
        // form.reset(), which desynced the input from `email` so the next
        // submit silently sent the previous address again.
        email.value = "";
        success_noti();
        // NOTE: the old code called router.push("/forget-password") here -
        // `router` was never imported (ReferenceError swallowed by catch)
        // and it navigated to the page it was already on.
    } catch (error) {
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors || {};
        } else if (error.response && error.response.data && error.response.data.message) {
            formError.value = error.response.data.message;
        } else {
            formError.value = 'Something went wrong. Please try again.';
            console.error("An error occurred:", error);
        }
    } finally {
        loading.value = false;
    }
};


const success_noti = () => {
    const Toast = swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (toast) => {
            // `swal` (the imported default), not the undefined global `Swal`
            toast.onmouseenter = swal.stopTimer;
            toast.onmouseleave = swal.resumeTimer;
        },
    });
    Toast.fire({
        icon: "success",
        title: 'Please check your email inbox/spam.',
    });
};
</script>

<style scoped>
/* ============================================================
   Forget password — same auth theme as Sign in / Sign up /
   Invite code: dark #07000a backdrop, #c004de glow orbs,
   frosted-glass card. !important is used only where
   app.css / design-system.css force their own values here.
   ============================================================ */
.auth-page {
    --auth-accent: #c004de;
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 56px 16px;
    overflow: hidden;
    background:
        radial-gradient(55% 45% at 12% 8%, rgba(192, 4, 222, 0.24), transparent 62%),
        radial-gradient(48% 52% at 90% 88%, rgba(63, 38, 217, 0.24), transparent 65%),
        #07000a;
}

/* dotted texture */
.auth-page::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.09) 1px, transparent 1px);
    background-size: 26px 26px;
    opacity: 0.35;
    -webkit-mask-image: radial-gradient(70% 60% at 50% 40%, #000 0%, transparent 85%);
    mask-image: radial-gradient(70% 60% at 50% 40%, #000 0%, transparent 85%);
    pointer-events: none;
}

.auth-page__orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
}

.auth-page__orb--one {
    top: -140px;
    left: -120px;
    width: 380px;
    height: 380px;
    background: rgba(192, 4, 222, 0.35);
}

.auth-page__orb--two {
    right: -140px;
    bottom: -160px;
    width: 340px;
    height: 340px;
    background: rgba(63, 38, 217, 0.32);
}

/* Transparent section: the page background shows through (iOS style) */
.auth-page .sign-in {
    position: relative;
    z-index: 1;
    display: block;
    width: 100%;
    min-height: 0 !important;
    padding: 0 !important;
    background: transparent !important;
}

.auth-page .sign-in .container {
    max-width: 540px;
    padding-left: 0;
    padding-right: 0;
}

.auth-page .sign-in .row {
    margin-left: 0;
    margin-right: 0;
}

.auth-page .sign-in .row>[class*="col-"] {
    padding-left: 0;
    padding-right: 0;
}

/* ---------- Frosted glass card ---------- */
.auth-page .sign-in .sign-in__main {
    position: relative;
    max-width: 100%;
    margin: 0 auto !important;
    padding: 42px 44px 32px !important;
    border: 1px solid transparent;
    border-radius: 28px !important;
    /* translucent fill so the glow behind shows through */
    background:
        radial-gradient(95% 60% at 50% 0%, rgba(192, 4, 222, 0.20), transparent 62%) padding-box,
        linear-gradient(168deg, rgba(28, 10, 42, 0.55) 0%, rgba(10, 3, 16, 0.64) 60%, rgba(24, 7, 38, 0.58) 100%) padding-box,
        linear-gradient(150deg, rgba(218, 72, 255, 0.7), rgba(94, 9, 120, 0.18) 45%, rgba(218, 72, 255, 0.55)) border-box !important;
    box-shadow:
        0 44px 90px -48px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.12) !important;
    -webkit-backdrop-filter: blur(30px) saturate(160%);
    backdrop-filter: blur(30px) saturate(160%);
}

.auth-page .sign-in .sign-in__main::after {
    content: "";
    position: absolute;
    top: -120px;
    right: -100px;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(192, 4, 222, 0.28), transparent 65%);
    filter: blur(6px);
    pointer-events: none;
}

/* ---------- Logo & heading ---------- */
.auth-page .auth-logo {
    position: relative;
    z-index: 1;
    margin-bottom: 20px;
    text-align: center;
}

.auth-page .auth-logo img {
    height: 46px !important;
    width: auto;
    max-height: 46px;
    filter: drop-shadow(0 0 20px rgba(192, 4, 222, 0.45));
}

.auth-page .sign-in .sign-in__main .top {
    position: relative;
    z-index: 1;
}

.auth-page .auth-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border: 1px solid rgba(192, 4, 222, 0.4);
    border-radius: 40px;
    background: rgba(192, 4, 222, 0.1);
    color: #e9bbff;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2.4px;
    line-height: 1;
    text-transform: uppercase;
}

.auth-page .auth-eyebrow::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #c004de;
    box-shadow: 0 0 10px 2px rgba(192, 4, 222, 0.85);
}

.auth-page .sign-in .sign-in__main .top .title {
    margin: 14px 0 8px;
    font-size: 32px;
    line-height: 1.15;
    background: linear-gradient(92deg, #ffffff 0%, #f0c9ff 55%, #c004de 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #ffffff !important;
}

.auth-page .sign-in .sign-in__main .top p {
    margin: 0;
    color: #b9a5c9 !important;
    font-size: 14px;
}

/* ---------- Form ---------- */
.auth-page .sign-in .sign-in__main form {
    position: relative;
    z-index: 1;
    margin-top: 26px;
}

.auth-page .auth-account-error {
    text-align: center;
    font-size: 13px;
    line-height: 1.5;
}

.auth-page .sign-in .sign-in__main form .form-group {
    margin-bottom: 18px;
}

.auth-page .sign-in .sign-in__main form .form-group label {
    display: block;
    margin-bottom: 8px;
    color: #e7d7f4;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.02em;
    text-transform: none;
}

.auth-page .sign-in .sign-in__main form .form-group label span {
    color: #ff5db8;
}

.auth-page .sign-in .sign-in__main form .form-group input {
    width: 100%;
    height: auto !important;
    margin-bottom: 0 !important;
    padding: 13px 16px !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 14px !important;
    background: rgba(255, 255, 255, 0.05) !important;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05) !important;
    color: #ffffff !important;
    font-size: 15px !important;
    line-height: 1.4;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.auth-page .sign-in .sign-in__main form .form-group input:focus {
    outline: none !important;
    border-color: rgba(192, 4, 222, 0.85) !important;
    background: rgba(192, 4, 222, 0.07) !important;
    box-shadow:
        0 0 0 4px rgba(192, 4, 222, 0.16),
        inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
    color: #ffffff !important;
}

.auth-page .sign-in .sign-in__main form .form-group input::placeholder {
    color: rgba(246, 246, 246, 0.38) !important;
    opacity: 1;
}

.auth-page .sign-in .sign-in__main input:-webkit-autofill,
.auth-page .sign-in .sign-in__main input:-webkit-autofill:hover,
.auth-page .sign-in .sign-in__main input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0 1000px rgba(20, 8, 30, 1) inset;
    caret-color: #ffffff;
}

.auth-page .sign-in .sign-in__main .text-danger {
    display: block;
    margin-top: 6px;
    color: #ff7aa8 !important;
    font-size: 12px;
    line-height: 1.4;
}

/* ---------- Submit ---------- */
.auth-page .sign-in .sign-in__main form .auth-submit.btn-action.style-1 {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    min-height: 0 !important;
    margin: 24px 0 0 !important;
    padding: 15px 18px !important;
    border: 0 !important;
    border-radius: 999px !important;
    background: linear-gradient(92deg, #f54097 0%, #c004de 52%, #3f26d9 100%) !important;
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 700;
    letter-spacing: 0.02em;
    box-shadow:
        0 18px 38px -18px rgba(192, 4, 222, 0.95),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.3s ease, filter 0.3s ease;
}

.auth-page .sign-in .sign-in__main form .auth-submit.btn-action.style-1:hover {
    background: linear-gradient(92deg, #f54097 0%, #c004de 52%, #3f26d9 100%) !important;
    transform: translateY(-2px);
    filter: brightness(1.07);
    box-shadow:
        0 26px 48px -20px rgba(192, 4, 222, 1),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
}

.auth-page .sign-in .sign-in__main form .auth-submit.btn-action.style-1:active {
    transform: scale(0.98);
}

.auth-page .sign-in .sign-in__main form .auth-submit.btn-action.style-1:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
    filter: none;
}

/* ---------- Bottom link ---------- */
.auth-page .sign-in .sign-in__main .bottom {
    position: relative;
    z-index: 1;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    color: #b9a5c9 !important;
    font-size: 14px;
    text-align: center;
}

.auth-page .sign-in .sign-in__main .bottom a {
    color: #e37bff !important;
    font-weight: 700;
    transition: color 0.3s ease, text-shadow 0.3s ease;
}

.auth-page .sign-in .sign-in__main .bottom a:hover {
    color: #ffffff !important;
    text-shadow: 0 0 14px rgba(192, 4, 222, 0.85);
}

/* ---------- Responsive ---------- */
@media (max-width: 575px) {
    .auth-page {
        padding: 28px 12px;
    }

    .auth-page .sign-in .sign-in__main {
        padding: 30px 20px 24px !important;
        border-radius: 22px !important;
    }

    .auth-page .auth-logo img {
        height: 38px !important;
        max-height: 38px;
    }

    .auth-page .sign-in .sign-in__main .top .title {
        font-size: 26px;
    }
}
</style>

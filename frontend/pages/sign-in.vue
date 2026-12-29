<template>
      <title>Sign in</title>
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
                                <span class="auth-eyebrow">Secure Access</span>
                                <h3 class="title">Sign in</h3>
                                <p class="fs-14">With your OCN Account</p>
                            </div>

                            <form @submit.prevent="login()">
                                <div class="auth-account-error">
                                    <span class="text-danger text-center">{{ errors.account }}</span>
                                </div>

                                <div class="form-group">
                                    <label>Email address <span>*</span> </label>
                                    <input type="email" class="form-control" placeholder="example@gmail.com"
                                        v-model="email">
                                    <span class="text-danger">{{ errors.email }}</span>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputPassword1">Password<span>*</span></label>
                                    <div class="auth-password">
                                        <input :type="showPassword ? 'text' : 'password'"
                                            class="form-control auth-password__input" id="exampleInputPassword1"
                                            :placeholder="'Password'" v-model="password">
                                        <button type="button" class="auth-password__toggle"
                                            :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                            :aria-pressed="showPassword" @click="showPassword = !showPassword">
                                            <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path
                                                    d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                                                </path>
                                                <line x1="1" y1="1" x2="23" y2="23"></line>
                                            </svg>
                                        </button>
                                    </div>
                                    <span class="text-danger">{{ errors.password }}</span>
                                </div>

                                <div class="form-check auth-check">
                                    <div class="left d-none" style="height: 20px; display: none;">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                        <label class="form-check-label" for="exampleCheck1">Remember me</label>
                                    </div>
                                    <p class="mb-0"><nuxt-link to="/forget-password">Forgot Your Password?</nuxt-link></p>
                                </div>

                                <!-- chapcha  -->
                                <div class="input_group auth-captcha">
                                    <div class="CaptchaWrap auth-captcha__row">
                                        <div id="CaptchaImageCode" class="CaptchaTxtField auth-captcha__canvas">
                                            <canvas id="CapCode" class="capcode" width="300" height="80"></canvas>
                                        </div>

                                        <button type="button" class="auth-captcha__refresh" @click="createCaptcha"
                                            :aria-label="'Refresh captcha code'">
                                            <img src="/assets/images/refresh.webp" :alt="'Refresh captcha code'">
                                        </button>
                                    </div>

                                    <input type="hidden" id="UserCaptchaCode" class="CaptchaTxtField form-control"
                                        :placeholder="'Enter Captcha - Case Sensitive'" v-model="captchaInput"
                                        @input="validateCaptcha">

                                    <input type="text" class="CaptchaTxtField form-control"
                                        :placeholder="'Enter Captcha - Case Sensitive'" v-model="userCapInput">

                                    <span id="WrongCaptchaError" class="error">{{ captchaError }}</span>
                                    <span class="text-danger">{{ errors.userCapInput }}</span>
                                </div>

                                <button type="submit" class="btn-action style-1 auth-submit" :disabled="loading">
                                    <span>{{ loading ? 'Signing In...' : 'Sign In' }}</span>
                                </button>
                            </form>

                            <p class="bottom">Don't have an account? <nuxt-link to="/sign-up">Sign up</nuxt-link></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

</template>

<script setup>
import axios from 'axios';
import {
    useUserStore
} from '~~/stores/user';

const userStore = useUserStore()
const router = useRouter()
definePageMeta({
    middleware: 'is-logged-in'
})

const loading = ref(false)
const email = ref('')
const password = ref('')
const showPassword = ref(false)
const errors = ref({ email: '', password: '' }); // Initialize error messages
const emailError = ref('');
const passwordError = ref('');

const captchaInput = ref('');
const userCapInput = ref('');
const account = ref('');
const captchaError = ref('');
const captchaValid = ref(false);

const passwordFieldType = ref('password');
const confirmPasswordFieldType = ref('password');

const togglePassword = (id) => {
    const inputField = document.querySelector(id);
    if (inputField.type === 'password') {
        inputField.type = 'text';
    } else {
        inputField.type = 'password';
    }
};

 function createCaptcha() {
    const canvas = document.getElementById('CapCode');
    const context = canvas.getContext('2d');
    const captchaCode = generateCaptchaCode(6); // Change the length as needed

    context.clearRect(0, 0, canvas.width, canvas.height);
    context.font = '48px Arial';
    context.fillStyle = 'white'; // Set font color to white
    context.textAlign = 'center';
    context.textBaseline = 'middle';
    context.fillText(captchaCode, canvas.width / 2, canvas.height / 2);

    captchaInput.value = captchaCode;
}


function generateCaptchaCode(length) {
    const characters = '0123456789';
    let result = '';
    for (let i = 0; i < length; i++) {
        result += characters.charAt(Math.floor(Math.random() * characters.length));
    }
    return result;
}

function validateCaptcha() {

    if (captchaInput.value.toUpperCase() !== document.getElementById('UserCaptchaCode').value.toUpperCase()) {
        captchaError.value = 'Incorrect CAPTCHA code';
        captchaValid.value = false;
    } else {
        captchaError.value = '';
        captchaValid.value = true;
    }

}

async function login() {

    try {
        loading.value = true;
        // Your login logic here
        // Assuming you're making an API request to log in
        await userStore.login(email.value, password.value, captchaInput.value, userCapInput.value);
        const token = window.localStorage.getItem('token');
        //console.log("My token: " + token);
        if (token) {
            axios.defaults.headers.common['Authorization'] = 'Bearer ' + userStore.api_token;
        }
        router.push('/dashboard/mining')
    } catch (error) {
        loading.value = false;
        // If the request fails, display the error messages
        if (error.response && error.response.data.errors) {
            const responseErrors = error.response.data.errors;
            errors.value = {
                email: responseErrors.email ? responseErrors.email[0] : '',
                password: responseErrors.password ? responseErrors.password[0] : '',
                userCapInput: responseErrors.userCapInput ? responseErrors.userCapInput[0] : '',
                account: responseErrors.account ? responseErrors.account[0] : ''
            };
        } else {
            console.error('An error occurred while logging in:', error);
        }
    }
}

onMounted(() => {
    createCaptcha();
});

</script>

<style scoped>
/* ============================================================
   Sign-in / auth screen — OceanTradeAI theme (#C004DE)
   iPhone-style frosted glass. !important is used only where
   design-system.css forces its own values on this page.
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

.auth-page .sign-in .sign-in__main form .form-group input,
.auth-page .sign-in .sign-in__main .auth-captcha input {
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

.auth-page .sign-in .sign-in__main form .form-group input:focus,
.auth-page .sign-in .sign-in__main .auth-captcha input:focus {
    outline: none !important;
    border-color: rgba(192, 4, 222, 0.85) !important;
    background: rgba(192, 4, 222, 0.07) !important;
    box-shadow:
        0 0 0 4px rgba(192, 4, 222, 0.16),
        inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
    color: #ffffff !important;
}

.auth-page .sign-in .sign-in__main form .form-group input::placeholder,
.auth-page .sign-in .sign-in__main .auth-captcha input::placeholder {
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

/* ---------- Password field with show/hide toggle ---------- */
.auth-page .auth-password {
    position: relative;
}

.auth-page .sign-in .sign-in__main form .form-group input.auth-password__input {
    padding-right: 54px !important;
}

.auth-page .auth-password__toggle {
    position: absolute;
    top: 50%;
    right: 8px;
    transform: translateY(-50%);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    padding: 0;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: rgba(246, 246, 246, 0.55);
    cursor: pointer;
    transition: color 0.25s ease, background 0.25s ease;
}

.auth-page .auth-password__toggle:hover {
    color: #ffffff;
    background: rgba(192, 4, 222, 0.18);
}

.auth-page .auth-password__toggle:focus-visible {
    outline: 2px solid rgba(192, 4, 222, 0.65);
    outline-offset: 2px;
}

.auth-page .auth-password__toggle svg {
    width: 20px;
    height: 20px;
    pointer-events: none;
}

/* ---------- Forgot password row ---------- */
.auth-page .sign-in .sign-in__main form .form-check {
    justify-content: flex-end;
    margin-top: -2px;
}

.auth-page .sign-in .sign-in__main form .form-check p {
    color: #c9b6d8 !important;
    font-size: 13px;
}

.auth-page .sign-in .sign-in__main form .form-check a {
    color: #e37bff !important;
    font-weight: 600;
    transition: color 0.3s ease, text-shadow 0.3s ease;
}

.auth-page .sign-in .sign-in__main form .form-check a:hover {
    color: #ffffff !important;
    text-shadow: 0 0 14px rgba(192, 4, 222, 0.85);
}

/* ---------- Captcha ---------- */
.auth-page .auth-captcha {
    margin-top: 20px;
}

.auth-page .auth-captcha__row {
    display: flex;
    align-items: center;
    gap: 12px;
}

.auth-page .auth-captcha__canvas {
    flex: 1 1 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px 14px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 14px;
    background:
        repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.025) 0 2px, transparent 2px 9px),
        rgba(255, 255, 255, 0.04);
    overflow: hidden;
}

.auth-page .sign-in .sign-in__main .auth-captcha__canvas .capcode {
    display: block;
    width: 100% !important;
    max-width: 300px !important;
    height: auto !important;
    margin: 0 auto !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
}

.auth-page .auth-captcha__refresh {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 54px;
    height: 54px;
    padding: 0;
    border: 1px solid rgba(192, 4, 222, 0.4);
    border-radius: 14px;
    background: rgba(192, 4, 222, 0.12);
    cursor: pointer;
    transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.auth-page .sign-in .sign-in__main .auth-captcha__refresh img {
    width: 24px !important;
    height: 24px !important;
    object-fit: contain;
    opacity: 1 !important;
}

.auth-page .auth-captcha__refresh:hover {
    background: #c004de;
    box-shadow: 0 0 22px rgba(192, 4, 222, 0.75);
    transform: rotate(-15deg);
}

.auth-page .auth-captcha input {
    margin-top: 12px;
}

.auth-page .auth-captcha .error {
    display: block;
    margin-top: 6px;
    color: #ff7aa8 !important;
    font-size: 12px;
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

    .auth-page .auth-captcha__canvas {
        padding: 6px 10px;
    }

    .auth-page .auth-captcha__refresh {
        width: 46px;
        height: 46px;
        border-radius: 12px;
    }
}
</style>

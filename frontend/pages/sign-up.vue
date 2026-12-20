<template>
     <title>Sign up</title>
  <div class="auth-page">
    <span class="auth-page__orb auth-page__orb--one" aria-hidden="true"></span>
    <span class="auth-page__orb auth-page__orb--two" aria-hidden="true"></span>

    <section class="sign-in sign-up">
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
                <span class="auth-eyebrow">Create Account</span>
                <h3 class="title">Sign up</h3>
                <p class="fs-14">Create New OCN Account</p>
              </div>

              <div class="auth-loader" v-if="loading">
                <Loader />
              </div>

              <form @submit.prevent="register()">
                <div class="form-group">
                  <label>Email address <span>*</span> </label>
                  <div class="input_bt_group">
                    <input type="text" placeholder="example@gmail.com" class="form-control" v-model="email">
                    <span class="text-danger" v-if="errors.email">{{ errors.email[0] }}</span>
                    <!-- <button class="btn_copy" @click="sendCode" :disabled="buttonDisabled">Send code
                      <span v-if="loading"><span style="color:white">Loading...</span></span>
                    </button> -->
                  </div>

                </div>
                <div class="form-group d-none">
                  <label for="code">OTP Code<span>*</span></label>
                  <input type="text" class="form-control" id="code" placeholder="OTP" v-model="otp">
                  <p class="ms-2" style="font-size: 12px;">Click 'Send Code,' check your email (inbox/spam) for the OTP.
                  </p>
                  <span class="text-danger" v-if="errors.otp">{{ errors.otp[0] }}</span>
                </div>
                <div class="form-group">
                  <label for="newpass">Password<span>*</span></label>
                  <div class="auth-password">
                    <input id="newpass" :type="showPassword ? 'text' : 'password'" name="password"
                      class="form-control auth-password__input" :placeholder="'Create a password'" v-model="password">
                    <button type="button" class="auth-password__toggle"
                      :aria-label="showPassword ? 'Hide password' : 'Show password'" :aria-pressed="showPassword"
                      @click="showPassword = !showPassword">
                      <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                      </svg>
                      <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                          d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                        </path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                      </svg>
                    </button>
                  </div>
                  <span class="text-danger" v-if="errors.password">{{ errors.password[0] }}</span>
                </div>
                <div class="form-group">
                  <label for="repass">Confirm Password<span>*</span></label>
                  <div class="auth-password">
                    <input id="repass" :type="showConfirmPassword ? 'text' : 'password'" name="password"
                      class="form-control auth-password__input" :placeholder="'Confirm password'"
                      v-model="confirmPassword">
                    <button type="button" class="auth-password__toggle"
                      :aria-label="showConfirmPassword ? 'Hide password' : 'Show password'"
                      :aria-pressed="showConfirmPassword" @click="showConfirmPassword = !showConfirmPassword">
                      <svg v-if="!showConfirmPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                      </svg>
                      <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                          d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                        </path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                      </svg>
                    </button>
                  </div>
                  <span class="text-danger" v-if="errors.password_confirmation">{{ errors.password_confirmation[0]
                    }}</span>
                </div>
                <div class="form-group">
                  <label for="inviteCode">Invite code <span>*</span></label>
                  <input type="text" class="form-control" id="inviteCode" :placeholder="'Invite code'" v-model="inviteCode">
                  <span class="text-danger" v-if="errors.inviteCode">{{ errors.inviteCode[0] }}</span>
                </div>
                <div class="form-check auth-check auth-terms">
                  <div class="left">
                    <input type="checkbox" class="form-check-input" :class="{ 'is-invalid': termsError }"
                      id="agreeTerms" ref="termsCheckbox" v-model="agreeTerms" :aria-invalid="!!termsError"
                      aria-describedby="termsError" aria-required="true" @change="termsError = ''">
                    <label class="form-check-label" for="agreeTerms">I agree to the
                      <nuxt-link to="/terms-conditions" target="_blank" rel="noopener" @click.stop>Terms of User</nuxt-link></label>
                  </div>
                  <span id="termsError" class="text-danger" v-if="termsError">{{ termsError }}</span>
                </div>
                <button type="submit" class="btn-action style-1 auth-submit" :disabled="loading">
                  <span>{{ loading ? 'Signing Up...' : 'Sign Up' }}</span>
                </button>
              </form>

            </div>

            <p class="bottom">Already have an account? <nuxt-link to="/sign-in">Sign in</nuxt-link></p>
          </div>
        </div>
      </div>
    </section>
  </div>

</template>



<script setup>
import { ref, watch, onMounted, nextTick } from "vue";
import { useUserStore } from '~~/stores/user';
import axios from "axios";
import Swal from "sweetalert2";

const router = useRouter();
const userStore = useUserStore()
const errors = ref({});

const loading = ref(false)
let email = ref('');
let name = ref('');
let password = ref(null);
let inviteCode = ref(null);
let confirmPassword = ref(null);
let otp = ref(null)

const showPassword = ref(false);
const showConfirmPassword = ref(false);
const agreeTerms = ref(false);
const termsError = ref('');
const termsCheckbox = ref(null);

const passwordFieldType = ref('password');
const confirmPasswordFieldType = ref('password');

const checkEmail = async () => {
  try {
    loading.value = true;

    //console.log("====" + email.value);
    const response = await axios.post('/sendEmail', {
      email: email.value // Send the email value in the request body
    });
    console.log("Send Code: " + response.data);
    //productdata.value = response.data.data;

    Swal.fire({
      position: "top-end",
      icon: "success",
      title: 'Email sent successfully! Please check your email or spam folder for the OTP.',
      showConfirmButton: false,
      timer: 3000
    });



  } catch (error) {
    if (error.response && error.response.status === 422) {
      errors.value = error.response.data.errors;
    } else {
      // Handle other types of errors here
      console.error('An error occurred:', error);
    }
  }
};

const buttonDisabled = ref(false); // Initially, button is enabled

async function sendCode() {
  if (!buttonDisabled.value) { // Check if button is not disabled
    try {
      loading.value = true; // Show loader
      buttonDisabled.value = true; // Disable the button to prevent double-clicking
      // Your asynchronous operation (e.g., axios request)
      await checkEmail(); // Assuming checkEmail is an asynchronous function
    } finally {
      loading.value = false; // Hide loader
      buttonDisabled.value = false; // Re-enable the button after operation completes or fails
    }
  }
}

const register = async () => {
  if (!agreeTerms.value) {
    termsError.value = 'Please agree to the Terms of User before creating your account.';
    await nextTick();
    termsCheckbox.value?.focus();
    return;
  }
  termsError.value = '';
  loading.value = true;
  try {
    await userStore.register(
      name.value,
      email.value,
     // otp.value,
      inviteCode.value,
      password.value,
      confirmPassword.value
    )
    router.push('/sign-in')
  } catch (error) {
    //console.log(error)
    errors.value = error.response.data.errors
  } finally {
    loading.value = false; // Hide loader

  }

}

</script>

<style scoped>
/* ============================================================
   Sign-up / auth screen — OceanTradeAI theme (#C004DE)
   Mirrors sign-in.vue. !important is used only where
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

/* ---------- Loader ---------- */
.auth-page .auth-loader {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 8px;
}

/* ---------- Form ---------- */
.auth-page .sign-in .sign-in__main form {
    position: relative;
    z-index: 1;
    margin-top: 26px;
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
    -webkit-text-fill-color: #ffffff;
    caret-color: #ffffff;
}

.auth-page .sign-in .sign-in__main .text-danger {
    display: block;
    margin-top: 6px;
    color: #ff7aa8 !important;
    font-size: 12px;
    line-height: 1.4;
}

/* ---------- Password fields with show/hide toggle ---------- */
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

/* ---------- Terms checkbox row ---------- */
.auth-page .sign-in .sign-in__main form .auth-terms {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-start;
    margin: 4px 0 0;
    padding-left: 0;
}

.auth-page .auth-terms .left {
    display: flex;
    align-items: center;
    gap: 10px;
    height: auto !important;
}

/* Custom checkbox (app.css forces 13px, so every metric is pinned) */
.auth-page .auth-terms .form-check-input {
    position: relative;
    flex: 0 0 auto;
    width: 20px !important;
    height: 20px !important;
    min-width: 20px;
    margin: 0 !important;
    padding: 0 !important;
    border: 1.5px solid rgba(255, 255, 255, 0.32) !important;
    border-radius: 7px !important;
    background-color: rgba(255, 255, 255, 0.05) !important;
    box-shadow: none !important;
    cursor: pointer;
    -webkit-appearance: none;
    appearance: none;
    transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.auth-page .auth-terms .form-check-input:hover {
    border-color: rgba(192, 4, 222, 0.75) !important;
}

.auth-page .auth-terms .form-check-input:checked {
    border-color: #c004de !important;
    background: linear-gradient(135deg, #f54097 0%, #c004de 100%) !important;
    box-shadow: 0 0 14px rgba(192, 4, 222, 0.5) !important;
}

/* the tick mark */
.auth-page .auth-terms .form-check-input::after {
    content: "";
    position: absolute;
    top: 1px;
    left: 6px;
    width: 5px;
    height: 10px;
    border: solid #ffffff;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg) scale(0);
    opacity: 0;
    transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.15s ease;
}

.auth-page .auth-terms .form-check-input:checked::after {
    transform: rotate(45deg) scale(1);
    opacity: 1;
}

.auth-page .auth-terms .form-check-input:focus-visible {
    outline: none !important;
    box-shadow: 0 0 0 4px rgba(192, 4, 222, 0.28) !important;
}

.auth-page .auth-terms .form-check-input.is-invalid {
    border-color: #ff5db8 !important;
    box-shadow: 0 0 0 3px rgba(255, 93, 184, 0.18) !important;
    animation: auth-terms-shake 0.4s ease;
}

@keyframes auth-terms-shake {
    0%, 100% { transform: translateX(0); }
    20% { transform: translateX(-4px); }
    40% { transform: translateX(4px); }
    60% { transform: translateX(-3px); }
    80% { transform: translateX(2px); }
}

.auth-page .auth-terms .text-danger {
    margin-top: 8px;
    margin-left: 30px;
    color: #ff7aa8 !important;
    font-size: 12px;
    line-height: 1.4;
}

.auth-page .sign-in.sign-up .sign-in__main .auth-terms .form-check-label {
    color: #c9b6d8 !important;
    font-size: 13px !important;
    line-height: 1.4;
    margin: 0;
    cursor: pointer;
}

.auth-page .sign-in.sign-up .sign-in__main .auth-terms .form-check-label a {
    color: #e37bff !important;
    font-weight: 600;
    transition: color 0.3s ease, text-shadow 0.3s ease;
}

.auth-page .sign-in.sign-up .sign-in__main .auth-terms .form-check-label a:hover {
    color: #ffffff !important;
    text-shadow: 0 0 14px rgba(192, 4, 222, 0.85);
}

/* ---------- Submit ---------- */
.auth-page .sign-in .sign-in__main form .auth-submit.btn-action.style-1 {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 100%;
    min-height: 0 !important;
    margin: 22px 0 0 !important;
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

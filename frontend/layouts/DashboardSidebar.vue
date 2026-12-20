<template>

  <!-- MAGIC CURSOR -->
  <div class="mouse-cursor cursor-outer"></div>
  <div class="mouse-cursor cursor-inner"></div>
  <!-- /MAGIC CURSOR -->

  <div class="btn d-lg-none dashboard-toggle" role="button" :aria-label="'Toggle navigation'">
    <svg class="toggle-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
      stroke-linecap="round" aria-hidden="true">
      <path d="M3 6h18M3 12h18M3 18h18"></path>
    </svg>
  </div>

  <nav class="dashboard__sidebar ">
    <div class="sidebar__logo">
      <nuxt-link to="/"><img src="/assets/images/logo.png" alt="OceanTradeAI"></nuxt-link>
    </div>
    <ul class="sidebar__menu">
      <!-- Your menu items here -->
      <!-- <li class="active">
        <nuxt-link to="/dashboard/wallet">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="3" width="7" height="9" rx="1.5"></rect>
            <rect x="14" y="3" width="7" height="5" rx="1.5"></rect>
            <rect x="14" y="12" width="7" height="9" rx="1.5"></rect>
            <rect x="3" y="16" width="7" height="5" rx="1.5"></rect>
          </svg>
          Dashboard
        </nuxt-link>
      </li> -->
      <li>
        <nuxt-link to="/dashboard/mining">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4.6 8.6a8 8 0 0 1 10.8 0l-2.2 2.2a5 5 0 0 0-6.4 0z"></path>
            <path d="m14 4 6 6"></path>
            <path d="M3 21l7.5-7.5"></path>
          </svg>
          Mining
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/pricing">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <path d="M14 2v6h6"></path>
            <path d="M12 11v6"></path>
            <path d="M14.5 12.6a2 2 0 0 0-2-1.2c-1.2 0-2 .7-2 1.7 0 2.6 4 1.4 4 4 0 1-.9 1.7-2 1.7a2 2 0 0 1-2-1.2"></path>
          </svg>
          Pricing
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/affiliate">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
          Affiliate
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/trading">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 3v18h18"></path>
            <path d="m7 15 4-5 3 3 5-7"></path>
          </svg>
          Trading AI
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/wallet">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v1"></path>
            <rect x="3" y="7" width="18" height="13" rx="2.5"></rect>
            <path d="M16 13.5h2"></path>
          </svg>
          Wallet
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/payment">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="2" y="5" width="20" height="14" rx="3"></rect>
            <path d="M2 10h20"></path>
            <path d="M6 15h4"></path>
          </svg>
          Payment
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/rewardcenter">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="8" width="18" height="13" rx="2"></rect>
            <path d="M3 12h18"></path>
            <path d="M12 8v13"></path>
            <path d="M12 8S10.5 3 8 3a2.5 2.5 0 0 0 0 5"></path>
            <path d="M12 8s1.5-5 4-5a2.5 2.5 0 0 1 0 5"></path>
          </svg>
          Reward Center
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/dashboard/loancenter">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
            <circle cx="12" cy="12" r="2.5"></circle>
            <path d="M6 12h.01M18 12h.01"></path>
          </svg>
          Loan
        </nuxt-link>
      </li>


      <!-- <li><nuxt-link to="/dashboard/expense"><span class="fa-solid fa-money-bill-transfer"></span>Expense</nuxt-link></li> -->
      <li v-if="isLoggedIn">
        <a href="#" class="feat-btn">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
            <circle cx="8" cy="11" r="2"></circle>
            <path d="M5 16c.7-1.6 1.7-2.4 3-2.4s2.3.8 3 2.4"></path>
            <path d="M14 10h5M14 14h5"></path>
          </svg>
          Account
          <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true">
            <path d="m6 9 6 6 6-6"></path>
          </svg>
        </a>
        <ul class="feat-show">
          <li><nuxt-link to="/dashboard/profile">Personal Details</nuxt-link></li>
          <li><nuxt-link to="/dashboard/security">Security</nuxt-link></li>
          <li><nuxt-link to="/dashboard/kyc">KYC</nuxt-link></li>
        </ul>
      </li>
      <li>
        <nuxt-link to="/about-us">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 21V4"></path>
            <path d="M4 5c4-2 8 2 12 0v9c-4 2-8-2-12 0z"></path>
          </svg>
          About Us
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/white-paper">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <path d="M14 2v6h6"></path>
            <path d="M8 13h8M8 17h5"></path>
          </svg>
          White Paper
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/terms-conditions">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <path d="M14 2v6h6"></path>
            <path d="m8.5 15 2 2 4-4"></path>
          </svg>
          Terms &amp; Conditions
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/faq">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M9.2 9a3 3 0 0 1 5.8 1c0 2-3 2-3 4"></path>
            <path d="M12 18h.01"></path>
          </svg>
          FAQs
        </nuxt-link>
      </li>
      <li>
        <nuxt-link to="/privacy-policy">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 22s8-3.5 8-9V5l-8-3-8 3v8c0 5.5 8 9 8 9z"></path>
            <path d="m9 12 2 2 4-4"></path>
          </svg>
          Privacy Policy
        </nuxt-link>
      </li>
      <li v-if="isLoggedIn">
        <a href="#" @click.prevent="askLogout">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <path d="m16 17 5-5-5-5"></path>
            <path d="M21 12H9"></path>
          </svg>
          Logout
        </a>
      </li>
      <li v-else>
        <nuxt-link to="/sign-in">
          <svg class="menu-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <path d="m10 17 5-5-5-5"></path>
            <path d="M15 12H3"></path>
          </svg>
          Login
        </nuxt-link>
      </li>
      <!-- Other menu items -->
    </ul>
    <div class="bottom">
      <ul class="list-social">
        <li><span class="icon-twitter"></span></li>
        <li><span class="icon-facebook"></span></li>
        <li><span class="icon-place"></span></li>
        <li><span class="icon-youtobe"></span></li>
        <li><span class="icon-tiktok"></span></li>
      </ul>
      <p class="fs-14">© 2026 Ocean Trade. All rights reserved.</p>
    </div>


  </nav>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import jQuery from 'jquery'
import { useUserStore } from '~~/stores/user'
import { storeToRefs } from 'pinia';
// global iOS style alert library (~/composables/useIosAlert.js)
import { iosConfirm } from '~/composables/useIosAlert';
const userStore = useUserStore();
const { isLoggedIn } = storeToRefs(userStore)

// Logout confirmation — the same iOS alert used everywhere else in the app
const askLogout = async () => {
	const confirmed = await iosConfirm({
		type: 'primary',
		title: 'Log Out',
		text: 'Are you sure you want to log out?',
		confirmText: 'Yes',
		cancelText: 'No',
		iconHtml:
			'<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" ' +
			'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
			'<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>' +
			'<path d="m16 17 5-5-5-5"></path>' +
			'<path d="M21 12H9"></path></svg>',
	})
	if (confirmed) {
		await logout()
	}
}

const logout = async () => {
	const router = useRouter(); // Get the router object
	try {
		await userStore.logout();
		localStorage.removeItem('token');
		router.push('/'); // Redirect to the root route
		return;
	} catch (error) {
		console.error(error);
	}
};




onMounted(() => {
  //Add sidebar toggle 
  $(document).ready(function () {
    $('.btn').click(function () {
      $(this).toggleClass("click");
      $('.dashboard__sidebar').toggleClass("show");
      $('.dashboard').toggleClass("show");
    });

    // Dropdown functionality for .feat-btn
    $('.feat-btn').click(function () {
      $(this).next('.feat-show').toggleClass('show');
    });

    $('.sidebar__menu li').click(function () {
      $(this).addClass("active").siblings().removeClass("active");
    });

    var url = window.location.pathname;
    var urlRegExp = new RegExp(url.replace(/\/$/, '') + "$");

    $('.sidebar__menu a').each(function () {
      if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
        $(this).addClass('active');
      }
    });
  });



  //END 
  // Use jQuery within the component

});
</script>

<style scoped>
.feat-show {
  display: none;
  /* Initially hide the dropdown */
}

.feat-show.show {
  display: block;
  /* Show the dropdown when the .show class is added */
}

/* ============================================================
   Sidebar — OceanTradeAI magenta theme
   ============================================================ */
.dashboard__sidebar {
  background:
    radial-gradient(120% 60% at 0% 0%, rgba(192, 4, 222, 0.18), transparent 62%),
    radial-gradient(90% 45% at 0% 100%, rgba(63, 38, 217, 0.16), transparent 60%),
    linear-gradient(180deg, #1b0a24 0%, #120914 52%, #0a050e 100%);
  border-right: 1px solid rgba(192, 4, 222, 0.18);
  box-shadow:
    14px 0 60px rgba(0, 0, 0, 0.55),
    0 0 44px rgba(192, 4, 222, 0.08);
}

/* ---------- Logo ---------- */
.dashboard__sidebar .sidebar__logo img {
  height: 38px;
  width: auto;
  filter: drop-shadow(0 0 16px rgba(192, 4, 222, 0.45));
}

/* ---------- Menu links ---------- */
.dashboard__sidebar .sidebar__menu li a {
  position: relative;
  width: calc(100% - 20px);
  margin: 2px 10px;
  padding: 10px 12px;
  border: 1px solid transparent;
  border-radius: 12px;
  color: #cbbcd9;
  transition:
    color 0.25s ease,
    background 0.25s ease,
    border-color 0.25s ease,
    box-shadow 0.25s ease,
    transform 0.25s ease;
}

.dashboard__sidebar .sidebar__menu li a:hover {
  color: #ffffff;
  background: linear-gradient(96deg, rgba(192, 4, 222, 0.2) 0%, rgba(63, 38, 217, 0.12) 100%);
  border-color: rgba(192, 4, 222, 0.28);
  box-shadow: 0 10px 24px -16px rgba(192, 4, 222, 0.95);
  transform: translateX(2px);
}

.dashboard__sidebar .sidebar__menu li a.active {
  color: #ffffff;
  background: linear-gradient(96deg, rgba(192, 4, 222, 0.32) 0%, rgba(63, 38, 217, 0.16) 100%);
  border-color: rgba(192, 4, 222, 0.45);
  box-shadow:
    0 12px 28px -18px rgba(192, 4, 222, 1),
    inset 0 1px 0 rgba(255, 255, 255, 0.06);
}

.dashboard__sidebar .sidebar__menu li a.active::before {
  content: "";
  position: absolute;
  top: 50%;
  left: 0;
  width: 3px;
  height: 60%;
  border-radius: 99px;
  transform: translateY(-50%);
  background: linear-gradient(180deg, #f54097 0%, #c004de 100%);
  box-shadow: 0 0 12px rgba(192, 4, 222, 0.9);
}

/* ---------- SVG icons ---------- */
.dashboard__sidebar .sidebar__menu .menu-icon {
  flex: 0 0 auto;
  width: 20px;
  height: 20px;
  margin-right: 12px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
  color: #b49cc6;
  transition: color 0.25s ease, filter 0.25s ease, transform 0.25s ease;
}

.dashboard__sidebar .sidebar__menu li a:hover .menu-icon {
  color: #f07bff;
  filter: drop-shadow(0 0 8px rgba(192, 4, 222, 0.8));
  transform: scale(1.05);
}

.dashboard__sidebar .sidebar__menu li a.active .menu-icon {
  color: #f07bff;
  filter: drop-shadow(0 0 10px rgba(192, 4, 222, 0.95));
}

/* ---------- Account chevron ---------- */
.dashboard__sidebar .sidebar__menu li a.feat-btn::after {
  content: none;
}

.dashboard__sidebar .sidebar__menu .menu-chevron {
  flex: 0 0 auto;
  width: 16px;
  height: 16px;
  margin-left: auto;
  fill: none;
  stroke: currentColor;
  stroke-width: 2;
  stroke-linecap: round;
  stroke-linejoin: round;
  color: #b49cc6;
  transition: transform 0.3s ease, color 0.25s ease;
}

.dashboard__sidebar .sidebar__menu li a.feat-btn:has(+ .feat-show.show) .menu-chevron {
  transform: rotate(180deg);
  color: #f07bff;
}

/* ---------- Submenu ---------- */
.dashboard__sidebar .sidebar__menu li ul {
  margin-top: 4px;
}

.dashboard__sidebar .sidebar__menu li ul li {
  line-height: 22px;
  margin-bottom: 2px;
}

.dashboard__sidebar .sidebar__menu li ul li a {
  width: calc(100% - 20px);
  margin: 0 10px;
  padding: 7px 12px 7px 46px;
  line-height: 22px;
  border-radius: 10px;
  color: #a593b5;
  font-size: 14px;
  background: transparent !important;
}

.dashboard__sidebar .sidebar__menu li ul li a::before {
  display: none;
}

.dashboard__sidebar .sidebar__menu li ul li a:hover {
  color: #e9bbff;
  background: rgba(192, 4, 222, 0.12) !important;
}

/* ---------- Scrollbar ---------- */
.dashboard__sidebar .sidebar__menu::-webkit-scrollbar {
  width: 4px;
  background: transparent;
}

.dashboard__sidebar .sidebar__menu::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #f54097 0%, #c004de 100%);
  border-radius: 99px;
}

/* ---------- Bottom panel ---------- */
.dashboard__sidebar .bottom {
  background: linear-gradient(180deg, rgba(10, 5, 14, 0) 0%, rgba(10, 5, 14, 0.94) 30%);
  border-top: 1px solid rgba(192, 4, 222, 0.16);
  padding-top: 4px;
}

.dashboard__sidebar .bottom .list-social li {
  background: rgba(192, 4, 222, 0.14);
  border: 1px solid rgba(192, 4, 222, 0.28);
  border-radius: 10px;
  transition: background 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
}

.dashboard__sidebar .bottom .list-social li span {
  color: #e9bbff;
  transition: color 0.25s ease;
}

.dashboard__sidebar .bottom .list-social li:hover {
  background: #c004de;
  box-shadow: 0 0 20px rgba(192, 4, 222, 0.75);
  transform: translateY(-2px);
}

.dashboard__sidebar .bottom .list-social li:hover span {
  color: #ffffff;
}

.dashboard__sidebar .bottom p {
  color: #9d8bab;
}

/* ---------- Mobile toggle ---------- */
.dashboard-toggle {
  background: linear-gradient(135deg, #c004de 0%, #3f26d9 100%) !important;
  border-color: rgba(192, 4, 222, 0.45) !important;
  box-shadow: 0 8px 20px -12px rgba(192, 4, 222, 0.9);
}

.dashboard-toggle .toggle-icon {
  width: 20px;
  height: 20px;
  color: #ffffff;
  vertical-align: middle;
}
</style>

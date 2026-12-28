<template>
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <router-link to="/admin/dashboard" class="brand-link">
      <span class="brand-text font-weight-light">OceanTradeAI</span>
    </router-link>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <!-- <center>
       ==={{ isActive }}===
      </center> -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li v-for="(menuItem, index) in menuItems" :key="index"
            :class="{ 'nav-item': true, 'menu-open': !!menuItem.children }">
            <router-link :to="menuItem.route ? menuItem.route : '#'"
              :class="['nav-link', { active: isItemActive(menuItem) }]">
              <i :class="'nav-icon fas ' + menuItem.icon"></i>
              <p>
                {{ $t(menuItem.label) }}
                <i v-if="menuItem.children" class="right fas fa-angle-down"></i>
              </p>
            </router-link>

            <ul v-if="menuItem.children" class="nav nav-treeview">
              <li v-for="(childItem, childIndex) in menuItem.children" :key="childIndex" class="nav-item">
                <router-link :to="childItem.route" :class="['nav-link', { active: route.path === childItem.route }]">
                  <p>{{ $t(childItem.label) }}</p>
                </router-link>
              </li>
            </ul>
          </li>
        </ul>
      </nav>

      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";
const router = useRouter();
const route = useRoute();
const isItemActive = (item) =>
  item.route
    ? route.path === item.route
    : (item.children || []).some((child) => route.path === child.route);
const isActive = ref(null);
//const userStatusIsAdmin = computed(() => userStore.status === 1);
const fetchData = async () => {
  try {
    const response = await axios.post(`/auth/me`);
    console.log("====" + response.data.status);
    isActive.value = response.data.status;
  } catch (error) {
    console.log("--------------------" + error);
    // Handle error
  } finally {
  }
};
onMounted(async () => {
  fetchData();
});
const menuItems = ref([
  {
    label: "menu.dashboard",
    icon: "fa-home",
    badge: "New",
    open: false,
    route: "/admin/dashboard",
    children: null,
  },
  {
    label: "menu.profile",
    icon: "fa-th",
    badge: "New",
    open: false,
    route: "/user/my-profile",
    children: null,
  },
  {
    label: "menu.userManagement",
    icon: "nav-icon fas fa-users",
    badge: "6",
    open: false,
    route: null,
    children: [
      //{ label: 'Partners Downline', icon: 'fa-circle', route: '/usermanagement/store-management' },
      { label: "menu.superAdminList", icon: "fa-circle", route: "/usermanagement/superadmin-list", },
      { label: "menu.agentList", icon: "fa-circle", route: "/usermanagement/agent-list", },
      { label: "menu.userList", icon: "fa-circle", route: "/usermanagement/userlist", },
      { label: 'menu.affiliate', icon: 'fa-circle', route: '/usermanagement/affiliate' },


    ],
  },

  {
    label: 'menu.tradingManagement',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
      { label: "menu.tradeList", icon: "fa-circle", route: "/walletmanagement/trade-request-management", },
      { label: 'menu.marketList', icon: 'fa-circle', route: '/trading/category-list' },
      { label: 'menu.pairsList', icon: 'fa-circle', route: '/trading/subcategory-list' },
      { label: 'menu.durationList', icon: 'fa-circle', route: '/trading/duration-list' },

    ]
  },

  {
    label: 'menu.loanManagement',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
      { label: 'menu.loanSetup', icon: 'fa-circle', route: '/setting/loan/loan-list' },
      { label: "menu.loanList", icon: "fa-circle", route: "/walletmanagement/loan-management", },
      { label: "menu.payment", icon: "fa-circle", route: "/walletmanagement/pay-loan-return-management", },
    ]
  },

  {
    label: 'menu.rewardManagement',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
      { label: 'menu.rewardSetup', icon: 'fa-circle', route: '/setting/reward/rewardcenter-list' },
      { label: "menu.rewardList", icon: "fa-circle", route: "/walletmanagement/reward-center-management", },

    ]
  },


  {
    label: 'menu.miningManagement',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
      { label: "menu.machineSetup", icon: "fa-circle", route: "/setting/mining-category-list", },
      { label: "menu.rentalList", icon: "fa-circle", route: "/setting/mining-rental-list", },
      { label: "menu.miningCycleHistory", icon: "fa-circle", route: "/setting/mining-cycle-list", },
      { label: "menu.miningDuration", icon: "fa-circle", route: "/setting/duration/mining-duration-list", },
      { label: "menu.miningList", icon: "fa-circle", route: "/walletmanagement/mining-management", },
      { label: "menu.boostMiningSetup", icon: "fa-circle", route: "/setting/boost/boostMiningSetupList" },
      //    { label: "Boost Bot Setup", icon: "fa-circle", route: "/setting/boost/boostBotList" },

    ]
  },

  //new menu
  {
    label: "menu.systemSettings",
    icon: "nav-icon fas fa-cog",
    badge: "6",
    open: false,
    route: null,
    children: [
      // { label: 'Reward Center List', icon: 'fa-circle', route: '/setting/reward/rewardcenter-list' },

      { label: "menu.globalWalletAddress", icon: "fa-circle", route: "/setting/wallet/globalwalletAddressList" },
      { label: "menu.realTimeWalletTracking", icon: "fa-circle", route: "/setting/wallet/realtimewalletTracking" },
      { label: "menu.notification", icon: "fa-circle", route: "/setting/notificationlist" },
      { label: "menu.preSetting", icon: "fa-circle", route: "/setting/presetting" },

      { label: "menu.communityList", icon: "fa-circle", route: "/setting/community/list", },
      { label: "menu.affiliateSetup", icon: "fa-circle", route: "/setting/affiliate/affiliate-setup-list", },
    ],
  },
  {
    label: "menu.paymentManagement",
    icon: "nav-icon fas fa-cog",
    badge: "66",
    open: false,
    route: null,
    children: [
      { label: "menu.depositRequest", icon: "fa-circle", route: "/walletmanagement/deposit-management", },
      { label: "menu.payLoanReturn", icon: "fa-circle", route: "/walletmanagement/pay-loan-return-management", },

    ],
  },

  {
    label: "menu.walletManagement",
    icon: "nav-icon fas fa-cog",
    badge: "6",
    open: false,
    route: null,
    children: [

      { label: "menu.withdrawalRequest", icon: "fa-circle", route: "/walletmanagement/withdrawal-management", },
      //    { label: "Reward center Request", icon: "fa-circle", route: "/walletmanagement/reward-center-management", },
      { label: "menu.allUserWithAddress", icon: "fa-circle", route: "/walletmanagement/withdrawal-address", },
      { label: "menu.manualAdjustmentReport", icon: "fa-circle", route: "/walletmanagement/manual-adjustment-report", },
      { label: "menu.createManualAdjustment", icon: "fa-circle", route: "/walletmanagement/manual-adjustment", },
    ],
  },

  {
    label: 'menu.postManagement',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
      { label: 'menu.addPost', icon: 'fa-circle', route: '/post/add' },
      { label: 'menu.postList', icon: 'fa-circle', route: '/post/list' },
      { label: 'menu.sliderManagement', icon: 'fa-circle', route: '/slider/slider' },

    ]
  },
]);

const toggleMenu = (item) => {
  item.open = !item.open;
};
</script>
<style>
body:not(.layout-fixed) .main-sidebar {
  min-height: 100vh;
  position: fixed;
}

/* Let the sidebar menu scroll when it is taller than the screen */
.sidebar {
  height: calc(100% - 3.5rem);
  overflow-y: auto;
}

.sidebar .nav-sidebar {
  margin-bottom: 1rem;
}

/* 15px text for every menu item, main and sub items */
.main-sidebar .nav-sidebar .nav-link,
.main-sidebar .nav-sidebar .nav-link p {
  font-size: 15px !important;
}

/* Menu icons follow the larger text */
.main-sidebar .nav-sidebar .nav-icon {
  font-size: 16px !important;
}

/* Brand logo matches the menu size */
.main-sidebar .brand-text {
  font-size: 15px !important;
}

/* Every sub menu stays open, so the full menu is always visible */
.main-sidebar .nav-sidebar .nav-treeview {
  display: block;
}

.disabled {
  pointer-events: none;
  color: #ccc;
}
</style>
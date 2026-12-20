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
            <router-link :to="menuItem.route ? menuItem.route : '#'" :class="['nav-link', { active: isItemActive(menuItem) }]">
              <i :class="'nav-icon fas ' + menuItem.icon"></i>
              <p>
                {{ menuItem.label }}
                <i v-if="menuItem.children" class="right fas fa-angle-down"></i>
              </p>
            </router-link>

            <ul v-if="menuItem.children" class="nav nav-treeview">
              <li v-for="(childItem, childIndex) in menuItem.children" :key="childIndex" class="nav-item">
                <router-link :to="childItem.route" :class="['nav-link', { active: route.path === childItem.route }]">
                  <p>{{ childItem.label }}</p>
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
    label: "Dashboard",
    icon: "fa-home",
    badge: "New",
    open: false,
    route: "/admin/dashboard",
    children: null,
  },
  {
    label: "Profile",
    icon: "fa-th",
    badge: "New",
    open: false,
    route: "/user/my-profile",
    children: null,
  },
  {
    label: "User Management",
    icon: "nav-icon fas fa-users",
    badge: "6",
    open: false,
    route: null,
    children: [
      //{ label: 'Partners Downline', icon: 'fa-circle', route: '/usermanagement/store-management' },
      { label: "Super Admin list", icon: "fa-circle", route: "/usermanagement/superadmin-list",},
      { label: "User list", icon: "fa-circle", route: "/usermanagement/userlist", },
        { label: "Agent list", icon: "fa-circle", route: "/usermanagement/agent-list", },
      { label: 'Affiliate ', icon: 'fa-circle', route: '/usermanagement/affiliate' },
      // {
      //   label: "Admin list",
      //   icon: "fa-circle",
      //   route: "/usermanagement/admin-list",
      // },
      
      //{ label: 'Order History', icon: 'fa-circle', route: '/usermanagement/order-management' },
      //{ label: 'Bulk Order Status ', icon: 'fa-circle', route: '/usermanagement/bulk-order-status' },
      //{ label: 'Create Bulk Order ', icon: 'fa-circle', route: '/usermanagement/bulk-order' },
      //{ label: 'Manual dispatch', icon: 'fa-circle', route: '#'},
      
    ],
  },
  
  {
    label: 'Trading Management',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
    { label: "Trade Request", icon: "fa-circle", route: "/walletmanagement/trade-request-management", },
      { label: 'Category List', icon: 'fa-circle', route: '/trading/category-list' },
      { label: 'Sub Category List', icon: 'fa-circle', route: '/trading/subcategory-list' },
      { label: 'Duration List', icon: 'fa-circle', route: '/trading/duration-list' },

    ]
  },

  {
    label: 'Post Management',
    icon: 'fa-folder',
    badge: '',
    open: false,
    route: null,
    children: [
      { label: 'Add Post', icon: 'fa-circle', route: '/post/add' },
      { label: 'Post List', icon: 'fa-circle', route: '/post/list' },

    ]
  },
  

  {
    label: "Affiliate Setup",
    icon: "fa-user-friends",
    badge: "",
    open: false,
    route: "/setting/affiliate/affiliate-setup-list",
    children: null,
  },

  //new menu
  {
    label: "System settings",
    icon: "nav-icon fas fa-cog",
    badge: "6",
    open: false,
    route: null,
    children: [
    { label: 'Loan List', icon: 'fa-circle', route: '/setting/loan/loan-list' },
    { label: 'Reward Center List', icon: 'fa-circle', route: '/setting/reward/rewardcenter-list' },
    { label: "Boost Mining Setup", icon: "fa-circle", route: "/setting/boost/boostMiningSetupList" },
    { label: "Boost Bot Setup", icon: "fa-circle", route: "/setting/boost/boostBotList" },
    { label: "Global Wallet Address", icon: "fa-circle", route: "/setting/wallet/globalwalletAddressList" },
    { label: "Real Time Wallet Tracking", icon: "fa-circle", route: "/setting/wallet/realtimewalletTracking" },
    { label: "Notification", icon: "fa-circle", route: "/setting/notificationlist" },
    { label: "Pre-Setting", icon: "fa-circle", route: "/setting/presetting" },
    { label: "Mining Category", icon: "fa-circle", route: "/setting/mining-category-list", },
    { label: "Mining Duration", icon: "fa-circle", route: "/setting/duration/mining-duration-list",},
    { label: "Community List", icon: "fa-circle", route: "/setting/community/list", },
      //{ label: "Sliders", icon: "fa-circle", route: "/slider/list" },
      //{ label: 'System Configaration', icon: 'fa-circle', route: '#' },
      //{ label: 'Store Information', icon: 'fa-circle', route: '#' }
    ],
  },

  // {
  //   label: "Product management",
  //   icon: "nav-icon fas fa-cog",
  //   badge: "6",
  //   open: false,
  //   route: null,
  //   children: [
  //     {
  //       label: "Categories",
  //       icon: "fa-circle",
  //       route: "/productmanagement/categorylist",
  //     },
  //     {
  //       label: "Products Management",
  //       icon: "fa-circle",
  //       route: "/productmanagement/productlist",
  //     },
  //   ],
  // },

  {
    label: "Wallet Management",
    icon: "nav-icon fas fa-cog",
    badge: "6",
    open: false,
    route: null,
    children: [
    { label: "Deposit Request ", icon: "fa-circle", route: "/walletmanagement/deposit-management", },
    { label: "Withdrawal Request", icon: "fa-circle", route: "/walletmanagement/withdrawal-management", },
    { label: "Reward center Request", icon: "fa-circle", route: "/walletmanagement/reward-center-management", },
    { label: "Loan Request", icon: "fa-circle", route: "/walletmanagement/loan-management", },
    { label: "Pay (Loan Return)", icon: "fa-circle", route: "/walletmanagement/pay-loan-return-management", },

    { label: "All User with Address", icon: "fa-circle", route: "/walletmanagement/withdrawal-address", },
      // { label: 'Wallet', icon: 'fa-circle', route: '/walletmanagement/wallet' },
      // { label: 'Transection report', icon: 'fa-circle', route: '/walletmanagement/transection' },
      // { label: 'Recharge report', icon: 'fa-circle', route: '/walletmanagement/recharge-report' },
   { label: "Manual Adjustment report", icon: "fa-circle", route: "/walletmanagement/manual-adjustment-report", },
   { label: "Create Manual adjustment", icon: "fa-circle", route: "/walletmanagement/manual-adjustment",},
      // {
      //   label: "User wallet",
      //   icon: "fa-circle",
      //   route: "/walletmanagement/user-wallet",
      // },
      
      // { label: 'Account details ', icon: 'fa-circle', route: '/walletmanagement/account-details' },
    ],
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
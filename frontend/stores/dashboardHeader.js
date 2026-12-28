import { defineStore } from "pinia";
import axios from "axios";

export const useDashboardHeaderStore = defineStore("dashboardHeader", {
  state: () => ({
    usdtAmount: 0,
    showocntoken: 0,
    curentPrice: 0,
    loanBalance: 0,
    notifCount: 0,
    loading: true,
  }),
  getters: {
    loanDisplay: (state) => {
      const value = Number(state.loanBalance);
      return Number.isFinite(value) ? value.toFixed(2) : "0.00";
    },
  },
  actions: {
    async load() {
      this.loading = true;

      const safeGet = (url, config) =>
        axios.get(url, config).catch((error) => {
          console.error(`Error fetching ${url}:`, error);
          return null;
        });

      await Promise.all([
        safeGet("/deposit/getDepositfetchdata", {
          params: {
            trxId: "",
            frmDate: "",
            toDate: "",
          },
        }).then((response) => {
          if (!response) return;
          this.usdtAmount = response.data.depositAmount;
        }),
        safeGet("/trading/getToken").then((response) => {
          if (!response) return;
          // Mirror wallet.vue: use the raw ocntoken value returned by the API.
          this.showocntoken = response.data?.ocntoken;
        }),
        safeGet("/trading/getCurrentPrice").then((response) => {
          if (!response) return;
          const value = Number(response.data?.current_price);
          if (Number.isFinite(value)) this.curentPrice = value;
        }),
        safeGet("/loan/userWiseLoanCheck").then((response) => {
          if (!response) return;
          const value = Number(response.data?.loanBalance);
          this.loanBalance = Number.isFinite(value) ? value : 0;
        }),
        safeGet("/user/allNotification").then((response) => {
          if (!response) return;
          const data = response.data || {};
          this.notifCount = data.count ?? (data.notification || []).length ?? 0;
        }),
      ]);

      this.loading = false;
    },
  },
});
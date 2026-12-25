import { defineStore } from "pinia";
import axios from "axios";

// Header data changes slowly, so reuse it across dashboard page navigations
// for a short time instead of calling all five endpoints on every mount.
const CACHE_TTL = 30 * 1000;

// Shared in-flight promise so concurrent header mounts share one request set.
let inFlightPromise = null;

export const useDashboardHeaderStore = defineStore("dashboardHeader", {
  state: () => ({
    usdtAmount: 0,
    showocntoken: 0,
    curentPrice: 0,
    loanBalance: 0,
    notifCount: 0,
    lastFetchedAt: 0,
    loading: false,
  }),
  getters: {
    loanDisplay: (state) => {
      const value = Number(state.loanBalance);
      return Number.isFinite(value) ? value.toFixed(2) : "0.00";
    },
  },
  actions: {
    async load(force = false) {
      const isFresh =
        this.lastFetchedAt > 0 &&
        Date.now() - this.lastFetchedAt < CACHE_TTL;

      if (!force && isFresh) return;
      if (inFlightPromise) return inFlightPromise;

      this.loading = true;

      const safeGet = (url, config) =>
        axios.get(url, config).catch((error) => {
          console.error(`Error fetching ${url}:`, error);
          return null;
        });

      inFlightPromise = Promise.all([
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
          const value = Number(response.data?.ocntoken);
          if (Number.isFinite(value)) this.showocntoken = value;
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
      ])
        .then(() => {
          this.lastFetchedAt = Date.now();
        })
        .finally(() => {
          this.loading = false;
          inFlightPromise = null;
        });

      return inFlightPromise;
    },
  },
});

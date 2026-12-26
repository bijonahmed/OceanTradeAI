import { defineStore } from "pinia";
import axios from "~/plugins/axios";

const $axios = axios().provide.axios;
export const useUserStore = defineStore("user", {
  state: () => ({
    id: "",
    full_name: "",
    email: "",
    api_token: "",
    isLoggedIn: false,
  }),
  actions: {
    async login(email, password,captchaInput,userCapInput) {
      await $axios
        .post("/auth/login", {
          email: email,
          password: password,
          captchaInput:captchaInput,
          userCapInput:userCapInput
        })
        .then((result) => {
          //console.log("response:" +  result.data.user.id);
          //console.log("response:" +  result.data.access_token);
          //return false;
          localStorage.setItem("token", result.data.access_token);
          this.$state.api_token = result.data.access_token;
          this.$state.full_name = result.data.user?.name || "";
          this.$state.email = result.data.user.email;
          this.$state.id = result.data.user.id;
          this.$state.isLoggedIn = true;
        });
    },

    async register(full_name,email,inviteCode,password,confirmPassword) {
      // Returns the raw response: registration already issues a JWT, which the
      // sign-up page adopts right away (welcome bonus + dashboard).
      return await $axios.post("/auth/register", {
        full_name: '',
        email: email,
       // otp: otp,
        inviteCode: inviteCode,
        password: password,
        password_confirmation: confirmPassword,
      });
    },

    /**
     * Adopt a session issued by the API without a separate login call.
     * Used directly after registration so the welcome bonus can be claimed
     * and /dashboard/mining opened without asking for the password again.
     */
    applySession(token, user) {
      if (!token) return;
      try {
        localStorage.setItem("token", token);
      } catch (e) {
        /* storage unavailable */
      }
      $axios.defaults.headers.common["Authorization"] = "Bearer " + token;
      this.$state.api_token = token;
      this.$state.id = user?.id ?? "";
      this.$state.full_name = user?.name || "";
      this.$state.email = user?.email || "";
      this.$state.isLoggedIn = true;
    },

    async getUser() {
      let res = await $axios.post("/auth/me");
      const user = res.data?.data || res.data || {};
      this.$state.id = user.id ?? this.$state.id;
      this.$state.full_name = user.name || user.full_name || this.$state.full_name;
      this.$state.email = user.email || this.$state.email;
      this.$state.isLoggedIn = true;
    },

    async logout() {
      // The API rejects an already expired / blacklisted token with a 401.
      // That must never stop the local sign-out, otherwise the stale Bearer
      // token stays in axios.defaults and every later request keeps failing.
      try {
        await $axios.post("/auth/logout");
      } catch (error) {
        console.warn("logout request failed, clearing the local session anyway", error);
      } finally {
        try {
          localStorage.removeItem("token");
        } catch (e) {
          /* storage unavailable */
        }
        delete $axios.defaults.headers.common["Authorization"];
        this.resetState();
      }
    },

    resetState() {
      this.$state.id = "";
      this.$state.full_name = "";
      this.$state.email = "";
      this.$state.api_token = "";
      this.$state.isLoggedIn = false;
    },
  },
  persist: true,
});

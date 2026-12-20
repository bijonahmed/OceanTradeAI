import axios from "axios";
import { useRuntimeConfig } from "#imports";

const LOCAL_API_BASE_URL = "http://127.0.0.1:8000/api/";
const LIVE_API_BASE_URL = "https://apiocn.eduzenship.com/api/";

export default defineNuxtPlugin((NuxtApp) => {
  // Base URL comes from nuxt.config.ts runtimeConfig.public.baseURL, which
  // honours NUXT_PUBLIC_BASE_URL. This file used to re-implement the same
  // NODE_ENV ternary on its own, so changes made in nuxt.config.ts were
  // silently ignored by every request.
  let baseURL = "";
  try {
    baseURL = useRuntimeConfig()?.public?.baseURL || "";
  } catch (error) {
    baseURL = "";
  }

  // Fallback only if runtime config is unavailable for some reason.
  if (!baseURL) {
    baseURL =
      process.env.NODE_ENV === "production"
        ? LIVE_API_BASE_URL
        : LOCAL_API_BASE_URL;
  }

  axios.defaults.baseURL = baseURL;
  axios.defaults.withCredentials = false;
  axios.defaults.proxyHeaders = false;
  if (process.client) {
    const token = window.localStorage.getItem("token");
    if (token) {
      axios.defaults.headers.common["Authorization"] = "Bearer " + token;
    }
  }
  return {
    provide: {
      axios: axios,
    },
  };
});

import axios from "axios";

// `~/plugins/axios.js` is registered more than once in nuxt.config.ts and the
// pinia store also calls the plugin factory, so make sure the response
// interceptor is only ever installed a single time.
let interceptorsInstalled = false;

export default defineNuxtPlugin((NuxtApp) => {
  const baseURL = process.env.NODE_ENV === 'production' ? 'https://apiocn.eduzenship.com/api/': 'http://127.0.0.1:8000/api/';//: 'https://apiocn.eduzenship.com/api/';
  axios.defaults.baseURL = baseURL;
  axios.defaults.withCredentials = false;
  axios.defaults.proxyHeaders = false;
  if (process.client) {
    const token = window.localStorage.getItem("token");
    if (token) {
      axios.defaults.headers.common["Authorization"] = "Bearer " + token;
    }
  }

  // ---------------------------------------------------------------------------
  // Session expiry handling
  // ---------------------------------------------------------------------------
  // The API answers every unauthenticated request with
  //     401 { "success": false, "message": "Unauthenticated.", "error": "session_expired" }
  // which happens as soon as the token is missing, expired or blacklisted —
  // i.e. right after a logout.
  //
  // Before this interceptor the stale "Authorization" header (and the persisted
  // pinia state) survived the logout, so every later request kept sending the
  // dead token and the app only recovered after opening a new private window.
  // ---------------------------------------------------------------------------
  if (process.client && !interceptorsInstalled) {
    interceptorsInstalled = true;

    let redirecting = false;

    const dropSession = () => {
      try {
        window.localStorage.removeItem("token");
        // pinia-plugin-persistedstate default key for stores/user.js
        window.localStorage.removeItem("user");
      } catch (e) {
        /* private mode / storage disabled */
      }
      delete axios.defaults.headers.common["Authorization"];
    };

    axios.interceptors.response.use(
      (response) => response,
      (error) => {
        const status = error && error.response ? error.response.status : null;

        if (status === 401) {
          const url = (error.config && error.config.url) || "";

          // A failed login/register must show its own validation errors and
          // must never wipe the form or bounce the user.
          const isCredentialAttempt = /\/auth\/(login|register|forgot|reset)/.test(url);
          // The sign-out flow already navigates to the landing page itself.
          const isLogout = /\/auth\/logout/.test(url);

          if (!isCredentialAttempt) {
            dropSession();

            if (!isLogout && !redirecting) {
              const here = window.location.pathname;
              if (here !== "/sign-in" && here !== "/login") {
                redirecting = true;
                // full reload so the store, the axios header and the route
                // guards all start from a genuinely clean state
                window.location.assign("/sign-in");
              }
            }
          }
        }

        return Promise.reject(error);
      }
    );
  }

  return {
    provide: {
      axios: axios,
    },
  };
});

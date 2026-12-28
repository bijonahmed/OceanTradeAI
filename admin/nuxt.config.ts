// https://nuxt.com/docs/api/configuration/nuxt-config

const env = (globalThis as typeof globalThis & {
  process?: { env?: Record<string, string | undefined> };
}).process?.env ?? {};

// ---------------------------------------------------------------------------
// API base URL — the single source of truth for every axios call.
//
//   1. NUXT_PUBLIC_BASE_URL  explicit override. Read here at build time and
//                            applied again by Nuxt at runtime, so one env var
//                            changes the API without rebuilding.
//   2. NODE_ENV              "production" (what `nuxt build` sets) -> live API,
//                            anything else (i.e. `nuxt dev`) -> local API.
//
// plugins/axios.js consumes runtimeConfig.public.baseURL; before this it kept
// its own private copy of the same ternary, which is why editing this file
// never changed where requests actually went.
// ---------------------------------------------------------------------------
const LOCAL_API_BASE_URL = "http://127.0.0.1:8000/api/";
const LIVE_API_BASE_URL = "https://apiocn.eduzenship.com/api/";

const apiBaseURL =
  env.NUXT_PUBLIC_BASE_URL ||
  (env.NODE_ENV === "production" ? LIVE_API_BASE_URL : LOCAL_API_BASE_URL);

console.log(
  `[nuxt.config] NODE_ENV=${env.NODE_ENV ?? "(unset)"} -> API ${apiBaseURL}`
);

export default defineNuxtConfig({
    ssr: false,
  router: {
    options: {
      hashMode: false,
    },
  },
 
  runtimeConfig: {
    public: {
      baseURL: apiBaseURL,
      // Public site domain used for invite links. Set NUXT_PUBLIC_SITE_URL
      // in .env, otherwise the link uses the current browser domain.
      siteURL: env.NUXT_PUBLIC_SITE_URL || "",
    },
  },
  pages: true,
  devtools: { enabled: true },
  experimental: {
    payloadExtraction: true,
  },
  //css: ["~/assets/css/main.css"],

  postcss: {
    plugins: {
      tailwindcss: {},
      autoprefixer: {},
    },
  },
  plugins: [
    // Specify the path to your plugin file
    "~/plugins/axios.js",
    "~/plugins/i18n.js",
    "~/plugins/lazyNuxtLinkAdmin.js",
    // Add other plugins as needed
  ],
  modules: [
    "nuxt-icon",
    "nuxt-lodash",
    "@pinia/nuxt",
    "@pinia-plugin-persistedstate/nuxt",
    "@vite-pwa/nuxt",
  ],
  pwa: {
    manifest: {
      name: "DS",
      short_name: "DS",
      description: "DS",
      theme_color: "#32CD32",
      icons: [
        {
          src: "pwa-192x192.png",
          sizes: "192x192",
          type: "image/png",
        },
        {
          src: "pwa-512x512.png",
          sizes: "512x512",
          type: "image/png",
        },
      ],
    },
    devOptions: {
      enabled: false,
      type: "module",
    },
  },

  app: {
    head: {
      charset: "utf-8",
      viewport: "width=device-width, initial-scale=1, maximum-scale=1",
      // Add CSS file
      link: [

        { rel: "stylesheet", href: "https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback" },
        { rel: "stylesheet", href: "/plugins/fontawesome-free/css/all.min.css" },
        { rel: "stylesheet", href: "https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" },
        { rel: "stylesheet", href: "/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" },
        { rel: "stylesheet", href: "/plugins/icheck-bootstrap/icheck-bootstrap.min.css" },
        { rel: "stylesheet", href: "/plugins/jqvmap/jqvmap.min.css" },
        // { rel: "stylesheet", href: "/dist/css/adminlte.min2167.css?v=3.2.0" },
        { rel: "stylesheet", href: "/dist/css/adminlte.min.css" },
        { rel: "stylesheet", href: "/plugins/overlayScrollbars/css/OverlayScrollbars.min.css" },
        { rel: "stylesheet", href: "/plugins/daterangepicker/daterangepicker.css" },
        { rel: "stylesheet", href: "/plugins/summernote/summernote-bs4.min.css" },
        { rel: "stylesheet", href: "/plugins/toastr/toastr.min.css" },
        { rel: "stylesheet", href: "/css/styles.css" },
        // Global colour theme for every admin page (load after styles.css).
        { rel: "stylesheet", href: "/css/theme.css" },
        { rel: "stylesheet", href: "https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" },
 
        
      ],
      // Add JavaScript file
      script: [

        { src: "/plugins/jquery/jquery.min.js", type: "text/javascript"},
        { src: "/plugins/jquery-ui/jquery-ui.min.js", type: "text/javascript"},
        { src: "/plugins/bootstrap/js/bootstrap.bundle.min.js",type: "text/javascript" },
        { src: "/plugins/chart.js/Chart.min.js",type: "text/javascript" },
               // { src: "/plugins/sparklines/sparkline.js",type: "text/javascript" },
        { src: "/plugins/jqvmap/jquery.vmap.min.js",type: "text/javascript" },
        { src: "/plugins/jqvmap/maps/jquery.vmap.usa.js",type: "text/javascript" },
        { src: "/plugins/jquery-knob/jquery.knob.min.js",type: "text/javascript"},
        { src: "/plugins/moment/moment.min.js",type: "text/javascript" },
        { src: "/plugins/daterangepicker/daterangepicker.js",type: "text/javascript" },
        { src: "/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js",type: "text/javascript" },
        { src: "/plugins/summernote/summernote-bs4.min.js",type: "text/javascript" },
        { src: "/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js",type: "text/javascript" },
        // { src: "/dist/js/adminlte2167.js?v=3.2.0",type: "text/javascript" },
        { src: "/dist/js/adminlte.js",type: "text/javascript" },
        // { src: "/dist/js/pages/dashboard.js",type: "text/javascript" },
        { src: "/plugins/toastr/toastr.min.js",type: "text/javascript" },
        { src: "https://unpkg.com/sweetalert/dist/sweetalert.min.js",type: "text/javascript" },
        { src: "https://cdn.tiny.cloud/1/qagffr3pkuv17a8on1afax661irst1hbr4e6tbv888sz91jc/tinymce/6/tinymce.min.js",type: "text/javascript" },
      ],
    },
  },
});
function defineNuxtConfig(arg0: {
  ssr: boolean; router: { options: { hashMode: boolean; }; }; runtimeConfig: {
    public: {
      baseURL: string;
      // Public site domain used for invite links. Set NUXT_PUBLIC_SITE_URL
      // in .env, otherwise the link uses the current browser domain.
      siteURL: any;
    };
  }; pages: boolean; devtools: { enabled: boolean; }; experimental: { payloadExtraction: boolean; };
  //css: ["~/assets/css/main.css"],
  postcss: { plugins: { tailwindcss: {}; autoprefixer: {}; }; }; plugins: string[]; modules: string[]; pwa: { manifest: { name: string; short_name: string; description: string; theme_color: string; icons: { src: string; sizes: string; type: string; }[]; }; devOptions: { enabled: boolean; type: string; }; }; app: {
    head: {
      charset: string; viewport: string;
      // Add CSS file
      link: { rel: string; href: string; }[];
      // Add JavaScript file
      script: { src: string; type: string; }[];
    };
  };
}) {
  return arg0;
}


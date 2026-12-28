import en from "~/locales/en.json";
import zh from "~/locales/zh.json";
import bn from "~/locales/bn.json";

const messages = { en, zh, bn };
const locale = ref(typeof window !== "undefined" ? (localStorage.getItem("admin_locale") || "en") : "en");

if (process.client) {
    const saved = localStorage.getItem("admin_locale");
    if (saved && messages[saved]) locale.value = saved;
}

const resolve = (key, dict) => {
    if (!key) return "";
    return key.split(".").reduce((obj, part) => (obj && obj[part] !== undefined ? obj[part] : undefined), dict);
};

const t = (key, params) => {
    let value = resolve(key, messages[locale.value] || messages.en);
    if (value === undefined) value = resolve(key, messages.en);
    if (value === undefined) return key;
    if (typeof value !== "string") return value;
    if (params) {
        return value.replace(/\{(\w+)\}/g, (_, name) =>
            params[name] !== undefined ? params[name] : `{${name}}`
        );
    }
    return value;
};

const setLocale = (code) => {
    if (messages[code]) {
        locale.value = code;
        if (process.client) localStorage.setItem("admin_locale", code);
    }
};

export default defineNuxtPlugin((nuxtApp) => {
    nuxtApp.vueApp.config.globalProperties.$t = t;
    return { provide: { i18n: { locale, setLocale, t, messages } } };
});

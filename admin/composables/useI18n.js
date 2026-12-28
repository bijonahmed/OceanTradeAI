export const useI18n = () => {
    const nuxtApp = useNuxtApp();
    const i18n = nuxtApp.$i18n || {};
    return {
        locale: i18n.locale,
        setLocale: i18n.setLocale,
        t: nuxtApp.$t || i18n.t,
        messages: i18n.messages,
    };
};

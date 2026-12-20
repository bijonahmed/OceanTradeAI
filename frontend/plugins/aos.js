/**
 * AOS (Animate On Scroll) bootstrap.
 *
 * The theme stylesheet ships AOS rules that keep `[data-aos]` elements hidden
 * (opacity: 0) until AOS adds the `aos-animate` class. The theme's own
 * `AOS.init()` call lives in the static HTML demo, so without this plugin
 * every animated section stays invisible in the Nuxt app.
 *
 * If the AOS script does not load (blocked, slow host, offline), the
 * attributes are removed so the content is always visible.
 */
export default defineNuxtPlugin((nuxtApp) => {
  const reveal = () => {
    document.querySelectorAll("[data-aos]").forEach((el) => {
      el.removeAttribute("data-aos");
      el.removeAttribute("data-aos-duration");
      el.removeAttribute("data-aos-delay");
    });
  };

  const init = () => {
    if (!window.AOS) {
      reveal();
      return;
    }
    window.AOS.init({
      once: true,
      duration: 800,
      easing: "ease-out-cubic",
      offset: 60,
    });
    window.AOS.refreshHard();
  };

  if (window.AOS) {
    init();
  } else {
    window.addEventListener("load", init, { once: true });
  }

  // The page is mounted after the plugin runs, so scan again once it exists.
  nuxtApp.hook("app:mounted", () => setTimeout(init, 0));

  // Re-scan the DOM after client-side navigation so newly mounted
  // sections get animated as well.
  nuxtApp.hook("page:finish", () => {
    setTimeout(() => window.AOS?.refreshHard(), 300);
  });
});

<template>
    <div>
        <title>OceanTradeAI</title>

        <!-- MAGIC CURSOR -->
        <div class="mouse-cursor cursor-outer"></div>
        <div class="mouse-cursor cursor-inner"></div>
        <!-- /MAGIC CURSOR -->
        <!-- Header -->
        <Header />
        <!-- end Header -->
        <Child />

        <Footer />
        <!-- <a id="scroll-top"></a> -->

            <!-- Whale Excavator modal -->
            <div class="modal fade rig-modal" id="whale" tabindex="-1" aria-labelledby="whaleLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="rig-modal__head">
                                <span class="rig-modal__tier">Elite</span>
                                <h5 class="modal-title" id="whaleLabel">Whale Excavator</h5>
                                <p class="rig-modal__sub">Flagship rig &middot; 100&ndash;110 MH/s</p>
                            </div>
                            <button type="button" class="rig-modal__close" data-bs-dismiss="modal"
                                :aria-label="'Close'"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <div class="rig-modal__grid">
                                <div class="rig-spec is-accent">
                                    <span class="rig-spec__label">Hash Rate</span>
                                    <span class="rig-spec__value">100&ndash;110 MH/s (Eth)</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">GPU</span>
                                    <span class="rig-spec__value">NVIDIA GeForce RTX 3090</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">CPU</span>
                                    <span class="rig-spec__value">AMD Ryzen 9 5950X</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">RAM</span>
                                    <span class="rig-spec__value">64GB DDR4</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Storage</span>
                                    <span class="rig-spec__value">1TB NVMe SSD</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Power Supply</span>
                                    <span class="rig-spec__value">1600W</span>
                                </div>
                                <div class="rig-spec is-wide">
                                    <span class="rig-spec__label">Operating System</span>
                                    <span class="rig-spec__value">HiveOS or EthOS (optimized for mining)</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-action-outline style-1" data-bs-dismiss="modal">
                                <span>Close</span>
                            </button>
                            <nuxt-link to="/sign-up" class="btn-action style-2"><span>Get This Rig</span></nuxt-link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orca Drillmaster modal -->
            <div class="modal fade rig-modal" id="orca" tabindex="-1" aria-labelledby="orcaLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="rig-modal__head">
                                <span class="rig-modal__tier">Advanced</span>
                                <h5 class="modal-title" id="orcaLabel">Orca Drillmaster</h5>
                                <p class="rig-modal__sub">Pro-grade rig &middot; 60&ndash;65 MH/s</p>
                            </div>
                            <button type="button" class="rig-modal__close" data-bs-dismiss="modal"
                                :aria-label="'Close'"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <div class="rig-modal__grid">
                                <div class="rig-spec is-accent">
                                    <span class="rig-spec__label">Hash Rate</span>
                                    <span class="rig-spec__value">60&ndash;65 MH/s</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">GPU</span>
                                    <span class="rig-spec__value">NVIDIA GeForce RTX 3080</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">CPU</span>
                                    <span class="rig-spec__value">Intel Core i9-10900K</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">RAM</span>
                                    <span class="rig-spec__value">32GB DDR4</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Storage</span>
                                    <span class="rig-spec__value">500GB NVMe SSD</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Power Supply</span>
                                    <span class="rig-spec__value">1000W</span>
                                </div>
                                <div class="rig-spec is-wide">
                                    <span class="rig-spec__label">Operating System</span>
                                    <span class="rig-spec__value">Linux (Ubuntu)</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-action-outline style-1" data-bs-dismiss="modal">
                                <span>Close</span>
                            </button>
                            <nuxt-link to="/sign-up" class="btn-action style-2"><span>Get This Rig</span></nuxt-link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shark Driller modal -->
            <div class="modal fade rig-modal" id="shark" tabindex="-1" aria-labelledby="sharkLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="rig-modal__head">
                                <span class="rig-modal__tier">Standard</span>
                                <h5 class="modal-title" id="sharkLabel">Shark Driller</h5>
                                <p class="rig-modal__sub">Mid-range rig &middot; 30&ndash;35 MH/s</p>
                            </div>
                            <button type="button" class="rig-modal__close" data-bs-dismiss="modal"
                                :aria-label="'Close'"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <div class="rig-modal__grid">
                                <div class="rig-spec is-accent">
                                    <span class="rig-spec__label">Hash Rate</span>
                                    <span class="rig-spec__value">30&ndash;35 MH/s</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">GPU</span>
                                    <span class="rig-spec__value">NVIDIA GeForce GTX 1070</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">CPU</span>
                                    <span class="rig-spec__value">Intel Core i7-8700K</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">RAM</span>
                                    <span class="rig-spec__value">16GB DDR4</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Storage</span>
                                    <span class="rig-spec__value">240GB SSD</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Power Supply</span>
                                    <span class="rig-spec__value">750W</span>
                                </div>
                                <div class="rig-spec is-wide">
                                    <span class="rig-spec__label">Operating System</span>
                                    <span class="rig-spec__value">Windows 11</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-action-outline style-1" data-bs-dismiss="modal">
                                <span>Close</span>
                            </button>
                            <nuxt-link to="/sign-up" class="btn-action style-2"><span>Get This Rig</span></nuxt-link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dolphin Digger modal -->
            <div class="modal fade rig-modal" id="dolphin" tabindex="-1" aria-labelledby="dolphinLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="rig-modal__head">
                                <span class="rig-modal__tier">Starter</span>
                                <h5 class="modal-title" id="dolphinLabel">Dolphin Digger</h5>
                                <p class="rig-modal__sub">Entry-level rig &middot; 20&ndash;25 MH/s</p>
                            </div>
                            <button type="button" class="rig-modal__close" data-bs-dismiss="modal"
                                :aria-label="'Close'"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <div class="rig-modal__grid">
                                <div class="rig-spec is-accent">
                                    <span class="rig-spec__label">Hash Rate</span>
                                    <span class="rig-spec__value">20&ndash;25 MH/s</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">GPU</span>
                                    <span class="rig-spec__value">NVIDIA GeForce GTX 1060</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">CPU</span>
                                    <span class="rig-spec__value">Intel Core i5-8400</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">RAM</span>
                                    <span class="rig-spec__value">8GB DDR4</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Storage</span>
                                    <span class="rig-spec__value">120GB SSD</span>
                                </div>
                                <div class="rig-spec">
                                    <span class="rig-spec__label">Power Supply</span>
                                    <span class="rig-spec__value">600W</span>
                                </div>
                                <div class="rig-spec is-wide">
                                    <span class="rig-spec__label">Operating System</span>
                                    <span class="rig-spec__value">Windows 10</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-action-outline style-1" data-bs-dismiss="modal">
                                <span>Close</span>
                            </button>
                            <nuxt-link to="/sign-up" class="btn-action style-2"><span>Get This Rig</span></nuxt-link>
                        </div>
                    </div>
                </div>
            </div>

    </div>
</template>

<script setup>
import Child from '/pages/Child.vue'
import Header from "~/layouts/Header.vue";
import Footer from "~/layouts/Footer.vue";

useHead({
    bodyAttrs: {
        class: 'home-nft header-fixed',
        'data-magic-cursor': 'show',
    },
});

</script>

<style>
.serv-item .text {
    color: #4e4e4e;
}

.serv-icon {
    display: flex;
    align-items: center;
    justify-content: center;
}

.serv-icon i {
    color: #1a6ca9;
    font-size: 28px;
}

body {
    overflow: auto !important;
}

/* ============================================================
   Premium rig modals  (deep-space black + theme magenta #C004DE)
   ============================================================ */
.rig-modal .modal-dialog {
    max-width: 860px;
}

.modal.rig-modal .modal-content {
    position: relative;
    overflow: hidden;
    color: #111111;
    border: 1px solid transparent;
    border-radius: 22px;
    /* !important is required: design-system.css forces .modal .modal-content to white */
    background:
        radial-gradient(90% 65% at 15% 0%, rgba(218, 72, 255, 0.18), transparent 62%) padding-box,
        linear-gradient(165deg, #ffffff 0%, #f8f2ff 42%, #f1e6ff 72%, #eadcfb 100%) padding-box,
        linear-gradient(150deg, rgba(218, 72, 255, 0.85), rgba(160, 80, 220, 0.35) 45%, rgba(218, 72, 255, 0.75)) border-box !important;
    box-shadow:
        0 40px 90px -40px rgba(120, 20, 160, 0.45),
        inset 0 0 60px rgba(192, 4, 222, 0.05);
}

/* corner glow */
.rig-modal .modal-content::before {
    content: "";
    position: absolute;
    top: -160px;
    right: -140px;
    width: 360px;
    height: 360px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(192, 4, 222, 0.18), transparent 65%);
    filter: blur(6px);
    pointer-events: none;
}

.rig-modal .modal-header,
.rig-modal .modal-body,
.rig-modal .modal-footer {
    position: relative;
    z-index: 1;
    border: 0;
}

.rig-modal .modal-header {
    align-items: flex-start;
    padding: 26px 30px 20px;
    border-bottom: 1px solid rgba(192, 4, 222, 0.22);
}

.rig-modal__tier {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 40px;
    background: linear-gradient(135deg, rgba(192, 4, 222, 0.9), rgba(96, 6, 130, 0.75));
    box-shadow: 0 0 18px rgba(192, 4, 222, 0.55);
    color: #ffe9ff;
    font-family: "Zen Dots", sans-serif;
    font-size: 9px;
    letter-spacing: 2px;
    line-height: 1;
    text-transform: uppercase;
}

.rig-modal .modal-title {
    margin: 12px 0 6px;
    font-family: "Zen Dots", sans-serif;
    font-size: 26px;
    line-height: 1.2;
    letter-spacing: 0.5px;
    background: linear-gradient(90deg, #111111 0%, #3d0a54 55%, #c004de 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #111;
}

.rig-modal__sub {
    margin: 0;
    color: #000000 !important;
    font-size: 13px;
    letter-spacing: 0.3px;
}

.rig-modal__close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    width: 40px;
    height: 40px;
    margin-left: 16px;
    border: 1px solid rgba(192, 4, 222, 0.45);
    border-radius: 50%;
    background: rgba(192, 4, 222, 0.08);
    color: #8c0fa5;
    transition: 0.3s all ease-in-out;
}

.rig-modal__close:hover {
    background: #c004de;
    color: #fff;
    box-shadow: 0 0 22px rgba(192, 4, 222, 0.8);
    transform: rotate(90deg);
}

.rig-modal .modal-body {
    max-height: 62vh;
    overflow-y: auto;
    padding: 22px 30px 10px;
}

.rig-modal .modal-body::-webkit-scrollbar {
    width: 6px;
}

.rig-modal .modal-body::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.05);
}

.rig-modal .modal-body::-webkit-scrollbar-thumb {
    background: rgba(192, 4, 222, 0.45);
    border-radius: 6px;
}

.rig-modal__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.rig-spec {
    padding: 14px 16px;
    border: 1px solid rgba(192, 4, 222, 0.22);
    border-radius: 14px;
    background: linear-gradient(160deg, #ffffff, #f7f0ff);
    box-shadow: 0 6px 16px -14px rgba(75, 10, 100, 0.6);
    transition: 0.3s all ease-in-out;
}

.rig-spec:hover {
    border-color: rgba(192, 4, 222, 0.55);
    box-shadow: 0 10px 22px -16px rgba(192, 4, 222, 0.65);
}

.rig-spec.is-accent {
    border-color: rgba(192, 4, 222, 0.5);
    background: linear-gradient(150deg, rgba(218, 72, 255, 0.16), rgba(192, 4, 222, 0.04));
    box-shadow: 0 0 24px -10px rgba(192, 4, 222, 0.55);
}

.rig-spec.is-wide {
    grid-column: 1 / -1;
}

.rig-spec__label {
    display: block;
    margin-bottom: 6px;
    color: #9b0fb5;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.rig-spec__value {
    display: block;
    color: #111111;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.4;
}

.rig-spec.is-accent .rig-spec__value {
    font-family: "Zen Dots", sans-serif;
    font-size: 16px;
    color: #111111;
    text-shadow: 0 0 14px rgba(192, 4, 222, 0.25);
}

.rig-modal .modal-footer {
    justify-content: flex-end;
    gap: 12px;
    padding: 18px 30px 26px;
    border-top: 1px solid rgba(192, 4, 222, 0.22);
}

.rig-modal .modal-footer>* {
    margin: 0;
}

.rig-modal .modal-footer .btn-action-outline.style-1 {
    color: #6b0a7d;
    border-color: rgba(192, 4, 222, 0.65);
}

@media (max-width: 767px) {
    .rig-modal .modal-dialog {
        margin: 12px;
    }

    .rig-modal .modal-content {
        border-radius: 18px;
    }

    .rig-modal .modal-header {
        padding: 18px 18px 14px;
    }

    .rig-modal .modal-title {
        font-size: 20px;
    }

    .rig-modal .modal-body {
        max-height: 58vh;
        padding: 16px 18px 6px;
    }

    .rig-modal__grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .rig-spec {
        padding: 12px 14px;
    }

    .rig-modal .modal-footer {
        flex-direction: column-reverse;
        padding: 14px 18px 18px;
    }

    .rig-modal .modal-footer .btn-action,
    .rig-modal .modal-footer .btn-action-outline {
        width: 100%;
        text-align: center;
    }
}
</style>
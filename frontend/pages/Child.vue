<template>
    <div class="ios-page">
        <center v-if="isLoggedIn">
            <div class="loading-indicator" v-if="loading" style="text-align: center">
                <Loader />
            </div>
        </center>

        <section class="banner-top style-2">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-md-12">
                        <div class="banner-top__content">
                            <h3>Explore arbitrage opportunities across global financial markets.</h3>
                            <p class="desc">Run AI-powered advance bots or trading bots on every trade to earn maximum profit.</p>

                            <div class="button" v-if="isLoggedIn">
                                <nuxt-link to="/dashboard/loancenter" class="btn-action style-2"><span> Explore Our Platform</span></nuxt-link>
                            </div>
                            <div class="button" v-else>
                                <nuxt-link to="/sign-up" class="btn-action style-2"><span>Explore Our Platform</span></nuxt-link>
                            </div>

                            <ul class="content-list">
                                <li>
                                    <img src="/assets/images/icon1.png" alt="" class="img-fluid content_icon">
                                    <h5>+128K</h5>
                                    <p>Current Holders</p>
                                </li>
                                <li>
                                    <img src="/assets/images/icon2.png" alt="" class="img-fluid content_icon">
                                    <h5>+2 mILLION</h5>
                                    <p>CryptoItem</p>
                                </li>
                                <li>
                                    <img src="/assets/images/icon3.png" alt="" class="img-fluid content_icon">
                                    <h5>+3.000</h5>
                                    <p>Total Volume</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-12">
                        <div class="banner-top__sale">
                            <img src="/assets/images/layout/banner01.png" class="img-fluid" alt="ICOLand">
                            <div class="sale-content">
                                <h6>Token sale End In!</h6>

  <CountdownTimer :timer="17712000" />
                                <!-- <span class="js-countdown" data-timer="1865550"></span> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end Banner Top -->

        <!-- Section Features -->
        <section class="about style-2">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="about__content">
                            <div class="row">
                                <div class="col-xl-5 col-md-12">
                                    <div >
                                        <h3 class="title">What is Ocean Trade Ai ?</h3>
                                        <p class="fs-16 mt-12">Ocean Trade AI is an AI-powered trading platform designed to explore arbitrage opportunities across global markets, including Crypto, Forex, Stocks, and Commodities. It combines artificial intelligence, quantitative analysis, and algorithmic trading strategies with a vision of building a smarter global trading ecosystem.</p>
                                    </div>
                                </div>
                                <div class="col-xl-7 col-md-12">
                                    <div class="tf-box">
                                        <div class="box-icon">
                                            <img src="/assets/images/icon4.png" alt="" class="img-fluid content_icon">
                                            <p>Buy and sell items easily</p>
                                        </div>
                                        <div class="box-icon">
                                            <img src="/assets/images/icon5.png" alt="" class="img-fluid content_icon">
                                            <p>Create collections &amp; earn rewards</p>
                                        </div>
                                        <div class="box-icon">
                                            <img src="/assets/images/icon6.png" alt="" class="img-fluid content_icon">
                                            <p>Chase limited edition ICOLand</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Section Features -->

        <!-- Section Creation -->
        <section class="creation" id="creation">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="block-text center rigs-head" data-aos="fade-up" data-aos-duration="1000">
                            <span class="rigs-head__badge">Ocean token mining</span>
                            <h3 class="title">Mining Rigs</h3>
                            <p class="desc">The most technologically advanced species will not stop any time soon...
                            </p>
                            <span class="rigs-head__divider"></span>
                        </div>
                        <div class="creation__main rigs-grid">
                            <div class="box-nft rig-card" data-aos="fade-up" data-aos-duration="900"
                                data-aos-delay="100">
                                <span class="icon-union-01"></span>
                                <span class="icon-union-02"></span>
                                <span class="icon-union-03"></span>
                                <span class="icon-union-04"></span>
                                <div class="box-nft__main">
                                    <a class="rig-card__media" data-bs-toggle="modal" data-bs-target="#dolphin"
                                        type="button">
                                        <img src="/assets/images/1.png" :alt="'Dolphin Digger'">
                                        <span class="rig-card__tier">Starter</span>
                                    </a>
                                    <div class="content">
                                        <a type="button" data-bs-toggle="modal" data-bs-target="#dolphin"
                                            class="h4 title">Dolphin Digger</a>
                                        <div class="rig-card__foot">
                                            <!-- <span class="rig-card__meta">20&ndash;25 MH/s</span> -->
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-nft rig-card" data-aos="fade-up" data-aos-duration="900"
                                data-aos-delay="200">
                                <span class="icon-union-01"></span>
                                <span class="icon-union-02"></span>
                                <span class="icon-union-03"></span>
                                <span class="icon-union-04"></span>
                                <div class="box-nft__main">
                                    <a class="rig-card__media" type="button" data-bs-toggle="modal"
                                        data-bs-target="#shark">
                                        <img src="/assets/images/2.png" :alt="'Shark Driller'">
                                        <span class="rig-card__tier">Standard</span>
                                    </a>
                                    <div class="content">
                                        <a type="button" data-bs-toggle="modal" data-bs-target="#shark"
                                            class="h4 title">Shark Driller</a>
                                        <div class="rig-card__foot">
                                            <!-- <span class="rig-card__meta">30&ndash;35 MH/s</span> -->
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-nft rig-card" data-aos="fade-up" data-aos-duration="900"
                                data-aos-delay="300">
                                <span class="icon-union-01"></span>
                                <span class="icon-union-02"></span>
                                <span class="icon-union-03"></span>
                                <span class="icon-union-04"></span>
                                <div class="box-nft__main">
                                    <a class="rig-card__media" type="button" data-bs-toggle="modal"
                                        data-bs-target="#orca">
                                        <img src="/assets/images/3.png" :alt="'Orca Drillmaster'">
                                        <span class="rig-card__tier">Advanced</span>
                                    </a>
                                    <div class="content">
                                        <a type="button" data-bs-toggle="modal" data-bs-target="#orca"
                                            class="h4 title">Orca Drillmaster</a>
                                        <div class="rig-card__foot">
                                            <!-- <span class="rig-card__meta">60&ndash;65 MH/s</span> -->
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-nft rig-card" data-aos="fade-up" data-aos-duration="900"
                                data-aos-delay="400">
                                <span class="icon-union-01"></span>
                                <span class="icon-union-02"></span>
                                <span class="icon-union-03"></span>
                                <span class="icon-union-04"></span>
                                <div class="box-nft__main">
                                    <a class="rig-card__media" type="button" data-bs-toggle="modal"
                                        data-bs-target="#whale">
                                        <img src="/assets/images/4.png" :alt="'Whale Excavator'">
                                        <span class="rig-card__tier">Elite</span>
                                    </a>
                                    <div class="content">
                                        <a type="button" data-bs-toggle="modal" data-bs-target="#whale"
                                            class="h4 title">Whale Excavator</a>
                                        <div class="rig-card__foot">
                                            <!-- <span class="rig-card__meta">100&ndash;110 MH/s</span> -->
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Section Creation -->

        <!-- Section Document -->
        <section class="document style-1" id="document">
            <div class="container">
                <div class="row">
                    <div class="document__main">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="block-text center">
                                    <h3 class="heading">Document</h3>
                                    <p class="desc">Download the whitepaper and learn about ICO Token, the unique ICO Crypto approach and the team/advisors.</p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="document__content">
                                    <div class="box-document">
                                        <div class="content">
                                            <h4 class="title">About OCN</h4>
                                            <nuxt-link to="/about-us" class="icon">
                                                <img src="/assets/images/icon/download.png" alt="ICOLand">
                                            </nuxt-link>
                                        </div>
                                    </div>
                                    <div class="box-document">
                                        <div class="content">
                                            <h4 class="title">WHITE PAPER</h4>
                                            <nuxt-link to="/white-paper" class="icon">
                                                <img src="/assets/images/icon/download.png" alt="ICOLand">
                                            </nuxt-link>
                                        </div>
                                    </div>
                                    <div class="box-document">
                                        <div class="content">
                                            <h4 class="title">PRIVACY POLICY</h4>
                                            <nuxt-link to="/privacy-policy" class="icon">
                                                <img src="/assets/images/icon/download.png" alt="ICOLand">
                                            </nuxt-link>
                                        </div>
                                    </div>
                                    <div class="box-document">
                                        <div class="content">
                                            <h4 class="title">TERM OF COIN SALES</h4>
                                            <nuxt-link to="/terms-coin-sale" class="icon">
                                                <img src="/assets/images/icon/download.png" alt="ICOLand">
                                            </nuxt-link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Section Document -->

        <!-- Section Faq -->
        <section class="section-faq style-2">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-md-12">
                        <div class="faq__content">
                            <div class="block-text">
                                <h3 class="heading">Have Any Question?</h3>
                                <p>Download the whitepaper and learn about ICO Token, the unique ICO Crypto approach and the team/advisors.</p>
                            </div>

                            <div class="flat-tabs">
                                <div class="content-tab">
                                    <div class="content-inner flat-accordion">
                                        <div class="flat-toggle">
                                            <h6 class="toggle-title">How can I track my order?</h6>
                                            <p class="toggle-content">We try to keep returns and exchanges as simple as possible. As long as they meet our criteria, it should be no problem at all to return or exchange them.</p>
                                        </div>
                                        <div class="flat-toggle active">
                                            <h6 class="toggle-title active">What is Shopi. return/exchange policy?</h6>
                                            <p class="toggle-content">We try to keep returns and exchanges as simple as possible. As long as they meet our criteria, it should be no problem at all to return or exchange them.</p>
                                        </div>
                                        <div class="flat-toggle">
                                            <h6 class="toggle-title">How can I track my order?</h6>
                                            <p class="toggle-content">We try to keep returns and exchanges as simple as possible. As long as they meet our criteria, it should be no problem at all to return or exchange them.</p>
                                        </div>
                                        <div class="flat-toggle">
                                            <h6 class="toggle-title">How can I track my order?</h6>
                                            <p class="toggle-content">We try to keep returns and exchanges as simple as possible. As long as they meet our criteria, it should be no problem at all to return or exchange them.</p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-12">
                        <div class="faq__images">
                            <img src="/assets/images/layout/imgfaq.png" class="img-fluid" alt="ICOLand">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Section Faq -->
        <!-- Section Join -->
        <section class="join-now" id="contact">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="join-now__main">
                            <h3>Join our Community</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Enim sed pulvinar nisl amet,
                                viverra nulla ut. Aliquet nunc justo, bibendum nisl varius fringilla odio eu. Ut et,
                                nullam tristique at ultrices. Viverra eget ultrices risus risus massa adipiscing
                                adipiscing. Integer tempus aliquam vitae urna, ipsum mattis hendrerit quam.</p>
                            <div class="join-now__button">
                                <a href="#" class="btn-action style-2"><span>JOIN COMMUNITY</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Section Join -->


    </div>
</template>


<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import DashboardSidebar from "~/layouts/DashboardSidebar.vue";
import DashboardHeader from "~/layouts/DashboardHeader.vue";
import { useRouter } from 'vue-router';
import Swal from "sweetalert2";


const router = useRouter();
const loading = ref(false);

import { useUserStore } from '~~/stores/user'
import { storeToRefs } from 'pinia';
const userStore = useUserStore();
const { isLoggedIn } = storeToRefs(userStore)

const categoryData = ref([]);
const notifyMsg = ref("");
const mining_id = ref(null);

const fetchData = async () => {
    var args = { duration: 600 };
    $('.flat-toggle .toggle-title.active').siblings('.toggle-content').show();

    $('.flat-toggle.enable .toggle-title').on('click', function () {
        $(this).closest('.flat-toggle').find('.toggle-content').slideToggle(args);
        $(this).toggleClass('active');
    }); // toggle 

    $('.flat-accordion .toggle-title').on('click', function () {
        $('.flat-accordion .flat-toggle').removeClass('active');
        $(this).closest('.flat-toggle').toggleClass('active');

        if (!$(this).is('.active')) {
            $(this).closest('.flat-accordion').find('.toggle-title.active').toggleClass('active').next().slideToggle(args);
            $(this).toggleClass('active');
            $(this).next().slideToggle(args);
        } else {
            $(this).toggleClass('active');
            $(this).next().slideToggle(args);
            $('.flat-accordion .flat-toggle').removeClass('active');
        }
    }); // accordion

    //counter 
    if ($(document.body).hasClass("counter-scroll")) {
        var a = 0;
        $(window).scroll(function () {
            var oTop = $(".counter").offset().top - window.innerHeight;
            if (a == 0 && $(window).scrollTop() > oTop) {
                if ($().countTo) {
                    $(".counter")
                        .find(".number")
                        .each(function () {
                            var to = $(this).data("to"),
                                speed = $(this).data("speed");

                            $(this).countTo({
                                to: to,
                                speed: speed,
                            });
                        });
                }
                a = 1;
            }
        });
    }


    // Sidebar Toggle

    $('.btn').click(function () {
        $(this).toggleClass("click");
        $('.dashboard__sidebar').toggleClass("show");
        $('.dashboard').toggleClass("show");
    });
    $('.feat-btn').click(function () {
        $('nav ul .feat-show').toggleClass("show");
    });

    $('.sidebar__menu li').click(function () {
        $(this).addClass("active").siblings().removeClass("active");
    });

    $(function () {

        var url = window.location.pathname,
            urlRegExp = new RegExp(url.replace(/\/$/, '') + "$"); // create regexp to match current url pathname and remove trailing slash if present as it could collide with the link in navigation in case trailing slash wasn't present there
        // now grab every link from the navigation
        $('.sidebar__menu a').each(function () {
            // and test its normalized href against the url pathname regexp
            if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                $(this).addClass('active');
            }
        });

    });
    // End Sidebar Toggle



};

onMounted(() => {
    fetchData();

});

</script>

<style scoped>
.countdown {
    font-size: 18px;
    margin-top: 20px;
}

button {
    margin-top: 20px;
    padding: 10px 20px;
    font-size: 16px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.custom-btn {
    background-color: #29529e;
    /* Custom background color */
    color: white;
    /* Custom text color */
}

.custom-btn:hover {
    background-color: #29529e;
    /* Custom hover color */
}

@media(max-width: 576px) {
    .resources-card canvas {
        height: 300px !important;
    }
}

/* Keep the token-sale timer card fully visible on small screens */
.banner-top.style-2 .banner-top__sale .sale-content {
    padding-left: 10px;
    padding-right: 10px;
}

/* Feature boxes: two columns on tablet & mobile, 3-up layout untouched on desktop */
@media (max-width: 1024px) {
    .about.style-2 .about__content .tf-box {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-top: 30px;
        justify-content: initial;
    }

    .about.style-2 .about__content .tf-box .box-icon {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: auto;
        min-height: 160px;
        margin-right: 0;
        margin-bottom: 0;
        padding: 20px 12px;
        background-size: contain;
        background-position: center center;
    }

    /* Third (odd) box: centered under the two columns */
    .about.style-2 .about__content .tf-box .box-icon:nth-last-child(1) {
        grid-column: 1 / -1;
        justify-self: center;
        width: 100%;
        max-width: 180px;
        margin-right: 0;
    }
}

@media (max-width: 767px) {
    .banner-top.style-2 .banner-top__sale {
        margin-top: 20px;
        padding: 0 10px;
        text-align: center;
    }

    .banner-top.style-2 .banner-top__sale .sale-content {
        margin-top: 16px;
        padding: 18px 10px 36px;
        border-radius: 16px;
    }

    .banner-top.style-2 .banner-top__sale .sale-content h6 {
        margin-bottom: 8px;
    }
}

/* Banner stats: tighter spacing (desktop) */
.banner-top.style-2 .banner-top__content .content-list {
    display: flex;
    align-items: flex-start;
    gap: 44px;
    margin-top: 56px;
}

.banner-top.style-2 .banner-top__content .content-list li {
    padding-right: 0;
}

.banner-top.style-2 .banner-top__content .content-list li::after {
    top: 50%;
    right: -22px;
    height: 56px;
    transform: translateY(-50%);
}

/* Banner hero: centered layout on tablet & mobile */
@media (max-width: 1024px) {
    .banner-top.style-2 .banner-top__content {
        text-align: center;
    }

    .banner-top.style-2 .banner-top__content .desc {
        max-width: 640px;
        margin-left: auto;
        margin-right: auto;
        padding-right: 0;
    }

    .banner-top.style-2 .banner-top__content .button {
        margin-top: 34px;
    }

    .banner-top.style-2 .banner-top__content .content-list {
        justify-content: center;
        flex-wrap: wrap;
        gap: 36px;
        margin-top: 48px;
    }

    .banner-top.style-2 .banner-top__content .content-list li {
        padding-right: 0;
        text-align: center;
    }

    .banner-top.style-2 .banner-top__content .content-list li::after {
        right: -18px;
    }

    .banner-top.style-2 .banner-top__sale {
        margin-top: 40px;
        padding-left: 0;
        padding-right: 0;
        text-align: center;
    }
}

/* Mobile: stats in a 2-column grid (3rd item centered below) */
@media (max-width: 767px) {
    .banner-top.style-2 .banner-top__sale {
        margin-top: 20px;
        padding: 0 10px;
    }

    .banner-top.style-2 .banner-top__content .content-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 12px;
        margin-top: 36px;
    }

    .banner-top.style-2 .banner-top__content .content-list li {
        width: auto;
        margin: 0;
        padding: 0;
        text-align: center;
    }

    .banner-top.style-2 .banner-top__content .content-list li::after {
        display: none;
    }

    .banner-top.style-2 .banner-top__content .content-list li:nth-child(3) {
        grid-column: 1 / -1;
    }

    .banner-top.style-2 .banner-top__content .content-list .content_icon {
        max-height: 42px;
    }

    .banner-top.style-2 .banner-top__content .content-list li h5 {
        margin-top: 10px;
        font-size: 17px;
        letter-spacing: 1px;
    }

    .banner-top.style-2 .banner-top__content .content-list li p {
        font-size: 13px;
    }
}

/* ============================================================
   Premium Mining Rigs  (matches the dark magenta design system)
   ============================================================ */
.rigs-head {
    margin-bottom: 6px;
}

.rigs-head__badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    margin-bottom: 16px;
    border: 1px solid rgba(192, 4, 222, 0.45);
    border-radius: 40px;
    background: rgba(192, 4, 222, 0.08);
    color: #e9bbff;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 3px;
    line-height: 1;
    text-transform: uppercase;
}

.rigs-head__badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #c004de;
    box-shadow: 0 0 10px 2px rgba(192, 4, 222, 0.85);
}

.rigs-head .title {
    background: linear-gradient(90deg, #ffffff 0%, #f4d4ff 45%, #c004de 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #ffffff;
}

.rigs-head__divider {
    display: block;
    position: relative;
    width: 140px;
    height: 2px;
    margin: 22px auto 0;
    background: linear-gradient(90deg, transparent, rgba(192, 4, 222, 0.9), transparent);
}

.rigs-head__divider::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    width: 8px;
    height: 8px;
    background: #c004de;
    box-shadow: 0 0 14px 2px rgba(192, 4, 222, 0.85);
    transform: translate(-50%, -50%) rotate(45deg);
}

.creation .rigs-grid {
    align-items: stretch;
}

.creation .rig-card {
    width: calc(25% - 30px);
    margin: 0 15px 30px;
    padding: 14px;
    position: relative;
    background:
        radial-gradient(85% 55% at 50% 0%, rgba(192, 4, 222, 0.20), transparent 62%) padding-box,
        linear-gradient(165deg, #16061f 0%, #0a0211 55%, #12041a 100%) padding-box,
        linear-gradient(150deg, rgba(218, 72, 255, 0.85), rgba(94, 9, 120, 0.25) 45%, rgba(218, 72, 255, 0.7)) border-box;
    border: 1px solid transparent;
    border-radius: 18px;
    box-shadow:
        0 22px 45px -26px rgba(192, 4, 222, 0.65),
        inset 0 0 45px rgba(192, 4, 222, 0.10);
    clip-path: polygon(0 20px, 20px 0, calc(100% - 20px) 0, 100% 20px, 100% calc(100% - 20px), calc(100% - 20px) 100%, 20px 100%, 0 calc(100% - 20px));
    transition: transform 0.45s cubic-bezier(0.2, 0.7, 0.3, 1), box-shadow 0.45s ease;
    will-change: transform;
}

.creation .rig-card:hover {
    transform: translateY(-12px);
    box-shadow:
        0 34px 70px -30px rgba(192, 4, 222, 0.95),
        inset 0 0 60px rgba(192, 4, 222, 0.20);
}

.creation .rig-card>span {
    font-size: 46px;
    opacity: 0.85;
    z-index: 2;
}

.creation .rig-card>span::before {
    color: rgba(218, 72, 255, 0.5);
    transition: color 0.35s ease, text-shadow 0.35s ease;
}

.creation .rig-card:hover>span::before {
    color: #e37bff;
    text-shadow: 0 0 16px rgba(192, 4, 222, 0.9);
}

.creation .rig-card .rig-card__media {
    display: block;
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    background: radial-gradient(120% 100% at 50% 0%, rgba(192, 4, 222, 0.30), rgba(7, 0, 10, 0.95) 70%);
}

.creation .rig-card .rig-card__media::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(7, 0, 10, 0) 50%, rgba(7, 0, 10, 0.75) 100%);
    pointer-events: none;
}

/* Light sweep on hover */
.creation .rig-card .rig-card__media::before {
    content: "";
    position: absolute;
    top: -120%;
    left: -70%;
    width: 55%;
    height: 340%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.16), transparent);
    transform: rotate(24deg);
    transition: left 0.75s ease;
    z-index: 1;
    pointer-events: none;
}

.creation .rig-card:hover .rig-card__media::before {
    left: 130%;
}

.creation .rig-card .rig-card__media img {
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    clip-path: none;
    filter: saturate(1.05) contrast(1.02);
    transition: transform 0.6s cubic-bezier(0.2, 0.7, 0.3, 1), filter 0.6s ease;
}

.creation .rig-card:hover .rig-card__media img {
    transform: scale(1.07);
    filter: saturate(1.2) drop-shadow(0 0 20px rgba(192, 4, 222, 0.45));
}

.rig-card__tier {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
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

.creation .rig-card .box-nft__main .content {
    position: relative;
    bottom: auto;
    left: auto;
    width: 100%;
    height: auto;
    margin-top: 14px;
    padding: 0 4px;
    background: transparent;
    backdrop-filter: none;
    text-align: left;
}

.creation .rig-card .box-nft__main .content .title {
    display: block;
    font-family: "Zen Dots", sans-serif;
    font-size: 17px;
    line-height: 1.35;
    color: #ffffff;
    margin-bottom: 0;
    transition: color 0.3s ease, text-shadow 0.3s ease;
}

.creation .rig-card:hover .box-nft__main .content .title {
    color: #f6d3ff;
    text-shadow: 0 0 20px rgba(192, 4, 222, 0.85);
}

.rig-card__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(192, 4, 222, 0.22);
}

.rig-card__meta {
    color: #b9a5c9;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.6px;
    white-space: nowrap;
}

.rig-card__cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #c004de;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    white-space: nowrap;
    transition: color 0.3s ease;
}

.rig-card__cta i {
    font-size: 10px;
    transition: transform 0.3s ease;
}

.creation .rig-card:hover .rig-card__cta {
    color: #f1b9ff;
}

.creation .rig-card:hover .rig-card__cta i {
    transform: translateX(5px);
}

@media (max-width: 991px) {
    .creation .rig-card .box-nft__main .content .title {
        font-size: 15px;
    }
}

@media (max-width: 767px) {
    .rigs-head__badge {
        padding: 6px 14px;
        font-size: 9px;
        letter-spacing: 2px;
    }    .rigs-head__divider {
        width: 90px;
        margin-top: 16px;
    }

    .creation .rigs-grid {
        margin: 0 -8px;
        margin-top: 28px;
    }

    .creation .rig-card {
        width: calc(50% - 16px);
        margin: 0 8px 16px;
        padding: 10px;
        clip-path: polygon(0 14px, 14px 0, calc(100% - 14px) 0, 100% 14px, 100% calc(100% - 14px), calc(100% - 14px) 100%, 14px 100%, 0 calc(100% - 14px));
    }

    .creation .rig-card>span {
        font-size: 34px;
    }

    .rig-card__tier {
        top: 8px;
        left: 8px;
        padding: 5px 9px;
        font-size: 8px;
        letter-spacing: 1.4px;
    }

    .creation .rig-card .box-nft__main .content {
        margin-top: 10px;
        padding: 0 2px;
    }

    .creation .rig-card .box-nft__main .content .title {
        font-size: 13px;
    }

    .rig-card__foot {
        margin-top: 8px;
        padding-top: 8px;
    }

    .rig-card__meta {
        font-size: 10px;
    }

    .rig-card__cta {
        display: none;
    }
}

/* Document cards: keep two columns on mobile as well (tablet already 2-up) */
@media (max-width: 767px) {
    .document.style-1 .document__content {
        margin: 0 -6px;
        margin-top: 20px;
    }

    .document.style-1 .box-document {
        width: calc(50% - 12px);
        margin: 0 6px 12px;
        padding: 10px;
        background-size: 100% 100%;
    }

    .document.style-1 .box-document:hover {
        margin-top: 0;
    }

    .document.style-1 .box-document .content {
        height: 112px;
        padding: 6px 6px 0;
    }

    .document.style-1 .box-document .content .title {
        font-size: 13px;
        line-height: 1.35;
        margin-bottom: 0;
    }

    .document.style-1 .box-document .content .icon img {
        max-height: 34px;
    }
}

/* ============================================================
   iOS-style visual refresh
   Frosted glass, large radii, soft shadows, spring motion.
   Scoped to .ios-page (page root) so no other page is affected.
   ============================================================ */
.ios-page {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* ---------- Buttons: iOS pills with spring interaction ---------- */
.ios-page .btn-action,
.ios-page .btn-action.style-2 {
    padding: 15px 30px;
    border-radius: 999px;
    transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.35s ease, filter 0.35s ease;
}

.ios-page .btn-action:hover,
.ios-page .btn-action.style-2:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 16px 36px -14px rgba(192, 4, 222, 0.9);
    filter: brightness(1.06);
}

.ios-page .btn-action:active,
.ios-page .btn-action.style-2:active {
    transform: scale(0.97);
    box-shadow: 0 8px 20px -12px rgba(192, 4, 222, 0.8);
}

/* ---------- Hero ---------- */
.ios-page .banner-top.style-2 .banner-top__sale>img {
    filter: drop-shadow(0 34px 55px rgba(192, 4, 222, 0.3));
}

.ios-page .banner-top.style-2 .banner-top__sale .sale-content {
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 26px;
    background:
        radial-gradient(120% 120% at 0% 0%, rgba(192, 4, 222, 0.18), transparent 62%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.025));
    -webkit-backdrop-filter: blur(24px) saturate(160%);
    backdrop-filter: blur(24px) saturate(160%);
    box-shadow:
        0 30px 60px -34px rgba(192, 4, 222, 0.8),
        inset 0 1px 0 rgba(255, 255, 255, 0.16);
}

/* Stats become frosted iOS tiles */
.ios-page .banner-top.style-2 .banner-top__content .content-list {
    gap: 12px;
}

.ios-page .banner-top.style-2 .banner-top__content .content-list li {
    flex: 1 1 0;
    padding: 18px 16px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 20px;
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
    -webkit-backdrop-filter: blur(18px) saturate(150%);
    backdrop-filter: blur(18px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 18px 36px -28px rgba(0, 0, 0, 0.85);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.3s ease;
}

.ios-page .banner-top.style-2 .banner-top__content .content-list li:hover {
    transform: translateY(-4px);
    border-color: rgba(192, 4, 222, 0.35);
}

.ios-page .banner-top.style-2 .banner-top__content .content-list li::after {
    display: none;
}

/* ---------- Feature boxes: frosted glass cards ---------- */
.ios-page .about.style-2 .about__content .tf-box .box-icon {
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 22px;
    background:
        radial-gradient(120% 120% at 12% 8%, rgba(192, 4, 222, 0.22), transparent 60%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(20px) saturate(150%);
    backdrop-filter: blur(20px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 24px 46px -32px rgba(0, 0, 0, 0.9);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
        border-color 0.3s ease, box-shadow 0.3s ease;
}

.ios-page .about.style-2 .about__content .tf-box .box-icon:hover {
    transform: translateY(-6px) scale(1.02);
    border-color: rgba(192, 4, 222, 0.4);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.16),
        0 30px 55px -30px rgba(192, 4, 222, 0.6);
}

/* ---------- Mining rig cards: rounded glass (no notched corners) ---------- */
.ios-page .creation .rig-card {
    clip-path: none;
    border-radius: 28px;
    -webkit-backdrop-filter: blur(20px) saturate(140%);
    backdrop-filter: blur(20px) saturate(140%);
    background:
        radial-gradient(85% 55% at 50% 0%, rgba(192, 4, 222, 0.22), transparent 62%) padding-box,
        linear-gradient(168deg, rgba(32, 10, 44, 0.94), rgba(12, 3, 18, 0.97)) padding-box,
        linear-gradient(150deg, rgba(218, 72, 255, 0.9), rgba(94, 9, 120, 0.25) 45%, rgba(218, 72, 255, 0.75)) border-box;
    box-shadow:
        0 28px 60px -32px rgba(192, 4, 222, 0.7),
        inset 0 1px 0 rgba(255, 255, 255, 0.08),
        inset 0 0 45px rgba(192, 4, 222, 0.1);
    transition: transform 0.55s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.45s ease;
}

.ios-page .creation .rig-card:hover {
    transform: translateY(-10px) scale(1.015);
    box-shadow:
        0 40px 80px -36px rgba(192, 4, 222, 1),
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        inset 0 0 60px rgba(192, 4, 222, 0.22);
}

.ios-page .creation .rig-card .rig-card__media {
    border-radius: 20px;
}

.ios-page .rig-card__tier {
    border-radius: 999px;
}

/* ---------- Document cards: glass tiles ---------- */
.ios-page .document.style-1 .document__content {
    margin: 0 -10px;
    margin-top: 28px;
}

.ios-page .document.style-1 .box-document {
    width: calc(25% - 20px);
    margin: 0 10px 20px;
    padding: 10px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 24px;
    background:
        radial-gradient(120% 120% at 0% 0%, rgba(192, 4, 222, 0.14), transparent 62%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(18px) saturate(150%);
    backdrop-filter: blur(18px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.1),
        0 22px 40px -30px rgba(0, 0, 0, 0.9);
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
        border-color 0.3s ease, box-shadow 0.3s ease;
}

.ios-page .document.style-1 .box-document:hover {
    margin-top: 0;
    transform: translateY(-6px);
    border-color: rgba(192, 4, 222, 0.35);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.14),
        0 28px 55px -32px rgba(192, 4, 222, 0.7);
}

.ios-page .document.style-1 .box-document .content {
    clip-path: none;
    border-radius: 18px;
    background: rgba(192, 4, 222, 0.08);
    height: 150px;
}

@media (max-width: 1024px) {
    .ios-page .document.style-1 .box-document {
        width: calc(50% - 20px);
    }
}

@media (max-width: 767px) {
    .ios-page .document.style-1 .document__content {
        margin: 0 -8px;
        margin-top: 20px;
    }

    .ios-page .document.style-1 .box-document {
        width: calc(50% - 16px);
        margin: 0 8px 14px;
        padding: 8px;
    }

    .ios-page .document.style-1 .box-document .content {
        height: 118px;
    }
}

/* ---------- FAQ: iOS grouped list ---------- */
.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle {
    padding: 20px 22px;
    margin-bottom: 14px;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 20px;
    background: linear-gradient(160deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(18px) saturate(150%);
    backdrop-filter: blur(18px) saturate(150%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
    transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1),
        border-color 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle::before {
    display: none;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle:hover {
    border-color: rgba(192, 4, 222, 0.35);
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active {
    padding: 20px 22px;
    border-color: rgba(192, 4, 222, 0.55);
    background: linear-gradient(160deg, rgba(192, 4, 222, 0.22), rgba(192, 4, 222, 0.05));
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.14),
        0 20px 44px -30px rgba(192, 4, 222, 0.85);
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-title {
    padding-right: 34px;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-title::after {
    color: rgba(255, 255, 255, 0.55);
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active .toggle-title {
    color: #f0c9ff;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active .toggle-title::after {
    color: #e37bff;
}

.ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-content {
    font-size: 15px;
    line-height: 1.6;
    color: rgba(246, 246, 246, 0.65);
    padding-right: 34px;
}

.ios-page .section-faq.style-2 .faq__images img {
    animation: ios-float 6s ease-in-out infinite alternate;
    filter: drop-shadow(0 30px 45px rgba(192, 4, 222, 0.35));
}

@keyframes ios-float {
    from {
        transform: translateY(-8px) rotate(-1.2deg);
    }

    to {
        transform: translateY(8px) rotate(1.2deg);
    }
}

/* ---------- Join community: large glass panel ---------- */
.ios-page .join-now__main {
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 32px;
    background:
        radial-gradient(90% 120% at 50% 0%, rgba(192, 4, 222, 0.28), transparent 65%),
        linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
    -webkit-backdrop-filter: blur(22px) saturate(150%);
    backdrop-filter: blur(22px) saturate(150%);
    box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 40px 80px -50px rgba(192, 4, 222, 0.9);
}

.ios-page .join-now__main p {
    color: rgba(246, 246, 246, 0.65);
    font-size: 17px;
    line-height: 1.6;
}

/* ---------- Mobile polish ---------- */
@media (max-width: 767px) {
    .ios-page .banner-top.style-2 .banner-top__content .content-list li {
        padding: 14px 8px;
        border-radius: 18px;
    }

    .ios-page .creation .rig-card {
        border-radius: 22px;
    }

    .ios-page .creation .rig-card .rig-card__media {
        border-radius: 16px;
    }

    .ios-page .document.style-1 .box-document .content {
        height: auto;
        min-height: 118px;
        padding: 12px 6px 8px;
        gap: 8px;
    }

    /* Touch devices: show the download link without needing hover */
    .ios-page .document.style-1 .box-document .content .icon {
        opacity: 1;
        visibility: visible;
        margin-bottom: 0;
    }

    .ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle,
    .ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle.active {
        padding: 16px 18px;
        border-radius: 18px;
    }

    .ios-page .section-faq.style-2 .faq__content .flat-tabs .content-tab .flat-toggle .toggle-title {
        padding-right: 30px;
    }

    .ios-page .join-now__main {
        border-radius: 26px;
    }
}
</style>
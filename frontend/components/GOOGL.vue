<template>
    
    <div class="dashboard__main">
      <div class="row">
        <div class="col-md-6">
          <a href="#" @click.prevent="goBack" :title="'Back'"><i class="fa-solid fa-arrow-left"></i></a>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 m-auto">
          <!-- Topbar part start here -->
          <div class="top_navbar">
            <div class="row">
              <div class="col-10">
                <div class="top_left">
                  <div>
                    <a class="" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                      <img src="assets/images/arrow.png" alt="">
                    </a>
                  </div>
                  <!-- Coin title -->
                  <h1> GOOGL
                     <!-- <span>+0.10%</span> -->
                    </h1>
                </div>
              </div>
              <div class="col-2 d-flex justify-content-end align-items-center">
                <div class="top_right">
                  <div class="candle_icon pc_view">
                    <a href="#">
                      <img src="assets/images/candle_dark.png" class="candle_light" alt="">
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Topbar part end here -->

          <!-- Two charts on the same line -->
          <div class="charts_row row g-2">
            <!-- TradingView (interactive) -->
            <div class="col-12 col-md-12">
              <div class="tradingview-widget-container" id="inactiveDiv">
                <div id="tradingview_e223c"></div>
              </div>
            </div>
            <!-- Investing.com (second chart) -->
            <!-- <div class="col-12 col-md-6">
              <div class="investing_wrap">
                <iframe src="https://ssltvc.investing.com/?pair_ID=6369&height=480&width=650&interval=300&plotStyle=area&domain_ID=1&lang_ID=1&timezone_ID=7" width="650" height="480" frameborder="0" loading="lazy" referrerpolicy="no-referrer" title="GOOGL chart" style="border:1px solid #d9dee8;border-radius:8px;max-width:100%"></iframe>
              </div>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted } from 'vue';
  
  function goBack() {
    history.back();
  }
  
  onMounted(() => {
    new TradingView.widget({
      "autosize": true,
      "symbol": "NASDAQ:GOOGL",
      "interval": "1",
      "timezone": "Etc/UTC",
      "theme": "dark",
      "style": "1",
      "locale": "en",
      "toolbar_bg": "#f1f3f6",
      "enable_publishing": false,
      "backgroundColor": "rgba(8, 19, 34, 1)",
      "hide_top_toolbar": true,
      "hide_legend": true,
      "save_image": false,
      "container_id": "tradingview_e223c"
    });
  });
  </script>
  
  <style scoped>
  /* Add your styles here */
  .dashboard__main {
    padding: 20px;
  }
  
  .top_navbar {
    background-color: #333;
    padding: 10px;
  }
  
  .top_left h1 {
    font-size: 18px;
    color: #fff;
  }
  
  .day_filter {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
  }
  
  .btn_day_filter {
    padding: 10px 20px;
    border: none;
    background-color: #ddd;
    cursor: pointer;
  }
  
  .btn_day_filter.active {
    background-color: #007bff;
    color: #fff;
  }
  
  .withdraw_form {
    margin-top: 20px;
  }
  
  .trade_confirm {
    margin-top: 10px;
  }

  .dashboard__main {
	padding: 0px;
  }

  .charts_row {
    margin: 0;
  }

  .tradingview-widget-container {
    width: 100%;
  }

  .investing_wrap {
    width: 100%;
  }

  .investing_wrap iframe {
    width: 100%;
    max-width: 100%;
    height: 480px;
    display: block;
  }

  @media (max-width: 767.98px) {
    .investing_wrap iframe {
      height: 360px;
    }
    .charts_row :deep(.tradingview-widget-container iframe) {
      min-height: 40vh;
    }
  }
  </style>
  "
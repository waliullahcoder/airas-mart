<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --am-green-900:#0a5a1f; --am-green-700:#0f7a2c; --am-green-600:#139238; --am-green-50:#eef8f0;
  --am-red:#e5282b; --am-yellow:#f8c21c; --ink:#1d2b22; --ink-soft:#5b6b61; --line:#e3ebe5; --bg:#f6f8f6;
  --airas-green-50:var(--am-green-50); --airas-red:var(--am-red);
}
body{font-family:'Poppins',system-ui,sans-serif;color:var(--ink);background:var(--bg)}
.am-ico{width:22px;text-align:center}

/* ---------- Top bar ---------- */
.am-top{background:var(--am-green-900);color:#fff;font-size:13px;font-weight:500}
.am-top-inner{display:flex;justify-content:space-between;align-items:center;padding:10px 0;gap:16px}
.am-top-group{display:flex;align-items:center;flex-wrap:wrap}
.am-top-item{display:flex;align-items:center;gap:8px;padding:0 18px;border-left:1px solid rgba(255,255,255,.35);color:#fff;text-decoration:none;white-space:nowrap}
.am-top-group > .am-top-item:first-child{border-left:0;padding-left:0}
.am-top-item i{font-size:16px}
.am-top-item .fa-shield-halved,.am-top-item .fa-circle-check{color:var(--am-yellow)}

/* ---------- Middle header ---------- */
.header-middle.am-mid{background:#fff;padding:12px 0}
.header-logo img{height:64px;width:auto}
.search-box{position:relative;width:100%;height:50px;border:1.5px solid var(--am-green-700);border-radius:999px;background:#fff}
.search-box .form-control{height:100%;border:0;background:transparent;border-radius:999px;padding:0 80px 0 26px;font-size:15px;box-shadow:none!important}
.search-submit{position:absolute;right:0;top:0;bottom:0;width:70px;border:0;background:var(--am-green-700);color:#fff;font-size:20px;border-radius:0 999px 999px 0;transition:background .15s}
.search-submit:hover{background:var(--am-green-900)}
.search-results-box{position:absolute;top:calc(100% + 8px);left:0;right:0;z-index:1050;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 14px 32px rgba(10,90,31,.15);max-height:420px;overflow:auto}
.search-results-box:empty{display:none}
#search-results ul,#mobile-search-results ul{list-style:none;margin:0;padding:0}
#search-results .list-group-item,#mobile-search-results .list-group-item{border-color:var(--line);transition:background-color .15s}
#search-results .list-group-item:hover,#mobile-search-results .list-group-item:hover{background:var(--am-green-50)}
#search-results img,#mobile-search-results img{border-radius:8px;object-fit:cover;border:1px solid var(--line)}
#search-results strong,#mobile-search-results strong{color:var(--ink);font-size:13px}
#search-results small,#mobile-search-results small{color:var(--ink-soft)}
#search-results .text-end strong,#mobile-search-results .text-end strong{color:var(--am-red)}
.header-action, .header-action:hover{
    background:none;
}
.header-action.cart-icon i:hover,.header-action .cart-count:hover{
    color: green !important;
}
.header-actions{display:flex;align-items:center;gap:22px}
.header-action{position:relative;display:flex;flex-direction:column;align-items:center;gap:2px;color:var(--ink);font-size:13px;font-weight:500;text-decoration:none}
.header-action > i{font-size:26px;color:var(--am-green-700)}
.badge-count,.cart-count{position:absolute;top:-8px;right:-2px;min-width:20px;height:20px;padding:0 5px;border-radius:50%;background:var(--am-red);color:#fff;font-size:11px;font-weight:700;display:grid;place-items:center;line-height:1}
.am-account{position:relative}
.am-account-btn{display:flex;align-items:center;gap:8px;border:1.5px solid var(--am-green-700);color:var(--am-green-900);background:#fff;border-radius:10px;padding:10px 14px;font-size:14px;font-weight:600;text-decoration:none}
.am-account-btn i:first-child{font-size:20px}
.am-account-menu{display:none;position:absolute;right:0;top:100%;min-width:190px;background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 14px 32px rgba(0,0,0,.12);padding:6px;z-index:1050}
.am-account:hover .am-account-menu{display:block}
.am-account-menu a{display:block;padding:9px 12px;border-radius:8px;color:var(--ink);font-size:14px;text-decoration:none}
.am-account-menu a:hover{background:var(--am-green-50);color:var(--am-green-900)}
.hamburger{background:none;border:0;display:flex;flex-direction:column;gap:5px;padding:6px}
.hamburger span{width:24px;height:2.5px;background:var(--am-green-700);border-radius:2px}

/* ---------- Nav bar ---------- */
.am-nav{background:linear-gradient(90deg,#0a5a1f,#118a34 55%,#0a5a1f);color:#fff;position:relative;z-index:1040}
.am-nav-inner{display:flex;align-items:stretch;height:54px}
.am-allcat{position:relative;display:flex}
.am-allcat-btn{display:flex;align-items:center;gap:12px;padding:0 22px 0 0;color:#fff;font-weight:600;font-size:15px;background:none;border:0;cursor:pointer}
.am-allcat-btn .fa-bars{font-size:20px}
.am-allcat-btn .fa-chevron-down{font-size:11px}
.am-menu{display:flex;align-items:stretch;list-style:none;margin:0 0 0 auto;padding:0;flex:1;justify-content:space-around}
.am-menu > li{position:relative;display:flex}
.am-menu-link{display:flex;align-items:center;gap:8px;padding:0 14px;color:#fff;font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;transition:background .15s}
.am-menu-link:hover{background:rgba(255,255,255,.1);color:#fff}
.am-menu-link.active{background:rgba(255,255,255,.13);box-shadow:inset 0 -3px 0 var(--am-yellow);color:var(--am-yellow)}
.am-menu-link i{font-size:18px;color:#fff!important}
.am-menu-link.active i{color:var(--am-yellow)!important}
.am-more-panel{display:none;position:absolute;top:100%;right:0;min-width:210px;background:#fff;border-radius:0 0 12px 12px;box-shadow:0 14px 32px rgba(0,0,0,.15);padding:6px;z-index:1050}
.am-more:hover .am-more-panel{display:block}
.am-more-panel a{display:block;padding:9px 12px;border-radius:8px;color:var(--ink);font-size:14px;text-decoration:none}
.am-more-panel a:hover{background:var(--am-green-50)}

/* All-categories mega panel (CSS-only hover) */
.am-mega{display:none;position:absolute;top:100%;left:0;width:270px;background:#fff;border-radius:0 0 14px 14px;box-shadow:0 18px 40px rgba(0,0,0,.18);color:var(--ink)}
.am-allcat:hover .am-mega{display:block}
.am-mega-list{list-style:none;margin:0;padding:8px}
.am-mega-list > li{position:static}
.am-mega-list > li > a{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:10px;color:var(--ink);font-size:14px;font-weight:500;text-decoration:none}
.am-mega-list > li:hover > a{background:var(--am-green-50);color:var(--am-green-900)}
.am-mega-list .am-caret{margin-left:auto;font-size:11px;color:var(--ink-soft)}
.am-mega-sub{display:none;position:absolute;top:0;left:100%;width:640px;min-height:100%;background:#fff;border-radius:0 14px 14px 0;box-shadow:12px 18px 40px rgba(0,0,0,.14);padding:18px}
.am-mega-list > li:hover > .am-mega-sub{display:block}
.am-mega-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:4px 16px}
.am-mega-grid a{display:flex;align-items:center;gap:10px;padding:8px;border-radius:8px;color:var(--ink);font-size:13px;text-decoration:none}
.am-mega-grid a:hover{background:var(--am-green-50);color:var(--am-green-900)}
.am-mega-grid img{width:28px;height:28px;object-fit:cover;border-radius:6px}
.am-mega-more{display:inline-block;margin-top:10px;color:var(--am-green-700);font-weight:600;font-size:13px;text-decoration:none}

/* ---------- Delivery ticker ---------- */
.news-ticker{display:flex;align-items:center;margin:0;padding:6px 0;background:#fff;border-bottom:1px solid var(--line)}
.news-label{background:var(--am-red)!important;margin-left:16px}
.news-group h6{margin:0;font-size:13px;color:var(--ink-soft)}
.news-group{padding-top:0!important}

/* ---------- Hero (compact) ---------- */
.am-hero{padding:8px 0}
.am-hero-grid{display:grid;grid-template-columns:272px minmax(0,1fr);gap:10px}
.am-side{background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(10,90,31,.08);overflow:hidden}
.am-side h3{margin:0;padding:10px 14px;background:#f3f7f4;font-size:16px;font-weight:700}
.am-side ul{list-style:none;margin:0;padding:4px 6px 6px}
.am-side a{display:flex;align-items:center;gap:10px;padding:6px 8px;border-radius:8px;font-size:13px;color:var(--ink);text-decoration:none}
.am-side a:hover{background:var(--am-green-50);color:var(--am-green-900)}
.am-side .am-caret{margin-left:auto;font-size:11px;color:var(--ink-soft)}
.am-side .am-ico{font-size:17px}
.am-hero-main{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(10,90,31,.1);min-width:0}
.am-hero-main .swiper{border-radius:16px}
.am-hero-main .swiper-slide img{width:100%;height:320px;object-fit:cover;display:block}
.am-hero-main .swiper-arrow-btn{position:absolute;top:50%;transform:translateY(-50%);z-index:5;width:38px;height:38px;border-radius:50%;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.18);display:grid;place-items:center;cursor:pointer}
.am-hero-main .swiper-button-prev{left:10px}.am-hero-main .swiper-button-next{right:10px}
.am-hero-main .swiper-button-next svg{transform:scaleX(-1)}
.am-hero-main .swiper-button-prev::after,.am-hero-main .swiper-button-next::after{display:none}
.am-hero-main .swiper-pagination{bottom:10px!important}
.am-hero-main .swiper-pagination-bullet{width:10px;height:10px;background:#cfd8d2;opacity:1}
.am-hero-main .swiper-pagination-bullet-active{width:24px;border-radius:6px;background:var(--am-green-700)}
/* fallback coded hero */
.am-hero-fallback{min-height:300px;padding:24px 36px;background:radial-gradient(circle at 80% 30%,#e9f6c8,transparent 55%),linear-gradient(120deg,#f1f9e4,#d6efc0);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;gap:8px}
.am-pill{display:inline-block;background:var(--am-green-700);color:#fff;font-weight:600;font-size:15px;padding:5px 16px;border-radius:999px}
.am-hero-fallback h2{font-size:clamp(24px,3.2vw,36px);line-height:1.15;font-weight:800;color:var(--am-green-900);margin:4px 0 0}
.am-hero-fallback h2 em{display:block;font-style:normal;color:var(--am-red)}
.am-hero-fallback p{font-size:16px;margin:4px 0 6px}.am-hero-fallback p b{color:var(--am-green-700)}
.am-btn-green{display:inline-flex;align-items:center;gap:10px;background:var(--am-green-700);color:#fff;font-weight:600;font-size:15px;padding:9px 24px;border-radius:999px;text-decoration:none}
.am-btn-green:hover{background:var(--am-green-900);color:#fff}

/* ---------- Feature strip ---------- */
.am-features{display:grid;grid-template-columns:repeat(5,1fr);background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(10,90,31,.07);margin-bottom:14px}
.am-feature{display:flex;align-items:center;justify-content:center;gap:14px;padding:16px 10px;border-left:1px solid var(--line)}
.am-feature:first-child{border-left:0}
.am-feature i{font-size:34px;color:var(--am-green-700)}
.am-feature b{display:block;font-size:14px;font-weight:600}
.am-feature small{color:var(--ink-soft);font-size:13px}

/* ---------- Category tiles ---------- */
.am-tiles{padding-bottom:14px}
.am-tile{position:relative;display:block;height:136px;border-radius:14px;overflow:hidden;padding:12px 14px;color:var(--ink);text-decoration:none;box-shadow:0 2px 10px rgba(0,0,0,.08)}
.am-tile img{
    position:absolute;
    right:6px;
    top:6px;
    width:100%;
    height:50%;
    border-radius:20px;
    object-fit:contain;
    transition:transform .3s
}
.am-tile:hover img{transform:scale(1.06)}
.am-tile-name{position:absolute;left:14px;bottom:36px;font-weight:700;font-size:15px;max-width:60%;line-height:1.2}
.am-tile-offer{position:absolute;left:14px;bottom:12px;font-size:13px;font-weight:500}
.am-tile-go{position:absolute;right:10px;bottom:10px;width:26px;height:26px;border-radius:50%;background:var(--am-green-900);color:#fff;display:grid;place-items:center;font-size:12px}
.am-c0{background:linear-gradient(135deg,#fde8e4,#fbd3cf)}.am-c1{background:linear-gradient(135deg,#e1f0fb,#c9e3f7)}
.am-c2{background:linear-gradient(135deg,#fdf1d0,#fbe3a4)}.am-c3{background:linear-gradient(135deg,#ece3fa,#d9c9f3)}
.am-c4{background:linear-gradient(135deg,#e3f6d2,#c9ecaa)}.am-c5{background:linear-gradient(135deg,#dfeafa,#c6d9f4)}
.am-c6{background:linear-gradient(135deg,#e6f5e8,#cde9d1)}

/* ---------- Promo banners ---------- */
.am-promos{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;padding-bottom:18px}
.am-promo{position:relative;overflow:hidden;min-height:140px;border-radius:14px;padding:22px 26px;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;gap:6px;text-decoration:none;color:#fff}
.am-promo h4{margin:0;font-size:25px;font-weight:700;line-height:1.15}
.am-promo p{margin:0;font-size:20px;font-weight:700}
.am-promo > i{position:absolute;right:22px;top:50%;transform:translateY(-50%);font-size:84px;opacity:.95}
.am-promo-btn{margin-top:8px;display:inline-block;padding:6px 16px;border-radius:999px;font-weight:700;font-size:14px}
.am-promo-1{background:linear-gradient(120deg, #4aeb75, #8dffb1)}

.am-promo-1 > i{color:var(--am-yellow)}.am-promo-1 .am-promo-btn{background:var(--am-yellow);color:var(--ink)}
.am-promo-2{background:linear-gradient(120deg,#f8c21c,#fddc6a);color:var(--ink)}.am-promo-2 h4{color:var(--am-red);font-size:34px;font-weight:800}.am-promo-2 > i{color:var(--am-red)}.am-promo-2 .am-promo-btn{background:var(--am-red);color:#fff}
.am-promo-3{background:linear-gradient(120deg, #88dd9e, #0cfd4d)}.am-promo-3 > i{color:#fff}.am-promo-3 .am-promo-btn{background:var(--am-yellow);color:var(--ink)}

/* ---------- Product / section cards ---------- */
.section-card{background:#fff;border-radius:16px;padding:18px;box-shadow:0 2px 12px rgba(10,90,31,.07)}
.section-header{display:flex;justify-content:space-between;align-items:center}
.section-title{font-weight:700;position:relative;padding-left:14px;margin:0;font-size:19px}
.section-title::before{content:"";position:absolute;left:0;top:12%;height:76%;width:4px;border-radius:4px;background:var(--am-green-700)}
.section-link{font-size:13px;font-weight:600;color:var(--am-green-700);text-decoration:none;border:1px solid var(--am-green-700);padding:4px 14px;border-radius:999px}
.section-link:hover{background:var(--am-green-700);color:#fff}
.header-image-wrapper img{width:100%;border-radius:12px;margin-bottom:12px}
.product-card .add-to-cart{background:var(--am-green-700);border-color:var(--am-green-700);border-radius:999px;font-weight:600}
.product-card .add-to-cart:hover{background:var(--am-green-900)}
.product-card-price ins{color:var(--am-red);text-decoration:none;font-weight:700}
.author-section .swiper-slide{height:auto;display:flex}
.author-section .author-card{display:flex;flex-direction:column;align-items:center;width:100%;padding:8px;background:#fff;border:1px solid var(--line);border-radius:14px;text-decoration:none;transition:transform .2s,box-shadow .2s}
.author-section .author-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(10,90,31,.12)}
.author-section .author-card-img{width:100%;aspect-ratio:3/2;border-radius:10px;overflow:hidden;background:var(--am-green-50);display:grid;place-items:center}
.author-section .author-card-img img{width:80%;height:90%;object-fit:cover}
.author-section .author-card-text{margin:8px 0 2px;width:100%;font-size:13px;font-weight:600;color:var(--ink);text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.author-section .author-card:hover .author-card-text{color:var(--am-green-700)}

/* ---------- Mobile sidebar ---------- */
.sidebar-header{background:var(--am-green-900);color:#fff}

/* ---------- Responsive ---------- */
@media (max-width:1199.98px){.am-feature{flex-direction:column;text-align:center;gap:6px}.am-feature i{font-size:28px}}
@media (max-width:991.98px){
  .header-logo img{height:44px}.header-middle.am-mid{padding:10px 0 8px}
  .am-hero-grid{grid-template-columns:1fr}.am-side{display:none}
  .am-hero-main .swiper-slide img{height:200px}
  .am-features{display:flex;overflow-x:auto;scrollbar-width:none}.am-feature{flex:0 0 190px;flex-direction:row;text-align:left}
  .am-promos{grid-template-columns:1fr}.am-promo > i{font-size:64px}
  .am-hero-fallback{min-height:220px;padding:20px}
}
@media (max-width:575.98px){.am-tile{height:120px}.am-tile-name{font-size:13px}.section-card{padding:12px}}
</style>
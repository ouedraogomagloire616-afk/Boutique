<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("Angelstore")</title>
    <style>
      :root {
  --bg:#0c0c0f; --surface:#16161d; --surface2:#1e1e28; --border:#2a2a38;
  --accent:#ff6b35; --accent2:#ffd60a; --green:#22c55e; --red:#ef4444;
  --blue:#3b82f6; --purple:#a78bfa; --text:#f0f0f5; --muted:#6b6b80; --card:#1a1a24;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden;}

/* ── SCROLLBAR ── */
::-webkit-scrollbar{width:6px;} ::-webkit-scrollbar-track{background:var(--bg);}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px;}

/* ── NAV ── */
nav{position:sticky;top:0;z-index:100;display:flex;align-items:center;justify-content:space-between;
  padding:0 1.5rem;height:60px;background:rgba(12,12,15,.92);backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);}
.logo{font-family:'Syne',sans-serif;font-weight:800;font-size:1.3rem;color:var(--accent);cursor:pointer;}
.logo span{color:var(--accent2);}
.nav-center{display:flex;gap:.2rem;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:3px;}
.nav-tab{padding:.38rem .9rem;border-radius:7px;border:none;background:transparent;color:var(--muted);
  font-family:'DM Sans',sans-serif;font-size:.82rem;font-weight:500;cursor:pointer;transition:all .2s;white-space:nowrap;}
.nav-tab.active,.nav-tab:hover{background:var(--accent);color:#fff;}
.nav-right{display:flex;align-items:center;gap:.6rem;}
.icon-btn{position:relative;background:var(--surface2);border:1px solid var(--border);color:var(--text);
  padding:.45rem .75rem;border-radius:9px;cursor:pointer;font-size:.85rem;transition:border-color .2s;}
.icon-btn:hover{border-color:var(--accent);}
.badge{position:absolute;top:-5px;right:-5px;background:var(--accent);color:#fff;border-radius:50%;
  width:17px;height:17px;font-size:.6rem;font-weight:700;display:flex;align-items:center;justify-content:center;}
.avatar-btn{width:34px;height:34px;border-radius:50%;background:var(--accent);border:2px solid var(--accent);
  color:#fff;font-weight:700;font-size:.85rem;cursor:pointer;display:flex;align-items:center;justify-content:center;}

/* ── PAGES ── */
.page{display:none;animation:fadeUp .3s ease;}
.page.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}

/* ── FORM ── */
.form-group{margin-bottom:.9rem;}
.form-group label{display:block;font-size:.78rem;color:var(--muted);margin-bottom:.35rem;font-weight:500;}
.form-group input,.form-group select,.form-group textarea{width:100%;background:var(--surface2);
  border:1px solid var(--border);border-radius:10px;padding:.6rem .9rem;
  color:var(--text);font-family:'DM Sans',sans-serif;font-size:.88rem;outline:none;transition:border-color .2s;}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:var(--accent);}
.form-group textarea{resize:vertical;min-height:80px;}
.form-group select option{background:var(--surface2);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:.8rem;}

/* ── BUTTONS ── */
.btn{padding:.65rem 1.2rem;border-radius:10px;border:none;cursor:pointer;
  font-family:'DM Sans',sans-serif;font-weight:600;font-size:.88rem;transition:all .2s;}
.btn-primary{background:var(--accent);color:#fff;}
.btn-primary:hover{opacity:.85;}
.btn-secondary{background:transparent;border:1px solid var(--border);color:var(--muted);}
.btn-secondary:hover{border-color:var(--text);color:var(--text);}
.btn-outline{background:transparent;border:1px solid var(--accent);color:var(--accent);}
.btn-outline:hover{background:var(--accent);color:#fff;}
.btn-block{width:100%;display:block;padding:.75rem;}
.btn-green{background:var(--green);color:#fff;}
.btn-green:hover{opacity:.85;}

/* ── HERO ── */
.hero{padding:4rem 2rem 2rem;text-align:center;position:relative;overflow:hidden;}
.hero::before{content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse 70% 50% at 50% 0%,rgba(255,107,53,.13) 0%,transparent 70%);}
.hero h1{font-family:'Syne',sans-serif;font-size:clamp(2rem,4.5vw,3.5rem);font-weight:800;line-height:1.1;margin-bottom:.9rem;}
.hero h1 em{color:var(--accent);font-style:normal;}
.hero p{color:var(--muted);font-size:1rem;max-width:500px;margin:0 auto 1.8rem;}
.search-bar{display:flex;gap:.4rem;max-width:500px;margin:0 auto 1.5rem;
  background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:5px 5px 5px .9rem;}
.search-bar input{flex:1;background:transparent;border:none;outline:none;color:var(--text);font-family:'DM Sans',sans-serif;font-size:.9rem;}
.search-bar input::placeholder{color:var(--muted);}

/* ── FILTERS ── */
.filters{display:flex;gap:.4rem;flex-wrap:wrap;padding:0 2rem 1.2rem;justify-content:center;}
.filter-chip{padding:.35rem .85rem;border-radius:999px;border:1px solid var(--border);
  background:var(--surface);color:var(--muted);font-size:.8rem;cursor:pointer;transition:all .2s;}
.filter-chip.active,.filter-chip:hover{background:var(--accent);border-color:var(--accent);color:#fff;}

/* ── SECTION ── */
.section-title{font-family:'Syne',sans-serif;font-size:1.15rem;font-weight:700;padding:0 2rem .9rem;}

/* ── PRODUCTS GRID ── */
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:.9rem;padding:0 2rem 3rem;}
.product-card{background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden;
  cursor:pointer;transition:transform .25s,border-color .25s;}
.product-card:hover{transform:translateY(-3px);border-color:var(--accent);}
.product-img{height:150px;display:flex;align-items:center;justify-content:center;font-size:2.8rem;position:relative;}
.product-badge{position:absolute;top:8px;right:8px;background:var(--accent2);color:#000;
  font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:999px;}
.product-info{padding:.8rem;}
.product-shop{font-size:.7rem;color:var(--accent);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.2rem;}
.product-name{font-family:'Syne',sans-serif;font-size:.9rem;font-weight:600;margin-bottom:.4rem;line-height:1.3;}
.product-stars{color:var(--accent2);font-size:.75rem;margin-bottom:.4rem;}
.product-footer{display:flex;justify-content:space-between;align-items:center;}
.product-price{font-size:1rem;font-weight:700;color:var(--accent2);}
.add-btn{background:var(--accent);color:#fff;border:none;padding:.38rem .75rem;
  border-radius:7px;cursor:pointer;font-size:.78rem;font-weight:600;transition:opacity .2s;}
.add-btn:hover{opacity:.85;}

/* ── PRODUCT DETAIL ── */
.product-detail{padding:2rem;max-width:900px;margin:0 auto;}
.detail-back{display:flex;align-items:center;gap:.4rem;color:var(--muted);font-size:.85rem;
  cursor:pointer;margin-bottom:1.5rem;}
.detail-back:hover{color:var(--text);}
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-bottom:2rem;}
@media(max-width:600px){.detail-grid{grid-template-columns:1fr;}}
.detail-img{background:var(--card);border:1px solid var(--border);border-radius:16px;
  height:280px;display:flex;align-items:center;justify-content:center;font-size:5rem;}
.detail-info h2{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;margin-bottom:.5rem;}
.detail-price{font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:var(--accent2);margin-bottom:1rem;}
.detail-shop-link{display:flex;align-items:center;gap:.5rem;padding:.6rem;
  background:var(--surface);border:1px solid var(--border);border-radius:10px;
  margin-bottom:1rem;cursor:pointer;}
.detail-shop-link:hover{border-color:var(--accent);}
.stars-row{display:flex;align-items:center;gap:.5rem;margin-bottom:.8rem;}
.star-btn{background:none;border:none;font-size:1.4rem;cursor:pointer;opacity:.4;transition:opacity .2s;}
.star-btn.active,.star-btn:hover{opacity:1;}

/* ── REVIEWS ── */
.reviews-section{margin-top:2rem;}
.reviews-section h3{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;margin-bottom:1rem;}
.review-card{background:var(--card);border:1px solid var(--border);border-radius:12px;
  padding:.9rem;margin-bottom:.7rem;}
.review-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:.4rem;}
.review-author{font-weight:600;font-size:.88rem;}
.review-date{font-size:.75rem;color:var(--muted);}
.review-stars{color:var(--accent2);font-size:.8rem;margin-bottom:.3rem;}
.review-text{font-size:.85rem;color:var(--muted);}
.review-form{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:1.2rem;margin-top:1rem;}
.review-form h4{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;margin-bottom:.8rem;}

/* ── SHOPS ── */
.shops-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:.9rem;padding:0 2rem 3rem;}
.shop-card{background:var(--card);border:1px solid var(--border);border-radius:14px;
  padding:1.2rem;transition:border-color .25s;}
.shop-card:hover{border-color:var(--accent2);}
.shop-header{display:flex;align-items:center;gap:.8rem;margin-bottom:.8rem;}
.shop-avatar{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;
  font-size:1.5rem;background:var(--surface2);border:1px solid var(--border);flex-shrink:0;}
.shop-name{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;}
.shop-meta{font-size:.75rem;color:var(--muted);margin-top:.12rem;}
.shop-stats{display:flex;gap:.4rem;flex-wrap:wrap;}
.stat-pill{background:var(--surface2);border:1px solid var(--border);border-radius:7px;
  padding:.3rem .6rem;font-size:.72rem;color:var(--muted);}
.stat-pill strong{color:var(--text);}

/* ── DASHBOARD ── */
.dashboard{padding:1.5rem 2rem;}
.dash-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;}
.dash-header h2{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;}
.kpi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:.9rem;margin-bottom:1.5rem;}
.kpi-card{background:var(--card);border:1px solid var(--border);border-radius:12px;
  padding:1.1rem;position:relative;overflow:hidden;}
.kpi-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:var(--accent);}
.kpi-card:nth-child(2)::after{background:var(--accent2);}
.kpi-card:nth-child(3)::after{background:var(--green);}
.kpi-card:nth-child(4)::after{background:var(--purple);}
.kpi-label{font-size:.73rem;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;}
.kpi-value{font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800;margin:.25rem 0 .15rem;}
.kpi-change{font-size:.73rem;color:var(--green);}
.kpi-change.down{color:var(--red);}
.dash-cols{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;}
@media(max-width:700px){.dash-cols{grid-template-columns:1fr;}}
.panel{background:var(--card);border:1px solid var(--border);border-radius:12px;overflow:hidden;}
.panel-head{display:flex;justify-content:space-between;align-items:center;
  padding:.9rem 1.1rem;border-bottom:1px solid var(--border);}
.panel-head h3{font-family:'Syne',sans-serif;font-size:.9rem;font-weight:700;}
.panel-head span{font-size:.75rem;color:var(--accent);cursor:pointer;}
.stock-table{width:100%;border-collapse:collapse;}
.stock-table th{font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);
  padding:.55rem 1rem;text-align:left;border-bottom:1px solid var(--border);}
.stock-table td{padding:.65rem 1rem;font-size:.83rem;border-bottom:1px solid rgba(42,42,56,.5);}
.stock-table tr:last-child td{border-bottom:none;}
.stock-bar-wrap{background:var(--surface2);border-radius:4px;height:5px;width:70px;}
.stock-bar{height:100%;border-radius:4px;background:var(--green);}
.stock-bar.low{background:var(--accent);}
.stock-bar.critical{background:var(--red);}
.status-badge{display:inline-block;padding:2px 7px;border-radius:999px;font-size:.7rem;font-weight:600;}
.status-badge.active{background:rgba(34,197,94,.15);color:var(--green);}
.status-badge.low{background:rgba(255,107,53,.15);color:var(--accent);}
.status-badge.out{background:rgba(239,68,68,.15);color:var(--red);}
.order-list{list-style:none;}
.order-item{display:flex;justify-content:space-between;align-items:center;
  padding:.7rem 1.1rem;border-bottom:1px solid rgba(42,42,56,.5);}
.order-item:last-child{border-bottom:none;}
.order-id{font-size:.75rem;color:var(--muted);}
.order-name{font-size:.85rem;font-weight:500;}
.order-amount{font-size:.88rem;font-weight:700;color:var(--accent2);}
.order-status{font-size:.7rem;font-weight:600;padding:2px 7px;border-radius:999px;}
.order-status.livré{background:rgba(34,197,94,.15);color:var(--green);}
.order-status.transit{background:rgba(167,139,250,.15);color:var(--purple);}
.order-status.préparé{background:rgba(255,214,10,.15);color:var(--accent2);}

/* ── CART ── */
.cart-page{padding:2rem;max-width:720px;margin:0 auto;}
.cart-page h2{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;margin-bottom:1.2rem;}
.cart-items{list-style:none;margin-bottom:1.2rem;}
.cart-item{display:flex;align-items:center;gap:.9rem;background:var(--card);
  border:1px solid var(--border);border-radius:12px;padding:.8rem;margin-bottom:.5rem;}
.cart-item-emoji{font-size:1.8rem;}
.cart-item-info{flex:1;}
.cart-item-name{font-weight:600;font-size:.9rem;}
.cart-item-shop{font-size:.72rem;color:var(--accent);}
.cart-item-price{font-family:'Syne',sans-serif;font-weight:700;color:var(--accent2);font-size:.95rem;}
.qty-ctrl{display:flex;align-items:center;gap:.4rem;}
.qty-btn{background:var(--surface2);border:1px solid var(--border);color:var(--text);
  width:26px;height:26px;border-radius:6px;cursor:pointer;font-size:.85rem;display:flex;align-items:center;justify-content:center;}
.qty-btn:hover{border-color:var(--accent);}
.remove-btn{background:rgba(239,68,68,.12);color:var(--red);border:none;
  padding:.35rem .65rem;border-radius:7px;cursor:pointer;font-size:.78rem;}
.cart-summary{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:1.1rem 1.3rem;margin-bottom:.9rem;}
.cart-row{display:flex;justify-content:space-between;font-size:.88rem;margin-bottom:.4rem;}
.cart-row.total{font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:800;
  border-top:1px solid var(--border);padding-top:.7rem;margin-top:.4rem;color:var(--accent2);}
.cart-empty{text-align:center;padding:3rem 2rem;color:var(--muted);}
.cart-empty .big{font-size:3rem;margin-bottom:.8rem;}

/* ── PAYMENT MODAL ── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);
  backdrop-filter:blur(6px);z-index:200;align-items:center;justify-content:center;padding:1rem;}
.modal-overlay.open{display:flex;}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:1.8rem;
  width:100%;max-width:440px;animation:fadeUp .3s;max-height:90vh;overflow-y:auto;}
.modal h3{font-family:'Syne',sans-serif;font-size:1.15rem;font-weight:800;margin-bottom:1.3rem;}
.modal-footer{display:flex;gap:.6rem;margin-top:1.3rem;}
.pay-methods{display:grid;grid-template-columns:1fr 1fr;gap:.6rem;margin-bottom:1rem;}
.pay-method{padding:.9rem;border-radius:10px;border:1px solid var(--border);background:var(--surface2);
  cursor:pointer;text-align:center;transition:all .2s;}
.pay-method.selected{border-color:var(--green);background:rgba(34,197,94,.08);}
.pay-method .pm-icon{font-size:1.6rem;margin-bottom:.3rem;}
.pay-method .pm-name{font-size:.78rem;font-weight:600;}
.pay-method .pm-sub{font-size:.7rem;color:var(--muted);}
.phone-input{display:flex;gap:.4rem;}
.phone-prefix{background:var(--surface2);border:1px solid var(--border);border-radius:10px;
  padding:.6rem .8rem;color:var(--muted);font-size:.88rem;white-space:nowrap;display:flex;align-items:center;}

/* ── NOTIFICATIONS ── */
.notif-panel{position:fixed;top:64px;right:1rem;width:320px;z-index:150;
  background:var(--surface);border:1px solid var(--border);border-radius:14px;
  box-shadow:0 8px 32px rgba(0,0,0,.5);display:none;animation:fadeUp .25s;}
.notif-panel.open{display:block;}
.notif-head{display:flex;justify-content:space-between;align-items:center;
  padding:.9rem 1.1rem;border-bottom:1px solid var(--border);}
.notif-head h4{font-family:'Syne',sans-serif;font-size:.9rem;font-weight:700;}
.notif-head span{font-size:.75rem;color:var(--accent);cursor:pointer;}
.notif-list{max-height:380px;overflow-y:auto;}
.notif-item{display:flex;gap:.7rem;padding:.8rem 1.1rem;border-bottom:1px solid rgba(42,42,56,.5);
  cursor:pointer;transition:background .2s;}
.notif-item:hover{background:var(--surface2);}
.notif-item.unread{background:rgba(255,107,53,.05);}
.notif-dot{width:8px;height:8px;border-radius:50%;background:var(--accent);flex-shrink:0;margin-top:5px;}
.notif-dot.read{background:transparent;}
.notif-content .n-title{font-size:.83rem;font-weight:600;margin-bottom:.15rem;}
.notif-content .n-body{font-size:.78rem;color:var(--muted);}
.notif-content .n-time{font-size:.7rem;color:var(--muted);margin-top:.15rem;}

/* ── MESSAGES ── */
.messages-page{display:grid;grid-template-columns:280px 1fr;height:calc(100vh - 60px);}
@media(max-width:650px){.messages-page{grid-template-columns:1fr;}}
.conv-list{border-right:1px solid var(--border);overflow-y:auto;}
.conv-head{padding:1rem 1.1rem;border-bottom:1px solid var(--border);
  font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;}
.conv-item{display:flex;gap:.7rem;padding:.85rem 1.1rem;border-bottom:1px solid rgba(42,42,56,.4);
  cursor:pointer;transition:background .2s;}
.conv-item:hover,.conv-item.active{background:var(--surface2);}
.conv-item.unread .conv-name{color:var(--accent);}
.conv-avatar{width:40px;height:40px;border-radius:50%;background:var(--accent);
  display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;}
.conv-info{flex:1;min-width:0;}
.conv-name{font-size:.88rem;font-weight:600;}
.conv-preview{font-size:.75rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.conv-meta{font-size:.7rem;color:var(--muted);flex-shrink:0;}
.chat-area{display:flex;flex-direction:column;}
.chat-header{display:flex;align-items:center;gap:.8rem;padding:.9rem 1.2rem;
  border-bottom:1px solid var(--border);background:var(--surface);}
.chat-header .ch-avatar{width:36px;height:36px;border-radius:50%;background:var(--blue);
  display:flex;align-items:center;justify-content:center;font-size:.9rem;}
.chat-header .ch-name{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;}
.chat-header .ch-status{font-size:.73rem;color:var(--green);}
.chat-messages{flex:1;overflow-y:auto;padding:1.2rem;display:flex;flex-direction:column;gap:.7rem;}
.msg{max-width:72%;padding:.65rem .9rem;border-radius:12px;font-size:.85rem;line-height:1.5;}
.msg.me{align-self:flex-end;background:var(--accent);color:#fff;border-bottom-right-radius:4px;}
.msg.them{align-self:flex-start;background:var(--surface2);border-bottom-left-radius:4px;}
.msg-time{font-size:.65rem;opacity:.6;margin-top:.2rem;}
.chat-input-area{display:flex;gap:.6rem;padding:.9rem 1.2rem;border-top:1px solid var(--border);}
.chat-input{flex:1;background:var(--surface2);border:1px solid var(--border);border-radius:10px;
  padding:.6rem .9rem;color:var(--text);font-family:'DM Sans',sans-serif;font-size:.88rem;outline:none;}
.chat-input:focus{border-color:var(--accent);}
.send-btn{background:var(--accent);color:#fff;border:none;padding:.6rem 1rem;
  border-radius:10px;cursor:pointer;font-size:.85rem;transition:opacity .2s;}
.send-btn:hover{opacity:.85;}
.chat-placeholder{flex:1;display:flex;align-items:center;justify-content:center;
  color:var(--muted);font-size:.9rem;flex-direction:column;gap:.5rem;}

/* ── SETTINGS ── */
.settings-page{padding:2rem;max-width:680px;margin:0 auto;}
.settings-page h2{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;margin-bottom:1.5rem;}
.settings-section{background:var(--card);border:1px solid var(--border);border-radius:14px;
  overflow:hidden;margin-bottom:1.2rem;}
.settings-section-head{padding:1rem 1.2rem;border-bottom:1px solid var(--border);
  font-family:'Syne',sans-serif;font-size:.9rem;font-weight:700;color:var(--muted);}
.setting-row{display:flex;justify-content:space-between;align-items:center;
  padding:.9rem 1.2rem;border-bottom:1px solid rgba(42,42,56,.5);}
.setting-row:last-child{border-bottom:none;}
.setting-label{font-size:.88rem;font-weight:500;}
.setting-sub{font-size:.75rem;color:var(--muted);margin-top:.1rem;}
.toggle{width:42px;height:24px;border-radius:999px;background:var(--border);
  cursor:pointer;position:relative;transition:background .2s;border:none;flex-shrink:0;}
.toggle.on{background:var(--green);}
.toggle::after{content:'';position:absolute;top:3px;left:3px;width:18px;height:18px;
  border-radius:50%;background:#fff;transition:transform .2s;}
.toggle.on::after{transform:translateX(18px);}
.profile-avatar{width:72px;height:72px;border-radius:50%;background:var(--accent);
  display:flex;align-items:center;justify-content:center;font-size:1.8rem;
  margin:0 auto 1rem;border:3px solid var(--accent);}

/* ── CONTACT ── */
.contact-page{padding:2rem;max-width:680px;margin:0 auto;}
.contact-page h2{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;margin-bottom:.4rem;}
.contact-page>p{color:var(--muted);font-size:.88rem;margin-bottom:1.5rem;}
.contact-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.8rem;margin-bottom:1.5rem;}
.contact-card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:1.2rem;text-align:center;}
.contact-card .cc-icon{font-size:2rem;margin-bottom:.5rem;}
.contact-card .cc-title{font-family:'Syne',sans-serif;font-size:.9rem;font-weight:700;margin-bottom:.25rem;}
.contact-card .cc-detail{font-size:.78rem;color:var(--muted);}
.contact-form{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:1.4rem;}
.contact-form h3{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;margin-bottom:1.1rem;}

/* ── TOAST ── */
#toast{position:fixed;bottom:2rem;left:50%;transform:translateX(-50%) translateY(10px);
  background:var(--surface);border:1px solid var(--green);color:var(--text);
  padding:.75rem 1.3rem;border-radius:12px;font-size:.85rem;font-weight:500;
  opacity:0;transition:all .3s;pointer-events:none;z-index:999;white-space:nowrap;}
#toast.show{transform:translateX(-50%) translateY(0);opacity:1;}

/* ── MISC ── */
.empty-state{text-align:center;padding:4rem 2rem;color:var(--muted);}
.empty-state .big{font-size:3rem;margin-bottom:.8rem;}
.divider{height:1px;background:var(--border);margin:1rem 0;}
.tag{display:inline-block;padding:2px 8px;border-radius:999px;font-size:.72rem;font-weight:600;
  background:var(--surface2);border:1px solid var(--border);color:var(--muted);}

@media(max-width:600px){
  nav{padding:0 .8rem;}
  .nav-tab{padding:.35rem .6rem;font-size:.76rem;}
  .hero{padding:2.5rem 1rem 1.5rem;}
  .products-grid,.shops-grid,.filters,.section-title{padding-left:1rem;padding-right:1rem;}
  .dashboard{padding:1rem;}
  .cart-page,.settings-page,.contact-page,.product-detail{padding:1rem;}
  .messages-page{grid-template-columns:1fr;}
}

    </style>
</head>
<body>
    <!-- ══════ NAV ══════ -->
<nav>
  <div class="logo" onclick="goHome()">Angel<span>Store</span></div>
  <div class="nav-center" id="mainNav">
    <button class="nav-tab active" onclick="showPage('shop')">🛍 Marché</button>
    <button class="nav-tab" onclick="showPage('sellers')">🏪 Boutiques</button>
    <button class="nav-tab" onclick="showPage('dashboard')">📊 Dashboard</button>
    <button class="nav-tab" onclick="showPage('messages')">💬 Messages</button>
  </div>
  <div class="nav-right">
    <button class="icon-btn" onclick="toggleNotif()">🔔<span class="badge" id="notifBadge">0</span></button>
    <button class="icon-btn" onclick="showPage('cart')">🛒<span class="badge" id="cartCount">0</span></button>
    <div class="avatar-btn" id="avatarBtn" onclick="showPage('settings')">K</div>
  </div>
</nav>

<!-- ══════ NOTIFICATION PANEL ══════ -->
<div class="notif-panel" id="notifPanel">
  <div class="notif-head">
    <h4>Notifications</h4>
    <span onclick="markAllRead()">Tout lire</span>
  </div>
  <div class="notif-list" id="notifList"></div>
</div>

<!-- ══════ SHOP ══════ -->
<div class="page active" id="page-shop">
  <div class="hero">
    <h1>Le marché <em>local</em><br>en ligne.</h1>
    <p>Achetez auprès de vendeurs de confiance partout au Burkina.</p>
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Produit, boutique…" oninput="renderProducts()">
      <button class="btn btn-primary" onclick="renderProducts()">Chercher</button>
    </div>
  </div>
  <div class="filters" id="filterChips">
    <button class="filter-chip active" onclick="setFilter('all',this)">Tout</button>
  </div>
  <p class="section-title">Produits populaires</p>
  <div class="products-grid" id="productsGrid"></div>
</div>

<!-- ══════ PRODUCT DETAIL ══════ -->
<div class="page" id="page-detail">
  <div class="product-detail" id="detailContent"></div>
</div>

<!-- ══════ SELLERS ══════ -->
<div class="page" id="page-sellers">
  <div class="hero" style="padding-bottom:.5rem">
    <h1>Nos <em>boutiques</em></h1>
    <p>Découvrez les commerçants qui font vivre AngelStore.</p>
  </div>
  <p class="section-title">Boutiques actives</p>
  <div class="shops-grid" id="shopsGrid"></div>
</div>

<!-- ══════ DASHBOARD ══════ -->
<div class="page" id="page-dashboard">
  <div class="dashboard">
    <div class="dash-header">
      <div>
        <h2>Dashboard 📦</h2>
        <p style="color:var(--muted);font-size:.82rem;margin-top:.2rem">Boutique : <strong style="color:var(--accent)"></strong></p>
      </div>
      <button class="btn btn-primary" onclick="openModal('addProduct')">+ Produit</button>
    </div>
    <div class="kpi-grid">
      <div class="kpi-card"><div class="kpi-label">Chiffre d'affaires</div><div class="kpi-value"></div><div class="kpi-change"></div></div>
      <div class="kpi-card"><div class="kpi-label">Commandes</div><div class="kpi-value"></div><div class="kpi-change"></div></div>
      <div class="kpi-card"><div class="kpi-label">Produits actifs</div><div class="kpi-value" id="kpiProducts"></div><div class="kpi-change"></div></div>
      <div class="kpi-card"><div class="kpi-label">Clients</div><div class="kpi-value"></div><div class="kpi-change"></div></div>
    </div>
    <div class="dash-cols">
      <div class="panel">
        <div class="panel-head"><h3>📦 Suivi du stock</h3><span></span></div>
        <table class="stock-table"><thead><tr><th>Produit</th><th>Stock</th><th>Statut</th></tr></thead><tbody id="stockBody"></tbody></table>
      </div>
      <div class="panel">
        <div class="panel-head"><h3>🚚 Commandes récentes</h3><span></span></div>
        <ul class="order-list" id="orderList"></ul>
      </div>
    </div>
  </div>
</div>

<!-- ══════ CART ══════ -->
<div class="page" id="page-cart">
  <div class="cart-page">
    <h2>Mon Panier 🛒</h2>
    <div id="cartContent"></div>
  </div>
</div>

<!-- ══════ MESSAGES ══════ -->
<div class="page" id="page-messages">
  <div class="messages-page">
    <div class="conv-list">
      <div class="conv-head">💬 Messagerie</div>
      <div id="convList"></div>
    </div>
    <div class="chat-area" id="chatArea">
      <div class="chat-placeholder"><span style="font-size:2rem">💬</span>Sélectionnez une conversation</div>
    </div>
  </div>
</div>

<!-- ══════ SETTINGS ══════ -->
<div class="page" id="page-settings">
  <div class="settings-page">
    <h2>Paramètres ⚙️</h2>
    <div class="settings-section">
      <div class="settings-section-head">Profil</div>
      <div style="padding:1.2rem;text-align:center;">
        <div class="profile-avatar">👤</div>
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:1.1rem" id="settingsName"></div>
        <div style="color:var(--muted);font-size:.82rem;margin:.2rem 0 1rem" id="settingsEmail"></div>
        <button class="btn btn-outline" onclick="openModal('editProfile')">Modifier le profil</button>
      </div>
    </div>
    <div class="settings-section">
      <div class="settings-section-head">Notifications</div>
      <div class="setting-row"><div><div class="setting-label">Nouvelles commandes</div><div class="setting-sub">Recevoir une alerte à chaque commande</div></div><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
      <div class="setting-row"><div><div class="setting-label">Messages</div><div class="setting-sub">Notifications de nouveaux messages</div></div><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
      <div class="setting-row"><div><div class="setting-label">Promotions</div><div class="setting-sub">Offres et réductions BazarHub</div></div><button class="toggle" onclick="this.classList.toggle('on')"></button></div>
      <div class="setting-row"><div><div class="setting-label">Stock critique</div><div class="setting-sub">Alerte quand stock &lt; 5</div></div><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
    </div>
    <div class="settings-section">
      <div class="settings-section-head">Boutique</div>
      <div class="setting-row"><div><div class="setting-label">Mode vacances</div><div class="setting-sub">Suspendre les commandes temporairement</div></div><button class="toggle" onclick="this.classList.toggle('on')"></button></div>
      <div class="setting-row"><div><div class="setting-label">Livraison express</div><div class="setting-sub">Proposer la livraison sous 24h</div></div><button class="toggle on" onclick="this.classList.toggle('on')"></button></div>
    </div>
    <div class="settings-section">
      <div class="settings-section-head">Sécurité</div>
      <div class="setting-row"><div><div class="setting-label">Changer de mot de passe</div></div><button class="btn btn-secondary" onclick="openModal('changePassword')">Modifier</button></div>
      <div class="setting-row"><div><div class="setting-label">Double authentification</div><div class="setting-sub">Sécurisez votre compte</div></div><button class="toggle" onclick="this.classList.toggle('on')"></button></div>
    </div>
    <div style="margin-top:1rem;display:flex;gap:.7rem;flex-wrap:wrap;">
      <button class="btn btn-secondary" onclick="showPage('contact')">🆘 Nous contacter</button>
      <button class="btn btn-secondary" style="color:var(--red);border-color:var(--red)" onclick="logout()">Se déconnecter</button>
    </div>
  </div>
</div>

<!-- ══════ CONTACT ══════ -->
<div class="page" id="page-contact">
  <div class="contact-page">
    <h2>Nous contacter 📬</h2>
    <p>Une question, un problème ? Notre équipe est là pour vous.</p>
    <div class="contact-cards">
      <div class="contact-card"><div class="cc-icon">📞</div><div class="cc-title">Téléphone</div><div class="cc-detail">+226 06549850/58643051<br>Lundi–Samedi, 8h–22h<br>Dimanche, 8h–20h</div></div>
      <div class="contact-card"><div class="cc-icon">✉️</div><div class="cc-title">Email</div><div class="cc-detail">ouedraogomagloire616@gmail.com<br>Réponse sous 24h</div></div>
      <div class="contact-card"><div class="cc-icon">💬</div><div class="cc-title">Chat live</div><div class="cc-detail">Disponible maintenant<br><span style="color:var(--green)">● En ligne</span></div></div>
    </div>
    <div class="contact-form">
      <h3>Envoyer un message</h3>
      <div class="form-row">
        <div class="form-group"><label>Nom</label><input type="text" placeholder="Votre nom"></div>
        <div class="form-group"><label>Email</label><input type="email" placeholder="email@exemple.com"></div>
      </div>
      <div class="form-group"><label>Sujet</label>
        <select>
          <option>Problème de commande</option>
          <option>Paiement</option>
          <option>Produit défectueux</option>
          <option>Ouvrir une boutique</option>
          <option>Autre</option>
        </select>
      </div>
      <div class="form-group"><label>Message</label><textarea placeholder="Décrivez votre problème…"></textarea></div>
      <button class="btn btn-primary btn-block" onclick="sendContact()">Envoyer le message</button>
    </div>
  </div>
</div>

<!-- ══════ MODALS ══════ -->
<div class="modal-overlay" id="modal" onclick="closeModalOutside(event)">
  <div class="modal" id="modalContent"></div>
</div>

<!-- TOAST -->
<div id="toast"></div>
<script>
  // ═══════════════════════════════════════════════
// DATA
// ═══════════════════════════════════════════════
const catEmoji={mode:'👗',food:'🥘',tech:'📱',beauty:'💄',home:'🏠'};
const catBg={mode:'#1c1226',food:'#111b14',tech:'#0d1520',beauty:'#1c1018',home:'#1a1410'};
const fmt=n=>Number(n).toLocaleString('fr-FR');

let state={
  loggedIn:true,
  user:{name:'',email:'',role:'',initials:''},
  cart:[], filter:'all', activeConv:null,
  notifOpen:false
};

let products=[

];

const shops=[
  
];

let notifications=[
 
];

const orders=[
  
];

let conversations=[
 
];

// ═══════════════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════════════
function showToast(msg,color='var(--green)'){
  const t=document.getElementById('toast');
  t.textContent=msg;t.style.borderColor=color;
  t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2600);
}

function updateCartCount(){
  const n=state.cart.reduce((s,i)=>s+i.qty,0);
  document.getElementById('cartCount').textContent=n;
}

function updateNotifBadge(){
  const n=notifications.filter(x=>!x.read).length;
  const b=document.getElementById('notifBadge');
  b.textContent=n; b.style.display=n?'flex':'none';
}

// ═══════════════════════════════════════════════
// NAVIGATION
// ═══════════════════════════════════════════════
function showPage(id){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  const pg=document.getElementById('page-'+id);
  if(pg) pg.classList.add('active');
  const map=['shop','sellers','dashboard','messages'];
  document.querySelectorAll('.nav-tab').forEach((t,i)=>t.classList.toggle('active',map[i]===id));
  closeNotifPanel();
  if(id==='cart') renderCart();
  if(id==='messages') renderConversations();
}

function goHome(){showPage('shop');}

// ═══════════════════════════════════════════════
// AUTH
// ═══════════════════════════════════════════════
function logout(){
  state.loggedIn=false;state.user=null;state.cart=[];
  updateCartCount();
  showToast('À bientôt !','var(--accent)');
  setTimeout(()=>{ window.location.href='connection'; },800);
}

// ═══════════════════════════════════════════════
// PRODUCTS
// ═══════════════════════════════════════════════
function setFilter(f,btn){
  state.filter=f;
  document.querySelectorAll('.filter-chip').forEach(c=>c.classList.remove('active'));
  btn.classList.add('active');
  renderProducts();
}

function renderProducts(){
  const q=(document.getElementById('searchInput')?.value||'').toLowerCase();
  const grid=document.getElementById('productsGrid');
  if(!grid)return;
  const filtered=products.filter(p=>{
    const mc=state.filter==='all'||p.cat===state.filter;
    const mq=!q||p.name.toLowerCase().includes(q)||p.shop.toLowerCase().includes(q);
    return mc&&mq;
  });
  const avgRating=p=>p.reviews.length?Math.round(p.reviews.reduce((s,r)=>s+r.stars,0)/p.reviews.length*10)/10:null;
  grid.innerHTML=filtered.map(p=>{
    const r=avgRating(p);
    return `<div class="product-card" onclick="showDetail(${p.id})">
      <div class="product-img" style="background:${catBg[p.cat]}">
        ${catEmoji[p.cat]}${p.badge?`<span class="product-badge">${p.badge}</span>`:''}
      </div>
      <div class="product-info">
        <div class="product-shop">${p.shop}</div>
        <div class="product-name">${p.name}</div>
        ${r?`<div class="product-stars">${'⭐'.repeat(Math.round(r))} <span style="color:var(--muted);font-size:.7rem">(${p.reviews.length})</span></div>`:'<div style="height:1.1rem"></div>'}
        <div class="product-footer">
          <span class="product-price">${fmt(p.price)} F</span>
          ${p.stock>0?`<button class="add-btn" onclick="event.stopPropagation();addToCart(${p.id})">+ Panier</button>`
            :`<span style="font-size:.72rem;color:var(--red)">Épuisé</span>`}
        </div>
      </div>
    </div>`;
  }).join('');
}

// ═══════════════════════════════════════════════
// PRODUCT DETAIL + REVIEWS
// ═══════════════════════════════════════════════
let selectedStars=0;
function showDetail(id){
  const p=products.find(x=>x.id===id);if(!p)return;
  const avgR=p.reviews.length?Math.round(p.reviews.reduce((s,r)=>s+r.stars,0)/p.reviews.length*10)/10:0;
  document.getElementById('detailContent').innerHTML=`
    <div class="detail-back" onclick="showPage('shop')">← Retour au marché</div>
    <div class="detail-grid">
      <div class="detail-img" style="background:${catBg[p.cat]}">${catEmoji[p.cat]}</div>
      <div class="detail-info">
        <div style="color:var(--muted);font-size:.75rem;margin-bottom:.4rem">${p.cat.toUpperCase()}</div>
        <h2>${p.name}</h2>
        <div class="stars-row">
          <div style="color:var(--accent2)">${'⭐'.repeat(Math.round(avgR)||0)}</div>
          <span style="font-size:.8rem;color:var(--muted)">${avgR||'—'} (${p.reviews.length} avis)</span>
        </div>
        <div class="detail-price">${fmt(p.price)} F CFA</div>
        <div class="detail-shop-link" onclick="visitShop('${p.shop}')">
          <div style="font-size:1.5rem">${catEmoji[p.cat]}</div>
          <div>
            <div style="font-size:.8rem;color:var(--accent);font-weight:600">${p.shop}</div>
            <div style="font-size:.72rem;color:var(--muted)">Voir la boutique →</div>
          </div>
        </div>
        <div style="font-size:.82rem;color:var(--muted);margin-bottom:1rem">
          Stock : <strong style="color:${p.stock>10?'var(--green)':p.stock>0?'var(--accent)':'var(--red)'}">${p.stock>0?p.stock+' unités':'Épuisé'}</strong>
        </div>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap">
          ${p.stock>0?`<button class="btn btn-primary" onclick="addToCart(${p.id})">🛒 Ajouter au panier</button>`:''}
          <button class="btn btn-secondary" onclick="msgShop('${p.shop}')">💬 Contacter le vendeur</button>
        </div>
      </div>
    </div>
    <div class="reviews-section">
      <h3>Avis clients (${p.reviews.length})</h3>
      ${p.reviews.length?p.reviews.map(r=>`
        <div class="review-card">
          <div class="review-header"><span class="review-author">${r.user}</span><span class="review-date">${r.date}</span></div>
          <div class="review-stars">${'⭐'.repeat(r.stars)}</div>
          <div class="review-text">${r.text}</div>
        </div>`).join(''):'<p style="color:var(--muted);font-size:.85rem">Aucun avis pour l\'instant. Soyez le premier !</p>'}
      <div class="review-form">
        <h4>Laisser un avis</h4>
        <div style="margin-bottom:.8rem">
          <div style="font-size:.78rem;color:var(--muted);margin-bottom:.4rem">Votre note</div>
          <div id="starPicker">
            ${[1,2,3,4,5].map(n=>`<button class="star-btn" onclick="pickStar(${n},${id})" id="star${n}">⭐</button>`).join('')}
          </div>
        </div>
        <div class="form-group"><label>Votre commentaire</label><textarea id="reviewText" placeholder="Partagez votre expérience…"></textarea></div>
        <button class="btn btn-primary" onclick="submitReview(${id})">Publier l'avis</button>
      </div>
    </div>`;
  showPage('detail');
  selectedStars=0;
}

function pickStar(n,pid){
  selectedStars=n;
  for(let i=1;i<=5;i++){
    const s=document.getElementById('star'+i);
    if(s) s.classList.toggle('active',i<=n);
  }
}

function submitReview(pid){
  if(!selectedStars){showToast('⚠ Choisissez une note','var(--red)');return;}
  const txt=document.getElementById('reviewText').value.trim();
  if(!txt){showToast('⚠ Écrivez un commentaire','var(--red)');return;}
  const p=products.find(x=>x.id===pid);
  p.reviews.unshift({user:state.user?.name||'Anonyme',stars:selectedStars,text:txt,date:new Date().toLocaleDateString('fr-FR')});
  showToast('✓ Avis publié ! Merci 🙏');
  showDetail(pid);
}

// ═══════════════════════════════════════════════
// SHOPS
// ═══════════════════════════════════════════════
function renderShops(){
  document.getElementById('shopsGrid').innerHTML=shops.map(s=>`
    <div class="shop-card">
      <div class="shop-header">
        <div class="shop-avatar">${s.emoji}</div>
        <div><div class="shop-name">${s.name}</div><div class="shop-meta">${s.owner} · ${s.cat}</div></div>
      </div>
      <div class="shop-stats">
        <div class="stat-pill"><strong>${s.products}</strong> produits</div>
        <div class="stat-pill"><strong>${fmt(s.sales)} F</strong></div>
        <div class="stat-pill">⭐ <strong>${s.rating}</strong></div>
      </div>
      <div style="display:flex;gap:.5rem;margin-top:.9rem">
        <button class="btn btn-outline" style="flex:1;padding:.5rem" onclick="visitShop('${s.name}')">Voir les produits</button>
        <button class="btn btn-secondary" style="padding:.5rem .7rem" onclick="msgShop('${s.name}')">💬</button>
      </div>
    </div>`).join('');
}

function visitShop(name){
  state.filter='all';
  document.querySelectorAll('.filter-chip').forEach(c=>c.classList.remove('active'));
  document.querySelector('.filter-chip').classList.add('active');
  document.getElementById('searchInput').value=name;
  renderProducts();
  showPage('shop');
  showToast('🏪 Boutique : '+name);
}

function msgShop(name){
  const existing=conversations.find(c=>c.name===name);
  if(!existing){
    conversations.unshift({id:Date.now(),name,emoji:catEmoji['mode']||'🏪',role:'Vendeur',
      preview:'Nouvelle conversation',time:'maintenant',unread:false,messages:[]});
  }
  showPage('messages');
  setTimeout(()=>openConv(existing?existing.id:conversations[0].id),100);
}

// ═══════════════════════════════════════════════
// CART
// ═══════════════════════════════════════════════
function addToCart(id){
  const p=products.find(x=>x.id===id);
  const ex=state.cart.find(x=>x.id===id);
  if(ex) ex.qty++;
  else state.cart.push({...p,qty:1});
  updateCartCount();
  showToast(`✓ "${p.name}" ajouté`);
}

function removeFromCart(id){
  state.cart=state.cart.filter(x=>x.id!==id);
  updateCartCount();renderCart();
}

function changeQty(id,delta){
  const item=state.cart.find(x=>x.id===id);
  if(!item)return;
  item.qty=Math.max(1,item.qty+delta);
  renderCart();updateCartCount();
}

function renderCart(){
  const el=document.getElementById('cartContent');
  if(!el)return;
  if(state.cart.length===0){
    el.innerHTML=`<div class="cart-empty"><div class="big">🛒</div>Votre panier est vide.<br><br>
      <button class="btn btn-primary" onclick="showPage('shop')">Continuer mes achats</button></div>`;
    return;
  }
  const subtotal=state.cart.reduce((s,i)=>s+i.price*i.qty,0);
  const delivery=1500;const total=subtotal+delivery;
  el.innerHTML=`
    <ul class="cart-items">
      ${state.cart.map(i=>`
        <li class="cart-item">
          <span class="cart-item-emoji">${catEmoji[i.cat]}</span>
          <div class="cart-item-info">
            <div class="cart-item-name">${i.name}</div>
            <div class="cart-item-shop">${i.shop}</div>
          </div>
          <div class="qty-ctrl">
            <button class="qty-btn" onclick="changeQty(${i.id},-1)">−</button>
            <span style="font-size:.85rem;min-width:20px;text-align:center">${i.qty}</span>
            <button class="qty-btn" onclick="changeQty(${i.id},1)">+</button>
          </div>
          <div class="cart-item-price">${fmt(i.price*i.qty)} F</div>
          <button class="remove-btn" onclick="removeFromCart(${i.id})">✕</button>
        </li>`).join('')}
    </ul>
    <div class="cart-summary">
      <div class="cart-row"><span>Sous-total</span><span>${fmt(subtotal)} F</span></div>
      <div class="cart-row"><span>Livraison</span><span>${fmt(delivery)} F</span></div>
      <div class="cart-row total"><span>Total</span><span>${fmt(total)} F CFA</span></div>
    </div>
    <button class="btn btn-primary btn-block" style="padding:.8rem;font-size:.95rem" onclick="openModal('payment')">
      💳 Passer au paiement — ${fmt(total)} F
    </button>`;
}

// ═══════════════════════════════════════════════
// DASHBOARD
// ═══════════════════════════════════════════════
function renderStock(){
  const mine=products.filter(p=>p.shop==='KadiShop');
  document.getElementById('stockBody').innerHTML=mine.map(p=>{
    const pct=Math.min(100,Math.round(p.stock/30*100));
    const cls=p.stock===0?'critical':p.stock<8?'low':'';
    const badge=p.stock===0?'out':p.stock<8?'low':'active';
    const label=p.stock===0?'Épuisé':p.stock<8?'Faible':'OK';
    return `<tr>
      <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${p.name}</td>
      <td><div style="font-size:.76rem;margin-bottom:3px">${p.stock}</div>
        <div class="stock-bar-wrap"><div class="stock-bar ${cls}" style="width:${pct}%"></div></div></td>
      <td><span class="status-badge ${badge}">${label}</span></td>
    </tr>`;
  }).join('');
}

function renderOrders(){
  document.getElementById('orderList').innerHTML=orders.map(o=>`
    <li class="order-item">
      <div><div class="order-id">${o.id}</div><div class="order-name">${o.name}</div></div>
      <div style="display:flex;align-items:center;gap:.5rem">
        <span class="order-amount">${o.amount}</span>
        <span class="order-status ${o.cls}">${o.status}</span>
      </div>
    </li>`).join('');
}

// ═══════════════════════════════════════════════
// NOTIFICATIONS
// ═══════════════════════════════════════════════
function toggleNotif(){
  state.notifOpen=!state.notifOpen;
  document.getElementById('notifPanel').classList.toggle('open',state.notifOpen);
  if(state.notifOpen) renderNotifList();
}
function closeNotifPanel(){state.notifOpen=false;document.getElementById('notifPanel').classList.remove('open');}

function renderNotifList(){
  document.getElementById('notifList').innerHTML=notifications.map(n=>`
    <div class="notif-item ${n.read?'':'unread'}" onclick="readNotif(${n.id})">
      <div class="notif-dot ${n.read?'read':''}"></div>
      <div class="notif-content">
        <div class="n-title">${n.title}</div>
        <div class="n-body">${n.body}</div>
        <div class="n-time">${n.time}</div>
      </div>
    </div>`).join('');
}

function readNotif(id){
  const n=notifications.find(x=>x.id===id);if(n)n.read=true;
  renderNotifList();updateNotifBadge();
}

function markAllRead(){
  notifications.forEach(n=>n.read=true);
  renderNotifList();updateNotifBadge();
}

document.addEventListener('click',e=>{
  if(state.notifOpen&&!e.target.closest('#notifPanel')&&!e.target.closest('.icon-btn')) closeNotifPanel();
});

// ═══════════════════════════════════════════════
// MESSAGES
// ═══════════════════════════════════════════════
function renderConversations(){
  document.getElementById('convList').innerHTML=conversations.map(c=>`
    <div class="conv-item ${c.unread?'unread':''} ${state.activeConv===c.id?'active':''}" onclick="openConv(${c.id})">
      <div class="conv-avatar">${c.emoji}</div>
      <div class="conv-info">
        <div class="conv-name">${c.name}</div>
        <div class="conv-preview">${c.preview}</div>
      </div>
      <div class="conv-meta">${c.time}</div>
    </div>`).join('');
}

function openConv(id){
  state.activeConv=id;
  const c=conversations.find(x=>x.id===id);if(!c)return;
  c.unread=false;
  renderConversations();
  document.getElementById('chatArea').innerHTML=`
    <div class="chat-header">
      <div class="ch-avatar">${c.emoji}</div>
      <div><div class="ch-name">${c.name}</div><div class="ch-status">● En ligne</div></div>
      <div style="margin-left:auto;display:flex;gap:.5rem">
        <button class="btn btn-secondary" style="padding:.4rem .7rem;font-size:.78rem" onclick="callShop()">📞</button>
      </div>
    </div>
    <div class="chat-messages" id="chatMsgs">
      ${c.messages.map(m=>`
        <div style="display:flex;flex-direction:column;align-items:${m.from==='me'?'flex-end':'flex-start'}">
          <div class="msg ${m.from}">${m.text}
            <div class="msg-time">${m.time}</div>
          </div>
        </div>`).join('')}
    </div>
    <div class="chat-input-area">
      <input class="chat-input" id="chatInput" placeholder="Écrire un message…" onkeydown="if(event.key==='Enter')sendMsg(${id})">
      <button class="send-btn" onclick="sendMsg(${id})">Envoyer</button>
    </div>`;
  const msgs=document.getElementById('chatMsgs');
  if(msgs) msgs.scrollTop=msgs.scrollHeight;
}

function sendMsg(cid){
  const inp=document.getElementById('chatInput');
  const txt=inp.value.trim();if(!txt)return;
  const c=conversations.find(x=>x.id===cid);if(!c)return;
  const now=new Date().toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'});
  c.messages.push({from:'me',text:txt,time:now});
  c.preview=txt;c.time='maintenant';
  inp.value='';
  openConv(cid);renderConversations();
  setTimeout(()=>{
    c.messages.push({from:'them',text:'Merci pour votre message, je reviens vers vous très vite ! 😊',time:new Date().toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'})});
    c.preview='Merci pour votre message…';c.unread=true;
    if(state.activeConv===cid) openConv(cid);
    renderConversations();
    addNotif('Nouveau message de '+c.name,'Merci pour votre message, je reviens...');
  },1500);
}

function callShop(){showToast('📞 Appel en cours…','var(--blue)');}

// ═══════════════════════════════════════════════
// MODALS
// ═══════════════════════════════════════════════
let currentModal='';
function openModal(type){
  currentModal=type;
  const mc=document.getElementById('modalContent');
  if(type==='payment') renderPaymentModal(mc);
  else if(type==='addProduct') renderAddProductModal(mc);
  else if(type==='editProfile') renderEditProfileModal(mc);
  else if(type==='changePassword') renderChangePwdModal(mc);
  document.getElementById('modal').classList.add('open');
}
function closeModal(){document.getElementById('modal').classList.remove('open');}
function closeModalOutside(e){if(e.target===document.getElementById('modal'))closeModal();}

// Payment Modal
let selectedPay='orange';
function renderPaymentModal(mc){
  const total=state.cart.reduce((s,i)=>s+i.price*i.qty,0)+1500;
  mc.innerHTML=`
    <h3>💳 Paiement Mobile Money</h3>
    <p style="color:var(--muted);font-size:.82rem;margin-bottom:1.2rem">Total à payer : <strong style="color:var(--accent2);font-size:1.1rem">${fmt(total)} F CFA</strong></p>
    <p style="font-size:.78rem;color:var(--muted);margin-bottom:.6rem">Choisissez votre opérateur</p>
    <div class="pay-methods">
      <div class="pay-method ${selectedPay==='orange'?'selected':''}" onclick="selectPay('orange',this)">
        <div class="pm-icon">🟠</div><div class="pm-name">Orange Money</div><div class="pm-sub">*144#</div>
      </div>
      <div class="pay-method ${selectedPay==='mtn'?'selected':''}" onclick="selectPay('mtn',this)">
        <div class="pm-icon">🟡</div><div class="pm-name">MTN MoMo</div><div class="pm-sub">*170#</div>
      </div>
      <div class="pay-method ${selectedPay==='wave'?'selected':''}" onclick="selectPay('wave',this)">
        <div class="pm-icon">🔵</div><div class="pm-name">Wave</div><div class="pm-sub">App Wave</div>
      </div>
      <div class="pay-method ${selectedPay==='moov'?'selected':''}" onclick="selectPay('moov',this)">
        <div class="pm-icon">🟢</div><div class="pm-name">Moov Money</div><div class="pm-sub">*555#</div>
      </div>
    </div>
    <div class="form-group" style="margin-top:.8rem">
      <label>Numéro de téléphone</label>
      <div class="phone-input">
        <div class="phone-prefix">BF +226</div>
        <input type="tel" id="payPhone" placeholder="00 00 00 00" style="flex:1">
      </div>
    </div>
    <div style="background:var(--surface2);border:1px solid var(--border);border-radius:10px;
      padding:.8rem;font-size:.78rem;color:var(--muted);margin-bottom:1rem">
      📲 Vous recevrez une notification sur votre téléphone pour confirmer le paiement de <strong style="color:var(--text)">${fmt(total)} F</strong>.
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Annuler</button>
      <button class="btn btn-green" style="flex:1" onclick="confirmPayment(${total})">Confirmer — ${fmt(total)} F</button>
    </div>`;
}

function selectPay(method, el){
  selectedPay=method;
  document.querySelectorAll('.pay-method').forEach(x=>x.classList.remove('selected'));
  el.classList.add('selected');
}

function confirmPayment(total){
  const phone=document.getElementById('payPhone').value;
  if(!phone){showToast('⚠ Entrez votre numéro','var(--red)');return;}
  closeModal();
  showToast('⏳ Confirmez sur votre téléphone…','var(--accent2)');
  setTimeout(()=>{
    state.cart=[];updateCartCount();
    showToast('✅ Paiement de '+fmt(total)+' F confirmé ! 🎉');
    addNotif('Paiement confirmé ✅',fmt(total)+' F CFA reçus via '+selectedPay.charAt(0).toUpperCase()+selectedPay.slice(1));
    renderCart();
  },2000);
}

// Add Product Modal
function renderAddProductModal(mc){
  mc.innerHTML=`
    <h3>✚ Nouveau produit</h3>
    <div class="form-group"><label>Nom du produit</label><input type="text" id="nName" placeholder=""></div>
    <div class="form-row">
      <div class="form-group"><label>Prix (FCFA)</label><input type="number" id="nPrice" placeholder=""></div>
      <div class="form-group"><label>Stock</label><input type="number" id="nStock" placeholder=""></div>
    </div>
    <div class="form-group"><label>Catégorie</label>
      <input type="text">
    </div>
    <div class="form-group"><label>Description</label><textarea id="nDesc" placeholder="Décrivez votre produit…"></textarea></div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Annuler</button>
      <button class="btn btn-primary" style="flex:1" onclick="submitProduct()">Publier</button>
    </div>`;
}

function submitProduct(){
  const name=document.getElementById('nName').value.trim();
  const price=parseInt(document.getElementById('nPrice').value);
  const stock=parseInt(document.getElementById('nStock').value);
  const cat=document.getElementById('nCat').value;
  if(!name||!price||!stock){showToast('⚠ Remplissez tous les champs','var(--red)');return;}
  products.unshift({id:Date.now(),name,shop:'',price,cat,stock,reviews:[]});
  closeModal();renderProducts();renderStock();
  document.getElementById('kpiProducts').textContent=products.filter(p=>p.shop==='').length;
  showToast('✓ "'+name+'" publié !');
  addNotif('Produit ajouté',''+name+' est maintenant visible sur le marché.');
}

// Edit Profile
function renderEditProfileModal(mc){
  mc.innerHTML=`
    <h3>✏️ Modifier le profil</h3>
    <div class="profile-avatar" style="margin:0 auto 1rem">👤</div>
    <div class="form-row">
      <div class="form-group"><label>Prénom</label><input type="text" ></div>
      <div class="form-group"><label>Nom</label><input type="text" ></div>
    </div>
    <div class="form-group"><label>Email</label><input type="email" ></div>
    <div class="form-group"><label>Téléphone</label><input type="tel" ></div>
    <div class="form-group"><label>Nom de la boutique</label><input type="text" ></div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Annuler</button>
      <button class="btn btn-primary" style="flex:1" onclick="closeModal();showToast('✓ Profil mis à jour !')">Enregistrer</button>
    </div>`;
}

// Change Password
function renderChangePwdModal(mc){
  mc.innerHTML=`
    <h3>🔒 Changer de mot de passe</h3>
    <div class="form-group"><label>Mot de passe actuel</label><input type="password" placeholder="••••••••"></div>
    <div class="form-group"><label>Nouveau mot de passe</label><input type="password" placeholder="Min. 8 caractères"></div>
    <div class="form-group"><label>Confirmer</label><input type="password" placeholder="Répétez le mot de passe"></div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Annuler</button>
      <button class="btn btn-primary" style="flex:1" onclick="closeModal();showToast('✓ Mot de passe modifié !')">Enregistrer</button>
    </div>`;
}

// ═══════════════════════════════════════════════
// NOTIFICATIONS HELPER
// ═══════════════════════════════════════════════
function addNotif(title, body){
  notifications.unshift({id:Date.now(),title,body,time:'À l\'instant',read:false});
  updateNotifBadge();
}

// ═══════════════════════════════════════════════
// CONTACT
// ═══════════════════════════════════════════════
function sendContact(){showToast('✓ Message envoyé ! Réponse sous 24h 📬');}

// ═══════════════════════════════════════════════
// INIT
// ═══════════════════════════════════════════════
function renderAll(){
  renderProducts();renderShops();renderStock();renderOrders();updateNotifBadge();
}

renderAll();

</script>
</body>
@yield("content")
</html>

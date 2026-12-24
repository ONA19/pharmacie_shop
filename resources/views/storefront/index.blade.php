<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medi-Express — Pharmacie en ligne & Livraison</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{
--green:#00A651;--green-dark:#007A3D;--green-light:#E6F7EE;--green-mid:#B2DFC8;
--white:#FFFFFF;--bg:#F7FAF8;--card:#FFFFFF;
--text:#1A2E22;--text2:#4A6455;--text3:#8AA898;
--red:#E53E3E;--red-light:#FFF5F5;--amber:#F4A261;--amber-light:#FFF3E6;
--blue:#2B6CB0;--blue-light:#EBF8FF;
--radius:12px;--radius-sm:8px;--shadow:0 2px 16px rgba(0,166,81,0.08);
}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden;}

/* FOOTER */
.client-footer{background:#123329;color:rgba(255,255,255,0.78);margin-top:32px;}
.client-footer-inner{max-width:1180px;margin:auto;padding:38px 24px 28px;display:grid;grid-template-columns:2fr 1fr 1fr;gap:42px;}
.client-footer-brand{display:flex;align-items:center;gap:10px;color:white;font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;margin-bottom:12px;}
.client-footer-brand .brand-mark{width:30px;height:30px;border-radius:9px;background:var(--green);display:grid;place-items:center;font-size:1.25rem;}
.client-footer p{font-size:0.82rem;line-height:1.65;}
.footer-title{color:white;font-family:'Sora',sans-serif;font-size:0.86rem;font-weight:700;margin-bottom:12px;}
.footer-links{list-style:none;display:grid;gap:8px;padding:0;}
.footer-links a{color:rgba(255,255,255,0.72);font-size:0.82rem;text-decoration:none;}
.footer-links a:hover{color:white;}
.footer-bottom{border-top:1px solid rgba(255,255,255,0.12);max-width:1180px;margin:auto;padding:16px 24px;display:flex;justify-content:space-between;gap:16px;font-size:0.76rem;}
@media (max-width:760px){.client-footer-inner{grid-template-columns:1fr;gap:26px}.footer-bottom{flex-direction:column}}

/* NAV */
nav{background:var(--green-dark);padding:0 2rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;gap:12px;}
.logo{display:flex;align-items:center;gap:10px;cursor:pointer;text-decoration:none;}
.logo-icon{width:36px;height:36px;background:var(--white);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.logo-icon svg{width:20px;height:20px;}
.logo-text{font-family:'Sora',sans-serif;font-weight:700;font-size:1.2rem;color:var(--white);letter-spacing:-0.3px;white-space:nowrap;}
.logo-text span{color:var(--green-mid);}
.nav-tabs{display:flex;gap:2px;background:rgba(255,255,255,0.1);border-radius:10px;padding:4px;overflow-x:auto;}
.nav-tab{padding:6px 14px;border-radius:8px;border:none;background:transparent;color:rgba(255,255,255,0.75);font-family:'DM Sans',sans-serif;font-size:0.82rem;font-weight:500;cursor:pointer;transition:all 0.2s;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;}
.nav-tab.active{background:var(--white);color:var(--green-dark);font-weight:600;}
.nav-tab:hover:not(.active){background:rgba(255,255,255,0.15);color:var(--white);}
.nav-right{display:flex;align-items:center;gap:8px;}
.btn-nav{padding:8px 14px;border-radius:8px;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:0.82rem;font-weight:600;transition:all 0.2s;text-decoration:none;white-space:nowrap;}
.btn-outline{background:transparent;border:1.5px solid rgba(255,255,255,0.4);color:var(--white);}
.btn-outline:hover{background:rgba(255,255,255,0.12);}
.btn-primary-nav{background:var(--green);color:var(--white);}
.btn-primary-nav:hover{background:#00933F;}

/* SECTIONS */
.section{display:none;animation:fadeIn 0.3s ease;}
.section.active{display:block;}
@keyframes fadeIn{from{opacity:0;transform:translateY(6px);}to{opacity:1;transform:translateY(0);}}

/* HERO */
.hero{background:linear-gradient(135deg,var(--green-dark) 0%,var(--green) 60%,#00C86A 100%);padding:4rem 2rem 3rem;position:relative;overflow:hidden;}
.hero::before{content:'';position:absolute;top:-60px;right:-60px;width:280px;height:280px;background:rgba(255,255,255,0.04);border-radius:50%;}
.hero::after{content:'';position:absolute;bottom:-40px;left:20%;width:180px;height:180px;background:rgba(255,255,255,0.03);border-radius:50%;}
.hero-inner{max-width:960px;margin:0 auto;position:relative;z-index:1;}
.hero-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);border-radius:20px;padding:5px 14px;font-size:0.78rem;color:rgba(255,255,255,0.9);margin-bottom:1.2rem;}
.hero h1{font-family:'Sora',sans-serif;font-size:2.4rem;font-weight:700;color:var(--white);line-height:1.2;margin-bottom:1rem;letter-spacing:-0.5px;}
.hero h1 span{color:var(--green-mid);}
.hero p{color:rgba(255,255,255,0.85);font-size:1rem;max-width:520px;line-height:1.7;margin-bottom:2rem;}
.hero-btns{display:flex;gap:12px;flex-wrap:wrap;}
.btn-hero{padding:12px 24px;border-radius:10px;border:none;cursor:pointer;font-family:'Sora',sans-serif;font-size:0.9rem;font-weight:600;transition:all 0.2s;}
.btn-hero-primary{background:var(--white);color:var(--green-dark);}
.btn-hero-primary:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,0.15);}
.btn-hero-ghost{background:rgba(255,255,255,0.12);color:var(--white);border:1.5px solid rgba(255,255,255,0.3);}
.btn-hero-ghost:hover{background:rgba(255,255,255,0.2);}
.hero-stats{display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;}
.stat{text-align:center;}
.stat-num{font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:var(--white);}
.stat-lbl{font-size:0.78rem;color:rgba(255,255,255,0.7);}

/* SEARCH BAR */
.search-wrap{padding:1.5rem 2rem;max-width:960px;margin:0 auto;}
.search-box{display:flex;gap:10px;background:var(--card);border-radius:14px;padding:10px 10px 10px 16px;box-shadow:var(--shadow);border:1px solid var(--green-light);}
.search-input{flex:1;border:none;outline:none;font-family:'DM Sans',sans-serif;font-size:0.95rem;color:var(--text);background:transparent;}
.search-input::placeholder{color:var(--text3);}
.btn-search{padding:10px 22px;background:var(--green);color:var(--white);border:none;border-radius:10px;cursor:pointer;font-family:'Sora',sans-serif;font-weight:600;font-size:0.88rem;transition:all 0.2s;}
.btn-search:hover{background:var(--green-dark);}

/* GRID */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;}
@media(max-width:860px){
  .grid-2,.grid-4{grid-template-columns:1fr;}
  nav{height:auto;padding:10px 1rem;flex-wrap:wrap;}
}
.content{padding:0 2rem 3rem;max-width:960px;margin:0 auto;}
.section-title{font-family:'Sora',sans-serif;font-size:1.3rem;font-weight:700;color:var(--text);margin-bottom:1rem;margin-top:1.8rem;}

/* CARDS */
.card{background:var(--card);border-radius:var(--radius);border:1px solid var(--green-light);padding:1.25rem;box-shadow:var(--shadow);}
.card:hover{border-color:var(--green-mid);box-shadow:0 4px 20px rgba(0,166,81,0.12);}
.card-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;}
.card-icon.green{background:var(--green-light);}
.card-icon.red{background:var(--red-light);}
.card-icon.amber{background:var(--amber-light);}
.card-icon.blue{background:var(--blue-light);}
.card h3{font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;color:var(--text);margin-bottom:4px;}
.card p{font-size:0.85rem;color:var(--text2);line-height:1.5;}

/* PHARMACY CARDS */
.pharma-card{background:var(--card);border-radius:var(--radius);border:1px solid var(--green-light);padding:1.2rem;box-shadow:var(--shadow);cursor:pointer;transition:all 0.2s;}
.pharma-card:hover{border-color:var(--green);transform:translateY(-2px);box-shadow:0 6px 24px rgba(0,166,81,0.15);}
.pharma-card.selected{border-color:var(--green);background:var(--green-light);}
.pharma-name{font-family:'Sora',sans-serif;font-weight:600;font-size:0.95rem;color:var(--text);}
.pharma-dist{font-size:0.8rem;color:var(--green);font-weight:600;}
.pharma-addr{font-size:0.8rem;color:var(--text2);margin-top:2px;}
.pharma-status{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;margin-top:8px;}
.pharma-status.open{background:var(--green-light);color:var(--green-dark);}
.pharma-status.closed{background:var(--red-light);color:var(--red);}
.dot{width:6px;height:6px;border-radius:50%;}
.dot-green{background:var(--green);}
.dot-red{background:var(--red);}

/* PRODUCT CARDS */
.product-card{background:var(--card);border-radius:var(--radius);border:1px solid var(--green-light);padding:1rem;box-shadow:var(--shadow);position:relative;overflow:hidden;}
.product-img-wrap{width:100%;height:140px;border-radius:10px;background:#F4F9F6;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:10px;border:1px solid var(--green-light);}
.product-img{width:100%;height:100%;object-fit:cover;display:block;}
.product-img-placeholder{color:var(--green-mid);font-size:2rem;font-weight:700;font-family:'Sora',sans-serif;}
.product-tag{position:absolute;top:16px;right:16px;padding:3px 8px;border-radius:6px;font-size:0.7rem;font-weight:600;z-index:2;box-shadow:0 2px 6px rgba(0,0,0,0.08);}
.tag-rx{background:#EBF8FF;color:#2B6CB0;}
.tag-otc{background:var(--green-light);color:var(--green-dark);}
.product-name{font-family:'Sora',sans-serif;font-weight:600;font-size:0.9rem;color:var(--text);margin-bottom:3px;padding-right:48px;}
.product-cat{font-size:0.75rem;color:var(--text3);margin-bottom:6px;}
.product-stock{font-size:0.72rem;color:var(--text2);margin-bottom:6px;}
.product-price{font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:700;color:var(--green);}
.product-price span{font-size:0.75rem;color:var(--text3);font-weight:400;}
.btn-add{width:100%;margin-top:10px;padding:8px;background:var(--green);color:var(--white);border:none;border-radius:8px;cursor:pointer;font-family:'Sora',sans-serif;font-size:0.82rem;font-weight:600;transition:all 0.2s;}
.btn-add:hover{background:var(--green-dark);}
.btn-add.added{background:var(--green-light);color:var(--green-dark);}
.btn-add:disabled{background:#CBD5E1;color:#64748B;cursor:not-allowed;}

/* CART */
.cart-btn{position:relative;background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.3);color:var(--white);padding:7px 14px;border-radius:8px;cursor:pointer;font-size:0.82rem;font-weight:600;display:flex;align-items:center;gap:7px;}
.cart-btn:hover{background:rgba(255,255,255,0.25);}

/* ORDER */
.order-step{display:flex;align-items:flex-start;gap:14px;padding:1rem 0;border-bottom:1px solid var(--green-light);}
.order-step:last-child{border-bottom:none;}
.step-num{width:32px;height:32px;border-radius:50%;background:var(--green);color:var(--white);display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-weight:700;font-size:0.85rem;flex-shrink:0;}
.step-body h4{font-family:'Sora',sans-serif;font-weight:600;font-size:0.92rem;color:var(--text);margin-bottom:3px;}
.step-body p{font-size:0.83rem;color:var(--text2);}

/* SCAN */
.scan-area{border:2.5px dashed var(--green-mid);border-radius:var(--radius);padding:2.5rem;text-align:center;cursor:pointer;transition:all 0.2s;background:var(--green-light);}
.scan-area:hover{border-color:var(--green);background:#DDF2E8;}
.scan-icon{width:60px;height:60px;background:var(--card);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;box-shadow:var(--shadow);}
.scan-title{font-family:'Sora',sans-serif;font-weight:600;font-size:1rem;color:var(--text);margin-bottom:0.4rem;}
.scan-sub{font-size:0.83rem;color:var(--text2);}

/* BLOOD */
.blood-card{background:var(--card);border-radius:var(--radius);border:1px solid #FEB2B2;padding:1.2rem;box-shadow:0 2px 16px rgba(229,62,62,0.06);}
.blood-header{display:flex;align-items:center;gap:10px;margin-bottom:0.8rem;}
.blood-type{width:44px;height:44px;border-radius:10px;background:var(--red-light);display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;color:var(--red);flex-shrink:0;}
.blood-name{font-family:'Sora',sans-serif;font-weight:600;font-size:0.9rem;color:var(--text);}
.blood-meta{font-size:0.78rem;color:var(--text2);margin-top:1px;}
.blood-status{display:flex;align-items:center;gap:6px;margin-top:8px;}
.status-dot{width:7px;height:7px;border-radius:50%;background:var(--green);}
.status-text{font-size:0.78rem;color:var(--green-dark);font-weight:500;}

/* FORM */
.form-group{margin-bottom:1rem;}
.form-label{display:block;font-size:0.82rem;font-weight:600;color:var(--text);margin-bottom:5px;}
.form-input{width:100%;padding:10px 14px;border:1.5px solid var(--green-light);border-radius:var(--radius-sm);font-family:'DM Sans',sans-serif;font-size:0.9rem;color:var(--text);background:var(--white);outline:none;transition:all 0.2s;}
.form-input:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(0,166,81,0.1);}
.form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238AA898' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;}
.btn-full{width:100%;padding:12px;background:var(--green);color:var(--white);border:none;border-radius:10px;cursor:pointer;font-family:'Sora',sans-serif;font-weight:700;font-size:0.95rem;transition:all 0.2s;margin-top:0.5rem;}
.btn-full:hover{background:var(--green-dark);transform:translateY(-1px);}
.btn-full:disabled{background:#CBD5E1;transform:none;cursor:not-allowed;}
.btn-full.red{background:var(--red);}
.btn-full.red:hover{background:#C53030;}

/* MAP */
.map-mock{background:var(--green-light);border-radius:var(--radius);border:1px solid var(--green-mid);height:220px;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;}
.map-grid{position:absolute;inset:0;background-image:linear-gradient(var(--green-mid) 1px,transparent 1px),linear-gradient(90deg,var(--green-mid) 1px,transparent 1px);background-size:40px 40px;opacity:0.3;}
.map-pin{position:absolute;display:flex;flex-direction:column;align-items:center;gap:2px;cursor:pointer;}
.pin-dot{width:14px;height:14px;border-radius:50%;border:2.5px solid var(--white);box-shadow:0 2px 8px rgba(0,0,0,0.2);}
.pin-dot.you{background:#2B6CB0;width:16px;height:16px;}
.pin-dot.pharma{background:var(--green);}
.pin-label{font-size:0.65rem;font-weight:700;background:var(--white);border-radius:4px;padding:1px 5px;color:var(--text);box-shadow:0 1px 4px rgba(0,0,0,0.1);white-space:nowrap;}

/* TOAST */
.toast{position:fixed;bottom:24px;right:24px;background:var(--green-dark);color:var(--white);padding:12px 20px;border-radius:10px;font-size:0.85rem;font-weight:500;z-index:999;transform:translateY(80px);opacity:0;transition:all 0.3s;box-shadow:0 4px 20px rgba(0,0,0,0.2);}
.toast.show{transform:translateY(0);opacity:1;}

/* CART PANEL */
.cart-panel{display:none;background:var(--card);border-radius:var(--radius);border:1px solid var(--green-light);box-shadow:var(--shadow);margin:1rem auto 2rem;max-width:960px;}
.cart-panel.open{display:block;}
.cart-item{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--green-light);gap:10px;}
.cart-item:last-child{border-bottom:none;}
.cart-item-name{font-weight:500;font-size:0.88rem;}
.cart-item-price{font-family:'Sora',sans-serif;font-weight:700;color:var(--green);font-size:0.9rem;}
.cart-total{display:flex;justify-content:space-between;margin-top:1rem;padding-top:1rem;border-top:2px solid var(--green-light);}
.cart-total-lbl{font-weight:600;font-size:0.95rem;}
.cart-total-val{font-family:'Sora',sans-serif;font-weight:700;font-size:1.1rem;color:var(--green);}
.btn-remove{background:var(--red-light);color:var(--red);border:none;border-radius:6px;padding:3px 8px;font-size:0.75rem;cursor:pointer;font-weight:600;}
.qty-btn{background:var(--green-light);color:var(--green-dark);border:none;border-radius:6px;width:24px;height:24px;cursor:pointer;font-weight:700;}

/* PILL */
.pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;cursor:pointer;border:1.5px solid transparent;transition:all 0.2s;}
.pill.active,.pill:hover{background:var(--green);color:var(--white);border-color:var(--green);}
.pill.default{background:var(--card);color:var(--text2);border-color:var(--green-light);}

/* ALERT */
.alert{padding:14px 16px;border-radius:var(--radius-sm);font-size:0.85rem;margin-bottom:1rem;border-left:4px solid;}
.alert-info{background:var(--blue-light);border-color:var(--blue);color:#2B4C7E;}
.alert-success{background:var(--green-light);border-color:var(--green);color:var(--green-dark);}
.alert-red{background:var(--red-light);border-color:var(--red);color:#9B2C2C;}
.flash-wrap{max-width:960px;margin:1rem auto 0;padding:0 2rem;}

/* URGENCY */
.urgency-bar{background:var(--red);color:var(--white);padding:10px 2rem;text-align:center;font-size:0.82rem;font-weight:600;}
.urgency-bar a{color:var(--white);text-decoration:underline;cursor:pointer;}

/* UPLOAD */
.file-upload{display:none;}
.upload-preview{background:var(--green-light);border-radius:var(--radius-sm);padding:12px 16px;margin-top:10px;font-size:0.82rem;color:var(--green-dark);font-weight:500;display:none;}

/* MODAL OVERLAY */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:200;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:var(--card);border-radius:16px;padding:2rem;max-width:460px;width:90%;max-height:90vh;overflow-y:auto;position:relative;}
.modal h2{font-family:'Sora',sans-serif;font-weight:700;font-size:1.2rem;margin-bottom:1.2rem;color:var(--text);}
.modal-close{position:absolute;top:16px;right:16px;background:var(--bg);border:none;border-radius:50%;width:30px;height:30px;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;color:var(--text2);}

::-webkit-scrollbar{width:5px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--green-mid);border-radius:3px;}
</style>
</head>
<body>

<div class="urgency-bar">
  <svg style="width:14px;height:14px;vertical-align:middle;margin-right:6px;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
  Donneurs de sang urgents : groupe <strong>O-</strong> et <strong>AB+</strong> recherchés à Libreville — <a onclick="showSection('blood');setActiveByIndex(4)">S'inscrire comme donneur</a>
</div>

<nav>
  <div class="logo" onclick="showSection('home');setActiveByIndex(0)">
    <div class="logo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="#00A651" stroke-width="2.5"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
    </div>
    <span class="logo-text">Medi<span>-Express</span></span>
  </div>
  <div class="nav-tabs">
    <button class="nav-tab active" onclick="showSection('home');setActive(this)">Accueil</button>
    <button class="nav-tab" onclick="showSection('pharmacies');setActive(this)">Pharmacies</button>
    <button class="nav-tab" onclick="showSection('order');setActive(this)">Commander</button>
    <button class="nav-tab" onclick="showSection('scan');setActive(this)">Ordonnance</button>
    <button class="nav-tab" onclick="showSection('blood');setActive(this)">Don de Sang</button>
    <a class="nav-tab" href="{{ route('storefront.track') }}">Suivi</a>
  </div>
  <div class="nav-right">
    <button class="cart-btn" type="button" onclick="toggleCart()">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
      Panier
      <span id="cart-count" style="background:var(--amber);color:white;border-radius:10px;padding:1px 7px;font-size:0.72rem;">0</span>
    </button>
    @auth
      @if (auth()->user()->isStaff())
        <form method="POST" action="{{ route('auth.logout') }}" style="margin:0;">
          @csrf
          <button class="btn-nav btn-primary-nav" type="submit">Déconnexion</button>
        </form>
      @else
        <a href="{{ route('account.show') }}" title="Mon compte" style="width:38px;height:38px;border-radius:50%;overflow:hidden;border:2px solid rgba(255,255,255,.8);background:var(--white);display:grid;place-items:center;text-decoration:none;color:var(--green-dark);font-weight:700;">
          @if (auth()->user()->avatar_path)
            <img src="{{ Storage::url(auth()->user()->avatar_path) }}" alt="Photo de {{ auth()->user()->name }}" style="width:100%;height:100%;object-fit:cover;">
          @else
            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
          @endif
        </a>
        <form method="POST" action="{{ route('auth.logout') }}" style="margin:0;">
          @csrf
          <button class="btn-nav btn-primary-nav" type="submit">Déconnexion</button>
        </form>
      @endif
    @else
      <button class="btn-nav btn-primary-nav" type="button" onclick="openModal('login')">Connexion client</button>
    @endauth
  </div>
</nav>

@if (session('success'))
  <div class="flash-wrap"><div class="alert alert-success">{{ session('success') }}</div></div>
@endif
@if (session('error'))
  <div class="flash-wrap"><div class="alert alert-red">{{ session('error') }}</div></div>
@endif
@if ($errors->any())
  <div class="flash-wrap">
    <div class="alert alert-red">
      <strong>Veuillez corriger les erreurs suivantes :</strong>
      <ul style="margin:6px 0 0 18px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif

<!-- CART PANEL -->
<div id="cart-panel" class="cart-panel">
  <div style="padding:1.5rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
      <h3 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;">Votre panier</h3>
      <button type="button" onclick="toggleCart()" style="background:var(--bg);border:none;cursor:pointer;font-size:0.8rem;color:var(--text2);padding:4px 10px;border-radius:6px;">Fermer ×</button>
    </div>
    <div id="cart-items"></div>
    <div class="cart-total">
      <span class="cart-total-lbl">Sous-total (+ {{ number_format($deliveryFee, 0, ',', ' ') }} FCFA livraison)</span>
      <span class="cart-total-val" id="cart-total">0 FCFA</span>
    </div>
    <button type="button" class="btn-full" onclick="goToOrder()" style="margin-top:1rem;">Finaliser ma commande</button>
  </div>
</div>

<!-- HOME SECTION -->
<div id="section-home" class="section active">
  <div class="hero">
    <div class="hero-inner">
      <div class="hero-badge">
        <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
        Service disponible à Libreville, Gabon
      </div>
      <h1>Vos médicaments<br><span>livrés chez vous</span><br>en 30 minutes</h1>
      <p>Commandez en ligne depuis la pharmacie la plus proche. Suivi en temps réel, paiement mobile et livraison rapide à domicile.</p>
      <div class="hero-btns">
        <button class="btn-hero btn-hero-primary" type="button" onclick="showSection('order');setActiveByIndex(2)">Commander maintenant</button>
        <button class="btn-hero btn-hero-ghost" type="button" onclick="showSection('pharmacies');setActiveByIndex(1)">Voir les pharmacies</button>
      </div>
      <div class="hero-stats">
        <div class="stat"><div class="stat-num">{{ $pharmacies->count() }}</div><div class="stat-lbl">Pharmacies partenaires</div></div>
        <div class="stat"><div class="stat-num">{{ $medications->count() }}</div><div class="stat-lbl">Médicaments en stock</div></div>
        <div class="stat"><div class="stat-num">&lt; 30</div><div class="stat-lbl">Minutes de livraison</div></div>
        <div class="stat"><div class="stat-num">{{ $donors->count() }}</div><div class="stat-lbl">Donneurs inscrits</div></div>
      </div>
    </div>
  </div>

  <div class="search-wrap" style="padding-top:1.5rem;">
    <div class="search-box">
      <svg width="18" height="18" fill="none" stroke="#8AA898" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:2px;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      <input class="search-input" placeholder="Rechercher un médicament, une DCI..." id="main-search" value="{{ $search }}" onkeydown="if(event.key==='Enter'){event.preventDefault();goToSearch();}">
      <button class="btn-search" type="button" onclick="goToSearch()">Rechercher</button>
    </div>
    <div id="search-suggest" style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap;">
      @foreach ($medications->take(5) as $med)
        <span class="pill default" onclick="quickSearch(@js($med->name))">{{ $med->name }}</span>
      @endforeach
    </div>
  </div>

  <div class="content">
    <div class="grid-4" style="margin-top:0.5rem;">
      <div class="card" style="cursor:pointer;" onclick="showSection('pharmacies');setActiveByIndex(1)">
        <div class="card-icon green" style="margin-bottom:0.7rem;">
          <svg width="22" height="22" fill="none" stroke="var(--green)" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <h3>Pharmacies proches</h3>
        <p>Trouver la pharmacie la plus proche et voir ses stocks</p>
      </div>
      <div class="card" style="cursor:pointer;" onclick="showSection('order');setActiveByIndex(2)">
        <div class="card-icon amber" style="margin-bottom:0.7rem;">
          <svg width="22" height="22" fill="none" stroke="var(--amber)" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
        <h3>Commander</h3>
        <p>Commandez vos médicaments et suivez la livraison</p>
      </div>
      <div class="card" style="cursor:pointer;" onclick="showSection('scan');setActiveByIndex(3)">
        <div class="card-icon blue" style="margin-bottom:0.7rem;">
          <svg width="22" height="22" fill="none" stroke="var(--blue)" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg>
        </div>
        <h3>Scanner ordonnance</h3>
        <p>Uploadez votre ordonnance pour commander facilement</p>
      </div>
      <div class="card" style="cursor:pointer;" onclick="showSection('blood');setActiveByIndex(4)">
        <div class="card-icon red" style="margin-bottom:0.7rem;">
          <svg width="22" height="22" fill="none" stroke="var(--red)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 1 7 7c0 5-7 13-7 13S5 14 5 9a7 7 0 0 1 7-7z"/></svg>
        </div>
        <h3>Don de sang</h3>
        <p>Registre des donneurs bénévoles — sauver une vie</p>
      </div>
    </div>

    <div class="alert alert-success" style="margin-top:1.5rem;">
      <strong>Nouveau :</strong> Confirmation par e-mail instantanée &amp; paiement mobile (Airtel Money / Moov Money), carte ou cash à la livraison.
    </div>

    <h2 class="section-title">Comment ça fonctionne</h2>
    <div class="card" style="padding:1.5rem;">
      <div class="order-step">
        <div class="step-num">1</div>
        <div class="step-body">
          <h4>Choisissez votre pharmacie</h4>
          <p>Trouvez la pharmacie partenaire la plus proche grâce à la géolocalisation et consultez ses médicaments disponibles en temps réel.</p>
        </div>
      </div>
      <div class="order-step">
        <div class="step-num">2</div>
        <div class="step-body">
          <h4>Passez votre commande</h4>
          <p>Sélectionnez vos médicaments, renseignez votre adresse et votre e-mail de confirmation, puis validez votre commande.</p>
        </div>
      </div>
      <div class="order-step">
        <div class="step-num">3</div>
        <div class="step-body">
          <h4>Suivez votre livraison</h4>
          <p>Un livreur partenaire récupère votre commande et vous la livre à domicile. Suivez son avancement avec votre numéro <span style="font-family:monospace;">ME-...</span>.</p>
        </div>
      </div>
      <div class="order-step">
        <div class="step-num">4</div>
        <div class="step-body">
          <h4>Recevez et vérifiez</h4>
          <p>Confirmez la réception et retrouvez votre récapitulatif envoyé directement par e-mail.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PHARMACIES SECTION -->
<div id="section-pharmacies" class="section">
  <div style="background:linear-gradient(135deg,var(--green-dark),var(--green));padding:2rem;color:white;">
    <div style="max-width:960px;margin:0 auto;">
      <h2 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.5rem;margin-bottom:0.4rem;">Pharmacies Partenaires</h2>
      <p style="opacity:0.85;font-size:0.9rem;">Trouvez la pharmacie la plus proche et consultez ses médicaments disponibles</p>
    </div>
  </div>
  <div class="content" style="padding-top:1.5rem;">
    <div class="grid-2" style="gap:1.5rem;">
      <div>
        <div style="display:flex;gap:8px;margin-bottom:1rem;flex-wrap:wrap;">
          <span class="pill active" onclick="filterPharma('all',this)">Toutes</span>
          <span class="pill default" onclick="filterPharma('open',this)">Ouvertes</span>
          <span class="pill default" onclick="filterPharma('24h',this)">24h/24</span>
          <span class="pill default" onclick="filterPharma('near',this)">Proches</span>
        </div>
        <div id="pharma-list" style="display:flex;flex-direction:column;gap:10px;"></div>
      </div>
      <div>
        <div class="map-mock">
          <div class="map-grid"></div>
          <div class="map-pin" style="left:48%;top:42%;"><div class="pin-dot you"></div><div class="pin-label">Vous</div></div>
          <div class="map-pin" style="left:32%;top:28%;"><div class="pin-dot pharma"></div><div class="pin-label">Centrale</div></div>
          <div class="map-pin" style="left:62%;top:55%;"><div class="pin-dot pharma"></div><div class="pin-label">du Port</div></div>
          <div class="map-pin" style="left:22%;top:60%;"><div class="pin-dot pharma"></div><div class="pin-label">Angondjé</div></div>
          <div class="map-pin" style="left:70%;top:22%;"><div class="pin-dot pharma"></div><div class="pin-label">Akanda</div></div>
          <div class="map-pin" style="left:50%;top:72%;"><div class="pin-dot pharma"></div><div class="pin-label">Lalala</div></div>
          <div style="position:absolute;bottom:10px;right:10px;background:var(--white);border-radius:8px;padding:6px 10px;font-size:0.72rem;color:var(--text2);box-shadow:var(--shadow);">
            <div style="display:flex;align-items:center;gap:6px;margin-bottom:3px;"><div class="pin-dot you" style="width:10px;height:10px;flex-shrink:0;"></div> Votre position</div>
            <div style="display:flex;align-items:center;gap:6px;"><div class="pin-dot pharma" style="width:10px;height:10px;flex-shrink:0;"></div> Pharmacie partenaire</div>
          </div>
        </div>
        <div id="pharma-catalog" style="margin-top:1rem;"></div>
      </div>
    </div>
  </div>
</div>

<!-- ORDER SECTION (REAL LARAVEL CHECKOUT) -->
<div id="section-order" class="section">
  <div style="background:linear-gradient(135deg,var(--green-dark),var(--green));padding:2rem;color:white;">
    <div style="max-width:960px;margin:0 auto;">
      <h2 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.5rem;margin-bottom:0.4rem;">Commander vos médicaments</h2>
      <p style="opacity:0.85;font-size:0.9rem;">Ajoutez vos produits au panier, choisissez votre paiement et recevez une confirmation par e-mail</p>
    </div>
  </div>
  <div class="content" style="padding-top:1.5rem;">
    <div class="grid-2" style="gap:1.5rem;align-items:start;">
      <div>
        <form method="POST" action="{{ route('storefront.checkout') }}" id="checkout-form" class="card">
          @csrf
          <div id="cart-hidden-inputs"></div>

          <h3 style="font-family:'Sora',sans-serif;font-weight:600;margin-bottom:0.9rem;font-size:0.95rem;">Informations &amp; livraison</h3>
          <div class="form-group">
            <label class="form-label" for="customer_name">Nom complet *</label>
            <input type="text" class="form-input" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Ex: Bertrand Ona" required>
          </div>
          <div class="grid-2" style="gap:10px;">
            <div class="form-group">
              <label class="form-label" for="customer_phone">Téléphone *</label>
              <input type="tel" class="form-input" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" placeholder="+241 07 XX XX XX" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="delivery_city">Ville *</label>
              <input type="text" class="form-input" id="delivery_city" name="delivery_city" value="{{ old('delivery_city', 'Libreville') }}" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="customer_email">E-mail (confirmation de commande)</label>
            <input type="email" class="form-input" id="customer_email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="bertrandona@gmail.com">
          </div>
          <div class="form-group">
            <label class="form-label" for="delivery_address">Adresse de livraison *</label>
            <input type="text" class="form-input" id="delivery_address" name="delivery_address" value="{{ old('delivery_address', auth()->user()->address ?? '') }}" placeholder="Ex: Bd Triomphal, Libreville" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="delivery_notes">Note au livreur</label>
            <input type="text" class="form-input" id="delivery_notes" name="delivery_notes" value="{{ old('delivery_notes') }}" placeholder="Repère, portail, étage...">
          </div>
          <div class="form-group">
            <label class="form-label" for="payment_method">Mode de paiement *</label>
            <select class="form-input form-select" id="payment_method" name="payment_method" required>
              @foreach ($paymentMethods as $method)
                <option value="{{ $method->value }}" @selected(old('payment_method') === $method->value)>{{ $method->label() }}</option>
              @endforeach
            </select>
          </div>

          <h3 style="font-family:'Sora',sans-serif;font-weight:600;margin:1.2rem 0 0.4rem;font-size:0.95rem;">Récapitulatif commande</h3>
          <div id="order-summary">
            <div style="text-align:center;padding:1.2rem 0;color:var(--text3);font-size:0.85rem;">Aucun article dans le panier</div>
          </div>
          <div id="rx-warning" class="alert alert-info" style="display:none;margin-top:0.8rem;margin-bottom:0.5rem;">
            <strong>Ordonnance requise :</strong> un pharmacien vérifiera votre ordonnance avant l'expédition.
          </div>

          <button type="submit" class="btn-full" id="checkout-submit-btn" disabled>Confirmer et passer commande</button>
        </form>
      </div>

      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.8rem;flex-wrap:wrap;gap:8px;">
          <h3 style="font-family:'Sora',sans-serif;font-weight:600;font-size:0.95rem;">Catalogue médicaments</h3>
          <div style="display:flex;gap:6px;">
            <span class="pill active" onclick="filterMeds('all',this)">Tous</span>
            <span class="pill default" onclick="filterMeds('otc',this)">Sans ordo.</span>
            <span class="pill default" onclick="filterMeds('rx',this)">Sur ordo.</span>
          </div>
        </div>
        <div style="margin-bottom:0.8rem;">
          <input type="search" class="form-input" id="catalog-filter-input" placeholder="Filtrer par nom ou catégorie..." oninput="renderOrderCatalog()">
        </div>
        <div id="order-catalog" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;"></div>
      </div>
    </div>
  </div>
</div>

<!-- SCAN SECTION (REAL LARAVEL PRESCRIPTION UPLOAD) -->
<div id="section-scan" class="section">
  <div style="background:linear-gradient(135deg,#1A56DB,#2B6CB0);padding:2rem;color:white;">
    <div style="max-width:960px;margin:0 auto;">
      <h2 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.5rem;margin-bottom:0.4rem;">Scanner une ordonnance</h2>
      <p style="opacity:0.85;font-size:0.9rem;">Uploadez ou saisissez votre ordonnance — un pharmacien partenaire la valide</p>
    </div>
  </div>
  <div class="content" style="padding-top:1.5rem;">
    <div class="grid-2" style="gap:1.5rem;align-items:start;">
      <form method="POST" action="{{ route('storefront.prescriptions.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="alert alert-info">
          <strong>Important :</strong> Seuls les pharmaciens partenaires valident les ordonnances numérisées.
        </div>
        <div class="scan-area" onclick="document.getElementById('file-upload').click()">
          <input type="file" id="file-upload" name="prescription_file" class="file-upload" accept="image/*,.pdf" onchange="handleScan(this)">
          <input type="file" id="camera-upload" class="file-upload" accept="image/*" capture="environment" onchange="handleCameraScan(this)">
          <div class="scan-icon">
            <svg width="28" height="28" fill="none" stroke="var(--green)" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>
          </div>
          <div class="scan-title">Cliquez pour uploader votre ordonnance</div>
          <div class="scan-sub">Formats acceptés : JPG, PNG, PDF — Max 10 Mo</div>
        </div>
        <button type="button" class="btn-full" style="margin-top:0.75rem;" onclick="event.stopPropagation();document.getElementById('camera-upload').click();">
          Scanner avec l’appareil photo
        </button>
        <div class="upload-preview" id="upload-preview">
          <svg width="14" height="14" fill="none" stroke="var(--green)" stroke-width="2" style="margin-right:6px;vertical-align:middle;" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
          <span id="upload-name">Fichier chargé</span>
        </div>

        <div class="card" style="margin-top:1rem;">
          <h3 style="font-family:'Sora',sans-serif;font-weight:600;font-size:0.9rem;margin-bottom:1rem;">Détails de l'ordonnance</h3>
          <div class="form-group">
            <label class="form-label">Nom du médecin prescripteur</label>
            <input type="text" name="doctor_name" class="form-input" placeholder="Dr. Jean Mba Obiang">
          </div>
          <div class="form-group">
            <label class="form-label">Date de l'ordonnance</label>
            <input type="date" name="prescribed_at" class="form-input" value="{{ now()->toDateString() }}">
          </div>
          <div class="form-group">
            <label class="form-label">Médicaments (un par ligne)</label>
            <textarea name="medications_text" class="form-input" rows="4" placeholder="Amoxicilline 500mg x2&#10;Doliprane 1000 x1"></textarea>
          </div>
          <button type="submit" class="btn-full">Soumettre l'ordonnance</button>
        </div>
      </form>
      <div>
        <div class="card" style="margin-bottom:1rem;">
          <h3 style="font-family:'Sora',sans-serif;font-weight:600;font-size:0.9rem;margin-bottom:0.8rem;">Comment ça fonctionne</h3>
          <div class="order-step" style="padding:0.6rem 0;">
            <div class="step-num" style="width:26px;height:26px;font-size:0.78rem;">1</div>
            <div class="step-body"><h4 style="font-size:0.85rem;">Photographiez ou uploadez</h4><p>Prenez une photo nette de votre ordonnance médicale.</p></div>
          </div>
          <div class="order-step" style="padding:0.6rem 0;">
            <div class="step-num" style="width:26px;height:26px;font-size:0.78rem;">2</div>
            <div class="step-body"><h4 style="font-size:0.85rem;">Enregistrement sécurisé</h4><p>Votre ordonnance est stockée côté serveur pour revue.</p></div>
          </div>
          <div class="order-step" style="padding:0.6rem 0;">
            <div class="step-num" style="width:26px;height:26px;font-size:0.78rem;">3</div>
            <div class="step-body"><h4 style="font-size:0.85rem;">Validation pharmacien</h4><p>Un pharmacien partenaire valide votre ordonnance.</p></div>
          </div>
          <div class="order-step" style="padding:0.6rem 0;border-bottom:none;">
            <div class="step-num" style="width:26px;height:26px;font-size:0.78rem;">4</div>
            <div class="step-body"><h4 style="font-size:0.85rem;">Livraison</h4><p>Commande préparée et livrée à votre domicile.</p></div>
          </div>
        </div>
        <div class="card" style="background:var(--blue-light);border-color:#BEE3F8;">
          <h3 style="font-family:'Sora',sans-serif;font-weight:600;font-size:0.9rem;margin-bottom:0.6rem;color:var(--blue);">Ordonnances soumises récemment</h3>
          <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse ($prescriptions as $rx)
              <div style="background:white;border-radius:8px;padding:10px 12px;border:1px solid #BEE3F8;">
                <div style="font-weight:600;font-size:0.85rem;">{{ $rx->doctor_name ?: 'Médecin non précisé' }} — {{ $rx->prescribed_at?->format('d/m/Y') }}</div>
                <div style="font-size:0.75rem;color:var(--text2);">{{ $rx->original_filename ?: ($rx->medications_text ? Str::limit($rx->medications_text, 60) : 'Ordonnance enregistrée') }}</div>
              </div>
            @empty
              <div style="font-size:0.82rem;color:var(--text2);">Aucune ordonnance soumise pour le moment.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- BLOOD SECTION (REAL LARAVEL DONOR REGISTRY) -->
<div id="section-blood" class="section">
  <div style="background:linear-gradient(135deg,#9B2C2C,var(--red));padding:2rem;color:white;">
    <div style="max-width:960px;margin:0 auto;">
      <h2 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.5rem;margin-bottom:0.4rem;">Don de Sang — Registre des Donneurs</h2>
      <p style="opacity:0.85;font-size:0.9rem;">Inscrivez-vous comme donneur bénévole et sauvez des vies à Libreville</p>
    </div>
  </div>
  <div class="content" style="padding-top:1.5rem;">
    <div class="alert alert-red" style="margin-bottom:1.5rem;">
      <strong>Urgence médicale :</strong> Groupes O- et AB+ recherchés d'urgence à l'Hôpital de Libreville.
    </div>
    <div class="grid-2" style="gap:1.5rem;align-items:start;">
      <div>
        <h2 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.1rem;margin-bottom:1rem;">S'inscrire comme donneur</h2>
        <form method="POST" action="{{ route('storefront.donors.store') }}" class="card">
          @csrf
          <div class="form-group">
            <label class="form-label">Prénom et Nom *</label>
            <input type="text" class="form-input" name="name" placeholder="Jean Mba Obiang" required>
          </div>
          <div class="form-group">
            <label class="form-label">Groupe sanguin *</label>
            <select class="form-input form-select" name="blood_type" required>
              <option value="">-- Sélectionner --</option>
              <option>A+</option><option>A-</option>
              <option>B+</option><option>B-</option>
              <option>O+</option><option>O-</option>
              <option>AB+</option><option>AB-</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Téléphone *</label>
            <input type="tel" class="form-input" name="phone" placeholder="+241 07 XX XX XX" required>
          </div>
          <div class="form-group">
            <label class="form-label">Quartier / Zone *</label>
            <select class="form-input form-select" name="zone" required>
              <option>Libreville Centre</option>
              <option>Akanda</option>
              <option>Angondjé</option>
              <option>Owendo</option>
              <option>Ntoum</option>
              <option>Autre</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Disponibilité *</label>
            <select class="form-input form-select" name="availability" required>
              <option>Urgences uniquement</option>
              <option>Week-ends</option>
              <option>Semaine en journée</option>
              <option>Toujours disponible</option>
            </select>
          </div>
          <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:1rem;">
            <input type="checkbox" id="consent" name="consent" value="1" required style="margin-top:3px;cursor:pointer;accent-color:var(--red);">
            <label for="consent" style="font-size:0.82rem;color:var(--text2);cursor:pointer;line-height:1.5;">J'accepte d'être contacté en cas de besoin urgent et confirme être en bonne santé.</label>
          </div>
          <button type="submit" class="btn-full red">S'inscrire comme donneur</button>
        </form>
      </div>
      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.8rem;flex-wrap:wrap;gap:6px;">
          <h2 style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.1rem;">Donneurs inscrits</h2>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <span class="pill active" onclick="filterDonors('all',this)">Tous</span>
            <span class="pill default" onclick="filterDonors('O-',this)">O-</span>
            <span class="pill default" onclick="filterDonors('AB+',this)">AB+</span>
            <span class="pill default" onclick="filterDonors('O+',this)">O+</span>
          </div>
        </div>
        <div id="donors-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;"></div>
        <div id="donors-stats" style="margin-top:1rem;"></div>
      </div>
    </div>
  </div>
</div>

<footer class="client-footer" aria-label="Pied de page Medi-Express">
  <div class="client-footer-inner">
    <div>
      <div class="client-footer-brand">
        <span class="brand-mark">+</span>
        <span>Medi-Express</span>
      </div>
      <p style="max-width:430px;">Votre pharmacie en ligne à Libreville : commandez vos médicaments, envoyez une ordonnance et suivez vos livraisons à domicile.</p>
    </div>
    <div>
      <div class="footer-title">Navigation</div>
      <ul class="footer-links">
        <li><a href="{{ route('storefront.index') }}">Accueil</a></li>
        <li><a href="{{ route('storefront.track') }}">Suivi de commande</a></li>
        <li><a href="#" onclick="showSection('scan');return false;">Ordonnances</a></li>
        <li><a href="#" onclick="showSection('blood');return false;">Don de sang</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-title">Accès</div>
      <ul class="footer-links">
        <li><a href="{{ route('login') }}">Espace pharmacie</a></li>
        <li><a href="#" onclick="openModal('login');return false;">Connexion client</a></li>
        <li><a href="#" onclick="openModal('register');return false;">Créer un compte client</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© {{ date('Y') }} Medi-Express — Tous droits réservés.</span>
    <span>Pharmacie en ligne & livraison à domicile</span>
  </div>
</footer>

<!-- LOGIN MODAL -->
<div class="modal-overlay" id="modal-login">
  <div class="modal">
    <button class="modal-close" type="button" onclick="closeModal('login')">×</button>
    <h2>Connexion client</h2>
    <p style="font-size:0.82rem;color:var(--text2);margin-bottom:1rem;">Connectez-vous avec votre compte client Medi-Express.</p>
    <form method="POST" action="{{ route('auth.login.submit') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="login_email">Adresse e-mail</label>
        <input id="login_email" type="email" name="email" class="form-input" placeholder="vous@example.com" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="login_password">Mot de passe</label>
        <input id="login_password" type="password" name="password" class="form-input" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-full">Se connecter</button>
    </form>
    <p style="font-size:0.82rem;text-align:center;margin-top:1rem;color:var(--text2);">
      Pas encore de compte ?
      <button type="button" onclick="closeModal('login');openModal('register')" style="border:0;background:none;color:var(--green);font-weight:700;cursor:pointer;">Créer un compte client</button>
    </p>
  </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal-overlay" id="modal-register">
  <div class="modal">
    <button class="modal-close" type="button" onclick="closeModal('register')" aria-label="Fermer">×</button>
    <h2>Créer un compte client</h2>
    <p style="font-size:0.82rem;color:var(--text2);margin-bottom:1rem;">Créez votre compte pour passer et suivre vos commandes.</p>
    <form method="POST" action="{{ route('auth.register') }}">
      @csrf
      <div class="form-group">
        <label class="form-label" for="register_name">Nom complet</label>
        <input id="register_name" type="text" name="name" class="form-input" value="{{ old('name') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="register_email">Adresse e-mail</label>
        <input id="register_email" type="email" name="email" class="form-input" value="{{ old('email') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="register_phone">Téléphone</label>
        <input id="register_phone" type="tel" name="phone" class="form-input" value="{{ old('phone') }}">
      </div>
      <div class="form-group">
        <label class="form-label" for="register_address">Adresse</label>
        <input id="register_address" type="text" name="address" class="form-input" value="{{ old('address') }}">
      </div>
      <div class="form-group">
        <label class="form-label" for="register_password">Mot de passe</label>
        <input id="register_password" type="password" name="password" class="form-input" minlength="8" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="register_password_confirmation">Confirmer le mot de passe</label>
        <input id="register_password_confirmation" type="password" name="password_confirmation" class="form-input" minlength="8" required>
      </div>
      <button type="submit" class="btn-full">Créer mon compte</button>
    </form>
  </div>
</div>

<div class="toast" id="toast"></div>

@php
  $pharmaciesJson = $pharmacies->map(fn ($p) => [
    'id' => $p->slug,
    'name' => $p->name,
    'dist' => $p->distance_label,
    'addr' => $p->address,
    'open' => (bool) $p->is_open,
    'h24' => (bool) $p->is_24h,
    'rating' => number_format((float) $p->rating, 1),
    'count' => (int) $p->reviews_count,
  ])->values();

  $catalogJson = $medications->map(fn ($m) => [
    'id' => $m->id,
    'name' => $m->name,
    'cat' => $m->category,
    'price' => (float) $m->price,
    'stock' => (int) $m->stock_quantity,
    'type' => $m->requires_prescription ? 'rx' : 'otc',
    'image_url' => $m->image_url,
  ])->values();

  $donorsJson = $donors->map(fn ($d) => [
    'name' => $d->name,
    'blood' => $d->blood_type,
    'zone' => $d->zone,
    'avail' => $d->availability,
    'phone' => $d->phone,
  ])->values();
@endphp
<script>
const DELIVERY_FEE = {{ json_encode((float) $deliveryFee) }};
const pharmacies = @json($pharmaciesJson);
const catalog = @json($catalogJson);
const donors = @json($donorsJson);

let cart = [];
let selectedPharma = null;
let currentMedFilter = 'all';

const fmt = (val) => Math.round(Number(val)).toLocaleString('fr-FR') + ' FCFA';

function showSection(id){
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.getElementById('section-' + id).classList.add('active');
  if(id === 'pharmacies') renderPharmaList('all');
  if(id === 'order') renderOrderCatalog();
  if(id === 'blood') renderDonors('all');
  document.getElementById('cart-panel').classList.remove('open');
  window.scrollTo({top: 0, behavior: 'smooth'});
}

function setActive(el){
  document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}
function setActiveByIndex(i){
  const tabs = document.querySelectorAll('.nav-tab');
  tabs.forEach(t => t.classList.remove('active'));
  if(tabs[i]) tabs[i].classList.add('active');
}

function renderPharmaList(filter){
  const list = document.getElementById('pharma-list');
  let data = pharmacies;
  if(filter === 'open') data = pharmacies.filter(p => p.open);
  if(filter === '24h') data = pharmacies.filter(p => p.h24);
  if(filter === 'near') data = [...pharmacies].sort((a,b) => parseFloat(a.dist) - parseFloat(b.dist));

  list.innerHTML = data.map(p => `
    <div class="pharma-card ${selectedPharma === p.id ? 'selected' : ''}" onclick="selectPharma('${p.id}')">
      <div style="display:flex;justify-content:space-between;align-items:start;">
        <div>
          <div class="pharma-name">${p.name}</div>
          <div class="pharma-dist">${p.dist} de vous</div>
          <div class="pharma-addr">${p.addr}</div>
        </div>
        <div style="text-align:right;">
          <div style="font-family:'Sora',sans-serif;font-weight:700;font-size:0.95rem;">${p.rating}★</div>
          <div style="font-size:0.72rem;color:var(--text3);">${p.count} avis</div>
        </div>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px;">
        <span class="pharma-status ${p.open ? 'open' : 'closed'}">
          <div class="dot ${p.open ? 'dot-green' : 'dot-red'}"></div>
          ${p.open ? (p.h24 ? 'Ouvert 24h/24' : 'Ouvert') : 'Fermé'}
        </span>
        <button type="button" style="background:var(--green-light);color:var(--green-dark);border:none;border-radius:6px;padding:5px 12px;font-size:0.75rem;font-weight:600;cursor:pointer;" onclick="viewCatalog(event,'${p.id}')">Voir catalogue →</button>
      </div>
    </div>
  `).join('');
}

function selectPharma(id){
  selectedPharma = id;
  renderPharmaList('all');
  viewCatalog({stopPropagation: () => {}}, id);
}

const medImgHtml = (m, height = 135) => m.image_url
  ? `<div class="product-img-wrap" style="height:${height}px;"><img class="product-img" src="${m.image_url}" alt="${m.name}" loading="lazy"></div>`
  : `<div class="product-img-wrap" style="height:${height}px;"><span class="product-img-placeholder">+</span></div>`;

function viewCatalog(e, pharmId){
  e.stopPropagation && e.stopPropagation();
  const pharma = pharmacies.find(p => p.id === pharmId);
  const div = document.getElementById('pharma-catalog');
  div.innerHTML = `
    <div style="background:var(--card);border:1px solid var(--green-light);border-radius:var(--radius);padding:1rem;box-shadow:var(--shadow);">
      <h3 style="font-family:'Sora',sans-serif;font-weight:600;font-size:0.9rem;margin-bottom:0.8rem;">Catalogue — ${pharma ? pharma.name : 'Pharmacie'}</h3>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
        ${catalog.slice(0, 6).map(m => `
          <div class="product-card" style="padding:0.8rem;">
            <span class="product-tag ${m.type === 'rx' ? 'tag-rx' : 'tag-otc'}">${m.type === 'rx' ? 'Ordo.' : 'OTC'}</span>
            ${medImgHtml(m, 100)}
            <div class="product-name" style="font-size:0.82rem;padding-right:0;">${m.name}</div>
            <div class="product-cat">${m.cat}</div>
            <div class="product-price" style="font-size:0.95rem;">${fmt(m.price)}</div>
            <button type="button" class="btn-add" onclick="addToCart(${m.id})" ${m.stock <= 0 ? 'disabled' : ''} style="padding:6px;font-size:0.78rem;">${m.stock <= 0 ? 'Rupture' : '+ Panier'}</button>
          </div>
        `).join('')}
      </div>
    </div>
  `;
}

function filterPharma(f, el){
  document.querySelectorAll('#section-pharmacies .pill').forEach(p => p.classList.replace('active','default'));
  el.classList.replace('default','active');
  renderPharmaList(f);
}

function renderOrderCatalog(){
  const div = document.getElementById('order-catalog');
  const filterInput = document.getElementById('catalog-filter-input');
  const term = filterInput ? filterInput.value.trim().toLowerCase() : '';
  let meds = catalog;
  if(currentMedFilter === 'otc') meds = meds.filter(m => m.type === 'otc');
  if(currentMedFilter === 'rx') meds = meds.filter(m => m.type === 'rx');
  if(term) meds = meds.filter(m => m.name.toLowerCase().includes(term) || m.cat.toLowerCase().includes(term));

  div.innerHTML = meds.map(m => {
    const inCart = cart.find(c => c.id === m.id);
    return `
      <div class="product-card">
        <span class="product-tag ${m.type === 'rx' ? 'tag-rx' : 'tag-otc'}">${m.type === 'rx' ? 'Ordo.' : 'OTC'}</span>
        ${medImgHtml(m, 130)}
        <div class="product-name" style="padding-right:0;">${m.name}</div>
        <div class="product-cat">${m.cat}</div>
        <div class="product-stock">${m.stock > 0 ? m.stock + ' en stock' : 'Rupture'}</div>
        <div class="product-price">${fmt(m.price)}</div>
        <button type="button" class="btn-add ${inCart ? 'added' : ''}" onclick="addToCart(${m.id})" ${m.stock <= 0 ? 'disabled' : ''}>
          ${m.stock <= 0 ? 'Rupture' : (inCart ? '✓ Dans le panier (' + inCart.qty + ')' : '+ Ajouter')}
        </button>
      </div>
    `;
  }).join('');
  updateOrderSummary();
}

function filterMeds(f, el){
  currentMedFilter = f;
  document.querySelectorAll('#section-order .pill').forEach(p => p.classList.replace('active','default'));
  el.classList.replace('default','active');
  renderOrderCatalog();
}

function addToCart(id){
  const m = catalog.find(c => c.id === id);
  if(!m || m.stock <= 0) return;
  const existing = cart.find(c => c.id === id);
  if(existing){
    if(existing.qty < m.stock) existing.qty += 1;
  } else {
    cart.push({...m, qty: 1});
  }
  showToast(`${m.name} ajouté au panier`);
  updateCartUI();
  renderOrderCatalog();
}

function changeQty(id, delta){
  const item = cart.find(c => c.id === id);
  if(!item) return;
  item.qty += delta;
  if(item.qty <= 0) cart = cart.filter(c => c.id !== id);
  else if(item.qty > item.stock) item.qty = item.stock;
  updateCartUI();
  renderOrderCatalog();
}

function removeFromCart(id){
  cart = cart.filter(c => c.id !== id);
  updateCartUI();
  renderOrderCatalog();
}

function updateCartUI(){
  const totalQty = cart.reduce((s, c) => s + c.qty, 0);
  const countEl = document.getElementById('cart-count');
  if(countEl) countEl.textContent = totalQty;
  const items = document.getElementById('cart-items');
  if(cart.length === 0){
    items.innerHTML = '<div style="text-align:center;padding:1rem;color:var(--text3);font-size:0.85rem;">Panier vide</div>';
    document.getElementById('cart-total').textContent = fmt(0);
    return;
  }
  items.innerHTML = cart.map(c => `
    <div class="cart-item">
      <div style="flex:1;">
        <div class="cart-item-name">${c.name}</div>
        <div style="font-size:0.75rem;color:var(--text3);">${c.cat} • ${fmt(c.price)}</div>
      </div>
      <div style="display:flex;align-items:center;gap:6px;">
        <button type="button" class="qty-btn" onclick="changeQty(${c.id}, -1)">−</button>
        <span style="min-width:18px;text-align:center;font-weight:700;">${c.qty}</span>
        <button type="button" class="qty-btn" onclick="changeQty(${c.id}, 1)">+</button>
        <span class="cart-item-price">${fmt(c.price * c.qty)}</span>
        <button type="button" class="btn-remove" onclick="removeFromCart(${c.id})">×</button>
      </div>
    </div>
  `).join('');
  const subtotal = cart.reduce((s, c) => s + (c.price * c.qty), 0);
  document.getElementById('cart-total').textContent = fmt(subtotal + DELIVERY_FEE);
}

function updateOrderSummary(){
  const div = document.getElementById('order-summary');
  const hidden = document.getElementById('cart-hidden-inputs');
  const rxWarn = document.getElementById('rx-warning');
  const submitBtn = document.getElementById('checkout-submit-btn');

  hidden.innerHTML = '';
  if(cart.length === 0){
    div.innerHTML = '<div style="text-align:center;padding:1.2rem 0;color:var(--text3);font-size:0.85rem;">Aucun article dans le panier</div>';
    rxWarn.style.display = 'none';
    submitBtn.disabled = true;
    return;
  }

  let needsRx = false;
  let subtotal = 0;
  cart.forEach((c, idx) => {
    subtotal += c.price * c.qty;
    if(c.type === 'rx') needsRx = true;
    hidden.innerHTML += `<input type="hidden" name="items[${idx}][medication_id]" value="${c.id}">`;
    hidden.innerHTML += `<input type="hidden" name="items[${idx}][quantity]" value="${c.qty}">`;
  });

  div.innerHTML = cart.map(c => `
    <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid var(--green-light);font-size:0.85rem;gap:8px;">
      <span>${c.qty}× ${c.name}</span>
      <span style="display:flex;align-items:center;gap:6px;">
        <span style="font-weight:600;color:var(--green);">${fmt(c.price * c.qty)}</span>
        <button type="button" class="btn-remove" onclick="removeFromCart(${c.id})">×</button>
      </span>
    </div>
  `).join('') + `
    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.82rem;color:var(--text2);">
      <span>Livraison</span><span>${fmt(DELIVERY_FEE)}</span>
    </div>
    <div style="display:flex;justify-content:space-between;padding:8px 0 0;font-family:'Sora',sans-serif;font-weight:700;font-size:0.95rem;border-top:1.5px solid var(--green);">
      <span>Total</span><span style="color:var(--green);">${fmt(subtotal + DELIVERY_FEE)}</span>
    </div>
  `;

  rxWarn.style.display = needsRx ? 'block' : 'none';
  submitBtn.disabled = false;
}

function toggleCart(){
  document.getElementById('cart-panel').classList.toggle('open');
  updateCartUI();
}

function goToOrder(){
  document.getElementById('cart-panel').classList.remove('open');
  showSection('order');
  setActiveByIndex(2);
}

function handleScan(input){
  if(!input.files || !input.files[0]) return;
  document.getElementById('upload-preview').style.display = 'block';
  document.getElementById('upload-name').textContent = input.files[0].name;
  showToast('Fichier prêt — cliquez sur Soumettre l\'ordonnance');
}

function handleCameraScan(input){
  if(!input.files || !input.files[0]) return;
  const dataTransfer = new DataTransfer();
  dataTransfer.items.add(input.files[0]);
  const fileInput = document.getElementById('file-upload');
  fileInput.files = dataTransfer.files;
  handleScan(fileInput);
}

function renderDonors(filter){
  let data = filter === 'all' ? donors : donors.filter(d => d.blood === filter);
  const grid = document.getElementById('donors-grid');
  grid.innerHTML = data.map(d => `
    <div class="blood-card">
      <div class="blood-header">
        <div class="blood-type">${d.blood}</div>
        <div><div class="blood-name">${d.name}</div><div class="blood-meta">${d.zone}</div></div>
      </div>
      <div style="font-size:0.78rem;color:var(--text2);margin-top:4px;">${d.avail}</div>
      <div class="blood-status"><div class="status-dot"></div><span class="status-text">Disponible pour don</span></div>
      <button type="button" style="width:100%;margin-top:10px;padding:7px;background:var(--red-light);color:var(--red);border:1.5px solid #FEB2B2;border-radius:8px;cursor:pointer;font-size:0.78rem;font-weight:600;" onclick="showToast('Contact : ${d.phone}')">Contacter ce donneur</button>
    </div>
  `).join('');

  const groups = {};
  donors.forEach(d => { groups[d.blood] = (groups[d.blood] || 0) + 1; });
  document.getElementById('donors-stats').innerHTML = `
    <div style="background:var(--card);border:1px solid #FEB2B2;border-radius:var(--radius);padding:1rem;margin-top:0.5rem;">
      <div style="font-family:'Sora',sans-serif;font-weight:600;font-size:0.85rem;margin-bottom:0.8rem;">Répartition par groupe</div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        ${Object.entries(groups).map(([g, n]) => `
          <div style="background:var(--red-light);border-radius:8px;padding:6px 12px;text-align:center;">
            <div style="font-family:'Sora',sans-serif;font-weight:700;font-size:1.1rem;color:var(--red);">${g}</div>
            <div style="font-size:0.72rem;color:var(--text2);">${n} donneur${n > 1 ? 's' : ''}</div>
          </div>
        `).join('')}
      </div>
      <div style="margin-top:1rem;padding-top:0.8rem;border-top:1px solid #FEB2B2;font-size:0.82rem;color:var(--text2);">
        <strong style="color:var(--text);">${donors.length} donneurs</strong> inscrits dans notre base
      </div>
    </div>
  `;
}

function filterDonors(f, el){
  document.querySelectorAll('#section-blood .pill').forEach(p => { p.classList.remove('active'); p.classList.add('default'); });
  el.classList.remove('default'); el.classList.add('active');
  renderDonors(f);
}

function goToSearch(){
  const q = document.getElementById('main-search').value;
  showSection('order');
  setActiveByIndex(2);
  document.getElementById('catalog-filter-input').value = q;
  renderOrderCatalog();
}

function quickSearch(q){
  document.getElementById('main-search').value = q;
  goToSearch();
}

function openModal(id){ document.getElementById('modal-' + id).classList.add('open'); }
function closeModal(id){ document.getElementById('modal-' + id).classList.remove('open'); }

function showToast(msg){
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

renderPharmaList('all');
renderDonors('all');
renderOrderCatalog();
</script>
</body>
</html>

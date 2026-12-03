@extends('layouts.app')

@section('title', '✨ Home — Manas Creations')

@section('styles')
<style>
/* ── SCROLL PROGRESS BAR ── */
#scroll-progress {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  z-index: 1200;
  pointer-events: none;
  transform-origin: left center;
  transform: scaleX(var(--scroll-progress, 0));
  background: linear-gradient(90deg, var(--gold), var(--gold-light), #fff3cf);
  box-shadow: 0 0 12px rgba(201, 168, 76, 0.55);
}

/* ── TOP PROGRESSIVE BLUR VEIL (Apple Frosted Header Backdrop) ── */
#top-blur-veil {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: 98px;
  z-index: 950;
  pointer-events: none;
  opacity: 0;
  background: linear-gradient(to bottom, rgba(var(--dark-rgb), 0.88) 0%, rgba(var(--dark-rgb), 0.7) 58%, rgba(var(--dark-rgb), 0.2) 86%, transparent 100%);
  backdrop-filter: blur(28px) saturate(190%);
  -webkit-backdrop-filter: blur(28px) saturate(190%);
  -webkit-mask-image: linear-gradient(to bottom, #000 0%, #000 68%, transparent 100%);
  mask-image: linear-gradient(to bottom, #000 0%, #000 68%, transparent 100%);
  transition: opacity 0.32s ease;
}
#top-blur-veil.active {
  opacity: 1;
}

/* ── NAV (Apple Liquid Glass) ── */
#nav {
  position: fixed;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  z-index: 1000;
  padding: 16px 5%;
  transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
}
#nav.scrolled {
  top: 12px;
  width: 90%;
  max-width: 1100px;
  padding: 0;
}
.nav-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 62px;
  padding: 0 26px;
  border-radius: 20px;
  background: var(--apple-glass);
  backdrop-filter: var(--apple-blur);
  -webkit-backdrop-filter: var(--apple-blur);
  border: 1px solid var(--apple-glass-border);
  box-shadow: var(--apple-shadow), var(--apple-specular);
  transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
  position: relative;
  overflow: hidden;
}
.nav-inner::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 200%;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold-light), var(--gold), var(--gold-light), transparent);
  animation: navShimmerLine 4s linear infinite;
  pointer-events: none;
}
#nav.scrolled .nav-inner {
  border-radius: 999px;
  background: var(--apple-glass-strong);
  border-color: var(--apple-glass-border-gold);
  box-shadow: 0 18px 48px rgba(0, 0, 0, 0.36), var(--apple-specular);
}

@keyframes navShimmerLine{0%{left:-100%}100%{left:100%}}

/* Logo */
.nav-logo{font-family:'Playfair Display',serif;font-size:22px;font-weight:800;letter-spacing:.4px;position:relative;display:flex;align-items:center;gap:10px;white-space:nowrap;flex-shrink:0}
.nav-logo-icon{width:38px;height:38px;border-radius:11px;background:#080604;border:1.5px solid rgba(201,168,76,0.7);display:flex;align-items:center;justify-content:center;overflow:hidden;box-shadow:0 4px 16px rgba(201,168,76,.35), inset 0 1px 0 rgba(255,255,255,0.24);transition:transform .35s cubic-bezier(.22,1,.36,1),box-shadow .35s ease;flex-shrink:0}
.nav-logo:hover .nav-logo-icon{transform:rotate(-6deg) scale(1.08);box-shadow:0 8px 24px rgba(201,168,76,.55)}
.nav-logo-text{white-space:nowrap;font-weight:900;letter-spacing:.3px;background:linear-gradient(125deg,#FFF3CF 0%,#E8C97A 40%,#C9A84C 75%,#FFF3CF 100%);background-size:220% 100%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:logoShimmer 5s ease-in-out infinite;filter:drop-shadow(0 1px 1px rgba(0,0,0,0.35))}
.nav-logo-text span{-webkit-text-fill-color:#F7F4EC;font-weight:700;font-size:20px;letter-spacing:.2px}
:root.light-mode .nav-logo-text{background:linear-gradient(125deg,#7A520B 0%,#C29028 45%,#694408 85%,#B5821E 100%);background-size:220% 100%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;filter:drop-shadow(0 1px 0 rgba(255,255,255,0.75))}
:root.light-mode .nav-logo-text span{-webkit-text-fill-color:#181511;font-weight:700}
@keyframes logoShimmer{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}

/* Nav Links */
.nav-links{display:flex;gap:2px;align-items:center;background:var(--apple-glass-pill);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-specular);border-radius:999px;padding:4px;flex-shrink:0}
.nav-links a{white-space:nowrap;color:var(--text-muted);transition:all .3s ease;font-weight:500;padding:8px 15px;border-radius:999px;position:relative;text-transform:uppercase;font-size:11px;letter-spacing:1.1px}
.nav-links a::after{content:'';position:absolute;bottom:4px;left:50%;transform:translateX(-50%);width:0;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent);border-radius:2px;transition:width .35s ease}
.nav-links a:hover{color:var(--gold)}
.nav-links a:hover::after{width:60%}
.nav-links a.active{color:var(--gold);background:rgba(201,168,76,.12);box-shadow:inset 0 1px 0 rgba(255,255,255,0.12)}
.nav-links a.active::before{content:'';position:absolute;top:6px;right:8px;width:5px;height:5px;border-radius:50%;background:var(--gold);box-shadow:0 0 8px var(--gold),0 0 16px rgba(201,168,76,.4);animation:dotPulse 2s ease-in-out infinite}
@keyframes dotPulse{0%,100%{opacity:.6;transform:scale(.8)}50%{opacity:1;transform:scale(1.1)}}

/* Nav Actions */
.nav-actions{display:flex;gap:8px;align-items:center;flex-shrink:0}
.nav-wa-btn{white-space:nowrap;font-size:12px;font-weight:600;color:#0D0D0D;padding:8px 16px;border-radius:999px;display:flex;align-items:center;gap:6px;background:linear-gradient(135deg,var(--gold),var(--gold-light));box-shadow:0 6px 18px rgba(201,168,76,.28),inset 0 1px 0 rgba(255,255,255,0.45);transition:all .3s ease;border:none;cursor:pointer;position:relative;overflow:hidden}
.nav-wa-btn::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:linear-gradient(45deg,transparent 40%,rgba(255,255,255,.28) 50%,transparent 60%);transform:rotate(45deg);transition:left .6s ease}
.nav-wa-btn:hover::before{left:100%}
.nav-wa-btn:hover{transform:translateY(-2px);box-shadow:0 8px 26px rgba(201,168,76,.42)}
.nav-admin-btn{white-space:nowrap;font-size:11px;color:var(--text-muted);background:var(--apple-glass-pill);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-specular);padding:8px 13px;border-radius:999px;cursor:pointer;transition:all .3s ease;letter-spacing:.4px}
.nav-admin-btn:hover{color:var(--gold);border-color:var(--apple-glass-border-gold);background:rgba(201,168,76,.1)}
@media(max-width:1060px){
  #nav.scrolled{width:95%}
  .nav-inner{padding:0 18px}
  .nav-links a{padding:7px 11px;font-size:10px;letter-spacing:.8px}
  .nav-logo{font-size:18px;gap:8px}
  .nav-logo-text span{font-size:17px}
}

/* Mobile Hamburger */
.nav-hamburger{display:none;width:42px;height:42px;border-radius:12px;background:var(--apple-glass-pill);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-specular);cursor:pointer;flex-direction:column;align-items:center;justify-content:center;gap:5px;transition:all .3s ease;position:relative;z-index:200}
.nav-hamburger:hover{border-color:var(--apple-glass-border-gold)}
.nav-hamburger span{display:block;width:20px;height:2px;background:var(--text-muted);border-radius:2px;transition:all .4s cubic-bezier(.68,-.55,.27,1.55)}
.nav-hamburger.active span:nth-child(1){transform:translateY(7px) rotate(45deg);background:var(--gold)}
.nav-hamburger.active span:nth-child(2){opacity:0;transform:scaleX(0)}
.nav-hamburger.active span:nth-child(3){transform:translateY(-7px) rotate(-45deg);background:var(--gold)}

/* Mobile Drawer */
.nav-mobile-drawer{display:none;position:fixed;top:0;right:-100%;width:300px;height:100vh;background:var(--apple-glass-strong);backdrop-filter:blur(32px) saturate(190%);-webkit-backdrop-filter:blur(32px) saturate(190%);border-left:1px solid var(--apple-glass-border);z-index:150;padding:100px 32px 40px;transition:right .5s cubic-bezier(.22,1,.36,1);flex-direction:column;gap:8px;box-shadow:-20px 0 60px rgba(0,0,0,.45), var(--apple-specular)}
.nav-mobile-drawer.open{right:0}
.nav-mobile-drawer a{font-size:15px;color:var(--text-muted);padding:14px 20px;border-radius:12px;transition:all .3s ease;font-weight:500;border:1px solid transparent}
.nav-mobile-drawer a:hover,.nav-mobile-drawer a.active{color:var(--gold);background:rgba(201,168,76,.08);border-color:var(--apple-glass-border-gold)}
.nav-mobile-drawer .drawer-divider{width:100%;height:1px;background:linear-gradient(90deg,transparent,rgba(201,168,76,.22),transparent);margin:12px 0}
.nav-mobile-drawer .drawer-cta{margin-top:auto;display:flex;flex-direction:column;gap:10px}
.nav-mobile-overlay{display:block;pointer-events:none;position:fixed;inset:0;background:rgba(0,0,0,.48);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);z-index:140;opacity:0;transition:opacity .3s ease}
.nav-mobile-overlay.open{opacity:1;pointer-events:auto}

/* ── HERO ── */
html { scroll-behavior: smooth; }

#hero{min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;background:radial-gradient(ellipse 80% 60% at 50% 40%,rgba(201,168,76,.11) 0%,transparent 70%)}
.hero-bg-lines{position:absolute;inset:0;background-image:linear-gradient(rgba(201,168,76,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(201,168,76,.05) 1px,transparent 1px);background-size:60px 60px;will-change:transform}
.hero-content{text-align:center;z-index:1;max-width:800px;padding:0 20px;animation:fadeUp .9s cubic-bezier(.22,1,.36,1) both;will-change:transform,opacity}
.hero-eyebrow{display:inline-block;font-size:12px;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:24px;background:var(--apple-glass);backdrop-filter:blur(16px) saturate(160%);-webkit-backdrop-filter:blur(16px) saturate(160%);border:1px solid var(--apple-glass-border-gold);box-shadow:var(--apple-specular);padding:7px 20px;border-radius:100px}
.hero-title{font-family:'Playfair Display',serif;font-size:clamp(42px,7vw,88px);line-height:1.05;font-weight:900;margin-bottom:24px}
.hero-title em{font-style:italic;color:var(--gold)}
.hero-sub{font-size:17px;color:var(--text-muted);max-width:520px;margin:0 auto 44px;line-height:1.7;font-weight:300}
.hero-ctas{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}
.hero-scroll{position:absolute;bottom:36px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--text-dim);font-size:11px;letter-spacing:2px;text-transform:uppercase}
.scroll-line{width:1px;height:40px;background:linear-gradient(to bottom,var(--gold),transparent);animation:scrollPulse 2s ease-in-out infinite}

/* ── SECTIONS ── */
.section{padding:56px 5%}
.section-header{text-align:center;margin-bottom:64px}
.section-eyebrow{font-size:11px;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:16px;display:block}
.section-title{font-family:'Playfair Display',serif;font-size:clamp(32px,4vw,52px);font-weight:700;line-height:1.15}
.section-sub{font-size:15px;color:var(--text-muted);margin-top:12px;max-width:500px;margin-left:auto;margin-right:auto;line-height:1.7}
.divider{width:60px;height:2px;background:linear-gradient(to right,var(--gold),transparent);margin:20px auto 0}

/* ── CATEGORIES (Apple Frosted Glass Ribbon) ── */
#categories{position:sticky;top:76px;z-index:960;background:rgba(var(--dark-rgb),0.78);backdrop-filter:blur(28px) saturate(185%);-webkit-backdrop-filter:blur(28px) saturate(185%);padding:14px 5%;border-top:1px solid var(--apple-glass-border);border-bottom:1px solid var(--apple-glass-border);box-shadow:0 8px 28px rgba(0,0,0,0.12), var(--apple-specular)}
.cat-list{display:flex;gap:12px;overflow-x:auto;padding-bottom:2px;scrollbar-width:none}
.cat-list::-webkit-scrollbar{display:none}
.cat-pill{flex-shrink:0;padding:8px 20px;border-radius:100px;font-size:13px;font-weight:500;border:1px solid var(--apple-glass-border);background:var(--apple-glass-pill);box-shadow:var(--apple-specular);color:var(--text-muted);transition:all .28s cubic-bezier(.22,1,.36,1);cursor:pointer}
.cat-pill.active,.cat-pill:hover{background:linear-gradient(135deg,var(--gold),var(--gold-light));color:#0D0D0D;border-color:var(--gold);box-shadow:0 6px 20px rgba(201,168,76,0.32), inset 0 1px 0 rgba(255,255,255,0.45);transform:translateY(-1px)}

/* ── PRODUCTS (Apple Liquid-Glass Styled Cards, Zero Scroll GPU Blur Stall) ── */
#products-section{padding:72px 5%}
.prod-section{contain:layout style}
.products-section-title{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;margin-bottom:32px;padding-bottom:16px;border-bottom:1px solid var(--apple-glass-border);display:flex;align-items:center;gap:12px}
.products-section-title::before{content:'';width:4px;height:28px;background:linear-gradient(to bottom,var(--gold-light),var(--gold));border-radius:2px;display:inline-block}
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;margin-bottom:60px}
.product-card{background:var(--apple-card-bg);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-shadow), var(--apple-specular);border-radius:20px;overflow:hidden;contain:layout style;transition:transform .28s cubic-bezier(.22,1,.36,1), border-color .25s ease, opacity .28s cubic-bezier(.22,1,.36,1);cursor:pointer;position:relative}
.product-card::after{content:'';position:absolute;inset:0;border-radius:inherit;pointer-events:none;background:linear-gradient(135deg,rgba(255,255,255,0.14) 0%,transparent 38%,transparent 100%);opacity:.45;transition:opacity .25s ease}
.product-card:hover{transform:translateY(-6px) scale(1.01);border-color:var(--apple-glass-border-gold)}
.product-card:hover::after{opacity:.8}
.product-card:active{transform:translateY(-2px) scale(0.985)}
.product-img-wrap{width:100%;aspect-ratio:4/3;overflow:hidden;background:var(--dark3)}
.product-img-wrap img{width:100%;height:100%;object-fit:cover;transition:transform .45s cubic-bezier(.22,1,.36,1)}
.product-card:hover .product-img-wrap img{transform:scale(1.05)}
.product-img-placeholder{width:100%;aspect-ratio:4/3;background:var(--dark3);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:var(--text-dim)}
.product-body{padding:18px 20px 20px;position:relative;z-index:1}
.product-badge{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-bottom:8px;display:block}
.product-rating-pill{display:flex;align-items:center;gap:4px;font-size:12px;font-weight:600;color:var(--text);background:var(--apple-glass-pill);border:1px solid var(--apple-glass-border);padding:2px 8px;border-radius:999px}
.product-rating-count{color:var(--text-dim);font-weight:400;padding-left:4px;border-left:1px solid var(--apple-glass-border)}
.product-name{font-family:'Playfair Display',serif;font-size:18px;font-weight:600;margin-bottom:6px;line-height:1.3}
.product-desc{font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:14px}
.product-price{font-size:20px;font-weight:600;color:var(--gold);margin-bottom:14px}
.product-actions{display:flex;gap:8px}
.btn-enquire{flex:1;background:linear-gradient(135deg,var(--gold),var(--gold-light));color:#0D0D0D;padding:10px;border-radius:10px;font-size:13px;font-weight:600;box-shadow:0 4px 14px rgba(201,168,76,0.25),inset 0 1px 0 rgba(255,255,255,0.4);transition:var(--tr);border:none;cursor:pointer}
.btn-enquire:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(201,168,76,0.38)}
.btn-whatsapp{width:40px;height:40px;border-radius:10px;background:rgba(37,211,102,.15);border:1px solid rgba(37,211,102,.32);display:flex;align-items:center;justify-content:center;transition:var(--tr);flex-shrink:0}
.btn-whatsapp:hover{background:rgba(37,211,102,.26);transform:translateY(-1px)}

/* ── WHY US ── */
#why{min-height:100vh;display:flex;flex-direction:column;justify-content:center;position:relative}
.features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px}
.feature-card{background:var(--apple-card-bg);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-shadow), var(--apple-specular);border-radius:20px;padding:32px 28px;transition:transform .3s cubic-bezier(.22,1,.36,1), border-color .25s ease}
.feature-card:hover{border-color:var(--apple-glass-border-gold);transform:translateY(-5px)}
.feature-icon{width:52px;height:52px;border-radius:14px;background:rgba(201,168,76,.14);border:1px solid rgba(201,168,76,.26);box-shadow:inset 0 1px 0 rgba(255,255,255,0.22);display:flex;align-items:center;justify-content:center;margin-bottom:20px;font-size:22px}
.feature-title{font-size:16px;font-weight:600;margin-bottom:8px}
.feature-desc{font-size:13px;color:var(--text-muted);line-height:1.6}

/* ── CONTACT ── */
#contact{padding-top:72px}
.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;max-width:960px;margin:0 auto}
.contact-info-card{background:var(--apple-card-bg);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-shadow), var(--apple-specular);border-radius:20px;padding:36px;display:flex;flex-direction:column;gap:28px}
.contact-item{display:flex;gap:16px;align-items:flex-start}
.contact-icon{width:44px;height:44px;border-radius:12px;background:rgba(201,168,76,.12);border:1px solid rgba(201,168,76,.24);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:18px}
.contact-label{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--text-dim);margin-bottom:4px}
.contact-val{font-size:15px;color:var(--text);font-weight:500}
.contact-val a{color:var(--gold);transition:opacity .2s}
.contact-val a:hover{opacity:.75}
.whatsapp-cta{display:flex;align-items:center;gap:12px;padding:16px 20px;background:rgba(37,211,102,.1);border:1px solid rgba(37,211,102,.26);border-radius:12px;color:var(--text);font-size:14px;font-weight:500;transition:var(--tr)}
.whatsapp-cta:hover{background:rgba(37,211,102,.18);transform:translateY(-1px)}
.query-form-card{background:var(--apple-card-bg);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-shadow), var(--apple-specular);border-radius:20px;padding:36px}
.contact-map-card{background:var(--apple-card-bg);border:1px solid var(--apple-glass-border);box-shadow:var(--apple-shadow), var(--apple-specular);border-radius:20px;padding:24px;text-align:center;color:var(--text-muted)}
.form-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;margin-bottom:24px}
.form-group{margin-bottom:18px}
.form-group label{display:block;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;font-weight:500}
.form-group input,.form-group textarea,.form-group select{width:100%;background:var(--apple-glass-pill);border:1px solid var(--apple-glass-border);border-radius:10px;padding:12px 16px;color:var(--text);font-size:14px;transition:border-color .2s, box-shadow .2s}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(201,168,76,0.16)}
.form-group textarea{resize:vertical;min-height:110px}
.form-group select option{background:var(--dark3);color:var(--text)}
.form-submit{width:100%;padding:14px;font-size:15px}
.form-success{text-align:center;padding:18px;background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.2);border-radius:10px;color:var(--gold);font-size:14px;margin-top:16px}
.field-error{font-size:12px;color:#E24B4A;margin-top:4px}

/* ── FOOTER ── */
footer{background:var(--apple-card-bg);border-top:1px solid var(--apple-glass-border);box-shadow:var(--apple-specular);padding:48px 5% 28px}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:40px;margin-bottom:40px}
.footer-brand{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:var(--gold);margin-bottom:12px;display:flex;align-items:center;gap:10px}
.footer-brand-logo{width:30px;height:30px;border-radius:8px;object-fit:cover;border:1px solid rgba(201,168,76,0.4)}
.footer-desc{font-size:13px;color:var(--text-muted);line-height:1.7;max-width:280px}
.footer-col h4{font-size:12px;letter-spacing:2px;text-transform:uppercase;color:var(--text-dim);margin-bottom:16px}
.footer-col a,.footer-col p{display:block;font-size:13px;color:var(--text-muted);margin-bottom:8px;transition:color .2s}
.footer-col a:hover{color:var(--gold)}
.footer-bottom{border-top:1px solid var(--apple-glass-border);padding-top:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.footer-copy{font-size:12px;color:var(--text-dim)}

/* ── NATIVE DIALOG MODAL (Apple Glass + Top-Layer Spring Animation) ── */
dialog#product-dialog {
  margin: auto;
  border: none;
  padding: 0;
  background: transparent;
  color: var(--text);
  max-width: min(92vw, 520px);
  width: 100%;
  max-height: 90vh;
  overflow: visible;
  opacity: 0;
  transition-property: opacity, transform, display, overlay;
  transition-duration: 0.36s;
  transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
  transition-behavior: allow-discrete;
}
dialog#product-dialog.is-detailed-dialog {
  max-width: min(94vw, 840px);
}
dialog#product-dialog:modal {
  overscroll-behavior: contain;
}
dialog#product-dialog::backdrop {
  overflow: hidden;
  overscroll-behavior: contain;
  background-color: rgba(0, 0, 0, 0);
  backdrop-filter: blur(0px);
  -webkit-backdrop-filter: blur(0px);
  transition-property: background-color, backdrop-filter, display, overlay;
  transition-duration: 0.36s;
  transition-timing-function: ease-out;
  transition-behavior: allow-discrete;
}
:is(dialog#product-dialog[open]):where(:not([data-closing])) {
  opacity: 1;
  @starting-style {
    opacity: 0;
  }
}
:is(dialog#product-dialog[open]):where(:not([data-closing]))::backdrop {
  background-color: rgba(0, 0, 0, 0.62);
  backdrop-filter: blur(14px) saturate(140%);
  -webkit-backdrop-filter: blur(14px) saturate(140%);
  @starting-style {
    background-color: rgba(0, 0, 0, 0);
    backdrop-filter: blur(0px);
    -webkit-backdrop-filter: blur(0px);
  }
}
@media (prefers-reduced-motion: no-preference) {
  dialog#product-dialog {
    transform: translate3d(var(--modal-from-x, 0px), var(--modal-from-y, 28px), 0) scale(0.86);
  }
  :is(dialog#product-dialog[open]):where(:not([data-closing])) {
    transform: translate3d(0, 0, 0) scale(1);
    @starting-style {
      transform: translate3d(var(--modal-from-x, 0px), var(--modal-from-y, 28px), 0) scale(0.86);
    }
  }
}
@media (prefers-reduced-motion: reduce) {
  dialog#product-dialog,
  dialog#product-dialog::backdrop {
    transition-duration: 0.12s;
  }
}

.modal{background:var(--apple-glass-strong);backdrop-filter:blur(34px) saturate(195%);-webkit-backdrop-filter:blur(34px) saturate(195%);border:1px solid var(--apple-glass-border);box-shadow:0 32px 90px rgba(0,0,0,0.48), var(--apple-specular);border-radius:24px;padding:30px;width:100%;max-height:90vh;overflow-y:auto;overscroll-behavior:contain;transition:padding 0.3s cubic-bezier(.22,1,.36,1)}
.modal.modal-detailed{padding:28px 30px}
.modal.is-swapping #modal-body{opacity:0;transform:translateY(8px) scale(0.985)}
#modal-body{transition:opacity .26s ease, transform .3s cubic-bezier(.22,1,.36,1)}
@media (prefers-reduced-motion: no-preference) {
  :is(dialog#product-dialog[open]):where(:not([data-closing])) .modal-detailed-left,
  :is(dialog#product-dialog[open]):where(:not([data-closing])) .modal-detailed-right {
    animation: modalContentIn .46s cubic-bezier(.22,1,.36,1) both;
  }
  :is(dialog#product-dialog[open]):where(:not([data-closing])) .modal-detailed-right {
    animation-delay: 0.06s;
  }
}
@keyframes modalContentIn {
  from { opacity: 0; transform: translateY(12px); }
  to { opacity: 1; transform: translateY(0); }
}
.modal-title{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between}
.modal-close{cursor:pointer;color:var(--text-muted);font-size:18px;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:var(--apple-glass-pill);border:1px solid var(--apple-glass-border);transition:all .25s ease}
.modal-close:hover{color:var(--gold);border-color:var(--apple-glass-border-gold);transform:rotate(90deg)}
.modal-actions{display:flex;gap:12px;margin-top:20px}
.product-modal-img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:12px;margin-bottom:20px;background:var(--dark3);display:block}
.product-modal-img-new{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:14px;background:var(--dark3);border:1px solid var(--apple-glass-border);box-shadow:0 12px 32px rgba(0,0,0,0.22);display:block;transition:opacity .22s ease, transform .35s cubic-bezier(.22,1,.36,1)}
.product-modal-img-new.img-switching{opacity:.35;transform:scale(0.97)}
.product-modal-thumbs{display:flex;gap:8px;margin-bottom:20px;overflow-x:auto}
.product-modal-thumb{width:64px;height:64px;object-fit:cover;border-radius:10px;cursor:pointer;border:2px solid transparent;flex-shrink:0;transition:border-color .2s, transform .2s}
.product-modal-thumb:hover{transform:scale(1.04)}
.product-modal-thumb.active{border-color:var(--gold)}
.modal-price-wrap { display:flex; align-items:center; gap:10px; margin-bottom:16px; }
.modal-price { font-size:22px; font-weight:700; color:var(--text); }
.modal-mrp { font-size:14px; color:var(--text-dim); text-decoration:line-through; font-weight:400; }
.modal-discount { font-size:12px; font-weight:700; color:#25d366; }
.rating-wrap { display:flex; align-items:center; gap:6px; margin-bottom:12px; }
.star-rating { color:#f59e0b; font-size:13px; font-weight:600; background:var(--apple-glass-pill); border:1px solid var(--apple-glass-border); padding:3px 8px; border-radius:999px; display:inline-flex; align-items:center; gap:4px; }
.reviews-link { font-size:13px; color:var(--text-muted); }
.suggestions-title { font-size:15px; font-weight:600; margin-top:24px; margin-bottom:12px; padding-top:20px; border-top:1px solid var(--apple-glass-border); font-family:'Playfair Display',serif; }
.suggestions-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(120px,1fr)); gap:12px; }
.suggestion-card { background:var(--apple-glass-pill); backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px); border-radius:12px; overflow:hidden; border:1px solid var(--apple-glass-border); cursor:pointer; display:flex; flex-direction:column; transition:var(--tr); }
.suggestion-card:hover { border-color:var(--gold); transform:translateY(-3px); }
.suggestion-img { width:100%; aspect-ratio:4/3; object-fit:cover; background:var(--dark2); }
.suggestion-info { padding:10px; }
.suggestion-name { font-size:13px; font-weight:600; line-height:1.2; margin-bottom:4px; }
.suggestion-price { font-size:12px; color:var(--text); font-weight:600; }
.modal-detailed-grid{display:grid;grid-template-columns:1.1fr 0.9fr;gap:32px;align-items:start}
.modal-detailed-left{display:flex;flex-direction:column}
.modal-detailed-right{display:flex;flex-direction:column;height:100%}

/* ── BIDIRECTIONAL SCROLL EFFECTS (DOWN & UP) ── */
@media (prefers-reduced-motion: no-preference) {
  @supports ((animation-timeline: scroll()) and (animation-range: 0% 100%)) {
    @keyframes scrollBarGrow {
      from { transform: scaleX(0); }
      to { transform: scaleX(1); }
    }
    #scroll-progress {
      animation: scrollBarGrow linear both;
      animation-timeline: scroll(root block);
      animation-range: 0% 100%;
    }

    @keyframes heroDepthOut {
      from { opacity: 1; transform: translateY(0) scale(1); }
      to { opacity: 0.15; transform: translateY(-64px) scale(0.94); }
    }
    .hero-content {
      animation: fadeUp .9s cubic-bezier(.22,1,.36,1) both, heroDepthOut linear both;
      animation-timeline: auto, scroll(root block);
      animation-range: normal, 0px 65vh;
    }

    @keyframes heroGridParallax {
      from { transform: translateY(0); }
      to { transform: translateY(90px); }
    }
    .hero-bg-lines {
      animation: heroGridParallax linear both;
      animation-timeline: scroll(root block);
      animation-range: 0px 100vh;
    }

    @keyframes scrollFlow {
      0%   { opacity: 0.78; transform: translateY(16px) scale(0.985); }
      15%  { opacity: 1;    transform: translateY(0) scale(1); }
      85%  { opacity: 1;    transform: translateY(0) scale(1); }
      100% { opacity: 0.82; transform: translateY(-14px) scale(0.99); }
    }
    .section-header,
    .products-section-title,
    .feature-card,
    .contact-info-card,
    .contact-map-card,
    .query-form-card {
      animation: scrollFlow linear both;
      animation-timeline: view();
      animation-range: entry 0% exit 100%;
    }
  }

  /* Bidirectional IntersectionObserver reveal (instant & zero-stall on product cards) */
  .js-scroll-ready .scroll-reveal-item {
    transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.25s ease;
  }
  .js-scroll-ready .scroll-reveal-item.reveal-from-below {
    opacity: 0.82;
    transform: translate3d(0, 14px, 0) scale(0.985);
  }
  .js-scroll-ready .scroll-reveal-item.reveal-from-above {
    opacity: 0.82;
    transform: translate3d(0, -14px, 0) scale(0.985);
  }
  .js-scroll-ready .scroll-reveal-item.reveal-in {
    opacity: 1;
    transform: translate3d(0, 0, 0) scale(1);
  }
}

@media(max-width:768px){
  #top-blur-veil {
    height: 86px;
  }
  #nav {
    padding: 12px 16px;
  }
  #nav.scrolled {
    top: 8px;
    width: 94%;
  }
  #categories {
    top: 68px;
    padding: 12px 5%;
  }
  .modal-detailed-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }
  .nav-links{display:none!important}
  .nav-hamburger{display:flex}
  .nav-mobile-drawer{display:flex}
  .nav-inner{padding:0 16px}
  .contact-grid{grid-template-columns:1fr}
  .footer-grid{grid-template-columns:1fr}

  /* Compress mobile header actions: hide WhatsApp, admin links, and logout forms in top-bar */
  .nav-actions a, .nav-actions form {
    display: none !important;
  }

  /* Sideways Category Product Scroll */
  .products-grid {
    display: flex !important;
    overflow-x: auto !important;
    scroll-snap-type: x mandatory !important;
    gap: 16px !important;
    padding: 4px 4px 16px 4px !important;
    margin-bottom: 30px !important;
    scrollbar-width: none !important; /* Hide scrollbar Firefox */
    -webkit-overflow-scrolling: touch !important; /* momentum scroll iOS */
  }
  .products-grid::-webkit-scrollbar {
    display: none !important; /* Hide scrollbar Chrome/Safari */
  }
  .products-grid .product-card {
    flex: 0 0 270px !important;
    scroll-snap-align: start !important;
    margin: 0 !important;
  }
}

@media(max-width:480px){
  .nav-logo-text {
    font-size: 16px !important;
  }
  .nav-logo-text span {
    font-size: 15px !important;
  }
  .nav-logo-icon {
    width: 32px !important;
    height: 32px !important;
  }
  .nav-logo {
    gap: 6px !important;
  }
}
</style>
@endsection

@section('content')

<div id="scroll-progress" aria-hidden="true"></div>
<div id="top-blur-veil" aria-hidden="true"></div>

@auth
  @if(!Auth::user()->hasVerifiedEmail())
    <div style="background:var(--gold);color:var(--dark);padding:10px 5%;text-align:center;font-size:13px;font-weight:600;display:flex;justify-content:center;align-items:center;gap:12px;position:relative;z-index:200;flex-wrap:wrap;">
      @if(\Illuminate\Support\Str::startsWith(Auth::user()->email, 'mobile_'))
        <span>Please provide your email address to receive order updates and invoices:</span>
        <form method="POST" action="{{ route('verification.send.email') }}" style="margin:0;display:flex;align-items:center;gap:8px;">
          @csrf
          <input type="email" name="email" placeholder="yourname@email.com" required style="background:var(--dark);color:#fff;border:1px solid var(--gold);padding:6px 12px;border-radius:6px;font-size:12px;outline:none;">
          <button type="submit" style="background:var(--dark);color:var(--gold);border:none;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">Verify & Save</button>
        </form>
      @else
        <span>Please verify your email to receive order updates and invoices ({{ Auth::user()->email }}).</span>
        <form method="POST" action="{{ route('verification.send.email') }}" style="margin:0;">
          @csrf
          <button type="submit" style="background:var(--dark);color:var(--gold);border:none;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">Send Verification Link</button>
        </form>
      @endif
    </div>
  @endif
@endauth

<!-- ══ NAV ══ -->
<nav id="nav">
  <div class="nav-inner">
    <a href="#hero" class="nav-logo">
      <div class="nav-logo-icon">
        <img src="/favicon-64x64.png?v=2" alt="Manas Creations" style="width:100%;height:100%;object-fit:cover;display:block">
      </div>
      <div class="nav-logo-text">Manas <span>Creations</span></div>
    </a>
    <div class="nav-links">
      <a href="#hero" class="active" data-section="hero">Home</a>
      <a href="#products-section" data-section="products-section">All Products</a>
      <a href="#why" data-section="why">About Us</a>
      <a href="#contact" data-section="contact">Contact</a>
    </div>
    <div class="nav-actions">
      <a href="https://wa.me/918928202040" target="_blank" class="nav-wa-btn">
        @include('partials.wa-icon')WhatsApp
      </a>
      <button onclick="toggleTheme()" class="nav-admin-btn" style="padding:8px 10px;background:transparent;border-color:transparent" title="Toggle Theme" aria-label="Toggle Theme">
        <svg class="theme-toggle-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;display:block"></svg>
      </button>
      @auth
        @if(Auth::user()->is_admin || Auth::user()->is_superadmin)
          <a href="{{ route('admin.dashboard') }}" class="nav-admin-btn">Admin ↗</a>
        @endif
        <form action="{{ route('logout', [], false) }}" method="POST" style="display:inline">
          @csrf
          <button type="submit" class="nav-admin-btn" style="background:transparent;margin-left:4px">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="nav-admin-btn" style="background:transparent;border-color:transparent">Login</a>
        <a href="{{ route('register') }}" class="nav-admin-btn" style="background:var(--gold);color:var(--dark);border-color:var(--gold)">Sign Up</a>
      @endauth
      <button class="nav-hamburger" onclick="toggleMobileNav()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<!-- Mobile Drawer -->
<div class="nav-mobile-overlay" id="navOverlay" onclick="toggleMobileNav()"></div>
<div class="nav-mobile-drawer" id="navDrawer">
  <a href="#hero" onclick="toggleMobileNav()" class="active" data-section="hero">Home</a>
  <a href="#products-section" onclick="toggleMobileNav()" data-section="products-section">All Products</a>
  <a href="#why" onclick="toggleMobileNav()" data-section="why">About Us</a>
  <a href="#contact" onclick="toggleMobileNav()" data-section="contact">Contact</a>
  <div class="drawer-divider"></div>
  <div class="drawer-cta">
    <a href="https://wa.me/918928202040" target="_blank" class="nav-wa-btn" style="justify-content:center">
      @include('partials.wa-icon')Chat on WhatsApp
    </a>
    <button onclick="toggleTheme()" class="nav-admin-btn" style="text-align:center;display:flex;align-items:center;justify-content:center;gap:8px" title="Toggle Theme">
      <svg class="theme-toggle-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;display:block"></svg> Toggle Theme
    </button>
    @auth
      @if(Auth::user()->is_admin)
        <a href="{{ route('admin.dashboard') }}" class="nav-admin-btn" style="text-align:center">Admin Panel ↗</a>
      @endif
      <form action="{{ route('logout', [], false) }}" method="POST" style="display:flex;flex-direction:column">
        @csrf
        <button type="submit" class="nav-admin-btn" style="width:100%">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="nav-admin-btn" style="text-align:center;background:transparent;border-color:rgba(255,255,255,.1)">Login</a>
      <a href="{{ route('register') }}" class="nav-admin-btn" style="text-align:center;background:var(--gold);color:var(--dark);border-color:var(--gold)">Sign Up</a>
    @endauth
  </div>
</div>

<!-- ══ HERO ══ -->
<section id="hero">
  <div class="hero-bg-lines"></div>
  <div class="hero-content">
    <span class="hero-eyebrow">Premium Acrylic Creations</span>
    <h1 class="hero-title">Crafted in <em>Acrylic</em>,<br>Made to Last</h1>
    <p class="hero-sub">Custom keychains, trophies, nameplates, clocks, awards &amp; more — all precision-crafted in premium acrylic for gifts, corporates &amp; personal use.</p>
    <div class="hero-ctas">
      <button class="btn-gold" onclick="document.getElementById('products-section').scrollIntoView({behavior:'smooth'})">Explore Products</button>
      <a href="https://wa.me/918928202040?text=Hi%2C%20I%20want%20to%20enquire%20about%20your%20acrylic%20products" target="_blank" class="btn-outline">Get a Quote</a>
    </div>
  </div>
  <div class="hero-scroll"><div class="scroll-line"></div><span>Scroll</span></div>
</section>

<!-- ══ CATEGORY PILLS ══ -->
<div id="categories">
  <div class="cat-list">
    <div class="cat-pill active" onclick="filterProducts('All',this)">All</div>
    @foreach($categories as $cat)
      <div class="cat-pill" onclick="filterProducts('{{ $cat->name }}',this)">{{ $cat->name }}</div>
    @endforeach
  </div>
</div>

<!-- ══ PRODUCTS ══ -->
<section id="products-section">
  @forelse($productsByCategory as $cat => $catProducts)
    <div class="prod-section" data-cat="{{ $cat }}" style="padding:60px 5% 20px">
      <div class="products-section-title">{{ $cat }}</div>
      <div class="products-grid">
        @foreach($catProducts as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </div>
  @empty
    <div style="padding:60px 5%;text-align:center;color:var(--text-muted)">No products yet — check back soon!</div>
  @endforelse
</section>

<!-- ══ WHY US ══ -->
<section id="why" class="section">
  <div class="section-header">
    <span class="section-eyebrow">Our Promise</span>
    <h2 class="section-title">Why Choose <span class="gold">Manas Creations</span></h2>
    <div class="divider"></div>
  </div>
  <div class="features-grid">
    <div class="feature-card"><div class="feature-icon">✨</div><div class="feature-title">Premium Quality Acrylic</div><div class="feature-desc">We use only the finest grade acrylic sheets, ensuring crystal clarity, durability, and long-lasting shine in every product.</div></div>
    <div class="feature-card"><div class="feature-icon">🎨</div><div class="feature-title">Fully Customizable</div><div class="feature-desc">Every item can be personalized — names, logos, colours, sizes. Tell us your vision and we'll bring it to life.</div></div>
    <div class="feature-card"><div class="feature-icon">⚡</div><div class="feature-title">Fast Turnaround</div><div class="feature-desc">Quick production timelines without compromising quality. Bulk orders for corporates and events handled efficiently.</div></div>
    <div class="feature-card"><div class="feature-icon">🤝</div><div class="feature-title">Trusted by Hundreds</div><div class="feature-desc">From individuals to large corporations, we've delivered thousands of products with consistent satisfaction.</div></div>
  </div>
</section>

<!-- ══ CONTACT ══ -->
<section id="contact" class="section">
  <div class="section-header">
    <span class="section-eyebrow">Get in Touch</span>
    <h2 class="section-title">Contact <span class="gold">Us</span></h2>
    <p class="section-sub">Send us your query or reach out directly. We respond within 24 hours.</p>
    <div class="divider"></div>
  </div>
  <div class="contact-grid">
    <div style="display:flex;flex-direction:column;gap:20px">
      <div class="contact-info-card">
        <div class="contact-item"><div class="contact-icon">📍</div><div><div class="contact-label">Location</div><div class="contact-val"><a href="https://maps.app.goo.gl/2j3nGvQV3hk1D3WS7" target="_blank">Thane, Maharashtra, India</a></div></div></div>
        <div class="contact-item"><div class="contact-icon">📞</div><div><div class="contact-label">Phone</div><div class="contact-val"><a href="tel:+918928202040">+91 89282 02040</a></div></div></div>
        <div class="contact-item"><div class="contact-icon">📧</div><div><div class="contact-label">Email</div><div class="contact-val"><a href="mailto:manascreationsofficial@gmail.com">manascreationsofficial@gmail.com</a></div></div></div>
        <div class="contact-item"><div class="contact-icon">🌐</div><div><div class="contact-label">Website</div><div class="contact-val"><a href="https://manascreations.in" target="_blank">manascreations.in</a></div></div></div>
        <div class="contact-item"><div class="contact-icon">📸</div><div><div class="contact-label">Instagram</div><div class="contact-val"><a href="https://www.instagram.com/manascreationofficial?igsh=MTllbnhpam1mazU1MA==" target="_blank">@manascreationofficial</a></div></div></div>
        <a href="https://wa.me/918928202040?text=Hi%2C%20I%27d%20like%20to%20enquire%20about%20your%20acrylic%20products" target="_blank" class="whatsapp-cta">
          @include('partials.wa-icon', ['size' => 22])Chat on WhatsApp — 89282 02040
        </a>
      </div>
      <div class="contact-map-card">
        <div style="font-size:28px;margin-bottom:10px">📍</div>
        <p style="font-size:14px;margin-bottom:10px">Thane, Maharashtra, India</p>
        <a href="https://maps.app.goo.gl/2j3nGvQV3hk1D3WS7" target="_blank" style="color:var(--gold);font-size:13px">View on Google Maps →</a>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="query-form-card">
      <div class="form-title">Send a Query</div>
      @if(session('success'))
        <div class="form-success">{{ session('success') }}</div>
      @endif
      @auth
        @if(Auth::user()->isVerified())
          <div style="font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:18px">
            Signed in as <strong style="color:var(--gold)">{{ Auth::user()->name }}</strong>.
          </div>
          <form method="POST" action="{{ route('inquiry.store') }}" id="contactForm">
            @csrf
            <div class="form-group">
              <label>Mobile Number</label>
              <input type="tel" name="contact" placeholder="+91 XXXXX XXXXX" value="{{ old('contact', Auth::user()->mobile) }}" required>
              @error('contact')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Product Category</label>
              <select name="category">
                <option value="">Select category...</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->name }}" {{ old('category') === $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label>Your Message</label>
              <textarea name="message" placeholder="Describe your requirement, quantity, customization needed..." required>{{ old('message') }}</textarea>
              @error('message')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-gold form-submit">Send Query</button>
          </form>
        @else
          <div style="font-size:14px;color:var(--text-muted);line-height:1.7">
            Please verify your account before sending a query.
          </div>
          <a href="{{ route('verification.notice') }}" class="btn-gold form-submit" style="text-align:center;margin-top:18px">Verify Account</a>
        @endif
      @else
        <div style="font-size:14px;color:var(--text-muted);line-height:1.7">
          Please login or create an account to send a query. This keeps inquiries tied to a verified email address.
        </div>
        <div style="display:flex;gap:12px;margin-top:18px;flex-wrap:wrap">
          <a href="{{ route('login') }}" class="btn-gold" style="flex:1;text-align:center">Login</a>
          <a href="{{ route('register') }}" class="btn-outline" style="flex:1;text-align:center">Sign Up</a>
        </div>
      @endauth
    </div>
  </div>
</section>

<!-- ══ FOOTER ══ -->
<footer>
  <div class="footer-grid">
    <div>
      <div class="footer-brand">
        <img src="/favicon-64x64.png?v=2" alt="Manas Creations" class="footer-brand-logo">
        <span>Manas Creations</span>
      </div>
      <p class="footer-desc">Premium acrylic products crafted with precision and passion. Custom orders welcome for individuals, corporates, and events across India.</p>
      <p style="font-size:13px;color:var(--text-dim);margin-top:12px">manascreations.in</p>
    </div>
    <div class="footer-col">
      <h4>Products</h4>
      @foreach($categories as $cat)
        <a href="#products-section">{{ $cat->name }}</a>
      @endforeach
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <p>+91 89282 02040</p>
      <a href="mailto:manascreationsofficial@gmail.com">manascreationsofficial@gmail.com</a>
      <p>Thane, Maharashtra, India</p>
      <a href="https://wa.me/918928202040" target="_blank" style="color:var(--gold);margin-bottom:8px">WhatsApp Us →</a>
      <a href="https://www.instagram.com/manascreationofficial?igsh=MTllbnhpam1mazU1MA==" target="_blank" style="color:var(--gold)">Instagram →</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span class="footer-copy">© {{ date('Y') }} Manas Creations. All rights reserved.</span>
    <span class="footer-copy">Made with ❤ in India</span>
  </div>
</footer>

<!-- ══ PRODUCT DETAIL MODAL ══ -->
<dialog id="product-dialog" aria-labelledby="modal-title-text" onclick="closeModalOuter(event)">
  <div class="modal" id="modal-box">
    <div class="modal-title">
      <span id="modal-title-text"></span>
      <button type="button" class="modal-close" onclick="closeModal()" aria-label="Close modal">✕</button>
    </div>
    <div id="modal-body"></div>
    <div class="modal-actions" id="modal-actions"></div>
  </div>
</dialog>

@endsection

@push('scripts')
@php
  $authUserPayload = Auth::check() ? [
    'name' => Auth::user()->name,
    'email' => Auth::user()->email,
    'mobile' => Auth::user()->mobile,
    'verified' => Auth::user()->isVerified(),
  ] : null;
@endphp
<script>
// Embed products data from server
const PRODUCTS = @json($products);
const AUTH_USER = @json($authUserPayload);
window.AUTH_USER = AUTH_USER;

// ── Nav scroll effect ──
const nav = document.getElementById('nav');
const topBlurVeil = document.getElementById('top-blur-veil');
const sections = document.querySelectorAll('section[id], #hero');
const navLinks = document.querySelectorAll('.nav-links a, .nav-mobile-drawer > a');

window.addEventListener('scroll', () => {
  // Shrink on scroll & activate progressive top blur veil
  if (window.scrollY > 40) {
    nav.classList.add('scrolled');
    if (topBlurVeil) topBlurVeil.classList.add('active');
  } else {
    nav.classList.remove('scrolled');
    if (topBlurVeil) topBlurVeil.classList.remove('active');
  }

  // Active section highlight
  let current = '';
  sections.forEach(sec => {
    const top = sec.offsetTop - 120;
    if (window.scrollY >= top) current = sec.getAttribute('id');
  });
  navLinks.forEach(a => {
    a.classList.remove('active');
    if (a.dataset.section === current || a.getAttribute('href') === '#' + current) a.classList.add('active');
  });
});

// ── Mobile nav ──
function toggleMobileNav() {
  const ham = document.querySelector('.nav-hamburger');
  const drawer = document.getElementById('navDrawer');
  const overlay = document.getElementById('navOverlay');
  ham.classList.toggle('active');
  drawer.classList.toggle('open');
  overlay.classList.toggle('open');
  document.body.style.overflow = drawer.classList.contains('open') ? 'hidden' : '';
}

// ── Category filter ──
function filterProducts(cat, el) {
  document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
  el.classList.add('active');
  document.querySelectorAll('.prod-section').forEach(s => {
    s.style.display = (cat === 'All' || s.dataset.cat === cat) ? 'block' : 'none';
  });
  if (typeof window.refreshScrollReveals === 'function') {
    window.refreshScrollReveals();
  }
  document.getElementById('products-section').scrollIntoView({behavior:'smooth'});
}

// ── Top-layer Dialog Animation Helpers ──
const productDialog = document.getElementById('product-dialog');
const modalBox = document.getElementById('modal-box');
let supportsDisplayTransition;

function canTransitionDisplay() {
  if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
  if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
    return false;
  }
  const probe = document.createElement('div');
  probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
  document.body.appendChild(probe);
  getComputedStyle(probe).display;
  probe.style.display = 'none';
  supportsDisplayTransition = getComputedStyle(probe).display === 'block';
  probe.remove();
  return supportsDisplayTransition;
}

function supportsTopLayerExit() {
  return window.CSS?.supports?.('overlay', 'auto') && canTransitionDisplay();
}

function setModalOrigin(triggerEl) {
  if (!triggerEl || typeof triggerEl.getBoundingClientRect !== 'function') {
    productDialog.style.setProperty('--modal-from-x', '0px');
    productDialog.style.setProperty('--modal-from-y', '28px');
    return;
  }
  const rect = triggerEl.getBoundingClientRect();
  const dx = Math.max(-220, Math.min(220, (rect.left + rect.width / 2) - (window.innerWidth / 2)));
  const dy = Math.max(-200, Math.min(200, (rect.top + rect.height / 2) - (window.innerHeight / 2)));
  productDialog.style.setProperty('--modal-from-x', `${Math.round(dx * 0.45)}px`);
  productDialog.style.setProperty('--modal-from-y', `${Math.round(dy * 0.45)}px`);
}

function openModal(triggerEl = null){
  productDialog.removeAttribute('data-closing');
  if (!productDialog.open) {
    setModalOrigin(triggerEl);
    productDialog.showModal();
  }
}

async function closeModal(){
  if (!productDialog.open) return;
  if (!supportsTopLayerExit()) {
    productDialog.setAttribute('data-closing', '');
    const animations = productDialog.getAnimations({ subtree: true });
    if (animations.length > 0) {
      await Promise.race([
        Promise.allSettled(animations.map((a) => a.finished)),
        new Promise((r) => setTimeout(r, 450)),
      ]);
    }
    if (!productDialog.hasAttribute('data-closing')) return;
    productDialog.removeAttribute('data-closing');
  }
  productDialog.close();
  productDialog.classList.remove('is-detailed-dialog');
  modalBox.classList.remove('modal-detailed', 'is-swapping');
  document.getElementById('modal-actions').style.display = 'flex';
}

function closeModalOuter(e){
  if (e.target === productDialog) closeModal();
}

productDialog.addEventListener('cancel', (event) => {
  event.preventDefault();
  closeModal();
});

function renderProductModalContent(p) {
  const imgs = p.images || [];
  const mainImgHtml = imgs.length
    ? `<img id="pModalImg" src="${storageUrl(imgs[0])}" class="product-modal-img-new" alt="${p.name}">`
    : `<div class="product-modal-img-new" style="display:flex;align-items:center;justify-content:center;color:var(--text-dim)">No image</div>`;
  const thumbsHtml = imgs.length > 1
    ? `<div class="product-modal-thumbs" style="margin-top:12px;">${imgs.map((img, i) => `<img src="${storageUrl(img)}" class="product-modal-thumb${i===0?' active':''}" onclick="switchModalImg(this,'${storageUrl(img)}')" alt="">`).join('')}</div>`
    : '';
  const ratingHtml = `<div class="rating-wrap" style="margin-bottom:8px;">
    <div class="star-rating">${Number(p.rating || 4.5).toFixed(1)} <span style="font-size:11px">★</span></div>
    <span class="reviews-link" style="margin-left:8px;">${p.reviews_count || 0} Ratings & Reviews</span>
  </div>`;

  const suggestions = PRODUCTS.filter(x => x.category_id === p.category_id && x.id !== p.id).slice(0, 4);
  let suggHtml = '';
  if (suggestions.length > 0) {
    suggHtml = `<div class="suggestions-title" style="grid-column: span 2; margin-top:24px;">Similar Products</div>
                <div class="suggestions-grid" style="grid-column: span 2;">`;
    suggestions.forEach(s => {
      const sImg = (s.images && s.images.length > 0) ? storageUrl(s.images[0]) : '';
      suggHtml += `
        <div class="suggestion-card" onclick="openProductModal(${s.id}, this)">
          ${sImg ? `<img src="${sImg}" class="suggestion-img">` : `<div class="suggestion-img" style="display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--text-dim)">No img</div>`}
          <div class="suggestion-info">
            <div class="suggestion-name">${s.name}</div>
          </div>
        </div>`;
    });
    suggHtml += `</div>`;
  }

  const wa = encodeURIComponent(`Hi, I'm interested in: ${p.name}`);
  document.getElementById('modal-title-text').textContent = p.category ? p.category.name : '';

  document.getElementById('modal-body').innerHTML = `
    <div class="modal-detailed-grid">
      <!-- Left Column: Media -->
      <div class="modal-detailed-left">
        ${mainImgHtml}
        ${thumbsHtml}
      </div>

      <!-- Right Column: Details & Actions -->
      <div class="modal-detailed-right">
        <h3 style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; margin:0 0 4px; line-height:1.2; color:var(--text);">${p.name}</h3>
        ${p.tagline ? `<div style="font-size:14px; color:var(--text-dim); margin-bottom:8px;">${p.tagline}</div>` : ''}

        ${ratingHtml}

        <p style="font-size:13px; color:var(--text-muted); line-height:1.7; margin-bottom:16px;">${p.description||''}</p>

        <div class="modal-actions" style="margin-top:auto; display:flex; gap:12px; width:100%;">
          <button class="btn-gold" style="flex:1; padding:12px;" onclick="openQueryModal(${p.id}, this)">Enquire Now</button>
          <a href="https://wa.me/918928202040?text=${wa}" target="_blank" class="btn-whatsapp" style="display:flex;align-items:center;justify-content:center;padding:12px;border-radius:10px;background:rgba(37,211,102,.15);border:1px solid rgba(37,211,102,.3);transition:var(--tr);width:48px;height:48px;box-sizing:border-box;flex-shrink:0;">
            @include('partials.wa-icon', ['size'=>20])
          </a>
        </div>
      </div>

      <!-- Suggestions spanning 2 columns -->
      ${suggHtml}
    </div>
  `;

  window._currentModalProduct = p;
  window._currentModalVariantStr = 'Standard';
}

function openProductModal(pid, triggerEl = null) {
  const p = PRODUCTS.find(x => x.id == pid);
  if (!p) return;

  productDialog.classList.add('is-detailed-dialog');
  modalBox.classList.add('modal-detailed');
  document.getElementById('modal-actions').style.display = 'none';

  if (productDialog.open) {
    modalBox.classList.add('is-swapping');
    setTimeout(() => {
      renderProductModalContent(p);
      requestAnimationFrame(() => modalBox.classList.remove('is-swapping'));
    }, 150);
    return;
  }

  renderProductModalContent(p);
  openModal(triggerEl);
}

function selectVariant(btn, pName, size) {
  document.querySelectorAll('#modalSizeSelector .size-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  
  window._currentModalVariantStr = size;
  
  const waBtn = document.querySelector('#modal-actions .btn-whatsapp');
  if (waBtn) {
    waBtn.href = "https://wa.me/918928202040?text=" + encodeURIComponent(`Hi, I'm interested in: ${pName} (Size: ${size})`);
  }
}

function switchModalImg(el, src) {
  const imgEl = document.getElementById('pModalImg');
  if (!imgEl) return;
  imgEl.classList.add('img-switching');
  setTimeout(() => {
    imgEl.src = src;
    imgEl.classList.remove('img-switching');
  }, 130);
  document.querySelectorAll('.product-modal-thumb').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}

function openQueryModal(pid, triggerEl = null) {
  const p = pid ? PRODUCTS.find(x => x.id == pid) : null;
  const sizeStr = (p && window._currentModalVariantStr) ? ` (Size: ${window._currentModalVariantStr})` : '';

  productDialog.classList.remove('is-detailed-dialog');
  modalBox.classList.remove('modal-detailed', 'is-swapping');
  document.getElementById('modal-actions').style.display = 'flex';
  document.getElementById('modal-title-text').textContent = 'Send Query';
  if (!AUTH_USER) {
    document.getElementById('modal-body').innerHTML = `
      ${p ? `<p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Enquiring about: <strong style="color:var(--gold)">${p.name}${sizeStr}</strong></p>` : ''}
      <p style="font-size:14px;color:var(--text-muted);line-height:1.7">Please login or create an account before sending a query. Your email will be verified with a secure link.</p>`;
    document.getElementById('modal-actions').innerHTML = `
      <a href="{{ route('login') }}" class="btn-gold" style="flex:1;text-align:center">Login</a>
      <a href="{{ route('register') }}" class="btn-outline" style="flex:1;text-align:center">Sign Up</a>`;
    openModal(triggerEl);
    return;
  }
  if (!AUTH_USER.verified) {
    document.getElementById('modal-body').innerHTML = `
      ${p ? `<p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Enquiring about: <strong style="color:var(--gold)">${p.name}${sizeStr}</strong></p>` : ''}
      <p style="font-size:14px;color:var(--text-muted);line-height:1.7">Please verify your account before sending a query.</p>`;
    document.getElementById('modal-actions').innerHTML = `
      <a href="{{ route('verification.notice') }}" class="btn-gold" style="flex:1;text-align:center">Verify Account</a>
      <button class="btn-outline" onclick="closeModal()">Cancel</button>`;
    openModal(triggerEl);
    return;
  }
  document.getElementById('modal-body').innerHTML = `
    ${p ? `<p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Enquiring about: <strong style="color:var(--gold)">${p.name}${sizeStr}</strong></p>` : ''}
    <p style="font-size:13px;color:var(--text-muted);line-height:1.6;margin-bottom:16px">Signed in as <strong style="color:var(--gold)">${AUTH_USER.name}</strong>.</p>
    <div class="form-group"><label>Mobile Number</label><input type="tel" id="mqContact" value="${AUTH_USER.mobile || ''}" placeholder="+91 XXXXX XXXXX"></div>
    <div class="form-group"><label>Message</label><textarea id="mqMsg" placeholder="Your requirement...">${p ? `I am interested in ${p.name}${sizeStr}. Please share more details.` : ''}</textarea></div>`;
  document.getElementById('modal-actions').innerHTML = `
    <button class="btn-gold" style="flex:1" onclick="submitModalQuery(${pid||0})">Send Query →</button>
    <button class="btn-outline" onclick="closeModal()">Cancel</button>`;
  openModal(triggerEl);
}

// ── Bidirectional Scroll Reveal Engine (Down & Up) ──
(function initBidirectionalScroll() {
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const supportsScrollTimeline = window.CSS?.supports?.('(animation-timeline: scroll()) and (animation-range: 0% 100%)');
  const supportsViewTimeline = window.CSS?.supports?.('(animation-timeline: view()) and (animation-range: 0% 100%)');

  // Scroll progress bar fallback when CSS scroll() timeline is unavailable
  if (!supportsScrollTimeline) {
    const updateProgress = () => {
      const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      const ratio = Math.min(1, Math.max(0, window.scrollY / maxScroll));
      document.documentElement.style.setProperty('--scroll-progress', ratio.toFixed(4));
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  }

  if (prefersReduced || !('IntersectionObserver' in window)) return;

  document.documentElement.classList.add('js-scroll-ready');

  let lastY = window.scrollY;
  let scrollDir = 'down';
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (Math.abs(y - lastY) > 2) {
      scrollDir = y >= lastY ? 'down' : 'up';
      lastY = y;
    }
  }, { passive: true });

  const selectorList = ['.product-card'];
  if (!supportsViewTimeline) {
    selectorList.push('.section-header', '.products-section-title', '.feature-card', '.contact-info-card', '.contact-map-card', '.query-form-card');
  }

  const targets = Array.from(document.querySelectorAll(selectorList.join(',')));
  targets.forEach((el) => {
    el.classList.add('scroll-reveal-item');
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight + 180 && rect.bottom > -180) {
      el.classList.add('reveal-in');
    } else if (rect.top >= window.innerHeight + 180) {
      el.classList.add('reveal-from-below');
    } else {
      el.classList.add('reveal-from-above');
    }
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      const el = entry.target;
      if (entry.isIntersecting) {
        el.classList.remove('reveal-from-below', 'reveal-from-above');
        el.classList.add('reveal-in');
      } else {
        el.classList.remove('reveal-in');
        if (entry.boundingClientRect.top > window.innerHeight * 0.5) {
          el.classList.remove('reveal-from-above');
          el.classList.add('reveal-from-below');
        } else if (entry.boundingClientRect.bottom < window.innerHeight * 0.5) {
          el.classList.remove('reveal-from-below');
          el.classList.add('reveal-from-above');
        } else if (scrollDir === 'up') {
          el.classList.add('reveal-from-below');
        } else {
          el.classList.add('reveal-from-above');
        }
      }
    });
  }, {
    threshold: 0,
    rootMargin: '180px 0px 180px 0px'
  });

  targets.forEach((el) => observer.observe(el));

  window.refreshScrollReveals = () => {
    targets.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.height > 0 && rect.top < window.innerHeight && rect.bottom > 0) {
        el.classList.remove('reveal-from-below', 'reveal-from-above');
        el.classList.add('reveal-in');
      }
    });
  };
})();

async function submitModalQuery(pid) {
  const contact = document.getElementById('mqContact').value.trim();
  const msg     = document.getElementById('mqMsg').value.trim();
  if (!contact || !msg) { showToast('Please fill mobile number and message.'); return; }
  const p = pid ? PRODUCTS.find(x => x.id == pid) : null;
  try {
    const res = await fetch('{{ route("inquiry.store", [], false) }}', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
      body: JSON.stringify({ contact, category: (p && p.category) ? p.category.name : 'General', message: msg, product: p?.name || '' }),
    });
    if (!res.ok) throw new Error();
    closeModal();
    showToast("✓ Query sent! We'll contact you soon.");
  } catch(e) {
    showToast('Failed to send query. Please WhatsApp us directly.', 'error');
  }
}

function storageUrl(path) {
  if (!path) return '';
  if (path.startsWith('http')) return path;
  return '/storage/' + path;
}

// ── Global WhatsApp Click Gate ──
document.addEventListener('click', function(e) {
  // Capture clicks on links that go to wa.me (or elements within them)
  const anchor = e.target.closest('a[href*="wa.me"]');
  if (anchor) {
    if (!window.AUTH_USER) {
      e.preventDefault();
      e.stopPropagation();

      productDialog.classList.remove('is-detailed-dialog');
      modalBox.classList.remove('modal-detailed', 'is-swapping');
      document.getElementById('modal-actions').style.display = 'flex';
      document.getElementById('modal-title-text').textContent = 'Sign In Required';
      document.getElementById('modal-body').innerHTML = `
        <div style="text-align:center;padding:12px 0">
          <div style="font-size:42px;margin-bottom:16px">💬</div>
          <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin-bottom:8px">
            Please log in or sign up before messaging us on WhatsApp.
          </p>
          <span style="font-size:11px;color:var(--text-dim)">This helps us prevent spam and maintain high support standards.</span>
        </div>
      `;
      document.getElementById('modal-actions').innerHTML = `
        <a href="{{ route('login') }}" class="btn-gold" style="flex:1;text-align:center">Sign In</a>
        <a href="{{ route('register') }}" class="btn-outline" style="flex:1;text-align:center">Sign Up</a>
      `;
      openModal(anchor);
    } else if (!window.AUTH_USER.verified) {
      e.preventDefault();
      e.stopPropagation();

      productDialog.classList.remove('is-detailed-dialog');
      modalBox.classList.remove('modal-detailed', 'is-swapping');
      document.getElementById('modal-actions').style.display = 'flex';
      document.getElementById('modal-title-text').textContent = 'Verification Required';
      document.getElementById('modal-body').innerHTML = `
        <div style="text-align:center;padding:12px 0">
          <div style="font-size:42px;margin-bottom:16px">🔒</div>
          <p style="font-size:14px;color:var(--text-muted);line-height:1.7;margin-bottom:8px">
            Please verify your account before contacting us on WhatsApp.
          </p>
          <span style="font-size:11px;color:var(--text-dim)">Click the verification link sent to your email to unlock full features.</span>
        </div>
      `;
      document.getElementById('modal-actions').innerHTML = `
        <a href="{{ route('verification.notice') }}" class="btn-gold" style="flex:1;text-align:center">Verify Now</a>
        <button class="btn-outline" style="flex:1" onclick="closeModal()">Cancel</button>
      `;
      openModal(anchor);
    }
  }
}, true); // useCapture = true to intercept before other click handlers
</script>
@endpush

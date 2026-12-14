<?php
function css(): string { return <<<CSS
:root{--nv:#0a1729;--bl:#1b4f9c;--bl2:#2563bd;--ln:#dbe4f0;--gy:#5b6b80;--bg:#f4f7fb;--ok:#1c5c2c}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:#12203a;line-height:1.65}
.wrap{max-width:880px;margin:0 auto;padding:0 18px}
a{color:var(--bl)}
header{background:var(--nv);color:#fff;position:sticky;top:0;z-index:50;box-shadow:0 1px 0 #ffffff12}
.hd{display:flex;align-items:center;justify-content:space-between;padding:12px 0;gap:14px;flex-wrap:wrap}
.logo{font-weight:800;font-size:16.5px;display:flex;align-items:center;gap:9px;color:#fff;text-decoration:none}
.logo i{width:26px;height:26px;background:linear-gradient(135deg,var(--bl),var(--bl2));border-radius:6px}
nav{display:flex;gap:14px;flex-wrap:wrap;font-size:13px}
nav a{color:#b9cbe4;text-decoration:none;padding:4px 0;border-bottom:2px solid transparent}
nav a.on,nav a:hover{color:#fff;border-bottom-color:var(--bl2)}
.btn{display:inline-block;background:var(--bl);color:#fff;text-decoration:none;border:0;padding:15px 24px;border-radius:9px;font-weight:700;font-size:15px;cursor:pointer;text-align:center}
.btn:hover{background:var(--bl2)}
.btn.w{background:#fff;color:var(--nv)}
.btn.line{background:transparent;border:1.5px solid #ffffff55;color:#fff}
.hd .btn{padding:10px 16px;font-size:13px}
.hero{background:radial-gradient(120% 130% at 80% 0%,#1c4276,var(--nv) 55%);color:#fff;padding:56px 0 48px}
.hero h1{font-size:29px;line-height:1.25;margin-bottom:14px}
.hero p{color:#b8cbe4;font-size:15px;max-width:560px}
.tags{display:flex;flex-wrap:wrap;gap:7px;margin:18px 0 24px}
.tags span{background:#ffffff14;border:1px solid #ffffff26;padding:5px 11px;border-radius:20px;font-size:12px}
.cta{display:flex;gap:10px;flex-wrap:wrap}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:22px 0}
.stats div{background:#ffffff0f;border:1px solid #ffffff24;border-radius:10px;padding:14px 10px;text-align:center}
.stats b{display:block;font-size:22px;color:#fff}
.stats small{font-size:11px;color:#a9bfda}
section{padding:40px 0}
.alt{background:#fff;border-top:1px solid var(--ln);border-bottom:1px solid var(--ln)}
h2{font-size:21px;margin-bottom:8px}
h2 .sub{display:block;font-size:13.5px;color:var(--gy);font-weight:400;margin-top:5px}
h3{font-size:15px;margin-bottom:6px}
.lead{font-size:14px;color:var(--gy);margin-bottom:20px}
.grid{display:grid;gap:12px}
.g2{grid-template-columns:1fr 1fr}
.g3{grid-template-columns:1fr 1fr 1fr}
.box{background:#fff;border:1px solid var(--ln);border-radius:11px;padding:16px}
.alt .box{background:#fafcff}
.box p{font-size:13px;color:var(--gy)}
.ico{width:32px;height:32px;border-radius:8px;background:#e8f0fb;color:var(--bl);display:grid;place-items:center;font-weight:800;font-size:14px;margin-bottom:10px}
.steps{display:grid;gap:10px}
.step{background:#fff;border:1px solid var(--ln);border-radius:10px;padding:14px 16px;display:flex;gap:13px}
.step b{background:var(--nv);color:#fff;width:26px;height:26px;border-radius:50%;flex:0 0 26px;display:grid;place-items:center;font-size:12.5px}
.step div{font-size:13.5px;color:var(--gy)}
.step strong{color:#12203a;display:block;font-size:14px}
.pk{display:grid;gap:12px;grid-template-columns:repeat(3,1fr)}
.pkg{background:#fff;border:1px solid var(--ln);border-radius:12px;padding:18px;position:relative;display:flex;flex-direction:column}
.pkg.hot{border-color:var(--bl);border-width:2px;box-shadow:0 10px 28px #1b4f9c1f}
.pkg .h{font-weight:800;font-size:14.5px;margin-bottom:5px}
.pkg .d{font-size:12.5px;color:var(--gy);margin-bottom:12px;flex:1}
.pkg .p{font-size:23px;font-weight:800;color:var(--bl);margin-bottom:12px}
.pkg .tag{position:absolute;top:-10px;right:12px;background:var(--bl);color:#fff;font-size:10.5px;padding:3px 10px;border-radius:10px;font-weight:700}
.rev{display:grid;gap:10px;grid-template-columns:1fr 1fr}
.rev div{background:#fff;border:1px solid var(--ln);border-radius:10px;padding:14px 16px;font-size:13px;color:var(--gy)}
.rev strong{color:#12203a;font-size:13px;display:block;margin-bottom:3px}
.stars{color:#e0a800;font-size:12px;margin-bottom:5px}
details{background:#fff;border:1px solid var(--ln);border-radius:10px;padding:14px 16px;margin-bottom:9px}
details summary{font-size:13.5px;font-weight:600;cursor:pointer;list-style:none}
details summary:after{content:" +";color:var(--bl);font-weight:800}
details[open] summary:after{content:" –"}
details p{font-size:13px;color:var(--gy);margin-top:9px;padding-top:9px;border-top:1px dashed var(--ln)}
form.ck{background:#fff;border:1px solid var(--ln);border-radius:13px;padding:20px}
label{display:block;font-size:12.5px;font-weight:700;margin:13px 0 5px}
input,select,textarea{width:100%;padding:13px;border:1px solid var(--ln);border-radius:8px;font-size:14.5px;background:#fbfcfe;font-family:inherit}
input:focus,select:focus{outline:2px solid #cfe0f7;border-color:var(--bl)}
.row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.lock{font-size:11.5px;color:var(--gy);margin-top:14px;text-align:center}
.badges{display:flex;gap:8px;justify-content:center;margin-top:9px;flex-wrap:wrap}
.badges span{font-size:10.5px;background:#eef3fa;color:#40556f;padding:4px 9px;border-radius:5px;border:1px solid var(--ln);font-weight:600}
.otpbox{background:#fff;border:1px solid var(--ln);border-radius:13px;padding:30px 20px;text-align:center}
.otpbox h2{font-size:18px}
.otpbox p{font-size:13.5px;color:var(--gy);margin:9px 0 16px}
.otpbox input{text-align:center;font-size:28px;letter-spacing:10px;font-weight:800}
.tmr{color:#b3261e;font-weight:800}
.note{background:#fff8e6;border:1px solid #f2dfae;color:#6b5316;font-size:12px;padding:10px 13px;border-radius:8px;margin-top:13px}
.spin{width:28px;height:28px;border:3px solid var(--ln);border-top-color:var(--bl);border-radius:50%;animation:sp 1s linear infinite;margin:0 auto 13px}
@keyframes sp{to{transform:rotate(360deg)}}
.ok{background:#eaf6ec;border:1px solid #bfe0c6;color:var(--ok);padding:13px;border-radius:9px;font-size:13px;text-align:center}
.band{background:linear-gradient(120deg,var(--nv),#1c4276);color:#fff;padding:34px 0;text-align:center}
.band h2{color:#fff}
.band p{color:#c3d5ea;font-size:13.5px;margin:8px 0 18px}
footer{background:var(--nv);color:#8fa6c2;padding:30px 0 24px;font-size:12.5px}
.fg{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:22px;margin-bottom:20px}
footer b{color:#fff;display:block;margin-bottom:8px;font-size:13px}
footer a{color:#8fa6c2;text-decoration:none;display:block;margin-bottom:5px}
.fb{border-top:1px solid #ffffff14;padding-top:14px;font-size:11.5px;color:#6f88a5;display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px}
.cc{background:#fff;border:1px solid var(--ln);border-radius:10px;padding:14px 16px}
.cc b{font-size:14px}
.cc p{font-size:12.5px;color:var(--gy);margin-top:4px}
.cc .m{display:flex;gap:6px;margin-top:9px;flex-wrap:wrap}
.cc .m span{font-size:10.5px;background:#eef3fa;color:#40556f;padding:3px 8px;border-radius:4px;border:1px solid var(--ln)}
.tm{background:#fff;border:1px solid var(--ln);border-radius:11px;padding:16px;text-align:center}
.tm .av{width:52px;height:52px;border-radius:50%;background:#e8f0fb;color:var(--bl);display:grid;place-items:center;font-weight:800;font-size:17px;margin:0 auto 10px}
.tm b{display:block;font-size:13.5px}
.tm small{font-size:11.5px;color:var(--gy)}
.tm p{font-size:12.5px;color:var(--gy);margin-top:8px}
@media(max-width:720px){.g2,.g3,.pk,.rev,.fg,.row{grid-template-columns:1fr}.stats{grid-template-columns:1fr 1fr}.hero h1{font-size:23px}}
CSS; }

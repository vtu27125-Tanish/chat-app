<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>LinkUp</title>
<link rel="icon" href="data:image/png;base64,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" type="image/png">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Material Icons Round - multiple CDN fallbacks for localhost */
@font-face {
  font-family: 'Material Icons Round';
  font-style: normal;
  font-weight: 400;
  src: url(https://fonts.gstatic.com/s/materialiconsround/v108/LDItaoyNOAY6Uewc665JcIzCKsKc_M9q.woff2) format('woff2');
}
@font-face {
  font-family: 'Material Icons Round';
  font-style: normal;
  font-weight: 400;
  src: url(https://cdn.jsdelivr.net/npm/material-icons@1.13.12/iconfont/round.woff2) format('woff2');
}
.material-icons-round {
  font-family: 'Material Icons Round';
  font-weight: normal;
  font-style: normal;
  font-size: 24px;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  display: inline-block;
  white-space: nowrap;
  direction: ltr;
  -webkit-font-smoothing: antialiased;
  font-feature-settings: 'liga';
}
</style>

<style>
*{font-family:'Inter',sans-serif;box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;overflow:hidden;}

/* ─── SCROLLBARS ─── */
::-webkit-scrollbar{width:3px;}
::-webkit-scrollbar-thumb{background:#e2e8f0;border-radius:4px;}

/* ─── LAYOUT ─── */
body{display:flex;background:#0f172a;}

/* ─── SIDEBAR ─── */
#sidebar{
  width:72px;min-width:72px;
  background:#1e293b;
  display:flex;flex-direction:column;
  align-items:center;
  padding:16px 0;
  gap:4px;
  border-right:1px solid rgba(255,255,255,.06);
  z-index:10;
}
.icon-logo{
  width:40px;height:40px;
  border-radius:12px;
  overflow:hidden;margin-bottom:12px;
}
.icon-logo img{width:100%;height:100%;object-fit:cover;}
.nav-icon{
  width:44px;height:44px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;
  color:#64748b;cursor:pointer;transition:all .15s;
  position:relative;
  text-decoration:none;
}
.nav-icon:hover{background:rgba(255,255,255,.08);color:#94a3b8;}
.nav-icon.active{background:rgba(59,130,246,.2);color:#3b82f6;}
.nav-icon .material-icons-round{font-size:22px;}
.nav-icon .tooltip{
  position:absolute;left:56px;
  background:#1e293b;color:#e2e8f0;
  font-size:11px;font-weight:600;
  padding:4px 10px;border-radius:6px;
  white-space:nowrap;pointer-events:none;
  opacity:0;transition:opacity .15s;
  border:1px solid rgba(255,255,255,.08);
  z-index:100;
}
.nav-icon:hover .tooltip{opacity:1;}
.nav-divider{width:32px;height:1px;background:rgba(255,255,255,.06);margin:6px 0;}
.me-icon{
  width:36px;height:36px;border-radius:50%;
  background:linear-gradient(135deg,#3b82f6,#22c55e);
  display:flex;align-items:center;justify-content:center;
  font-weight:700;font-size:13px;color:#fff;
  cursor:pointer;transition:all .15s;margin-top:auto;
  flex-shrink:0;
}
.me-icon:hover{transform:scale(1.05);}

/* ─── CONTACT PANEL ─── */
#contact-panel{
  width:280px;min-width:280px;
  background:#1e293b;
  display:flex;flex-direction:column;
  border-right:1px solid rgba(255,255,255,.06);
}
.cp-header{padding:20px 16px 12px;}
.cp-title{font-size:18px;font-weight:700;color:#f1f5f9;margin-bottom:12px;}
.cp-search{
  display:flex;align-items:center;gap:8px;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.08);
  border-radius:10px;padding:8px 12px;
  transition:all .2s;
}
.cp-search:focus-within{border-color:rgba(59,130,246,.5);background:rgba(59,130,246,.06);}
.cp-search .material-icons-round{font-size:16px;color:#475569;}
.cp-search input{flex:1;border:none;background:none;outline:none;font-size:13px;color:#e2e8f0;}
.cp-search input::placeholder{color:#475569;}
.sec-lbl{padding:8px 16px 4px;font-size:10px;font-weight:700;color:#475569;letter-spacing:1.2px;text-transform:uppercase;}

/* USER ITEMS */
#userList{flex:1;overflow-y:auto;padding:2px 8px 8px;}
.user-item{
  padding:10px 10px;border-radius:12px;
  cursor:pointer;display:flex;align-items:center;gap:10px;
  transition:all .15s;margin-bottom:2px;
  border:1px solid transparent;
}
.user-item:hover{background:rgba(255,255,255,.05);}
.user-item.active{background:rgba(59,130,246,.12);border-color:rgba(59,130,246,.2);}
.u-avatar{
  width:40px;height:40px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-weight:700;font-size:15px;color:#fff;
  flex-shrink:0;position:relative;
}
.online-dot{position:absolute;bottom:0;right:0;width:11px;height:11px;border-radius:50%;border:2px solid #1e293b;background:#475569;transition:background .3s;}
.online-dot.on{background:#22c55e;}
.u-info{flex:1;min-width:0;}
.u-name{font-size:13px;font-weight:600;color:#e2e8f0;margin-bottom:1px;}
.u-preview{font-size:11px;color:#475569;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.user-item.active .u-name{color:#93c5fd;}
.user-item.active .u-preview{color:#3b82f6;opacity:.7;}
.u-meta{display:flex;flex-direction:column;align-items:flex-end;gap:3px;flex-shrink:0;}
.u-time{font-size:10px;color:#475569;font-weight:500;}
.u-badge{min-width:18px;height:18px;background:#3b82f6;border-radius:9px;font-size:10px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center;padding:0 5px;}

/* ME PANEL */
.me-panel-bottom{
  padding:12px 14px;
  border-top:1px solid rgba(255,255,255,.06);
  display:flex;align-items:center;gap:10px;
  background:rgba(0,0,0,.2);
}
.me-av-sm{
  width:34px;height:34px;border-radius:50%;
  background:linear-gradient(135deg,#3b82f6,#22c55e);
  display:flex;align-items:center;justify-content:center;
  font-weight:700;font-size:13px;color:#fff;
  cursor:pointer;flex-shrink:0;transition:opacity .15s;
}
.me-av-sm:hover{opacity:.8;}
.me-username{font-size:13px;font-weight:600;color:#e2e8f0;}
.me-status-dot{font-size:11px;color:#22c55e;font-weight:500;display:flex;align-items:center;gap:3px;}
.me-status-dot::before{content:'';width:5px;height:5px;border-radius:50%;background:#22c55e;display:inline-block;}
.logout-lnk{display:flex;align-items:center;padding:6px;border-radius:8px;color:#475569;text-decoration:none;transition:all .15s;margin-left:auto;}
.logout-lnk:hover{background:rgba(239,68,68,.15);color:#f87171;}
.logout-lnk .material-icons-round{font-size:17px;}

/* ─── CHAT AREA ─── */
#chat-area{
  flex:1;display:flex;flex-direction:column;
  background:#0f172a;min-width:0;
}

/* CHAT HEADER */
#chat-header{
  height:60px;padding:0 20px;
  display:flex;align-items:center;gap:12px;
  background:#1e293b;
  border-bottom:1px solid rgba(255,255,255,.06);
  flex-shrink:0;z-index:2;
}
.hdr-avatar{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#fff;flex-shrink:0;}
.hdr-name{font-size:15px;font-weight:700;color:#f1f5f9;}
.hdr-status{font-size:11px;color:#475569;display:flex;align-items:center;gap:4px;margin-top:1px;}
.hdr-online-dot{width:6px;height:6px;border-radius:50%;background:#22c55e;}
.hdr-actions{display:flex;gap:3px;margin-left:auto;}
.hdr-btn{
  width:34px;height:34px;border-radius:9px;
  background:none;border:1px solid transparent;
  cursor:pointer;display:flex;align-items:center;justify-content:center;
  color:#475569;transition:all .15s;
}
.hdr-btn:hover{background:rgba(255,255,255,.08);color:#94a3b8;}
.hdr-btn.active{background:rgba(59,130,246,.15);color:#3b82f6;}
.hdr-btn .material-icons-round{font-size:17px;}

/* PINNED */
.pinned-panel{display:none;background:rgba(59,130,246,.08);border-bottom:1px solid rgba(59,130,246,.15);padding:10px 20px;}
.pinned-panel.show{display:block;}
.pin-hdr{font-size:10px;font-weight:700;color:#3b82f6;letter-spacing:.5px;text-transform:uppercase;display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;}
.pin-close,.unpin-btn{background:none;border:none;cursor:pointer;color:#475569;display:flex;}
.pin-close:hover,.unpin-btn:hover{color:#f87171;}
.pin-item{background:rgba(255,255,255,.04);border-radius:8px;padding:7px 10px;margin-bottom:4px;display:flex;align-items:center;gap:8px;border-left:3px solid #3b82f6;}
.pin-sender{font-size:10px;font-weight:700;color:#3b82f6;margin-bottom:1px;text-transform:uppercase;}
.pin-text{font-size:12px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;flex:1;}

/* EMPTY STATE */
.empty-state{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;}
.empty-icon{width:72px;height:72px;border-radius:20px;background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.15);display:flex;align-items:center;justify-content:center;}
.empty-icon .material-icons-round{font-size:36px;color:#3b82f6;opacity:.7;}
.empty-state h3{font-size:18px;font-weight:700;color:#334155;}
.empty-state p{font-size:13px;color:#475569;text-align:center;max-width:220px;line-height:1.6;}

/* MESSAGES */
#messagesBox{
  flex:1;overflow-y:auto;
  padding:20px 24px;
  display:flex;flex-direction:column;gap:4px;
  scroll-behavior:smooth;
  background:
    radial-gradient(ellipse 60% 40% at 80% 10%,rgba(59,130,246,.04) 0%,transparent 60%),
    radial-gradient(ellipse 50% 40% at 20% 80%,rgba(99,102,241,.03) 0%,transparent 60%),
    #0f172a;
}

/* MESSAGE ROW */
.msg-row{display:flex;align-items:flex-end;gap:8px;padding:1px 0;position:relative;}
.msg-row.me{flex-direction:row-reverse;}
.msg-row:hover .msg-actions{opacity:1;pointer-events:all;}
.msg-av{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;color:#fff;flex-shrink:0;}
.msg-body{max-width:66%;display:flex;flex-direction:column;}
.msg-row.me .msg-body{align-items:flex-end;}
.msg-name{font-size:10px;font-weight:600;color:#3b82f6;margin-bottom:3px;padding:0 4px;letter-spacing:.3px;text-transform:uppercase;}
.reply-quote{background:rgba(59,130,246,.1);border-left:3px solid #3b82f6;border-radius:0 6px 6px 0;padding:5px 10px;margin-bottom:4px;font-size:11px;}
.reply-quote .rq-author{font-weight:700;color:#3b82f6;font-size:10px;margin-bottom:1px;text-transform:uppercase;letter-spacing:.3px;}
.reply-quote .rq-text{color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.msg-row.me .reply-quote{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.3);}
.msg-row.me .reply-quote .rq-author{color:rgba(255,255,255,.7);}
.msg-row.me .reply-quote .rq-text{color:rgba(255,255,255,.5);}

.bubble{
  padding:10px 14px;
  border-radius:16px 16px 16px 4px;
  font-size:13.5px;line-height:1.6;
  word-break:break-word;
  background:#1e293b;
  color:#e2e8f0;
  border:1px solid rgba(255,255,255,.06);
  animation:bubbleIn .2s ease;
  position:relative;
}
@keyframes bubbleIn{from{opacity:0;transform:scale(.93) translateY(8px);}to{opacity:1;transform:scale(1) translateY(0);}}
.msg-row.me .bubble{
  background:linear-gradient(135deg,#2563eb,#1d4ed8);
  color:#fff;
  border-radius:16px 16px 4px 16px;
  border:none;
  box-shadow:0 4px 14px rgba(37,99,235,.3);
}
.bubble img.chat-img{max-width:200px;border-radius:8px;display:block;margin-top:4px;}
.bubble audio{width:180px;margin-top:4px;}
.edited-tag{font-size:10px;opacity:.4;margin-left:4px;font-style:italic;}

.msg-foot{display:flex;align-items:center;gap:3px;margin-top:4px;padding:0 4px;}
.msg-row.me .msg-foot{justify-content:flex-end;}
.msg-time{font-size:10px;color:#475569;font-weight:500;}
.msg-row.me .msg-time{color:rgba(255,255,255,.5);}
.receipt .material-icons-round{font-size:12px;color:#475569;}
.receipt.seen .material-icons-round{color:#3b82f6;}
.msg-row.me .receipt .material-icons-round{color:rgba(255,255,255,.4);}
.msg-row.me .receipt.seen .material-icons-round{color:rgba(255,255,255,.9);}

/* REACTIONS */
.reactions{display:flex;flex-wrap:wrap;gap:3px;margin-top:4px;}
.msg-row.me .reactions{justify-content:flex-end;}
.r-pill{display:inline-flex;align-items:center;gap:3px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:2px 8px;font-size:12px;cursor:pointer;transition:all .15s;}
.r-pill:hover,.r-pill.mine{border-color:rgba(59,130,246,.5);background:rgba(59,130,246,.1);}
.r-cnt{font-size:11px;color:#64748b;font-weight:700;}

/* MSG ACTIONS */
.msg-actions{position:absolute;top:-20px;right:4px;opacity:0;pointer-events:none;display:flex;gap:2px;background:#1e293b;border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:3px 6px;z-index:10;transition:opacity .15s;box-shadow:0 4px 16px rgba(0,0,0,.3);}
.msg-row.me .msg-actions{right:auto;left:4px;}
.act-btn{width:24px;height:24px;background:none;border:none;border-radius:50%;cursor:pointer;color:#475569;display:flex;align-items:center;justify-content:center;transition:all .1s;}
.act-btn .material-icons-round{font-size:13px;}
.act-btn:hover{background:rgba(255,255,255,.08);color:#94a3b8;}
.act-btn.danger:hover{color:#f87171;}

/* REACTION POPUP */
.r-popup{position:fixed;background:#1e293b;border:1px solid rgba(255,255,255,.1);border-radius:28px;padding:6px 10px;display:flex;gap:4px;box-shadow:0 8px 28px rgba(0,0,0,.4);z-index:100;animation:popIn .15s ease;}
@keyframes popIn{from{transform:scale(.7);opacity:0;}to{transform:scale(1);opacity:1;}}
.r-popup span{font-size:20px;cursor:pointer;padding:4px;border-radius:50%;transition:all .1s;display:flex;}
.r-popup span:hover{transform:scale(1.3);background:rgba(255,255,255,.08);}

/* TYPING */
.typing-area{padding:4px 24px 5px;min-height:24px;display:flex;align-items:center;gap:8px;}
.typing-bubble{display:inline-flex;align-items:center;gap:7px;background:#1e293b;border:1px solid rgba(255,255,255,.08);border-radius:16px 16px 16px 4px;padding:6px 12px;animation:bubbleIn .3s ease;}
.typing-name{font-size:11px;font-weight:600;color:#64748b;}
.t-dots{display:flex;gap:3px;align-items:center;}
.t-dots span{width:5px;height:5px;border-radius:50%;background:#3b82f6;animation:tdot 1.2s ease-in-out infinite;opacity:.4;}
.t-dots span:nth-child(2){animation-delay:.2s;}
.t-dots span:nth-child(3){animation-delay:.4s;}
@keyframes tdot{0%,100%{transform:translateY(0);opacity:.4;}50%{transform:translateY(-5px);opacity:1;}}

/* REPLY BAR */
.reply-bar{display:none;background:rgba(59,130,246,.08);border-top:1px solid rgba(59,130,246,.12);padding:7px 18px;align-items:center;gap:8px;}
.reply-bar.show{display:flex;}
.rb-icon{color:#3b82f6;display:flex;}.rb-icon .material-icons-round{font-size:16px;}
.rb-author{font-size:10px;font-weight:700;color:#3b82f6;text-transform:uppercase;letter-spacing:.3px;}
.rb-text{font-size:12px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.rb-close{background:none;border:none;cursor:pointer;color:#475569;display:flex;margin-left:auto;}
.rb-close:hover{color:#f87171;}

/* BLOCKED */
.blocked-banner{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:10px;padding:9px 14px;margin:4px 20px;font-size:12px;color:#f87171;display:flex;align-items:center;gap:8px;justify-content:space-between;}
.blocked-banner button{background:#dc2626;color:#fff;border:none;border-radius:8px;padding:4px 10px;cursor:pointer;font-size:11px;font-weight:600;}

/* INPUT */
.input-area{padding:12px 16px 14px;background:#1e293b;border-top:1px solid rgba(255,255,255,.06);position:relative;z-index:2;}
.input-wrap{
  display:flex;align-items:center;gap:4px;
  background:rgba(255,255,255,.05);
  border:1px solid rgba(255,255,255,.1);
  border-radius:28px;
  padding:5px 7px 5px 14px;
  transition:all .2s;
}
.input-wrap:focus-within{border-color:rgba(59,130,246,.5);background:rgba(59,130,246,.05);box-shadow:0 0 0 3px rgba(59,130,246,.1);}
.input-wrap input{flex:1;border:none;background:none;outline:none;font-size:13.5px;color:#e2e8f0;}
.input-wrap input::placeholder{color:#334155;}
.tool-btn{width:32px;height:32px;border-radius:50%;background:none;border:none;cursor:pointer;color:#475569;display:flex;align-items:center;justify-content:center;transition:all .15s;flex-shrink:0;}
.tool-btn:hover{background:rgba(255,255,255,.08);color:#94a3b8;}
.tool-btn .material-icons-round{font-size:18px;}
.send-btn{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;transition:all .2s;box-shadow:0 3px 12px rgba(37,99,235,.4);}
.send-btn:hover{transform:scale(1.08);box-shadow:0 5px 18px rgba(37,99,235,.5);}
.send-btn:active{transform:scale(.96);}
.send-btn .material-icons-round{font-size:17px;}
#emojiPicker{position:absolute;bottom:68px;left:16px;display:none;z-index:20;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,.4);border:1px solid rgba(255,255,255,.1);}

/* MODALS */
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.6);backdrop-filter:blur(6px);z-index:200;display:none;align-items:center;justify-content:center;}
.modal-bg.show{display:flex;}
.modal{background:#1e293b;border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:26px;width:380px;box-shadow:0 20px 60px rgba(0,0,0,.5);animation:modalIn .2s ease;}
@keyframes modalIn{from{opacity:0;transform:scale(.93) translateY(12px);}to{opacity:1;transform:scale(1) translateY(0);}}
.modal-title{font-size:16px;font-weight:700;color:#f1f5f9;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.modal-title .material-icons-round{font-size:19px;color:#3b82f6;}
.modal textarea,.modal input[type=text]{width:100%;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 12px;font-size:13px;color:#e2e8f0;background:rgba(255,255,255,.05);outline:none;margin-bottom:12px;transition:all .2s;resize:vertical;font-family:'Inter',sans-serif;}
.modal textarea:focus,.modal input[type=text]:focus{border-color:rgba(59,130,246,.5);box-shadow:0 0 0 3px rgba(59,130,246,.1);}
.modal-desc{font-size:12px;color:#64748b;line-height:1.6;margin-bottom:16px;}
.modal-btns{display:flex;gap:8px;justify-content:flex-end;}
.btn-cancel{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:7px 16px;color:#94a3b8;cursor:pointer;font-size:13px;font-weight:600;transition:all .15s;}
.btn-cancel:hover{border-color:rgba(255,255,255,.2);}
.btn-ok{background:#2563eb;border:none;border-radius:20px;padding:7px 18px;color:#fff;font-weight:600;cursor:pointer;font-size:13px;}
.btn-ok:hover{background:#1d4ed8;}
.btn-del{background:#dc2626;border:none;border-radius:20px;padding:7px 18px;color:#fff;font-weight:600;cursor:pointer;font-size:13px;}
.btn-del:hover{background:#b91c1c;}

/* PROFILE */
.profile-av-letter{width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#22c55e);display:flex;align-items:center;justify-content:center;font-size:30px;font-weight:700;color:#fff;cursor:pointer;border:3px solid #3b82f6;}
.profile-av{width:76px;height:76px;border-radius:50%;object-fit:cover;border:3px solid #3b82f6;cursor:pointer;}
.fwd-user{display:flex;align-items:center;gap:10px;padding:7px 10px;border-radius:10px;cursor:pointer;transition:background .15s;}
.fwd-user:hover{background:rgba(255,255,255,.05);}
.fwd-user input[type=checkbox]{width:15px;height:15px;accent-color:#3b82f6;}
.fwd-user label{font-size:13px;color:#e2e8f0;font-weight:500;cursor:pointer;}
.lastseen{font-size:11px;color:#475569;}

/* AVATAR PALETTE */
.av-1{background:linear-gradient(135deg,#2563eb,#1d4ed8);}
.av-2{background:linear-gradient(135deg,#16a34a,#15803d);}
.av-3{background:linear-gradient(135deg,#dc2626,#b91c1c);}
.av-4{background:linear-gradient(135deg,#d97706,#b45309);}
.av-5{background:linear-gradient(135deg,#7c3aed,#6d28d9);}
.av-6{background:linear-gradient(135deg,#0891b2,#0e7490);}
.av-7{background:linear-gradient(135deg,#ea580c,#c2410c);}
.av-8{background:linear-gradient(135deg,#0d9488,#0f766e);}
</style>
</head>
<body>

<!-- ═══ ICON SIDEBAR ═══ -->
<div id="sidebar">
  <div class="icon-logo">
    <img src="data:image/png;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAUDBAQEAwUEBAQFBQUGBwwIBwcHBw8LCwkMEQ8SEhEPERETFhwXExQaFRERGCEYGh0dHx8fExciJCIeJBweHx7/2wBDAQUFBQcGBw4ICA4eFBEUHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh7/wAARCAEAAQADASIAAhEBAxEB/8QAHAABAAICAwEAAAAAAAAAAAAAAAYHAQUCAwQI/8QAPxAAAQMDAQUFBgQEBgEFAAAAAQACAwQFEQYHEiExQVFhcYGhEyIjkbHBFDJCUmJy0eEVJDOCkvA1Q1NjosL/xAAcAQEAAgMBAQEAAAAAAAAAAAAABAYCBQcDAQj/xAA0EQACAgEBBQYFAwQDAQAAAAAAAQIDBBEFEiExQQZRYXGx0ROBocHwMpHhFBUiUhYjQvH/2gAMAwEAAhEDEQA/APjJERAF30tLPVO3YYy7tPQea99qtTpwJqkOZH0byLv6Bb+NjI2BjGta0cgBgL2hU3xZi5aGppbHE0A1Ehef2t4D5rYQ0VJF+SnjBHUjJ9V6EUhQiuSMG2zDQGjDQAOwBZRFkfAiIgCIiAIiIAiIgCIiAIiIAiIgCIiALBAIwQCD0KyiA6JqOllHxKeM9+7g+i19VY4X8aeR0Z7HcQtuixcIvmgm0RCro6ildiaMgdHDiD5rzqava17S17Q5p5gjIK0V1tBjBmpQXN6x8yPBR50tcUZqXeadEReJmFtbHbxO4VEw+G0+6P3H+i8NDTuqapkI/UeJ7B1Kl0bGxxtjYMNaMAdy9qobz1ZjJ6cDkiIpR5hERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAaG/W8MJq4R7pPvt7O9aZTZwDmlrgCCMEHqolcqY0lW+Lju82E9Qot0NHqjOL6G201T7sL6gji47rfAc/8AvctwvPbo/ZUEMeMEMBPieK9CkQWkUjB8WERFkAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgC1Wo6f2lIJwPejPHwP91tV1VUftqaWL9zSFjJarQJ6M7GgNaGjkBgLKIsgEREAREQBERAERem3UFbcZ/YUFJNUyftjYTjx6DzX2MXJ6Jas+NpLVnmRTq07NLrOGvuFXT0bTzY34j8eXAfNSWh2bafgANQ+sqnDGd6TcB8mj7rb0bCzbVru6efD+foa+zamNXw118ioEwexXnDovS8QIFngfk5+I5zvqVyfo/TDmlpslIMjGQCD5HKmLsxk6fqj9fYj/AN6p/wBX9PcopFc9Xs90zM3EdNUU5xjMU7vnh2VH7rswcMutl0B54jqWY/8As3+ig5excjEg7LGt1dddPXQ9obXxpc3p5lcIrEtmzCY4dc7myMdWU7N4/wDJ3D0UgpNn2moR8SCoqTjGZZz9G4VfysuGLN12JqS6aaeuhhbtrFremrfkvfQpvBRXlHo/TDGBgstK7A5u3iT4knisTaN0xK3dNnp2cc5jLmn5gqJ/dqu5/T3I/wDyCjX9L+nuUcit+t2daenDjB+LpXHONyXeA8nA/VRy67NLjDvPt1dBVN6MlHs3/PiPovevaNE+unmSats4lnDe08/zQgaL13O23C2TeyuFHNTP6e0bgHwPI+S8impqS1Rs4yUlrF6oIiL6ZBERAEREAREQBERAEREAREQBZjY+R7Y42ue9xDWtaMkk8gAuyjpqisqo6WlhfNPK7dYxo4uKubQ+kaWwU7aidrJ7k4e/LzEef0s7u/mVstnbNtzp6R4RXN/nUhZmbDFjq+L6IjOktnL5Ayr1AXRt4EUjD7x/nPTwHHvVj0NHS0NM2mo6eKnhbyZG3A/uu9FfMPZ9GHHStce/qyrZGXbkPWb+XQIiKaRgsE4QnC4niqx2g7S1bKXw4LesfTovF+3XwMJzUQTlERckztpZOfZ8TIm2/ovJdCO5NvichyWC3sWRyWV3bN2fjZ1Xw8iCkvTyfNEppPmcPFFyIyFxPBcl7Q9mLdlv4tb3q316rz9/Qjzhu8QiIqqeZ1VVPBV07qephjmhd+ZkjQ5p8iq91Xs7aQ+qsDsHmaR7uH+xx+h+asdF70ZFlD1gyVjZl2NLWt/LofOU8MsEz4J43xSxuLXseMFpHQhcFd+sdLUeoKUuwyGuY3EVRjs/S7tb6joqYuVFVW6tloq2F0M8Rw5p+o7QehVjxMyOQuHB9xccDaFeZHhwkuaPOiIpZsQiIgCIiAIiIAiIgCy1rnODWtLnOOAAOJPYsKfbJNPCqq3XyqjzDTu3acHk6Tq7/b9T3KVh4s8u5VQ6/Rd54ZF8aK3OXQlez3S0dit4qaqNpuU7fiOPOJp/QPv2nwUqRF0vHx68etV1rRIpl1srpuc+bCIo9q/Vdv09DuSfHrXtzHTtPHH7nHoPU9F9uvrog52PRI+V1TtkowWrN/LJHFG6SV7Y2NGXOc4AAd5K0MerrPU3SK222SW4VEhx8BmWNA5uLjgYHdlVBqHUF0vk2/cKkujByyFvCNngPuclWbsx0+LVaBXVMeK2saHHPNkfNrfPmfLsVI2v2unTB/08dO5vn+3/ANNhk4UMOnftesnySJeiIuX22zum7LHrJ8Wyvt6hEUH1pruC3OkoLRuVFY0lr5TxjiPUfxO9B6LKmmd0t2CPfHxrMie5WtWTocllV/ovaBHVGOgvrmQznDWVIGGPPQOH6T38vBWAv0BiZlOXXv1PX1XmTMjHsoluzQWCMrKL3srhbBwmtU+aPAj1bqq1W+7PttzdLQytALHyszHI08nBwzw8ccit1BNDUQtmglZLG8Za9jg4HzCj+0XT4vllc+Bma6lBfARzcP1M8+neAqjsd6udlqPbW6qfFkgvjPFj+5zf+lcj252aWHc1U+D4rX0+RsKdl15VW9TLSS5p8vz9z6ARRnR2r6K/sEDgKavDcuhJ4OxzLD1HdzHqpMqlZXKuW7JaM091M6ZuFi0YUd1xpqHUFtO41jK+FpMEp4Z/gPcfQ8e1SJF8rslXJSjzQptnTNTg9Gj5xmikhmfDNG6OSNxa9jhgtI4EFcVY21zT4aW3+lZgOIZVgdvJr/sfJVyrXj3q+tTRfcPKjlVKyPz8wiIvclBERAEREAREQHOmhlqKiOnhbvSyvDGDtJOAvoSy2+K1Wmmt8AAZBGG5H6j1PmclVLsnoPxmrWTubllHG6Y9zj7rfUn5K5lc+zOMo1yvfN8F5L+fQrm2rtZqpdOIRFgkAZJAA5k9FaDRmi1tqGHT1odP7r6uXLKaM9XfuPcOZ8h1VH1lTUVlVJVVUz5p5Xbz3uPElbbW96dfNQz1Qd/l2H2VOM8NwHgfPn5rSLne2NovMuai/wDCPL3/ADoW/Z2GsevV/qfP2N5oW0i8ampaaRm9Aw+1mHQsbxx5nA81eagGxmg9nba25Ob708ghYf4W8T6n0VgKibSu37t3oit7ayPi5Lj0jw9/zwCIvBqC5RWiz1NxlwRCzLWk433cmt8zha+MXJpI1MIuclGPNkS2n6pdQRmz26YtqpG5nkaeMTCPyjscfQeKqtdtXUTVdVLVVDy+WV5e9x6knJXUrZi48aIbq59S/YOHHEqUFz6vvYVm7LNVOmLbDcpi6QDFJI88XAf+mT1PZ3cOxVkuUUj4pWyxPLHscHNcOYI4graYObPDuVkPmu9GeVjRyK3CR9IotVpO7tvlhprgN0SOG7M1v6ZBwcPv5rarplVkbYKceT4lLnBwk4y5oKkdpVpFq1RN7JgbT1Q9vEByGfzDydn5hXcoPtjoPxGnYa9rcvpJhk9jH8D67q1G3sZX4jkucePv9DYbLu+HkJdHw9ip4JpYJ2TwSPjljcHMe04LSOoKunQWpGX+14mc0V8AAnaOG92PA7D6HyVJrZ6Xu0lkvdPcGZLGndlbn8zDwcPv4gLmWbiq+vhzXI3e0sFZVXD9S5e3zL9RcYpGSxtlieHseA5rhyIPEFclVijHRX0sNdQz0dQ3ehnYWPHcV8+3KkloLhUUU4+LBI6N3eQefnzX0Sqk2wUH4fUMNc1uGVcIye17OB9N1bXZVu7Y631N9sHI3bnU+T9V/BCkRFYC2hERAEREAREQFo7E6bdt9xrC3/UmZEDw5Nbk+rlYSh2yCNrNIb7c5kqpC7j2YH0CmK6TseG5hVrw1/fiUzaEt7Jm/H0C0G0GvdbtI100bt2SRghYe95x9MrfqBbapS2xUMOBiSqJJ7N1h/qvTadrqxLJrnp68DHCrVmRCL7yqFlFh3BpPcuZF1L00BTfhdHW2Mtw58PtXcubiXfcLerx2WJkNnooY87jKaMDJzw3QvYqdbLem33s5zfPftlLvbCr3bPXllHQ2xh/1XumkHc3g31J+SsJVBtelL9WiMgARUsYB7c7x+6l7NhvZC16cSfsatTy469NWQ5ERWYu4REQFjbFK8ie4Wtx91zW1DB2Ee676t+Ss1UpsrlMetqRoAPtI5WHu9wn7K61f+ztrsw0n/5bX3+5VNr1qORquq1+32C1eraX8bpi5U2CS+meWgY5gZHPvC2i4VEbZYJIn53Xsc04PQjC3FsFZXKD6rQ10JbslLuPm4HIz2rKYxwHIcEXKC+F07MK812kKZrzl9M51OfBvFvoR8lJ1XWxSUmmukGBgSRvz4hwx6KxVVM2G5fJL814lB2lWq8qcV36/vxCg+2Sm9pp6mqgMmCpAJ4cA5pH1AU4UY2oxtk0VWF2cxvje3j13wPuV8w5bt8H4nzZ89zKrfivrwKWREVsL+EREAREQBERAXFsgkY/R4Y05LKmUOHZnB+hUxVfbFKnetdxpM/6c7ZAMdHNxz/2qwV0nZE9/Crfhp+3Apm0I7uTNeIUC21ROdY6CYEbrKogjrxYcfRT1R3aNQG4aPrY2N3pIWidg72HJ9MrPalTtxLIru9OJjhTVeRCT7yjlh35SO4rKLmZdT6Fs8jJbRRSxnLH08Zae0boXrWj0HU/itH2yXOS2ARnhji0lv2W8VOtjuza7mc4vhuWyj3NhU/teiczV2+SMSUsZGOmMj7K4FXW2ihLoLfc2t4Mc6CQ+PvN+jlL2bNRyFr1NjsWxQy0n11RWiIisxdgiIgJRssidJrajcCB7Nkrzns3CPurrVX7FaAurK+5ub7sbBAw95O8fQD5q0FfuztThh6vq2/t9iqbXmpZGi6JL7/cLhM9scMkjzhrGlzj2ADJXNazVNT+D01cqnODHTPwcZ4kYHDxK3Vs1CDk+i1NbCO9JR7z5/zkkjkeIRYAwAOzgsrk5fSy9ikThT3WbI3S+JmOuQHH7qxVFdllCaPSMMj24fVPdOfA8G+g9VKlVM2anfJr804FC2nYrMucl36ftwCjG1CRjNFVoccF7o2t7zvg/YqTqEbY6n2Wm6enB4z1TenRoJ8uOF8xI718F4mGz472VWvFfTiVMiIrYdACIiAIiIAiIgJhsjr/AMJqsUznAMrInR8f3D3m/Q/NXGvnGjqJaSrhqoHFssLxIwg9Qcr6EtVbDcrbT18BBjnjDxjpnmPI5Hkrp2ZyVKqVL5rj8n/PqVvbVOlisXU9Sw5rXNLXNDmkYIPUdiyis5pCg9YWd9jv9RQkfCz7SA9sZ/L8uXktQrw17pxmoLTiINbXQAup3nr2sPcfQqkp4Zaed8E8b4pY3Fr2OGC0jmCFzna+z5Yd70X+L5e3yLhs/LWRXx/UufuWhsar/a2mrtznDep5faMHXdeOPqPVT1Ufs+uotOp6aWR+7TzfAmJPANdyJ8Dgq8FRdpVfDub6PiVnbWP8LJcukuPuFrdS2tl5sdVbnbodKz4bjya8cWn5/dbJFBjJxakuaNXCbhJSjzR85TxSQTyQTMLJI3Fj2nmCDghcFZu1LS7pw6+2+IulaP8ANRtGS4AfnHeOR7uPQqslbMbIjfBSRfsLLhlVKcfn4MLLWuc4Na0uc4gADmSeQWFY2yrSznyMv9wiIY3jRscPzH/3PAdO3n2LZYWHPLuVUPn4LvM8nIjj1uciaaMs/wDgenqehcG+3x7ScjrIefy4DyW5RF0yqqNUFXHkuBS7JuyTlLmwoVthr/w2mo6JrgH1kwaR/A33j67qmqpXahdhc9USRRP3oKMewZg8C7m8/Ph5LVbdyVRiSXWXD3+hO2XT8XIT6LiRZbDTtrmvN5p7dDw9q733ftYOLj8vsvBGx0j2sY1znuIDWtGSSeQAVzbPNNCxW4z1TB/iFQAZf/jb0Z9z3+C5lmZKor16vkb7aObHFqb/APT5fngSWCKOCCOCFgZFG0MY0dGgYA+S7ERVUojeoVT7Yq8T36noGuBbSw5cOxz+P0DVadXUQ0lLLVVDwyKJhe9x6ADJXz9dq6W5XOpr5s788heRnlnkPIYHktrsqresc+43uwcffudr5R9X/B5URFYC3BERAEREAREQBWJsh1AIpnWCqfhkri+lJ6O/Uzz5jvz2qu1yikfFKyWN5Y9jg5rgeII5FS8LLliXK2PT6oj5OPHIrcGfSKKN6D1LFqC2ASvY24QjE8f7v4wOw+h8lJF0ui+F9asreqZTLapVTcJLigoxrTR9FqBpqI3CmuDW4bMB7rwOQeOvjzHfyUnRfMjHryIOuxapiq2dUt6D0Z89Xqz3Gz1Jp7jSvhcThrjxY/8AldyKtjZvfxebKIJ3g1tIAyXPN7eTX/Y9471J6umpquB0FVBFPE7myRocD5FR+l0Zbbddo7laJqihlYcOjDt+N7TzaQ7iAe4qjbX7I22wf9O9e7Xg/b0NjlZleZTuWLSS5Pp+MkaIi5jZXOqbhNaNcGivBV9rTQLKl0lfYmtjmJLpKXOGvPUs/ae7ke5WCizovnTLegyRjZVuNPfrf8lcaL2fEFldqBnLDmUefV5//Pz7FZIAAAAAA4ABByWV37CwacOG5UvN9WTMjJsyJb02ERYKlTnGEXKT0SI5HtfX9thsb5Inj8bPmOmb2Hq7wA9cKmbVba+7Vf4egppamUn3sDg3vceQ8SrjumkqG73d1xu89RV4G7FAHbkcbezhxPbnK3VDR0lDTino6aKniHJkbQ0f381yXbvaWGXc/grWK4L3+ZsaNp1YlW7UtZPm+nuRrRWjKWx7lbVObU3HHB36IsjiG9p/i+WFLURU+22dst6b1Zp777L579j1YRFo9Zahp9P2t0xLX1UgIp4SeLj2n+EdfkvkISskox5sxqqlbNQgtWyLbXL+GRNsFK/334fVEdBzazz5nux2qtF2VU81VUyVNRI6SaVxe955uJ5ldateNQqK1BF9wsWOLSq18/MIiL3JYREQBERAEREAREQHottdVW6uiraKZ0M8Ry1w+h7QeoV1aM1TR6howMshrmD4tPnj/M3tb9Oqo1c6eaamnZPTyviljO8x7HYLT3FbPZu1LMGfDjF81914kHNwoZUePBrqfSCKutJ7RY5Ayl1ABHJyFUxvun+cDl4jh3BWDBNFUQtmglZLE8Za9jg5p8CFfcTOoy471T+XVFWyMWzHlpNHYiIpZHMEZXFc1gjKqnaHsxXtRfFqe7auvR+fv69MJw3jiiEEIuTZmBkYNvwsiDi/zk+vyI7TT4nIcllYHJC5d6y82jDq+LfJRXj9u/5EttLmDwXEnKHjzRcn7RdqLNp/9NP+Nf1l5+Hh+/hHnZvcEERFUTyCLhLIyKN0kj2sY0Zc5xwAO8nkoJqvaFTUwfS2MNqZuRqHD4bf5R+o+nivamiy6WkEScbFtyZbta1JHqzUdFp+iMkzhJUuHwacO9557T2N71St4uVZdrhJXV0pkmf5Bo6NA6Adi6q2qqK2qkqquZ800hy97zkn/vYulWLEw44615vvLjs/Z0MSOvOT6+wREU02QREQBERAEWAQQCDkHiFlAEREAREQBERAF7rReLpaJN+3V01Pk5LWnLXeLTwK8KLKE5QlvRejMZRjJaSWqLDtO0+pYGsultjm7ZKd24fHdOR6hSai2gaZqQN+rlpXHHCaEjHmMhUsi3NHaDMqWjal5r20NdbsnHnxS08i/INTaenBMd6oCAcHMwb9cLm/UNhYwuderfgDJxUNP0KoA8eawpi7T3acYL6kf+yV/wCzLxqtcaXp25N1ZMcZAhY55PpjKj902nUbMttttmnPHD53bjfkMn6Kr0Wvzds3ZkHXZGOnlr66ntDY+NH9Wr8/4LNtm06B+G3O2yRHq+nfvD/icH1K39JrfTFQP/JthOM4mjcz7YVJoq9mYv8AWT+JbJt+evrqYXbExrHqtV5P31L8j1FYZGB7bzQbpGRmdo9DxXGfUmn4WB0l6oACccJg76ZVCooX9or/ANmRv+PVa/rf0Lorde6Zps7ta+pcM8IInOz5nAUcum06Q7zLXbGs7JKh+T/xb/VV0i969mUQ5rXzJVWxMWvi035v20Njeb5drw7NxrpZm5yI84YPBo4LXIinRjGK0itDaQhGC3YrRBERZGYREQBERAEREB57fJ7Whhk55YM+I4L0LUaan36d9OTxYd4eB/v9Vt1jB6xTD4MIiLIBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAF11Mgip5JT+hpK7FrNRT+zoxED70px5Dn9ljJ6LULizR2+pNLVsmHIHDh2jqpaxzXsD2nLXDIPaFCluLDcBGRSzH3SfcPYexR6Z6PRmcl1N+iIpRgEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAERYQAkAEk4AUUutV+LrHSAncHus8Fsb9cBh1JCTnlIR9Fo1GunrwRnFdQiIvAzNzarvuAQ1biW/pk548VvWkOAc0gg8iDzUJXpo66opD8J/u9WniCvaF2nBmDj3EuRaqlvVPIAJmuid28wthDUQTD4U0b/BykKafIwaaO1ERZAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIuuWaGIZllYz+Zy8FVeqWPIiDpnd3AfNYuSXMJNmyJABJIAHatLdbuMGGjdx6yD7f1WurbhU1fCR+GfsbwH915F4Tu14IzUe8E5OSiIvAzP/Z" alt="LinkUp">
  </div>

  <a href="chat.php" class="nav-icon active" title="">
    <span class="material-icons-round">chat</span>
    <span class="tooltip">Chats</span>
  </a>
  <a href="group.php" class="nav-icon" title="">
    <span class="material-icons-round">group</span>
    <span class="tooltip">Groups</span>
  </a>

  <div class="nav-divider"></div>

  <div class="nav-icon" onclick="openProfile()" title="">
    <span class="material-icons-round">account_circle</span>
    <span class="tooltip">Profile</span>
  </div>
  <a href="logout.php" class="nav-icon" title="">
    <span class="material-icons-round">logout</span>
    <span class="tooltip">Sign out</span>
  </a>
</div>

<!-- ═══ CONTACT PANEL ═══ -->
<div id="contact-panel">
  <div class="cp-header">
    <div class="cp-title">Messages</div>
    <div class="cp-search">
      <span class="material-icons-round">search</span>
      <input id="searchInput" placeholder="Search contacts...">
    </div>
  </div>
  <div class="sec-lbl">All Contacts</div>
  <div id="userList"></div>
  <div class="me-panel-bottom">
    <div class="me-av-sm" id="meAv" onclick="openProfile()" title="Edit Profile"><?php echo strtoupper($username[0]); ?></div>
    <div style="flex:1;min-width:0;">
      <div class="me-username"><?php echo htmlspecialchars($username); ?></div>
      <div class="me-status-dot">Online</div>
    </div>
    <a href="logout.php" class="logout-lnk" title="Sign out">
      <span class="material-icons-round">logout</span>
    </a>
  </div>
</div>

<!-- ═══ CHAT AREA ═══ -->
<div id="chat-area">

  <!-- HEADER -->
  <div id="chat-header">
    <div class="hdr-avatar av-1" id="hdrAv" style="display:none"></div>
    <div style="flex:1;min-width:0;">
      <div class="hdr-name" id="hdrName" style="color:#475569;font-weight:500;font-size:14px;">Select a conversation</div>
      <div class="hdr-status" id="hdrStatus"></div>
    </div>
    <div class="hdr-actions">
      <button class="hdr-btn" id="exportBtn" onclick="exportChat()" title="Export Chat" style="display:none">
        <span class="material-icons-round">download</span>
      </button>
      <button class="hdr-btn" id="pinBtn" onclick="togglePinPanel()" title="Pinned Messages" style="display:none">
        <span class="material-icons-round">push_pin</span>
      </button>
      <button class="hdr-btn" id="blockBtn" onclick="toggleBlock()" title="Block User" style="display:none">
        <span class="material-icons-round" id="blockIcon">block</span>
      </button>
    </div>
  </div>

  <!-- PINNED PANEL -->
  <div class="pinned-panel" id="pinPanel">
    <div class="pin-hdr">
      <span>📌 Pinned Messages</span>
      <button class="pin-close" onclick="togglePinPanel()"><span class="material-icons-round">close</span></button>
    </div>
    <div id="pinList"></div>
  </div>

  <!-- MESSAGES -->
  <div id="messagesBox">
    <div class="empty-state" id="emptyState">
      <div class="empty-icon"><span class="material-icons-round">chat_bubble_outline</span></div>
      <h3 style="color:#334155;">No conversation selected</h3>
      <p>Choose a contact from the left panel to start chatting</p>
    </div>
  </div>

  <!-- TYPING -->
  <div class="typing-area" id="typingArea"></div>

  <!-- BLOCKED -->
  <div id="blockedBanner" style="display:none" class="blocked-banner">
    <span>🚫 You have blocked this user.</span>
    <button onclick="toggleBlock()">Unblock</button>
  </div>

  <!-- REPLY BAR -->
  <div class="reply-bar" id="replyBar">
    <div class="rb-icon"><span class="material-icons-round">reply</span></div>
    <div style="flex:1;min-width:0;">
      <div class="rb-author" id="rbAuthor"></div>
      <div class="rb-text" id="rbText"></div>
    </div>
    <button class="rb-close" onclick="cancelReply()"><span class="material-icons-round">close</span></button>
  </div>

  <!-- INPUT -->
  <div class="input-area" style="position:relative">
    <div class="input-wrap">
      <button class="tool-btn" id="emojiBtn" title="Emoji">
        <span class="material-icons-round">sentiment_satisfied_alt</span>
      </button>
      <label class="tool-btn" title="Attach file">
        <span class="material-icons-round">attach_file</span>
        <input type="file" id="fileInput" hidden accept="image/*">
      </label>
      <button class="tool-btn" onmousedown="startRec()" onmouseup="stopRec()" title="Hold to record voice">
        <span class="material-icons-round">mic</span>
      </button>
      <input id="msgInput" placeholder="Type a message...">
      <button class="send-btn" onclick="sendMsg()">
        <span class="material-icons-round">send</span>
      </button>
    </div>
    <div id="emojiPicker"></div>
  </div>

</div>

<!-- ═══ MODALS ═══ -->

<!-- PROFILE -->
<div class="modal-bg" id="profileModal">
  <div class="modal">
    <div class="modal-title"><span class="material-icons-round">account_circle</span>My Profile</div>
    <div style="display:flex;flex-direction:column;align-items:center;gap:10px;margin-bottom:18px;">
      <div id="profileAvWrap" onclick="document.getElementById('avatarInput').click()" style="cursor:pointer;">
        <div class="profile-av-letter"><?php echo strtoupper($username[0]); ?></div>
      </div>
      <input type="file" id="avatarInput" hidden accept="image/*">
      <div style="font-size:11px;color:#475569;">Click avatar to change photo</div>
    </div>
    <label style="font-size:11px;font-weight:600;color:#64748b;letter-spacing:.5px;text-transform:uppercase;margin-bottom:5px;display:block;">Username</label>
    <input type="text" id="profileUsername" placeholder="Enter new username">
    <div id="profileError" style="color:#f87171;font-size:12px;margin-top:-8px;margin-bottom:10px;display:none;"></div>
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal('profileModal')">Cancel</button>
      <button class="btn-ok" onclick="saveProfile()">Save Changes</button>
    </div>
  </div>
</div>

<!-- FORWARD -->
<div class="modal-bg" id="fwdModal">
  <div class="modal">
    <div class="modal-title"><span class="material-icons-round">forward</span>Forward Message</div>
    <div style="font-size:12px;color:#64748b;margin-bottom:10px;">Select users to forward to:</div>
    <div id="fwdUserList" style="max-height:200px;overflow-y:auto;margin-bottom:14px;"></div>
    <input type="hidden" id="fwdMsgId">
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal('fwdModal')">Cancel</button>
      <button class="btn-ok" onclick="doForward()">Forward</button>
    </div>
  </div>
</div>

<!-- EDIT -->
<div class="modal-bg" id="editModal">
  <div class="modal">
    <div class="modal-title"><span class="material-icons-round">edit</span>Edit Message</div>
    <textarea id="editText" rows="3"></textarea>
    <input type="hidden" id="editId">
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal('editModal')">Cancel</button>
      <button class="btn-ok" onclick="doEdit()">Save</button>
    </div>
  </div>
</div>

<!-- DELETE -->
<div class="modal-bg" id="delModal">
  <div class="modal">
    <div class="modal-title"><span class="material-icons-round" style="color:#f87171">delete_outline</span>Delete Message</div>
    <div class="modal-desc">This message will be permanently deleted.</div>
    <input type="hidden" id="delId">
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal('delModal')">Cancel</button>
      <button class="btn-del" onclick="doDel()">Delete</button>
    </div>
  </div>
</div>

<input type="hidden" id="me" value="<?php echo htmlspecialchars($username); ?>">
<audio id="snd" src="sounds/message.mp3"></audio>

<script>
let selUser="", lastId=0, replyId=null;
let mediaRec, audioChunks=[], typTimer;
let allUsers=[], lastMsgMap={}, unreadMap={}, isBlocked=false;

const avClasses=['av-1','av-2','av-3','av-4','av-5','av-6','av-7','av-8'];
function avClass(n){let s=0;for(let c of(n||''))s+=c.charCodeAt(0);return avClasses[s%avClasses.length];}

// ✅ FIX: reads from id="me" (not id="username")
function me(){ return document.getElementById("me").value.trim(); }

function esc(s){return String(s||"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");}
function escA(s){return String(s||"").replace(/'/g,"\\'").replace(/\n/g," ");}
function fmtTime(t){return t?new Date(t).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'}):""}

/* ── LOAD USERS ── */
function loadUsers(){
  fetch("api/users.php?action=list").then(r=>r.json()).then(u=>{allUsers=u;renderUsers(u);});
}

function renderUsers(users){
  const list=document.getElementById("userList");
  const q=document.getElementById("searchInput").value.toLowerCase();
  const existing=new Set([...list.querySelectorAll(".user-item")].map(el=>el.dataset.user));
  const toShow=new Set();

  users.forEach((u,i)=>{
    // ✅ FIX 1: skip self - case insensitive
    if(u.username.toLowerCase()===me().toLowerCase()) return;
    if(q&&!u.username.toLowerCase().includes(q)) return;
    toShow.add(u.username);

    const isOnline=u.status==="online";
    const ac=avClass(u.username);
    const last = (u.last_message) ? {message: u.last_message, time: u.last_time} : (lastMsgMap[u.username]||{});
    // ✅ FIX 2: active check - case insensitive
    const isActive=u.username.toLowerCase()===selUser.toLowerCase();

    let el=list.querySelector(`.user-item[data-user="${u.username}"]`);
    if(!el){
      el=document.createElement("div");
      el.className="user-item";
      el.dataset.user=u.username;
      el.style.animationDelay=(i*0.04)+"s";
      list.appendChild(el);
    }
    el.className="user-item"+(isActive?" active":"");

    let rawMsg = last.message || '';
    let previewText = 'No messages yet';
    if(rawMsg){
      if(/\.(jpg|jpeg|png|gif|webp)$/i.test(rawMsg)) previewText = '📷 Image';
      else if(/\.webm$/i.test(rawMsg)) previewText = '🎤 Voice message';
      else previewText = rawMsg.length > 35 ? rawMsg.substring(0,35)+'...' : rawMsg;
    }
    const newPreview = esc(previewText);
    const newTime = last.time ? fmtTime(last.time) : '';
    const sig=`${isOnline}|${newPreview}|${newTime}`;
    if(el.dataset.sig!==sig){
      el.dataset.sig=sig;
      // Last seen text
      let lastSeenText = '';
      if(!isOnline && u.last_active){
        const d = new Date(u.last_active);
        lastSeenText = 'Last seen ' + d.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
      }
      // Unread badge
      const unreadCount = unreadMap[u.username.toLowerCase()] || 0;
      const badgeHtml = unreadCount > 0 ? `<div class="u-badge">${unreadCount > 99 ? '99+' : unreadCount}</div>` : '';

      el.innerHTML=`
        <div class="u-avatar ${ac}">
          ${u.username[0].toUpperCase()}
          <div class="online-dot${isOnline?' on':''}"></div>
        </div>
        <div class="u-info">
          <div class="u-name">${esc(u.username)}</div>
          <div class="u-preview">${isOnline ? newPreview : (lastSeenText || newPreview)}</div>
        </div>
        <div class="u-meta">
          <div class="u-time">${newTime}</div>
          ${badgeHtml}
        </div>`;
      el.onclick=()=>selectUser(u.username,el);
    }
  });

  existing.forEach(user=>{
    if(!toShow.has(user)){
      const el=list.querySelector(`.user-item[data-user="${user}"]`);
      if(el) el.remove();
    }
  });
}
document.getElementById("searchInput").addEventListener("input",()=>renderUsers(allUsers));

/* ── SELECT USER ── */
function selectUser(user,el){
  selUser=user; lastId=0; replyId=null;
  cancelReply();
  document.querySelectorAll(".user-item").forEach(d=>d.classList.remove("active"));
  if(el) el.classList.add("active");
  const ac=avClass(user);
  const ha=document.getElementById("hdrAv");
  ha.className=`hdr-avatar ${ac}`;
  ha.textContent=user[0].toUpperCase();
  ha.style.display="flex";
  document.getElementById("hdrName").textContent=user;
  document.getElementById("hdrStatus").innerHTML=`<div class="hdr-online-dot"></div> Online`;
  document.getElementById("emptyState").style.display="none";
  document.getElementById("messagesBox").innerHTML="";
  document.getElementById("pinPanel").classList.remove("show");
  document.getElementById("pinBtn").style.display="flex";
  document.getElementById("blockBtn").style.display="flex";
  document.getElementById("exportBtn").style.display="flex";
  // Clear unread badge for this user
  delete unreadMap[user.toLowerCase()];
  renderUsers(allUsers);
  loadMessages();
  loadPinned();
  checkBlockStatus();
}

/* ── UNREAD ── */
function loadUnread(){
  fetch("api/users.php?action=unread").then(r=>r.json()).then(data=>{
    unreadMap = data;
    renderUsers(allUsers);
  });
}

/* ── BLOCK ── */
function checkBlockStatus(){
  if(!selUser) return;
  fetch("api/users.php?action=blockstatus&user="+encodeURIComponent(selUser))
  .then(r=>r.json()).then(data=>{
    isBlocked = data.blocked;
    const banner = document.getElementById("blockedBanner");
    const icon   = document.getElementById("blockIcon");
    const input  = document.getElementById("msgInput");
    const sendBtn= document.querySelector(".send-btn");
    if(isBlocked){
      banner.style.display="flex";
      icon.textContent="lock_open";
      input.disabled=true;
      input.placeholder="You blocked this user";
      sendBtn.disabled=true;
      sendBtn.style.opacity="0.4";
    } else {
      banner.style.display="none";
      icon.textContent="block";
      input.disabled=false;
      input.placeholder="Type a message...";
      sendBtn.disabled=false;
      sendBtn.style.opacity="1";
    }
  });
}

function toggleBlock(){
  if(!selUser) return;
  const action = isBlocked ? "unblock" : "block";
  if(!isBlocked && !confirm("Block "+selUser+"? They won\'t be able to send you messages.")) return;
  fetch("api/users.php",{method:"POST",body:new URLSearchParams({action:action==="block"?"block":"unblock",blocked:selUser})})
  .then(()=>checkBlockStatus());
}

/* ── RENDER MESSAGE ── */
function isImg(f){return/\.(jpg|jpeg|png|gif|webp)$/i.test(f||"");}
function isVoice(f){return/\.webm$/i.test(f||"");}

function renderMsg(msg){
  const box=document.getElementById("messagesBox");
  if(document.getElementById("msg-"+msg.id)) return; // ✅ duplicate guard

  // ✅ FIX 3: isMe - CASE INSENSITIVE - THIS IS THE MAIN BUG FIX
  const isMe = msg.sender.trim().toLowerCase() === me().toLowerCase();

  const ac=avClass(msg.sender);
  let body=esc(msg.message);
  if(isImg(msg.message))        body=`<img src="uploads/${esc(msg.message)}" class="chat-img" loading="lazy">`;
  else if(isVoice(msg.message)) body=`<audio controls><source src="uploads/${esc(msg.message)}" type="audio/webm"></audio>`;

  const reply=msg.reply_to&&msg.reply_text?`
    <div class="reply-quote">
      <div class="rq-author">${esc(msg.reply_sender||'')}</div>
      <div class="rq-text">${esc(msg.reply_text)}</div>
    </div>`:'';

  const edited=msg.edited==1?'<span class="edited-tag">edited</span>':'';
  const receipt=isMe?`<div class="receipt${msg.status==='seen'?' seen':''}"><span class="material-icons-round">${msg.status==='seen'?'done_all':'done'}</span></div>`:'';

  let reacts='';
  if(msg.reactions&&msg.reactions.length){
    reacts='<div class="reactions">';
    msg.reactions.forEach(r=>{
      // ✅ FIX 4: reaction mine check - case insensitive
      const mine=(r.users||"").split(",").map(u=>u.toLowerCase()).includes(me().toLowerCase());
      reacts+=`<span class="r-pill${mine?' mine':''}" onclick="addReact(${msg.id},'${r.emoji}')">${r.emoji}<span class="r-cnt">${r.cnt}</span></span>`;
    });
    reacts+='</div>';
  }

  const acts=`<div class="msg-actions">
    <button class="act-btn" onclick="showReactPicker(event,${msg.id})" title="React"><span class="material-icons-round">add_reaction</span></button>
    <button class="act-btn" onclick="pinMsg(${msg.id})" title="Pin"><span class="material-icons-round">push_pin</span></button>
    <button class="act-btn" onclick="setReply(${msg.id},'${escA(msg.message)}','${escA(msg.sender)}')" title="Reply"><span class="material-icons-round">reply</span></button>
    ${isMe?`<button class="act-btn" onclick="openEdit(${msg.id},'${escA(msg.message)}')" title="Edit"><span class="material-icons-round">edit</span></button>`:''}
    ${isMe?`<button class="act-btn danger" onclick="openDel(${msg.id})" title="Delete"><span class="material-icons-round">delete_outline</span></button>`:''}
  </div>`;

  const html=`<div class="msg-row${isMe?' me':''}" id="msg-${msg.id}">
    ${!isMe?`<div class="msg-av ${ac}">${msg.sender[0].toUpperCase()}</div>`:''}
    <div class="msg-body">
      ${!isMe?`<div class="msg-name">${esc(msg.sender)}</div>`:''}
      ${reply}
      <div class="bubble">${body}${edited}</div>
      <div class="msg-foot"><span class="msg-time">${fmtTime(msg.time)}</span>${receipt}</div>
      ${reacts}
    </div>
    ${acts}
  </div>`;

  const ex=document.getElementById("msg-"+msg.id);
  if(ex){ex.outerHTML=html;}
  else{
    box.insertAdjacentHTML("beforeend",html);
    box.scrollTop=box.scrollHeight;
    if(!isMe){
      document.getElementById("snd").play().catch(()=>{});
      // Update unread if not currently chatting with sender
      if(msg.sender !== selUser.toLowerCase()){
        unreadMap[msg.sender] = (unreadMap[msg.sender]||0) + 1;
        renderUsers(allUsers);
      }
    }
    lastMsgMap[msg.sender]={message:msg.message,time:msg.time};
    lastMsgMap[msg.receiver]={message:msg.message,time:msg.time};
  }
}

/* ── LOAD & POLL ── */
function loadMessages(){
  if(!selUser) return;
  const loadFor = selUser;
  document.getElementById("messagesBox").innerHTML="";
  lastId=0;
  fetch("api/messages.php?action=get&user="+encodeURIComponent(loadFor))
  .then(r=>r.json()).then(data=>{
    if(loadFor !== selUser) return; // user switched mid-load
    document.getElementById("messagesBox").innerHTML="";
    lastId=0;
    data.forEach(m=>{lastId=m.id;renderMsg(m);});
    const box=document.getElementById("messagesBox");
    box.scrollTop=box.scrollHeight;
  });
}

function poll(){
  if(!selUser){setTimeout(poll,1000);return;}
  const pollFor = selUser; // capture current user at time of request
  fetch(`api/messages.php?action=poll&last_id=${lastId}&user=${encodeURIComponent(pollFor)}`)
  .then(r=>r.json())
  .then(data=>{
    if(pollFor !== selUser){ setTimeout(poll,350); return; } // user switched mid-request, discard
    data.forEach(m=>{lastId=m.id;renderMsg(m);});
    setTimeout(poll,350);
  })
  .catch(()=>setTimeout(poll,2000));
}

/* ── SEND ── */
function sendMsg(){
  const inp=document.getElementById("msgInput");
  const txt=inp.value.trim();
  if(!txt||!selUser) return;
  fetch("api/messages.php",{method:"POST",body:new URLSearchParams({action:"send",message:txt,receiver:selUser,reply_to:replyId||""})});
  inp.value=""; cancelReply();
}
document.getElementById("msgInput").addEventListener("keydown",e=>{
  if(e.key==="Enter"&&!e.shiftKey){e.preventDefault();sendMsg();}
  fetch("api/users.php",{method:"POST",body:new URLSearchParams({action:"typing",state:"start"})});
  clearTimeout(typTimer);
  typTimer=setTimeout(()=>fetch("api/users.php",{method:"POST",body:new URLSearchParams({action:"typing",state:"stop"})}),2000);
});

/* ── REPLY ── */
function setReply(id,text,sender){
  replyId=id;
  document.getElementById("replyBar").classList.add("show");
  document.getElementById("rbAuthor").textContent="Replying to "+sender;
  document.getElementById("rbText").textContent=text;
  document.getElementById("msgInput").focus();
}
function cancelReply(){replyId=null;document.getElementById("replyBar").classList.remove("show");}

/* ── REACTIONS ── */
function showReactPicker(e,msgId){
  e.stopPropagation();
  document.querySelectorAll(".r-popup").forEach(p=>p.remove());
  const emojis=["👍","❤️","😂","😮","😢","🔥","👏","🎉","💯","🙏"];
  const pop=document.createElement("div");
  pop.className="r-popup";
  emojis.forEach(em=>{
    const s=document.createElement("span");
    s.textContent=em;
    s.onclick=()=>{addReact(msgId,em);pop.remove();};
    pop.appendChild(s);
  });
  const rect=e.currentTarget.getBoundingClientRect();
  const pw=emojis.length*40+24;
  let left=rect.left;
  if(left+pw>window.innerWidth-16) left=window.innerWidth-pw-16;
  if(left<8) left=8;
  pop.style.top=(rect.top-58)+"px";
  pop.style.left=left+"px";
  document.body.appendChild(pop);
  setTimeout(()=>document.addEventListener("click",()=>pop.remove(),{once:true}),10);
}
function addReact(id,emoji){
  fetch("api/messages.php",{method:"POST",body:new URLSearchParams({action:"react",message_id:id,emoji})})
  .then(()=>loadMessages());
}

/* ── PIN ── */
function pinMsg(id){
  if(!selUser) return;
  fetch("api/messages.php",{method:"POST",body:new URLSearchParams({action:"pin",message_id:id,receiver:selUser})})
  .then(()=>loadPinned());
}
function loadPinned(){
  if(!selUser) return;
  fetch("api/messages.php?action=getpinned&user="+encodeURIComponent(selUser))
  .then(r=>r.json()).then(pins=>{
    const list=document.getElementById("pinList");
    const btn=document.getElementById("pinBtn");
    if(!pins.length){
      list.innerHTML='<div style="font-size:12px;color:var(--text3);padding:4px 0">No pinned messages yet</div>';
      btn.classList.remove("active"); return;
    }
    btn.classList.add("active");
    list.innerHTML="";
    pins.forEach(p=>{
      const d=document.createElement("div");
      d.className="pin-item";
      d.innerHTML=`<div style="flex:1;min-width:0">
        <div class="pin-sender">${esc(p.sender)}</div>
        <div class="pin-text">${esc(p.message)}</div>
      </div>
      <button class="unpin-btn" onclick="pinMsg(${p.id})" title="Unpin"><span class="material-icons-round" style="font-size:16px">close</span></button>`;
      list.appendChild(d);
    });
  });
}
function togglePinPanel(){
  const p=document.getElementById("pinPanel");
  p.classList.toggle("show");
  if(p.classList.contains("show")) loadPinned();
}

/* ── EDIT / DELETE ── */
function openEdit(id,text){document.getElementById("editId").value=id;document.getElementById("editText").value=text;document.getElementById("editModal").classList.add("show");}
function doEdit(){
  const id=document.getElementById("editId").value;
  const msg=document.getElementById("editText").value.trim();
  if(!msg) return;
  fetch("api/messages.php",{method:"POST",body:new URLSearchParams({action:"edit",id,message:msg})})
  .then(()=>{closeModal("editModal");loadMessages();});
}
function openDel(id){document.getElementById("delId").value=id;document.getElementById("delModal").classList.add("show");}
function doDel(){
  const id=document.getElementById("delId").value;
  fetch("api/messages.php",{method:"POST",body:new URLSearchParams({action:"delete",id})})
  .then(()=>{closeModal("delModal");loadMessages();});
}
function closeModal(id){document.getElementById(id).classList.remove("show");}

/* ── TYPING ── */
function checkTyping(){
  if(!selUser) return;
  fetch("api/users.php?action=gettyping").then(r=>r.json()).then(data=>{
    const el=document.getElementById("typingArea");
    if(data.typing){
      el.innerHTML=`
        <div class="typing-bubble">
          <div class="t-dots"><span></span><span></span><span></span></div>
          <span class="typing-name">${data.typing} is typing</span>
        </div>`;
    } else {
      el.innerHTML="";
    }
  });
}

/* ── ONLINE ── */
function updateOnline(){
  fetch("api/users.php?action=online").then(r=>r.json()).then(online=>{
    // ✅ FIX 5: case insensitive online check
    const onlineLower=online.map(u=>u.toLowerCase());
    allUsers.forEach(u=>u.status=onlineLower.includes(u.username.toLowerCase())?"online":"offline");
    renderUsers(allUsers);
    if(selUser){
      const on=onlineLower.includes(selUser.toLowerCase());
      if(on){
        document.getElementById("hdrStatus").innerHTML=`<div class="hdr-online-dot"></div> Online`;
      } else {
        // Show last seen from allUsers
        const u = allUsers.find(u=>u.username.toLowerCase()===selUser.toLowerCase());
        let lastSeenStr = 'Offline';
        if(u && u.last_active){
          const d = new Date(u.last_active);
          lastSeenStr = 'Last seen ' + d.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
        }
        document.getElementById("hdrStatus").innerHTML=`<span class="lastseen">○ ${lastSeenStr}</span>`;
      }
    }
  });
}

/* ── FILE UPLOAD ── */
document.getElementById("fileInput").addEventListener("change",function(){
  if(!selUser){alert("Select a user first!");return;}
  const f=this.files[0]; if(!f) return;
  const fd=new FormData();
  fd.append("file",f); fd.append("receiver",selUser);
  fetch("api/media.php?action=upload",{method:"POST",body:fd}).then(()=>{loadMessages();this.value="";});
});

/* ── VOICE ── */
function startRec(){
  navigator.mediaDevices.getUserMedia({audio:true}).then(stream=>{
    mediaRec=new MediaRecorder(stream); audioChunks=[];
    mediaRec.ondataavailable=e=>audioChunks.push(e.data);
    mediaRec.start();
  });
}
function stopRec(){
  if(!mediaRec) return;
  mediaRec.stop();
  mediaRec.onstop=()=>{
    const blob=new Blob(audioChunks,{type:'audio/webm'});
    const fd=new FormData();
    fd.append("voice",blob); fd.append("receiver",selUser);
    fetch("api/media.php?action=voice",{method:"POST",body:fd}).then(()=>loadMessages());
  };
}

/* ── EMOJI PICKER ── */
const EMOJIS={
  "😊 Smileys":["😀","😃","😄","😁","😆","😅","😂","🤣","😊","😇","🙂","🙃","😉","😌","😍","🥰","😘","😗","😙","😚","😋","😛","😝","😜","🤪","🤨","🧐","🤓","😎","🥸","🤩","🥳","😏","😒","😞","😔","😟","😕","🙁","☹️","😣","😖","😫","😩","🥺","😢","😭","😤","😠","😡","🤬","🤯","😳","🥵","🥶","😱","😨","😰","😥","😓"],
  "👍 Gestures":["👍","👎","👊","✊","🤛","🤜","🤞","✌️","🤟","🤘","👌","🤌","🤏","👈","👉","👆","👇","☝️","👋","🤚","🖐","✋","🖖","💪","🦾","🙏","👏","🤲","🫶","❤️","🧡","💛","💚","💙","💜","🖤","🤍","🤎","💔","❣️","💕","💞","💓","💗","💖","💘","💝"],
  "😂 Fun":["🎉","🎊","🎈","🥳","🎁","🎀","🏆","🥇","⭐","🌟","✨","💫","🔥","💥","❄️","🌈","☀️","🌙","⚡","🌊","🍕","🍔","🍟","🍦","🎂","🍰","🧁","🍭","🥂","🍾","☕","🧋","🎮","🎯","🎸","🎵","🎶","💯","✅","❌","⚠️","💡","🔑","🚀","🛸","👑","💎","🌸","🦋","🐱","🐶"],
};

window.addEventListener("DOMContentLoaded",()=>{
  const btn=document.getElementById("emojiBtn");
  const box=document.getElementById("emojiPicker");
  let html=`<div style="width:320px;max-height:300px;overflow:hidden;border-radius:14px;background:#fff;font-family:'Instrument Sans',sans-serif;">`;
  html+=`<div style="display:flex;border-bottom:1px solid #e4e9f5;padding:8px 10px 0;gap:4px;overflow-x:auto;">`;
  Object.keys(EMOJIS).forEach((cat,i)=>{
    html+=`<button onclick="showEmojiCat(${i})" id="etab-${i}" style="background:${i===0?'#e8f0fe':'none'};border:none;border-radius:8px 8px 0 0;padding:6px 10px;cursor:pointer;font-size:16px;flex-shrink:0;">${cat.split(" ")[0]}</button>`;
  });
  html+=`</div>`;
  Object.entries(EMOJIS).forEach(([cat,emojis],i)=>{
    html+=`<div id="ecat-${i}" style="display:${i===0?'block':'none'};padding:10px;overflow-y:auto;max-height:230px;">`;
    html+=`<div style="font-size:10px;font-weight:700;color:#9ba3be;letter-spacing:.5px;margin-bottom:8px;text-transform:uppercase;">${cat.split(" ").slice(1).join(" ")}</div>`;
    html+=`<div style="display:flex;flex-wrap:wrap;gap:2px;">`;
    emojis.forEach(em=>{
      html+=`<span onclick="insertEmoji('${em}')" style="font-size:22px;padding:5px;border-radius:8px;cursor:pointer;" onmouseover="this.style.background='#f0f4ff'" onmouseout="this.style.background='none'">${em}</span>`;
    });
    html+=`</div></div>`;
  });
  html+=`</div>`;
  box.innerHTML=html;
  btn.onclick=(e)=>{e.stopPropagation();box.style.display=box.style.display==="block"?"none":"block";};
  document.addEventListener("click",e=>{if(!box.contains(e.target)&&e.target!==btn)box.style.display="none";});
});
function showEmojiCat(idx){
  Object.keys(EMOJIS).forEach((_,i)=>{
    document.getElementById("ecat-"+i).style.display=i===idx?"block":"none";
    document.getElementById("etab-"+i).style.background=i===idx?"#e8f0fe":"none";
  });
}
function insertEmoji(em){const inp=document.getElementById("msgInput");inp.value+=em;inp.focus();}

/* ── PROFILE ── */
function openProfile(){
  fetch("api/users.php?action=profile").then(r=>r.json()).then(data=>{
    document.getElementById("profileUsername").value = data.username;
    const wrap = document.getElementById("profileAvWrap");
    if(data.avatar){
      wrap.innerHTML = `<img src="uploads/${data.avatar}" class="profile-av">`;
    } else {
      wrap.innerHTML = `<div class="profile-av-letter">${data.username[0].toUpperCase()}</div>`;
    }
    document.getElementById("profileError").style.display="none";
    document.getElementById("profileModal").classList.add("show");
  });
}

document.addEventListener("DOMContentLoaded",()=>{
  const avatarInput = document.getElementById("avatarInput");
  if(avatarInput){
    avatarInput.addEventListener("change",function(){
      const file = this.files[0];
      if(!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        document.getElementById("profileAvWrap").innerHTML =
          `<img src="${e.target.result}" class="profile-av">`;
      };
      reader.readAsDataURL(file);
    });
  }
});

function saveProfile(){
  const username = document.getElementById("profileUsername").value.trim();
  const fileInput = document.getElementById("avatarInput");
  const errEl    = document.getElementById("profileError");
  if(!username){ errEl.textContent="Username cannot be empty"; errEl.style.display="block"; return; }
  const fd = new FormData();
  fd.append("username", username);
  if(fileInput.files[0]) fd.append("avatar", fileInput.files[0]);
  fetch("api/users.php?action=updateprofile", {method:"POST", body:fd})
  .then(r=>r.json()).then(data=>{
    if(data.error){ errEl.textContent=data.error; errEl.style.display="block"; return; }
    document.querySelector(".me-name").textContent = data.username;
    const meAv = document.getElementById("meAv");
    if(data.avatar){
      meAv.innerHTML = `<img src="uploads/${data.avatar}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;">`;
    } else {
      meAv.textContent = data.username[0].toUpperCase();
    }
    closeModal("profileModal");
    setTimeout(()=>location.reload(), 500);
  });
}

/* ── BOOT ── */
window.onload=()=>{
  loadUsers(); poll();
  fetch("api/users.php?action=heartbeat");
  setInterval(()=>fetch("api/users.php?action=heartbeat"),4000);
  setInterval(updateOnline,5000);
  setInterval(loadUsers,8000);
  setInterval(checkTyping,1500);
};


function exportChat(){
  if(!selUser) return;
  fetch("api/media.php?action=export&user="+encodeURIComponent(selUser))
  .then(r=>{
    if(!r.ok) throw new Error("Export failed");
    return r.blob();
  })
  .then(blob=>{
    const url = URL.createObjectURL(blob);
    const a   = document.createElement("a");
    a.href    = url;
    a.download= "chat_"+selUser+"_"+new Date().toISOString().slice(0,10)+".html";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  })
  .catch(err=>alert("Export failed: "+err.message));
}
</script>





</body>
</html>
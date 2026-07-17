<?php
session_start();
include "config.php";
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>LinkUp — Groups</title>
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
::-webkit-scrollbar{width:3px;}
::-webkit-scrollbar-thumb{background:#334155;border-radius:4px;}
body{display:flex;background:#0f172a;}

/* ICON SIDEBAR */
#sidebar{width:72px;min-width:72px;background:#1e293b;display:flex;flex-direction:column;align-items:center;padding:16px 0;gap:4px;border-right:1px solid rgba(255,255,255,.06);z-index:10;}
.icon-logo{width:40px;height:40px;border-radius:12px;overflow:hidden;margin-bottom:12px;}
.icon-logo img{width:100%;height:100%;object-fit:cover;}
.nav-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#64748b;cursor:pointer;transition:all .15s;position:relative;text-decoration:none;}
.nav-icon:hover{background:rgba(255,255,255,.08);color:#94a3b8;}
.nav-icon.active{background:rgba(99,102,241,.2);color:#818cf8;}
.nav-icon .material-icons-round{font-size:22px;}
.nav-icon .tooltip{position:absolute;left:56px;background:#1e293b;color:#e2e8f0;font-size:11px;font-weight:600;padding:4px 10px;border-radius:6px;white-space:nowrap;pointer-events:none;opacity:0;transition:opacity .15s;border:1px solid rgba(255,255,255,.08);z-index:100;}
.nav-icon:hover .tooltip{opacity:1;}
.nav-divider{width:32px;height:1px;background:rgba(255,255,255,.06);margin:6px 0;}

/* GROUP PANEL */
#group-panel{width:280px;min-width:280px;background:#1e293b;display:flex;flex-direction:column;border-right:1px solid rgba(255,255,255,.06);}
.gp-header{padding:20px 16px 12px;}
.gp-title-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.gp-title{font-size:18px;font-weight:700;color:#f1f5f9;}
.new-grp-btn{display:flex;align-items:center;gap:5px;background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.25);color:#818cf8;border-radius:9px;padding:6px 10px;cursor:pointer;font-size:12px;font-weight:600;transition:all .15s;}
.new-grp-btn:hover{background:rgba(99,102,241,.25);}
.new-grp-btn .material-icons-round{font-size:15px;}
.gp-search{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:8px 12px;transition:all .2s;}
.gp-search:focus-within{border-color:rgba(99,102,241,.5);background:rgba(99,102,241,.06);}
.gp-search .material-icons-round{font-size:16px;color:#475569;}
.gp-search input{flex:1;border:none;background:none;outline:none;font-size:13px;color:#e2e8f0;}
.gp-search input::placeholder{color:#475569;}
.sec-lbl{padding:8px 16px 4px;font-size:10px;font-weight:700;color:#475569;letter-spacing:1.2px;text-transform:uppercase;}

/* GROUP ITEMS */
#groupList{flex:1;overflow-y:auto;padding:2px 8px 8px;}
.group-item{padding:10px 10px;border-radius:12px;cursor:pointer;display:flex;align-items:center;gap:10px;transition:all .15s;margin-bottom:2px;border:1px solid transparent;}
.group-item:hover{background:rgba(255,255,255,.05);}
.group-item.active{background:rgba(99,102,241,.12);border-color:rgba(99,102,241,.2);}
.g-avatar{width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#6d28d9,#4338ca);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.g-info{flex:1;min-width:0;}
.g-name{font-size:13px;font-weight:600;color:#e2e8f0;margin-bottom:1px;}
.g-meta{font-size:11px;color:#475569;}
.group-item.active .g-name{color:#a5b4fc;}

/* ME PANEL */
.me-panel-bottom{padding:12px 14px;border-top:1px solid rgba(255,255,255,.06);display:flex;align-items:center;gap:10px;background:rgba(0,0,0,.2);}
.me-av-sm{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#22c55e);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff;cursor:pointer;flex-shrink:0;}
.me-username{font-size:13px;font-weight:600;color:#e2e8f0;}
.me-status-dot{font-size:11px;color:#22c55e;font-weight:500;display:flex;align-items:center;gap:3px;}
.me-status-dot::before{content:'';width:5px;height:5px;border-radius:50%;background:#22c55e;display:inline-block;}
.logout-lnk{display:flex;align-items:center;padding:6px;border-radius:8px;color:#475569;text-decoration:none;transition:all .15s;margin-left:auto;}
.logout-lnk:hover{background:rgba(239,68,68,.15);color:#f87171;}
.logout-lnk .material-icons-round{font-size:17px;}

/* CHAT AREA */
#chat-area{flex:1;display:flex;flex-direction:column;background:#0f172a;min-width:0;}

/* HEADER */
#chat-header{height:60px;padding:0 20px;display:flex;align-items:center;gap:12px;background:#1e293b;border-bottom:1px solid rgba(255,255,255,.06);flex-shrink:0;z-index:2;}
.hdr-avatar{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6d28d9,#4338ca);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.hdr-name{font-size:15px;font-weight:700;color:#f1f5f9;}
.hdr-sub{font-size:11px;color:#475569;margin-top:1px;}
.hdr-actions{display:flex;gap:3px;margin-left:auto;}
.hdr-btn{width:34px;height:34px;border-radius:9px;background:none;border:1px solid transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#475569;transition:all .15s;}
.hdr-btn:hover{background:rgba(255,255,255,.08);color:#94a3b8;}
.hdr-btn .material-icons-round{font-size:17px;}

/* EMPTY STATE */
.empty-state{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;}
.empty-icon{width:72px;height:72px;border-radius:20px;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.15);display:flex;align-items:center;justify-content:center;}
.empty-icon .material-icons-round{font-size:36px;color:#818cf8;opacity:.7;}
.empty-state h3{font-size:18px;font-weight:700;color:#334155;}
.empty-state p{font-size:13px;color:#475569;text-align:center;max-width:220px;line-height:1.6;}
.create-btn{display:flex;align-items:center;gap:6px;background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.25);color:#818cf8;border-radius:10px;padding:9px 18px;cursor:pointer;font-size:13px;font-weight:600;transition:all .15s;margin-top:4px;}
.create-btn:hover{background:rgba(99,102,241,.25);}
.create-btn .material-icons-round{font-size:17px;}

/* MESSAGES */
#messagesBox{flex:1;overflow-y:auto;padding:20px 24px;display:flex;flex-direction:column;gap:4px;scroll-behavior:smooth;background:radial-gradient(ellipse 60% 40% at 80% 10%,rgba(99,102,241,.04) 0%,transparent 60%),#0f172a;}

/* MESSAGE ROW */
.msg-row{display:flex;align-items:flex-end;gap:8px;padding:1px 0;position:relative;}
.msg-row.me{flex-direction:row-reverse;}
.msg-av{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;color:#fff;flex-shrink:0;}
.msg-body{max-width:66%;display:flex;flex-direction:column;}
.msg-row.me .msg-body{align-items:flex-end;}
.msg-name{font-size:10px;font-weight:600;color:#818cf8;margin-bottom:3px;padding:0 4px;letter-spacing:.3px;text-transform:uppercase;}
.bubble{padding:10px 14px;border-radius:16px 16px 16px 4px;font-size:13.5px;line-height:1.6;word-break:break-word;background:#1e293b;color:#e2e8f0;border:1px solid rgba(255,255,255,.06);animation:bubbleIn .2s ease;}
@keyframes bubbleIn{from{opacity:0;transform:scale(.93) translateY(8px);}to{opacity:1;transform:scale(1) translateY(0);}}
.msg-row.me .bubble{background:linear-gradient(135deg,#4f46e5,#4338ca);color:#fff;border-radius:16px 16px 4px 16px;border:none;box-shadow:0 4px 14px rgba(79,70,229,.3);}
.msg-time{font-size:10px;color:#475569;font-weight:500;margin-top:3px;padding:0 4px;}
.msg-row.me .msg-time{text-align:right;color:rgba(255,255,255,.4);}

/* INPUT */
.input-area{padding:12px 16px 14px;background:#1e293b;border-top:1px solid rgba(255,255,255,.06);position:relative;z-index:2;}
.input-wrap{display:flex;align-items:center;gap:4px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:28px;padding:5px 7px 5px 14px;transition:all .2s;}
.input-wrap:focus-within{border-color:rgba(99,102,241,.5);background:rgba(99,102,241,.05);box-shadow:0 0 0 3px rgba(99,102,241,.1);}
.input-wrap input{flex:1;border:none;background:none;outline:none;font-size:13.5px;color:#e2e8f0;}
.input-wrap input::placeholder{color:#334155;}
.send-btn{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#4338ca);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;transition:all .2s;box-shadow:0 3px 12px rgba(79,70,229,.4);}
.send-btn:hover{transform:scale(1.08);box-shadow:0 5px 18px rgba(79,70,229,.5);}
.send-btn:active{transform:scale(.96);}
.send-btn .material-icons-round{font-size:17px;}

/* MODALS */
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.65);backdrop-filter:blur(6px);z-index:200;display:none;align-items:center;justify-content:center;}
.modal-bg.show{display:flex;}
.modal{background:#1e293b;border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:26px;width:420px;box-shadow:0 20px 60px rgba(0,0,0,.5);animation:modalIn .2s ease;}
@keyframes modalIn{from{opacity:0;transform:scale(.93) translateY(12px);}to{opacity:1;transform:scale(1) translateY(0);}}
.modal-title{font-size:16px;font-weight:700;color:#f1f5f9;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
.modal-title .material-icons-round{font-size:19px;color:#818cf8;}
.modal input[type=text]{width:100%;border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 12px;font-size:13px;color:#e2e8f0;background:rgba(255,255,255,.05);outline:none;margin-bottom:12px;transition:all .2s;font-family:'Inter',sans-serif;}
.modal input[type=text]:focus{border-color:rgba(99,102,241,.5);box-shadow:0 0 0 3px rgba(99,102,241,.1);}
.modal-btns{display:flex;gap:8px;justify-content:flex-end;margin-top:14px;}
.btn-cancel{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:7px 16px;color:#94a3b8;cursor:pointer;font-size:13px;font-weight:600;}
.btn-cancel:hover{border-color:rgba(255,255,255,.2);}
.btn-ok{background:#4f46e5;border:none;border-radius:20px;padding:7px 18px;color:#fff;font-weight:600;cursor:pointer;font-size:13px;}
.btn-ok:hover{background:#4338ca;}
.member-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;cursor:pointer;transition:background .15s;}
.member-item:hover{background:rgba(255,255,255,.05);}
.member-item input{width:15px;height:15px;accent-color:#818cf8;}
.member-item label{font-size:13px;color:#e2e8f0;font-weight:500;cursor:pointer;}
.m-av{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff;flex-shrink:0;}

/* AVATAR COLORS */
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

<!-- ICON SIDEBAR -->
<div id="sidebar">
  <div class="icon-logo">
    <img src="data:image/png;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/4gHYSUNDX1BST0ZJTEUAAQEAAAHIAAAAAAQwAABtbnRyUkdCIFhZWiAH4AABAAEAAAAAAABhY3NwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQAA9tYAAQAAAADTLQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAlkZXNjAAAA8AAAACRyWFlaAAABFAAAABRnWFlaAAABKAAAABRiWFlaAAABPAAAABR3dHB0AAABUAAAABRyVFJDAAABZAAAAChnVFJDAAABZAAAAChiVFJDAAABZAAAAChjcHJ0AAABjAAAADxtbHVjAAAAAAAAAAEAAAAMZW5VUwAAAAgAAAAcAHMAUgBHAEJYWVogAAAAAAAAb6IAADj1AAADkFhZWiAAAAAAAABimQAAt4UAABjaWFlaIAAAAAAAACSgAAAPhAAAts9YWVogAAAAAAAA9tYAAQAAAADTLXBhcmEAAAAAAAQAAAACZmYAAPKnAAANWQAAE9AAAApbAAAAAAAAAABtbHVjAAAAAAAAAAEAAAAMZW5VUwAAACAAAAAcAEcAbwBvAGcAbABlACAASQBuAGMALgAgADIAMAAxADb/2wBDAAUDBAQEAwUEBAQFBQUGBwwIBwcHBw8LCwkMEQ8SEhEPERETFhwXExQaFRERGCEYGh0dHx8fExciJCIeJBweHx7/2wBDAQUFBQcGBw4ICA4eFBEUHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh4eHh7/wAARCAEAAQADASIAAhEBAxEB/8QAHAABAAICAwEAAAAAAAAAAAAAAAYHAQUCAwQI/8QAPxAAAQMDAQUFBgQEBgEFAAAAAQACAwQFEQYHEiExQVFhcYGhEyIjkbHBFDJCUmJy0eEVJDOCkvA1Q1NjosL/xAAcAQEAAgMBAQEAAAAAAAAAAAAABAYCBQcDAQj/xAA0EQACAgEBBQYFAwQDAQAAAAAAAQIDBBEFEiExQQZRYXGx0ROBocHwMpHhFBUiUhYjQvH/2gAMAwEAAhEDEQA/APjJERAF30tLPVO3YYy7tPQea99qtTpwJqkOZH0byLv6Bb+NjI2BjGta0cgBgL2hU3xZi5aGppbHE0A1Ehef2t4D5rYQ0VJF+SnjBHUjJ9V6EUhQiuSMG2zDQGjDQAOwBZRFkfAiIgCIiAIiIAiIgCIiAIiIAiIgCIiALBAIwQCD0KyiA6JqOllHxKeM9+7g+i19VY4X8aeR0Z7HcQtuixcIvmgm0RCro6ildiaMgdHDiD5rzqava17S17Q5p5gjIK0V1tBjBmpQXN6x8yPBR50tcUZqXeadEReJmFtbHbxO4VEw+G0+6P3H+i8NDTuqapkI/UeJ7B1Kl0bGxxtjYMNaMAdy9qobz1ZjJ6cDkiIpR5hERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAaG/W8MJq4R7pPvt7O9aZTZwDmlrgCCMEHqolcqY0lW+Lju82E9Qot0NHqjOL6G201T7sL6gji47rfAc/8AvctwvPbo/ZUEMeMEMBPieK9CkQWkUjB8WERFkAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgC1Wo6f2lIJwPejPHwP91tV1VUftqaWL9zSFjJarQJ6M7GgNaGjkBgLKIsgEREAREQBERAERem3UFbcZ/YUFJNUyftjYTjx6DzX2MXJ6Jas+NpLVnmRTq07NLrOGvuFXT0bTzY34j8eXAfNSWh2bafgANQ+sqnDGd6TcB8mj7rb0bCzbVru6efD+foa+zamNXw118ioEwexXnDovS8QIFngfk5+I5zvqVyfo/TDmlpslIMjGQCD5HKmLsxk6fqj9fYj/AN6p/wBX9PcopFc9Xs90zM3EdNUU5xjMU7vnh2VH7rswcMutl0B54jqWY/8As3+ig5excjEg7LGt1dddPXQ9obXxpc3p5lcIrEtmzCY4dc7myMdWU7N4/wDJ3D0UgpNn2moR8SCoqTjGZZz9G4VfysuGLN12JqS6aaeuhhbtrFremrfkvfQpvBRXlHo/TDGBgstK7A5u3iT4knisTaN0xK3dNnp2cc5jLmn5gqJ/dqu5/T3I/wDyCjX9L+nuUcit+t2daenDjB+LpXHONyXeA8nA/VRy67NLjDvPt1dBVN6MlHs3/PiPovevaNE+unmSats4lnDe08/zQgaL13O23C2TeyuFHNTP6e0bgHwPI+S8impqS1Rs4yUlrF6oIiL6ZBERAEREAREQBERAEREAREQBZjY+R7Y42ue9xDWtaMkk8gAuyjpqisqo6WlhfNPK7dYxo4uKubQ+kaWwU7aidrJ7k4e/LzEef0s7u/mVstnbNtzp6R4RXN/nUhZmbDFjq+L6IjOktnL5Ayr1AXRt4EUjD7x/nPTwHHvVj0NHS0NM2mo6eKnhbyZG3A/uu9FfMPZ9GHHStce/qyrZGXbkPWb+XQIiKaRgsE4QnC4niqx2g7S1bKXw4LesfTovF+3XwMJzUQTlERckztpZOfZ8TIm2/ovJdCO5NvichyWC3sWRyWV3bN2fjZ1Xw8iCkvTyfNEppPmcPFFyIyFxPBcl7Q9mLdlv4tb3q316rz9/Qjzhu8QiIqqeZ1VVPBV07qephjmhd+ZkjQ5p8iq91Xs7aQ+qsDsHmaR7uH+xx+h+asdF70ZFlD1gyVjZl2NLWt/LofOU8MsEz4J43xSxuLXseMFpHQhcFd+sdLUeoKUuwyGuY3EVRjs/S7tb6joqYuVFVW6tloq2F0M8Rw5p+o7QehVjxMyOQuHB9xccDaFeZHhwkuaPOiIpZsQiIgCIiAIiIAiIgCy1rnODWtLnOOAAOJPYsKfbJNPCqq3XyqjzDTu3acHk6Tq7/b9T3KVh4s8u5VQ6/Rd54ZF8aK3OXQlez3S0dit4qaqNpuU7fiOPOJp/QPv2nwUqRF0vHx68etV1rRIpl1srpuc+bCIo9q/Vdv09DuSfHrXtzHTtPHH7nHoPU9F9uvrog52PRI+V1TtkowWrN/LJHFG6SV7Y2NGXOc4AAd5K0MerrPU3SK222SW4VEhx8BmWNA5uLjgYHdlVBqHUF0vk2/cKkujByyFvCNngPuclWbsx0+LVaBXVMeK2saHHPNkfNrfPmfLsVI2v2unTB/08dO5vn+3/ANNhk4UMOnftesnySJeiIuX22zum7LHrJ8Wyvt6hEUH1pruC3OkoLRuVFY0lr5TxjiPUfxO9B6LKmmd0t2CPfHxrMie5WtWTocllV/ovaBHVGOgvrmQznDWVIGGPPQOH6T38vBWAv0BiZlOXXv1PX1XmTMjHsoluzQWCMrKL3srhbBwmtU+aPAj1bqq1W+7PttzdLQytALHyszHI08nBwzw8ccit1BNDUQtmglZLG8Za9jg4HzCj+0XT4vllc+Bma6lBfARzcP1M8+neAqjsd6udlqPbW6qfFkgvjPFj+5zf+lcj252aWHc1U+D4rX0+RsKdl15VW9TLSS5p8vz9z6ARRnR2r6K/sEDgKavDcuhJ4OxzLD1HdzHqpMqlZXKuW7JaM091M6ZuFi0YUd1xpqHUFtO41jK+FpMEp4Z/gPcfQ8e1SJF8rslXJSjzQptnTNTg9Gj5xmikhmfDNG6OSNxa9jhgtI4EFcVY21zT4aW3+lZgOIZVgdvJr/sfJVyrXj3q+tTRfcPKjlVKyPz8wiIvclBERAEREAREQHOmhlqKiOnhbvSyvDGDtJOAvoSy2+K1Wmmt8AAZBGG5H6j1PmclVLsnoPxmrWTubllHG6Y9zj7rfUn5K5lc+zOMo1yvfN8F5L+fQrm2rtZqpdOIRFgkAZJAA5k9FaDRmi1tqGHT1odP7r6uXLKaM9XfuPcOZ8h1VH1lTUVlVJVVUz5p5Xbz3uPElbbW96dfNQz1Qd/l2H2VOM8NwHgfPn5rSLne2NovMuai/wDCPL3/ADoW/Z2GsevV/qfP2N5oW0i8ampaaRm9Aw+1mHQsbxx5nA81eagGxmg9nba25Ob708ghYf4W8T6n0VgKibSu37t3oit7ayPi5Lj0jw9/zwCIvBqC5RWiz1NxlwRCzLWk433cmt8zha+MXJpI1MIuclGPNkS2n6pdQRmz26YtqpG5nkaeMTCPyjscfQeKqtdtXUTVdVLVVDy+WV5e9x6knJXUrZi48aIbq59S/YOHHEqUFz6vvYVm7LNVOmLbDcpi6QDFJI88XAf+mT1PZ3cOxVkuUUj4pWyxPLHscHNcOYI4graYObPDuVkPmu9GeVjRyK3CR9IotVpO7tvlhprgN0SOG7M1v6ZBwcPv5rarplVkbYKceT4lLnBwk4y5oKkdpVpFq1RN7JgbT1Q9vEByGfzDydn5hXcoPtjoPxGnYa9rcvpJhk9jH8D67q1G3sZX4jkucePv9DYbLu+HkJdHw9ip4JpYJ2TwSPjljcHMe04LSOoKunQWpGX+14mc0V8AAnaOG92PA7D6HyVJrZ6Xu0lkvdPcGZLGndlbn8zDwcPv4gLmWbiq+vhzXI3e0sFZVXD9S5e3zL9RcYpGSxtlieHseA5rhyIPEFclVijHRX0sNdQz0dQ3ehnYWPHcV8+3KkloLhUUU4+LBI6N3eQefnzX0Sqk2wUH4fUMNc1uGVcIye17OB9N1bXZVu7Y631N9sHI3bnU+T9V/BCkRFYC2hERAEREAREQFo7E6bdt9xrC3/UmZEDw5Nbk+rlYSh2yCNrNIb7c5kqpC7j2YH0CmK6TseG5hVrw1/fiUzaEt7Jm/H0C0G0GvdbtI100bt2SRghYe95x9MrfqBbapS2xUMOBiSqJJ7N1h/qvTadrqxLJrnp68DHCrVmRCL7yqFlFh3BpPcuZF1L00BTfhdHW2Mtw58PtXcubiXfcLerx2WJkNnooY87jKaMDJzw3QvYqdbLem33s5zfPftlLvbCr3bPXllHQ2xh/1XumkHc3g31J+SsJVBtelL9WiMgARUsYB7c7x+6l7NhvZC16cSfsatTy469NWQ5ERWYu4REQFjbFK8ie4Wtx91zW1DB2Ee676t+Ss1UpsrlMetqRoAPtI5WHu9wn7K61f+ztrsw0n/5bX3+5VNr1qORquq1+32C1eraX8bpi5U2CS+meWgY5gZHPvC2i4VEbZYJIn53Xsc04PQjC3FsFZXKD6rQ10JbslLuPm4HIz2rKYxwHIcEXKC+F07MK812kKZrzl9M51OfBvFvoR8lJ1XWxSUmmukGBgSRvz4hwx6KxVVM2G5fJL814lB2lWq8qcV36/vxCg+2Sm9pp6mqgMmCpAJ4cA5pH1AU4UY2oxtk0VWF2cxvje3j13wPuV8w5bt8H4nzZ89zKrfivrwKWREVsL+EREAREQBERAXFsgkY/R4Y05LKmUOHZnB+hUxVfbFKnetdxpM/6c7ZAMdHNxz/2qwV0nZE9/Crfhp+3Apm0I7uTNeIUC21ROdY6CYEbrKogjrxYcfRT1R3aNQG4aPrY2N3pIWidg72HJ9MrPalTtxLIru9OJjhTVeRCT7yjlh35SO4rKLmZdT6Fs8jJbRRSxnLH08Zae0boXrWj0HU/itH2yXOS2ARnhji0lv2W8VOtjuza7mc4vhuWyj3NhU/teiczV2+SMSUsZGOmMj7K4FXW2ihLoLfc2t4Mc6CQ+PvN+jlL2bNRyFr1NjsWxQy0n11RWiIisxdgiIgJRssidJrajcCB7Nkrzns3CPurrVX7FaAurK+5ub7sbBAw95O8fQD5q0FfuztThh6vq2/t9iqbXmpZGi6JL7/cLhM9scMkjzhrGlzj2ADJXNazVNT+D01cqnODHTPwcZ4kYHDxK3Vs1CDk+i1NbCO9JR7z5/zkkjkeIRYAwAOzgsrk5fSy9ikThT3WbI3S+JmOuQHH7qxVFdllCaPSMMj24fVPdOfA8G+g9VKlVM2anfJr804FC2nYrMucl36ftwCjG1CRjNFVoccF7o2t7zvg/YqTqEbY6n2Wm6enB4z1TenRoJ8uOF8xI718F4mGz472VWvFfTiVMiIrYdACIiAIiIAiIgJhsjr/AMJqsUznAMrInR8f3D3m/Q/NXGvnGjqJaSrhqoHFssLxIwg9Qcr6EtVbDcrbT18BBjnjDxjpnmPI5Hkrp2ZyVKqVL5rj8n/PqVvbVOlisXU9Sw5rXNLXNDmkYIPUdiyis5pCg9YWd9jv9RQkfCz7SA9sZ/L8uXktQrw17pxmoLTiINbXQAup3nr2sPcfQqkp4Zaed8E8b4pY3Fr2OGC0jmCFzna+z5Yd70X+L5e3yLhs/LWRXx/UufuWhsar/a2mrtznDep5faMHXdeOPqPVT1Ufs+uotOp6aWR+7TzfAmJPANdyJ8Dgq8FRdpVfDub6PiVnbWP8LJcukuPuFrdS2tl5sdVbnbodKz4bjya8cWn5/dbJFBjJxakuaNXCbhJSjzR85TxSQTyQTMLJI3Fj2nmCDghcFZu1LS7pw6+2+IulaP8ANRtGS4AfnHeOR7uPQqslbMbIjfBSRfsLLhlVKcfn4MLLWuc4Na0uc4gADmSeQWFY2yrSznyMv9wiIY3jRscPzH/3PAdO3n2LZYWHPLuVUPn4LvM8nIjj1uciaaMs/wDgenqehcG+3x7ScjrIefy4DyW5RF0yqqNUFXHkuBS7JuyTlLmwoVthr/w2mo6JrgH1kwaR/A33j67qmqpXahdhc9USRRP3oKMewZg8C7m8/Ph5LVbdyVRiSXWXD3+hO2XT8XIT6LiRZbDTtrmvN5p7dDw9q733ftYOLj8vsvBGx0j2sY1znuIDWtGSSeQAVzbPNNCxW4z1TB/iFQAZf/jb0Z9z3+C5lmZKor16vkb7aObHFqb/APT5fngSWCKOCCOCFgZFG0MY0dGgYA+S7ERVUojeoVT7Yq8T36noGuBbSw5cOxz+P0DVadXUQ0lLLVVDwyKJhe9x6ADJXz9dq6W5XOpr5s788heRnlnkPIYHktrsqresc+43uwcffudr5R9X/B5URFYC3BERAEREAREQBWJsh1AIpnWCqfhkri+lJ6O/Uzz5jvz2qu1yikfFKyWN5Y9jg5rgeII5FS8LLliXK2PT6oj5OPHIrcGfSKKN6D1LFqC2ASvY24QjE8f7v4wOw+h8lJF0ui+F9asreqZTLapVTcJLigoxrTR9FqBpqI3CmuDW4bMB7rwOQeOvjzHfyUnRfMjHryIOuxapiq2dUt6D0Z89Xqz3Gz1Jp7jSvhcThrjxY/8AldyKtjZvfxebKIJ3g1tIAyXPN7eTX/Y9471J6umpquB0FVBFPE7myRocD5FR+l0Zbbddo7laJqihlYcOjDt+N7TzaQ7iAe4qjbX7I22wf9O9e7Xg/b0NjlZleZTuWLSS5Pp+MkaIi5jZXOqbhNaNcGivBV9rTQLKl0lfYmtjmJLpKXOGvPUs/ae7ke5WCizovnTLegyRjZVuNPfrf8lcaL2fEFldqBnLDmUefV5//Pz7FZIAAAAAA4ABByWV37CwacOG5UvN9WTMjJsyJb02ERYKlTnGEXKT0SI5HtfX9thsb5Inj8bPmOmb2Hq7wA9cKmbVba+7Vf4egppamUn3sDg3vceQ8SrjumkqG73d1xu89RV4G7FAHbkcbezhxPbnK3VDR0lDTino6aKniHJkbQ0f381yXbvaWGXc/grWK4L3+ZsaNp1YlW7UtZPm+nuRrRWjKWx7lbVObU3HHB36IsjiG9p/i+WFLURU+22dst6b1Zp777L579j1YRFo9Zahp9P2t0xLX1UgIp4SeLj2n+EdfkvkISskox5sxqqlbNQgtWyLbXL+GRNsFK/334fVEdBzazz5nux2qtF2VU81VUyVNRI6SaVxe955uJ5ldateNQqK1BF9wsWOLSq18/MIiL3JYREQBERAEREAREQHottdVW6uiraKZ0M8Ry1w+h7QeoV1aM1TR6howMshrmD4tPnj/M3tb9Oqo1c6eaamnZPTyviljO8x7HYLT3FbPZu1LMGfDjF81914kHNwoZUePBrqfSCKutJ7RY5Ayl1ABHJyFUxvun+cDl4jh3BWDBNFUQtmglZLE8Za9jg5p8CFfcTOoy471T+XVFWyMWzHlpNHYiIpZHMEZXFc1gjKqnaHsxXtRfFqe7auvR+fv69MJw3jiiEEIuTZmBkYNvwsiDi/zk+vyI7TT4nIcllYHJC5d6y82jDq+LfJRXj9u/5EttLmDwXEnKHjzRcn7RdqLNp/9NP+Nf1l5+Hh+/hHnZvcEERFUTyCLhLIyKN0kj2sY0Zc5xwAO8nkoJqvaFTUwfS2MNqZuRqHD4bf5R+o+nivamiy6WkEScbFtyZbta1JHqzUdFp+iMkzhJUuHwacO9557T2N71St4uVZdrhJXV0pkmf5Bo6NA6Adi6q2qqK2qkqquZ800hy97zkn/vYulWLEw44615vvLjs/Z0MSOvOT6+wREU02QREQBERAEWAQQCDkHiFlAEREAREQBERAF7rReLpaJN+3V01Pk5LWnLXeLTwK8KLKE5QlvRejMZRjJaSWqLDtO0+pYGsultjm7ZKd24fHdOR6hSai2gaZqQN+rlpXHHCaEjHmMhUsi3NHaDMqWjal5r20NdbsnHnxS08i/INTaenBMd6oCAcHMwb9cLm/UNhYwuderfgDJxUNP0KoA8eawpi7T3acYL6kf+yV/wCzLxqtcaXp25N1ZMcZAhY55PpjKj902nUbMttttmnPHD53bjfkMn6Kr0Wvzds3ZkHXZGOnlr66ntDY+NH9Wr8/4LNtm06B+G3O2yRHq+nfvD/icH1K39JrfTFQP/JthOM4mjcz7YVJoq9mYv8AWT+JbJt+evrqYXbExrHqtV5P31L8j1FYZGB7bzQbpGRmdo9DxXGfUmn4WB0l6oACccJg76ZVCooX9or/ANmRv+PVa/rf0Lorde6Zps7ta+pcM8IInOz5nAUcum06Q7zLXbGs7JKh+T/xb/VV0i969mUQ5rXzJVWxMWvi035v20Njeb5drw7NxrpZm5yI84YPBo4LXIinRjGK0itDaQhGC3YrRBERZGYREQBERAEREB57fJ7Whhk55YM+I4L0LUaan36d9OTxYd4eB/v9Vt1jB6xTD4MIiLIBERAEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAF11Mgip5JT+hpK7FrNRT+zoxED70px5Dn9ljJ6LULizR2+pNLVsmHIHDh2jqpaxzXsD2nLXDIPaFCluLDcBGRSzH3SfcPYexR6Z6PRmcl1N+iIpRgEREAREQBERAEREAREQBERAEREAREQBERAEREAREQBERAERYQAkAEk4AUUutV+LrHSAncHus8Fsb9cBh1JCTnlIR9Fo1GunrwRnFdQiIvAzNzarvuAQ1biW/pk548VvWkOAc0gg8iDzUJXpo66opD8J/u9WniCvaF2nBmDj3EuRaqlvVPIAJmuid28wthDUQTD4U0b/BykKafIwaaO1ERZAIiIAiIgCIiAIiIAiIgCIiAIiIAiIgCIiAIuuWaGIZllYz+Zy8FVeqWPIiDpnd3AfNYuSXMJNmyJABJIAHatLdbuMGGjdx6yD7f1WurbhU1fCR+GfsbwH915F4Tu14IzUe8E5OSiIvAzP/Z" alt="LinkUp">
  </div>
  <a href="chat.php" class="nav-icon">
    <span class="material-icons-round">chat</span>
    <span class="tooltip">Chats</span>
  </a>
  <a href="group.php" class="nav-icon active">
    <span class="material-icons-round">group</span>
    <span class="tooltip">Groups</span>
  </a>
  <div class="nav-divider"></div>
  <a href="logout.php" class="nav-icon">
    <span class="material-icons-round">logout</span>
    <span class="tooltip">Sign out</span>
  </a>
</div>

<!-- GROUP PANEL -->
<div id="group-panel">
  <div class="gp-header">
    <div class="gp-title-row">
      <div class="gp-title">Groups</div>
      <button class="new-grp-btn" onclick="openNewGroup()">
        <span class="material-icons-round">add</span>New
      </button>
    </div>
    <div class="gp-search">
      <span class="material-icons-round">search</span>
      <input id="groupSearch" placeholder="Search groups...">
    </div>
  </div>
  <div class="sec-lbl">My Groups</div>
  <div id="groupList"></div>
  <div class="me-panel-bottom">
    <div class="me-av-sm"><?php echo strtoupper($username[0]); ?></div>
    <div style="flex:1;min-width:0;">
      <div class="me-username"><?php echo htmlspecialchars($username); ?></div>
      <div class="me-status-dot">Online</div>
    </div>
    <a href="logout.php" class="logout-lnk"><span class="material-icons-round">logout</span></a>
  </div>
</div>

<!-- CHAT AREA -->
<div id="chat-area">
  <div id="chat-header">
    <div class="hdr-avatar" id="hdrAv" style="display:none;">👥</div>
    <div style="flex:1;min-width:0;">
      <div class="hdr-name" id="hdrName" style="color:#475569;font-weight:500;font-size:14px;">Select a group</div>
      <div class="hdr-sub" id="hdrSub"></div>
    </div>
    <div class="hdr-actions">
      <button class="hdr-btn" id="addMemberBtn" style="display:none;" onclick="openAddMember()" title="Add Member">
        <span class="material-icons-round">person_add</span>
      </button>
    </div>
  </div>

  <div id="messagesBox">
    <div class="empty-state" id="emptyState">
      <div class="empty-icon"><span class="material-icons-round">group</span></div>
      <h3 style="color:#334155;">No group selected</h3>
      <p>Select a group or create a new one to start chatting</p>
      <button class="create-btn" onclick="openNewGroup()">
        <span class="material-icons-round">add</span>Create Group
      </button>
    </div>
  </div>

  <div id="inputArea" style="display:none;">
    <div class="input-area">
      <div class="input-wrap">
        <input id="msgInput" placeholder="Message the group...">
        <button class="send-btn" onclick="sendGroupMsg()">
          <span class="material-icons-round">send</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- NEW GROUP MODAL -->
<div class="modal-bg" id="newGroupModal">
  <div class="modal">
    <div class="modal-title"><span class="material-icons-round">group_add</span>Create New Group</div>
    <label style="font-size:11px;font-weight:600;color:#64748b;letter-spacing:.5px;text-transform:uppercase;margin-bottom:6px;display:block;">Group Name</label>
    <input type="text" id="groupName" placeholder="e.g. Project Team, Family...">
    <label style="font-size:11px;font-weight:600;color:#64748b;letter-spacing:.5px;text-transform:uppercase;margin-bottom:6px;display:block;">Add Members</label>
    <div id="memberList" style="max-height:220px;overflow-y:auto;margin-bottom:4px;border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:4px;"></div>
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal('newGroupModal')">Cancel</button>
      <button class="btn-ok" onclick="createGroup()">
        <span style="display:flex;align-items:center;gap:5px;"><span class="material-icons-round" style="font-size:15px;">add</span>Create Group</span>
      </button>
    </div>
  </div>
</div>

<input type="hidden" id="me" value="<?php echo htmlspecialchars($username); ?>">
<audio id="snd" src="sounds/message.mp3"></audio>

<script>
let selGroup=null, lastId=0, allUsers=[], allGroups=[];
const avClasses=['av-1','av-2','av-3','av-4','av-5','av-6','av-7','av-8'];
function avClass(n){let s=0;for(let c of(n||''))s+=c.charCodeAt(0);return avClasses[s%avClasses.length];}
function me(){return document.getElementById("me").value.trim();}
function esc(s){return String(s||"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");}
function fmtTime(t){return t?new Date(t).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'}):""}

/* ── LOAD GROUPS ── */
function loadGroups(){
  fetch("api/groups.php?action=list").then(r=>r.json()).then(groups=>{
    allGroups = groups;
    renderGroups(groups);
  });
}

function renderGroups(groups){
  const list = document.getElementById("groupList");
  const q    = document.getElementById("groupSearch").value.toLowerCase();
  list.innerHTML = "";

  const filtered = groups.filter(g => !q || g.name.toLowerCase().includes(q));

  if(!filtered.length){
    list.innerHTML = `<div style="text-align:center;padding:30px 16px;color:#475569;font-size:13px;">
      ${q ? 'No groups found' : 'No groups yet.<br>Create one to get started!'}
    </div>`;
    return;
  }

  filtered.forEach((g,i)=>{
    const div = document.createElement("div");
    div.className = "group-item" + (selGroup===g.id?" active":"");
    div.style.animationDelay = (i*0.04)+"s";
    div.innerHTML = `
      <div class="g-avatar">👥</div>
      <div class="g-info">
        <div class="g-name">${esc(g.name)}</div>
        <div class="g-meta">${g.member_count} members</div>
      </div>`;
    div.onclick = ()=>selectGroup(g.id, g.name, g.member_count);
    list.appendChild(div);
  });
}

document.getElementById("groupSearch").addEventListener("input",()=>renderGroups(allGroups));

/* ── SELECT GROUP ── */
function selectGroup(id, name, members){
  selGroup=id; lastId=0;
  document.querySelectorAll(".group-item").forEach(d=>d.classList.remove("active"));
  event.currentTarget.classList.add("active");

  const ha = document.getElementById("hdrAv");
  ha.style.display="flex";
  document.getElementById("hdrName").textContent = name;
  document.getElementById("hdrName").style.color = "#f1f5f9";
  document.getElementById("hdrName").style.fontWeight = "700";
  document.getElementById("hdrSub").textContent = members+" members";
  document.getElementById("emptyState").style.display="none";
  document.getElementById("inputArea").style.display="block";
  document.getElementById("addMemberBtn").style.display="flex";
  document.getElementById("messagesBox").innerHTML="";
  loadGroupMessages();
}

/* ── LOAD GROUP MESSAGES ── */
function loadGroupMessages(){
  if(!selGroup) return;
  fetch("api/groups.php?action=messages&group_id="+selGroup)
  .then(r=>r.json()).then(data=>{
    document.getElementById("messagesBox").innerHTML="";
    lastId=0;
    data.forEach(m=>{lastId=m.id;renderMsg(m);});
  });
}

/* ── POLL ── */
function pollGroup(){
  if(!selGroup){setTimeout(pollGroup,1000);return;}
  fetch(`api/groups.php?action=messages&group_id=${selGroup}&last_id=${lastId}`)
  .then(r=>r.json())
  .then(data=>{
    data.forEach(m=>{lastId=m.id;renderMsg(m);});
    setTimeout(pollGroup,500);
  }).catch(()=>setTimeout(pollGroup,2000));
}

/* ── RENDER MESSAGE ── */
function renderMsg(msg){
  const box = document.getElementById("messagesBox");
  if(document.getElementById("msg-"+msg.id)) return;
  const isMe = msg.sender.toLowerCase()===me().toLowerCase();
  const ac = avClass(msg.sender);

  const html=`<div class="msg-row${isMe?' me':''}" id="msg-${msg.id}">
    ${!isMe?`<div class="msg-av ${ac}">${msg.sender[0].toUpperCase()}</div>`:''}
    <div class="msg-body">
      ${!isMe?`<div class="msg-name">${esc(msg.sender)}</div>`:''}
      <div class="bubble">${esc(msg.message)}</div>
      <div class="msg-time">${fmtTime(msg.time)}</div>
    </div>
  </div>`;

  box.insertAdjacentHTML("beforeend",html);
  box.scrollTop = box.scrollHeight;
  if(!isMe) document.getElementById("snd").play().catch(()=>{});
}

/* ── SEND ── */
function sendGroupMsg(){
  const inp=document.getElementById("msgInput");
  const txt=inp.value.trim();
  if(!txt||!selGroup) return;
  fetch("api/groups.php",{method:"POST",body:new URLSearchParams({action:"send",group_id:selGroup,message:txt})});
  inp.value="";
}
document.addEventListener("DOMContentLoaded",()=>{
  document.getElementById("msgInput").addEventListener("keydown",e=>{
    if(e.key==="Enter"&&!e.shiftKey){e.preventDefault();sendGroupMsg();}
  });
});

/* ── NEW GROUP ── */
function openNewGroup(){
  fetch("api/users.php?action=list").then(r=>r.json()).then(users=>{
    allUsers=users;
    const list=document.getElementById("memberList");
    list.innerHTML="";
    users.forEach(u=>{
      if(u.username.toLowerCase()===me().toLowerCase()) return;
      const ac=avClass(u.username);
      const div=document.createElement("div");
      div.className="member-item";
      div.innerHTML=`
        <input type="checkbox" value="${esc(u.username)}" id="m-${esc(u.username)}">
        <div class="m-av ${ac}">${u.username[0].toUpperCase()}</div>
        <label for="m-${esc(u.username)}">${esc(u.username)}</label>`;
      list.appendChild(div);
    });
  });
  document.getElementById("groupName").value="";
  document.getElementById("newGroupModal").classList.add("show");
}

function createGroup(){
  const name=document.getElementById("groupName").value.trim();
  if(!name){alert("Enter a group name!");return;}
  const checks=[...document.querySelectorAll("#memberList input:checked")];
  if(!checks.length){alert("Select at least one member!");return;}
  const members=checks.map(c=>c.value);
  fetch("api/groups.php",{method:"POST",body:new URLSearchParams({action:"create",name,members:JSON.stringify(members)})})
  .then(r=>r.json()).then(data=>{
    if(data.success){closeModal("newGroupModal");loadGroups();}
  });
}

function closeModal(id){document.getElementById(id).classList.remove("show");}

/* ── BOOT ── */
window.onload=()=>{
  loadGroups();
  pollGroup();
  fetch("api/users.php?action=heartbeat");
  setInterval(()=>fetch("api/users.php?action=heartbeat"),5000);
  setInterval(loadGroups,8000);
};
</script>

<style id="icon-override">
/* ─── MATERIAL ICONS OVERRIDE ─── */
/* Hide raw text when font fails to load */
.material-icons-round {
  font-family: 'Material Icons Round', sans-serif !important;
  font-size: inherit;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  white-space: nowrap;
  direction: ltr;
  -webkit-font-smoothing: antialiased;
  font-feature-settings: 'liga';
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Fallback: when font is not loaded, replace text with emoji */
.material-icons-round:not(.font-loaded) {
  font-size: 0 !important; /* hide text */
  width: 1.2em;
  height: 1.2em;
  position: relative;
}
.material-icons-round:not(.font-loaded)::before {
  font-size: 18px;
  display: block;
}

/* Icon mappings via content */
.material-icons-round:not(.font-loaded)[data-icon="chat"]::before,
.material-icons-round:not(.font-loaded):empty::before { content: ''; }

/* Individual icon text replacements */
</style>
<script>
(function(){
  /* Test if Material Icons font loaded */
  var span = document.createElement('span');
  span.className = 'material-icons-round';
  span.style.cssText = 'position:absolute;top:-9999px;font-size:24px;';
  span.textContent = 'home';
  document.body ? document.body.appendChild(span) : document.addEventListener('DOMContentLoaded', function(){ document.body.appendChild(span); });

  function check(){
    var w = span.getBoundingClientRect().width;
    if(w > 0 && w < 30){
      /* Font loaded! Mark all icons */
      document.querySelectorAll('.material-icons-round').forEach(function(el){ el.classList.add('font-loaded'); });
    } else {
      /* Font NOT loaded - apply emoji fallbacks */
      applyFallbacks();
    }
    try { span.parentNode.removeChild(span); } catch(e){}
  }

  var iconMap = {
    'chat': '💬', 'group': '👥', 'search': '🔍', 'logout': '🚪',
    'account_circle': '👤', 'send': '➤', 'attach_file': '📎',
    'mic': '🎤', 'sentiment_satisfied_alt': '😊', 'download': '⬇',
    'push_pin': '📌', 'block': '🚫', 'close': '✕', 'reply': '↩',
    'edit': '✏', 'delete_outline': '🗑', 'forward': '↪',
    'add_reaction': '😄', 'more_vert': '⋮', 'lock': '🔒',
    'bolt': '⚡', 'verified': '✓', 'login': '→', 'person_add': '➕',
    'person_outline': '👤', 'lock_outline': '🔒', 'visibility': '👁',
    'visibility_off': '🙈', 'error_outline': '⚠', 'check_circle_outline': '✅',
    'chat_bubble_outline': '💬', 'chat_bubble': '💬', 'done': '✓',
    'done_all': '✓✓', 'add': '＋', 'arrow_forward': '→',
    'auto_stories': '📖', 'person': '👤', 'group_add': '👥',
    'radio_button_unchecked': '○', 'check_circle': '●',
    'keyboard_backspace': '←', 'menu': '☰', 'notifications': '🔔',
    'call': '📞', 'video_call': '🎥', 'info': 'ℹ', 'star': '★',
    'favorite': '♥', 'share': '↗', 'content_copy': '⎘',
    'file_download': '⬇', 'image': '🖼', 'audiotrack': '🎵'
  };

  function applyFallbacks(){
    document.querySelectorAll('.material-icons-round').forEach(function(el){
      var txt = el.textContent.trim();
      if(iconMap[txt]){
        el.setAttribute('data-orig', txt);
        el.textContent = iconMap[txt];
        el.style.fontFamily = 'inherit';
        el.style.fontSize = '16px';
        el.style.fontStyle = 'normal';
        el.classList.add('icon-fallback');
      }
    });
    /* Watch for dynamically added icons */
    var obs = new MutationObserver(function(muts){
      muts.forEach(function(m){
        m.addedNodes.forEach(function(node){
          if(node.nodeType===1){
            var icons = node.querySelectorAll ? node.querySelectorAll('.material-icons-round') : [];
            if(node.classList && node.classList.contains('material-icons-round')) icons = [node];
            icons.forEach(function(el){
              var txt = el.textContent.trim();
              if(iconMap[txt] && !el.classList.contains('icon-fallback')){
                el.setAttribute('data-orig', txt);
                el.textContent = iconMap[txt];
                el.style.fontFamily = 'inherit';
                el.style.fontSize = '16px';
                el.style.fontStyle = 'normal';
                el.classList.add('icon-fallback');
              }
            });
          }
        });
      });
    });
    obs.observe(document.body, {childList:true, subtree:true});
  }

  /* Check after 800ms - enough time for font to load */
  setTimeout(check, 800);
})();
</script>

</body>
</html>
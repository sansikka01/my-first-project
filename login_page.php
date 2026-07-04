<?php
session_start();
if (isset($_SESSION['admin'])) { header("Location: dashboard.php"); exit(); }
if (isset($_SESSION['user']))  { header("Location: home.php");      exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Natural Flowers & Photo Frames</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family:'Poppins',sans-serif; min-height:100vh;
    display:flex; align-items:center; justify-content:center;
    background:#0f0c29; overflow-x:hidden;
}
.bg {
    position:fixed; inset:0;
    background:linear-gradient(135deg,#1a0533 0%,#0d1f3c 30%,#0b3d2e 60%,#1a0533 100%);
    background-size:400% 400%; animation:bgShift 12s ease infinite; z-index:0;
}
@keyframes bgShift { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
.petal {
    position:fixed; border-radius:50%; pointer-events:none; z-index:0;
    animation:floatUp linear infinite;
}
@keyframes floatUp {
    0%{transform:translateY(110vh) rotate(0deg);opacity:0}
    10%{opacity:0.13} 90%{opacity:0.07}
    100%{transform:translateY(-10vh) rotate(720deg);opacity:0}
}
.card-wrap {
    position:relative; z-index:10; width:100%;
    max-width:440px; padding:20px;
    animation:slideUp 0.65s cubic-bezier(0.23,1,0.32,1) both;
}
@keyframes slideUp { from{opacity:0;transform:translateY(36px)} to{opacity:1;transform:translateY(0)} }
.top-logo { text-align:center; margin-bottom:24px; }
.logo-ring {
    display:inline-flex; align-items:center; justify-content:center;
    width:70px; height:70px; border-radius:50%;
    background:linear-gradient(135deg,#ff6b9d,#c44569);
    box-shadow:0 0 32px rgba(255,107,157,0.55); font-size:30px;
    margin-bottom:12px; animation:pulse 3s ease-in-out infinite;
}
@keyframes pulse {
    0%,100%{box-shadow:0 0 32px rgba(255,107,157,0.55)}
    50%{box-shadow:0 0 50px rgba(255,107,157,0.75)}
}
.top-logo h2{font-size:19px;font-weight:700;color:#fff;}
.top-logo p {font-size:12px;color:rgba(255,255,255,0.38);margin-top:3px;}
.glass-card {
    background:rgba(255,255,255,0.07);
    backdrop-filter:blur(26px);
    border:1px solid rgba(255,255,255,0.14);
    border-radius:28px; padding:38px 44px 34px;
    box-shadow:0 28px 64px rgba(0,0,0,0.50),inset 0 1px 0 rgba(255,255,255,0.12);
}
.card-title{font-size:26px;font-weight:800;color:#fff;margin-bottom:4px;}
.card-sub  {font-size:13px;color:rgba(255,255,255,0.42);margin-bottom:28px;}
.alert {
    display:flex;align-items:center;gap:10px;
    padding:11px 14px;border-radius:11px;font-size:13px;margin-bottom:18px;
}
.alert-error{
    background:rgba(220,53,69,0.18);border:1px solid rgba(220,53,69,0.38);
    color:#ff8fa3; animation:shake 0.4s ease;
}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-5px)}40%{transform:translateX(5px)}60%{transform:translateX(-3px)}80%{transform:translateX(3px)}}
.field{margin-bottom:18px;}
.field label{
    display:block;font-size:11.5px;font-weight:600;
    color:rgba(255,255,255,0.55);margin-bottom:7px;
    letter-spacing:0.6px;text-transform:uppercase;
}
.input-wrap{position:relative;}
.input-wrap .fi{
    position:absolute;left:15px;top:50%;transform:translateY(-50%);
    font-size:16px;opacity:0.45;pointer-events:none;
}
.input-wrap input{
    width:100%;padding:14px 44px;
    background:rgba(255,255,255,0.08);
    border:1.5px solid rgba(255,255,255,0.12);
    border-radius:13px;font-size:15px;color:#fff;
    font-family:'Poppins',sans-serif;outline:none;
    transition:border-color 0.22s,background 0.22s,box-shadow 0.22s;
}
.input-wrap input::placeholder{color:rgba(255,255,255,0.26);}
.input-wrap input:focus{
    border-color:#ff6b9d;background:rgba(255,107,157,0.09);
    box-shadow:0 0 0 4px rgba(255,107,157,0.14);
}
.eye{
    position:absolute;right:14px;top:50%;transform:translateY(-50%);
    background:none;border:none;cursor:pointer;font-size:16px;
    opacity:0.40;color:white;padding:0;line-height:1;transition:opacity 0.2s;
}
.eye:hover{opacity:1;}
.btn-signin{
    width:100%;padding:16px;border:none;border-radius:13px;
    background:linear-gradient(135deg,#ff6b9d 0%,#c44569 100%);
    color:#fff;font-size:16px;font-weight:700;font-family:'Poppins',sans-serif;
    cursor:pointer;position:relative;overflow:hidden;
    transition:transform 0.15s,box-shadow 0.2s;
    box-shadow:0 8px 25px rgba(196,69,105,0.50);margin-bottom:22px;
}
.btn-signin::after{
    content:'';position:absolute;inset:0;
    background:linear-gradient(135deg,rgba(255,255,255,0.16) 0%,transparent 55%);
    pointer-events:none;
}
.btn-signin:hover{transform:translateY(-2px);box-shadow:0 14px 36px rgba(196,69,105,0.60);}
.btn-signin .sp{
    display:none;width:18px;height:18px;
    border:2.5px solid rgba(255,255,255,0.30);border-top-color:white;
    border-radius:50%;animation:spin 0.7s linear infinite;margin:0 auto;
}
@keyframes spin{to{transform:rotate(360deg)}}
.reg-link{text-align:center;font-size:13.5px;color:rgba(255,255,255,0.40);}
.reg-link a{color:#ff6b9d;font-weight:700;text-decoration:none;}
.reg-link a:hover{color:#ff9cbf;}
.tagline{display:flex;justify-content:center;gap:20px;margin-top:20px;flex-wrap:wrap;}
.tagline span{font-size:11.5px;color:rgba(255,255,255,0.26);}
@media(max-width:520px){.glass-card{padding:28px 22px 24px;}.card-wrap{padding:14px;}}
</style>
</head>
<body>
<div class="bg"></div>
<script>
(function(){
    const colors=['#ff6b9d','#c44569','#a8e063','#56ab2f','#f7971e','#ffd200'];
    const sizes=[18,28,40,55,72,95];
    for(let i=0;i<20;i++){
        const d=document.createElement('div');
        d.className='petal';
        const sz=sizes[Math.floor(Math.random()*sizes.length)];
        d.style.cssText=`width:${sz}px;height:${sz}px;left:${Math.random()*100}vw;background:${colors[Math.floor(Math.random()*colors.length)]};animation-duration:${9+Math.random()*13}s;animation-delay:${Math.random()*12}s;`;
        document.body.appendChild(d);
    }
})();
</script>

<div class="card-wrap">
    <div class="top-logo">
        <div class="logo-ring">🌸</div>
        <h2>Natural Flowers & Frames</h2>
        <p>Wildlife Photo Frames · Fresh Bouquets</p>
    </div>

    <div class="glass-card">
        <h1 class="card-title">Welcome back 👋</h1>
        <p class="card-sub">Sign in to your account</p>

        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <span>⚠️</span>
            <span><?php
                $e=$_GET['error'];
                if($e==='notfound')      echo 'No account found. Please register first.';
                elseif($e==='wrongpass') echo 'Incorrect password. Please try again.';
                elseif($e==='empty')     echo 'Please enter username and password.';
                else echo 'Login failed. Please try again.';
            ?></span>
        </div>
        <?php endif; ?>

        <form action="login.php" method="POST" id="loginForm" autocomplete="off">
            <input type="text"     style="display:none" aria-hidden="true">
            <input type="password" style="display:none" aria-hidden="true">

            <div class="field">
                <label>Username</label>
                <div class="input-wrap">
                    <span class="fi">👤</span>
                    <input type="text" name="email" id="lUser"
                           placeholder="Enter your username"
                           autocomplete="off" spellcheck="false"
                           required autofocus>
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="fi">🔒</span>
                    <input type="password" name="password" id="lPass"
                           placeholder="Enter your password"
                           autocomplete="new-password" required>
                    <button type="button" class="eye" onclick="togglePwd()">👁</button>
                </div>
            </div>

            <button type="submit" class="btn-signin" id="loginBtn">
                <span id="loginTxt">Sign In →</span>
                <div class="sp" id="loginSp"></div>
            </button>
        </form>

        <div class="reg-link">
            New customer?
            <a href="index.php">Register here</a>
        </div>
    </div>

    <div class="tagline">
        <span>🚚 Fast Delivery</span>
        <span>🌿 100% Natural</span>
        <span>🖼 Premium Frames</span>
        <span>🔒 Secure</span>
    </div>
</div>

<script>
function togglePwd() {
    const inp=document.getElementById('lPass');
    const btn=document.querySelector('.eye');
    inp.type = inp.type==='password' ? 'text' : 'password';
    btn.textContent = inp.type==='password' ? '👁' : '🙈';
}
document.getElementById('loginForm').addEventListener('submit',function(){
    // Clear any autofilled values that shouldn't be there
    const u=document.getElementById('lUser');
    const p=document.getElementById('lPass');
    if(!u.value.trim()){ u.focus(); return false; }
    document.getElementById('loginTxt').style.display='none';
    document.getElementById('loginSp').style.display='block';
    document.getElementById('loginBtn').disabled=true;
});
// Clear fields on load to prevent browser autofill
window.addEventListener('load',function(){
    setTimeout(function(){
        document.getElementById('lUser').value='';
        document.getElementById('lPass').value='';
    },80);
});
</script>
</body>
</html>

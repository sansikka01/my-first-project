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
<title>Register — Natural Flowers & Photo Frames</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow-x: hidden;
    background: #0f0c29;
}

/* ── Animated background ── */
.bg {
    position: fixed; inset: 0;
    background: linear-gradient(135deg,
        #1a0533 0%, #0d1f3c 30%, #0b3d2e 60%, #1a0533 100%);
    background-size: 400% 400%;
    animation: bgShift 12s ease infinite;
    z-index: 0;
}
@keyframes bgShift {
    0%   { background-position: 0%   50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0%   50%; }
}

/* ── Floating petals ── */
.petal {
    position: fixed; border-radius: 50%;
    pointer-events: none; z-index: 0;
    animation: floatUp linear infinite;
}
@keyframes floatUp {
    0%   { transform: translateY(110vh) rotate(0deg);   opacity: 0; }
    10%  { opacity: 0.13; }
    90%  { opacity: 0.07; }
    100% { transform: translateY(-10vh) rotate(720deg); opacity: 0; }
}

/* ── Card wrapper ── */
.card-wrap {
    position: relative; z-index: 10;
    width: 100%; max-width: 460px;
    padding: 20px;
    animation: slideUp 0.65s cubic-bezier(0.23,1,0.32,1) both;
}
@keyframes slideUp {
    from { opacity:0; transform:translateY(36px); }
    to   { opacity:1; transform:translateY(0); }
}

/* ── Logo ── */
.top-logo { text-align:center; margin-bottom:24px; }
.logo-ring {
    display: inline-flex; align-items:center; justify-content:center;
    width:72px; height:72px; border-radius:50%;
    background: linear-gradient(135deg, #ff6b9d, #c44569);
    box-shadow: 0 0 32px rgba(255,107,157,0.55), 0 0 64px rgba(255,107,157,0.20);
    font-size: 32px; margin-bottom:12px;
    animation: pulse 3s ease-in-out infinite;
}
@keyframes pulse {
    0%,100% { box-shadow: 0 0 32px rgba(255,107,157,0.55), 0 0 64px rgba(255,107,157,0.20); }
    50%      { box-shadow: 0 0 50px rgba(255,107,157,0.75), 0 0 90px rgba(255,107,157,0.30); }
}
.top-logo h2 { font-size:20px; font-weight:700; color:#fff; }
.top-logo p  { font-size:12.5px; color:rgba(255,255,255,0.40); margin-top:4px; }

/* ── Glass card ── */
.glass-card {
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(26px);
    -webkit-backdrop-filter: blur(26px);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 28px;
    padding: 38px 44px 34px;
    box-shadow: 0 28px 64px rgba(0,0,0,0.50),
                inset 0 1px 0 rgba(255,255,255,0.12);
}

/* ── Card header ── */
.card-title {
    font-size:26px; font-weight:800; color:#fff;
    margin-bottom:4px; letter-spacing:-0.3px;
}
.card-sub {
    font-size:13px; color:rgba(255,255,255,0.42);
    margin-bottom:28px;
}

/* ── Alert ── */
.alert {
    display:flex; align-items:center; gap:10px;
    padding:11px 14px; border-radius:11px;
    font-size:13px; margin-bottom:18px;
}
.alert-error {
    background:rgba(220,53,69,0.18);
    border:1px solid rgba(220,53,69,0.38);
    color:#ff8fa3;
    animation: shake 0.4s ease;
}
@keyframes shake {
    0%,100%{transform:translateX(0)}
    20%{transform:translateX(-5px)}
    40%{transform:translateX(5px)}
    60%{transform:translateX(-3px)}
    80%{transform:translateX(3px)}
}

/* ── Fields ── */
.field { margin-bottom:18px; }
.field label {
    display:block; font-size:11.5px; font-weight:600;
    color:rgba(255,255,255,0.55); margin-bottom:7px;
    letter-spacing:0.6px; text-transform:uppercase;
}
.input-wrap { position:relative; }
.input-wrap .fi {
    position:absolute; left:15px; top:50%;
    transform:translateY(-50%);
    font-size:16px; opacity:0.45; pointer-events:none;
}
.input-wrap input {
    width:100%; padding:14px 44px;
    background:rgba(255,255,255,0.08);
    border:1.5px solid rgba(255,255,255,0.12);
    border-radius:13px; font-size:15px; color:#fff;
    font-family:'Poppins',sans-serif; outline:none;
    transition:border-color 0.22s, background 0.22s, box-shadow 0.22s;
}
.input-wrap input::placeholder { color:rgba(255,255,255,0.26); }
.input-wrap input:focus {
    border-color:#ff6b9d;
    background:rgba(255,107,157,0.09);
    box-shadow:0 0 0 4px rgba(255,107,157,0.14);
}
.eye {
    position:absolute; right:14px; top:50%;
    transform:translateY(-50%);
    background:none; border:none; cursor:pointer;
    font-size:16px; opacity:0.40; color:white;
    padding:0; line-height:1; transition:opacity 0.2s;
}
.eye:hover { opacity:1; }

/* ── Password strength ── */
.strength-wrap {
    height:4px; background:rgba(255,255,255,0.10);
    border-radius:4px; margin:-10px 0 6px; overflow:hidden;
}
.strength-bar { height:100%; width:0; border-radius:4px; transition:width 0.3s, background 0.3s; }
.strength-hint {
    font-size:11px; color:rgba(255,255,255,0.32);
    margin-bottom:16px; display:flex; justify-content:space-between;
}

/* ── Match msg ── */
.match-msg { font-size:12px; margin:-10px 0 14px; min-height:16px; }

/* ── Submit button ── */
.btn-register {
    width:100%; padding:16px; border:none;
    border-radius:13px;
    background:linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
    color:#fff; font-size:16px; font-weight:700;
    font-family:'Poppins',sans-serif;
    cursor:pointer; position:relative; overflow:hidden;
    transition:transform 0.15s, box-shadow 0.2s;
    box-shadow:0 8px 25px rgba(196,69,105,0.50);
    margin-bottom:22px;
}
.btn-register::after {
    content:''; position:absolute; inset:0;
    background:linear-gradient(135deg,rgba(255,255,255,0.16) 0%,transparent 55%);
    pointer-events:none;
}
.btn-register:hover { transform:translateY(-2px); box-shadow:0 14px 36px rgba(196,69,105,0.60); }
.btn-register:active { transform:translateY(0); }
.btn-register .sp {
    display:none; width:18px; height:18px;
    border:2.5px solid rgba(255,255,255,0.30);
    border-top-color:white; border-radius:50%;
    animation:spin 0.7s linear infinite; margin:0 auto;
}
@keyframes spin { to { transform:rotate(360deg); } }

/* ── Already have account ── */
.signin-link {
    text-align:center; font-size:13.5px;
    color:rgba(255,255,255,0.40);
}
.signin-link a {
    color:#ff6b9d; font-weight:700;
    text-decoration:none; transition:color 0.2s;
}
.signin-link a:hover { color:#ff9cbf; }

/* ── Tagline ── */
.tagline {
    display:flex; justify-content:center;
    gap:20px; margin-top:20px; flex-wrap:wrap;
}
.tagline span { font-size:11.5px; color:rgba(255,255,255,0.26); }

/* ── Admin hint (small) ── */
.admin-hint {
    text-align:center; margin-top:10px;
    font-size:11px; color:rgba(255,255,255,0.20);
}
.admin-hint a {
    color:rgba(255,255,255,0.30); text-decoration:none;
}
.admin-hint a:hover { color:rgba(255,255,255,0.55); }

@media (max-width:520px) {
    .glass-card { padding:28px 22px 24px; }
    .card-wrap  { padding:14px; }
}
</style>
</head>
<body>

<div class="bg"></div>

<!-- Floating petals -->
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

    <!-- Logo -->
    <div class="top-logo">
        <div class="logo-ring">🌸</div>
        <h2>Natural Flowers & Frames</h2>
        <p>Wildlife Photo Frames · Fresh Bouquets</p>
    </div>

    <!-- Glass card -->
    <div class="glass-card">

        <h1 class="card-title">Create Account ✨</h1>
        <p class="card-sub">Register to start shopping</p>

        <!-- Error alert -->
        <?php if (isset($_GET['reg_error'])): ?>
        <div class="alert alert-error">
            <span>⚠️</span>
            <span><?php echo htmlspecialchars($_GET['reg_error']); ?></span>
        </div>
        <?php endif; ?>

        <form action="register_action.php" method="POST" id="regForm" autocomplete="off">

            <!-- Username -->
            <div class="field">
                <label>Username</label>
                <div class="input-wrap">
                    <span class="fi">👤</span>
                    <input type="text"
                           name="username"
                           id="uname"
                           placeholder="Choose a username"
                           autocomplete="off"
                           required
                           autofocus>
                </div>
            </div>

            <!-- Password -->
            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="fi">🔒</span>
                    <input type="password"
                           name="password"
                           id="rPass"
                           placeholder="Min 6 characters"
                           autocomplete="new-password"
                           required
                           oninput="checkStrength(this.value)">
                    <button type="button" class="eye" onclick="togglePwd('rPass',this)">👁</button>
                </div>
            </div>

            <!-- Strength bar -->
            <div class="strength-wrap">
                <div class="strength-bar" id="sBar"></div>
            </div>
            <div class="strength-hint">
                <span id="sText">Enter a password</span>
                <span id="sDots"></span>
            </div>

            <!-- Confirm password -->
            <div class="field">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <span class="fi">🔑</span>
                    <input type="password"
                           name="confirm"
                           id="rCfm"
                           placeholder="Re-enter your password"
                           autocomplete="new-password"
                           required
                           oninput="checkMatch()">
                    <button type="button" class="eye" onclick="togglePwd('rCfm',this)">👁</button>
                </div>
            </div>

            <p class="match-msg" id="matchMsg"></p>

            <!-- Register button -->
            <button type="submit" name="register" class="btn-register" id="regBtn">
                <span id="regTxt">Create Account & Shop Now →</span>
                <div class="sp" id="regSp"></div>
            </button>

        </form>

        <!-- Already have account -->
        <div class="signin-link">
            Already have an account?
            <a href="login_page.php">Sign in here</a>
        </div>

    </div><!-- /.glass-card -->

    <div class="tagline">
        <span>🚚 Fast Delivery</span>
        <span>🌿 100% Natural</span>
        <span>🖼 Premium Frames</span>
        <span>🔒 Secure</span>
    </div>

    <!-- Small admin login link -->
    <div class="admin-hint">
        Admin? <a href="login_page.php?role=admin">Admin login</a>
    </div>

</div><!-- /.card-wrap -->

<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    inp.type  = inp.type==='password' ? 'text' : 'password';
    btn.textContent = inp.type==='password' ? '👁' : '🙈';
}

function checkStrength(v) {
    const bar=document.getElementById('sBar'),
          txt=document.getElementById('sText'),
          dot=document.getElementById('sDots');
    if(!v){ bar.style.width='0'; txt.textContent='Enter a password'; txt.style.color='rgba(255,255,255,0.32)'; dot.textContent=''; return; }
    let s=0;
    if(v.length>=6)            s++;
    if(v.length>=10)           s++;
    if(/[A-Z]/.test(v))        s++;
    if(/[0-9]/.test(v))        s++;
    if(/[^A-Za-z0-9]/.test(v)) s++;
    const lvl=[
        {w:'14%',c:'#e74c3c',l:'Too weak'},
        {w:'30%',c:'#e67e22',l:'Weak'},
        {w:'55%',c:'#f1c40f',l:'Fair'},
        {w:'78%',c:'#2ecc71',l:'Strong'},
        {w:'100%',c:'#27ae60',l:'Very strong 💪'},
    ];
    const d = s<1 ? {w:'8%',c:'#e74c3c',l:'Too short'} : lvl[Math.min(s-1,4)];
    bar.style.width=d.w; bar.style.background=d.c;
    txt.textContent=d.l; txt.style.color=d.c;
    dot.textContent='●'.repeat(Math.max(s,1))+'○'.repeat(Math.max(5-s,0));
    dot.style.color=d.c;
}

function checkMatch() {
    const pw=document.getElementById('rPass').value,
          cm=document.getElementById('rCfm').value,
          msg=document.getElementById('matchMsg');
    if(!cm){ msg.textContent=''; return; }
    if(pw===cm){ msg.textContent='✅ Passwords match'; msg.style.color='#7dffb3'; }
    else        { msg.textContent='❌ Passwords do not match'; msg.style.color='#ff8fa3'; }
}

document.getElementById('regForm').addEventListener('submit', function(e) {
    if(document.getElementById('rPass').value !== document.getElementById('rCfm').value){
        e.preventDefault();
        document.getElementById('matchMsg').textContent='❌ Passwords do not match';
        document.getElementById('matchMsg').style.color='#ff8fa3';
        return;
    }
    document.getElementById('regTxt').style.display='none';
    document.getElementById('regSp').style.display='block';
    document.getElementById('regBtn').disabled=true;
});
</script>

</body>
</html>

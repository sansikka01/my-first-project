<?php
session_start();
include "db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $chk = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($chk, "s", $email);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);

        if (mysqli_stmt_num_rows($chk) > 0) {
            $error = 'This email is already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = mysqli_prepare($conn,
                "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')"
            );
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?registered=1");
                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — Natural Flowers & Photo Frames</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Floating petals -->
<script>
(function(){
    const colors = ['#ff6b9d','#c44569','#a8e063','#56ab2f','#f7971e','#ffd200'];
    const sizes  = [18,28,40,55,70,90];
    for (let i = 0; i < 18; i++) {
        const d = document.createElement('div');
        d.style.cssText = `
            position:fixed;
            border-radius:50%;
            opacity:0.10;
            pointer-events:none;
            z-index:0;
            width:${sizes[Math.floor(Math.random()*sizes.length)]}px;
            height:${sizes[Math.floor(Math.random()*sizes.length)]}px;
            left:${Math.random()*100}vw;
            background:${colors[Math.floor(Math.random()*colors.length)]};
            animation: floatUp ${8+Math.random()*14}s linear ${Math.random()*10}s infinite;
        `;
        document.body.appendChild(d);
    }
})();
</script>

<style>
@keyframes floatUp {
    0%   { transform:translateY(110vh) rotate(0deg);   opacity:0;    }
    10%  { opacity:0.12; }
    90%  { opacity:0.08; }
    100% { transform:translateY(-10vh)  rotate(720deg); opacity:0;    }
}
</style>

<div class="register-wrap">

    <!-- Top logo -->
    <div class="top-logo">
        <div class="logo-ring">🌺</div>
        <h2>Natural Flowers & Frames</h2>
        <p>Create your free account</p>
    </div>

    <!-- Glass card -->
    <div class="glass-card">

        <h1 class="card-title">Create account ✨</h1>
        <p class="card-sub">Fill in your details to get started</p>

        <!-- Error alert -->
        <?php if ($error): ?>
        <div class="alert alert-error">
            <span>⚠️</span>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" id="regForm">

            <!-- Name + Email (2 columns) -->
            <div class="two-col">
                <div class="field">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <span class="fi">👤</span>
                        <input type="text"
                               name="username"
                               placeholder="Your name"
                               required
                               autofocus
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>

                <div class="field">
                    <label>Email Address</label>
                    <div class="input-wrap">
                        <span class="fi">✉️</span>
                        <input type="email"
                               name="email"
                               placeholder="you@email.com"
                               required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>
            </div>

            <!-- Password -->
            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="fi">🔒</span>
                    <input type="password"
                           name="password"
                           id="passInp"
                           placeholder="Min 6 characters"
                           required
                           oninput="checkStrength(this.value)">
                    <button type="button" class="eye" onclick="togglePwd('passInp',this)">👁</button>
                </div>
            </div>

            <!-- Strength bar -->
            <div class="strength-wrap">
                <div class="strength-bar" id="sBar"></div>
            </div>
            <div class="strength-hint">
                <span id="sText">Enter a password</span>
                <span id="sScore"></span>
            </div>

            <!-- Confirm password -->
            <div class="field">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <span class="fi">🔑</span>
                    <input type="password"
                           name="confirm"
                           id="cfmInp"
                           placeholder="Re-enter password"
                           required
                           oninput="checkMatch()">
                    <button type="button" class="eye" onclick="togglePwd('cfmInp',this)">👁</button>
                </div>
            </div>

            <p class="match-msg" id="matchMsg"></p>

            <!-- Terms -->
            <label class="terms">
                <input type="checkbox" id="terms" required>
                I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </label>

            <!-- Submit -->
            <button type="submit" name="register" class="btn-register">
                Create My Account →
            </button>

        </form>

        <div class="divider">already have an account?</div>

        <div class="login-link">
            <a href="index.php">← Sign in here</a>
        </div>

    </div><!-- /.glass-card -->

    <div class="tagline">
        <span>🌸 Fresh Flowers</span>
        <span>🐾 Wildlife Frames</span>
        <span>🎁 Gift Ready</span>
    </div>

</div>

<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    inp.type  = inp.type === 'password' ? 'text' : 'password';
    btn.textContent = inp.type === 'password' ? '👁' : '🙈';
}

function checkStrength(v) {
    const bar  = document.getElementById('sBar');
    const txt  = document.getElementById('sText');
    const scr  = document.getElementById('sScore');
    if (!v) {
        bar.style.width = '0';
        txt.textContent = 'Enter a password';
        txt.style.color = 'rgba(255,255,255,0.35)';
        scr.textContent = '';
        return;
    }
    let s = 0;
    if (v.length >= 6)              s++;
    if (v.length >= 10)             s++;
    if (/[A-Z]/.test(v))            s++;
    if (/[0-9]/.test(v))            s++;
    if (/[^A-Za-z0-9]/.test(v))     s++;

    const lvl = [
        {w:'15%', c:'#e74c3c', l:'Too weak'},
        {w:'30%', c:'#e67e22', l:'Weak'},
        {w:'55%', c:'#f1c40f', l:'Fair'},
        {w:'78%', c:'#2ecc71', l:'Strong'},
        {w:'100%',c:'#27ae60', l:'Very strong 💪'},
    ];
    const i = Math.min(s - 1, 4);
    const d = i < 0 ? {w:'8%',c:'#e74c3c',l:'Too short'} : lvl[i];
    bar.style.width      = d.w;
    bar.style.background = d.c;
    txt.textContent      = d.l;
    txt.style.color      = d.c;
    scr.textContent      = '●'.repeat(Math.max(s,1)) + '○'.repeat(Math.max(5-s,0));
    scr.style.color      = d.c;
}

function checkMatch() {
    const pw  = document.getElementById('passInp').value;
    const cm  = document.getElementById('cfmInp').value;
    const msg = document.getElementById('matchMsg');
    if (!cm) { msg.textContent = ''; return; }
    if (pw === cm) {
        msg.textContent = '✅ Passwords match';
        msg.style.color = '#7dffb3';
    } else {
        msg.textContent = '❌ Passwords do not match';
        msg.style.color = '#ff8fa3';
    }
}
</script>

</body>
</html>

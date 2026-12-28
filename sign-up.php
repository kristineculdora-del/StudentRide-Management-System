<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up | StudentRide</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth-design.css">
</head>

<body class="auth-body">

    <!-- Back to Website -->
    <a class="auth-back" href="index.php">
        ← Back to website
    </a>

    <!-- Sign-Up Container -->
    <main class="auth-shell">

        <section class="auth-card">

            <!-- Brand -->
            <a class="brand brand-center" href="index.php">
                <span class="brand-mark">▦</span>

                <span>
                    <b>StudentRide</b>
                    <small>Safe Rides, Brighter Futures.</small>
                </span>
            </a>

            <!-- Sign-Up Heading -->
            <div class="auth-heading">
                <h1>Create your account</h1>
                <p>
                    Register to access your student ride information.
                </p>
            </div>

            <!-- Sign-Up Form -->
            <form id="student-signup-form" class="auth-form">

                <!-- Full Name -->
                <label for="fullname">Full name</label>

                <div class="input-icon auth-input">
                    <span>♙</span>

                    <input
                        id="fullname" name="full_name"
                        placeholder="Enter your full name"
                        required>
                </div>

                <!-- Email Address -->
                <label for="signup-email">Email address</label>

                <div class="input-icon auth-input">
                    <span>✉</span>

                    <input
                        id="signup-email" name="email"
                        type="email"
                        placeholder="you@example.com"
                        required>
                </div>

                <!-- Password -->
                <label for="signup-password">Password</label>

                <div class="input-icon auth-input">
                    <span>♙</span>

                    <input
                        id="signup-password" name="password"
                        type="password"
                        minlength="8"
                        placeholder="At least 8 characters"
                        required>

                    <button
                        type="button"
                        class="reveal"
                        onclick="togglePassword('signup-password',this)">
                        Show
                    </button>
                </div>

                <!-- Terms and Privacy Notice -->
                <label class="check-label terms">
                    <input type="checkbox" required>
                    I agree to the terms and privacy notice.
                </label>

                <!-- Create Account Button -->
                <button
                    class="btn btn-primary btn-full"
                    type="submit">
                    Create account <span>→</span>
                </button>

                <!-- Login Link -->
                <p class="auth-switch">
                    Already have an account?
                    <a href="login.php">Log in</a>
                </p>

            </form>

            <p class="demo-note" id="auth-message" role="status">Your account will be securely saved to StudentRide.</p>

        </section>

    </main>

    <script src="script.js"></script>
<script>document.getElementById('student-signup-form').addEventListener('submit',async e=>{e.preventDefault();const f=e.currentTarget,m=document.getElementById('auth-message'),b=f.querySelector('[type=submit]');b.disabled=true;m.textContent='Creating account…';try{const r=await fetch(new URL('api/auth/student-register',document.baseURI),{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({full_name:f.full_name.value,email:f.email.value,password:f.password.value})});const d=await r.json();if(!r.ok)throw Error(d.error||'Unable to register');m.textContent='Account created! Opening your student home…';setTimeout(()=>location.href='user-home.html',250);}catch(x){m.textContent=x.message;}finally{b.disabled=false;}});</script>

<script src="theme.js"></script></body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | StudentRide</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth-design.css">
</head>

<body class="auth-body">

    <!-- Back to Website -->
    <a class="auth-back" href="index.php">
        ← Back to website
    </a>

    <!-- Login Container -->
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

            <!-- Login Heading -->
            <div class="auth-heading">
                <h1>Welcome back</h1>
                <p>Sign in to your student ride dashboard.</p>
            </div>

            <!-- Login Form -->
            <form id="student-login-form" class="auth-form">

                <!-- Email Address -->
                <label for="email">Email address</label>

                <div class="input-icon auth-input">
                    <span>✉</span>

                    <input
                        id="email" name="email"
                        type="email"
                        placeholder="you@example.com"
                        required>
                </div>

                <!-- Password -->
                <label for="password">Password</label>

                <div class="input-icon auth-input">
                    <span>♙</span>

                    <input
                        id="password" name="password"
                        type="password"
                        placeholder="Enter your password"
                        required>

                    <button
                        type="button"
                        class="reveal"
                        onclick="togglePassword('password',this)">
                        Show
                    </button>
                </div>

                <!-- Remember Me and Forgot Password -->
                <div class="form-row">

                    <label class="check-label">
                        <input type="checkbox">
                        Remember me
                    </label>

                    <a
                        href="#"
                        onclick="alert('Demo only: please contact your ride administrator to reset your password.'); return false;">
                        Forgot password?
                    </a>

                </div>

                <!-- Login Button -->
                <button
                    class="btn btn-primary btn-full"
                    type="submit">
                    Log in <span>→</span>
                </button>

                <!-- Registration Link -->
                <p class="auth-switch">
                    Don't have an account?
                    <a href="sign-up.php">Register here</a>
                </p>

            </form>

            <p class="demo-note" id="auth-message" role="status">Sign in using your registered student account.</p>

        </section>

    </main>

    <script src="script.js"></script>
<script>document.getElementById('student-login-form').addEventListener('submit',async e=>{e.preventDefault();const f=e.currentTarget,m=document.getElementById('auth-message'),b=f.querySelector('[type=submit]');b.disabled=true;m.textContent='Signing in…';try{const r=await fetch(new URL('api/auth/student-login',document.baseURI),{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:f.email.value,password:f.password.value})});const d=await r.json();if(!r.ok)throw Error(d.error||'Unable to sign in');location.href='user-home.html';}catch(x){m.textContent=x.message;}finally{b.disabled=false;}});</script>

<script src="theme.js"></script></body>
</html>
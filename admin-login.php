
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudentRide Admin | Log in</title>

    <!-- CSS Files -->
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="auth-design.css">
</head>

<body class="auth-body">

    <!-- Back to Website -->
    <a class="auth-back" href="index.php">
        ← Back to website
    </a>

    <main class="auth-shell">

        <section class="auth-card">

            <!-- Brand Logo -->
            <div class="brand-center">
                <a class="brand" href="index.php">

                    <span class="brand-mark">▦</span>

                    <span>
                        <b>StudentRide</b>
                        <small>Safe Rides, Brighter Futures.</small>
                    </span>

                </a>
            </div>

            <!-- Login Heading -->
            <div class="auth-heading">
                <h1>Administrator Login</h1>
                <p>
                    Sign in to manage your StudentRide dashboard.
                </p>
            </div>

            <!-- Admin Login Form -->
            <form id="admin-auth" class="auth-form">

                <!-- Email -->
                <label for="admin-email">Email</label>

                <div class="input-icon auth-input">
                    <span>✉</span>

                    <input
                        id="admin-email"
                        type="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <!-- Password -->
                <label for="admin-password">Password</label>

                <div class="input-icon auth-input">
                    <span>♙</span>

                    <input
                        id="admin-password"
                        type="password"
                        placeholder="Enter your password"
                        required
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword('admin-password',this)" aria-label="Show password">Show</button>
                </div>

                <!-- Remember Me and Forgot Password -->
                <div class="form-row">

                    <label class="check-label">
                        <input type="checkbox">
                        Remember me
                    </label>

                    <a
                        href="#"
                        onclick="alert('Contact your system administrator to reset your password.'); return false;"
                    >
                        Forgot Password?
                    </a>

                </div>

                <!-- Login Button -->
                <button
                    class="btn btn-primary btn-full"
                    type="submit"
                >
                    Log in
                </button>

                <!-- Login Message -->
                <p class="demo-note" id="auth-message">
                    Authorized administrator access only.
                </p>

            </form>

        </section>

    </main>

    <!-- Admin Authentication JavaScript -->
    <script src="admin-auth.js"></script>

    <!-- Login Authentication Handler -->
    <script>
        document.getElementById('admin-auth').addEventListener('submit', async (e) => {

            e.preventDefault();

            const msg = document.getElementById('auth-message');

            msg.textContent = 'Signing in…';

            try {

                await adminApi('auth/login', {
                    method: 'POST',

                    body: JSON.stringify({
                        email: document.getElementById('admin-email').value,
                        password: document.getElementById('admin-password').value
                    })
                });

                // Redirect to Admin Dashboard after successful login
                location.href = 'admin-dashboard.php';

            } catch (err) {

                // Display Login Error
                msg.textContent = err.message;

            }

        });
    </script>

<script>
function togglePassword(id,button){
 const field=document.getElementById(id);
 if(!field)return;
 field.type=field.type==='password'?'text':'password';
 button.textContent=field.type==='password'?'Show':'Hide';
 button.setAttribute('aria-label',field.type==='password'?'Show password':'Hide password');
}
</script>
<script src="theme.js"></script></body>
</html>

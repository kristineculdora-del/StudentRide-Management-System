<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentRide | Safe Rides, Brighter Futures</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="landing-body">

    <header class="landing-nav wrap">
        <a class="brand" href="index.">
            <span class="brand-mark">▦</span>
            <span>
                <b>StudentRide</b>
                <small>Safe Rides, Brighter Futures.</small>
            </span>
        </a>

        <button class="mobile-toggle"
            aria-label="Toggle navigation"
            onclick="document.querySelector('.landing-links').classList.toggle('open')">
            ☰
        </button>

        <nav class="landing-links">
            <a href="#how-it-works">How it works</a>
            <a href="#features">Features</a>
            <a href="#about">About</a>
            <a class="btn btn-outline btn-small" href="login.php">Log in</a>
            <a class="btn btn-primary btn-small" href="sign-up.php">
                Get started ↗
            </a>
            <a class="btn btn-outline btn-small" href="admin-login.php">Admin</a>
        </nav>
    </header>

    <main>
        <section class="hero wrap">
            <div class="hero-copy">
                <span class="eyebrow">
                    <span class="live-dot"></span>
                    YOUR SCHOOL RIDE, ORGANIZED
                </span>

                <h1>
                    A safer, simpler way to get to
                    <span>school.</span>
                </h1>

                <p>
                    StudentRide helps students and drivers stay organized with
                    student registration, monthly payment records, trip schedules,
                    and important announcements—all in one place.
                </p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="sign-up.php">
                        Create an account <span>→</span>
                    </a>
                    <a class="btn btn-light" href="#how-it-works">
                        Explore StudentRide
                    </a>
                </div>

                <div class="hero-trust">
                    <span class="avatar-stack">
                        <i>J</i>
                        <i>M</i>
                        <i>A</i>
                    </span>
                    <span>
                        <b>Made for our school community</b>
                        <small>Clear updates. Organized rides. Peace of mind.</small>
                    </span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-glow"></div>

                <div class="route-pill">
                    <span class="route-icon">⌁</span>
                    <span>
                        <b>Daily school route</b>
                        <small>Morning · Noon · Afternoon</small>
                    </span>
                    <span class="status-dot"></span>
                </div>

                <div class="bus-scene">
                    <div class="sun"></div>
                    <div class="cloud cloud-one"></div>
                    <div class="cloud cloud-two"></div>
                    <div class="hill hill-back"></div>
                    <div class="hill hill-front"></div>
                    <div class="road"></div>

                    <div class="bus">
                        <div class="bus-top"></div>
                        <div class="bus-window"></div>
                        <div class="bus-window second"></div>
                        <div class="bus-front"></div>
                        <div class="bus-wheel wheel-one"></div>
                        <div class="bus-wheel wheel-two"></div>
                        <span>STUDENTRIDE</span>
                    </div>

                    <div class="tree tree-one">♣</div>
                    <div class="tree tree-two">♣</div>
                </div>

                <div class="floating-card">
                    <span class="float-icon">✓</span>
                    <span>
                        <b>Everything in one place</b>
                        <small>Registration, payments & schedules</small>
                    </span>
                </div>
            </div>
        </section>

        <section class="stats wrap">
            <div>
                <b>01</b>
                <span>Student registration</span>
            </div>
            <div>
                <b>02</b>
                <span>Payment tracking</span>
            </div>
            <div>
                <b>03</b>
                <span>Trip schedules</span>
            </div>
            <div>
                <b>04</b>
                <span>School announcements</span>
            </div>
        </section>

        <section id="features" class="section wrap">
            <div class="section-heading">
                <span class="eyebrow">BUILT FOR EVERYDAY RIDES</span>
                <h2>
                    All your ride essentials,
                    <span>together.</span>
                </h2>
                <p>
                    Less confusion for students and drivers. More confidence
                    before every trip.
                </p>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <span class="feature-icon blue">▣</span>
                    <h3>Student registration</h3>
                    <p>
                        Keep student and guardian details organized in one
                        convenient profile.
                    </p>
                    <a href="user-registration.html">
                        View registration <span>→</span>
                    </a>
                </article>

                <article class="feature-card">
                    <span class="feature-icon green">₱</span>
                    <h3>Payment overview</h3>
                    <p>
                        See monthly payment records and your account balance
                        at a glance.
                    </p>
                    <a href="user-payments.html">
                        View payments <span>→</span>
                    </a>
                </article>

                <article class="feature-card">
                    <span class="feature-icon purple">◷</span>
                    <h3>Trip schedules</h3>
                    <p>
                        Check morning, noon, and afternoon route information
                        before leaving.
                    </p>
                    <a href="user-schedule.html">
                        View schedule <span>→</span>
                    </a>
                </article>

                <article class="feature-card">
                    <span class="feature-icon orange">♧</span>
                    <h3>Announcements</h3>
                    <p>
                        Stay updated about delays, schedule changes, reminders,
                        and service notices.
                    </p>
                    <a href="user-announcement.html">
                        Read updates <span>→</span>
                    </a>
                </article>
            </div>
        </section>

        <section id="how-it-works" class="steps-section">
            <div class="wrap steps-layout">
                <div>
                    <span class="eyebrow">GET STARTED IN MINUTES</span>
                    <h2>
                        Your ride information,<br>
                        <span>easy to find.</span>
                    </h2>
                    <p>
                        StudentRide keeps the everyday details simple so you
                        can focus on getting to class.
                    </p>
                    <a class="btn btn-primary" href="sign-up.php">
                        Join StudentRide →
                    </a>
                </div>

                <div class="steps-list">
                    <div class="step">
                        <span>01</span>
                        <div>
                            <h3>Create your account</h3>
                            <p>Sign up and prepare your student information.</p>
                        </div>
                    </div>

                    <div class="step">
                        <span>02</span>
                        <div>
                            <h3>Complete registration</h3>
                            <p>
                                Enter your school, contact, and guardian details.
                            </p>
                        </div>
                    </div>

                    <div class="step">
                        <span>03</span>
                        <div>
                            <h3>Check your ride dashboard</h3>
                            <p>
                                See your schedule, payment overview, and
                                announcements.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="cta wrap">
            <div>
                <span class="eyebrow">STUDENTRIDE</span>
                <h2>Better organized rides start here.</h2>
                <p>
                    A student-focused front-end concept for clearer communication
                    between students and their ride provider.
                </p>
            </div>

            <a class="btn btn-primary" href="sign-up.php">
                Get started <span>→</span>
            </a>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="wrap footer-inner">
            <a class="brand" href="index.php">
                <span class="brand-mark">▦</span>
                <span>
                    <b>StudentRide</b>
                    <small>Safe Rides, Brighter Futures.</small>
                </span>
            </a>

            <span>© 2026 StudentRide. All rights reserved.</span>
            <span>Made for the school community · Pilar, Surigao del Norte</span>
        </div>
    </footer>

<script src="theme.js"></script></body>
</html>

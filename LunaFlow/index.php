<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LunaFlow | Period Tracker</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff7fb;
            color: #3d2942;
        }

        /* Navigation */
        nav {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #c05aa5;
        }

        .logo span {
            color: #7b4b8a;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #4d3b50;
            font-size: 15px;
        }

        .login-btn {
            background: #c05aa5;
            color: white !important;
            padding: 10px 20px;
            border-radius: 20px;
        }

        /* Hero Section */
        .hero {
            min-height: 530px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 8%;
            background: linear-gradient(135deg, #fff7fb, #f9eafa);
        }

        .hero-text {
            width: 50%;
        }

        .hero-text h1 {
            font-size: 52px;
            line-height: 1.1;
            color: #4b3151;
            margin-bottom: 20px;
        }

        .hero-text h1 span {
            color: #c05aa5;
        }

        .hero-text p {
            font-size: 18px;
            line-height: 1.7;
            color: #6d5a70;
            margin-bottom: 30px;
        }

        .start-btn {
            display: inline-block;
            background: #c05aa5;
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: bold;
        }

        /* Moon Card */
        .hero-card {
            width: 360px;
            height: 360px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 40px rgba(192,90,165,0.2);
        }

        .moon {
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: linear-gradient(145deg, #d77bc1, #a65ca9);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 85px;
        }

        /* Features */
        .features {
            padding: 70px 8%;
            text-align: center;
            background: white;
        }

        .features h2 {
            font-size: 32px;
            color: #4b3151;
            margin-bottom: 10px;
        }

        .features > p {
            color: #806e82;
            margin-bottom: 40px;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .card {
            width: 230px;
            padding: 30px 20px;
            background: #fff7fb;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #58395d;
            margin-bottom: 10px;
        }

        .card p {
            color: #77677a;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Footer */
        footer {
            background: #4b3151;
            color: white;
            text-align: center;
            padding: 25px;
        }

        footer p {
            font-size: 14px;
        }

        /* Mobile */
        @media (max-width: 768px) {

            .nav-links {
                display: none;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                gap: 50px;
            }

            .hero-text {
                width: 100%;
            }

            .hero-text h1 {
                font-size: 40px;
            }

            .hero-card {
                width: 280px;
                height: 280px;
            }

            .moon {
                width: 180px;
                height: 180px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav>
        <div class="logo">🌙 Luna<span>Flow</span></div>

        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#features">Features</a>
            <a href="#about">About</a>
            <a href="login.php" class="login-btn">Login</a>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-text">

            <h1>
                Understand your
                <span>cycle.</span>
                <br>
                Understand yourself.
            </h1>

            <p>
                LunaFlow helps you track your periods, symptoms,
                mood and cycle with simple and personalized insights.
            </p>

            <a href="register.php" class="start-btn">
                Get Started ✨
            </a>

        </div>


        <div class="hero-card">

            <div class="moon">
                🌙
            </div>

        </div>

    </section>


    <!-- Features -->
    <section class="features" id="features">

        <h2>Everything you need in one place</h2>

        <p>
            Simple tools to help you understand and manage your cycle.
        </p>


        <div class="cards">

            <div class="card">
                <div class="card-icon">🩸</div>
                <h3>Period Tracking</h3>
                <p>
                    Record your period and keep track of your cycle history.
                </p>
            </div>


            <div class="card">
                <div class="card-icon">📅</div>
                <h3>Cycle Calendar</h3>
                <p>
                    View your cycle and get an estimated date for your next period.
                </p>
            </div>


            <div class="card">
                <div class="card-icon">😊</div>
                <h3>Mood Tracking</h3>
                <p>
                    Track your mood and understand changes throughout your cycle.
                </p>
            </div>


            <div class="card">
                <div class="card-icon">🏃‍♀️</div>
                <h3>Exercise</h3>
                <p>
                    Get exercise suggestions based on your current cycle phase.
                </p>
            </div>

        </div>

    </section>
    <!-- About Section -->
<section class="about" id="about">

    <h2>About LunaFlow 🌙</h2>

    <p>
        LunaFlow is a simple period and wellness tracker designed
        to help users understand their menstrual cycle, track symptoms,
        monitor mood and discover helpful wellness insights.
    </p>

    <p>
        Our goal is to make cycle tracking simple, comfortable
        and easy to understand. 💗
    </p>

</section>


    <!-- Footer -->
    <footer>
        <p> 2026 LunaFlow | Period & Wellness Tracker 🌙</p>
    </footer>

</body>
</html>
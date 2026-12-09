<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LunaFlow - Dashboard</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #fff7fb, #fceaf4);
            color: #4b3151;
            min-height: 100vh;
        }

        /* NAVBAR */

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(0,0,0,0.07);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #c05aa5;
        }

        .logo span {
            color: #8e477e;
        }

        .logout {
            color: #c05aa5;
            text-decoration: none;
            font-weight: bold;
            padding: 9px 18px;
            border: 1px solid #e5a6c9;
            border-radius: 20px;
            transition: 0.3s;
        }

        .logout:hover {
            background: #c05aa5;
            color: white;
        }

        /* MAIN CONTAINER */

        .container {
            width: 88%;
            max-width: 1200px;
            margin: auto;
            padding: 45px 0;
        }

        /* WELCOME SECTION */

        .welcome {
            background: linear-gradient(135deg, #ffffff, #fff0f7);
            padding: 35px;
            border-radius: 25px;
            margin-bottom: 35px;
            box-shadow: 0 8px 30px rgba(192,90,165,0.10);
            border: 1px solid #f6dce9;
        }

        .welcome h1 {
            font-size: 34px;
            margin-bottom: 10px;
            color: #5b3659;
        }

        .welcome h1 span {
            color: #c05aa5;
        }

        .welcome p {
            color: #777;
            font-size: 16px;
        }

        .welcome-tag {
            display: inline-block;
            margin-top: 18px;
            background: #f9ddea;
            color: #a64d89;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        /* SECTION TITLE */

        .section-title {
            margin-bottom: 20px;
        }

        .section-title h2 {
            font-size: 24px;
            color: #5b3659;
        }

        .section-title p {
            color: #888;
            margin-top: 5px;
            font-size: 14px;
        }

        /* CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            background: rgba(255,255,255,0.95);
            padding: 27px;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
            border: 1px solid #f3dce8;
            transition: 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: "";
            position: absolute;
            width: 70px;
            height: 70px;
            background: #fce1ef;
            border-radius: 50%;
            right: -25px;
            top: -25px;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(192,90,165,0.16);
        }

        .icon {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #a64d89;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .card p {
            color: #777;
            line-height: 1.6;
            font-size: 14px;
            min-height: 48px;
        }

        .card-button {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 19px;
            background: #c05aa5;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .card-button:hover {
            background: #9f4687;
            transform: scale(1.03);
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 30px;
            margin-top: 30px;
            color: #999;
            font-size: 13px;
        }

        /* MOBILE */

        @media (max-width: 850px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .container {
                width: 90%;
            }

        }

        @media (max-width: 550px) {

            .navbar {
                padding: 15px 5%;
            }

            .logo {
                font-size: 23px;
            }

            .container {
                width: 92%;
                padding: 30px 0;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 27px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        🌙 Luna<span>Flow</span>
    </div>

    <a href="logout.php" class="logout">
        Logout
    </a>

</nav>


<!-- MAIN -->

<div class="container">


    <!-- WELCOME -->

    <div class="welcome">

        <h1>
            Welcome, <span><?php echo $_SESSION["user_name"]; ?></span> 🌸
        </h1>

        <p>
            Your cycle, wellness and self-care companion.
        </p>

        <div class="welcome-tag">
            ✨ Take care of yourself, one day at a time
        </div>

    </div>


    <!-- SECTION TITLE -->

    <div class="section-title">

        <h2>Your LunaFlow 🌙</h2>

        <p>
            Track, understand and take care of your cycle.
        </p>

    </div>


    <!-- CARDS -->

    <div class="cards">


        <!-- PERIOD TRACKER -->

        <div class="card">

            <div class="icon">📅</div>

            <h2>Period Tracker</h2>

            <p>
                Track your period and keep your cycle history organized.
            </p>

            <a href="period_tracker.php" class="card-button">
                Track Period →
            </a>

        </div>


        <!-- MOOD -->

        <div class="card">

            <div class="icon">💗</div>

            <h2>Mood & Symptoms</h2>

            <p>
                Record your mood and symptoms throughout your cycle.
            </p>

            <a href="mood_symptoms.php" class="card-button">
                Add Record →
            </a>

        </div>


        <!-- PREDICTION -->

        <div class="card">

            <div class="icon">🔮</div>

            <h2>Prediction</h2>

            <p>
                View your estimated next period and ovulation dates.
            </p>

            <a href="prediction.php" class="card-button">
                View Prediction →
            </a>

        </div>


        <!-- EXERCISE -->

        <div class="card">

            <div class="icon">🏃‍♀️</div>

            <h2>Exercise</h2>

            <p>
                Get exercise suggestions based on your current cycle phase.
            </p>

            <a href="exercise.php" class="card-button">
                View Exercise →
            </a>

        </div>


        <!-- PERIOD CARE -->

        <div class="card">

            <div class="icon">💊</div>

            <h2>Period Care</h2>

            <p>
                Learn about period care, self-care and helpful wellness tips.
            </p>

            <a href="period_care.php" class="card-button">
                View Care →
            </a>

        </div>


        <!-- ALERTS -->

        <div class="card">

            <div class="icon">🔔</div>

            <h2>Alerts</h2>

            <p>
                Stay updated with important cycle reminders and alerts.
            </p>

            <a href="alerts.php" class="card-button">
                View Alerts →
            </a>

        </div>


        <!-- MY RECORDS -->

        <div class="card">

            <div class="icon">📖</div>

            <h2>My Records</h2>

            <p>
                View your saved period, mood and symptom history.
            </p>

            <a href="records.php" class="card-button">
                View Records →
            </a>

        </div>


        <!-- LIFESTYLE TRACKER -->

        <div class="card">

            <div class="icon">🌿</div>

            <h2>Lifestyle Tracker</h2>

            <p>
                Track your water, sleep, exercise, meals and stress.
            </p>

            <a href="lifestyle_tracker.php" class="card-button">
                Track Lifestyle →
            </a>

        </div>


        <!-- NUTRITION TIPS -->

        <div class="card">

            <div class="icon">🥗</div>

            <h2>Nutrition Tips</h2>

            <p>
                Explore simple nutrition and hydration tips for your wellness.
            </p>

            <a href="nutrition_tips.php" class="card-button">
                View Tips →
            </a>

        </div>


    </div>


    <!-- FOOTER -->

    <div class="footer">

        🌙 LunaFlow &nbsp;•&nbsp; Your cycle, your wellness, your flow. 💗

    </div>


</div>

</body>
</html>
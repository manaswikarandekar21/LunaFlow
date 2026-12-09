<?php
session_start();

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

<title>LunaFlow - Period Care</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}


/* PAGE */

body {

    min-height: 100vh;

    background:
        radial-gradient(circle at 8% 12%, #f7d6e7 0%, transparent 25%),
        radial-gradient(circle at 92% 88%, #e4d6f2 0%, transparent 25%),
        linear-gradient(135deg, #fff9fc, #f7edf7);

    color: #543450;

    position: relative;

    overflow-x: hidden;
}


/* BACKGROUND SHAPES */

body::before {

    content: "";

    position: fixed;

    width: 400px;
    height: 400px;

    background: rgba(240, 202, 224, 0.28);

    border-radius: 45% 55% 60% 40%;

    top: -180px;
    left: -140px;

    transform: rotate(25deg);

    z-index: -1;
}


body::after {

    content: "";

    position: fixed;

    width: 340px;
    height: 340px;

    background: rgba(221, 207, 239, 0.30);

    border-radius: 55% 45% 40% 60%;

    bottom: -160px;
    right: -110px;

    transform: rotate(-20deg);

    z-index: -1;
}


/* NAVBAR */

.navbar {

    background: rgba(255,255,255,0.92);

    padding: 18px 50px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
        0 2px 15px rgba(100,70,100,0.07);

    position: sticky;

    top: 0;

    z-index: 10;
}


.logo {

    font-size: 25px;

    font-weight: 700;

    color: #c05aa5;
}


.back {

    color: #c05aa5;

    text-decoration: none;

    font-size: 14px;

    font-weight: 600;

    background: #fff1f8;

    padding: 10px 17px;

    border-radius: 20px;

    transition: 0.3s;
}


.back:hover {

    background: #f8deed;

    transform: translateY(-1px);
}


/* MAIN CONTAINER */

.container {

    max-width: 850px;

    margin: 50px auto;

    padding: 20px;
}


/* HEADER */

.header {

    text-align: center;

    margin-bottom: 35px;
}


.divider {

    width: 45px;

    height: 4px;

    background: #e7a9ca;

    border-radius: 10px;

    margin: 0 auto 20px;
}


.header h1 {

    font-size: 31px;

    color: #543450;

    margin-bottom: 10px;
}


.header p {

    color: #91818f;

    font-size: 14px;

    line-height: 1.6;
}


/* CARE CARDS */

.card {

    background: rgba(255,255,255,0.94);

    padding: 28px;

    margin-bottom: 18px;

    border-radius: 22px;

    border: 1px solid rgba(255,255,255,0.9);

    box-shadow:
        0 12px 35px rgba(121,74,111,0.09);

    transition: 0.3s;
}


.card:hover {

    transform: translateY(-2px);

    box-shadow:
        0 16px 40px rgba(121,74,111,0.12);
}


.card h2 {

    color: #c05aa5;

    font-size: 19px;

    margin-bottom: 17px;
}


.card ul {

    list-style: none;
}


.card li {

    color: #685666;

    font-size: 14px;

    line-height: 1.6;

    padding: 10px 0;

    border-bottom: 1px solid #f2e7ef;
}


.card li:last-child {

    border-bottom: none;

    padding-bottom: 0;
}


.card li::before {

    content: "♡";

    color: #d979b2;

    font-weight: bold;

    margin-right: 9px;
}


/* MEDICAL CARD */

.medical {

    background:
        linear-gradient(135deg, #fff4f8, #faf3fc);

    border: 1px solid #f0dce9;
}


.medical h2 {

    color: #b34f78;
}


.medical p {

    color: #685666;

    font-size: 14px;

    line-height: 1.7;
}


/* BUTTON */

.button-area {

    text-align: center;

    margin-top: 28px;
}


.back-btn {

    display: inline-block;

    text-decoration: none;

    background:
        linear-gradient(135deg, #c05aa5, #d979b2);

    color: white;

    padding: 14px 24px;

    border-radius: 16px;

    font-size: 14px;

    font-weight: 600;

    box-shadow:
        0 8px 20px rgba(192,90,165,0.18);

    transition: 0.3s;
}


.back-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 12px 25px rgba(192,90,165,0.25);
}


/* MOBILE */

@media (max-width: 600px) {

    .navbar {

        padding: 16px 20px;
    }

    .logo {

        font-size: 22px;
    }

    .back {

        padding: 8px 13px;

        font-size: 12px;
    }

    .container {

        margin: 30px auto;

        padding: 15px;
    }

    .header h1 {

        font-size: 27px;
    }

    .card {

        padding: 23px;

        border-radius: 20px;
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

    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

</nav>


<!-- MAIN CONTENT -->

<div class="container">


    <div class="header">

        <div class="divider"></div>

        <h1>
            🌸 Period Care
        </h1>

        <p>
            Simple self-care tips to help you feel a little more comfortable during your cycle. 💗
        </p>

    </div>


    <!-- CRAMPS -->

    <div class="card">

        <h2>
            🩸 Managing Period Cramps
        </h2>

        <ul>

            <li>
                Use a warm heating pad or hot water bottle.
            </li>

            <li>
                Try gentle stretching or light yoga.
            </li>

            <li>
                Take a light walk if you feel comfortable.
            </li>

            <li>
                Stay hydrated and get enough rest.
            </li>

        </ul>

    </div>


    <!-- WELLNESS -->

    <div class="card">

        <h2>
            🌸 Helpful Wellness Tips
        </h2>

        <ul>

            <li>
                Drink enough water throughout the day.
            </li>

            <li>
                Eat balanced meals with fruits and vegetables.
            </li>

            <li>
                Get enough sleep.
            </li>

            <li>
                Limit excessive caffeine if it makes your symptoms worse.
            </li>

        </ul>

    </div>


    <!-- SELF CARE -->

    <div class="card">

        <h2>
            🧘‍♀️ Self-Care During Periods
        </h2>

        <ul>

            <li>
                Take a warm bath or shower.
            </li>

            <li>
                Listen to calming music.
            </li>

            <li>
                Take breaks and relax when needed.
            </li>

            <li>
                Track your symptoms and mood.
            </li>

        </ul>

    </div>


    <!-- MEDICAL HELP -->

    <div class="card medical">

        <h2>
            🩺 When to Seek Medical Help
        </h2>

        <p>
            If your period pain is severe, suddenly becomes worse,
            interferes with your normal activities, or you experience
            unusual symptoms, consider consulting a healthcare professional.
        </p>

    </div>


    <!-- BUTTON -->

    <div class="button-area">

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>


</div>


</body>

</html>
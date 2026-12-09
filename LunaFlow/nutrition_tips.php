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

<title>Nutrition Tips | LunaFlow</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {

    font-family: Arial, sans-serif;

    background: linear-gradient(135deg, #ffe5ef, #eee5ff);

    min-height: 100vh;

    color: #4b4055;

    padding-bottom: 50px;
}


/* BACKGROUND SHAPES */

body::before {

    content: "";

    position: fixed;

    width: 300px;

    height: 300px;

    background: #f7b6d2;

    border-radius: 50%;

    top: -100px;

    left: -100px;

    opacity: 0.25;

    z-index: -1;
}

body::after {

    content: "";

    position: fixed;

    width: 350px;

    height: 350px;

    background: #cdb8ff;

    border-radius: 50%;

    bottom: -150px;

    right: -100px;

    opacity: 0.25;

    z-index: -1;
}


/* NAVBAR */

.navbar {

    background: rgba(255,255,255,0.85);

    backdrop-filter: blur(10px);

    padding: 18px 8%;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow: 0 5px 20px rgba(120,80,120,0.08);
}

.logo {

    font-size: 25px;

    font-weight: bold;

    color: #6d547c;
}

.logo span {

    color: #e58aaa;
}

.dashboard-btn {

    text-decoration: none;

    background: linear-gradient(135deg, #e98eb0, #c9a7ef);

    color: white;

    padding: 10px 18px;

    border-radius: 25px;

    font-size: 14px;

    font-weight: bold;
}


/* MAIN */

.container {

    width: 90%;

    max-width: 900px;

    margin: 45px auto;
}


/* HEADER */

.header {

    background: rgba(255,255,255,0.92);

    padding: 35px;

    border-radius: 28px;

    text-align: center;

    box-shadow: 0 15px 40px rgba(100,70,110,0.12);

    margin-bottom: 25px;
}

.icon {

    width: 65px;

    height: 65px;

    background: #e9f7df;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: auto;

    font-size: 30px;
}

h1 {

    margin-top: 15px;

    color: #624d70;
}

.subtitle {

    margin-top: 8px;

    color: #8d7d95;

    font-size: 14px;
}

.divider {

    width: 50px;

    height: 4px;

    background: linear-gradient(135deg, #e98eb0, #c9a7ef);

    border-radius: 10px;

    margin: 18px auto 0;
}


/* WELLNESS TIP */

.wellness-tip {

    background: linear-gradient(135deg, #fff8fb, #f7f1ff);

    border: 1px solid #f0dce8;

    padding: 22px;

    border-radius: 22px;

    margin-bottom: 25px;

    text-align: center;

    box-shadow: 0 10px 25px rgba(100,70,110,0.08);
}

.wellness-tip h2 {

    color: #624d70;

    font-size: 18px;

    margin-bottom: 8px;
}

.wellness-tip p {

    color: #817387;

    font-size: 14px;

    line-height: 1.6;
}


/* TIPS */

.tips-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 20px;
}

.tip-card {

    background: rgba(255,255,255,0.92);

    padding: 25px;

    border-radius: 23px;

    box-shadow: 0 10px 30px rgba(100,70,110,0.10);

    transition: 0.3s;

    border: 1px solid rgba(240,220,232,0.7);
}

.tip-card:hover {

    transform: translateY(-5px);

    box-shadow: 0 15px 35px rgba(100,70,110,0.14);
}

.tip-icon {

    width: 50px;

    height: 50px;

    background: #fff1f6;

    border-radius: 15px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 27px;

    margin-bottom: 15px;
}

.tip-card h2 {

    color: #624d70;

    font-size: 19px;

    margin-bottom: 10px;
}

.tip-card p {

    color: #817387;

    font-size: 14px;

    line-height: 1.7;
}

.tip-card ul {

    margin-top: 10px;

    padding-left: 20px;

    color: #817387;

    font-size: 14px;

    line-height: 1.8;
}

.tip-card li {

    margin-bottom: 2px;
}


/* DAILY REMINDER */

.daily-reminder {

    margin-top: 25px;

    background: linear-gradient(135deg, #fce8f1, #eee5ff);

    padding: 24px;

    border-radius: 22px;

    text-align: center;

    border: 1px solid #edd9e9;

}

.daily-reminder .reminder-icon {

    font-size: 28px;

    margin-bottom: 8px;
}

.daily-reminder h2 {

    color: #624d70;

    font-size: 18px;

    margin-bottom: 7px;
}

.daily-reminder p {

    color: #786980;

    font-size: 14px;

    line-height: 1.6;
}


/* NOTE */

.note {

    margin-top: 25px;

    background: rgba(255,255,255,0.92);

    padding: 22px;

    border-radius: 20px;

    text-align: center;

    color: #786980;

    font-size: 13px;

    line-height: 1.7;

    box-shadow: 0 10px 30px rgba(100,70,110,0.08);
}


/* BACK BUTTON */

.back-btn {

    display: block;

    width: fit-content;

    margin: 25px auto 0;

    text-decoration: none;

    background: linear-gradient(135deg, #e98eb0, #c9a7ef);

    color: white;

    padding: 13px 25px;

    border-radius: 25px;

    font-weight: bold;

    font-size: 14px;
}


/* MOBILE */

@media (max-width: 650px) {

    .tips-grid {

        grid-template-columns: 1fr;
    }

    .navbar {

        padding: 16px 5%;
    }

    .container {

        width: 92%;

        margin-top: 30px;
    }

    .header {

        padding: 28px 20px;
    }

    .logo {

        font-size: 21px;
    }

}

</style>

</head>


<body>


<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">
        🌙 Luna<span>Flow</span>
    </div>

    <a href="dashboard.php" class="dashboard-btn">
        Dashboard
    </a>

</div>


<!-- MAIN -->

<div class="container">


    <!-- HEADER -->

    <div class="header">

        <div class="icon">
            🥗
        </div>

        <h1>Nutrition Tips</h1>

        <p class="subtitle">
            Simple nutrition and hydration tips to support your overall wellness. 💗
        </p>

        <div class="divider"></div>

    </div>


    <!-- WELLNESS TIP -->

    <div class="wellness-tip">

        <h2>🌸 Your Wellness Tip</h2>

        <p>
            Small healthy choices every day can make a difference.
            Stay hydrated, eat balanced meals and listen to what your body needs. 💗
        </p>

    </div>


    <!-- TIPS GRID -->

    <div class="tips-grid">


        <!-- CARD 1 -->

        <div class="tip-card">

            <div class="tip-icon">
                🩸
            </div>

            <h2>Iron-Rich Foods</h2>

            <p>
                During menstruation, including iron-rich foods can help support
                your body's nutritional needs.
            </p>

            <ul>

                <li>Spinach and leafy greens</li>

                <li>Lentils and beans</li>

                <li>Sesame seeds</li>

                <li>Eggs</li>

            </ul>

        </div>


        <!-- CARD 2 -->

        <div class="tip-card">

            <div class="tip-icon">
                💧
            </div>

            <h2>Stay Hydrated</h2>

            <p>
                Drinking enough fluids throughout the day supports hydration
                and overall wellbeing.
            </p>

            <ul>

                <li>Drink water regularly</li>

                <li>Try coconut water</li>

                <li>Include water-rich fruits</li>

                <li>Limit excessive sugary drinks</li>

            </ul>

        </div>


        <!-- CARD 3 -->

        <div class="tip-card">

            <div class="tip-icon">
                🥜
            </div>

            <h2>Magnesium & Healthy Fats</h2>

            <p>
                Nuts, seeds and other nutrient-rich foods can be part of a
                balanced everyday diet.
            </p>

            <ul>

                <li>Almonds</li>

                <li>Walnuts</li>

                <li>Pumpkin seeds</li>

                <li>Avocado</li>

            </ul>

        </div>


        <!-- CARD 4 -->

        <div class="tip-card">

            <div class="tip-icon">
                🍓
            </div>

            <h2>Fruits & Vegetables</h2>

            <p>
                A variety of fruits and vegetables provides important vitamins,
                minerals and fibre.
            </p>

            <ul>

                <li>Fresh seasonal fruits</li>

                <li>Leafy vegetables</li>

                <li>Colourful vegetables</li>

                <li>Whole foods</li>

            </ul>

        </div>


        <!-- CARD 5 -->

        <div class="tip-card">

            <div class="tip-icon">
                🍚
            </div>

            <h2>Balanced Meals</h2>

            <p>
                Try to include a combination of carbohydrates, protein,
                vegetables and healthy fats in your meals.
            </p>

            <ul>

                <li>Whole grains</li>

                <li>Protein sources</li>

                <li>Vegetables</li>

                <li>Healthy fats</li>

            </ul>

        </div>


        <!-- CARD 6 -->

        <div class="tip-card">

            <div class="tip-icon">
                🌸
            </div>

            <h2>During Your Period</h2>

            <p>
                Choose nourishing foods that feel comfortable for you and
                maintain regular meals and hydration.
            </p>

            <ul>

                <li>Warm nutritious meals</li>

                <li>Iron-rich foods</li>

                <li>Enough fluids</li>

                <li>Fruits and vegetables</li>

            </ul>

        </div>


    </div>


    <!-- DAILY REMINDER -->

    <div class="daily-reminder">

        <div class="reminder-icon">
            💗
        </div>

        <h2>Be Kind to Your Body</h2>

        <p>
            You don't have to eat perfectly. Focus on regular,
            balanced meals and choose foods that make you feel good.
        </p>

    </div>


    <!-- NOTE -->

    <div class="note">

        💗 <strong>Remember:</strong> Nutrition needs can vary from person
        to person. These are general wellness tips and are not a substitute
        for personalised medical or dietary advice.

    </div>


    <!-- BACK -->

    <a href="dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>


</div>


</body>

</html>
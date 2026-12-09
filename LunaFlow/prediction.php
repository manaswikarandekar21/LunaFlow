<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$prediction = "";
$ovulation = "";
$cycle_length = "";

$user_id = $_SESSION["user_id"];
$today = date("Y-m-d");

/*
 * Get the latest VALID period record.
 *
 * Only records that have already occurred are considered.
 * Future period records are ignored.
 */
$sql = "SELECT start_date, end_date, cycle_length
        FROM period_records
        WHERE user_id = $user_id
        AND start_date <= '$today'
        AND end_date <= '$today'
        AND end_date >= start_date
        AND YEAR(start_date) = YEAR(end_date)
        ORDER BY start_date DESC, id DESC
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $last_period = $row["start_date"];
    $cycle_length = $row["cycle_length"];

    /*
     * Calculate estimated next period
     */
    $next_period = date(
        "Y-m-d",
        strtotime($last_period . " +" . $cycle_length . " days")
    );

    /*
     * Calculate estimated ovulation date
     */
    $ovulation_date = date(
        "Y-m-d",
        strtotime($next_period . " -14 days")
    );

    /*
     * Display dates in readable format
     */
    $prediction = date(
        "d F Y",
        strtotime($next_period)
    );

    $ovulation = date(
        "d F Y",
        strtotime($ovulation_date)
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - Prediction</title>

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


/* SOFT BACKGROUND */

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


/* MAIN */

.container {

    max-width: 700px;

    margin: 50px auto;

    padding: 20px;
}


/* MAIN CARD */

.box {

    background: rgba(255,255,255,0.94);

    padding: 40px;

    border-radius: 28px;

    border: 1px solid rgba(255,255,255,0.9);

    box-shadow:
        0 18px 50px rgba(121,74,111,0.12);

    text-align: center;
}


/* TITLE */

.divider {

    width: 45px;

    height: 4px;

    background: #e7a9ca;

    border-radius: 10px;

    margin: 0 auto 20px;
}


h1 {

    font-size: 30px;

    color: #543450;

    margin-bottom: 9px;
}


.subtitle {

    color: #91818f;

    font-size: 14px;

    margin-bottom: 28px;
}


/* DATE CARDS */

.date-card {

    margin-top: 18px;

    padding: 25px;

    background:
        linear-gradient(135deg, #fff3f9, #faf2fb);

    border: 1px solid #f0dfeb;

    border-radius: 20px;

    transition: 0.3s;
}


.date-card:hover {

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(192,90,165,0.08);
}


.date-card h2 {

    color: #c05aa5;

    font-size: 17px;

    margin-bottom: 10px;
}


.date {

    font-size: 24px;

    font-weight: bold;

    color: #543450;
}


/* INFO */

.info {

    margin-top: 22px;

    color: #91818f;

    font-size: 12px;

    line-height: 1.6;
}


/* EMPTY STATE */

.empty {

    padding: 25px;

    background: #fff4f9;

    border-radius: 18px;

    color: #765d72;

    font-size: 14px;

    line-height: 1.7;
}


.empty strong {

    color: #c05aa5;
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

    .box {

        padding: 28px 20px;

        border-radius: 23px;
    }

    h1 {

        font-size: 26px;
    }

    .date {

        font-size: 21px;
    }

}

</style>

</head>


<body>


<nav class="navbar">

    <div class="logo">
        🌙 LunaFlow
    </div>

    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

</nav>


<div class="container">


    <div class="box">


        <div class="divider"></div>


        <h1>
            🔮 Cycle Prediction
        </h1>


        <p class="subtitle">
            A simple estimate based on your saved cycle data. 💗
        </p>


        <?php if ($prediction != "") { ?>


            <div class="date-card">

                <h2>
                    🩸 Estimated Next Period
                </h2>

                <p class="date">
                    <?php echo $prediction; ?>
                </p>

            </div>


            <div class="date-card">

                <h2>
                    🌸 Estimated Ovulation
                </h2>

                <p class="date">
                    <?php echo $ovulation; ?>
                </p>

            </div>


            <p class="info">

                Based on your saved cycle length of
                <strong><?php echo $cycle_length; ?> days</strong>.

                <br>

                These dates are estimates and may vary from cycle to cycle.

            </p>


        <?php } else { ?>


            <div class="empty">

                <strong>No valid period record found.</strong>

                <br>

                Please add a completed period record with dates that
                have already occurred to see your estimated cycle dates. 🌸

            </div>

        <?php } ?>


    </div>


</div>


</body>

</html>
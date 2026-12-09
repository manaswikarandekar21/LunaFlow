<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$alert = "";

$sql = "SELECT start_date, cycle_length 
        FROM period_records 
        WHERE user_id = " . $_SESSION["user_id"] . "
        ORDER BY id DESC 
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $last_period = $row["start_date"];
    $cycle_length = $row["cycle_length"];

    $next_period = date(
        "Y-m-d",
        strtotime($last_period . " +" . $cycle_length . " days")
    );

    $today = date("Y-m-d");

    $days_left = floor(
        (strtotime($next_period) - strtotime($today)) / 86400
    );

    if ($days_left > 0) {

        $alert = "Your estimated next period is in " . $days_left . " days. 💗";

    } elseif ($days_left == 0) {

        $alert = "Your estimated period may start today. 🩸";

    } else {

        $alert = "Your estimated period date has passed. 🌸";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - Alerts</title>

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


.logo span {
    color: #8e477e;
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


/* CONTAINER */

.container {

    max-width: 650px;

    margin: 60px auto;

    padding: 20px;
}


/* MAIN CARD */

.box {

    background: rgba(255,255,255,0.94);

    padding: 42px;

    border-radius: 28px;

    border: 1px solid rgba(255,255,255,0.9);

    box-shadow:
        0 18px 50px rgba(121,74,111,0.12);

    text-align: center;
}


/* ICON */

.icon {

    width: 75px;

    height: 75px;

    margin: 0 auto 22px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #fff1f8;

    border-radius: 50%;

    font-size: 35px;

    box-shadow:
        0 8px 20px rgba(192,90,165,0.08);
}


/* DIVIDER */

.divider {

    width: 45px;

    height: 4px;

    background: #e7a9ca;

    border-radius: 10px;

    margin: 0 auto 20px;
}


/* HEADING */

h1 {

    font-size: 29px;

    color: #543450;

    margin-bottom: 10px;
}


.subtitle {

    color: #91818f;

    font-size: 14px;

    line-height: 1.6;

    margin-bottom: 25px;
}


/* ALERT */

.alert {

    margin-top: 20px;

    padding: 23px 20px;

    background:
        linear-gradient(135deg, #fff1f8, #f9f0fb);

    border: 1px solid #f0dce9;

    border-radius: 19px;

    font-size: 18px;

    line-height: 1.5;

    font-weight: 600;

    color: #c05aa5;

    box-shadow:
        0 8px 20px rgba(192,90,165,0.07);
}


/* INFO */

.info {

    margin-top: 20px;

    color: #91818f;

    font-size: 13px;

    line-height: 1.6;
}


/* EMPTY STATE */

.empty-state {

    background: #fff5fa;

    border-radius: 17px;

    padding: 22px;

    color: #b34f78;

    font-size: 14px;

    line-height: 1.6;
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

        margin: 35px auto;

        padding: 15px;
    }

    .box {

        padding: 32px 22px;

        border-radius: 23px;
    }

    h1 {

        font-size: 26px;
    }

    .alert {

        font-size: 16px;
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


<!-- MAIN -->

<div class="container">


    <div class="box">


        <div class="icon">
            🔔
        </div>


        <div class="divider"></div>


        <h1>
            Cycle Alerts
        </h1>


        <p class="subtitle">
            Stay updated with your upcoming cycle. 🌸
        </p>


        <?php if ($alert != "") { ?>


            <div class="alert">

                <?php echo $alert; ?>

            </div>


            <p class="info">

                This alert is based on your saved cycle length.
                Your actual cycle may vary. 💗

            </p>


        <?php } else { ?>

            <div class="empty-state">

                🌸 No period record found.

                <br><br>

                Please add a period record first to receive
                your cycle alert.

            </div>


        <?php } ?>


    </div>


</div>


</body>

</html>
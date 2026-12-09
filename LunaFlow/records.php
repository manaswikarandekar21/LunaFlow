<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];


/* =========================
   GET PERIOD RECORDS
   ========================= */

$period_sql = "SELECT start_date, end_date, cycle_length
               FROM period_records
               WHERE user_id = '$user_id'
               ORDER BY start_date DESC";

$period_result = $conn->query($period_sql);


/* =========================
   GET MOOD & SYMPTOM RECORDS
   ========================= */

$mood_sql = "SELECT record_date, mood, symptoms
             FROM mood_records
             WHERE user_id = '$user_id'
             ORDER BY record_date DESC";

$mood_result = $conn->query($mood_sql);


/* =========================
   GET LIFESTYLE RECORDS
   ========================= */

$lifestyle_sql = "SELECT record_date, water_intake, sleep_hours,
                         exercise, meals, stress_level
                  FROM lifestyle_records
                  WHERE user_id = '$user_id'
                  ORDER BY record_date DESC";

$lifestyle_result = $conn->query($lifestyle_sql);


/* =========================
   RECORD COUNTS
   ========================= */

$period_count = 0;
$mood_count = 0;
$lifestyle_count = 0;


/* Count period records */

$count_period_sql = "SELECT COUNT(*) AS total
                     FROM period_records
                     WHERE user_id = '$user_id'";

$count_period_result = $conn->query($count_period_sql);

if ($count_period_result) {

    $period_count = $count_period_result->fetch_assoc()["total"];

}


/* Count mood records */

$count_mood_sql = "SELECT COUNT(*) AS total
                   FROM mood_records
                   WHERE user_id = '$user_id'";

$count_mood_result = $conn->query($count_mood_sql);

if ($count_mood_result) {

    $mood_count = $count_mood_result->fetch_assoc()["total"];

}


/* Count lifestyle records */

$count_lifestyle_sql = "SELECT COUNT(*) AS total
                        FROM lifestyle_records
                        WHERE user_id = '$user_id'";

$count_lifestyle_result = $conn->query($count_lifestyle_sql);

if ($count_lifestyle_result) {

    $lifestyle_count = $count_lifestyle_result->fetch_assoc()["total"];

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - My Records</title>

<style>

* {

    box-sizing: border-box;

    margin: 0;

    padding: 0;

    font-family: Arial, sans-serif;

}


body {

    min-height: 100vh;

    background:
        radial-gradient(circle at 10% 15%, #f7d6e7 0%, transparent 25%),
        radial-gradient(circle at 90% 85%, #e4d6f2 0%, transparent 25%),
        linear-gradient(135deg, #fff9fc, #f7edf7);

    color: #543450;

    padding-bottom: 50px;
}


/* NAVBAR */

.navbar {

    width: 100%;

    padding: 18px 7%;

    background: rgba(255,255,255,0.88);

    backdrop-filter: blur(10px);

    display: flex;

    justify-content: space-between;

    align-items: center;

    position: sticky;

    top: 0;

    z-index: 10;

    box-shadow: 0 4px 20px rgba(100,60,90,0.05);
}


.logo {

    font-size: 25px;

    font-weight: 700;

    color: #c05aa5;
}


.logo span {

    color: #8e477e;
}


.dashboard-btn {

    text-decoration: none;

    background: #f7e5f1;

    color: #9c4d88;

    padding: 10px 18px;

    border-radius: 20px;

    font-size: 13px;

    font-weight: 600;

    transition: 0.3s;
}


.dashboard-btn:hover {

    background: #efd5e7;

    transform: translateY(-2px);
}


/* MAIN */

.container {

    width: 90%;

    max-width: 850px;

    margin: 50px auto;
}


/* HEADER */

.page-header {

    text-align: center;

    margin-bottom: 30px;
}


.page-header h1 {

    font-size: 32px;

    color: #543450;

    margin-bottom: 10px;
}


.page-header p {

    color: #91818f;

    font-size: 14px;

    line-height: 1.6;
}


.divider {

    width: 45px;

    height: 4px;

    background: #e7a9ca;

    border-radius: 10px;

    margin: 18px auto 0;
}


/* SUMMARY */

.summary {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 15px;

    margin-bottom: 35px;
}


.summary-card {

    background: rgba(255,255,255,0.92);

    padding: 20px 10px;

    border-radius: 20px;

    text-align: center;

    box-shadow: 0 10px 25px rgba(121,74,111,0.08);

    border: 1px solid #f3e5ee;
}


.summary-icon {

    font-size: 25px;

    margin-bottom: 7px;
}


.summary-number {

    font-size: 24px;

    font-weight: bold;

    color: #a14f89;
}


.summary-label {

    margin-top: 5px;

    color: #91818f;

    font-size: 12px;
}


/* SECTION */

.section {

    margin-bottom: 35px;
}


.section-title {

    font-size: 20px;

    color: #704867;

    margin-bottom: 16px;
}


/* RECORD CARD */

.record-card {

    background: rgba(255,255,255,0.94);

    padding: 22px;

    border-radius: 22px;

    margin-bottom: 15px;

    border: 1px solid rgba(255,255,255,0.9);

    box-shadow: 0 12px 35px rgba(121,74,111,0.09);

    transition: 0.3s;
}


.record-card:hover {

    transform: translateY(-2px);

    box-shadow: 0 16px 40px rgba(121,74,111,0.12);
}


/* RECORD INFORMATION */

.record-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 9px 0;

    border-bottom: 1px solid #f3e8f0;

    font-size: 14px;
}


.record-row:last-child {

    border-bottom: none;
}


.record-label {

    color: #91818f;

    font-size: 13px;
}


.record-value {

    color: #543450;

    font-weight: 600;

    text-align: right;
}


/* EMPTY STATE */

.empty-box {

    background: rgba(255,255,255,0.75);

    padding: 25px;

    border-radius: 20px;

    text-align: center;

    color: #91818f;

    font-size: 14px;

    line-height: 1.6;
}


/* BACK BUTTON */

.back-button {

    display: block;

    width: 220px;

    margin: 35px auto 0;

    padding: 14px;

    text-align: center;

    text-decoration: none;

    color: white;

    font-size: 14px;

    font-weight: 600;

    border-radius: 15px;

    background: linear-gradient(135deg,#c05aa5,#d979b2);

    box-shadow: 0 8px 20px rgba(192,90,165,0.18);

    transition: 0.3s;
}


.back-button:hover {

    transform: translateY(-2px);

    box-shadow: 0 12px 25px rgba(192,90,165,0.25);
}


/* MOBILE */

@media (max-width: 650px) {

    .summary {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 600px) {

    .container {

        width: 92%;

        margin: 40px auto;
    }


    .page-header h1 {

        font-size: 27px;
    }


    .record-card {

        padding: 18px;
    }


    .record-row {

        flex-direction: column;

        align-items: flex-start;

        gap: 4px;
    }


    .record-value {

        text-align: left;
    }


    .logo {

        font-size: 21px;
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


    <a href="dashboard.php" class="dashboard-btn">

        Dashboard

    </a>

</nav>


<!-- MAIN -->

<div class="container">


    <!-- HEADER -->

    <div class="page-header">

        <h1>
            📖 My Records
        </h1>

        <p>
            Your saved cycle, mood, symptoms and lifestyle history. 💗
        </p>

        <div class="divider"></div>

    </div>


    <!-- SUMMARY -->

    <div class="summary">


        <div class="summary-card">

            <div class="summary-icon">
                🩸
            </div>

            <div class="summary-number">
                <?php echo $period_count; ?>
            </div>

            <div class="summary-label">
                Period Records
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                💗
            </div>

            <div class="summary-number">
                <?php echo $mood_count; ?>
            </div>

            <div class="summary-label">
                Mood Check-ins
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-icon">
                🌿
            </div>

            <div class="summary-number">
                <?php echo $lifestyle_count; ?>
            </div>

            <div class="summary-label">
                Lifestyle Records
            </div>

        </div>


    </div>


    <!-- PERIOD HISTORY -->

    <div class="section">

        <h2 class="section-title">
            🩸 Period History
        </h2>


        <?php

        if ($period_result && $period_result->num_rows > 0) {

            while ($row = $period_result->fetch_assoc()) {

        ?>

            <div class="record-card">

                <div class="record-row">

                    <span class="record-label">
                        Period Start
                    </span>

                    <span class="record-value">

                        <?php

                        echo date(
                            "d/m/Y",
                            strtotime($row["start_date"])
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Period End
                    </span>

                    <span class="record-value">

                        <?php

                        echo date(
                            "d/m/Y",
                            strtotime($row["end_date"])
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Cycle Length
                    </span>

                    <span class="record-value">

                        <?php

                        echo htmlspecialchars(
                            $row["cycle_length"]
                        );

                        ?>

                        days

                    </span>

                </div>

            </div>

        <?php

            }

        } else {

        ?>

            <div class="empty-box">

                No period records found yet. 🌸

                <br>

                Add your first period record from the
                Period Tracker.

            </div>

        <?php

        }

        ?>

    </div>


    <!-- MOOD & SYMPTOMS HISTORY -->

    <div class="section">

        <h2 class="section-title">
            💗 Mood & Symptoms History
        </h2>


        <?php

        if ($mood_result && $mood_result->num_rows > 0) {

            while ($row = $mood_result->fetch_assoc()) {

        ?>

            <div class="record-card">

                <div class="record-row">

                    <span class="record-label">
                        Date
                    </span>

                    <span class="record-value">

                        <?php

                        echo date(
                            "d/m/Y",
                            strtotime($row["record_date"])
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Mood
                    </span>

                    <span class="record-value">

                        <?php

                        echo htmlspecialchars(
                            $row["mood"]
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Symptoms
                    </span>

                    <span class="record-value">

                        <?php

                        echo htmlspecialchars(
                            $row["symptoms"]
                        );

                        ?>

                    </span>

                </div>

            </div>

        <?php

            }

        } else {

        ?>

            <div class="empty-box">

                No mood or symptom records found yet. 🌷

                <br>

                Add a check-in from the
                Mood & Symptoms module.

            </div>

        <?php

        }

        ?>

    </div>


    <!-- LIFESTYLE HISTORY -->

    <div class="section">

        <h2 class="section-title">
            🌿 Lifestyle History
        </h2>


        <?php

        if ($lifestyle_result && $lifestyle_result->num_rows > 0) {

            while ($row = $lifestyle_result->fetch_assoc()) {

        ?>

            <div class="record-card">


                <div class="record-row">

                    <span class="record-label">
                        Date
                    </span>

                    <span class="record-value">

                        <?php

                        echo date(
                            "d/m/Y",
                            strtotime($row["record_date"])
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Water Intake
                    </span>

                    <span class="record-value">

                        💧

                        <?php

                        echo htmlspecialchars(
                            $row["water_intake"]
                        );

                        ?>

                        glasses

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Sleep
                    </span>

                    <span class="record-value">

                        😴

                        <?php

                        echo htmlspecialchars(
                            $row["sleep_hours"]
                        );

                        ?>

                        hours

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Exercise
                    </span>

                    <span class="record-value">

                        🏃‍♀️

                        <?php

                        echo htmlspecialchars(
                            $row["exercise"]
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Meals
                    </span>

                    <span class="record-value">

                        🍎

                        <?php

                        echo htmlspecialchars(
                            $row["meals"]
                        );

                        ?>

                    </span>

                </div>


                <div class="record-row">

                    <span class="record-label">
                        Stress
                    </span>

                    <span class="record-value">

                        🧘‍♀️

                        <?php

                        echo htmlspecialchars(
                            $row["stress_level"]
                        );

                        ?>

                    </span>

                </div>


            </div>

        <?php

            }

        } else {

        ?>

            <div class="empty-box">

                No lifestyle records found yet. 🌿

                <br>

                Start tracking your daily habits from the
                Lifestyle Tracker.

            </div>

        <?php

        }

        ?>

    </div>


    <!-- BACK BUTTON -->

    <a href="dashboard.php" class="back-button">

        ← Back to Dashboard

    </a>


</div>

</body>

</html>
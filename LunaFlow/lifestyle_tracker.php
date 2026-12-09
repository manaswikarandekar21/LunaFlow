<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = $_SESSION["user_id"];

/* SAVE LIFESTYLE RECORD */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $record_date = $_POST["record_date"];
    $water_intake = $_POST["water_intake"];
    $sleep_hours = $_POST["sleep_hours"];
    $exercise = $_POST["exercise"];
    $meals = $_POST["meals"];
    $stress_level = $_POST["stress_level"];

    $sql = "INSERT INTO lifestyle_records
            (user_id, record_date, water_intake, sleep_hours, exercise, meals, stress_level)
            VALUES
            ('$user_id', '$record_date', '$water_intake', '$sleep_hours',
             '$exercise', '$meals', '$stress_level')";

    if ($conn->query($sql) === TRUE) {
        $message = "Lifestyle record saved successfully! 🌿💗";
    } else {
        $message = "Something went wrong. Please try again.";
    }
}


/* GET SAVED RECORDS */

$sql = "SELECT * FROM lifestyle_records
        WHERE user_id = '$user_id'
        ORDER BY record_date DESC";

$result = $conn->query($sql);


/* CALCULATE PROGRESS */

$total_records = 0;
$total_water = 0;
$total_sleep = 0;
$exercise_days = 0;

if ($result && $result->num_rows > 0) {

    $total_records = $result->num_rows;

    while ($row = $result->fetch_assoc()) {

        $total_water += (int)$row["water_intake"];
        $total_sleep += (float)$row["sleep_hours"];

        if ($row["exercise"] != "None") {
            $exercise_days++;
        }
    }

    $average_water = round($total_water / $total_records, 1);
    $average_sleep = round($total_sleep / $total_records, 1);

    /* Run query again for history */
    $result = $conn->query($sql);

} else {

    $average_water = 0;
    $average_sleep = 0;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Lifestyle Tracker | LunaFlow</title>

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


/* BACKGROUND */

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

.card {

    background: rgba(255,255,255,0.92);

    padding: 35px;

    border-radius: 28px;

    box-shadow: 0 15px 40px rgba(100,70,110,0.12);
}


/* HEADER */

.header {

    text-align: center;

    margin-bottom: 25px;
}

.icon {

    width: 65px;

    height: 65px;

    background: #e8f7e9;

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

    margin: 18px auto;
}


/* FORM */

.form-group {

    margin-bottom: 18px;
}

label {

    display: block;

    margin-bottom: 7px;

    font-size: 14px;

    font-weight: bold;

    color: #66556f;
}

input,
select {

    width: 100%;

    padding: 13px 15px;

    border: 1px solid #eadbea;

    border-radius: 13px;

    outline: none;

    background: #fffafd;

    font-size: 14px;
}

input:focus,
select:focus {

    border-color: #df91b1;
}

.save-btn {

    width: 100%;

    border: none;

    padding: 14px;

    border-radius: 25px;

    background: linear-gradient(135deg, #e98eb0, #c9a7ef);

    color: white;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;
}

.save-btn:hover {

    opacity: 0.9;
}


/* MESSAGE */

.message {

    text-align: center;

    background: #fce7f0;

    color: #9b5270;

    padding: 12px;

    border-radius: 12px;

    margin-bottom: 20px;

    font-size: 14px;
}


/* PROGRESS */

.progress-section {

    margin-top: 35px;
}

.progress-section h2 {

    color: #624d70;

    margin-bottom: 15px;
}

.progress-grid {

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 12px;
}

.progress-box {

    background: linear-gradient(135deg, #fff7fb, #f8f1ff);

    border: 1px solid #f0dce8;

    padding: 18px 10px;

    border-radius: 18px;

    text-align: center;
}

.progress-icon {

    font-size: 24px;

    margin-bottom: 7px;
}

.progress-number {

    font-size: 22px;

    font-weight: bold;

    color: #a15c8b;
}

.progress-label {

    font-size: 11px;

    color: #897a91;

    margin-top: 5px;
}


/* RECORDS */

.records {

    margin-top: 35px;
}

.records h2 {

    color: #624d70;

    margin-bottom: 15px;
}

.record-item {

    background: #fff7fb;

    border: 1px solid #f0dce8;

    padding: 18px;

    border-radius: 18px;

    margin-bottom: 12px;

    line-height: 1.8;

    font-size: 14px;

    color: #796a82;
}

.record-date {

    font-weight: bold;

    color: #694f76;

    font-size: 16px;

    margin-bottom: 5px;
}

.empty {

    text-align: center;

    padding: 20px;

    color: #9a8b9f;

    background: #faf5fa;

    border-radius: 15px;

    font-size: 14px;
}


/* MOBILE */

@media (max-width: 700px) {

    .progress-grid {

        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {

    .navbar {

        padding: 16px 5%;
    }

    .container {

        width: 92%;

        margin-top: 30px;
    }

    .card {

        padding: 25px 20px;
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

    <div class="card">


        <!-- HEADER -->

        <div class="header">

            <div class="icon">
                🌿
            </div>

            <h1>Lifestyle Tracker</h1>

            <p class="subtitle">
                Track your daily habits and take care of your overall wellness. 💗
            </p>

            <div class="divider"></div>

        </div>


        <!-- MESSAGE -->

        <?php if ($message != "") { ?>

            <div class="message">
                <?php echo $message; ?>
            </div>

        <?php } ?>


        <!-- FORM -->

        <form method="POST">


            <div class="form-group">

                <label>Record Date</label>

                <input
                    type="date"
                    name="record_date"
                    required
                >

            </div>


            <div class="form-group">

                <label>Water Intake 💧</label>

                <select name="water_intake" required>

                    <option value="">Select glasses</option>

                    <option value="1">1 glass</option>
                    <option value="2">2 glasses</option>
                    <option value="3">3 glasses</option>
                    <option value="4">4 glasses</option>
                    <option value="5">5 glasses</option>
                    <option value="6">6 glasses</option>
                    <option value="7">7 glasses</option>
                    <option value="8">8 glasses</option>
                    <option value="9">9 glasses</option>
                    <option value="10">10+ glasses</option>

                </select>

            </div>


            <div class="form-group">

                <label>Sleep Hours 😴</label>

                <input
                    type="number"
                    name="sleep_hours"
                    min="0"
                    max="24"
                    step="0.5"
                    placeholder="e.g. 7.5"
                    required
                >

            </div>


            <div class="form-group">

                <label>Exercise 🏃‍♀️</label>

                <select name="exercise" required>

                    <option value="">Select activity</option>

                    <option value="None">No exercise</option>

                    <option value="Walking">🚶 Walking</option>

                    <option value="Yoga">🧘‍♀️ Yoga</option>

                    <option value="Gym">🏋️ Gym / Strength Training</option>

                    <option value="Running">🏃 Running</option>

                    <option value="Cycling">🚴 Cycling</option>

                    <option value="Dance">💃 Dance</option>

                </select>

            </div>


            <div class="form-group">

                <label>Meals 🍎</label>

                <select name="meals" required>

                    <option value="">Select your meals</option>

                    <option value="Healthy">🥗 Mostly Healthy</option>

                    <option value="Balanced">🍱 Balanced</option>

                    <option value="Mixed">🍕 Mixed</option>

                    <option value="Skipped Meals">⚠️ Skipped Meals</option>

                </select>

            </div>


            <div class="form-group">

                <label>Stress Level 🧘‍♀️</label>

                <select name="stress_level" required>

                    <option value="">Select stress level</option>

                    <option value="Low">😊 Low</option>

                    <option value="Moderate">🙂 Moderate</option>

                    <option value="High">😣 High</option>

                </select>

            </div>


            <button type="submit" class="save-btn">
                Save Lifestyle Record 🌿
            </button>

        </form>


        <!-- PROGRESS -->

        <div class="progress-section">

            <h2>My Daily Progress 🌸</h2>

            <div class="progress-grid">

                <div class="progress-box">

                    <div class="progress-icon">📅</div>

                    <div class="progress-number">
                        <?php echo $total_records; ?>
                    </div>

                    <div class="progress-label">
                        Days Tracked
                    </div>

                </div>


                <div class="progress-box">

                    <div class="progress-icon">💧</div>

                    <div class="progress-number">
                        <?php echo $average_water; ?>
                    </div>

                    <div class="progress-label">
                        Avg. Water / Day
                    </div>

                </div>


                <div class="progress-box">

                    <div class="progress-icon">😴</div>

                    <div class="progress-number">
                        <?php echo $average_sleep; ?>h
                    </div>

                    <div class="progress-label">
                        Avg. Sleep
                    </div>

                </div>


                <div class="progress-box">

                    <div class="progress-icon">🏃‍♀️</div>

                    <div class="progress-number">
                        <?php echo $exercise_days; ?>
                    </div>

                    <div class="progress-label">
                        Exercise Days
                    </div>

                </div>

            </div>

        </div>


        <!-- SAVED RECORDS -->

        <div class="records">

            <h2>My Lifestyle History 🌸</h2>


            <?php

            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

            ?>

                    <div class="record-item">

                        <div class="record-date">

                            📅

                            <?php
                            echo date(
                                "d/m/Y",
                                strtotime($row["record_date"])
                            );
                            ?>

                        </div>

                        💧 Water:
                        <?php echo htmlspecialchars($row["water_intake"]); ?>
                        glasses

                        <br>

                        😴 Sleep:
                        <?php echo htmlspecialchars($row["sleep_hours"]); ?>
                        hours

                        <br>

                        🏃‍♀️ Exercise:
                        <?php echo htmlspecialchars($row["exercise"]); ?>

                        <br>

                        🍎 Meals:
                        <?php echo htmlspecialchars($row["meals"]); ?>

                        <br>

                        🧘‍♀️ Stress:
                        <?php echo htmlspecialchars($row["stress_level"]); ?>

                    </div>

            <?php

                }

            } else {

            ?>

                <div class="empty">
                    No lifestyle records yet. Start tracking your day! 🌿💗
                </div>

            <?php } ?>

        </div>


    </div>

</div>


</body>

</html>
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $cycle_length = $_POST["cycle_length"];
    $user_id = $_SESSION["user_id"];

    $today = date("Y-m-d");

    /*
     * VALIDATION 1:
     * Start date cannot be in the future
     */
    if ($start_date > $today) {

        $message = "Period start date cannot be in the future. Please select a date that has already occurred. 💭";
        $message_type = "error";

    }

    /*
     * VALIDATION 2:
     * End date cannot be in the future
     */
    elseif ($end_date > $today) {

        $message = "Period end date cannot be in the future. Please select a valid date. 💭";
        $message_type = "error";

    }

    /*
     * VALIDATION 3:
     * End date cannot be before start date
     */
    elseif ($end_date < $start_date) {

        $message = "Period end date cannot be before the start date. Please check your dates. 💭";
        $message_type = "error";

    }

    /*
     * VALIDATION 4:
     * Start and end date must be in the same year
     */
    elseif (date("Y", strtotime($start_date)) != date("Y", strtotime($end_date))) {

        $message = "Start date and end date must be within the same year. 💭";
        $message_type = "error";

    }

    /*
     * VALIDATION 5:
     * Period duration should not be more than 10 days
     */
    else {

        $start = new DateTime($start_date);
        $end = new DateTime($end_date);

        $duration = $start->diff($end)->days + 1;

        if ($duration > 10) {

            $message = "Period duration cannot be more than 10 days. Please check your dates. 💭";
            $message_type = "error";

        }

        /*
         * VALIDATION 6:
         * Cycle length should be between 21 and 40 days
         */
        elseif ($cycle_length < 21 || $cycle_length > 40) {

            $message = "Cycle length should be between 21 and 40 days. 💭";
            $message_type = "error";

        }

        /*
         * ALL VALIDATIONS PASSED
         */
        else {

            $sql = "INSERT INTO period_records 
                    (start_date, end_date, cycle_length, user_id)
                    VALUES ('$start_date', '$end_date', '$cycle_length', '$user_id')";

            if ($conn->query($sql) === TRUE) {

                $message = "Period record saved successfully! 💗";
                $message_type = "success";

            } else {

                $message = "Something went wrong. Please try again 🥲";
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - Period Tracker</title>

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

    max-width: 650px;

    margin: 55px auto;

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

/* CARD */

.tracker-card {

    background: rgba(255,255,255,0.94);

    padding: 35px;

    border-radius: 28px;

    box-shadow: 0 20px 60px rgba(121,74,111,0.12);

    border: 1px solid rgba(255,255,255,0.9);
}

/* FORM */

.form-group {

    margin-bottom: 22px;
}

.form-group label {

    display: block;

    color: #5b3659;

    font-size: 13px;

    font-weight: 600;

    margin-bottom: 8px;
}

.form-group input {

    width: 100%;

    padding: 14px 16px;

    border: 1px solid #eadbe7;

    border-radius: 14px;

    background: #fffafd;

    outline: none;

    font-size: 14px;

    color: #543450;

    transition: 0.3s;
}

.form-group input:focus {

    border-color: #c05aa5;

    background: white;

    box-shadow: 0 0 0 4px rgba(192,90,165,0.08);
}

/* SAVE BUTTON */

.save-btn {

    width: 100%;

    border: none;

    padding: 15px;

    margin-top: 5px;

    border-radius: 16px;

    background: linear-gradient(135deg,#c05aa5,#d979b2);

    color: white;

    font-size: 15px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;

    box-shadow: 0 8px 20px rgba(192,90,165,0.18);
}

.save-btn:hover {

    transform: translateY(-2px);

    box-shadow: 0 12px 25px rgba(192,90,165,0.25);
}

/* MESSAGE */

.message {

    padding: 12px;

    border-radius: 12px;

    margin-bottom: 20px;

    text-align: center;

    font-size: 13px;
}

/* ERROR MESSAGE */

.message.error {

    background: #fff1f6;

    color: #b34f78;
}

/* SUCCESS MESSAGE */

.message.success {

    background: #f1fff7;

    color: #4d8b68;
}

/* INFO */

.info-box {

    margin-top: 22px;

    padding: 16px;

    background: #faf3f8;

    border-radius: 15px;

    color: #8d7888;

    font-size: 12px;

    line-height: 1.6;

    text-align: center;
}

/* MOBILE */

@media (max-width: 600px) {

    .container {

        width: 92%;

        margin: 40px auto;
    }

    .tracker-card {

        padding: 25px 20px;

        border-radius: 24px;
    }

    .page-header h1 {

        font-size: 27px;
    }

    .navbar {

        padding: 16px 5%;
    }

    .logo {

        font-size: 22px;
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


<!-- MAIN CONTENT -->

<div class="container">

    <div class="page-header">

        <h1>
            📅 Track your cycle
        </h1>

        <p>
            Keep your period information organized and easy to track. 💗
        </p>

        <div class="divider"></div>

    </div>


    <div class="tracker-card">

        <?php if ($message != "") { ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>

        <?php } ?>


        <form method="POST">

            <!-- START DATE -->

            <div class="form-group">

                <label>
                    🩸 Period Start Date
                </label>

                <input
                    type="date"
                    name="start_date"
                    max="<?php echo date('Y-m-d'); ?>"
                    required
                >

            </div>


            <!-- END DATE -->

            <div class="form-group">

                <label>
                    🌸 Period End Date
                </label>

                <input
                    type="date"
                    name="end_date"
                    max="<?php echo date('Y-m-d'); ?>"
                    required
                >

            </div>


            <!-- CYCLE LENGTH -->

            <div class="form-group">

                <label>
                    🔄 Cycle Length (days)
                </label>

                <input
                    type="number"
                    name="cycle_length"
                    min="21"
                    max="40"
                    placeholder="e.g. 28"
                    required
                >

            </div>


            <!-- SAVE -->

            <button
                type="submit"
                class="save-btn"
            >
                Save Period Record 💗
            </button>

        </form>


        <div class="info-box">

            Your cycle information will be used to provide
            estimated period dates, alerts and cycle-based
            recommendations. 🌙

        </div>

    </div>

</div>

</body>
</html>
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mood = $_POST["mood"];
    $symptoms = $_POST["symptoms"];

    $today = date("Y-m-d");
    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO mood_records
        (mood, symptoms, record_date, user_id)
        VALUES ('$mood', '$symptoms', '$today', '$user_id')";

    if ($conn->query($sql) === TRUE) {
        $message = "Mood & symptoms saved successfully! 💗";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - Mood & Symptoms</title>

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


/* SOFT BACKGROUND SHAPES */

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


/* CONTAINER */

.container {

    max-width: 650px;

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

    text-align: center;

    font-size: 30px;

    color: #543450;

    margin-bottom: 9px;
}


.subtitle {

    text-align: center;

    color: #91818f;

    font-size: 14px;

    line-height: 1.5;

    margin-bottom: 28px;
}


/* SUCCESS MESSAGE */

.message {

    margin-bottom: 22px;

    padding: 12px 15px;

    background: #fff0f6;

    border-radius: 13px;

    text-align: center;

    color: #b34f78;

    font-size: 13px;

    font-weight: 600;
}


/* FORM */

label {

    display: block;

    margin-bottom: 8px;

    color: #5b3659;

    font-size: 13px;

    font-weight: 600;
}


select,
textarea {

    width: 100%;

    padding: 14px 15px;

    border: 1px solid #eadbe7;

    border-radius: 14px;

    background: #fffafd;

    outline: none;

    color: #543450;

    font-size: 14px;

    transition: 0.3s;
}


select {

    margin-bottom: 22px;

    cursor: pointer;
}


textarea {

    height: 120px;

    resize: vertical;

    margin-bottom: 3px;
}


textarea::placeholder {

    color: #b7a9b4;
}


select:focus,
textarea:focus {

    border-color: #c05aa5;

    background: white;

    box-shadow:
        0 0 0 4px rgba(192,90,165,0.08);
}


/* BUTTON */

button {

    width: 100%;

    margin-top: 22px;

    padding: 15px;

    border: none;

    border-radius: 16px;

    background:
        linear-gradient(135deg, #c05aa5, #d979b2);

    color: white;

    font-size: 15px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;

    box-shadow:
        0 8px 20px rgba(192,90,165,0.18);
}


button:hover {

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

    .box {

        padding: 28px 22px;

        border-radius: 23px;
    }

    h1 {

        font-size: 26px;
    }

}

</style>

</head>


<body>


<nav class="navbar">

    <div class="logo">
        🌙 Luna<span>Flow</span>
    </div>

    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

</nav>


<div class="container">


    <div class="box">


        <div class="divider"></div>


        <h1>
            💗 Mood & Symptoms
        </h1>


        <p class="subtitle">
            Check in with yourself and track how you're feeling.
        </p>


        <?php if ($message != "") { ?>

            <div class="message">
                <?php echo $message; ?>
            </div>

        <?php } ?>


        <form method="POST">


            <label>
                How are you feeling today?
            </label>


            <select name="mood" required>

                <option value="">
                    Choose your mood
                </option>

                <option value="Happy">
                    😊 Happy
                </option>

                <option value="Calm">
                    😌 Calm
                </option>

                <option value="Energetic">
                    ⚡ Energetic
                </option>

                <option value="Sad">
                    😔 Sad
                </option>

                <option value="Irritated">
                    😤 Irritated
                </option>

                <option value="Anxious">
                    😟 Anxious
                </option>

                <option value="Tired">
                    😴 Tired
                </option>

            </select>


            <label>
                What symptoms are you experiencing?
            </label>


            <textarea
                name="symptoms"
                placeholder="e.g. cramps, headache, bloating..."
                required
            ></textarea>


            <button type="submit">
                Save My Check-in 💗
            </button>


        </form>


    </div>


</div>


</body>

</html>
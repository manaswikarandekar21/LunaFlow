<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$phase = "";
$exercises = [];
$message = "";

$user_id = $_SESSION["user_id"];
$today = date("Y-m-d");

/*
 * Get the latest VALID period record.
 * Future/incomplete records are ignored.
 */
$sql = "SELECT start_date, cycle_length
        FROM period_records
        WHERE user_id = $user_id
        AND start_date <= '$today'
        ORDER BY start_date DESC, id DESC
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $last_period = $row["start_date"];
    $cycle_length = (int)$row["cycle_length"];

    $days_since_period = floor(
        (strtotime($today) - strtotime($last_period)) / 86400
    );

    /*
     * MENSTRUAL PHASE
     */
    if ($days_since_period < 5) {

        $phase = "Menstrual Phase 🩸";

        $exercises = [

            [
                "name" => "Walking",
                "emoji" => "🚶‍♀️",
                "type" => "walking"
            ],

            [
                "name" => "Gentle Yoga",
                "emoji" => "🧘‍♀️",
                "type" => "yoga"
            ],

            [
                "name" => "Light Stretching",
                "emoji" => "🌸",
                "type" => "stretching"
            ]

        ];

    /*
     * FOLLICULAR PHASE
     */
    } elseif ($days_since_period < 14) {

        $phase = "Follicular Phase 🌱";

        $exercises = [

            [
                "name" => "Jogging",
                "emoji" => "🏃‍♀️",
                "type" => "jogging"
            ],

            [
                "name" => "Strength Training",
                "emoji" => "💪",
                "type" => "strength"
            ],

            [
                "name" => "Cycling",
                "emoji" => "🚴‍♀️",
                "type" => "cycling"
            ]

        ];

    /*
     * OVULATION PHASE
     */
    } elseif ($days_since_period < ($cycle_length - 5)) {

        $phase = "Ovulation Phase 🌸";

        $exercises = [

            [
                "name" => "Strength Training",
                "emoji" => "🏋️‍♀️",
                "type" => "strength"
            ],

            [
                "name" => "Running",
                "emoji" => "🏃‍♀️",
                "type" => "running"
            ],

            [
                "name" => "Dance Workout",
                "emoji" => "💃",
                "type" => "dance"
            ]

        ];

    /*
     * LUTEAL PHASE
     */
    } else {

        $phase = "Luteal Phase 🌙";

        $exercises = [

            [
                "name" => "Walking",
                "emoji" => "🚶‍♀️",
                "type" => "walking"
            ],

            [
                "name" => "Yoga",
                "emoji" => "🧘‍♀️",
                "type" => "yoga"
            ],

            [
                "name" => "Light Pilates",
                "emoji" => "🤸‍♀️",
                "type" => "pilates"
            ]

        ];
    }

} else {

    $message = "Please add your period record first.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - Exercise</title>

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

    max-width: 850px;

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

    font-size: 29px;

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


/* PHASE CARD */

.phase {

    background:
        linear-gradient(135deg, #fff1f8, #f8effb);

    border: 1px solid #f0dce9;

    padding: 22px;

    border-radius: 19px;

    text-align: center;

    color: #c05aa5;

    font-size: 21px;

    font-weight: 600;

    box-shadow:
        0 8px 20px rgba(192,90,165,0.07);
}


/* SECTION TITLE */

h2 {

    margin-top: 30px;

    margin-bottom: 15px;

    font-size: 18px;

    color: #543450;
}


/* EXERCISE GRID */

.exercise-grid {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 16px;
}


/* EXERCISE CARD */

.exercise-card {

    background: #fffafd;

    border: 1px solid #eee1eb;

    border-radius: 19px;

    padding: 15px;

    cursor: pointer;

    transition: 0.3s;

    text-align: center;
}


.exercise-card:hover {

    transform: translateY(-5px);

    border-color: #e3b4d2;

    box-shadow:
        0 12px 25px rgba(192,90,165,0.12);

    background: #fff7fc;
}


/* IMAGE AREA */

.exercise-image {

    width: 100%;

    height: 130px;

    border-radius: 15px;

    display: flex;

    justify-content: center;

    align-items: center;

    font-size: 62px;

    margin-bottom: 13px;

    background:
        linear-gradient(135deg, #fdeaf4, #f2e9fa);

    overflow: hidden;
}


/* EXERCISE NAME */

.exercise-name {

    font-size: 15px;

    font-weight: 600;

    color: #634b60;

    margin-bottom: 6px;
}


.click-text {

    font-size: 11px;

    color: #b28ca9;
}


/* DETAIL BOX */

.exercise-details {

    margin-top: 25px;

    display: none;

    background:
        linear-gradient(135deg, #fff5fa, #f8f2fb);

    border: 1px solid #efd9e8;

    border-radius: 20px;

    padding: 25px;

    animation: fadeIn 0.3s ease;
}


@keyframes fadeIn {

    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}


.detail-title {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 20px;
}


.detail-title h3 {

    color: #543450;

    font-size: 20px;
}


.close-btn {

    border: none;

    background: #f5ddea;

    color: #a45183;

    width: 30px;

    height: 30px;

    border-radius: 50%;

    cursor: pointer;

    font-size: 16px;
}


/* SUB EXERCISES */

.sub-exercise-grid {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 13px;
}


.sub-exercise {

    background: white;

    border: 1px solid #eee1eb;

    border-radius: 15px;

    padding: 16px;

    display: flex;

    gap: 13px;

    align-items: center;
}


/* MINI IMAGE */

.mini-image {

    width: 55px;

    height: 55px;

    min-width: 55px;

    border-radius: 14px;

    background:
        linear-gradient(135deg, #fce6f2, #eee5f8);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 28px;
}


.sub-exercise h4 {

    font-size: 14px;

    color: #634b60;

    margin-bottom: 5px;
}


.sub-exercise p {

    font-size: 12px;

    line-height: 1.5;

    color: #91818f;
}


/* INFO */

.info {

    margin-top: 25px;

    color: #91818f;

    text-align: center;

    font-size: 13px;

    line-height: 1.6;
}


/* EMPTY STATE */

.empty-state {

    background: #fff5fa;

    border-radius: 17px;

    padding: 22px;

    text-align: center;

    color: #b34f78;

    font-size: 14px;
}


/* MOBILE */

@media (max-width: 700px) {

    .exercise-grid {

        grid-template-columns: 1fr 1fr;
    }

    .sub-exercise-grid {

        grid-template-columns: 1fr;
    }

}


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

        font-size: 25px;
    }

    .phase {

        font-size: 18px;

        padding: 19px;
    }

}


@media (max-width: 430px) {

    .exercise-grid {

        grid-template-columns: 1fr;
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
            🧘‍♀️ Exercise Recommendations
        </h1>


        <p class="subtitle">
            Movement suggestions based on your current cycle phase.
        </p>


        <?php if ($message != "") { ?>

            <div class="empty-state">

                🌸 Please add your period record first
                to get your personalized exercise suggestions.

            </div>

        <?php } else { ?>


            <div class="phase">

                <?php echo $phase; ?>

            </div>


            <h2>
                Recommended for you ✨
            </h2>


            <div class="exercise-grid">

                <?php foreach ($exercises as $exercise) { ?>

                    <div
                        class="exercise-card"
                        onclick="showExercise('<?php echo $exercise["type"]; ?>')"
                    >

                        <div class="exercise-image">

                            <?php echo $exercise["emoji"]; ?>

                        </div>


                        <div class="exercise-name">

                            <?php echo $exercise["name"]; ?>

                        </div>


                        <div class="click-text">

                            Tap to explore →

                        </div>

                    </div>

                <?php } ?>

            </div>


            <!-- WALKING DETAILS -->

            <div id="walking" class="exercise-details">

                <div class="detail-title">

                    <h3>
                        🚶‍♀️ Walking Options
                    </h3>

                    <button
                        class="close-btn"
                        onclick="closeDetails()"
                    >
                        ×
                    </button>

                </div>


                <div class="sub-exercise-grid">


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🚶‍♀️
                        </div>

                        <div>

                            <h4>Easy Walk</h4>

                            <p>
                                A relaxed walk for about 10–20 minutes.
                                Keep a comfortable pace.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🌿
                        </div>

                        <div>

                            <h4>Nature Walk</h4>

                            <p>
                                Take a slow walk outdoors in a calm,
                                comfortable environment.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🏠
                        </div>

                        <div>

                            <h4>Indoor Walking</h4>

                            <p>
                                Walk around your home or room when
                                you prefer staying indoors.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            👟
                        </div>

                        <div>

                            <h4>Brisk Walk</h4>

                            <p>
                                Walk slightly faster while still
                                keeping the pace comfortable.
                            </p>

                        </div>

                    </div>


                </div>

            </div>


            <!-- YOGA DETAILS -->

            <div id="yoga" class="exercise-details">

                <div class="detail-title">

                    <h3>
                        🧘‍♀️ Gentle Yoga
                    </h3>

                    <button
                        class="close-btn"
                        onclick="closeDetails()"
                    >
                        ×
                    </button>

                </div>


                <div class="sub-exercise-grid">


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🐈
                        </div>

                        <div>

                            <h4>Cat-Cow Stretch</h4>

                            <p>
                                Gentle movement for the back and
                                spine. Move slowly with your breathing.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🦋
                        </div>

                        <div>

                            <h4>Butterfly Stretch</h4>

                            <p>
                                Sit comfortably and gently bring
                                the soles of your feet together.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🌸
                        </div>

                        <div>

                            <h4>Child's Pose</h4>

                            <p>
                                A relaxed resting pose that can
                                help you slow down and stretch gently.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🌙
                        </div>

                        <div>

                            <h4>Gentle Side Stretch</h4>

                            <p>
                                Stretch each side of your body
                                slowly without forcing the movement.
                            </p>

                        </div>

                    </div>


                </div>

            </div>


            <!-- STRETCHING DETAILS -->

            <div id="stretching" class="exercise-details">

                <div class="detail-title">

                    <h3>
                        🌸 Light Stretching
                    </h3>

                    <button
                        class="close-btn"
                        onclick="closeDetails()"
                    >
                        ×
                    </button>

                </div>


                <div class="sub-exercise-grid">


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🦵
                        </div>

                        <div>

                            <h4>Hamstring Stretch</h4>

                            <p>
                                Gently stretch the back of your
                                legs without forcing the movement.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🙆‍♀️
                        </div>

                        <div>

                            <h4>Side Stretch</h4>

                            <p>
                                Reach gently overhead and stretch
                                one side at a time.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🧍‍♀️
                        </div>

                        <div>

                            <h4>Neck Stretch</h4>

                            <p>
                                Slowly tilt your head from side
                                to side without forcing it.
                            </p>

                        </div>

                    </div>


                    <div class="sub-exercise">

                        <div class="mini-image">
                            🧘‍♀️
                        </div>

                        <div>

                            <h4>Full Body Stretch</h4>

                            <p>
                                Combine gentle movements for
                                your arms, legs and back.
                            </p>

                        </div>

                    </div>


                </div>

            </div>


            <!-- OTHER EXERCISE DETAILS -->

            <div id="jogging" class="exercise-details">

                <div class="detail-title">

                    <h3>🏃‍♀️ Jogging</h3>

                    <button class="close-btn" onclick="closeDetails()">×</button>

                </div>

                <div class="sub-exercise-grid">

                    <div class="sub-exercise">

                        <div class="mini-image">🏃‍♀️</div>

                        <div>

                            <h4>Easy Jog</h4>

                            <p>
                                Start with a comfortable pace
                                for 15–20 minutes.
                            </p>

                        </div>

                    </div>

                    <div class="sub-exercise">

                        <div class="mini-image">🌳</div>

                        <div>

                            <h4>Outdoor Jog</h4>

                            <p>
                                Jog outdoors at a pace that
                                feels comfortable for you.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div id="strength" class="exercise-details">

                <div class="detail-title">

                    <h3>💪 Strength Training</h3>

                    <button class="close-btn" onclick="closeDetails()">×</button>

                </div>

                <div class="sub-exercise-grid">

                    <div class="sub-exercise">

                        <div class="mini-image">🪑</div>

                        <div>

                            <h4>Bodyweight Squats</h4>

                            <p>
                                Perform controlled squats using
                                your body weight.
                            </p>

                        </div>

                    </div>

                    <div class="sub-exercise">

                        <div class="mini-image">💪</div>

                        <div>

                            <h4>Light Upper Body</h4>

                            <p>
                                Use light resistance for simple
                                upper-body movements.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div id="cycling" class="exercise-details">

                <div class="detail-title">

                    <h3>🚴‍♀️ Cycling</h3>

                    <button class="close-btn" onclick="closeDetails()">×</button>

                </div>

                <div class="sub-exercise-grid">

                    <div class="sub-exercise">

                        <div class="mini-image">🚲</div>

                        <div>

                            <h4>Easy Cycling</h4>

                            <p>
                                Cycle at a comfortable pace
                                for around 20–30 minutes.
                            </p>

                        </div>

                    </div>

                    <div class="sub-exercise">

                        <div class="mini-image">🌿</div>

                        <div>

                            <h4>Outdoor Cycling</h4>

                            <p>
                                Enjoy a relaxed cycling session
                                in a safe outdoor area.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div id="running" class="exercise-details">

                <div class="detail-title">

                    <h3>🏃‍♀️ Running</h3>

                    <button class="close-btn" onclick="closeDetails()">×</button>

                </div>

                <div class="sub-exercise-grid">

                    <div class="sub-exercise">

                        <div class="mini-image">🏃‍♀️</div>

                        <div>

                            <h4>Steady Run</h4>

                            <p>
                                Maintain a pace that allows you
                                to stay comfortable.
                            </p>

                        </div>

                    </div>

                    <div class="sub-exercise">

                        <div class="mini-image">⏱️</div>

                        <div>

                            <h4>Short Run</h4>

                            <p>
                                Choose a shorter session and
                                increase duration gradually.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div id="dance" class="exercise-details">

                <div class="detail-title">

                    <h3>💃 Dance Workout</h3>

                    <button class="close-btn" onclick="closeDetails()">×</button>

                </div>

                <div class="sub-exercise-grid">

                    <div class="sub-exercise">

                        <div class="mini-image">💃</div>

                        <div>

                            <h4>Dance Cardio</h4>

                            <p>
                                Enjoy a fun dance session using
                                your favourite music.
                            </p>

                        </div>

                    </div>

                    <div class="sub-exercise">

                        <div class="mini-image">🎶</div>

                        <div>

                            <h4>Free Movement</h4>

                            <p>
                                Move freely to music and keep
                                the intensity comfortable.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <div id="pilates" class="exercise-details">

                <div class="detail-title">

                    <h3>🤸‍♀️ Light Pilates</h3>

                    <button class="close-btn" onclick="closeDetails()">×</button>

                </div>

                <div class="sub-exercise-grid">

                    <div class="sub-exercise">

                        <div class="mini-image">🤸‍♀️</div>

                        <div>

                            <h4>Gentle Core</h4>

                            <p>
                                Try controlled beginner-friendly
                                core movements.
                            </p>

                        </div>

                    </div>

                    <div class="sub-exercise">

                        <div class="mini-image">🌸</div>

                        <div>

                            <h4>Mobility Pilates</h4>

                            <p>
                                Focus on slow movements and
                                comfortable mobility.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <p class="info">

                💗 Listen to your body and choose activities
                that feel comfortable for you. Stop if you
                experience pain or discomfort.

            </p>


        <?php } ?>


    </div>


</div>


<script>

/*
 * Show selected exercise details
 */

function showExercise(type) {

    closeDetails();

    const selected = document.getElementById(type);

    if (selected) {

        selected.style.display = "block";

        selected.scrollIntoView({
            behavior: "smooth",
            block: "nearest"
        });

    }

}


/*
 * Close all exercise details
 */

function closeDetails() {

    const details = document.querySelectorAll(".exercise-details");

    details.forEach(function(detail) {

        detail.style.display = "none";

    });

}

</script>


</body>

</html>
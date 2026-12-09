<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();
[]
        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Wrong password 💭";
        }

    } else {
        $message = "No account found with this email 🥲";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LunaFlow - Login</title>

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
        radial-gradient(circle at 10% 15%, #f7d6e7 0%, transparent 25%),
        radial-gradient(circle at 90% 85%, #e4d6f2 0%, transparent 25%),
        linear-gradient(135deg, #fff9fc, #f7edf7);

    display: flex;
    justify-content: center;
    align-items: center;

    position: relative;
    overflow: hidden;
}


/* SOFT BACKGROUND SHAPE */

body::before {
    content: "";
    position: absolute;

    width: 430px;
    height: 430px;

    background: rgba(240, 202, 224, 0.35);

    border-radius: 45% 55% 60% 40%;

    top: -180px;
    left: -150px;

    transform: rotate(25deg);
}


/* SECOND SOFT SHAPE */

body::after {
    content: "";
    position: absolute;

    width: 360px;
    height: 360px;

    background: rgba(221, 207, 239, 0.35);

    border-radius: 55% 45% 40% 60%;

    bottom: -180px;
    right: -120px;

    transform: rotate(-20deg);
}


/* LOGIN CARD */

.login-card {

    width: 400px;

    background: rgba(255, 255, 255, 0.92);

    padding: 42px;

    border-radius: 28px;

    text-align: center;

    border: 1px solid rgba(255, 255, 255, 0.9);

    box-shadow:
        0 20px 60px rgba(121, 74, 111, 0.13);

    position: relative;
    z-index: 2;
}


/* LOGO */

.logo {

    font-size: 27px;

    font-weight: 700;

    color: #c05aa5;

    margin-bottom: 30px;

    letter-spacing: -0.5px;
}

.logo span {
    color: #8e477e;
}


/* LITTLE LINE */

.divider {

    width: 45px;
    height: 4px;

    background: #e7a9ca;

    border-radius: 10px;

    margin: 0 auto 22px;
}


/* HEADING */

.login-card h1 {

    font-size: 29px;

    color: #543450;

    margin-bottom: 9px;

    letter-spacing: -0.5px;
}


.subtitle {

    color: #91818f;

    font-size: 14px;

    line-height: 1.6;

    margin-bottom: 30px;
}


/* FORM */

.form-group {

    text-align: left;

    margin-bottom: 19px;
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


.form-group input::placeholder {
    color: #b7a9b4;
}


.form-group input:focus {

    border-color: #c05aa5;

    background: white;

    box-shadow:
        0 0 0 4px rgba(192, 90, 165, 0.08);
}


/* PASSWORD BOX */

.password-box {

    position: relative;

    width: 100%;
}


.password-box input {

    padding-right: 50px;
}


/* EYE BUTTON */

.eye-btn {

    position: absolute;

    right: 12px;

    top: 50%;

    transform: translateY(-50%);

    border: none;

    background: transparent;

    cursor: pointer;

    font-size: 17px;

    padding: 5px;

    opacity: 0.65;
}


.eye-btn:hover {

    opacity: 1;
}


/* LOGIN BUTTON */

.login-btn {

    width: 100%;

    border: none;

    padding: 15px;

    margin-top: 4px;

    border-radius: 16px;

    background:
        linear-gradient(135deg, #c05aa5, #d979b2);

    color: white;

    font-size: 15px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;

    box-shadow:
        0 8px 20px rgba(192, 90, 165, 0.18);
}


.login-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 12px 25px rgba(192, 90, 165, 0.25);
}


/* ERROR MESSAGE */

.message {

    background: #fff1f6;

    color: #b34f78;

    padding: 11px;

    border-radius: 12px;

    margin-bottom: 18px;

    font-size: 13px;
}


/* REGISTER */

.register-text {

    margin-top: 25px;

    color: #918991;

    font-size: 13px;
}


.register-text a {

    color: #c05aa5;

    font-weight: 600;

    text-decoration: none;

    margin-left: 3px;
}


.register-text a:hover {
    text-decoration: underline;
}


/* HOME */

.home-link {

    margin-top: 19px;
}


.home-link a {

    color: #aaa1aa;

    font-size: 12px;

    text-decoration: none;

    transition: 0.2s;
}


.home-link a:hover {
    color: #c05aa5;
}


/* MOBILE */

@media (max-width: 500px) {

    .login-card {

        width: 90%;

        padding: 34px 25px;

        border-radius: 24px;
    }

    .login-card h1 {
        font-size: 25px;
    }

}

</style>

</head>


<body>


<div class="login-card">


    <div class="logo">
        🌙 Luna<span>Flow</span>
    </div>


    <div class="divider"></div>


    <h1>
        Welcome back 💗
    </h1>


    <p class="subtitle">
        Your little cycle space is waiting for you.
    </p>


    <?php if ($message != "") { ?>

        <div class="message">
            <?php echo $message; ?>
        </div>

    <?php } ?>


    <form method="POST">


        <div class="form-group">

            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="your@email.com"
                required
            >

        </div>


        <div class="form-group">

            <label>Password</label>

            <div class="password-box">

                <input
                    type="password"
                    name="password"
                    id="loginPassword"
                    placeholder="••••••••"
                    required
                >

                <button
                    type="button"
                    class="eye-btn"
                    onclick="togglePassword('loginPassword', this)"
                >
                    👁️
                </button>

            </div>

        </div>


        <button type="submit" class="login-btn">
            Let's go ✨
        </button>


    </form>


    <div class="register-text">

        New here?

        <a href="register.php">
            Create your account 💕
        </a>

    </div>


    <div class="home-link">

        <a href="index.php">
            ← Back to home
        </a>

    </div>


</div>


<script>

function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);

    if (input.type === "password") {

        input.type = "text";
        button.textContent = "🙈";

    } else {

        input.type = "password";
        button.textContent = "👁️";

    }
}

</script>


</body>
</html>
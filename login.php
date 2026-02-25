<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($email === "admin@gmail.com" && $password === "1234") {
        $_SESSION["user"] = $email;
        header("Location: pages/units.php");
        exit();
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

:root {
    --bg-color: #f3f4f6;
    --text-color: #333;
    --header-bg: linear-gradient(to right,#1e88e5,#42a5f5);
    --card-bg: #fff;
    --table-bg: #fff;
}

[data-theme="dark"] {
    --bg-color: #121212;
    --text-color: #eee;
    --header-bg: linear-gradient(to right,#1c1c1c,#2c2c2c);
    --card-bg: #1e1e1e;
    --table-bg: #2c2c2c;
}

/* Appliquer les variables */
body {
    background: var(--bg-color);
    color: var(--text-color);
}

header { background: var(--header-bg); color: var(--text-color);}
.card, .chart-container, table { background: var(--card-bg);}
table { background: var(--table-bg);}
th { background-color: #1e88e5; color: #fff; } /* on peut changer pour dark si besoin */


/* From Uiverse.io by Yaya12085 */
body {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: #f3f4f6;
  font-family: Arial;
}

.form {
  position: relative;
  display: flex;
  flex-direction: column;
  border-radius: 0.75rem;
  background-color: #fff;
  box-shadow: 20px 20px 30px rgba(0, 0, 0, .05);
  width: 22rem;
}

.header {
  background-image: linear-gradient(to top right,#1e88e5,#42a5f5);
  margin: 10px;
  border-radius: 0.75rem;
  color: #fff;
  height: 7rem;
  font-weight: 600;
  font-size: 1.9rem;
  display: flex;
  align-items: center;
  justify-content: center;
}

.inputs {
  padding: 1.5rem;
  gap: 1rem;
  display: flex;
  flex-direction: column;
}

.input {
  border: 1px solid rgba(128, 128, 128, 0.61);
  padding: 0.75rem;
  border-radius: .375rem;
  width: 100%;
}

.input:focus {
  border: 1px solid #1e88e5;
  outline: none;
}

.checkbox-container {
  display: flex;
  align-items: center;
}

.sigin-btn {
  text-transform: uppercase;
  font-weight: 700;
  padding: .75rem 1.5rem;
  background-image: linear-gradient(to top right,#1e88e5,#42a5f5);
  border-radius: .5rem;
  border: 0;
  color: #fff;
  cursor: pointer;
}

.sigin-btn:hover {
  opacity: 0.9;
}

.signup-link {
  font-size: 0.875rem;
  text-align: center;
}

.forget {
  text-align: right;
  font-weight: 600;
  color: #1e88e5;
  text-decoration: none;
}

.error {
  color: red;
  text-align: center;
  margin-bottom: 10px;
}
</style>
</head>

<body>

<form class="form" method="POST">
    <div class="header">Sign In</div>

    <div class="inputs">

        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <input placeholder="Email" class="input" type="email" name="email" required>
        <input placeholder="Password" class="input" type="password" name="password" required>

        <div class="checkbox-container">
            <input type="checkbox" id="checkbox">
            <label for="checkbox">Remember me</label>
        </div>

        <button class="sigin-btn">Submit</button>

        <a class="forget" href="forget_password.php">Forget password ?</a>

        <p class="signup-link">
            Don't have an account? <a href="signup.php">Sign up</a>
        </p>

    </div>
</form>

</body>
</html>


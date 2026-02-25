<?php
session_start();

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? "";

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Fake envoi email
        $success = "Un lien de réinitialisation a été envoyé à $email";
    } else {
        $error = "Email invalide";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forget Password</title>

<style>
body {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: #f3f4f6;
  font-family: Arial;
}

.form {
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

.btn {
  text-transform: uppercase;
  font-weight: 700;
  padding: .75rem 1.5rem;
  background-image: linear-gradient(to top right,#1e88e5,#42a5f5);
  border-radius: .5rem;
  border: 0;
  color: #fff;
  cursor: pointer;
}

.btn:hover {
  opacity: 0.9;
}

.message-success {
  color: green;
  text-align: center;
}

.message-error {
  color: red;
  text-align: center;
}
</style>
</head>

<body>

<form class="form" method="POST">
    <div class="header">Forget Password</div>

    <div class="inputs">

        <?php if($error): ?>
            <div class="message-error"><?= $error ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="message-success"><?= $success ?></div>
            <a href="login.php">Retour au login</a>
        <?php endif; ?>

        <input placeholder="Email" class="input" type="email" name="email" required>

        <button class="btn">Envoyer lien</button>

        <p style="text-align:center;">
            Retour au <a href="login.php">login</a>
        </p>

    </div>
</form>

</body>
</html>

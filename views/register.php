<?php
    session_start();

    if(isset($_SESSION["user"])) {
        header("Location: /");
    }


    include "includes/header.incl.php";
    include "includes/functions.incl.php";

    $result = "";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $result = registerUser($_POST["username"], $_POST["email"], $_POST["password"], $_POST["confirm_password"]);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body class="min-h-screen bg-gray-50">
   <form action="" class="flex items-center justify-center h-screen" method="post">
        <fieldset class="fieldset bg-white shadow-lg border-base-300 rounded-box w-xs border p-4">
            <h2 class="text-2xl/7 font-bold text-black sm:truncate sm:text-2xl sm:tracking-tight">Register</h2>
            <label class="label">Username</label>
            <input type="text" class="input" name="username" id="" placeholder="Username" />
            <label class="label">Email</label>
            <input type="email" class="input" name="email" id="" placeholder="Email" />
            <label class="label">Password</label>
            <input type="password" class="input" name="password" id="" placeholder="Password" />
            <label class="label">Confirm Password</label>
            <input type="password" class="input" name="confirm_password" id="" placeholder="Confirm Password" />
            <p><?= $result ?></p>
            <input type="submit" class="btn" value="Register">
            <p>Already have an account? <a href="<?= BASE_URL ?>/login" class="text-sm text-blue-600 font-medium hover:underline">Login here!</a></p>
        </fieldset>
   </form>
</body>
</html>
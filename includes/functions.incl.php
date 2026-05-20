<?php
include "includes/db.class.php";


function loginUser($username, $password)
{
    $username = htmlspecialchars(trim($username), ENT_QUOTES, 'UTF-8');
    $password = trim($password);

    if ($username == "" || $password == "") {
        return "Both fields are required!";
    }

    $sql = "SELECT username, password FROM users WHERE username = ?";
    $data = Db::select($sql, [$username]);

    if (empty($data)) {
        return "Wrong username or password!";
    }

    if (!password_verify($password, $data[0]["password"])) {
        return "Wrong username or password!";
    } else {
        $_SESSION["user"] = $username;
        header("Location:" . BASE_URL. "/");
        exit();
    }
}

function registerUser($username, $email, $password, $confirm_password) 
{
    $username = htmlspecialchars(trim($username), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    $password = trim($password);
    $confirm_password = trim($confirm_password);

    $sql = "SELECT username, password FROM users WHERE username = ?";
    $data = Db::select($sql, [$username]);

    if ($username == "" || $email == "" || $password == "" || $confirm_password == "") {
        return "All fields are required!";
    }

    if(!empty($data)) {
        return "This username is already taken!";
    }

    //Mby dodaj check če email obstaja


    if (!(str_contains($email, "@") || str_contains($email, "."))) {
        return "Email is incorrect!";
    }

    if (!($password == $confirm_password)) {
        return "Passwords do not match!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        Db::query($sql, [$username, $email, $hashed]);
        return "Registration successful";
    }



}

function imageValidation($image_name, $image_size, $image_temp, $image_type)
{

    $file_info = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $file_info->file($image_temp);

    $allowed_image_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

    if (in_array($mime_type, $allowed_image_types) == false) {
        return "Only jpeg, jpg, png and gif files are allowed!";
    
    }

    $upload_max_size = 2 * 1024 * 1024;

    if ($image_size > $upload_max_size) {
        return "Image must not be larger than 2MB";
    }

    $new_name = renameImage($image_name);
    $move_file = move_uploaded_file($image_temp, "uploads/" . $new_name);

    if (!$move_file) {
        return "Error uploading image, please try again";
    }

    return ["Image uploaded successfully", $new_name];


}

function renameImage($image_name) 
{
    $str = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";

    $length = 10;
    $shuffled_str = str_shuffle($str);
    $random_str = substr($shuffled_str, 0, $length);
    $extension = pathinfo($image_name, PATHINFO_EXTENSION);

    $new_name = $random_str . "." . $extension;

    if (file_exists("../uploads" . $new_name)) {

        return renameImage($image_name);

    } else {

        return $new_name;
    }
}

?>
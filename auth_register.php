<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/validation.php';

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$errors = [];

$invalidUsername = !checkUsername($username);
$invalidEmail = !checkEmail($email);
$invalidPassword = !checkPassword($password);

if ($invalidUsername && $invalidEmail && $invalidPassword) {
    header("Location: register.php?error=Invalid Details");
    exit;
}

if ($invalidUsername) $errors[] = "Username Invalid";
if ($invalidEmail) $errors[] = "Email Invalid";
if ($invalidPassword) $errors[] = "Password Weak";

if (!empty($errors)) {
    header("Location: register.php?error=" . implode(" | ", $errors));
    exit;
}

$sql = "SELECT id FROM users WHERE email=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: register.php?error=Email Already Exists");
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $hashed);
$stmt->execute();

$_SESSION['username'] = $username;
$_SESSION['email'] = $email;

header("Location: dashboard.php");
exit;
?>

<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/validation.php';

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

$errors = [];

$invalidUsername = !checkUsername($username);
$invalidEmail = !checkEmail($email);
$invalidPassword = !checkPassword($password);

if ($invalidUsername && $invalidEmail && $invalidPassword) {
    header("Location: login.php?error=Invalid Credentials");
    exit;
}

if ($invalidUsername) $errors[] = "Username Invalid";
if ($invalidEmail) $errors[] = "Email Invalid";
if ($invalidPassword) $errors[] = "Password Invalid";

if (!empty($errors)) {
    header("Location: login.php?error=" . implode(" | ", $errors));
    exit;
}

$sql = "SELECT * FROM users WHERE username=? AND email=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: login.php?error=Invalid Credentials");
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    header("Location: login.php?error=Invalid Credentials");
    exit;
}

$_SESSION['username'] = $user['username'];
$_SESSION['email'] = $user['email'];

if ($remember) {
    setcookie("remember_username", $username, time() + 86400 * 7, "/");
}

header("Location: dashboard.php");
exit;
?>

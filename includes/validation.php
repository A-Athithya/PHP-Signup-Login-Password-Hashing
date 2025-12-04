<?php

function checkUsername($username) {
    return strlen($username) >= 3;
}

function checkEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function checkPassword($password) {
    if (strlen($password) < 8) return false;
    if (!preg_match("/[0-9]/", $password)) return false;
    if (!preg_match("/[A-Z]/", $password)) return false;
    return true;
}

?>

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["name"];

    include(__DIR__."/bootstrap.php");
}
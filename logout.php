<?php
session_start();
include_once __DIR__ . "/functions.php";

if(isset($_SESSION['user_id'])) {
	unset($_SESSION['user_id']);
}

header("Location: " . url('login.php'));
die;

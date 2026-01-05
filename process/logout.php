<?php

require_once __DIR__. '/../public/dashboard.php';

session_start();
session_destroy();
header("Location: ../public/login.php");

?>
<?php
require_once 'auth.php';
adminStartSession();
session_destroy();
header('Location: login.php');
exit;

<?php
require_once __DIR__ . '/../includes/fonctions.php';
demarrerSession();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;

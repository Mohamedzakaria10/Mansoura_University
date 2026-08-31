<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = array();
session_destroy();

header("Location: /NTI_Summer_Training/project_1/login.php");
exit;
?>
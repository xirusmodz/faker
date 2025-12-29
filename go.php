<?php
session_start();

/* yahan tum real shortlink lagao
example: header("Location: https://your-shortlink.com"); */

$_SESSION['allow_generate'] = true;
header("Location: verify.php");
exit;

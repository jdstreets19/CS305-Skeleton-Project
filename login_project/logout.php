<?php
session_start();
session_destroy();//wipe the session
header("Location: login.php");
exit();
?>